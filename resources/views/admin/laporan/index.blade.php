
@extends('layouts.admin')

@section('page-title', 'Laporan')
@section('page-subtitle', 'Rekap dan informasi pengelolaan KosHaven')

@push('styles')
<style>
    :root {
        --report-green: #24483D;
        --report-green-light: #527665;
        --report-green-soft: #EAF1EB;
        --report-cream: #F5F3EB;
        --report-white: #FFFFFF;
        --report-text: #24332D;
        --report-muted: #75817A;
        --report-border: #E5E9E3;
        --report-gold: #C69B62;
        --report-shadow: 0 5px 20px rgba(36,72,61,.07);
    }

    .report-page {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        padding: 24px 28px 35px;
        color: var(--report-text);
        font-family: 'DM Sans', sans-serif;
    }

    .report-page * {
        box-sizing: border-box;
    }

    .report-page button,
    .report-page select {
        font: inherit;
    }

    /* WELCOME */

    .report-page .welcome {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 28px 30px;
        margin-bottom: 25px;
        border-radius: 16px;
        color: #FFFFFF;
        background: linear-gradient(115deg, #24483D, #365E4E);
        box-shadow: var(--report-shadow);
    }

    .report-page .welcome::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        right: 65px;
        top: -105px;
        pointer-events: none;
    }

    .report-page .welcome h2 {
        margin: 0 0 8px;
        font-family: 'Playfair Display', serif;
        font-size: 25px;
        font-weight: 700;
        color: #FFFFFF;
    }

    .report-page .welcome p {
        margin: 0;
        color: rgba(255,255,255,.85);
        font-size: 12px;
        line-height: 1.7;
    }

    .report-page .welcome-icon {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
        color: #E5C99F;
        font-size: 45px;
    }

    /* FILTER */

    .report-page .filter-card,
    .report-page .panel,
    .report-page .stat-card {
        background: #FFFFFF;
        border: 1px solid var(--report-border);
        border-radius: 14px;
        box-shadow: var(--report-shadow);
    }

    .report-page .filter-card {
        padding: 21px 23px;
        margin-bottom: 25px;
    }

    .report-page .filter-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 16px;
        color: var(--report-green);
        font-size: 13px;
        font-weight: 700;
    }

    .report-page .filter-title i {
        color: var(--report-green-light);
    }

    .report-page .filter-row {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 13px;
    }

    .report-page .form-group {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 8px;
        min-width: 145px;
    }

    .report-page .form-group label {
        color: var(--report-text);
        font-size: 11px;
        font-weight: 700;
    }

    .report-page .form-group select {
        width: 100%;
        height: 43px;
        padding: 0 12px;
        border: 1px solid #DCE3DC;
        border-radius: 9px;
        outline: none;
        background: #FFFFFF;
        color: var(--report-text);
        font-size: 12px;
        cursor: pointer;
        transition: border-color .2s, box-shadow .2s;
    }

    .report-page .form-group select:focus {
        border-color: var(--report-green-light);
        box-shadow: 0 0 0 3px rgba(82,118,101,.12);
    }

    .report-page .form-group select option {
        background: #FFFFFF;
        color: var(--report-text);
    }

    /* BUTTONS */

    .report-page .btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 11px 17px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .report-page .btn:focus-visible {
        outline: 2px solid var(--report-green-light);
        outline-offset: 3px;
    }

    .report-page .btn-primary {
        background: var(--report-green);
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(36,72,61,.13);
    }

    .report-page .btn-primary:hover {
        background: #315C4B;
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(36,72,61,.18);
    }

    .report-page .btn-gold {
        background: var(--report-green-soft);
        color: var(--report-green);
        border-color: #DCE8DE;
    }

    .report-page .btn-gold:hover {
        background: #DCE9DE;
        color: var(--report-green);
        transform: translateY(-2px);
    }

    .report-page .btn:active {
        transform: translateY(1px) scale(.98);
    }

    /* SECTION HEADING */

    .report-page .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 28px 0 15px;
    }

    .report-page .section-heading h3 {
        margin: 0;
        color: var(--report-green);
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        font-weight: 700;
    }

    .report-page .section-heading span {
        color: var(--report-muted);
        font-size: 11px;
        text-align: right;
    }

    /* STATISTICS */

    .report-page .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .report-page .stat-card {
        position: relative;
        min-width: 0;
        overflow: hidden;
        padding: 20px;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }

    .report-page .stat-card::after {
        content: "";
        position: absolute;
        right: -43px;
        bottom: -48px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(82,118,101,.055);
        pointer-events: none;
    }

    .report-page .stat-card:hover {
        transform: translateY(-4px);
        border-color: #C7D9CC;
        box-shadow: 0 10px 25px rgba(36,72,61,.11);
    }

    .report-page .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 17px;
    }

    .report-page .stat-icon {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 39px;
        height: 39px;
        border-radius: 11px;
        font-size: 18px;
    }

    .report-page .icon-green {
        background: #EAF1EB;
        color: #356B4D;
    }

    .report-page .icon-gold {
        background: #F7F0E5;
        color: #A77A3F;
    }

    .report-page .icon-blue {
        background: #EAF0F5;
        color: #52738E;
    }

    .report-page .icon-red {
        background: #F8ECEB;
        color: #B45F5F;
    }

    .report-page .stat-label {
        color: var(--report-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .report-page .stat-value {
        margin-bottom: 7px;
        color: var(--report-green);
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.5px;
        overflow-wrap: anywhere;
    }

    .report-page .stat-note {
        color: var(--report-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    /* REPORT PANELS */

    .report-page .report-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 18px;
    }

    .report-page .panel {
        min-width: 0;
        padding: 23px;
    }

    .report-page .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 21px;
    }

    .report-page .panel-header h3 {
        margin: 0;
        color: var(--report-green);
        font-size: 14px;
        font-weight: 700;
    }

    .report-page .panel-header span {
        color: var(--report-muted);
        font-size: 10px;
        text-align: right;
    }

    /* INCOME CHART */

    .report-page .chart-area {
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 9px;
        height: 235px;
        overflow-x: auto;
        overflow-y: hidden;
        padding: 12px 5px 0;
        border-bottom: 1px solid var(--report-border);
        background: repeating-linear-gradient(
            to bottom,
            transparent 0,
            transparent 53px,
            rgba(36,72,61,.055) 54px
        );
    }

    .report-page .chart-column {
        display: flex;
        flex: 1 0 27px;
        flex-direction: column;
        align-items: center;
        justify-content: end;
        gap: 8px;
        min-width: 22px;
        height: 100%;
    }

    .report-page .chart-bar {
        width: min(35px, 75%);
        min-height: 3px;
        border-radius: 7px 7px 0 0;
        background: linear-gradient(180deg, #6F9A7D, #24483D);
        box-shadow: 0 0 10px rgba(36,72,61,.10);
        transform: scaleY(0);
        transform-origin: bottom;
        opacity: .85;
        transition: transform .9s cubic-bezier(.16,1,.3,1), opacity .3s;
    }

    .report-page .chart-bar.is-visible {
        transform: scaleY(1);
        opacity: 1;
    }

    .report-page .chart-column:hover .chart-bar {
        filter: brightness(1.15);
    }

    .report-page .chart-month {
        padding-bottom: 9px;
        color: var(--report-muted);
        font-size: 10px;
        white-space: nowrap;
    }

    .report-page .chart-value {
        color: var(--report-green);
        font-size: 9px;
        font-weight: 600;
        white-space: nowrap;
    }

    .report-page .legend {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        color: var(--report-muted);
        font-size: 10px;
    }

    .report-page .legend-dot {
        flex-shrink: 0;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--report-green-light);
    }

    /* PAYMENT SUMMARY */

    .report-page .payment-summary {
        display: flex;
        flex-direction: column;
        gap: 22px;
        padding-top: 5px;
    }

    .report-page .payment-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 12px;
    }

    .report-page .payment-left {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--report-text);
    }

    .report-page .payment-dot {
        flex-shrink: 0;
        width: 9px;
        height: 9px;
        border-radius: 50%;
    }

    .report-page .dot-green { background: #5D956E; }
    .report-page .dot-yellow { background: #C69B62; }
    .report-page .dot-red { background: #C87575; }

    .report-page .payment-count {
        color: var(--report-green);
        font-weight: 800;
    }

    .report-page .progress-track {
        width: 100%;
        height: 8px;
        overflow: hidden;
        margin-top: 10px;
        border-radius: 10px;
        background: #EDF0EC;
    }

    .report-page .progress-fill {
        width: 0;
        height: 100%;
        border-radius: 10px;
        transition: width 1.1s cubic-bezier(.16,1,.3,1);
    }

    .report-page .fill-green {
        background: linear-gradient(90deg, #527665, #83A98C);
    }

    .report-page .fill-yellow {
        background: linear-gradient(90deg, #AD854E, #D9B77F);
    }

    .report-page .fill-red {
        background: linear-gradient(90deg, #A96C6C, #D58F8F);
    }

    /* TRANSACTION TABLE */

    .report-page .table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 9px;
        -webkit-overflow-scrolling: touch;
    }

    .report-page table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .report-page th {
        padding: 14px 13px;
        background: var(--report-green);
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .report-page td {
        padding: 15px 13px;
        border-bottom: 1px solid var(--report-border);
        color: var(--report-text);
        font-size: 11px;
        vertical-align: middle;
    }

    .report-page tbody tr {
        transition: background .2s ease;
    }

    .report-page tbody tr:hover {
        background: #F5F8F5;
    }

    .report-page tbody tr:last-child td {
        border-bottom: none;
    }

    /* STATUS LABELS */

    .report-page .status {
        display: inline-block;
        padding: 5px 10px;
        border: 1px solid transparent;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-page .status-paid {
        background: #EAF3EC;
        color: #356B4D;
        border-color: #D8E9DC;
    }

    .report-page .status-pending {
        background: #F8F1E5;
        color: #98713D;
        border-color: #EFE2C9;
    }

    .report-page .status-late {
        background: #F9ECEB;
        color: #A84F4F;
        border-color: #F0D9D7;
    }

    .report-page .status-rejected {
        background: #F1ECF6;
        color: #765A94;
        border-color: #E5DCEF;
    }

    .report-page .transaction-type {
        display: inline-block;
        padding: 5px 9px;
        border: 1px solid #DCE7EC;
        border-radius: 7px;
        background: #EDF3F6;
        color: #4D6D80;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-page .transaction-refund {
        border-color: #F0D9D7;
        background: #F9ECEB;
        color: #A84F4F;
    }

    .report-page .transaction-dp {
        border-color: #EFE2C9;
        background: #F8F1E5;
        color: #98713D;
    }

    .report-page .empty-message {
        padding: 35px 20px;
        color: var(--report-muted);
        font-size: 12px;
        text-align: center;
    }

    .report-page .empty-message i {
        color: var(--report-green-light);
    }

    /* DATA NOTICE */

    .report-page .data-notice {
        margin-top: 15px;
        padding: 13px 15px;
        border: 1px solid #DCE8DE;
        border-radius: 9px;
        background: #EAF1EB;
        color: #456B53;
        font-size: 11px;
        line-height: 1.7;
    }

    .report-page .data-notice i {
        margin-right: 5px;
        color: var(--report-green);
    }

    /* FOOTER */

    .report-page .report-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 26px;
        padding-top: 17px;
        border-top: 1px solid var(--report-border);
        color: var(--report-muted);
        font-size: 10px;
    }

    /* TABLET */

    @media(max-width:1100px) {
        .report-page .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .report-page .report-grid {
            grid-template-columns: 1fr;
        }
    }

    /* MOBILE */

    @media(max-width:760px) {
        .report-page {
            padding: 20px 16px 28px;
        }

        .report-page .welcome {
            padding: 22px 20px;
        }

        .report-page .welcome h2 {
            font-size: 20px;
        }

        .report-page .welcome p {
            font-size: 11px;
        }

        .report-page .welcome-icon {
            font-size: 34px;
        }

        .report-page .filter-card {
            padding: 18px;
        }

        .report-page .filter-row {
            align-items: stretch;
        }

        .report-page .form-group {
            flex-basis: 100%;
            min-width: 100%;
        }

        .report-page .filter-row .btn {
            width: 100%;
        }

        .report-page .stats-grid {
            gap: 11px;
        }

        .report-page .stat-card {
            padding: 15px;
        }

        .report-page .stat-value {
            font-size: 18px;
        }

        .report-page .stat-label {
            font-size: 10px;
        }

        .report-page .stat-note {
            font-size: 9px;
        }

        .report-page .section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 6px;
        }

        .report-page .section-heading h3 {
            font-size: 18px;
        }

        .report-page .section-heading span {
            text-align: left;
        }

        .report-page .panel {
            padding: 17px;
        }

        .report-page .chart-area {
            gap: 6px;
        }

        .report-page .report-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width:480px) {
        .report-page {
            padding: 16px 12px 24px;
        }

        .report-page .welcome-icon {
            font-size: 29px;
        }

        .report-page .panel {
            padding: 14px;
        }
    }

    @media(max-width:380px) {
        .report-page .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .report-page .stat-card {
            padding: 12px;
        }

        .report-page .stat-icon {
            width: 32px;
            height: 32px;
            font-size: 15px;
        }

        .report-page .stat-value {
            font-size: 15px;
        }

        .report-page .welcome-icon {
            display: none;
        }
    }

    /* PRINT */

    @page {
        size: A4 landscape;
        margin: 12mm;
    }

    @media print {
        body {
            background: #FFFFFF !important;
            color: #24332D !important;
        }

        .sidebar,
        .sidebar-overlay,
        .mobile-toggle,
        .filter-card,
        .admin-info,
        .print-button {
            display: none !important;
        }

        .report-page {
            padding: 0 !important;
        }

        .report-page .welcome {
            padding: 15px 18px;
            border: 1px solid #DCE3DC;
            background: #FFFFFF !important;
            color: #24332D !important;
            box-shadow: none;
        }

        .report-page .welcome h2,
        .report-page .welcome p,
        .report-page .section-heading h3,
        .report-page .panel-header h3,
        .report-page .stat-value,
        .report-page .stat-label,
        .report-page .stat-note,
        .report-page .panel-header span,
        .report-page td {
            color: #24332D !important;
        }

        .report-page .welcome-icon {
            color: #527665 !important;
        }

        .report-page .stat-card,
        .report-page .panel {
            border: 1px solid #DCE3DC !important;
            background: #FFFFFF !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        .report-page .stats-grid {
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 8px;
        }

        .report-page .report-grid {
            grid-template-columns: 1.5fr 1fr !important;
            gap: 10px;
        }

        .report-page .stat-card {
            padding: 12px;
        }

        .report-page .panel {
            padding: 13px;
        }

        .report-page .chart-area {
            height: 170px;
            overflow: hidden;
        }

        .report-page .table-wrap {
            overflow: visible;
        }

        .report-page table {
            width: 100%;
            min-width: 0;
        }

        .report-page th,
        .report-page td {
            padding: 7px;
            font-size: 9px;
        }

        .report-page th {
            background: #24483D !important;
            color: #FFFFFF !important;
        }

        .report-page .data-notice {
            color: #456B53 !important;
            background: #EAF1EB !important;
        }

        .report-page .report-footer {
            margin-top: 15px;
        }

        * {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }

    @media(prefers-reduced-motion:reduce) {
        .report-page *,
        .report-page *::before,
        .report-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
        }

        .report-page .chart-bar {
            transform: scaleY(1);
        }
    }
</style>
@endpush

@section('content')
<div class="report-page">

    <!-- WELCOME -->

    <section class="welcome">
        <div>
            <h2>Laporan Pengelolaan Kos</h2>
            <p>
                Pantau pendapatan, pengeluaran, pembayaran, kamar,
                dan penghuni dalam satu halaman.
            </p>
        </div>

        <i class="bi bi-file-earmark-bar-graph welcome-icon"></i>
    </section>

    <!-- FILTER PERIODE -->

    <section class="filter-card">
        <div class="filter-title">
            <i class="bi bi-funnel"></i>
            Filter Periode Laporan
        </div>

        <form action="{{ route('admin.laporan.index') }}"
              method="GET"
              class="filter-row">

            <div class="form-group">
                <label for="monthFilter">Bulan</label>

                <select id="monthFilter" name="bulan">
                    <option value="all" {{ $bulan === 'all' ? 'selected' : '' }}>
                        Semua Bulan
                    </option>

                    @foreach([
                        '01'=>'Januari',
                        '02'=>'Februari',
                        '03'=>'Maret',
                        '04'=>'April',
                        '05'=>'Mei',
                        '06'=>'Juni',
                        '07'=>'Juli',
                        '08'=>'Agustus',
                        '09'=>'September',
                        '10'=>'Oktober',
                        '11'=>'November',
                        '12'=>'Desember'
                    ] as $nomor => $nama)
                        <option value="{{ $nomor }}"
                            {{ $bulan === $nomor ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="yearFilter">Tahun</label>

                <select id="yearFilter" name="tahun">
                    @for($year = now()->year - 5; $year <= now()->year + 1; $year++)
                        <option value="{{ $year }}"
                            {{ (int) $tahun === $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>
            </div>

            <button class="btn btn-primary" type="submit">
                <i class="bi bi-search"></i>
                Terapkan
            </button>

            <button class="btn btn-gold print-button"
                    type="button"
                    onclick="printReport()">
                <i class="bi bi-printer"></i>
                Cetak Laporan
            </button>
        </form>
    </section>

    <!-- RINGKASAN KEUANGAN -->

    <div class="section-heading">
        <h3>Ringkasan Keuangan</h3>
        <span>{{ $periodeLabel }}</span>
    </div>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pendapatan</span>
                <div class="stat-icon icon-green">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>

            <div class="stat-value">
                Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                DP dan cicilan yang sudah disetujui pada periode ini
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Pengeluaran Operasional</span>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>

            <div class="stat-value">
                Rp{{ number_format($totalPengeluaranOperasional, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                Pengeluaran operasional yang tercatat pada periode ini
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Pengembalian DP</span>
                <div class="stat-icon icon-red">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </div>
            </div>

            <div class="stat-value">
                Rp{{ number_format($totalPengembalianDp, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                Pengembalian DP yang sudah dikonfirmasi
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pengeluaran</span>
                <div class="stat-icon icon-gold">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>

            <div class="stat-value">
                Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                Pengeluaran operasional ditambah pengembalian DP
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Pendapatan Bersih</span>
                <div class="stat-icon icon-green">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>

            <div class="stat-value">
                Rp{{ number_format($pendapatanBersih, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                Total pendapatan dikurangi total pengeluaran
            </div>
        </div>

    </section>

    <!-- RINGKASAN TAGIHAN -->

    <div class="section-heading">
        <h3>Ringkasan Tagihan</h3>
        <span>Berdasarkan tanggal terbit tagihan pada {{ $periodeLabel }}</span>
    </div>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tagihan Lunas</span>
                <div class="stat-icon icon-green">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($tagihanLunas) }}
            </div>

            <div class="stat-note">
                Tagihan yang sudah dibayar lunas
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tagihan Belum Lunas</span>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($tagihanTertunda) }}
            </div>

            <div class="stat-note">
                Belum dibayar, menunggu verifikasi, atau dibayar sebagian
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tagihan Terlambat</span>
                <div class="stat-icon icon-red">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($tagihanTerlambat) }}
            </div>

            <div class="stat-note">
                Tagihan melewati tanggal jatuh tempo
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Tagihan</span>
                <div class="stat-icon icon-gold">
                    <i class="bi bi-file-text"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($totalTagihan) }}
            </div>

            <div class="stat-note">
                Seluruh tagihan yang diterbitkan pada periode ini
            </div>
        </div>

    </section>

    <!-- ANALISIS -->

    <div class="section-heading">
        <h3>Analisis Pembayaran</h3>
        <span>Data berdasarkan periode terpilih</span>
    </div>

    <section class="report-grid">

        <div class="panel">
            <div class="panel-header">
                <h3>Grafik Pendapatan</h3>
                <span>Dalam Rupiah</span>
            </div>

            <div class="chart-area" id="incomeChart"></div>

            <div class="legend">
                <span class="legend-dot"></span>
                Pendapatan dari DP dan cicilan yang disetujui
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3>Status Tagihan</h3>
                <span>{{ number_format($totalTagihan) }} tagihan</span>
            </div>

            <div class="payment-summary">

                <div>
                    <div class="payment-item">
                        <div class="payment-left">
                            <span class="payment-dot dot-green"></span>
                            <span>Lunas</span>
                        </div>

                        <span class="payment-count">
                            {{ $persentaseLunas }}%
                        </span>
                    </div>

                    <div class="progress-track">
                        <div class="progress-fill fill-green"
                             data-progress="{{ max(0, min(100, (float) $persentaseLunas)) }}">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="payment-item">
                        <div class="payment-left">
                            <span class="payment-dot dot-yellow"></span>
                            <span>Belum Lunas</span>
                        </div>

                        <span class="payment-count">
                            {{ $persentaseTertunda }}%
                        </span>
                    </div>

                    <div class="progress-track">
                        <div class="progress-fill fill-yellow"
                             data-progress="{{ max(0, min(100, (float) $persentaseTertunda)) }}">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="payment-item">
                        <div class="payment-left">
                            <span class="payment-dot dot-red"></span>
                            <span>Terlambat</span>
                        </div>

                        <span class="payment-count">
                            {{ $persentaseTerlambat }}%
                        </span>
                    </div>

                    <div class="progress-track">
                        <div class="progress-fill fill-red"
                             data-progress="{{ max(0, min(100, (float) $persentaseTerlambat)) }}">
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <!-- REKAP KAMAR DAN PENGHUNI -->

    <div class="section-heading">
        <h3>Rekap Kamar dan Penghuni</h3>
        <span>Ringkasan kondisi operasional saat ini</span>
    </div>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Kamar</span>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-door-closed"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($totalKamar) }}
            </div>

            <div class="stat-note">
                Jumlah kamar yang terdaftar
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Kamar Terisi</span>
                <div class="stat-icon icon-green">
                    <i class="bi bi-house-check"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($kamarTerisi) }}
            </div>

            <div class="stat-note">
                Kamar yang sedang ditempati
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Kamar Kosong</span>
                <div class="stat-icon icon-gold">
                    <i class="bi bi-house"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($kamarTersedia) }}
            </div>

            <div class="stat-note">
                Kamar tersedia untuk penghuni
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Penghuni Aktif</span>
                <div class="stat-icon icon-red">
                    <i class="bi bi-people"></i>
                </div>
            </div>

            <div class="stat-value">
                {{ number_format($totalPenghuniAktif) }}
            </div>

            <div class="stat-note">
                Booking disetujui dengan masa hunian yang masih aktif
            </div>
        </div>

    </section>

    <!-- RINCIAN TRANSAKSI -->

    <div class="section-heading">
        <h3>Rincian Transaksi Pembayaran</h3>
        <span>Daftar transaksi berdasarkan tanggal pembayaran pada {{ $periodeLabel }}</span>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>Jenis Transaksi</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pembayaran as $index => $item)

                        @php
                            $statusLabel = match($item->status) {
                                'disetujui' => 'Disetujui',
                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                'ditolak' => 'Ditolak',
                                default => ucfirst(str_replace('_', ' ', $item->status ?? '-'))
                            };

                            $statusClass = match($item->status) {
                                'disetujui' => 'status-paid',
                                'menunggu_verifikasi' => 'status-pending',
                                'ditolak' => 'status-rejected',
                                default => 'status-pending'
                            };

                            $jenisLabel = match($item->jenis_pembayaran) {
                                'dp_booking' => 'DP Booking',
                                'cicilan_tagihan' => 'Cicilan Tagihan',
                                'deposit' => 'Deposit',
                                'refund' => 'Pengembalian DP',
                                default => ucfirst(str_replace('_', ' ', $item->jenis_pembayaran ?? '-'))
                            };

                            $jenisClass = match($item->jenis_pembayaran) {
                                'refund' => 'transaction-refund',
                                'dp_booking' => 'transaction-dp',
                                default => ''
                            };
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $item->nama_penghuni ?? 'Penghuni tidak ditemukan' }}
                            </td>

                            <td>
                                {{ $item->nomor_kamar ?? '-' }}
                            </td>

                            <td>
                                <span class="transaction-type {{ $jenisClass }}">
                                    {{ $jenisLabel }}
                                </span>
                            </td>

                            <td>
                                {{ $item->tanggal_laporan
                                    ? \Carbon\Carbon::parse($item->tanggal_laporan)->translatedFormat('d M Y')
                                    : '-'
                                }}
                            </td>

                            <td>
                                {{ $item->metode
                                    ? ucfirst(str_replace('_', ' ', $item->metode))
                                    : '-'
                                }}
                            </td>

                            <td>
                                Rp{{ number_format($item->jumlah_bayar ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-message">
                                <i class="bi bi-inbox"
                                   style="font-size:22px;display:block;margin-bottom:8px"></i>

                                Tidak ada transaksi pembayaran pada periode ini.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- KETERANGAN DATA -->

    <div class="data-notice">
        <i class="bi bi-info-circle"></i>

        Laporan ini mengambil data langsung dari database KosHaven.
        Ringkasan tagihan dihitung berdasarkan tanggal terbit tagihan.
        Pendapatan dan rincian transaksi dihitung berdasarkan tanggal pembayaran
        dan hanya pendapatan dari DP booking serta cicilan tagihan yang sudah
        disetujui. Deposit tidak dihitung sebagai pendapatan. Pengembalian DP
        yang sudah dikonfirmasi dihitung sebagai pengeluaran, bersama dengan
        pengeluaran operasional yang tercatat.
    </div>

    <!-- FOOTER -->

    <div class="report-footer">
        <span>KosHaven - Sistem Manajemen Kos</span>

        <span>
            Dicetak pada:
            {{ now()->translatedFormat('d F Y, H:i') }}
        </span>
    </div>

</div>
@endsection

@push('scripts')
<script>
    /* GRAFIK PENDAPATAN DARI DATABASE */

    const chartLabels = @json($chartLabels);
    const chartValues = @json($chartData);

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(value) || 0);
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function renderChart() {
        const chart = document.getElementById('incomeChart');

        if (!chart) {
            return;
        }

        if (
            !Array.isArray(chartLabels) ||
            !Array.isArray(chartValues) ||
            chartLabels.length === 0
        ) {
            chart.innerHTML = `
                <div style="width:100%;text-align:center;color:#75817A;font-size:12px;margin:auto">
                    Belum ada data grafik pada periode ini.
                </div>
            `;

            return;
        }

        const maxValue = Math.max(
            ...chartValues.map(value => Number(value) || 0),
            1
        );

        chart.innerHTML = chartLabels.map((label, index) => {
            const value = Number(chartValues[index]) || 0;

            const height = value > 0
                ? Math.max(4, (value / maxValue) * 145)
                : 3;

            const valueLabel = value >= 1000000
                ? (value / 1000000).toFixed(1) + 'jt'
                : value >= 1000
                    ? (value / 1000).toFixed(0) + 'rb'
                    : value > 0
                        ? String(value)
                        : '';

            return `
                <div class="chart-column">
                    <span class="chart-value">
                        ${escapeHtml(valueLabel)}
                    </span>

                    <div
                        class="chart-bar"
                        data-height="${height}"
                        title="${escapeHtml(formatRupiah(value))}">
                    </div>

                    <span class="chart-month">
                        ${escapeHtml(label)}
                    </span>
                </div>
            `;
        }).join('');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                chart.querySelectorAll('.chart-bar').forEach((bar, index) => {
                    const height = Number(bar.dataset.height) || 3;

                    bar.style.height = height + 'px';

                    setTimeout(() => {
                        bar.classList.add('is-visible');
                    }, index * 65 + 80);
                });
            });
        });
    }

    /* ANIMASI PROGRESS STATUS */

    function animateProgress() {
        document.querySelectorAll('.report-page .progress-fill').forEach((bar, index) => {
            const target = Number(bar.dataset.progress) || 0;

            setTimeout(() => {
                bar.style.width = Math.max(0, Math.min(100, target)) + '%';
            }, 200 + index * 140);
        });
    }

    /* CETAK LAPORAN */

    function printReport() {
        window.print();
    }

    /* INISIALISASI */

    document.addEventListener('DOMContentLoaded', () => {
        renderChart();
        animateProgress();
    });
</script>
@endpush
