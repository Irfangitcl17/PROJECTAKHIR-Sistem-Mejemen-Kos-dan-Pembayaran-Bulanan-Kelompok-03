
@extends('layouts.petugas')

@section('page-title', 'Booking Kos')
@section('page-subtitle', 'Kelola permohonan booking dan persetujuan calon penghuni')

@section('content')

@php
    $petugasStatusLabels = [
        'menunggu' => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
        'selesai' => 'Selesai',
    ];

    $formatTanggal = function ($tanggal) {
        if (!$tanggal) return '-';

        try {
            return \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };
@endphp

<style>
    /* =====================================================
       BOOKING PETUGAS - KOSHAVEN GREEN THEME
    ===================================================== */

    .booking-page {
        --booking-green: #24483D;
        --booking-green-dark: #18372E;
        --booking-green-soft: #527665;
        --booking-green-pale: #EAF1EB;
        --booking-cream: #F5F3EB;
        --booking-white: #FFFFFF;
        --booking-ink: #24332D;
        --booking-muted: #75817A;
        --booking-line: #E5E9E3;
        --booking-gold: #C69B62;

        width: 100%;
        min-width: 0;
        padding: 30px 35px 35px;
        color: var(--booking-ink);
        font-family: 'DM Sans', sans-serif;
    }

    .booking-page *,
    .booking-page *::before,
    .booking-page *::after {
        box-sizing: border-box;
    }

    .booking-page button,
    .booking-page input,
    .booking-page select,
    .booking-page textarea {
        font: inherit;
    }

    /* PAGE HEADING */

    .booking-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 26px;
    }

    .booking-eyebrow {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: var(--booking-green-soft);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
        text-transform: uppercase;
    }

    .booking-eyebrow i {
        color: var(--booking-gold);
        font-size: 14px;
    }

    .booking-title {
        margin: 0;
        color: var(--booking-green);
        font-family: 'Manrope', sans-serif;
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .booking-description {
        margin-top: 8px;
        color: var(--booking-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .booking-access {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        color: var(--booking-green);
        background: var(--booking-green-pale);
        border: 1px solid #DCE8DE;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* SESSION ALERTS */

    .booking-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-bottom: 17px;
        border-radius: 11px;
        font-size: 12px;
        line-height: 1.6;
    }

    .booking-alert i {
        flex-shrink: 0;
        font-size: 16px;
    }

    .booking-alert.success {
        color: #286448;
        background: #EAF5EE;
        border: 1px solid #D3E9DA;
    }

    .booking-alert.error {
        color: #A34F49;
        background: #FBF0EE;
        border: 1px solid #F0D9D5;
    }

    /* STATISTICS */

    .booking-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .booking-stat-card {
        position: relative;
        min-width: 0;
        overflow: hidden;
        padding: 19px 20px;
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(28,55,44,.035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .booking-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(28,55,44,.07);
    }

    .booking-stat-card::after {
        content: '';
        position: absolute;
        right: -28px;
        bottom: -38px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--booking-green-pale);
        opacity: .7;
    }

    .booking-stat-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .booking-stat-label {
        color: var(--booking-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .booking-stat-icon {
        display: grid;
        place-items: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        color: var(--booking-green);
        background: var(--booking-green-pale);
        border-radius: 11px;
        font-size: 17px;
    }

    .booking-stat-number {
        position: relative;
        z-index: 1;
        display: block;
        margin-top: 13px;
        color: var(--booking-green);
        font-family: 'Manrope', sans-serif;
        font-size: 27px;
        font-weight: 800;
    }

    .booking-stat-note {
        position: relative;
        z-index: 1;
        margin-top: 4px;
        color: var(--booking-muted);
        font-size: 10px;
    }

    /* TABLE CARD */

    .booking-card {
        overflow: hidden;
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(28,55,44,.035);
    }

    .booking-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid var(--booking-line);
    }

    .booking-card-header h3 {
        margin: 0;
        color: var(--booking-green);
        font-family: 'Manrope', sans-serif;
        font-size: 15px;
        font-weight: 800;
    }

    .booking-card-header p {
        margin: 5px 0 0;
        color: var(--booking-muted);
        font-size: 11px;
    }

    .booking-table-count {
        padding: 7px 11px;
        color: var(--booking-green);
        background: var(--booking-green-pale);
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* FILTER */

    .booking-filter-area {
        padding: 17px 23px;
        border-bottom: 1px solid var(--booking-line);
    }

    .booking-filter-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        width: 100%;
    }

    .booking-search-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .booking-search-wrap i {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: var(--booking-muted);
        font-size: 14px;
        pointer-events: none;
    }

    .booking-search-input,
    .booking-filter-select {
        width: 100%;
        height: 42px;
        outline: none;
        color: var(--booking-ink);
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 9px;
        font-size: 11px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .booking-search-input {
        padding: 0 13px 0 37px;
    }

    .booking-search-input::placeholder {
        color: #9AA59E;
    }

    .booking-filter-select {
        min-width: 160px;
        padding: 0 12px;
    }

    .booking-search-input:focus,
    .booking-filter-select:focus,
    .booking-form-textarea:focus {
        border-color: var(--booking-green-soft);
        box-shadow: 0 0 0 3px rgba(82,118,101,.10);
    }

    /* BUTTONS */

    .booking-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 0 14px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .booking-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .booking-btn-primary {
        color: var(--booking-white);
        background: var(--booking-green);
        border-color: var(--booking-green);
    }

    .booking-btn-primary:hover {
        color: var(--booking-white);
        background: var(--booking-green-dark);
    }

    .booking-btn-outline {
        color: var(--booking-green);
        background: var(--booking-white);
        border-color: var(--booking-line);
    }

    .booking-btn-outline:hover {
        background: var(--booking-green-pale);
        border-color: #C9D9CC;
    }

    .booking-btn-danger {
        color: #A34F49;
        background: #FBF0EE;
        border-color: #F0D9D5;
    }

    .booking-btn-danger:hover {
        background: #F6E4E1;
    }

    /* TABLE */

    .booking-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
    }

    .booking-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .booking-table thead {
        background: #F8FAF7;
    }

    .booking-table th {
        padding: 14px 17px;
        color: var(--booking-muted);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .booking-table td {
        padding: 15px 17px;
        color: var(--booking-ink);
        border-top: 1px solid #EDF0EC;
        font-size: 11px;
        vertical-align: middle;
    }

    .booking-table tbody tr {
        transition: background .2s ease;
    }

    .booking-table tbody tr:hover {
        background: #FAFCF9;
    }

    .booking-code {
        color: var(--booking-green);
        font-weight: 800;
        white-space: nowrap;
    }

    .booking-tenant-name {
        display: block;
        color: var(--booking-ink);
        font-size: 11px;
        font-weight: 700;
    }

    .booking-sub-text {
        display: block;
        margin-top: 4px;
        color: var(--booking-muted);
        font-size: 10px;
    }

    .booking-room-label {
        color: var(--booking-green);
        font-weight: 800;
    }

    /* STATUS */

    .booking-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .booking-status::before {
        content: '';
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        border-radius: 50%;
        background: currentColor;
    }

    .booking-status-menunggu {
        color: #9A702F;
        background: #FBF3E4;
    }

    .booking-status-disetujui {
        color: #286448;
        background: #EAF5EE;
    }

    .booking-status-ditolak {
        color: #A34F49;
        background: #FBF0EE;
    }

    .booking-status-dibatalkan {
        color: #68756D;
        background: #EFF2EF;
    }

    .booking-status-selesai {
        color: #496C91;
        background: #EDF3F9;
    }

    /* ACTIONS */

    .booking-action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .booking-icon-btn {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        padding: 0;
        color: var(--booking-green);
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        transition: .2s ease;
    }

    .booking-icon-btn:hover {
        background: var(--booking-green-pale);
        border-color: #C9D9CC;
    }

    .booking-icon-btn.approve {
        color: #286448;
        background: #F1F8F3;
        border-color: #D8EBDD;
    }

    .booking-icon-btn.approve:hover {
        background: #E3F1E7;
    }

    .booking-icon-btn.reject {
        color: #A34F49;
        background: #FBF3F1;
        border-color: #F0DEDA;
    }

    .booking-icon-btn.reject:hover {
        background: #F7E6E2;
    }

    /* EMPTY STATE */

    .booking-empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .booking-empty-icon {
        display: grid;
        place-items: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        color: var(--booking-green);
        background: var(--booking-green-pale);
        border-radius: 18px;
        font-size: 25px;
    }

    .booking-empty-state h4 {
        margin: 0 0 7px;
        color: var(--booking-green);
        font-family: 'Manrope', sans-serif;
        font-size: 15px;
        font-weight: 800;
    }

    .booking-empty-state p {
        color: var(--booking-muted);
        font-size: 11px;
    }

    /* PAGINATION */

    .booking-pagination {
        padding: 17px 22px;
        border-top: 1px solid var(--booking-line);
    }

    .booking-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .booking-pagination nav > div:first-child {
        display: none;
    }

    .booking-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .booking-pagination a,
    .booking-pagination span[aria-current="page"] span,
    .booking-pagination span[aria-disabled="true"] span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 9px;
        color: var(--booking-green);
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 8px;
        font-size: 11px;
    }

    .booking-pagination span[aria-current="page"] span {
        color: var(--booking-white);
        background: var(--booking-green);
        border-color: var(--booking-green);
    }

    .booking-pagination span[aria-disabled="true"] span {
        opacity: .4;
    }

    /* MODAL */

    .booking-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(24,55,46,.48);
        backdrop-filter: blur(4px);
    }

    .booking-modal-overlay.show {
        display: flex;
    }

    .booking-modal-box {
        width: 100%;
        max-width: 570px;
        max-height: 90vh;
        overflow-y: auto;
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 17px;
        box-shadow: 0 25px 80px rgba(24,55,46,.18);
        animation: bookingModalIn .2s ease;
    }

    @keyframes bookingModalIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .booking-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 23px;
        border-bottom: 1px solid var(--booking-line);
    }

    .booking-modal-header h3 {
        margin: 0;
        color: var(--booking-green);
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        font-weight: 800;
    }

    .booking-modal-close {
        display: grid;
        place-items: center;
        width: 33px;
        height: 33px;
        color: var(--booking-muted);
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 9px;
        font-size: 14px;
        cursor: pointer;
    }

    .booking-modal-close:hover {
        color: var(--booking-green);
        background: var(--booking-green-pale);
    }

    .booking-modal-body {
        padding: 22px 23px;
    }

    .booking-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .booking-detail-item {
        min-width: 0;
        padding: 13px;
        background: #F8FAF7;
        border: 1px solid var(--booking-line);
        border-radius: 10px;
    }

    .booking-detail-item.full {
        grid-column: 1 / -1;
    }

    .booking-detail-item label {
        display: block;
        margin-bottom: 7px;
        color: var(--booking-muted);
        font-size: 10px;
        font-weight: 600;
    }

    .booking-detail-item strong {
        display: block;
        color: var(--booking-ink);
        font-size: 11px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .booking-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 16px 23px;
        border-top: 1px solid var(--booking-line);
    }

    /* REJECTION FORM */

    .booking-form-label {
        display: block;
        margin-bottom: 9px;
        color: var(--booking-ink);
        font-size: 11px;
        font-weight: 700;
    }

    .booking-form-textarea {
        display: block;
        width: 100%;
        min-height: 115px;
        padding: 12px;
        resize: vertical;
        outline: none;
        color: var(--booking-ink);
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.6;
    }

    .booking-form-textarea::placeholder {
        color: #9AA59E;
    }

    .booking-form-hint {
        margin-top: 7px;
        color: var(--booking-muted);
        font-size: 10px;
    }

    .booking-alert-note {
        padding: 12px 14px;
        margin-bottom: 17px;
        color: #89652E;
        background: #FBF5E9;
        border: 1px solid #F0E4C9;
        border-radius: 9px;
        font-size: 11px;
        line-height: 1.7;
    }

    /* LOADING AND ERROR */

    .booking-loading {
        padding: 35px 15px;
        text-align: center;
    }

    .booking-loading i {
        display: block;
        margin-bottom: 12px;
        color: var(--booking-green-soft);
        font-size: 25px;
    }

    .booking-loading h4 {
        color: var(--booking-green);
        font-size: 14px;
    }

    .booking-loading p {
        margin-top: 6px;
        color: var(--booking-muted);
        font-size: 11px;
    }

    .booking-detail-error {
        display: none;
        padding: 15px;
        color: #A34F49;
        background: #FBF0EE;
        border: 1px solid #F0D9D5;
        border-radius: 9px;
        font-size: 11px;
        line-height: 1.6;
    }

    /* TOAST */

    .booking-toast-container {
        position: fixed;
        top: 95px;
        right: 22px;
        z-index: 3000;
        display: flex;
        flex-direction: column;
        gap: 9px;
        pointer-events: none;
    }

    .booking-toast {
        min-width: 260px;
        max-width: 380px;
        padding: 13px 16px;
        color: var(--booking-ink);
        background: var(--booking-white);
        border: 1px solid var(--booking-line);
        border-radius: 11px;
        box-shadow: 0 10px 30px rgba(28,55,44,.12);
        font-size: 12px;
        animation: bookingModalIn .2s ease;
    }

    .booking-toast.success {
        border-left: 4px solid #4B9670;
    }

    .booking-toast.error {
        border-left: 4px solid #C46D65;
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .booking-page {
            padding-left: 25px;
            padding-right: 25px;
        }

        .booking-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .booking-page {
            padding: 23px 17px 28px;
        }

        .booking-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 21px;
        }

        .booking-access {
            align-self: flex-start;
        }

        .booking-card-header,
        .booking-filter-area {
            padding-left: 16px;
            padding-right: 16px;
        }

        .booking-detail-grid {
            grid-template-columns: 1fr;
        }

        .booking-detail-item.full {
            grid-column: auto;
        }
    }

    @media (max-width: 480px) {
        .booking-page {
            padding: 19px 12px 24px;
        }

        .booking-stats {
            gap: 10px;
        }

        .booking-stat-card {
            padding: 14px;
        }

        .booking-stat-number {
            font-size: 23px;
        }

        .booking-stat-label {
            font-size: 10px;
        }

        .booking-stat-icon {
            width: 31px;
            height: 31px;
            font-size: 15px;
        }

        .booking-filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .booking-search-wrap {
            min-width: 0;
            width: 100%;
        }

        .booking-filter-select,
        .booking-filter-form .booking-btn {
            width: 100%;
        }

        .booking-modal-overlay {
            padding: 10px;
        }

        .booking-modal-header,
        .booking-modal-body,
        .booking-modal-footer {
            padding-left: 16px;
            padding-right: 16px;
        }

        .booking-modal-footer {
            flex-wrap: wrap;
        }

        .booking-modal-footer .booking-btn {
            flex: 1;
        }

        .booking-toast-container {
            top: 78px;
            right: 12px;
            left: 12px;
        }

        .booking-toast {
            min-width: 0;
            max-width: none;
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .booking-page *,
        .booking-page *::before,
        .booking-page *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<div class="booking-page">

    {{-- PAGE HEADING --}}

    <section class="booking-heading">
        <div>
            <div class="booking-eyebrow">
                <i class="bi bi-calendar-check"></i>
                Manajemen Pemesanan
            </div>

            <h2 class="booking-title">Booking Kos</h2>

            <p class="booking-description">
                Pantau permohonan booking dan bantu proses persetujuan calon penghuni.
            </p>
        </div>

        <div class="booking-access">
            <i class="bi bi-shield-check"></i>
            Akses Petugas
        </div>
    </section>


    {{-- NOTIFIKASI SESSION --}}

    @if(session('success'))
        <div class="booking-alert success">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="booking-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="booking-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif


    {{-- STATISTIK --}}

    <section class="booking-stats">

        <div class="booking-stat-card">
            <div class="booking-stat-top">
                <span class="booking-stat-label">Total Booking</span>
                <span class="booking-stat-icon">
                    <i class="bi bi-calendar2-week"></i>
                </span>
            </div>
            <strong class="booking-stat-number">
                {{ number_format($totalBooking ?? 0) }}
            </strong>
            <div class="booking-stat-note">Seluruh data pemesanan</div>
        </div>

        <div class="booking-stat-card">
            <div class="booking-stat-top">
                <span class="booking-stat-label">Menunggu</span>
                <span class="booking-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
            <strong class="booking-stat-number">
                {{ number_format($waitingBooking ?? 0) }}
            </strong>
            <div class="booking-stat-note">Menunggu proses persetujuan</div>
        </div>

        <div class="booking-stat-card">
            <div class="booking-stat-top">
                <span class="booking-stat-label">Disetujui</span>
                <span class="booking-stat-icon">
                    <i class="bi bi-check2-circle"></i>
                </span>
            </div>
            <strong class="booking-stat-number">
                {{ number_format($approvedBooking ?? 0) }}
            </strong>
            <div class="booking-stat-note">Booking telah disetujui</div>
        </div>

        <div class="booking-stat-card">
            <div class="booking-stat-top">
                <span class="booking-stat-label">Ditolak</span>
                <span class="booking-stat-icon">
                    <i class="bi bi-x-circle"></i>
                </span>
            </div>
            <strong class="booking-stat-number">
                {{ number_format($rejectedBooking ?? 0) }}
            </strong>
            <div class="booking-stat-note">Booking tidak disetujui</div>
        </div>

    </section>


    {{-- TABEL BOOKING --}}

    <section class="booking-card">

        <div class="booking-card-header">
            <div>
                <h3>Daftar Booking Penghuni</h3>
                <p>Informasi pemesanan kamar KosHaven</p>
            </div>

            <span class="booking-table-count">
                {{ $bookings->total() }} Data
            </span>
        </div>


        {{-- PENCARIAN DAN FILTER --}}

        <div class="booking-filter-area">
            <form action="{{ route('petugas.booking.index') }}"
                  method="GET"
                  class="booking-filter-form">

                <div class="booking-search-wrap">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        name="search"
                        class="booking-search-input"
                        placeholder="Cari nama penghuni atau nomor kamar..."
                        value="{{ request('search') }}"
                        maxlength="100"
                        aria-label="Cari nama penghuni atau nomor kamar"
                    >
                </div>

                <select name="status"
                        class="booking-filter-select"
                        aria-label="Filter status booking">

                    <option value="">Semua Status</option>

                    <option value="menunggu" @selected(request('status') === 'menunggu')>
                        Menunggu
                    </option>

                    <option value="disetujui" @selected(request('status') === 'disetujui')>
                        Disetujui
                    </option>

                    <option value="ditolak" @selected(request('status') === 'ditolak')>
                        Ditolak
                    </option>

                    <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>
                        Dibatalkan
                    </option>

                    <option value="selesai" @selected(request('status') === 'selesai')>
                        Selesai
                    </option>

                </select>

                <button type="submit" class="booking-btn booking-btn-primary">
                    <i class="bi bi-funnel"></i>
                    Filter
                </button>

                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('petugas.booking.index') }}"
                       class="booking-btn booking-btn-outline">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </a>
                @endif

            </form>
        </div>


        {{-- DATA TABLE --}}

        <div class="booking-table-wrap">
            <table class="booking-table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Calon Penghuni</th>
                        <th>Kamar</th>
                        <th>Tanggal Booking</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($bookings as $booking)

                    @php
                        $bookingStatus = $booking->status ?? 'menunggu';

                        $dpTerverifikasi = $booking->pembayarans
                            ->contains(function ($payment) {
                                return $payment->jenis_pembayaran === 'dp_booking'
                                    && $payment->status === 'disetujui';
                            });

                        $dpMasihMenunggu = $booking->pembayarans
                            ->contains(function ($payment) {
                                return $payment->jenis_pembayaran === 'dp_booking'
                                    && $payment->status === 'menunggu_verifikasi';
                            });

                        $bolehTolak = $bookingStatus === 'menunggu' && !$dpTerverifikasi;
                    @endphp

                    <tr>
                        <td>
                            <span class="booking-code">
                                BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>

                        <td>
                            <span class="booking-tenant-name">
                                {{ $booking->user->name ?? 'Pengguna tidak ditemukan' }}
                            </span>

                            <span class="booking-sub-text">
                                {{ $booking->user->email ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="booking-room-label">
                                {{ $booking->kamar->nomor_kamar ?? '-' }}
                            </span>

                            <span class="booking-sub-text">
                                {{ $booking->kamar->tipe ?? '-' }}
                            </span>
                        </td>

                        <td>{{ $formatTanggal($booking->tanggal_booking) }}</td>

                        <td>{{ $formatTanggal($booking->tanggal_masuk) }}</td>

                        <td>
                            <span class="booking-status booking-status-{{ $bookingStatus }}">
                                {{ $petugasStatusLabels[$bookingStatus] ?? ucfirst($bookingStatus) }}
                            </span>

                            @if($bookingStatus === 'menunggu')
                                <span class="booking-sub-text">
                                    @if($dpTerverifikasi)
                                        DP terverifikasi
                                    @elseif($dpMasihMenunggu)
                                        DP menunggu verifikasi Owner
                                    @else
                                        Menunggu verifikasi DP
                                    @endif
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="booking-action-group">

                                <button
                                    type="button"
                                    class="booking-icon-btn"
                                    title="Lihat detail"
                                    aria-label="Lihat detail booking"
                                    onclick="showBookingDetail({{ $booking->id }})">
                                    <i class="bi bi-eye"></i>
                                </button>

                                @if($bookingStatus === 'menunggu' && $dpTerverifikasi)

                                    <form
                                        action="{{ route('petugas.booking.approve', $booking->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Setujui booking ini?')">

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="booking-icon-btn approve"
                                            title="Setujui booking"
                                            aria-label="Setujui booking">
                                            <i class="bi bi-check-lg"></i>
                                        </button>

                                    </form>

                                @endif

                                @if($bolehTolak)

                                    <button
                                        type="button"
                                        class="booking-icon-btn reject"
                                        title="Tolak booking"
                                        aria-label="Tolak booking"
                                        onclick="openBookingRejectModal({{ $booking->id }})">
                                        <i class="bi bi-x-lg"></i>
                                    </button>

                                @endif

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            <div class="booking-empty-state">
                                <div class="booking-empty-icon">
                                    <i class="bi bi-calendar-x"></i>
                                </div>

                                <h4>Belum Ada Data Booking</h4>

                                <p>
                                    Data pemesanan kamar akan muncul di halaman ini.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>
        </div>


        {{-- PAGINATION --}}

        @if($bookings->hasPages())
            <div class="booking-pagination">
                {{ $bookings->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>


{{-- =====================================================
     MODAL DETAIL BOOKING
===================================================== --}}

<div class="booking-modal-overlay"
     id="bookingDetailModal"
     onclick="closeBookingModalOutside(event, 'bookingDetailModal')">

    <div class="booking-modal-box" role="dialog" aria-modal="true" aria-labelledby="bookingDetailTitle">

        <div class="booking-modal-header">
            <h3 id="bookingDetailTitle">Detail Booking</h3>

            <button type="button"
                    class="booking-modal-close"
                    onclick="closeBookingModal('bookingDetailModal')"
                    aria-label="Tutup modal">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="booking-modal-body">

            <div id="bookingDetailLoading" class="booking-loading">
                <i class="bi bi-arrow-repeat"></i>
                <h4>Memuat Data...</h4>
                <p>Mohon tunggu sebentar.</p>
            </div>

            <div class="booking-detail-grid"
                 id="bookingDetailContent"
                 style="display:none;">

                <div class="booking-detail-item">
                    <label>Kode Booking</label>
                    <strong id="detailKode">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Status Booking</label>
                    <strong id="detailStatus">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Nama Penghuni</label>
                    <strong id="detailNama">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Email</label>
                    <strong id="detailEmail">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Nomor Telepon</label>
                    <strong id="detailTelepon">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Nomor Kamar</label>
                    <strong id="detailKamar">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Tipe Kamar</label>
                    <strong id="detailTipe">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Harga Kamar</label>
                    <strong id="detailHarga">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Tanggal Booking</label>
                    <strong id="detailTanggalBooking">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Tanggal Masuk</label>
                    <strong id="detailTanggalMasuk">-</strong>
                </div>

                <div class="booking-detail-item">
                    <label>Tanggal Keluar</label>
                    <strong id="detailTanggalKeluar">-</strong>
                </div>

                <div class="booking-detail-item full">
                    <label>Catatan Booking</label>
                    <strong id="detailCatatan">Tidak ada catatan.</strong>
                </div>

                <div class="booking-detail-item full"
                     id="alasanContainer"
                     style="display:none;">

                    <label>Alasan Penolakan</label>
                    <strong id="detailAlasan">-</strong>
                </div>

            </div>

            <div id="bookingDetailError" class="booking-detail-error">
                <i class="bi bi-exclamation-circle"></i>
                Gagal mengambil detail booking. Silakan coba kembali.
            </div>

        </div>

        <div class="booking-modal-footer">
            <button type="button"
                    class="booking-btn booking-btn-outline"
                    onclick="closeBookingModal('bookingDetailModal')">
                Tutup
            </button>
        </div>

    </div>
</div>


{{-- =====================================================
     MODAL TOLAK BOOKING
===================================================== --}}

<div class="booking-modal-overlay"
     id="bookingRejectModal"
     onclick="closeBookingModalOutside(event, 'bookingRejectModal')">

    <div class="booking-modal-box" role="dialog" aria-modal="true" aria-labelledby="bookingRejectTitle">

        <form id="bookingRejectForm" method="POST">

            @csrf
            @method('PATCH')

            <div class="booking-modal-header">
                <h3 id="bookingRejectTitle">Tolak Booking</h3>

                <button type="button"
                        class="booking-modal-close"
                        onclick="closeBookingModal('bookingRejectModal')"
                        aria-label="Tutup modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="booking-modal-body">

                <div class="booking-alert-note">
                    <i class="bi bi-info-circle"></i>
                    Pastikan alasan penolakan sudah jelas. Booking yang DP-nya telah diverifikasi Owner tidak dapat ditolak melalui proses ini.
                </div>

                <label for="alasanPenolakan" class="booking-form-label">
                    Alasan Penolakan
                    <span style="color:#B96D65;">*</span>
                </label>

                <textarea
                    name="alasan_penolakan"
                    id="alasanPenolakan"
                    class="booking-form-textarea"
                    minlength="5"
                    maxlength="1000"
                    required
                    placeholder="Tuliskan alasan penolakan booking..."
                ></textarea>

                <div class="booking-form-hint">
                    Minimal 5 karakter dan maksimal 1.000 karakter.
                </div>

            </div>

            <div class="booking-modal-footer">

                <button type="button"
                        class="booking-btn booking-btn-outline"
                        onclick="closeBookingModal('bookingRejectModal')">
                    Batal
                </button>

                <button type="submit"
                        class="booking-btn booking-btn-danger"
                        id="bookingRejectSubmit">
                    <i class="bi bi-x-circle"></i>
                    Tolak Booking
                </button>

            </div>

        </form>

    </div>
</div>


{{-- TOAST --}}

<div class="booking-toast-container" id="bookingToastContainer"></div>


@push('scripts')
<script>
(function () {
    'use strict';

    const bookingShowUrl = @json(route('petugas.booking.show', ['booking' => '__ID__']));
    const bookingRejectUrl = @json(route('petugas.booking.reject', ['booking' => '__ID__']));

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const detailModal = document.getElementById('bookingDetailModal');
    const rejectModal = document.getElementById('bookingRejectModal');
    const rejectForm = document.getElementById('bookingRejectForm');

    /* =====================================================
       MODAL CONTROL
    ===================================================== */

    window.closeBookingModal = function (id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('show');
        }
    };

    window.closeBookingModalOutside = function (event, id) {
        if (event.target.id === id) {
            window.closeBookingModal(id);
        }
    };

    /* =====================================================
       DATE AND CURRENCY FORMAT
    ===================================================== */

    function formatDate(value) {
        if (!value) return '-';

        const date = new Date(
            value + (value.length === 10 ? 'T00:00:00' : '')
        );

        if (Number.isNaN(date.getTime())) return '-';

        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(date);
    }

    function formatRupiah(value) {
        if (value === null || value === undefined || value === '') {
            return '-';
        }

        const nominal = Number(value);

        if (!Number.isFinite(nominal)) return '-';

        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(nominal);
    }

    function setDetail(id, value) {
        const element = document.getElementById(id);

        if (!element) return;

        element.textContent =
            value === null || value === undefined || value === ''
                ? '-'
                : value;
    }

    /* =====================================================
       SHOW BOOKING DETAIL
    ===================================================== */

    window.showBookingDetail = async function (id) {
        const loading = document.getElementById('bookingDetailLoading');
        const content = document.getElementById('bookingDetailContent');
        const error = document.getElementById('bookingDetailError');

        detailModal.classList.add('show');

        loading.style.display = 'block';
        content.style.display = 'none';
        error.style.display = 'none';

        try {
            const url = bookingShowUrl.replace(
                '__ID__',
                encodeURIComponent(id)
            );

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok || !result.success || !result.data) {
                throw new Error(
                    result.message || 'Gagal mengambil data booking.'
                );
            }

            const data = result.data;

            setDetail(
                'detailKode',
                'BK-' + String(data.id).padStart(5, '0')
            );

            setDetail('detailStatus', data.status);
            setDetail('detailNama', data.nama_penghuni);
            setDetail('detailEmail', data.email);
            setDetail('detailTelepon', data.telepon);
            setDetail('detailKamar', data.nomor_kamar);
            setDetail('detailTipe', data.tipe_kamar);
            setDetail('detailHarga', formatRupiah(data.harga_kamar));

            setDetail(
                'detailTanggalBooking',
                formatDate(data.tanggal_booking)
            );

            setDetail(
                'detailTanggalMasuk',
                formatDate(data.tanggal_masuk)
            );

            setDetail(
                'detailTanggalKeluar',
                formatDate(data.tanggal_keluar)
            );

            setDetail(
                'detailCatatan',
                data.catatan || 'Tidak ada catatan.'
            );

            const alasanContainer = document.getElementById('alasanContainer');

            if (data.alasan_penolakan) {
                setDetail('detailAlasan', data.alasan_penolakan);
                alasanContainer.style.display = 'block';
            } else {
                alasanContainer.style.display = 'none';
            }

            loading.style.display = 'none';
            content.style.display = 'grid';

        } catch (err) {
            console.error('Booking detail error:', err);

            loading.style.display = 'none';
            error.style.display = 'block';
        }
    };

    /* =====================================================
       REJECT BOOKING
    ===================================================== */

    window.openBookingRejectModal = function (id) {
        rejectForm.action = bookingRejectUrl.replace(
            '__ID__',
            encodeURIComponent(id)
        );

        rejectForm.reset();

        const submitButton = document.getElementById('bookingRejectSubmit');

        submitButton.disabled = false;
        submitButton.innerHTML =
            '<i class="bi bi-x-circle"></i> Tolak Booking';

        rejectModal.classList.add('show');

        document.getElementById('alasanPenolakan').focus();
    };

    rejectForm.addEventListener('submit', function (event) {
        const alasan = document
            .getElementById('alasanPenolakan')
            .value.trim();

        if (alasan.length < 5 || alasan.length > 1000) {
            event.preventDefault();

            showBookingToast(
                'Alasan penolakan harus 5–1.000 karakter.',
                'error'
            );

            return;
        }

        const submitButton = document.getElementById('bookingRejectSubmit');

        submitButton.disabled = true;
        submitButton.innerHTML =
            '<i class="bi bi-hourglass-split"></i> Memproses...';
    });

    /* =====================================================
       TOAST
    ===================================================== */

    function showBookingToast(message, type = 'success') {
        const container = document.getElementById('bookingToastContainer');
        const toast = document.createElement('div');

        toast.className = 'booking-toast ' + type;
        toast.textContent = message;

        container.appendChild(toast);

        setTimeout(function () {
            toast.remove();
        }, 4000);
    }

    /* =====================================================
       KEYBOARD SUPPORT
    ===================================================== */

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        if (detailModal.classList.contains('show')) {
            window.closeBookingModal('bookingDetailModal');
        }

        if (rejectModal.classList.contains('show')) {
            window.closeBookingModal('bookingRejectModal');
        }
    });

})();
</script>
@endpush

@endsection
