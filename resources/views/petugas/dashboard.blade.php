<<<<<<< HEAD
@extends('petugas.partials.layout')
@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas KosHaven')
@section('page-subtitle', 'Ringkasan operasional Penjaga Kos, Pembersih, dan Pengelola Harian')

@section('content')
    <section class="stats-grid">
        <div class="stat-card">
            <small>Status Kamar ({{ $totalKamar }} Total)</small>
            <strong>{{ $kamarTerisi }} Terisi · {{ $kamarTersedia }} Kosong</strong>
            <small style="margin-top:4px;">{{ $kamarBookedDp }} Booked DP · {{ $kamarMaintenance }} Perbaikan</small>
=======
@extends('layouts.petugas')

@section('page-title', 'Dashboard Petugas')
@section('page-subtitle', 'Pantau aktivitas dan operasional KosHaven')

@section('content')

@php
    $totalKamar = $totalKamar ?? 0;
    $totalPenghuni = $totalPenghuni ?? 0;
    $tagihanBelumDibayar = $tagihanBelumDibayar ?? 0;
    $pembayaranBulanIni = $pembayaranBulanIni ?? 0;
    $nominalPembayaranBulanIni = $nominalPembayaranBulanIni ?? 0;

    $kamarTerisi = $kamarTerisi ?? 0;
    $kamarKosong = $kamarKosong ?? 0;
    $kamarMaintenance = $kamarMaintenance ?? 0;
    $persentaseTerisi = max(0, min(100, (int) ($persentaseTerisi ?? 0)));

    $aktivitasTerbaru = $aktivitasTerbaru ?? collect();
    $penghuniTerbaru = $penghuniTerbaru ?? collect();
    $tagihanTerbaru = $tagihanTerbaru ?? collect();
@endphp

<div class="pt-dashboard">

    {{-- SAPAAN PETUGAS --}}
    <section class="pt-welcome">
        <div class="pt-welcome-content">
            <span class="pt-eyebrow">
                <i class="bi bi-stars"></i>
                PETUGAS KOSHAVEN
            </span>

            <h2>
                Selamat Datang,
                {{ auth()->user()->name ?? 'Petugas' }}!
            </h2>

            <p>
                Pantau aktivitas kos, periksa kondisi kamar, dan bantu
                memastikan seluruh kegiatan operasional KosHaven berjalan
                dengan baik.
            </p>

            <div class="pt-welcome-date">
                <i class="bi bi-calendar3"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="pt-welcome-decoration" aria-hidden="true">
            <i class="bi bi-buildings"></i>
        </div>
    </section>

    {{-- RINGKASAN OPERASIONAL --}}
    <section class="pt-section">
        <div class="pt-section-heading">
            <div>
                <h2>Ringkasan Operasional</h2>
                <p>Gambaran umum kondisi kos saat ini</p>
            </div>
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        </div>
        <div class="stat-card">
            <small>Menunggu Verifikasi Bayar</small>
            <strong>{{ $pembayaranMenunggu->count() }}</strong>
            <small style="margin-top:4px;"><a href="{{ route('petugas.pembayaran.index') }}" style="color:var(--gold-light);text-decoration:underline;">Buka Verifikasi &rarr;</a></small>
        </div>
        <div class="stat-card">
            <small>Keluhan Masuk / Diproses</small>
            <strong>{{ $keluhanAktif->count() }}</strong>
            <small style="margin-top:4px;"><a href="{{ route('petugas.aktivitas.index') }}" style="color:var(--gold-light);text-decoration:underline;">Tangani Keluhan &rarr;</a></small>
        </div>
        <div class="stat-card">
            <small>Pengajuan Berhenti &amp; Peninjauan</small>
            <strong>{{ $pemberhentianMenunggu->count() + $peninjauanAktif->count() + $dpLewatJadwal->count() }}</strong>
            <small style="margin-top:4px;"><a href="{{ route('petugas.penghuni.index') }}" style="color:var(--gold-light);text-decoration:underline;">Tinjau Sekarang &rarr;</a></small>
        </div>
    </section>

