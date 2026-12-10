<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Notifications\UserActivityNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return ! empty($this->serverKey());
    }

    public function serverKey(): string
    {
        return trim((string) config('services.midtrans.server_key', ''));
    }

    public function clientKey(): string
    {
        return trim((string) config('services.midtrans.client_key', ''));
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function snapUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function snapScriptUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function statusUrl(string $orderId): string
    {
        $base = $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        return $base . '/' . rawurlencode($orderId) . '/status';
    }

    public function cancelUrl(string $orderId): string
    {
        $base = $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        return $base . '/' . rawurlencode($orderId) . '/cancel';
    }

    /**
     * Membuat transaksi Midtrans Snap untuk tagihan penghuni.
     */
    public function createSnapTransaction(Tagihan $tagihan, User $user, ?int $nominal = null): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans Server Key belum dikonfigurasi di file .env.');
        }

        $tagihan->loadMissing('booking.kamar', 'contract.kamar', 'pembayarans');

        $sisa = $tagihan->sisa_tagihan;
        if ($sisa <= 0) {
            throw new RuntimeException('Tagihan ini sudah lunas.');
        }

        $jumlahBayar = $nominal !== null && $nominal > 0
            ? min($nominal, $sisa)
            : $sisa;

        $orderId = sprintf(
            'KH-TAG-%d-%s-%s',
            $tagihan->id,
            now()->format('YmdHis'),
            strtoupper(Str::random(4))
        );

        $nomorKamar = $tagihan->booking?->kamar?->nomor_kamar
            ?? $tagihan->contract?->kamar?->nomor_kamar
            ?? '-';

        $itemName = Str::limit(
            sprintf('Tagihan Kos %s (Kamar %s)', $tagihan->periode ?? $tagihan->nomor_invoice, $nomorKamar),
            50,
            ''
        );

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $jumlahBayar,
            ],
            'item_details' => [
                [
                    'id' => 'TAGIHAN-' . $tagihan->id,
                    'price' => $jumlahBayar,
                    'quantity' => 1,
                    'name' => $itemName,
                ],
            ],
            'customer_details' => [
                'first_name' => Str::limit($user->name, 50, ''),
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ],
            'callbacks' => [
                'finish' => route('penghuni.midtrans.finish'),
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->asJson()
            ->timeout(20)
            ->post($this->snapUrl(), $payload);

        if (! $response->successful()) {
            $body = $response->json();
            $errMsg = is_array($body)
                ? implode('; ', (array) ($body['error_messages'] ?? [$body['status_message'] ?? 'Gagal membuat transaksi Midtrans.']))
                : 'Gagal menghubungi Midtrans Sandbox (HTTP ' . $response->status() . ').';

            Log::error('Midtrans Snap error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'order_id' => $orderId,
            ]);

            throw new RuntimeException($errMsg);
        }

        $data = $response->json();
        $snapToken = (string) ($data['token'] ?? '');
        $redirectUrl = (string) ($data['redirect_url'] ?? '');

        if ($snapToken === '' || $redirectUrl === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan token / redirect URL yang valid.');
        }

        $pembayaran = DB::transaction(function () use ($tagihan, $user, $jumlahBayar, $orderId, $snapToken, $redirectUrl): Pembayaran {
            $pembayaran = Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'booking_id' => $tagihan->booking_id,
                'jenis_pembayaran' => 'cicilan_tagihan',
                'user_id' => $user->id,
                'metode_pembayaran' => 'midtrans',
                'jumlah_bayar' => $jumlahBayar,
                'tanggal_pembayaran' => today()->toDateString(),
                'referensi_gateway' => $orderId,
                'snap_token' => $snapToken,
                'gateway_redirect_url' => $redirectUrl,
                'gateway_status' => 'pending',
                'status' => 'menunggu_verifikasi',
                'catatan' => 'Pembayaran online via Midtrans ' . ($this->isProduction() ? 'Production' : 'Sandbox') . ' (' . $orderId . ')',
            ]);

            if (! in_array($tagihan->status, ['lunas', 'dibatalkan'], true)) {
                $tagihan->update(['status' => 'menunggu_verifikasi']);
            }

            return $pembayaran;
        });

        return [
            'pembayaran' => $pembayaran,
            'order_id' => $orderId,
            'snap_token' => $snapToken,
            'redirect_url' => $redirectUrl,
            'client_key' => $this->clientKey(),
            'is_production' => $this->isProduction(),
        ];
    }

    /**
     * Membuat transaksi Midtrans Snap untuk DP Booking Kamar.
     */
    public function createSnapForBookingDp(Booking $booking, Tagihan $tagihan, User $user, int $nominalDp): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans Server Key belum dikonfigurasi di file .env.');
        }

        if ($nominalDp <= 0) {
            throw new RuntimeException('Nominal DP harus lebih dari Rp 0.');
        }

        $booking->loadMissing('kamar');
        $nomorKamar = $booking->kamar?->nomor_kamar ?? '-';

        $orderId = sprintf(
            'KH-DP-%d-%s-%s',
            $booking->id,
            now()->format('YmdHis'),
            strtoupper(Str::random(4))
        );

        $itemName = Str::limit(
            sprintf('DP Booking Kamar %s KosHaven', $nomorKamar),
            50,
            ''
        );

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $nominalDp,
            ],
            'item_details' => [
                [
                    'id' => 'DP-BOOKING-' . $booking->id,
                    'price' => $nominalDp,
                    'quantity' => 1,
                    'name' => $itemName,
                ],
            ],
            'customer_details' => [
                'first_name' => Str::limit($user->name, 50, ''),
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ],
            'callbacks' => [
                'finish' => route('penghuni.midtrans.finish'),
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->asJson()
            ->timeout(20)
            ->post($this->snapUrl(), $payload);

        if (! $response->successful()) {
            $body = $response->json();
            $errMsg = is_array($body)
                ? implode('; ', (array) ($body['error_messages'] ?? [$body['status_message'] ?? 'Gagal membuat transaksi DP Midtrans.']))
                : 'Gagal menghubungi Midtrans Sandbox (HTTP ' . $response->status() . ').';

            Log::error('Midtrans Snap DP error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'order_id' => $orderId,
            ]);

            throw new RuntimeException($errMsg);
        }

        $data = $response->json();
        $snapToken = (string) ($data['token'] ?? '');
        $redirectUrl = (string) ($data['redirect_url'] ?? '');

        if ($snapToken === '' || $redirectUrl === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan token / redirect URL yang valid.');
        }

        $pembayaran = DB::transaction(function () use ($booking, $tagihan, $user, $nominalDp, $orderId, $snapToken, $redirectUrl, $nomorKamar): Pembayaran {
            return Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'booking_id' => $booking->id,
                'jenis_pembayaran' => 'dp_booking',
                'user_id' => $user->id,
                'metode_pembayaran' => 'midtrans',
                'jumlah_bayar' => $nominalDp,
                'tanggal_pembayaran' => today()->toDateString(),
                'referensi_gateway' => $orderId,
                'snap_token' => $snapToken,
                'gateway_redirect_url' => $redirectUrl,
                'gateway_status' => 'pending',
                'status' => 'menunggu_verifikasi',
                'catatan' => 'Pembayaran DP Booking Kamar ' . $nomorKamar . ' via Midtrans (' . $orderId . ')',
            ]);
        });

        return [
            'pembayaran' => $pembayaran,
            'order_id' => $orderId,
            'snap_token' => $snapToken,
            'redirect_url' => $redirectUrl,
            'client_key' => $this->clientKey(),
            'is_production' => $this->isProduction(),
        ];
    }

    /**
     * Memverifikasi signature SHA-512 dari webhook Midtrans.
     */
    public function verifySignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $keys = array_values(array_unique(array_filter([
            trim((string) config('services.midtrans.signature_key', '')),
            $this->serverKey(),
        ])));

        foreach ($keys as $key) {
            $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $key);
            if (hash_equals($expected, $signatureKey)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Menarik status transaksi terbaru langsung dari Midtrans API berdasarkan order_id.
     */
    public function syncStatusByOrderId(string $orderId): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans Server Key belum dikonfigurasi.');
        }

        $pembayaran = Pembayaran::query()
            ->with(['tagihan.pembayarans', 'user'])
            ->where('referensi_gateway', $orderId)
            ->first();

        if (! $pembayaran) {
            throw new RuntimeException('Transaksi Midtrans dengan Order ID ' . $orderId . ' tidak ditemukan.');
        }

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->timeout(20)
            ->get($this->statusUrl($orderId));

        $payload = $response->json();
        $payload = is_array($payload) ? $payload : [];
        $statusCode = (string) ($payload['status_code'] ?? $response->status());

        // Midtrans Core API v2 sering mengembalikan HTTP 200 dengan status_code 404/401 di body JSON.
        if (! $response->successful() || in_array($statusCode, ['401', '404', '500', '503'], true)) {
            if ($statusCode === '404' || $response->status() === 404) {
                return [
                    'ok' => false,
                    'message' => 'Transaksi belum diproses atau sudah kedaluwarsa di Midtrans. Klik "Batalkan" untuk mengulangi pembayaran.',
                    'pembayaran' => $pembayaran,
                    'gateway_status' => 'not_found',
                ];
            }

            $msg = (string) ($payload['status_message'] ?? 'Gagal mengecek status ke Midtrans (kode ' . $statusCode . ').');

            Log::warning('Midtrans status check non-ok', [
                'order_id' => $orderId,
                'http_status' => $response->status(),
                'status_code' => $statusCode,
                'body' => $payload,
            ]);

            return [
                'ok' => false,
                'message' => $msg,
                'pembayaran' => $pembayaran,
                'gateway_status' => $pembayaran->gateway_status ?? 'pending',
            ];
        }

        if ($statusCode === '407' && empty($payload['transaction_status'])) {
            $payload['transaction_status'] = 'expire';
        }

        Log::info('Midtrans status synced', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'transaction_status' => $payload['transaction_status'] ?? null,
            'fraud_status' => $payload['fraud_status'] ?? null,
            'payment_type' => $payload['payment_type'] ?? null,
        ]);

        $updated = $this->applyGatewayStatus($pembayaran, $payload);

        return [
            'ok' => true,
            'message' => $this->statusMessage(
                $updated->gateway_status,
                (string) ($payload['payment_type'] ?? '')
            ),
            'pembayaran' => $updated,
            'gateway_status' => $updated->gateway_status,
        ];
    }

    /**
     * Membatalkan transaksi Midtrans yang masih pending/kedaluwarsa agar user bisa mengulangi pembayaran.
     */
    public function cancelTransaction(Pembayaran $pembayaran): array
    {
        if ($pembayaran->status === 'disetujui') {
            return [
                'ok' => false,
                'message' => 'Pembayaran ini sudah disetujui dan tidak dapat dibatalkan.',
                'pembayaran' => $pembayaran,
            ];
        }

        if ($pembayaran->metode_pembayaran !== 'midtrans' || empty($pembayaran->referensi_gateway)) {
            return [
                'ok' => false,
                'message' => 'Transaksi ini bukan pembayaran Midtrans.',
                'pembayaran' => $pembayaran,
            ];
        }

        $orderId = $pembayaran->referensi_gateway;

        // Cek dulu ke Midtrans kalau ternyata user sebenarnya sudah bayar (settlement/capture)
        if ($this->isConfigured()) {
            $statusResp = Http::withBasicAuth($this->serverKey(), '')
                ->acceptJson()
                ->timeout(15)
                ->get($this->statusUrl($orderId));

            if ($statusResp->successful()) {
                $statusPayload = $statusResp->json();
                $txStatus = strtolower((string) ($statusPayload['transaction_status'] ?? ''));

                if (in_array($txStatus, ['settlement', 'capture'], true)) {
                    $updated = $this->applyGatewayStatus($pembayaran, is_array($statusPayload) ? $statusPayload : []);

                    return [
                        'ok' => true,
                        'message' => 'Pembayaran ternyata sudah berhasil (Lunas) di Midtrans! Status tagihan telah diperbarui.',
                        'pembayaran' => $updated,
                    ];
                }

                // Kirim request cancel ke Midtrans jika masih pending
                if ($txStatus === 'pending') {
                    Http::withBasicAuth($this->serverKey(), '')
                        ->acceptJson()
                        ->timeout(15)
                        ->post($this->cancelUrl($orderId));
                }
            }
        }

        $updated = DB::transaction(function () use ($pembayaran, $orderId): Pembayaran {
            $locked = Pembayaran::query()
                ->whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'disetujui') {
                $locked->update([
                    'status' => 'ditolak',
                    'gateway_status' => 'cancel',
                    'catatan' => 'Transaksi Midtrans dibatalkan untuk mengulangi pembayaran (' . $orderId . ')',
                ]);
            }

            if ($locked->tagihan_id) {
                $this->recalculateTagihanStatus($locked->tagihan_id);
            }

            return $locked->fresh(['tagihan', 'user']);
        }, 3);

        return [
            'ok' => true,
            'message' => 'Transaksi Midtrans dibatalkan. Silakan klik "Bayar Online (Midtrans)" untuk mengulangi pembayaran.',
            'pembayaran' => $updated,
        ];
    }

    /**
     * Menerapkan status transaksi Midtrans ke Pembayaran & Tagihan secara idempotent.
     */
    public function applyGatewayStatus(Pembayaran $pembayaran, array $payload): Pembayaran
    {
        $txStatus = strtolower((string) ($payload['transaction_status'] ?? 'pending'));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? 'accept'));
        $channelLabel = $this->formatPaymentChannel($payload);

        $isPaid = $txStatus === 'settlement'
            || ($txStatus === 'capture' && $fraudStatus !== 'challenge');

        $isFailed = in_array($txStatus, ['deny', 'cancel', 'expire', 'failure'], true);

        return DB::transaction(function () use ($pembayaran, $txStatus, $channelLabel, $isPaid, $isFailed): Pembayaran {
            $locked = Pembayaran::query()
                ->whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $wasApproved = $locked->status === 'disetujui';

            $catatanChannel = $channelLabel !== ''
                ? ' | Channel: ' . $channelLabel
                : '';

            if ($isPaid) {
                $locked->update([
                    'status' => 'disetujui',
                    'gateway_status' => $txStatus,
                    'tanggal_verifikasi' => $locked->tanggal_verifikasi ?? now(),
                    'catatan' => 'Lunas otomatis via Midtrans (' . $locked->referensi_gateway . ')' . $catatanChannel,
                ]);
                $locked->terbitkanKuitansi();
            } elseif ($isFailed) {
                if (! $wasApproved) {
                    $locked->update([
                        'status' => 'ditolak',
                        'gateway_status' => $txStatus,
                        'catatan' => 'Transaksi Midtrans ' . strtoupper($txStatus) . ' (' . $locked->referensi_gateway . ')' . $catatanChannel,
                    ]);
                }
            } else {
                if (! $wasApproved) {
                    $locked->update([
                        'status' => 'menunggu_verifikasi',
                        'gateway_status' => $txStatus,
                        'catatan' => 'Menunggu pembayaran via Midtrans (' . $locked->referensi_gateway . ')' . $catatanChannel,
                    ]);
                }
            }

            if ($locked->tagihan_id) {
                $this->recalculateTagihanStatus($locked->tagihan_id);
            }

            if ($isPaid && ! $wasApproved && $locked->user) {
                $isDp = $locked->jenis_pembayaran === 'dp_booking';
                $locked->user->notify(new UserActivityNotification([
                    'title' => $isDp ? 'Pembayaran DP Midtrans Berhasil' : 'Pembayaran Midtrans Berhasil',
                    'message' => 'Pembayaran sebesar ' . $locked->jumlah_bayar_format . ' (' . $locked->referensi_gateway . ') telah terkonfirmasi otomatis.',
                    'type' => 'payment_approved',
                    'icon' => 'bi-check-circle-fill',
                    'url' => $isDp ? route('penghuni.kamar.index') : route('penghuni.tagihan.index'),
                ]));
            }

            return $locked->fresh(['tagihan', 'user']);
        }, 3);
    }

    private function recalculateTagihanStatus(int $tagihanId): void
    {
        $tagihan = Tagihan::query()->whereKey($tagihanId)->lockForUpdate()->first();
        if (! $tagihan || $tagihan->status === 'dibatalkan') {
            return;
        }

        $totalDisetujui = (int) $tagihan->pembayarans()
            ->where('status', 'disetujui')
            ->sum('jumlah_bayar');

        $adaMenunggu = $tagihan->pembayarans()
            ->where('status', 'menunggu_verifikasi')
            ->exists();

        $totalWajib = (int) $tagihan->jumlah + (int) $tagihan->denda;

        if ($totalWajib > 0 && $totalDisetujui >= $totalWajib) {
            $newStatus = 'lunas';
        } elseif ($adaMenunggu) {
            $newStatus = 'menunggu_verifikasi';
        } elseif ($totalDisetujui > 0) {
            $newStatus = 'dibayar_sebagian';
        } elseif ($tagihan->tanggal_jatuh_tempo && $tagihan->tanggal_jatuh_tempo->lt(today())) {
            $newStatus = 'terlambat';
        } else {
            $newStatus = 'belum_dibayar';
        }

        $tagihan->update(['status' => $newStatus]);
    }

    private function formatPaymentChannel(array $payload): string
    {
        $paymentType = strtolower(trim((string) ($payload['payment_type'] ?? '')));

        if ($paymentType === '') {
            return '';
        }

        if ($paymentType === 'qris') {
            return 'QRIS';
        }

        if ($paymentType === 'gopay') {
            return 'GoPay';
        }

        if ($paymentType === 'shopeepay') {
            return 'ShopeePay';
        }

        if ($paymentType === 'dana') {
            return 'DANA';
        }

        if ($paymentType === 'ovo') {
            return 'OVO';
        }

        if ($paymentType === 'credit_card') {
            $bank = strtoupper(trim((string) ($payload['bank'] ?? '')));
            return $bank !== '' ? 'Kartu Kredit/Debit (' . $bank . ')' : 'Kartu Kredit/Debit';
        }

        if ($paymentType === 'echannel') {
            return 'Mandiri Virtual Account';
        }

        if ($paymentType === 'permata') {
            return 'Permata Virtual Account';
        }

        if ($paymentType === 'bank_transfer') {
            if (! empty($payload['permata_va_number'])) {
                return 'Permata Virtual Account';
            }
            $bank = strtoupper(trim((string) ($payload['va_numbers'][0]['bank'] ?? '')));
            return $bank !== '' ? 'Virtual Account ' . $bank : 'Virtual Account';
        }

        if ($paymentType === 'cstore') {
            $store = ucfirst(strtolower(trim((string) ($payload['store'] ?? ''))));
            return $store !== '' ? $store : 'Gerai Retail';
        }

        if ($paymentType === 'akulaku') {
            return 'Akulaku';
        }

        if ($paymentType === 'kredivo') {
            return 'Kredivo';
        }

        return ucwords(str_replace('_', ' ', $paymentType));
    }

    private function statusMessage(?string $status, string $paymentType = ''): string
    {
        $channel = $paymentType !== '' ? ' (' . strtoupper(str_replace('_', ' ', $paymentType)) . ')' : '';

        return match (strtolower((string) $status)) {
            'settlement', 'capture' => 'Pembayaran Midtrans berhasil dikonfirmasi' . $channel . '! Status tagihan telah diperbarui otomatis.',
            'pending' => 'Status dari Midtrans masih PENDING' . $channel . '. Jika memakai Virtual Account / QRIS di Sandbox, selesaikan dulu di simulator.sandbox.midtrans.com lalu klik Cek Status.',
            'expire' => 'Transaksi Midtrans sudah kedaluwarsa. Silakan buat pembayaran baru.',
            'cancel', 'deny', 'failure' => 'Transaksi Midtrans dibatalkan atau ditolak. Silakan coba lagi.',
            default => 'Status transaksi Midtrans (' . ($status ?: 'unknown') . ') berhasil disinkronkan.',
        };
    }
}
