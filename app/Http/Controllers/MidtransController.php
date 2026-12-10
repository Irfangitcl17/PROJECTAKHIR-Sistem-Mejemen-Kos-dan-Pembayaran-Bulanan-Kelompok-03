<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService
    ) {}

    /**
     * Membuat transaksi Midtrans Snap untuk tagihan milik user yang sedang login.
     */
    public function createSnap(Request $request, Tagihan $tagihan): JsonResponse
    {
        $user = $request->user();
        $tagihan->loadMissing('booking', 'contract');

        $pemilikId = $tagihan->booking?->user_id ?? $tagihan->contract?->user_id;
        if ((int) $pemilikId !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke tagihan ini.');
        }

        $validated = $request->validate([
            'jumlah_bayar' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            $result = $this->midtransService->createSnapTransaction(
                $tagihan,
                $user,
                isset($validated['jumlah_bayar']) ? (int) $validated['jumlah_bayar'] : null
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi Midtrans berhasil dibuat.',
                'order_id' => $result['order_id'],
                'snap_token' => $result['snap_token'],
                'redirect_url' => $result['redirect_url'],
                'client_key' => $result['client_key'],
                'is_production' => $result['is_production'],
                'check_status_url' => route('penghuni.midtrans.status', $result['pembayaran']),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Callback redirect setelah user menyelesaikan pembayaran di halaman Midtrans.
     * Menarik status terbaru langsung dari API Midtrans agar bekerja meski di localhost.
     */
    public function finish(Request $request): RedirectResponse
    {
        $orderId = trim((string) $request->query('order_id', ''));
        $isDp = str_starts_with($orderId, 'KH-DP-');
        $targetRoute = $isDp ? 'penghuni.kamar.index' : 'penghuni.tagihan.index';

        if ($orderId === '') {
            return redirect()
                ->route($targetRoute)
                ->with('info', 'Kembali dari halaman pembayaran Midtrans.');
        }

        try {
            $hasil = $this->midtransService->syncStatusByOrderId($orderId);

            return redirect()
                ->route($targetRoute)
                ->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
        } catch (Throwable $e) {
            return redirect()
                ->route($targetRoute)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Sinkronisasi status pembayaran Midtrans secara manual (cocok untuk pengujian localhost).
     */
    public function checkStatus(Request $request, Pembayaran $pembayaran): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isOwner() && ! $user->isPetugas() && (int) $pembayaran->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        if (empty($pembayaran->referensi_gateway)) {
            $msg = 'Pembayaran ini bukan transaksi Midtrans.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        try {
            $hasil = $this->midtransService->syncStatusByOrderId($pembayaran->referensi_gateway);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => $hasil['ok'],
                    'message' => $hasil['message'],
                    'gateway_status' => $hasil['gateway_status'],
                    'status' => $hasil['pembayaran']->status,
                ]);
            }

            return back()->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
        } catch (Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Membatalkan transaksi Midtrans pending/kedaluwarsa agar user bisa membuat transaksi baru.
     */
    public function cancel(Request $request, Pembayaran $pembayaran): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isOwner() && ! $user->isPetugas() && (int) $pembayaran->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        try {
            $hasil = $this->midtransService->cancelTransaction($pembayaran);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => $hasil['ok'],
                    'message' => $hasil['message'],
                    'status' => $hasil['pembayaran']->status,
                ]);
            }

            return back()->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
        } catch (Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Webhook Notification Handler resmi dari server Midtrans (CSRF-exempt).
     */
    public function notification(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (! $this->midtransService->verifySignature($payload)) {
            Log::warning('Midtrans webhook signature invalid', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $pembayaran = Pembayaran::query()
            ->where('referensi_gateway', $orderId)
            ->first();

        if (! $pembayaran) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $this->midtransService->applyGatewayStatus($pembayaran, $payload);

        return response()->json(['message' => 'OK']);
    }
}
