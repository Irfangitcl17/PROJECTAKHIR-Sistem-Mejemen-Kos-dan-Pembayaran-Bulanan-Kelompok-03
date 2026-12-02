
@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Selamat datang di pusat pengelolaan KosHaven.')

@section('admin-menu')
    @if(Route::has('admin.pengguna.index'))
        <a href="{{ route('admin.pengguna.index') }}"
           class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Manajemen Pengguna</span>
        </a>
    @endif
@endsection

@section('topbar-actions')
    <div class="ad-topbar-actions">
        <div class="ad-date-display">
            <i class="bi bi-calendar3"></i>
            <span id="currentDate"></span>
        </div>

        <button class="ad-icon-button"
                type="button"
                id="notificationButton"
                aria-label="Notifikasi">
            <i class="bi bi-bell"></i>
            <span class="ad-notification-dot"></span>
        </button>
    </div>
@endsection

@section('content')

@php
    // ==========================================
    // DEFAULT DATA
    // ==========================================

    $totalKamar = $totalKamar ?? 0;
    $totalPenghuni = $totalPenghuni ?? 0;
    $totalTagihanBelumLunas = $totalTagihanBelumLunas ?? 0;
    $totalPembayaranDiterima = $totalPembayaranDiterima ?? 0;

    $kamarTerisi = $kamarTerisi ?? 0;
    $kamarTersedia = $kamarTersedia ?? 0;
    $kamarMaintenance = $kamarMaintenance ?? 0;
    $totalPendapatan = $totalPendapatan ?? 0;

    // Booking
    $totalBooking = $totalBooking ?? 0;
    $totalBookingMenunggu = $totalBookingMenunggu ?? 0;
    $totalBookingDisetujui = $totalBookingDisetujui ?? 0;
    $totalBookingDitolak = $totalBookingDitolak ?? 0;
    $totalBookingDibatalkan = $totalBookingDibatalkan ?? 0;
    $totalBookingSelesai = $totalBookingSelesai ?? 0;

    $bookingTerbaru = $bookingTerbaru ?? collect();
    $bookingMenungguTerbaru = $bookingMenungguTerbaru ?? collect();

    // Tagihan
    $totalTagihan = $totalTagihan ?? 0;
    $totalTagihanTerlambat = $totalTagihanTerlambat ?? 0;
    $totalTagihanMenungguVerifikasi = $totalTagihanMenungguVerifikasi ?? 0;
    $totalTagihanDibayarSebagian = $totalTagihanDibayarSebagian ?? 0;
    $totalTagihanLunas = $totalTagihanLunas ?? 0;

    $tagihanTerbaru = $tagihanTerbaru ?? collect();

    // Pembayaran
    $totalPembayaranMenunggu = $totalPembayaranMenunggu ?? 0;

    // Aktivitas dan pembayaran
    $aktivitasTerbaru = $aktivitasTerbaru ?? collect();
    $pembayaranTerbaru = $pembayaranTerbaru ?? collect();

    // Grafik
    $chart6Bulan = $chart6Bulan ?? [
        'labels' => [],
        'pembayaran' => [],
        'tagihan' => [],
    ];

    $chart12Bulan = $chart12Bulan ?? [
        'labels' => [],
        'pembayaran' => [],
        'tagihan' => [],
    ];

    // Helper tampilan status
    $statusLabel = function ($status) {
        return ucfirst(str_replace('_', ' ', $status ?? '-'));
    };

    $statusClass = function ($status) {
        return match (strtolower($status ?? '')) {
            'disetujui', 'lunas', 'selesai' => 'ad-status-success',
            'ditolak', 'dibatalkan', 'terlambat' => 'ad-status-danger',
            default => 'ad-status-warning',
        };
    };
@endphp

