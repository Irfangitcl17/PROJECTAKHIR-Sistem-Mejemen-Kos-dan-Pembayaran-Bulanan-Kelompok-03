<?php

namespace App\Console\Commands;

use App\Models\Tagihan;
use App\Services\KosBusinessService;
use Illuminate\Console\Command;

class PerbaruiDendaTagihan extends Command
{
    protected $signature = 'tagihan:perbarui-denda';

    protected $description = 'Memperbarui denda keterlambatan seluruh tagihan KosHaven.';

    public function handle(
        KosBusinessService $kosBusinessService
    ): int {
        $diperbarui = 0;
        $diperiksa = 0;
        $gagal = 0;

        Tagihan::query()
            ->whereNotIn('status', ['lunas', 'dibatalkan'])
            ->whereNotNull('tanggal_jatuh_tempo')
            ->chunkById(100, function ($tagihans) use (
                $kosBusinessService,
                &$diperbarui,
                &$diperiksa,
                &$gagal
            ): void {
                foreach ($tagihans as $tagihan) {
                    $diperiksa++;

                    try {
                        $dendaSebelumnya = (int) $tagihan->denda;
                        $statusSebelumnya = $tagihan->status;

                        $tagihanTerbaru = $kosBusinessService
                            ->hitungDendaKeterlambatan($tagihan);

                        if (
                            $dendaSebelumnya !== (int) $tagihanTerbaru->denda
                            || $statusSebelumnya !== $tagihanTerbaru->status
                        ) {
                            $diperbarui++;
                        }
                    } catch (\Throwable $e) {
                        $gagal++;

                        report($e);

                        $this->error(
                            'Gagal memperbarui tagihan ID '
                            . $tagihan->id
                            . ': '
                            . $e->getMessage()
                        );
                    }
                }
            });

        $this->newLine();

        $this->info(
            "Total tagihan diperiksa: {$diperiksa}"
        );

        $this->info(
            "Total tagihan diperbarui: {$diperbarui}"
        );

        if ($gagal > 0) {
            $this->warn(
                "Total tagihan gagal diproses: {$gagal}"
            );

            return self::FAILURE;
        }

        $this->info(
            'Seluruh proses pembaruan denda selesai.'
        );

        return self::SUCCESS;
    }
}
