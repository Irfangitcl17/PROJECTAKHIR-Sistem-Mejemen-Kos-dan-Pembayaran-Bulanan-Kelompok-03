<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Tagihan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $inisial = collect(preg_split('/\s+/', trim($user->name ?: 'PT')))
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: 'PT';

        $petugasInfo = [
            'nama' => $user->name ?? 'Petugas Kos',
            'inisial' => $inisial,
        ];

        // Ambil pengaturan denda sekaligus.
        $pengaturanDenda = Setting::query()
            ->whereIn('key', ['masa_tenggang_hari', 'denda_harian'])
            ->pluck('value', 'key');

        $masaTenggang = (int) ($pengaturanDenda['masa_tenggang_hari'] ?? 3);
        $dendaHarian = (int) ($pengaturanDenda['denda_harian'] ?? 25000);
        $hariIni = today();

        // Ambil hanya kolom yang diperlukan oleh halaman petugas.
        $bills = Tagihan::query()
            ->select([
                'id',
                'booking_id',
                'nomor_invoice',
                'periode',
                'jumlah',
                'denda',
                'tanggal_terbit',
                'tanggal_jatuh_tempo',
                'status',
            ])
            ->with([
                'booking' => function ($query): void {
                    $query->select(['id', 'user_id', 'kamar_id']);
                },
                'booking.user' => function ($query): void {
                    $query->select(['id', 'name']);
                },
                'booking.kamar' => function ($query): void {
                    $query->select(['id', 'nomor_kamar']);
                },
                'pembayarans' => function ($query): void {
                    $query->select([
                        'id',
                        'tagihan_id',
                        'jumlah_bayar',
                        'status',
                    ]);
                },
            ])
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->get()
            ->map(function (Tagihan $tagihan) use (
                $masaTenggang,
                $dendaHarian,
                $hariIni
            ): array {
                $totalTerbayar = (int) $tagihan->pembayarans
                    ->where('status', 'disetujui')
                    ->sum('jumlah_bayar');

                $adaMenunggu = $tagihan->pembayarans->contains(
                    'status',
                    'menunggu_verifikasi'
                );

                // Hitung denda tanpa query pengaturan berulang.
                if (
                    ! in_array($tagihan->status, ['lunas', 'dibatalkan'], true)
                    && ! $adaMenunggu
                    && $tagihan->tanggal_jatuh_tempo
                ) {
                    $batasDenda = $tagihan->tanggal_jatuh_tempo
                        ->copy()
                        ->addDays($masaTenggang);

                    if ($hariIni->gt($batasDenda)) {
                        $hariTerlambat = (int) $batasDenda->diffInDays($hariIni);
                        $totalDenda = $hariTerlambat * $dendaHarian;

                        $statusBaru = $totalTerbayar > 0
                            ? 'dibayar_sebagian'
                            : 'terlambat';

                        if (
                            (int) $tagihan->denda !== $totalDenda
                            || $tagihan->status !== $statusBaru
                        ) {
                            $tagihan->update([
                                'denda' => $totalDenda,
                                'status' => $statusBaru,
                            ]);
                        }

                        $tagihan->denda = $totalDenda;
                        $tagihan->status = $statusBaru;
                    }
                }

                $monthKey = preg_match('/^\d{4}-\d{2}$/', (string) $tagihan->periode)
                    ? $tagihan->periode
                    : ($tagihan->tanggal_terbit?->format('Y-m') ?? $hariIni->format('Y-m'));

                $periodLabel = Carbon::createFromFormat('Y-m', $monthKey)
                    ->locale('id')
                    ->translatedFormat('F Y');

                $totalTagihan = (int) $tagihan->jumlah + (int) $tagihan->denda;

                if (
                    $tagihan->status === 'lunas'
                    || ($totalTerbayar >= $totalTagihan && $totalTagihan > 0)
                ) {
                    $statusLabel = 'Lunas';
                } elseif ($adaMenunggu) {
                    $statusLabel = 'Menunggu Verifikasi';
                } elseif ($totalTerbayar > 0) {
                    $statusLabel = 'Dicicil';
                } elseif (
                    $tagihan->tanggal_jatuh_tempo
                    && $tagihan->tanggal_jatuh_tempo->lt($hariIni)
                ) {
                    $statusLabel = 'Terlambat';
                } else {
                    $statusLabel = 'Belum Dibayar';
                }

                return [
                    'id' => $tagihan->id,
                    'kode' => $tagihan->nomor_invoice
                        ?: ('TG-' . str_pad((string) $tagihan->id, 3, '0', STR_PAD_LEFT)),
                    'name' => $tagihan->booking?->user?->name ?? 'Penghuni',
                    'room' => $tagihan->booking?->kamar?->nomor_kamar ?? '-',
                    'period' => $periodLabel,
                    'month' => $monthKey,
                    'amount' => $totalTagihan,
                    'denda' => (int) $tagihan->denda,
                    'terbayar' => $totalTerbayar,
                    'sisa' => max(0, $totalTagihan - $totalTerbayar),
                    'dueDate' => $tagihan->tanggal_jatuh_tempo?->toDateString() ?? '',
                    'status' => $statusLabel,
                ];
            })
            ->values();

        return view('petugas.tagihan', [
            'petugasInfo' => $petugasInfo,
            'bills' => $bills,
        ]);
    }
}
