<<<<<<< HEAD
﻿
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#191D22">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran - KosHaven</title>
=======

@extends('layouts.admin')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

@section('page-title', 'Pembayaran')
@section('page-subtitle', 'Kelola dan verifikasi pembayaran penghuni KosHaven')

@push('styles')
<style>
    :root {
        --bg: #F5F3EB;
        --surface: #FFFFFF;
        --surface-light: #EAF1EB;
        --surface-soft: #F5F3EB;
        --green: #24483D;
        --green-dark: #18372E;
        --green-light: #527665;
        --gold: #C69B62;
        --gold-light: #D9B77F;
        --gold-soft: rgba(198, 155, 98, .14);
        --text: #24332D;
        --muted: #75817A;
        --muted-dark: #527665;
        --border: #E5E9E3;
        --success: #24483D;
        --success-bg: #EAF1EB;
        --warning: #A77936;
        --warning-bg: #F8F0DF;
        --danger: #B76565;
        --danger-bg: #FBECEC;
        --shadow: 0 8px 25px rgba(36, 72, 61, .07);
    }

    .content {
        background: transparent;
        color: var(--text);
        min-width: 0;
    }

    .content * {
        box-sizing: border-box;
    }

    .content a {
        text-decoration: none;
        color: inherit;
    }

    .content button,
    .content input,
    .content select,
    .content textarea {
        font-family: inherit;
    }

    .content button:focus-visible,
    .content a:focus-visible,
    .content input:focus-visible,
    .content select:focus-visible,
    .content textarea:focus-visible {
        outline: 2px solid var(--gold);
        outline-offset: 3px;
    }

    /* HEADER HALAMAN */

    .welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 27px;
    }

    .welcome h1 {
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        color: var(--green-dark);
        letter-spacing: -.5px;
    }

    .welcome p {
        color: var(--muted);
        font-size: 12px;
        margin-top: 7px;
        line-height: 1.7;
    }

    .date-label {
        padding: 11px 16px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 10px;
        color: var(--muted);
        font-size: 11px;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(36,72,61,.03);
    }

    .date-label i {
        color: var(--gold);
        margin-right: 6px;
    }

    /* STATISTIK */

    .stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
        width: 100%;
        min-width: 0;
    }

    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px;
        transition: .25s ease;
        min-width: 0;
        overflow: hidden;
        position: relative;
        box-shadow: var(--shadow);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -35px;
        bottom: -55px;
        border-radius: 50%;
        background: rgba(198,155,98,.08);
        pointer-events: none;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(36,72,61,.25);
        box-shadow: 0 12px 28px rgba(36,72,61,.10);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: var(--gold-soft);
        color: #A77936;
        border: 1px solid rgba(198,155,98,.2);
        border-radius: 11px;
        font-size: 19px;
    }

    .stat-card:nth-child(2) .stat-icon {
        background: var(--success-bg);
        color: var(--success);
        border-color: rgba(36,72,61,.12);
    }

    .stat-card:nth-child(3) .stat-icon {
        background: var(--warning-bg);
        color: var(--warning);
        border-color: rgba(167,121,54,.15);
    }

    .stat-card:nth-child(4) .stat-icon {
        background: var(--danger-bg);
        color: var(--danger);
        border-color: rgba(183,101,101,.15);
    }

    .stat-card:nth-child(5) .stat-icon {
        background: var(--warning-bg);
        color: var(--warning);
        border-color: rgba(167,121,54,.15);
    }

    .stat-card h3 {
        font-size: 26px;
        color: var(--green-dark);
        margin-bottom: 6px;
        overflow-wrap: anywhere;
        font-weight: 800;
        letter-spacing: -.7px;
        font-variant-numeric: tabular-nums;
    }

    .stat-card:first-child h3 {
        white-space: nowrap;
        overflow-wrap: normal;
        font-size: clamp(16px, 2vw, 25px);
        letter-spacing: -.8px;
        line-height: 1.35;
        max-width: 100%;
    }

    .stat-card p {
        font-size: 11px;
        color: var(--muted);
        line-height: 1.6;
    }

    /* PANEL DAN TABEL */

    .panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 15px;
        padding: 24px;
        box-shadow: var(--shadow);
        min-width: 0;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .panel-heading h3 {
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        color: var(--green-dark);
    }

    /* FILTER */

    .filters {
        display: grid;
        grid-template-columns: minmax(180px, 1.5fr) minmax(145px, 1fr) minmax(140px, 1fr) auto auto;
        gap: 10px;
        margin-bottom: 21px;
        align-items: center;
    }

    .search-box {
        position: relative;
        min-width: 0;
    }

    .search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 13px;
    }

    .search-box input,
    .filters select,
    .filters input[type="month"] {
        width: 100%;
        height: 43px;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 0 12px;
        background: #FFFFFF;
        color: var(--text);
        outline: none;
        font-size: 11px;
        min-width: 0;
        transition: .2s;
        color-scheme: light;
    }

    .search-box input {
        padding-left: 37px;
    }

    .search-box input::placeholder {
        color: #98A39C;
    }

    .search-box input:focus,
    .filters select:focus,
    .filters input[type="month"]:focus {
        border-color: var(--green-light);
        box-shadow: 0 0 0 3px rgba(36,72,61,.09);
    }

    .filter-button {
        height: 43px;
        padding: 0 17px;
        border: 1px solid var(--green);
        border-radius: 8px;
        background: var(--green);
        color: #FFFFFF;
        cursor: pointer;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s;
    }

    .filter-button:hover {
        background: var(--green-dark);
        border-color: var(--green-dark);
        transform: translateY(-1px);
    }

    .reset-filter {
        height: 43px;
        padding: 0 13px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--surface-light);
        color: var(--green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 11px;
        white-space: nowrap;
        transition: .2s;
    }

    .reset-filter:hover {
        background: #DDE9DF;
        border-color: var(--green-light);
    }

    /* TABEL */

    .table-wrapper {
        overflow-x: auto;
        width: 100%;
        -webkit-overflow-scrolling: touch;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #FFFFFF;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    th {
        background: #EAF1EB;
        color: var(--green-dark);
        font-size: 10px;
        text-align: left;
        padding: 15px 14px;
        font-weight: 800;
        white-space: nowrap;
        letter-spacing: .3px;
        border-bottom: 1px solid var(--border);
    }

    td {
        padding: 15px 14px;
        border-bottom: 1px solid #EDF0EB;
        font-size: 11px;
        vertical-align: middle;
        color: var(--muted);
    }

    td strong {
        color: var(--green-dark);
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    tbody tr {
        transition: background .18s;
    }

    tbody tr:hover {
        background: #F8FAF7;
    }

    .resident-name {
        display: block;
        font-weight: 700;
        color: var(--green-dark);
    }

    .resident-email {
        display: block;
        color: var(--muted);
        font-size: 10px;
        margin-top: 4px;
    }

    /* STATUS */

    .status {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        display: inline-block;
        white-space: nowrap;
        letter-spacing: .1px;
    }

    .status-paid {
        color: var(--success);
        background: var(--success-bg);
    }

    .status-waiting {
        color: var(--warning);
        background: var(--warning-bg);
    }

    .status-rejected {
        color: var(--danger);
        background: var(--danger-bg);
    }

    /* AKSI TABEL */

    .action-buttons {
        display: flex;
        gap: 6px;
    }

    .icon-btn {
        width: 32px;
        height: 32px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: #F5F8F5;
        color: var(--green);
        cursor: pointer;
        transition: .2s;
    }

    .icon-btn:hover {
        background: var(--gold-soft);
        border-color: var(--gold);
        color: #9B713A;
        transform: translateY(-1px);
    }

    .icon-btn.verify {
        color: var(--success);
        background: var(--success-bg);
        border-color: rgba(36,72,61,.12);
    }

    .icon-btn.verify:hover {
        background: #DCEADF;
        border-color: var(--green);
    }

    .empty-note {
        text-align: center;
        color: var(--muted);
        padding: 38px 20px;
        font-size: 12px;
        line-height: 1.8;
    }

    .empty-note i {
        font-size: 25px;
        color: var(--green-light);
    }

    /* PAGINATION */

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 19px;
        color: var(--muted);
        font-size: 10px;
    }

    .pagination {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .page-btn {
        min-width: 31px;
        height: 31px;
        padding: 0 8px;
        border: 1px solid var(--border);
        background: #FFFFFF;
        color: var(--green);
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        transition: .2s;
    }

    .page-btn:hover:not(.disabled):not(.active) {
        border-color: var(--green);
        background: var(--surface-light);
    }

    .page-btn.active {
        background: var(--green);
        border-color: var(--green);
        color: #FFFFFF;
        font-weight: 800;
    }

    .page-btn.disabled {
        opacity: .4;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* FOOTER */

    .footer {
        text-align: center;
        color: var(--muted);
        font-size: 10px;
        padding: 28px 0 5px;
    }

    /* NOTIFIKASI */

    .alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 11px;
        line-height: 1.7;
    }

    .alert-success {
        color: var(--success);
        background: var(--success-bg);
        border: 1px solid rgba(36,72,61,.14);
    }

    .alert-danger {
        color: var(--danger);
        background: var(--danger-bg);
        border: 1px solid rgba(183,101,101,.18);
    }

    .alert ul {
        padding-left: 18px;
        margin-top: 5px;
    }

    /* MODAL */

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(18,35,28,.58);
        backdrop-filter: blur(5px);
        z-index: 2000;
        justify-content: center;
        align-items: center;
        padding: 15px;
    }

    .modal-overlay.show {
        display: flex;
        animation: modalFade .2s ease;
    }

    @keyframes modalFade {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal {
        width: 100%;
        max-width: 500px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 15px;
        padding: 25px;
        max-height: 90vh;
        max-height: 90dvh;
        overflow-y: auto;
        box-shadow: 0 20px 65px rgba(24,55,46,.20);
        animation: modalUp .25s ease;
    }

    @keyframes modalUp {
        from { opacity: 0; transform: translateY(12px) scale(.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }

    .modal-header h3 {
        font-family: 'Playfair Display', serif;
        color: var(--green-dark);
        font-size: 21px;
    }

    .close-modal {
        width: 34px;
        height: 34px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: var(--surface-light);
        font-size: 21px;
        line-height: 1;
        color: var(--green);
        cursor: pointer;
        transition: .2s;
    }

    .close-modal:hover {
        color: var(--danger);
        background: var(--danger-bg);
        border-color: rgba(183,101,101,.3);
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #EDF0EB;
        font-size: 11px;
        line-height: 1.6;
    }

    .detail-row span:first-child {
        color: var(--muted);
        flex-shrink: 0;
    }

    .detail-row strong {
        text-align: right;
        color: var(--green-dark);
        overflow-wrap: anywhere;
        font-weight: 700;
    }

    .modal-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
        flex-wrap: wrap;
    }

    .btn {
        border: none;
        border-radius: 8px;
        padding: 11px 16px;
        cursor: pointer;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .btn-primary {
        background: var(--green);
        color: #FFFFFF;
        font-weight: 800;
    }

    .btn-primary:hover {
        background: var(--green-dark);
    }

    .btn-danger {
        background: var(--danger-bg);
        color: var(--danger);
        border: 1px solid rgba(183,101,101,.2);
    }

    .btn-danger:hover {
        background: #F6DEDE;
    }

    .btn-light {
        background: var(--surface-light);
        color: var(--green);
        border: 1px solid var(--border);
    }

    .btn-light:hover {
        background: #DDE9DF;
    }

    .proof-link {
        color: #9B713A;
        text-decoration: underline !important;
        font-weight: 700;
    }

    .proof-link:hover {
        color: var(--green);
    }

    /* FORM PENOLAKAN */

    .rejection-form {
        width: 100%;
        margin-top: 16px;
        padding: 16px;
        background: #F8FAF7;
        border: 1px solid var(--border);
        border-radius: 9px;
    }

    .rejection-form label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        color: var(--green-dark);
        margin-bottom: 9px;
    }

    .rejection-form textarea {
        width: 100%;
        min-height: 90px;
        resize: vertical;
        padding: 11px;
        border: 1px solid var(--border);
        border-radius: 7px;
        font-size: 11px;
        color: var(--text);
        background: #FFFFFF;
        outline: none;
    }

    .rejection-form textarea::placeholder {
        color: #98A39C;
    }

    .rejection-form textarea:focus {
        border-color: var(--green-light);
        box-shadow: 0 0 0 3px rgba(36,72,61,.09);
    }

    .rejection-form button {
        margin-top: 10px;
    }

    /* FORM REFUND */

    .refund-info {
        padding: 14px 16px;
        margin-top: 17px;
        background: var(--warning-bg);
        border: 1px solid rgba(167,121,54,.2);
        border-radius: 9px;
        color: #805D2D;
        font-size: 11px;
        line-height: 1.7;
    }

    .refund-form {
        width: 100%;
        margin-top: 16px;
        padding: 16px;
        background: #F8FAF7;
        border: 1px solid var(--border);
        border-radius: 9px;
    }

    .refund-form label {
        display: block;
        margin-bottom: 9px;
        color: var(--green-dark);
        font-size: 11px;
        font-weight: 800;
    }

    .refund-form select {
        width: 100%;
        height: 42px;
        padding: 0 11px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: #FFFFFF;
        color: var(--text);
        font-size: 11px;
        outline: none;
    }

    .refund-form select:focus {
        border-color: var(--green-light);
        box-shadow: 0 0 0 3px rgba(36,72,61,.09);
    }

    .refund-form button {
        margin-top: 12px;
    }

    .refund-confirmed {
        padding: 13px;
        margin-top: 16px;
        background: var(--success-bg);
        border: 1px solid rgba(36,72,61,.12);
        border-radius: 8px;
        color: var(--success);
        font-size: 11px;
        line-height: 1.7;
    }

    /* SCROLLBAR */

    .table-wrapper::-webkit-scrollbar,
    .modal::-webkit-scrollbar {
        width: 7px;
        height: 7px;
    }

    .table-wrapper::-webkit-scrollbar-track,
    .modal::-webkit-scrollbar-track {
        background: #F5F3EB;
    }

    .table-wrapper::-webkit-scrollbar-thumb,
    .modal::-webkit-scrollbar-thumb {
        background: #AAB8AE;
        border-radius: 20px;
    }

    .table-wrapper::-webkit-scrollbar-thumb:hover,
    .modal::-webkit-scrollbar-thumb:hover {
        background: var(--green-light);
    }

    /* RESPONSIVE */

    @media (max-width: 1200px) {
        .content {
            padding: 28px 25px;
        }

        .filters {
            grid-template-columns: 1.3fr 1fr 1fr auto;
        }

        .stat-card {
            padding: 18px;
        }

        .stat-card:first-child h3 {
            font-size: clamp(15px, 1.8vw, 22px);
        }
    }

    @media (max-width: 1000px) {
        .filters {
            grid-template-columns: 1fr 1fr;
        }

        .search-box {
            grid-column: 1 / -1;
        }

        .stats {
            gap: 12px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-card:first-child h3 {
            font-size: clamp(14px, 2vw, 20px);
        }
    }

    @media (max-width: 760px) {
        .content {
            padding: 20px 15px !important;
        }

        .stats {
            grid-template-columns: 1fr !important;
        }

        .filters {
            grid-template-columns: 1fr 1fr;
        }

        .search-box {
            grid-column: 1 / -1;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            min-width: 950px;
        }
    }

    @media (max-width: 650px) {
        .stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .stat-card {
            padding: 18px;
        }

        .stat-card h3 {
            font-size: 22px;
        }

        .stat-card:first-child h3 {
            font-size: clamp(19px, 5vw, 23px);
            white-space: nowrap;
        }

        .table-footer {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 550px) {
        .welcome {
            flex-direction: column;
            align-items: flex-start;
        }

        .welcome h1 {
            font-size: 24px;
        }

        .welcome p {
            font-size: 11px;
            line-height: 1.7;
        }

        .date-label {
            font-size: 10px;
            padding: 9px 12px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-card:first-child h3 {
            font-size: clamp(19px, 5vw, 23px);
            letter-spacing: -.5px;
        }

        .panel {
            padding: 16px;
        }

        .panel-heading h3 {
            font-size: 17px;
        }

        .filters {
            grid-template-columns: 1fr;
        }

        .search-box {
            grid-column: auto;
        }

        .filter-button,
        .reset-filter {
            width: 100%;
        }

        .pagination {
            width: 100%;
        }

        .modal {
            padding: 19px;
        }

        .modal-actions .btn {
            flex: 1;
        }

        .detail-row {
            gap: 10px;
        }

        .detail-row span:first-child {
            max-width: 42%;
        }
    }

    @media (max-width: 360px) {
        .content {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        .stat-card:first-child h3 {
            font-size: 18px;
            letter-spacing: -.7px;
        }

        .panel {
            padding: 13px;
        }

        .modal {
            padding: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .content *,
        .modal-overlay,
        .modal {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>
<<<<<<< HEAD
    <link rel="stylesheet" href="{{ asset('css/koshaven-theme.css') }}">
</head>
=======
@endpush
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

@section('content')
<div class="content">

    <!-- HEADER -->

    <section class="welcome" data-scroll-reveal>
        <div>
            <h1>Data Pembayaran</h1>
            <p>Kelola dan verifikasi pembayaran kos dari para penghuni.</p>
        </div>

        <div class="date-label" id="currentDate">
            <i class="bi bi-calendar3"></i>
            Memuat tanggal...
        </div>
    </section>

    <!-- NOTIFIKASI -->

    @if(session('success'))
        <div class="alert alert-success" role="alert">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTIK -->

    <section class="stats" data-scroll-reveal>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>

            <h3>Rp{{ number_format($totalDiterima ?? 0, 0, ',', '.') }}</h3>
            <p>Total Pembayaran Diterima</p>
        </div>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>

            <h3>{{ number_format($jumlahTerverifikasi ?? 0, 0, ',', '.') }}</h3>
            <p>Pembayaran Terverifikasi</p>
        </div>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>

            <h3>{{ number_format($jumlahMenunggu ?? 0, 0, ',', '.') }}</h3>
            <p>Menunggu Verifikasi Pembayaran</p>
        </div>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </div>
            </div>

            <h3>Rp{{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</h3>
            <p>Total Pengembalian DP</p>
        </div>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>

            <h3>{{ number_format($jumlahRefundMenunggu ?? 0, 0, ',', '.') }}</h3>
            <p>Refund Menunggu Konfirmasi</p>
        </div>

    </section>

    <!-- DAFTAR PEMBAYARAN -->

    <section class="panel" data-scroll-reveal>

        <div class="panel-heading">
            <h3>Daftar Pembayaran dan Pengembalian DP</h3>
        </div>

        <form
            class="filters"
            method="GET"
            action="{{ route('admin.pembayaran.index') }}"
        >

            <div class="search-box">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    id="searchInput"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama penghuni atau kamar..."
                    autocomplete="off"
                    aria-label="Cari pembayaran"
                >
            </div>

            <select
                id="statusFilter"
                name="status"
                aria-label="Filter status pembayaran"
            >
                <option value="">Semua Status</option>
                <option value="menunggu_verifikasi" @selected(request('status') === 'menunggu_verifikasi')>
                    Menunggu Verifikasi
                </option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>
                    Diterima
                </option>
                <option value="ditolak" @selected(request('status') === 'ditolak')>
                    Ditolak
                </option>
            </select>

            <input
                type="month"
                id="monthFilter"
                name="bulan"
                value="{{ request('bulan') }}"
                aria-label="Filter bulan pembayaran"
            >

            <button class="filter-button" type="submit">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            @if(request()->hasAny(['search', 'status', 'bulan']))
                <a
                    href="{{ route('admin.pembayaran.index') }}"
                    class="reset-filter"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset Filter
                </a>
            @endif

        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th>Jenis Transaksi</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="paymentTable">

                    @forelse($pembayarans as $pembayaran)

                        @php
                            $namaPenghuni = $pembayaran->user?->name ?? 'Penghuni tidak ditemukan';
                            $emailPenghuni = $pembayaran->user?->email ?? '-';

                            $nomorKamar = $pembayaran->booking?->kamar?->nomor_kamar
                                ?? $pembayaran->tagihan?->booking?->kamar?->nomor_kamar
                                ?? '-';

                            $isRefund = $pembayaran->jenis_pembayaran === 'refund';

                            $periode = $isRefund
                                ? 'Pengembalian DP'
                                : ($pembayaran->tagihan?->periode ?? '-');

                            $jenisLabel = $isRefund
                                ? 'Pengembalian DP'
                                : match($pembayaran->jenis_pembayaran) {
                                    'dp_booking' => 'DP Booking',
                                    'cicilan_tagihan' => 'Pembayaran Tagihan',
                                    'deposit' => 'Deposit',
                                    default => 'Pembayaran',
                                };

                            $statusLabel = match($pembayaran->status) {
                                'disetujui' => $isRefund ? 'Dikembalikan' : 'Diterima',
                                'ditolak' => 'Ditolak',
                                'menunggu_verifikasi' => $isRefund
                                    ? 'Menunggu Pengembalian'
                                    : 'Menunggu Verifikasi',
                                default => 'Tidak diketahui',
                            };

                            $statusClass = match($pembayaran->status) {
                                'disetujui' => 'status-paid',
                                'ditolak' => 'status-rejected',
                                default => 'status-waiting',
                            };

                            $metodeLabel = match($pembayaran->metode_pembayaran) {
                                'transfer' => 'Transfer Bank',
                                'tunai' => 'Tunai',
                                'qris' => 'QRIS',
                                default => ucfirst($pembayaran->metode_pembayaran ?? '-'),
                            };
                        @endphp

                        <tr>
                            <td>
                                <span class="resident-name">
                                    {{ $namaPenghuni }}
                                </span>
                                <span class="resident-email">
                                    {{ $emailPenghuni }}
                                </span>
                            </td>

                            <td>{{ $nomorKamar }}</td>
                            <td>{{ $periode }}</td>
                            <td>{{ $jenisLabel }}</td>

                            <td>
                                {{ $pembayaran->tanggal_pembayaran
                                    ? $pembayaran->tanggal_pembayaran->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>{{ $metodeLabel }}</td>

                            <td>
                                <strong>
                                    Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <button
                                        class="icon-btn"
                                        type="button"
                                        title="Detail"
                                        aria-label="Lihat detail transaksi"
                                        onclick="showDetail('paymentModal{{ $pembayaran->id }}')"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    @if(
                                        $pembayaran->status === 'menunggu_verifikasi'
                                        && !$isRefund
                                    )
                                        <button
                                            class="icon-btn verify"
                                            type="button"
                                            title="Verifikasi"
                                            aria-label="Verifikasi pembayaran"
                                            onclick="showDetail('paymentModal{{ $pembayaran->id }}')"
                                        >
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-note">
                                <i class="bi bi-inbox"></i>
                                <br>
                                Belum ada data pembayaran yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->

        <div class="table-footer">

            <span>
                Menampilkan
                {{ $pembayarans->firstItem() ?? 0 }}-{{ $pembayarans->lastItem() ?? 0 }}
                dari {{ $pembayarans->total() }} data
            </span>

            <div class="pagination">

                @if($pembayarans->onFirstPage())
                    <span class="page-btn disabled">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                @else
                    <a
                        href="{{ $pembayarans->previousPageUrl() }}"
                        class="page-btn"
                        aria-label="Halaman sebelumnya"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @endif

                @if($pembayarans->lastPage() > 1)
                    @foreach($pembayarans->getUrlRange(
                        max(1, $pembayarans->currentPage() - 2),
                        min($pembayarans->lastPage(), $pembayarans->currentPage() + 2)
                    ) as $page => $url)

                        <a
                            href="{{ $url }}"
                            class="page-btn {{ $pembayarans->currentPage() === $page ? 'active' : '' }}"
                            @if($pembayarans->currentPage() === $page)
                                aria-current="page"
                            @endif
                        >
                            {{ $page }}
                        </a>

                    @endforeach
                @endif

                @if($pembayarans->hasMorePages())
                    <a
                        href="{{ $pembayarans->nextPageUrl() }}"
                        class="page-btn"
                        aria-label="Halaman berikutnya"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span class="page-btn disabled">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                @endif

            </div>

<<<<<<< HEAD
        </section>

        <div class="footer">
            Â© 2026 KosHaven. Sistem Manajemen Kos.
=======
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        </div>

    </section>
</div>

<!-- MODAL DETAIL PEMBAYARAN DAN REFUND -->

@foreach($pembayarans as $pembayaran)

    @php
        $namaPenghuni = $pembayaran->user?->name ?? 'Penghuni tidak ditemukan';
        $emailPenghuni = $pembayaran->user?->email ?? '-';

        $nomorKamar = $pembayaran->booking?->kamar?->nomor_kamar
            ?? $pembayaran->tagihan?->booking?->kamar?->nomor_kamar
            ?? '-';

        $jenisRefund = $pembayaran->jenis_pembayaran === 'refund';

        $jenisLabel = $jenisRefund
            ? 'Pengembalian DP'
            : match($pembayaran->jenis_pembayaran) {
                'dp_booking' => 'DP Booking',
                'cicilan_tagihan' => 'Pembayaran Tagihan',
                'deposit' => 'Deposit',
                default => 'Pembayaran',
            };

        $statusLabel = match($pembayaran->status) {
            'disetujui' => $jenisRefund ? 'Dikembalikan' : 'Diterima',
            'ditolak' => 'Ditolak',
            'menunggu_verifikasi' => $jenisRefund
                ? 'Menunggu Pengembalian'
                : 'Menunggu Verifikasi',
            default => 'Tidak diketahui',
        };

        $statusClass = match($pembayaran->status) {
            'disetujui' => 'status-paid',
            'ditolak' => 'status-rejected',
            default => 'status-waiting',
        };

        $metodeLabel = match($pembayaran->metode_pembayaran) {
            'transfer' => 'Transfer Bank',
            'tunai' => 'Tunai',
            'qris' => 'QRIS',
            default => ucfirst($pembayaran->metode_pembayaran ?? '-'),
        };
    @endphp

    <div
        class="modal-overlay"
        id="paymentModal{{ $pembayaran->id }}"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle{{ $pembayaran->id }}"
    >
        <div class="modal">

            <div class="modal-header">
                <h3 id="modalTitle{{ $pembayaran->id }}">
                    {{ $jenisRefund ? 'Detail Pengembalian DP' : 'Detail Pembayaran' }}
                </h3>

                <button
                    class="close-modal"
                    type="button"
                    onclick="closeModal('paymentModal{{ $pembayaran->id }}')"
                    aria-label="Tutup detail"
                >
                    &times;
                </button>
            </div>

            <div class="detail-row">
                <span>Nama Penghuni</span>
                <strong>{{ $namaPenghuni }}</strong>
            </div>

            <div class="detail-row">
                <span>Email</span>
                <strong>{{ $emailPenghuni }}</strong>
            </div>

            <div class="detail-row">
                <span>Nomor Kamar</span>
                <strong>{{ $nomorKamar }}</strong>
            </div>

            <div class="detail-row">
                <span>Jenis Transaksi</span>
                <strong>{{ $jenisLabel }}</strong>
            </div>

            <div class="detail-row">
                <span>Periode Tagihan</span>
                <strong>
                    {{ $jenisRefund
                        ? 'Pengembalian DP Booking'
                        : ($pembayaran->tagihan?->periode ?? '-') }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Tanggal Transaksi</span>
                <strong>
                    {{ $pembayaran->tanggal_pembayaran
                        ? $pembayaran->tanggal_pembayaran->format('d/m/Y')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Metode Transaksi</span>
                <strong>{{ $metodeLabel }}</strong>
            </div>

            <div class="detail-row">
                <span>Jumlah Transaksi</span>
                <strong>
                    Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Status</span>
                <strong>
                    <span class="status {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </strong>
            </div>

            @if(!$jenisRefund)
                <div class="detail-row">
                    <span>Bukti Pembayaran</span>
                    <strong>
                        @if($pembayaran->bukti_pembayaran)
                            <a
                                href="{{ route('pembayaran.bukti', $pembayaran) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="proof-link"
                            >
                                Lihat Bukti
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        @else
                            Belum ada bukti
                        @endif
                    </strong>
                </div>
            @endif

            <div class="detail-row">
                <span>{{ $jenisRefund ? 'Dikonfirmasi Oleh' : 'Diverifikasi Oleh' }}</span>
                <strong>
                    {{ $pembayaran->verifikator?->name ?? '-' }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Tanggal Verifikasi</span>
                <strong>
                    {{ $pembayaran->tanggal_verifikasi
                        ? $pembayaran->tanggal_verifikasi->format('d/m/Y H:i')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Catatan</span>
                <strong>{{ $pembayaran->catatan ?: '-' }}</strong>
            </div>

            @if($pembayaran->status === 'disetujui')
                <div class="detail-row">
                    <span>Kuitansi</span>
                    <strong>
                        <a
                            href="{{ route('kuitansi.show', $pembayaran) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="proof-link"
                        >
                            {{ $pembayaran->nomor_kuitansi ?: 'Lihat Kuitansi' }}
                            <i class="bi bi-receipt-cutoff"></i>
                        </a>
                    </strong>
                </div>
            @endif

            <!-- FORM KHUSUS REFUND -->

            @if($jenisRefund)

                @if($pembayaran->status === 'menunggu_verifikasi')

                    <div class="refund-info">
                        <strong>
                            <i class="bi bi-info-circle"></i>
                            Pengembalian DP Booking
                        </strong>

                        <p style="margin-top:7px;">
                            Pengembalian DP ini wajib dilakukan 100% sesuai nominal
                            yang tercatat. Pastikan uang sudah benar-benar diterima
                            kembali oleh penghuni melalui tunai atau transfer
                            sebelum melakukan konfirmasi.
                        </p>
                    </div>

                    <form
                        class="refund-form"
                        method="POST"
                        action="{{ route('admin.pembayaran.refund.konfirmasi', $pembayaran->id) }}"
                        onsubmit="return confirm('Pastikan uang DP sudah benar-benar dikembalikan kepada penghuni. Lanjutkan konfirmasi?')"
                    >
                        @csrf
                        @method('PATCH')

                        <label for="metodePengembalian{{ $pembayaran->id }}">
                            Metode Pengembalian Uang
                        </label>

                        <select
                            name="metode_pengembalian"
                            id="metodePengembalian{{ $pembayaran->id }}"
                            required
                        >
                            <option value="">Pilih metode pengembalian</option>
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>

                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-circle"></i>
                            Konfirmasi Pengembalian DP
                        </button>
                    </form>

                @elseif($pembayaran->status === 'disetujui')

                    <div class="refund-confirmed">
                        <strong>
                            <i class="bi bi-check-circle-fill"></i>
                            Pengembalian DP Telah Dikonfirmasi
                        </strong>

                        <p style="margin-top:6px;">
                            Pengembalian telah dicatat oleh
                            <strong>{{ $pembayaran->verifikator?->name ?? '-' }}</strong>.
                        </p>

                        <p>
                            Metode pengembalian:
                            <strong>
                                {{ $pembayaran->metode_pembayaran === 'transfer'
                                    ? 'Transfer Bank'
                                    : 'Tunai' }}
                            </strong>
                        </p>

                        <p>
                            Tanggal konfirmasi:
                            <strong>
                                {{ $pembayaran->tanggal_verifikasi?->format('d/m/Y H:i') ?? '-' }}
                            </strong>
                        </p>
                    </div>

                @elseif($pembayaran->status === 'ditolak')

                    <div class="alert alert-danger" style="margin-top:16px;">
                        Pengembalian DP berstatus ditolak. Periksa catatan transaksi.
                    </div>

                @endif

            @endif

            <!-- AKSI PEMBAYARAN BIASA -->

            <div class="modal-actions">

                <button
                    class="btn btn-light"
                    type="button"
                    onclick="closeModal('paymentModal{{ $pembayaran->id }}')"
                >
                    Tutup
                </button>

                @if(
                    $pembayaran->status === 'menunggu_verifikasi'
                    && !$jenisRefund
                )

                    <form
                        method="POST"
                        action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id) }}"
                        onsubmit="return confirm('Verifikasi pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-circle"></i>
                            Verifikasi
                        </button>
                    </form>

                @endif

            </div>

            <!-- FORM PENOLAKAN PEMBAYARAN BIASA -->

            @if(
                $pembayaran->status === 'menunggu_verifikasi'
                && !$jenisRefund
            )

                <form
                    class="rejection-form"
                    method="POST"
                    action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}"
                    onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <label for="catatan{{ $pembayaran->id }}">
                        Alasan Penolakan
                    </label>

                    <textarea
                        id="catatan{{ $pembayaran->id }}"
                        name="catatan"
                        minlength="5"
                        maxlength="1000"
                        required
                        placeholder="Tuliskan alasan penolakan pembayaran..."
                    >{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <small style="color:#B76565;display:block;margin-top:5px;">
                            {{ $message }}
                        </small>
                    @enderror

                    <button class="btn btn-danger" type="submit">
                        <i class="bi bi-x-circle"></i>
                        Tolak Pembayaran
                    </button>
                </form>

            @endif

        </div>
    </div>

@endforeach

@endsection

@push('scripts')
<script>
    /* TANGGAL DASHBOARD */

    function updateCurrentDate() {
        const dateElement = document.getElementById('currentDate');

        if (!dateElement) return;

        dateElement.innerHTML =
            '<i class="bi bi-calendar3"></i> ' +
            new Date().toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
    }

    /* DETAIL PEMBAYARAN */

    let activeModalId = null;

    function showDetail(modalId) {
        const modal = document.getElementById(modalId);

        if (!modal) return;

        if (activeModalId) {
            closeModal(activeModalId);
        }

        activeModalId = modalId;

        modal.classList.add('show');
        document.body.classList.add('modal-open');

        const closeButton = modal.querySelector('.close-modal');

        if (closeButton) {
            closeButton.focus();
        }
    }

    function closeModal(modalId = activeModalId) {
        if (!modalId) return;

        const modal = document.getElementById(modalId);

        if (modal) {
            modal.classList.remove('show');
        }

        activeModalId = null;

        if (!document.querySelector('.modal-overlay.show')) {
            document.body.classList.remove('modal-open');
        }
    }

    /* TUTUP MODAL DENGAN ESCAPE */

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && activeModalId) {
            closeModal(activeModalId);
        }
    });

    /* TUTUP MODAL DENGAN KLIK AREA LUAR */

    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal(this.id);
            }
        });
    });

    document.addEventListener('DOMContentLoaded', updateCurrentDate);
</script>
@endpush