<<<<<<< HEAD
    <div class="grid-2">
        <!-- 3 PILAR TUGAS PETUGAS -->
        <section class="panel">
            <div class="panel-head">
                <h3><i class="bi bi-fire"></i> Status Dapur Bersama &amp; Gas (Pembersih)</h3>
                <a href="{{ route('petugas.kamar.index') }}#dapur-gas" class="btn btn-outline">Update Dapur/Gas</a>
            </div>
            @if($dapurTerbaru)
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:12px;">
                    <div style="padding:10px;border-radius:10px;background:var(--bg-deep);">
                        <small style="color:var(--muted);">Gas Elpiji</small>
                        <div style="font-weight:700;margin-top:3px;color:{{ $dapurTerbaru->status_gas === 'tersedia' ? 'var(--green)' : 'var(--red)' }};">{{ ucfirst($dapurTerbaru->status_gas) }}</div>
                    </div>
                    <div style="padding:10px;border-radius:10px;background:var(--bg-deep);">
                        <small style="color:var(--muted);">Kompor</small>
                        <div style="font-weight:700;margin-top:3px;">{{ ucfirst(str_replace('_', ' ', $dapurTerbaru->status_kompor)) }}</div>
                    </div>
                    <div style="padding:10px;border-radius:10px;background:var(--bg-deep);">
                        <small style="color:var(--muted);">Kebersihan</small>
                        <div style="font-weight:700;margin-top:3px;">{{ ucfirst(str_replace('_', ' ', $dapurTerbaru->status_kebersihan)) }}</div>
                    </div>
                </div>
                <p style="font-size:12px;color:var(--muted);">Terakhir dicek: {{ $dapurTerbaru->created_at?->format('d/m/Y H:i') }} · {{ $dapurTerbaru->catatan ?: 'Tidak ada catatan khusus.' }}</p>
            @else
                <p style="font-size:13px;color:var(--muted);">Belum ada pencatatan pengecekan dapur &amp; gas. Lakukan inspeksi awal di menu Kamar &amp; Dapur.</p>
            @endif
        </section>

        <!-- PENGAWASAN HUNIAN / PENJAGA KOS -->
        <section class="panel">
            <div class="panel-head">
                <h3><i class="bi bi-eye"></i> Peninjauan Penjaga Kos</h3>
                <a href="{{ route('petugas.penghuni.index') }}" class="btn btn-outline">Kelola Peninjauan</a>
            </div>
            @if($dpLewatJadwal->isNotEmpty())
                <div class="alert alert-error" style="margin-bottom:10px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><strong>{{ $dpLewatJadwal->count() }} user DP belum check-in melewati tanggal penempatan!</strong> Segera lakukan peninjauan.</div>
                </div>
            @endif
            @if($pemberhentianMenunggu->isNotEmpty())
                <p style="font-size:13px;margin-bottom:8px;">
                    <span class="badge badge-yellow">{{ $pemberhentianMenunggu->count() }} Pengajuan Berhenti Ngekos</span> menunggu peninjauan Anda.
                </p>
            @endif
            <p style="font-size:12.5px;color:var(--muted);">
                User aktif: <strong style="color:var(--text);">{{ $penghuniAktif->count() }}</strong> · Menunggu check-in DP: <strong style="color:var(--text);">{{ $dpMenungguPenempatan->count() }}</strong> · Peninjauan aktif: <strong style="color:var(--text);">{{ $peninjauanAktif->count() }}</strong>.
            </p>
        </section>
    </div>

    <!-- KELUHAN TERBARU -->
    <section class="panel">
        <div class="panel-head">
            <h3><i class="bi bi-tools"></i> Keluhan Masuk (Pengelola)</h3>
            <a href="{{ route('petugas.aktivitas.index') }}" class="btn btn-gold">Semua Keluhan &amp; Tugas</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Kamar / Area</th>
                        <th>Keluhan</th>
                        <th>Bukti Foto</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($keluhanAktif->take(5) as $k)
                        <tr>
                            <td><strong>{{ $k->user?->name ?? '-' }}</strong><br><small style="color:var(--muted);">{{ $k->user?->kode_identitas }}</small></td>
                            <td>{{ $k->kamar?->nomor_kamar ?? 'Area Umum / Dapur' }}</td>
                            <td><strong>{{ $k->judul }}</strong><br><small style="color:var(--muted);">{{ $k->deskripsi }}</small></td>
                            <td>
                                @if($k->foto)
                                    <a href="{{ route('keluhan.foto', $k) }}" target="_blank" style="color:var(--gold-light);text-decoration:underline;">Lihat Foto</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td><span class="badge badge-yellow">{{ ucfirst($k->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="color:var(--muted);text-align:center;">Tidak ada keluhan aktif saat ini.</td></tr>
=======
        <div class="pt-stats-grid">

            <article class="pt-stat-card">
                <div class="pt-stat-information">
                    <span>Total Kamar</span>
                    <strong>{{ number_format($totalKamar, 0, ',', '.') }}</strong>
                    <small>Seluruh kamar kos</small>
                </div>

                <div class="pt-stat-icon pt-icon-green">
                    <i class="bi bi-door-closed-fill"></i>
                </div>
            </article>

            <article class="pt-stat-card">
                <div class="pt-stat-information">
                    <span>Total Penghuni Aktif</span>
                    <strong>{{ number_format($totalPenghuni, 0, ',', '.') }}</strong>
                    <small>Penghuni yang sedang menempati kos</small>
                </div>

                <div class="pt-stat-icon pt-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
            </article>

            <article class="pt-stat-card">
                <div class="pt-stat-information">
                    <span>Tagihan Belum Dibayar</span>
                    <strong>{{ number_format($tagihanBelumDibayar, 0, ',', '.') }}</strong>
                    <small>Tagihan yang perlu dipantau</small>
                </div>

                <div class="pt-stat-icon pt-icon-red">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
            </article>

            {{-- PEMBAYARAN BULAN INI --}}
            <article class="pt-stat-card pt-payment-card">
                <div class="pt-stat-information">
                    <span>Pembayaran Bulan Ini</span>

                    <strong>
                        {{ number_format($pembayaranBulanIni, 0, ',', '.') }}
                    </strong>

                    <small>
                        Transaksi disetujui
                        {{ now()->translatedFormat('F Y') }}
                    </small>

                    <div class="pt-payment-nominal">
                        <span>Total nominal diterima</span>
                        <strong>
                            Rp{{ number_format($nominalPembayaranBulanIni, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                <div class="pt-stat-icon pt-icon-gold">
                    <i class="bi bi-wallet2"></i>
                </div>
            </article>

        </div>
    </section>

    {{-- STATUS KAMAR DAN AKTIVITAS --}}
    <section class="pt-main-grid">

        {{-- STATUS KAMAR --}}
        <article class="pt-panel">
            <div class="pt-panel-heading">
                <div>
                    <h3>Status Kamar</h3>
                    <p>Informasi kondisi kamar kos</p>
                </div>

                <a href="{{ route('petugas.kamar.index') }}"
                   class="pt-text-link">
                    Lihat Detail
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="pt-room-summary">

                <div class="pt-room-box pt-room-occupied">
                    <div class="pt-room-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                    <strong>{{ number_format($kamarTerisi, 0, ',', '.') }}</strong>
                    <span>Terisi</span>
                </div>

                <div class="pt-room-box pt-room-empty">
                    <div class="pt-room-icon">
                        <i class="bi bi-door-open-fill"></i>
                    </div>

                    <strong>{{ number_format($kamarKosong, 0, ',', '.') }}</strong>
                    <span>Kosong / Tersedia</span>
                </div>

                <div class="pt-room-box pt-room-maintenance">
                    <div class="pt-room-icon">
                        <i class="bi bi-tools"></i>
                    </div>

                    <strong>{{ number_format($kamarMaintenance, 0, ',', '.') }}</strong>
                    <span>Perbaikan</span>
                </div>

            </div>

            <div class="pt-room-progress">
                <div class="pt-progress-heading">
                    <span>Persentase Kamar Terisi</span>
                    <strong>{{ $persentaseTerisi }}%</strong>
                </div>

                <div class="pt-progress-track"
                     role="progressbar"
                     aria-label="Persentase kamar terisi"
                     aria-valuenow="{{ $persentaseTerisi }}"
                     aria-valuemin="0"
                     aria-valuemax="100">

                    <div class="pt-progress-fill"
                         style="width: {{ $persentaseTerisi }}%">
                    </div>
                </div>

                <p>
                    {{ $kamarTerisi }} dari {{ $totalKamar }} kamar
                    sedang terisi.
                </p>
            </div>
        </article>

        {{-- AKTIVITAS TERBARU --}}
        <article class="pt-panel">
            <div class="pt-panel-heading">
                <div>
                    <h3>Aktivitas Terbaru</h3>
                    <p>Catatan kegiatan operasional</p>
                </div>

                @if(Route::has('petugas.aktivitas.index'))
                    <a href="{{ route('petugas.aktivitas.index') }}"
                       class="pt-text-link">
                        Lihat Semua
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                @endif
            </div>

            <div class="pt-activity-list">

                @forelse($aktivitasTerbaru as $aktivitas)

                    <div class="pt-activity-item">
                        <div class="pt-activity-icon">
                            <i class="bi bi-activity"></i>
                        </div>

                        <div class="pt-activity-info">
                            <strong>
                                {{ $aktivitas->title ?? 'Aktivitas Petugas' }}
                            </strong>

                            <p>
                                {{ $aktivitas->description
                                    ?: ($aktivitas->category ?? 'Aktivitas operasional') }}
                            </p>

                            <small>
                                <i class="bi bi-clock"></i>
                                {{ $aktivitas->created_at
                                    ? $aktivitas->created_at->diffForHumans()
                                    : 'Waktu tidak tersedia' }}
                            </small>
                        </div>
                    </div>

                @empty

                    <div class="pt-empty-state">
                        <div class="pt-empty-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <strong>Belum Ada Aktivitas</strong>

                        <p>
                            Aktivitas operasional Petugas akan ditampilkan
                            di bagian ini.
                        </p>
                    </div>

                @endforelse

            </div>
        </article>

    </section>

    {{-- DATA PENGHUNI TERBARU --}}
    <section class="pt-table-panel">

        <div class="pt-panel-heading">
            <div>
                <h3>Data Penghuni Terbaru</h3>
                <p>Daftar penghuni dengan kontrak aktif</p>
            </div>

            <a href="{{ route('petugas.penghuni.index') }}"
               class="pt-text-link">
                Lihat Semua
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        <div class="pt-table-responsive">
            <table class="pt-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA PENGHUNI</th>
                        <th>NOMOR KAMAR</th>
                        <th>NOMOR HP</th>
                        <th>TANGGAL MASUK</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penghuniTerbaru as $index => $kontrak)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="pt-person-cell">
                                    <div class="pt-person-avatar">
                                        {{ strtoupper(substr(
                                            $kontrak->user->name ?? 'P',
                                            0,
                                            1
                                        )) }}
                                    </div>

                                    <strong>
                                        {{ $kontrak->user->name ?? 'Pengguna' }}
                                    </strong>
                                </div>
                            </td>

                            <td>
                                {{ $kontrak->kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td>
                                {{ $kontrak->user->phone ?? '-' }}
                            </td>

                            <td>
                                {{ $kontrak->tanggal_mulai
                                    ? $kontrak->tanggal_mulai->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="pt-status pt-status-active">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Aktif
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="pt-table-empty">
                                    <i class="bi bi-people"></i>
                                    <strong>Belum Ada Penghuni Aktif</strong>
                                    <span>
                                        Data penghuni akan muncul setelah
                                        terdapat kontrak aktif.
                                    </span>
                                </div>
                            </td>
                        </tr>

>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
<<<<<<< HEAD
@endsection
=======

    {{-- PEMANTAUAN TAGIHAN --}}
    <section class="pt-table-panel">

        <div class="pt-panel-heading">
            <div>
                <h3>Pemantauan Tagihan Bulanan</h3>
                <p>Informasi tagihan penghuni terbaru</p>
            </div>

            <a href="{{ route('petugas.tagihan.index') }}"
               class="pt-text-link">
                Lihat Semua
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        <div class="pt-table-responsive">
            <table class="pt-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA PENGHUNI</th>
                        <th>NOMOR KAMAR</th>
                        <th>JUMLAH TAGIHAN</th>
                        <th>JATUH TEMPO</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tagihanTerbaru as $index => $tagihan)

                        @php
                            $namaPenghuni =
                                $tagihan->contract?->user?->name
                                ?? $tagihan->booking?->user?->name
                                ?? 'Pengguna';

                            $nomorKamar =
                                $tagihan->contract?->kamar?->nomor_kamar
                                ?? $tagihan->booking?->kamar?->nomor_kamar
                                ?? '-';

                            $statusTagihan = $tagihan->status ?? '';

                            $statusLabels = [
                                'belum_dibayar' => 'Belum Dibayar',
                                'dibayar_sebagian' => 'Dibayar Sebagian',
                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                'lunas' => 'Lunas',
                                'terlambat' => 'Terlambat',
                                'dibatalkan' => 'Dibatalkan',
                            ];

                            $statusLabel = $statusLabels[$statusTagihan]
                                ?? ucfirst(str_replace('_', ' ', $statusTagihan));

                            if ($statusTagihan === 'lunas') {
                                $statusClass = 'pt-status-paid';
                            } elseif (in_array($statusTagihan, [
                                'menunggu_verifikasi',
                                'dibayar_sebagian'
                            ])) {
                                $statusClass = 'pt-status-process';
                            } elseif ($statusTagihan === 'dibatalkan') {
                                $statusClass = 'pt-status-cancelled';
                            } else {
                                $statusClass = 'pt-status-unpaid';
                            }

                            $jumlahTagihan =
                                (float) ($tagihan->jumlah ?? 0)
                                + (float) ($tagihan->denda ?? 0);
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong class="pt-table-name">
                                    {{ $namaPenghuni }}
                                </strong>
                            </td>

                            <td>{{ $nomorKamar }}</td>

                            <td class="pt-money">
                                Rp{{ number_format($jumlahTagihan, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $tagihan->tanggal_jatuh_tempo
                                    ? $tagihan->tanggal_jatuh_tempo->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="pt-status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="pt-table-empty">
                                    <i class="bi bi-receipt"></i>
                                    <strong>Belum Ada Data Tagihan</strong>
                                    <span>
                                        Data tagihan akan ditampilkan
                                        ketika sudah tersedia.
                                    </span>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@endsection

@push('styles')
<style>
/* =========================================================
   KOSHAVEN PETUGAS DASHBOARD
   PALET RESMI MENGIKUTI HOME.BLADE.PHP
========================================================= */

.pt-dashboard {
    --pt-primary: #24483D;
    --pt-primary-dark: #18372E;
    --pt-green-soft: #527665;
    --pt-green-pale: #EAF1EB;

    --pt-cream: #F5F3EB;
    --pt-white: #FFFFFF;
    --pt-gold: #C69B62;

    --pt-text: #24332D;
    --pt-muted: #75817A;
    --pt-border: #E5E9E3;

    --pt-green: #397C59;
    --pt-red: #B96D67;
    --pt-orange: #A9824E;
    --pt-blue: #527665;

    width: 100%;
    max-width: 1650px;
    min-height: 100%;
    margin: 0 auto;
    padding: 30px 35px;
    color: var(--pt-text);
    background: var(--pt-cream);
    font-family: 'DM Sans', sans-serif;
}

.pt-dashboard *,
.pt-dashboard *::before,
.pt-dashboard *::after {
    box-sizing: border-box;
}

/* WELCOME */

.pt-welcome {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    min-height: 205px;
    padding: 30px 34px;
    margin-bottom: 30px;
    overflow: hidden;
    color: var(--pt-white);
    background: linear-gradient(
        110deg,
        var(--pt-primary-dark),
        var(--pt-primary)
    );
    border: 1px solid rgba(36, 72, 61, .12);
    border-radius: 22px;
    box-shadow: 0 18px 50px rgba(28, 55, 44, .13);
}

.pt-welcome::before,
.pt-welcome::after {
    position: absolute;
    content: "";
    border: 1px solid rgba(255, 255, 255, .12);
    border-radius: 50%;
    pointer-events: none;
}

.pt-welcome::before {
    width: 260px;
    height: 260px;
    top: -160px;
    right: 80px;
}

.pt-welcome::after {
    width: 190px;
    height: 190px;
    right: -55px;
    bottom: -125px;
}

.pt-welcome-content {
    position: relative;
    z-index: 2;
    max-width: 720px;
}

.pt-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 13px;
    color: #E5D0AF;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.pt-welcome h2 {
    margin: 0 0 10px;
    color: var(--pt-white);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 29px;
    font-weight: 800;
    line-height: 1.35;
}

.pt-welcome p {
    max-width: 610px;
    margin: 0;
    color: #E1EAE4;
    font-size: 12px;
    line-height: 1.8;
}

.pt-welcome-date {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 17px;
    padding: 8px 12px;
    color: #F0E2CA;
    background: rgba(255, 255, 255, .09);
    border: 1px solid rgba(255, 255, 255, .12);
    border-radius: 10px;
    font-size: 10px;
}

.pt-welcome-decoration {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 125px;
    height: 125px;
    flex-shrink: 0;
    color: rgba(255, 255, 255, .32);
    font-size: 78px;
}

/* SECTION */

.pt-section {
    margin-bottom: 29px;
}

.pt-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 17px;
}

.pt-section-heading h2 {
    margin: 0;
    color: var(--pt-primary-dark);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 21px;
    font-weight: 800;
}

.pt-section-heading p {
    margin: 5px 0 0;
    color: var(--pt-muted);
    font-size: 11px;
}

/* STATISTICS */

.pt-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.pt-stat-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-width: 0;
    min-height: 132px;
    padding: 21px;
    background: var(--pt-white);
    border: 1px solid var(--pt-border);
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(28, 55, 44, .055);
    transition: transform .2s ease, box-shadow .2s ease;
}

.pt-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 30px rgba(28, 55, 44, .09);
}

.pt-stat-information {
    min-width: 0;
}

.pt-stat-information span {
    display: block;
    margin-bottom: 10px;
    color: var(--pt-muted);
    font-size: 11px;
    line-height: 1.5;
}

.pt-stat-information strong {
    display: block;
    color: var(--pt-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 29px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.pt-stat-information small {
    display: block;
    margin-top: 7px;
    color: var(--pt-muted);
    font-size: 9px;
    line-height: 1.5;
}

.pt-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 47px;
    height: 47px;
    flex-shrink: 0;
    border-radius: 14px;
    font-size: 20px;
}

.pt-icon-green {
    color: var(--pt-primary);
    background: var(--pt-green-pale);
}

.pt-icon-blue {
    color: var(--pt-green-soft);
    background: #EEF3EF;
}

.pt-icon-red {
    color: var(--pt-red);
    background: #F7ECE9;
}

.pt-icon-gold {
    color: #A9824E;
    background: #F5EFE4;
}

/* NOMINAL PEMBAYARAN */

.pt-payment-card {
    align-items: flex-start;
}

.pt-payment-card .pt-stat-icon {
    margin-top: 3px;
}

.pt-payment-nominal {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid var(--pt-border);
}

.pt-payment-nominal span {
    display: block;
    margin-bottom: 5px;
    color: var(--pt-muted);
    font-size: 9px;
    line-height: 1.4;
}

.pt-payment-nominal strong {
    display: block;
    color: var(--pt-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

/* MAIN GRID */

.pt-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
    gap: 20px;
    margin-bottom: 24px;
}

.pt-panel,
.pt-table-panel {
    min-width: 0;
    padding: 23px;
    background: var(--pt-white);
    border: 1px solid var(--pt-border);
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(28, 55, 44, .055);
}

.pt-table-panel {
    margin-bottom: 22px;
}

.pt-panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 21px;
}

.pt-panel-heading h3 {
    margin: 0;
    color: var(--pt-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 17px;
    font-weight: 800;
}

.pt-panel-heading p {
    margin: 5px 0 0;
    color: var(--pt-muted);
    font-size: 10px;
    line-height: 1.6;
}

.pt-text-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
    color: var(--pt-primary);
    font-size: 10px;
    font-weight: 700;
    transition: color .2s ease;
}

.pt-text-link:hover {
    color: var(--pt-gold);
}

/* ROOM SUMMARY */

.pt-room-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}

.pt-room-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 0;
    padding: 19px 9px;
    text-align: center;
    border: 1px solid transparent;
    border-radius: 14px;
}

.pt-room-icon {
    margin-bottom: 8px;
    font-size: 17px;
}

.pt-room-box strong {
    display: block;
    margin-bottom: 5px;
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 27px;
    font-weight: 800;
}

.pt-room-box span {
    font-size: 10px;
    line-height: 1.5;
}

.pt-room-occupied {
    color: #397C59;
    background: #EAF4ED;
    border-color: #DCE9DE;
}

.pt-room-empty {
    color: var(--pt-primary);
    background: var(--pt-green-pale);
    border-color: #DCE8DF;
}

.pt-room-maintenance {
    color: #A9824E;
    background: #F8F1E5;
    border-color: #EFE3D1;
}

/* ROOM PROGRESS */

.pt-room-progress {
    margin-top: 25px;
}

.pt-progress-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
    color: var(--pt-muted);
    font-size: 10px;
}

.pt-progress-heading strong {
    color: var(--pt-primary);
    font-size: 12px;
}

.pt-progress-track {
    width: 100%;
    height: 9px;
    overflow: hidden;
    background: #E8EDE8;
    border-radius: 20px;
}

.pt-progress-fill {
    height: 100%;
    background: linear-gradient(
        90deg,
        var(--pt-green-soft),
        var(--pt-primary)
    );
    border-radius: inherit;
    transition: width .5s ease;
}

.pt-room-progress > p {
    margin: 9px 0 0;
    color: var(--pt-muted);
    font-size: 9px;
}

/* ACTIVITY */

.pt-activity-list {
    display: flex;
    flex-direction: column;
}

.pt-activity-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid var(--pt-border);
}

.pt-activity-item:first-child {
    padding-top: 0;
}

.pt-activity-item:last-child {
    padding-bottom: 0;
    border-bottom: none;
}

.pt-activity-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    color: var(--pt-primary);
    background: var(--pt-green-pale);
    border-radius: 12px;
    font-size: 16px;
}

.pt-activity-info {
    min-width: 0;
}

.pt-activity-info strong {
    display: block;
    margin-bottom: 5px;
    color: var(--pt-text);
    font-size: 11px;
    font-weight: 700;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.pt-activity-info p {
    margin: 0 0 6px;
    color: var(--pt-muted);
    font-size: 10px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.pt-activity-info small {
    color: #8B968F;
    font-size: 9px;
}

.pt-activity-info small i {
    margin-right: 4px;
}

.pt-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 190px;
    padding: 20px;
    text-align: center;
}

.pt-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    margin-bottom: 12px;
    color: var(--pt-primary);
    background: var(--pt-green-pale);
    border-radius: 50%;
    font-size: 20px;
}

.pt-empty-state strong {
    color: var(--pt-primary);
    font-size: 12px;
}

.pt-empty-state p {
    max-width: 230px;
    margin: 7px 0 0;
    color: var(--pt-muted);
    font-size: 10px;
    line-height: 1.7;
}

/* TABLE */

.pt-table-responsive {
    width: 100%;
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #C9D5CC transparent;
    -webkit-overflow-scrolling: touch;
}

.pt-table {
    width: 100%;
    min-width: 720px;
    border-collapse: collapse;
}

.pt-table th {
    padding: 14px 13px;
    color: var(--pt-primary);
    background: var(--pt-green-pale);
    text-align: left;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .45px;
    white-space: nowrap;
}

.pt-table th:first-child {
    border-radius: 9px 0 0 9px;
}

.pt-table th:last-child {
    border-radius: 0 9px 9px 0;
}

.pt-table td {
    padding: 14px 13px;
    color: var(--pt-muted);
    border-bottom: 1px solid var(--pt-border);
    font-size: 10px;
    white-space: nowrap;
}

.pt-table tbody tr {
    transition: background .2s ease;
}

.pt-table tbody tr:hover {
    background: #F8FAF7;
}

.pt-table tbody tr:last-child td {
    border-bottom: none;
}

.pt-person-cell {
    display: flex;
    align-items: center;
    gap: 9px;
}

.pt-person-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    flex-shrink: 0;
    color: var(--pt-primary);
    background: var(--pt-green-pale);
    border-radius: 50%;
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 800;
}

.pt-person-cell strong,
.pt-table-name {
    color: var(--pt-primary);
    font-size: 10px;
    font-weight: 700;
}

.pt-money {
    color: var(--pt-primary) !important;
    font-weight: 700;
}

/* STATUS */

.pt-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.pt-status-active,
.pt-status-paid {
    color: #397C59;
    background: #EAF4ED;
}

.pt-status-unpaid {
    color: #B96D67;
    background: #F7ECE9;
}

.pt-status-process {
    color: #A9824E;
    background: #F5EFE4;
}

.pt-status-cancelled {
    color: #737D76;
    background: #EEF1ED;
}

.pt-table-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 145px;
    padding: 20px;
    text-align: center;
}

.pt-table-empty i {
    color: #9AA79E;
    font-size: 24px;
}

.pt-table-empty strong {
    color: var(--pt-primary);
    font-size: 11px;
}

.pt-table-empty span {
    color: var(--pt-muted);
    font-size: 9px;
}

/* TABLET */

@media (max-width: 1250px) {
    .pt-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .pt-main-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 900px) {
    .pt-dashboard {
        padding: 27px 25px;
    }

    .pt-welcome {
        min-height: 185px;
    }
}

/* MOBILE */

@media (max-width: 600px) {
    .pt-dashboard {
        padding: 21px 15px;
    }

    .pt-welcome {
        min-height: auto;
        padding: 24px 20px;
        margin-bottom: 25px;
    }

    .pt-welcome h2 {
        font-size: 22px;
    }

    .pt-welcome p {
        font-size: 10px;
    }

    .pt-welcome-decoration {
        width: 55px;
        height: 65px;
        font-size: 42px;
    }

    .pt-welcome-date {
        font-size: 9px;
    }

    .pt-section-heading h2 {
        font-size: 19px;
    }

    .pt-stats-grid {
        grid-template-columns: 1fr;
        gap: 11px;
    }

    .pt-stat-card {
        min-height: 105px;
        padding: 17px;
    }

    .pt-stat-information strong {
        font-size: 25px;
    }

    .pt-stat-icon {
        width: 42px;
        height: 42px;
        font-size: 18px;
    }

    .pt-payment-nominal strong {
        font-size: 15px;
    }

    .pt-main-grid {
        gap: 15px;
        margin-bottom: 18px;
    }

    .pt-panel,
    .pt-table-panel {
        padding: 17px;
    }

    .pt-panel-heading {
        align-items: flex-start;
        margin-bottom: 17px;
    }

    .pt-panel-heading h3 {
        font-size: 16px;
    }

    .pt-panel-heading p {
        font-size: 9px;
    }

    .pt-text-link {
        padding-top: 4px;
        font-size: 9px;
    }

    .pt-room-summary {
        gap: 7px;
    }

    .pt-room-box {
        padding: 14px 5px;
    }

    .pt-room-box strong {
        font-size: 23px;
    }

    .pt-room-box span {
        font-size: 9px;
    }

    .pt-room-icon {
        font-size: 15px;
    }

    .pt-table {
        min-width: 690px;
    }
}

/* HP SANGAT KECIL */

@media (max-width: 380px) {
    .pt-dashboard {
        padding-right: 11px;
        padding-left: 11px;
    }

    .pt-welcome {
        padding: 21px 16px;
    }

    .pt-welcome h2 {
        font-size: 19px;
    }

    .pt-welcome-decoration {
        width: 38px;
        font-size: 32px;
    }

    .pt-panel,
    .pt-table-panel {
        padding: 14px;
    }

    .pt-panel-heading h3 {
        font-size: 14px;
    }

    .pt-room-summary {
        grid-template-columns: 1fr;
    }

    .pt-room-box {
        padding: 13px;
    }
}

/* AKSESIBILITAS */

@media (prefers-reduced-motion: reduce) {
    .pt-dashboard *,
    .pt-dashboard *::before,
    .pt-dashboard *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
@endpush
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