<div class="ad-dashboard">

    {{-- ==========================================
         WELCOME
    =========================================== --}}
    <section class="ad-welcome-card">
        <div class="ad-welcome-content">
            <div class="ad-welcome-eyebrow">
                <i class="bi bi-stars"></i>
                KOSHAVEN MANAGEMENT
            </div>

            <h2 class="ad-welcome-title">
                Halo, {{ auth()->user()->name ?? 'Administrator' }}!
                <br>
                Selamat datang di <span>KosHaven.</span>
            </h2>

            <p class="ad-welcome-description">
                Kelola seluruh aktivitas kos dengan lebih mudah,
                mulai dari data kamar, penghuni, booking, tagihan,
                hingga pembayaran dalam satu dashboard.
            </p>
        </div>

        <div class="ad-welcome-date">
            <i class="bi bi-calendar2-week"></i>
            <span>Hari ini</span>
            <strong id="welcomeDate"></strong>
        </div>
    </section>

    {{-- ==========================================
         STATISTICS
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Ringkasan Dashboard</h2>
                <p>Informasi utama pengelolaan kos</p>
            </div>
        </div>

        <div class="ad-stats-grid">

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Total Kamar</span>
                    <div class="ad-stat-icon ad-icon-green">
                        <i class="bi bi-door-open"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalKamar }}">
                    {{ number_format($totalKamar, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-buildings"></i>
                    Seluruh kamar terdaftar
                </div>
            </article>

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Total Penghuni</span>
                    <div class="ad-stat-icon ad-icon-blue">
                        <i class="bi bi-people"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalPenghuni }}">
                    {{ number_format($totalPenghuni, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-person-check"></i>
                    Penghuni aktif
                </div>
            </article>

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Tagihan Belum Lunas</span>
                    <div class="ad-stat-icon ad-icon-red">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalTagihanBelumLunas }}">
                    {{ number_format($totalTagihanBelumLunas, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-clock-history"></i>
                    Menunggu penyelesaian
                </div>
            </article>

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Pembayaran Diterima</span>
                    <div class="ad-stat-icon ad-icon-gold">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalPembayaranDiterima }}">
                    {{ number_format($totalPembayaranDiterima, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-check-circle"></i>
                    Pembayaran disetujui
                </div>
            </article>

        </div>
    </section>

    {{-- ==========================================
         CHARTS
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Analisis Keuangan & Kamar</h2>
                <p>Pantau perkembangan pembayaran dan kondisi kamar</p>
            </div>
        </div>

        <div class="ad-charts-grid">

            <article class="ad-panel">
                <div class="ad-panel-header">
                    <div>
                        <h3>Grafik Pembayaran</h3>
                        <p>Perbandingan jumlah pembayaran dan tagihan</p>
                    </div>

                    <select class="ad-chart-filter"
                            id="paymentFilter"
                            aria-label="Periode grafik pembayaran">
                        <option value="6">6 Bulan</option>
                        <option value="12">12 Bulan</option>
                    </select>
                </div>

                <div class="ad-chart-container">
                    <canvas id="paymentChart"></canvas>
                </div>
            </article>

            <article class="ad-panel">
                <div class="ad-panel-header">
                    <div>
                        <h3>Status Kamar</h3>
                        <p>Ringkasan kondisi kamar saat ini</p>
                    </div>
                </div>

                <div class="ad-room-chart-container">
                    <canvas id="roomChart"></canvas>
                </div>

                <div class="ad-room-legend">
                    <div class="ad-legend-item">
                        <div class="ad-legend-left">
                            <span class="ad-legend-dot ad-dot-occupied"></span>
                            Kamar Terisi
                        </div>
                        <strong>{{ number_format($kamarTerisi, 0, ',', '.') }}</strong>
                    </div>

                    <div class="ad-legend-item">
                        <div class="ad-legend-left">
                            <span class="ad-legend-dot ad-dot-available"></span>
                            Kamar Tersedia
                        </div>
                        <strong>{{ number_format($kamarTersedia, 0, ',', '.') }}</strong>
                    </div>

                    <div class="ad-legend-item">
                        <div class="ad-legend-left">
                            <span class="ad-legend-dot ad-dot-maintenance"></span>
                            Maintenance
                        </div>
                        <strong>{{ number_format($kamarMaintenance, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </article>

        </div>
    </section>

    {{-- ==========================================
         INCOME
    =========================================== --}}
    <section class="ad-income-card">
        <div>
            <div class="ad-income-label">
                <i class="bi bi-graph-up-arrow"></i>
                Total Pendapatan Diterima
            </div>

            <div class="ad-income-value"
                 data-count-up="{{ (float) $totalPendapatan }}"
                 data-count-prefix="Rp ">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
        </div>

        <div class="ad-income-icon">
            <i class="bi bi-cash-stack"></i>
        </div>
    </section>

    {{-- ==========================================
         ROOM SUMMARY
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Ringkasan Kamar</h2>
                <p>Informasi ketersediaan kamar kos</p>
            </div>

            @if(Route::has('admin.kamar.index'))
                <a href="{{ route('admin.kamar.index') }}" class="ad-section-link">
                    Lihat Semua
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        <div class="ad-room-summary-grid">

            <div class="ad-room-summary-item">
                <span>Total Kamar</span>
                <strong data-count-up="{{ (int) $totalKamar }}">
                    {{ number_format($totalKamar, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ad-room-summary-item">
                <span>Kamar Terisi</span>
                <strong class="ad-summary-occupied"
                        data-count-up="{{ (int) $kamarTerisi }}">
                    {{ number_format($kamarTerisi, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ad-room-summary-item">
                <span>Kamar Tersedia</span>
                <strong class="ad-summary-available"
                        data-count-up="{{ (int) $kamarTersedia }}">
                    {{ number_format($kamarTersedia, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ad-room-summary-item">
                <span>Maintenance</span>
                <strong class="ad-summary-maintenance"
                        data-count-up="{{ (int) $kamarMaintenance }}">
                    {{ number_format($kamarMaintenance, 0, ',', '.') }}
                </strong>
            </div>

        </div>
    </section>

    {{-- ==========================================
         BOOKING SUMMARY
    =========================================== --}}
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <h2>Ringkasan Booking</h2>
                <p>Pantau permohonan pemesanan kamar dari calon penghuni</p>
            </div>

            @if(Route::has('admin.booking.index'))
                <a href="{{ route('admin.booking.index') }}" class="ad-section-link">
                    Kelola Booking
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        {{-- BOOKING COUNTERS --}}
        <div class="ad-booking-stats">

            <div class="ad-mini-stat ad-mini-pending">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <span>Menunggu</span>
                    <strong>{{ number_format($totalBookingMenunggu, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-approved">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span>Disetujui</span>
                    <strong>{{ number_format($totalBookingDisetujui, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-rejected">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <span>Ditolak</span>
                    <strong>{{ number_format($totalBookingDitolak, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-cancelled">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <div>
                    <span>Dibatalkan</span>
                    <strong>{{ number_format($totalBookingDibatalkan, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-finished">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-flag"></i>
                </div>
                <div>
                    <span>Selesai</span>
                    <strong>{{ number_format($totalBookingSelesai, 0, ',', '.') }}</strong>
                </div>
            </div>

        </div>

        {{-- PENDING BOOKING TABLE --}}
        <article class="ad-panel ad-data-panel">
            <div class="ad-panel-header">
                <div>
                    <h3>Booking Menunggu Persetujuan</h3>
                    <p>Pengajuan yang perlu diperiksa oleh Owner</p>
                </div>

                @if(Route::has('admin.booking.index'))
                    <a href="{{ route('admin.booking.index') }}" class="ad-panel-link">
                        Lihat Semua
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="ad-table-wrapper">
                <table class="ad-data-table">
                    <thead>
                        <tr>
                            <th>Nama Penghuni</th>
                            <th>Nomor Kamar</th>
                            <th>Tanggal Booking</th>
                            <th>Tanggal Masuk</th>
                            <th>Nominal DP</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookingMenungguTerbaru as $booking)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $booking->nama_penghuni ?? '-' }}
                                    </strong>
                                </td>

                                <td>{{ $booking->nomor_kamar ?? '-' }}</td>

                                <td>
                                    @if(!empty($booking->tanggal_booking))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if(!empty($booking->tanggal_masuk))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_masuk)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($booking->nominal_dp ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="ad-status ad-status-warning">
                                        Menunggu
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-calendar-check"></i>
                                        <strong>Tidak Ada Booking Menunggu</strong>
                                        <p>Pengajuan booking yang belum diproses akan muncul di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        {{-- LATEST BOOKING --}}
        <article class="ad-panel ad-data-panel ad-panel-spaced">
            <div class="ad-panel-header">
                <div>
                    <h3>Booking Terbaru</h3>
                    <p>Lima aktivitas pemesanan kamar terakhir</p>
                </div>

                @if(Route::has('admin.booking.index'))
                    <a href="{{ route('admin.booking.index') }}" class="ad-panel-link">
                        Kelola Booking
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="ad-table-wrapper">
                <table class="ad-data-table">
                    <thead>
                        <tr>
                            <th>Nama Penghuni</th>
                            <th>Kamar</th>
                            <th>Tanggal Booking</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookingTerbaru as $booking)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $booking->nama_penghuni ?? '-' }}
                                    </strong>
                                </td>

                                <td>{{ $booking->nomor_kamar ?? '-' }}</td>

                                <td>
                                    @if(!empty($booking->tanggal_booking))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if(!empty($booking->tanggal_masuk))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_masuk)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="ad-status {{ $statusClass($booking->status ?? '') }}">
                                        {{ $statusLabel($booking->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <strong>Belum Ada Data Booking</strong>
                                        <p>Data pemesanan kamar akan ditampilkan di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

    </section>

    {{-- ==========================================
         BILL SUMMARY
    =========================================== --}}
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <h2>Ringkasan Tagihan</h2>
                <p>Pantau kewajiban pembayaran seluruh penghuni</p>
            </div>

            @if(Route::has('admin.tagihan.index'))
                <a href="{{ route('admin.tagihan.index') }}" class="ad-section-link">
                    Kelola Tagihan
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        {{-- BILL COUNTERS --}}
        <div class="ad-bill-stats">

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-total">
                    <i class="bi bi-receipt"></i>
                </span>
                <div>
                    <span>Total Tagihan</span>
                    <strong>{{ number_format($totalTagihan, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-unpaid">
                    <i class="bi bi-clock-history"></i>
                </span>
                <div>
                    <span>Belum Lunas</span>
                    <strong>{{ number_format($totalTagihanBelumLunas, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-late">
                    <i class="bi bi-exclamation-circle"></i>
                </span>
                <div>
                    <span>Terlambat</span>
                    <strong>{{ number_format($totalTagihanTerlambat, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-review">
                    <i class="bi bi-hourglass"></i>
                </span>
                <div>
                    <span>Menunggu Verifikasi</span>
                    <strong>{{ number_format($totalTagihanMenungguVerifikasi, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-partial">
                    <i class="bi bi-pie-chart"></i>
                </span>
                <div>
                    <span>Dibayar Sebagian</span>
                    <strong>{{ number_format($totalTagihanDibayarSebagian, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-paid">
                    <i class="bi bi-check-circle"></i>
                </span>
                <div>
                    <span>Lunas</span>
                    <strong>{{ number_format($totalTagihanLunas, 0, ',', '.') }}</strong>
                </div>
            </div>

        </div>

        {{-- LATEST BILLS --}}
        <article class="ad-panel ad-data-panel">
            <div class="ad-panel-header">
                <div>
                    <h3>Tagihan Terbaru</h3>
                    <p>Daftar tagihan yang tercatat dalam sistem</p>
                </div>

                @if(Route::has('admin.tagihan.index'))
                    <a href="{{ route('admin.tagihan.index') }}" class="ad-panel-link">
                        Lihat Semua
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="ad-table-wrapper">
                <table class="ad-data-table">
                    <thead>
                        <tr>
                            <th>Nomor Invoice</th>
                            <th>Nama Penghuni</th>
                            <th>Kamar</th>
                            <th>Periode</th>
                            <th>Total Tagihan</th>
                            <th>Sisa Tagihan</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tagihanTerbaru as $tagihan)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $tagihan->nomor_invoice ?: 'INV-' . $tagihan->id }}
                                    </strong>
                                </td>

                                <td>{{ $tagihan->nama_penghuni ?? '-' }}</td>

                                <td>{{ $tagihan->nomor_kamar ?? '-' }}</td>

                                <td>{{ $tagihan->periode ?? '-' }}</td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($tagihan->total_kewajiban ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($tagihan->sisa_tagihan ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if(!empty($tagihan->tanggal_jatuh_tempo))
                                        {{ \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="ad-status {{ $statusClass($tagihan->status_tampilan ?? $tagihan->status ?? '') }}">
                                        {{ $statusLabel($tagihan->status_tampilan ?? $tagihan->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-receipt"></i>
                                        <strong>Belum Ada Data Tagihan</strong>
                                        <p>Tagihan penghuni akan muncul di sini setelah dibuat.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

    </section>

    {{-- ==========================================
         RECENT ACTIVITY
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Aktivitas Terbaru</h2>
                <p>Aktivitas terakhir dalam sistem KosHaven</p>
            </div>
        </div>

        <article class="ad-panel">
            <div class="ad-activity-list">

                @forelse($aktivitasTerbaru as $aktivitas)
                    @php
                        $jenisAktivitas = data_get($aktivitas, 'jenis', '');
                    @endphp

                    <div class="ad-activity-item">
                        <div class="ad-activity-icon">
                            @if($jenisAktivitas === 'pembayaran')
                                <i class="bi bi-wallet2"></i>
                            @elseif($jenisAktivitas === 'booking')
                                <i class="bi bi-calendar-check"></i>
                            @else
                                <i class="bi bi-activity"></i>
                            @endif
                        </div>

                        <div class="ad-activity-content">
                            <strong>
                                {{ data_get($aktivitas, 'nama', 'Aktivitas sistem') }}
                            </strong>

                            <p>
                                {{ data_get($aktivitas, 'keterangan', '-') }}
                            </p>

                            <span class="ad-activity-time">
                                <i class="bi bi-clock"></i>
                                @if(data_get($aktivitas, 'created_at'))
                                    {{ \Carbon\Carbon::parse(data_get($aktivitas, 'created_at'))->diffForHumans() }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>

                        @if(data_get($aktivitas, 'status'))
                            <span class="ad-status {{ $statusClass(data_get($aktivitas, 'status')) }}">
                                {{ $statusLabel(data_get($aktivitas, 'status')) }}
                            </span>
                        @endif
                    </div>

                @empty
                    <div class="ad-empty-state">
                        <i class="bi bi-inbox"></i>
                        <strong>Belum Ada Aktivitas</strong>
                        <p>Aktivitas terbaru sistem akan ditampilkan di sini.</p>
                    </div>
                @endforelse

            </div>
        </article>
    </section>

    {{-- ==========================================
         RECENT PAYMENTS
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Pembayaran Terbaru</h2>
                <p>Daftar transaksi pembayaran penghuni</p>
            </div>

            @if(Route::has('admin.pembayaran.index'))
                <a href="{{ route('admin.pembayaran.index') }}" class="ad-section-link">
                    Lihat Semua
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        <article class="ad-panel ad-payment-panel">
            <div class="ad-table-wrapper">
                <table class="ad-payment-table">
                    <thead>
                        <tr>
                            <th>Nama Penghuni</th>
                            <th>Nomor Kamar</th>
                            <th>Periode</th>
                            <th>Jenis Pembayaran</th>
                            <th>Jumlah Bayar</th>
                            <th>Tanggal Bayar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pembayaranTerbaru as $pembayaran)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $pembayaran->nama_penghuni ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $pembayaran->nomor_kamar ?? '-' }}
                                </td>

                                <td>
                                    {{ $pembayaran->periode ?? '-' }}
                                </td>

                                <td>
                                    {{ $statusLabel($pembayaran->jenis_pembayaran ?? '-') }}
                                </td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($pembayaran->jumlah_bayar ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if(!empty($pembayaran->tanggal_pembayaran))
                                        {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="ad-status {{ $statusClass($pembayaran->status ?? '') }}">
                                        {{ $statusLabel($pembayaran->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-receipt"></i>
                                        <strong>Belum Ada Data Pembayaran</strong>
                                        <p>Transaksi pembayaran akan muncul setelah tersedia.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

</div>
@endsection

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('styles')
<style>
/* =========================================================
   KOSHAVEN ADMIN DASHBOARD
   WARNA MENGIKUTI DESAIN DASHBOARD LAMA
========================================================= */

.ad-dashboard {
    --ad-primary: #24483D;
    --ad-primary-dark: #18372E;
    --ad-green-soft: #527665;
    --ad-green-pale: #EAF1EB;
    --ad-cream: #F5F3EB;
    --ad-white: #FFFFFF;
    --ad-gold: #C69B62;
    --ad-text: #24332D;
    --ad-muted: #75817A;
    --ad-border: #E5E9E3;
    --ad-green: #397C59;
    --ad-red: #B96D67;
    --ad-orange: #A9824E;
    --ad-blue: #527665;

    width: 100%;
    max-width: 1650px;
    margin: 0 auto;
    padding: 30px 35px;
    color: var(--ad-text);
    background: var(--ad-cream);
    font-family: 'DM Sans', sans-serif;
}

.ad-dashboard *,
.ad-dashboard *::before,
.ad-dashboard *::after {
    box-sizing: border-box;
}

.ad-dashboard a {
    text-decoration: none;
}

/* TOPBAR */

.ad-topbar-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ad-date-display {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 10px 14px;
    color: var(--ad-muted);
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 10px;
    font-size: 11px;
}

.ad-date-display i {
    color: var(--ad-primary);
}

.ad-icon-button {
    position: relative;
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    color: var(--ad-primary);
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 12px;
    font-size: 17px;
    cursor: pointer;
    transition: .2s ease;
}

.ad-icon-button:hover {
    color: var(--ad-gold);
    border-color: var(--ad-gold);
}

.ad-notification-dot {
    position: absolute;
    top: 9px;
    right: 9px;
    width: 7px;
    height: 7px;
    background: var(--ad-gold);
    border-radius: 50%;
}

/* WELCOME */

.ad-welcome-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    min-height: 205px;
    padding: 30px 34px;
    margin-bottom: 30px;
    overflow: hidden;
    color: var(--ad-white);
    background: linear-gradient(110deg, var(--ad-primary-dark), var(--ad-primary));
    border: 1px solid rgba(36,72,61,.12);
    border-radius: 22px;
    box-shadow: 0 18px 50px rgba(28,55,44,.13);
}

.ad-welcome-card::before,
.ad-welcome-card::after {
    position: absolute;
    content: "";
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    pointer-events: none;
}

.ad-welcome-card::before {
    width: 260px;
    height: 260px;
    top: -160px;
    right: 80px;
}

.ad-welcome-card::after {
    width: 190px;
    height: 190px;
    right: -55px;
    bottom: -125px;
}

.ad-welcome-content {
    position: relative;
    z-index: 1;
    max-width: 720px;
    min-width: 0;
}

.ad-welcome-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 13px;
    color: #E5D0AF;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.ad-welcome-title {
    margin: 0;
    color: #FFFFFF !important;
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: clamp(24px, 3vw, 31px);
    font-weight: 800;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.ad-welcome-title span {
    color: #FFFFFF !important;
}

.ad-welcome-description {
    max-width: 610px;
    margin: 10px 0 0;
    color: #E1EAE4;
    font-size: 12px;
    line-height: 1.8;
}

.ad-welcome-date {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 150px;
    padding: 18px;
    text-align: center;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 15px;
}

.ad-welcome-date i {
    margin-bottom: 8px;
    color: #E5D0AF;
    font-size: 23px;
}

.ad-welcome-date span {
    color: #D5E1D9;
    font-size: 10px;
}

.ad-welcome-date strong {
    margin-top: 5px;
    color: var(--ad-white);
    font-size: 11px;
    line-height: 1.5;
}

/* SECTION */

.ad-section {
    margin-bottom: 29px;
}

.ad-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 17px;
}

.ad-section-heading h2 {
    margin: 0;
    color: var(--ad-primary-dark);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 21px;
    font-weight: 800;
}

.ad-section-heading p {
    margin: 5px 0 0;
    color: var(--ad-muted);
    font-size: 11px;
}

.ad-section-link,
.ad-panel-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    flex-shrink: 0;
    color: var(--ad-primary);
    font-size: 10px;
    font-weight: 700;
    transition: color .2s ease;
}

.ad-section-link:hover,
.ad-panel-link:hover {
    color: var(--ad-gold);
}

/* STATISTICS */

.ad-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.ad-stat-card {
    min-width: 0;
    padding: 21px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(28,55,44,.055);
    transition: transform .2s ease, box-shadow .2s ease;
}

.ad-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 30px rgba(28,55,44,.09);
}

.ad-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.ad-stat-label {
    color: var(--ad-muted);
    font-size: 11px;
    line-height: 1.5;
}

.ad-stat-icon {
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 13px;
    font-size: 19px;
}

.ad-icon-green {
    color: var(--ad-primary);
    background: var(--ad-green-pale);
}

.ad-icon-blue {
    color: var(--ad-green-soft);
    background: #EEF3EF;
}

.ad-icon-red {
    color: var(--ad-red);
    background: #F7ECE9;
}

.ad-icon-gold {
    color: var(--ad-orange);
    background: #F5EFE4;
}

.ad-stat-value {
    margin-top: 15px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: clamp(23px, 2.2vw, 29px);
    font-weight: 800;
    letter-spacing: -.5px;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}

.ad-stat-note {
    margin-top: 7px;
    color: var(--ad-muted);
    font-size: 9px;
}

.ad-stat-note i {
    margin-right: 4px;
}

/* PANELS AND CHARTS */

.ad-panel {
    min-width: 0;
    padding: 23px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(28,55,44,.055);
}

.ad-panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.ad-panel-header h3 {
    margin: 0;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 17px;
    font-weight: 800;
}

.ad-panel-header p {
    margin: 5px 0 0;
    color: var(--ad-muted);
    font-size: 10px;
    line-height: 1.6;
}

.ad-charts-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(280px, 1fr);
    gap: 20px;
}

.ad-chart-filter {
    max-width: 120px;
    padding: 8px 10px;
    color: var(--ad-primary);
    background: var(--ad-green-pale);
    border: 1px solid var(--ad-border);
    border-radius: 8px;
    outline: none;
    font-size: 10px;
}

.ad-chart-container {
    position: relative;
    width: 100%;
    height: 260px;
}

.ad-room-chart-container {
    position: relative;
    width: 100%;
    max-width: 280px;
    height: 220px;
    margin: auto;
}

.ad-room-legend {
    display: grid;
    gap: 11px;
    margin-top: 20px;
}

.ad-legend-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    color: var(--ad-muted);
    font-size: 10px;
}

.ad-legend-left {
    display: flex;
    align-items: center;
    gap: 9px;
}

.ad-legend-dot {
    width: 9px;
    height: 9px;
    flex-shrink: 0;
    border-radius: 3px;
}

.ad-dot-occupied {
    background: #527665;
}

.ad-dot-available {
    background: #C69B62;
}

.ad-dot-maintenance {
    background: #AAB7AD;
}

.ad-legend-item strong {
    color: var(--ad-primary);
    font-size: 12px;
    font-variant-numeric: tabular-nums;
}

/* INCOME */

.ad-income-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 22px 25px;
    margin-bottom: 29px;
    background: linear-gradient(110deg, #F5EFE4, #FFFFFF);
    border: 1px solid rgba(198,155,98,.35);
    border-radius: 17px;
}

.ad-income-label {
    color: var(--ad-muted);
    font-size: 11px;
}

.ad-income-label i {
    margin-right: 5px;
    color: var(--ad-gold);
}

.ad-income-value {
    margin-top: 7px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 800;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}

.ad-income-icon {
    display: grid;
    place-items: center;
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    color: var(--ad-orange);
    background: #F5EFE4;
    border: 1px solid rgba(198,155,98,.25);
    border-radius: 15px;
    font-size: 23px;
}

/* ROOM SUMMARY */

.ad-room-summary-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
}

.ad-room-summary-item {
    min-width: 0;
    padding: 18px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(28,55,44,.04);
}

.ad-room-summary-item span {
    color: var(--ad-muted);
    font-size: 10px;
}

.ad-room-summary-item strong {
    display: block;
    margin-top: 8px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 23px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.ad-room-summary-item .ad-summary-occupied {
    color: var(--ad-green-soft);
}

.ad-room-summary-item .ad-summary-available {
    color: var(--ad-gold);
}

.ad-room-summary-item .ad-summary-maintenance {
    color: var(--ad-muted);
}

/* BOOKING SUMMARY */

.ad-booking-stats {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 17px;
}

.ad-mini-stat {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    padding: 15px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(28,55,44,.04);
}

.ad-mini-stat-icon {
    display: grid;
    place-items: center;
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    border-radius: 11px;
    font-size: 15px;
}

.ad-mini-stat span:not(.ad-mini-stat-icon) {
    display: block;
    color: var(--ad-muted);
    font-size: 9px;
    line-height: 1.4;
}

.ad-mini-stat strong {
    display: block;
    margin-top: 4px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 20px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.ad-mini-pending .ad-mini-stat-icon {
    color: #A9824E;
    background: #F5EFE4;
}

.ad-mini-approved .ad-mini-stat-icon {
    color: #397C59;
    background: #EAF4ED;
}

.ad-mini-rejected .ad-mini-stat-icon {
    color: #B96D67;
    background: #F7ECE9;
}

.ad-mini-cancelled .ad-mini-stat-icon {
    color: #8B7771;
    background: #F1ECEA;
}

.ad-mini-finished .ad-mini-stat-icon {
    color: #527665;
    background: #EAF1EB;
}

/* BILL SUMMARY */

.ad-bill-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 17px;
}

.ad-bill-stat {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 15px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(28,55,44,.04);
}

.ad-bill-stat-icon {
    display: grid;
    place-items: center;
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 16px;
}

.ad-bill-stat > div {
    min-width: 0;
}

.ad-bill-stat > div > span {
    display: block;
    color: var(--ad-muted);
    font-size: 9px;
    line-height: 1.5;
}

.ad-bill-stat strong {
    display: block;
    margin-top: 4px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 20px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.ad-bill-icon-total {
    color: var(--ad-primary);
    background: var(--ad-green-pale);
}

.ad-bill-icon-unpaid,
.ad-bill-icon-review {
    color: #A9824E;
    background: #F5EFE4;
}

.ad-bill-icon-late {
    color: #B96D67;
    background: #F7ECE9;
}

.ad-bill-icon-partial {
    color: #527665;
    background: #EEF3EF;
}

.ad-bill-icon-paid {
    color: #397C59;
    background: #EAF4ED;
}

/* DATA TABLES */

.ad-data-panel {
    margin-top: 0;
}

.ad-panel-spaced {
    margin-top: 17px;
}

.ad-table-wrapper {
    width: 100%;
    overflow-x: auto;
    overscroll-behavior-x: contain;
    scrollbar-width: thin;
    scrollbar-color: #C9D5CC transparent;
    -webkit-overflow-scrolling: touch;
}

.ad-data-table,
.ad-payment-table {
    width: 100%;
    min-width: 680px;
    border-collapse: collapse;
}

.ad-data-table th,
.ad-payment-table th {
    padding: 14px 13px;
    color: var(--ad-primary);
    background: var(--ad-green-pale);
    text-align: left;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .3px;
    white-space: nowrap;
}

.ad-data-table th:first-child,
.ad-payment-table th:first-child {
    border-radius: 9px 0 0 9px;
}

.ad-data-table th:last-child,
.ad-payment-table th:last-child {
    border-radius: 0 9px 9px 0;
}

.ad-data-table td,
.ad-payment-table td {
    padding: 14px 13px;
    color: var(--ad-muted);
    border-bottom: 1px solid var(--ad-border);
    font-size: 10px;
    white-space: nowrap;
}

.ad-data-table tbody tr,
.ad-payment-table tbody tr {
    transition: background .2s ease;
}

.ad-data-table tbody tr:hover,
.ad-payment-table tbody tr:hover {
    background: #F8FAF7;
}

.ad-data-table tbody tr:last-child td,
.ad-payment-table tbody tr:last-child td {
    border-bottom: none;
}

.ad-table-name {
    color: var(--ad-primary);
    font-size: 10px;
    font-weight: 700;
}

.ad-table-money {
    color: var(--ad-primary) !important;
    font-weight: 700;
}

/* ACTIVITY */

.ad-activity-list {
    display: flex;
    flex-direction: column;
}

.ad-activity-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 15px 0;
    border-bottom: 1px solid var(--ad-border);
}

.ad-activity-item:first-child {
    padding-top: 0;
}

.ad-activity-item:last-child {
    padding-bottom: 0;
    border-bottom: none;
}

.ad-activity-icon {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    color: var(--ad-primary);
    background: var(--ad-green-pale);
    border-radius: 12px;
    font-size: 16px;
}

.ad-activity-content {
    flex: 1;
    min-width: 0;
}

.ad-activity-content strong {
    display: block;
    color: var(--ad-text);
    font-size: 11px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.ad-activity-content p {
    margin: 4px 0 0;
    color: var(--ad-muted);
    font-size: 10px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.ad-activity-time {
    display: block;
    margin-top: 6px;
    color: #8B968F;
    font-size: 9px;
}

.ad-activity-time i {
    margin-right: 4px;
}

/* STATUS */

.ad-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    flex-shrink: 0;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.ad-status-success {
    color: #397C59;
    background: #EAF4ED;
}

.ad-status-warning {
    color: #A9824E;
    background: #F5EFE4;
}

.ad-status-danger {
    color: #B96D67;
    background: #F7ECE9;
}

/* EMPTY STATE */

.ad-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 145px;
    padding: 25px 15px;
    text-align: center;
}

.ad-empty-state > i {
    color: #9AA79E;
    font-size: 25px;
}

.ad-empty-state strong {
    color: var(--ad-primary);
    font-size: 11px;
}

.ad-empty-state p {
    margin: 0;
    color: var(--ad-muted);
    font-size: 10px;
    line-height: 1.6;
}

/* RESPONSIVE */

@media (max-width: 1250px) {
    .ad-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ad-charts-grid {
        grid-template-columns: 1fr;
    }

    .ad-room-chart-container {
        max-width: 250px;
    }

    .ad-booking-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .ad-bill-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .ad-dashboard {
        padding: 27px 25px;
    }

    .ad-welcome-card {
        min-height: 185px;
    }

    .ad-booking-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ad-bill-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .ad-dashboard {
        padding: 21px 15px;
    }

    .ad-welcome-card {
        align-items: flex-start;
        flex-direction: column;
        min-height: auto;
        padding: 24px 20px;
        margin-bottom: 25px;
    }

    .ad-welcome-title {
        font-size: 23px;
    }

    .ad-welcome-description {
        font-size: 10px;
    }

    .ad-welcome-date {
        flex-direction: row;
        justify-content: flex-start;
        gap: 10px;
        width: 100%;
        padding: 11px 13px;
        text-align: left;
    }

    .ad-welcome-date i {
        margin: 0;
    }

    .ad-welcome-date strong {
        margin: 0;
    }

    .ad-section-heading h2 {
        font-size: 19px;
    }

    .ad-stats-grid {
        grid-template-columns: 1fr;
        gap: 11px;
    }

    .ad-stat-card {
        padding: 17px;
    }

    .ad-stat-value {
        font-size: 25px;
    }

    .ad-panel {
        padding: 17px;
    }

    .ad-panel-header h3 {
        font-size: 16px;
    }

    .ad-chart-container {
        height: 230px;
    }

    .ad-room-summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ad-income-card {
        padding: 17px;
    }

    .ad-income-value {
        font-size: 23px;
    }

    .ad-booking-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .ad-mini-stat {
        padding: 12px;
    }

    .ad-bill-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .ad-bill-stat {
        padding: 12px;
    }

    .ad-activity-item {
        gap: 10px;
    }

    .ad-activity-item .ad-status {
        font-size: 8px;
        padding: 5px 7px;
    }

    .ad-data-table,
    .ad-payment-table {
        min-width: 680px;
    }

    .ad-date-display {
        display: none;
    }

    .ad-topbar-actions {
        gap: 7px;
    }
}

@media (max-width: 400px) {
    .ad-dashboard {
        padding-right: 12px;
        padding-left: 12px;
    }

    .ad-welcome-title {
        font-size: 21px;
    }

    .ad-section-heading h2 {
        font-size: 17px;
    }

    .ad-panel-header {
        flex-wrap: wrap;
    }

    .ad-chart-filter {
        max-width: 100%;
    }

    .ad-room-summary-item {
        padding: 14px;
    }

    .ad-room-summary-item strong {
        font-size: 21px;
    }

    .ad-mini-stat {
        gap: 8px;
    }

    .ad-mini-stat-icon {
        width: 32px;
        height: 32px;
    }

    .ad-mini-stat strong,
    .ad-bill-stat strong {
        font-size: 18px;
    }
}

@media (max-width: 360px) {
    .ad-stats-grid {
        grid-template-columns: 1fr;
    }

    .ad-panel {
        padding: 14px;
    }

    .ad-activity-item {
        flex-wrap: wrap;
    }

    .ad-activity-content {
        flex-basis: calc(100% - 55px);
    }

    .ad-booking-stats,
    .ad-bill-stats {
        grid-template-columns: 1fr;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ad-dashboard *,
    .ad-dashboard *::before,
    .ad-dashboard *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    /* ==========================================
       NOTIFICATION
    ========================================== */

    const notificationButton = document.getElementById('notificationButton');

    if (notificationButton) {
        notificationButton.addEventListener('click', function () {
            window.alert('Belum ada notifikasi baru.');
        });
    }

    /* ==========================================
       DATE
    ========================================== */

    const today = new Date();

    const formattedDate = today.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    const currentDateElement = document.getElementById('currentDate');
    const welcomeDateElement = document.getElementById('welcomeDate');

    if (currentDateElement) {
        currentDateElement.textContent = formattedDate;
    }

    if (welcomeDateElement) {
        welcomeDateElement.textContent = formattedDate;
    }

    /* ==========================================
       COUNT UP ANIMATION
    ========================================== */

    function formatNumber(value) {
        return Math.round(value).toLocaleString('id-ID');
    }

    function animateCounter(element) {
        if (!element || element.dataset.countAnimated === 'true') {
            return;
        }

        const target = Number(element.dataset.countUp || 0);

        if (!Number.isFinite(target)) {
            return;
        }

        element.dataset.countAnimated = 'true';

        const prefix = element.dataset.countPrefix || '';
        const duration = prefersReducedMotion ? 0 : 1500;

        if (duration === 0) {
            element.textContent = prefix + formatNumber(target);
            return;
        }

        const startTime = performance.now();

        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easedProgress = 1 - Math.pow(1 - progress, 3);
            const currentValue = target * easedProgress;

            element.textContent = prefix + formatNumber(currentValue);

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = prefix + formatNumber(target);
            }
        }

        requestAnimationFrame(updateCounter);
    }

    const counterElements = document.querySelectorAll(
        '.ad-dashboard [data-count-up]'
    );

    if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.35
        });

        counterElements.forEach(function (element) {
            counterObserver.observe(element);
        });
    } else {
        counterElements.forEach(animateCounter);
    }

    /* ==========================================
       DATA GRAFIK DARI LARAVEL
    ========================================== */

    const paymentData = {
        6: {
            labels: @json($chart6Bulan['labels'] ?? []),
            pembayaran: @json($chart6Bulan['pembayaran'] ?? []),
            tagihan: @json($chart6Bulan['tagihan'] ?? [])
        },
        12: {
            labels: @json($chart12Bulan['labels'] ?? []),
            pembayaran: @json($chart12Bulan['pembayaran'] ?? []),
            tagihan: @json($chart12Bulan['tagihan'] ?? [])
        }
    };

    const roomData = [
        {{ (int) $kamarTerisi }},
        {{ (int) $kamarTersedia }},
        {{ (int) $kamarMaintenance }}
    ];

    /* ==========================================
       CHART.JS
    ========================================== */

    if (typeof Chart === 'undefined') {
        console.error(
            'Chart.js gagal dimuat. Periksa koneksi internet atau CDN Chart.js.'
        );
        return;
    }

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#75817A';

    const chartAnimationDuration = prefersReducedMotion ? 0 : 1200;

    /* PAYMENT CHART */

    const paymentCanvas = document.getElementById('paymentChart');
    let paymentChart = null;

    if (paymentCanvas) {
        const initialPaymentData = paymentData[6] || {
            labels: [],
            pembayaran: [],
            tagihan: []
        };

        paymentChart = new Chart(paymentCanvas, {
            type: 'bar',

            data: {
                labels: initialPaymentData.labels,

                datasets: [
                    {
                        label: 'Pembayaran Diterima',
                        data: initialPaymentData.pembayaran,
                        backgroundColor: '#C69B62',
                        borderColor: '#B58B53',
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 25
                    },
                    {
                        label: 'Tagihan Belum Lunas',
                        data: initialPaymentData.tagihan,
                        backgroundColor: '#527665',
                        borderColor: '#24483D',
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 25
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                animation: {
                    duration: chartAnimationDuration,
                    easing: 'easeOutQuart'
                },

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 7,
                            padding: 20,
                            color: '#75817A',
                            font: {
                                size: 10
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#18372E',
                        titleColor: '#E5D0AF',
                        bodyColor: '#FFFFFF',
                        borderColor: 'rgba(198,155,98,.35)',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 9,

                        callbacks: {
                            label: function (context) {
                                return context.dataset.label + ': ' +
                                    Number(context.raw || 0).toLocaleString('id-ID') +
                                    ' transaksi/tagihan';
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#75817A',
                            font: {
                                size: 10
                            }
                        },
                        border: {
                            color: '#E5E9E3'
                        }
                    },

                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E5E9E3'
                        },
                        ticks: {
                            precision: 0,
                            color: '#75817A',
                            font: {
                                size: 10
                            },
                            callback: function (value) {
                                return Number(value).toLocaleString('id-ID');
                            }
                        },
                        border: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    /* FILTER 6 / 12 BULAN */

    const paymentFilter = document.getElementById('paymentFilter');

    if (paymentFilter && paymentChart) {
        paymentFilter.addEventListener('change', function () {
            const selectedData = paymentData[this.value];

            if (!selectedData) {
                return;
            }

            paymentChart.data.labels = selectedData.labels;
            paymentChart.data.datasets[0].data = selectedData.pembayaran;
            paymentChart.data.datasets[1].data = selectedData.tagihan;

            paymentChart.update();
        });
    }

    /* ROOM DOUGHNUT CHART */

    const roomCanvas = document.getElementById('roomChart');

    if (roomCanvas) {
        new Chart(roomCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Terisi',
                    'Tersedia',
                    'Maintenance'
                ],

                datasets: [{
                    data: roomData,

                    backgroundColor: [
                        '#527665',
                        '#C69B62',
                        '#AAB7AD'
                    ],

                    borderColor: '#FFFFFF',
                    borderWidth: 4,
                    hoverOffset: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                rotation: -90,
                circumference: 360,

                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: prefersReducedMotion ? 0 : 1400,
                    easing: 'easeOutQuart'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#18372E',
                        titleColor: '#E5D0AF',
                        bodyColor: '#FFFFFF',
                        borderColor: 'rgba(198,155,98,.35)',
                        borderWidth: 1,
                        padding: 11,
                        cornerRadius: 8
                    }
                }
            }
        });
    }

});
</script>
@endpush
