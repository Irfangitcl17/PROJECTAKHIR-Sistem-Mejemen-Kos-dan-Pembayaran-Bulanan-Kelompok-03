<<<<<<< HEAD
﻿
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran - KosHaven</title>
=======

@extends('layouts.petugas')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

@section('role-label', 'Petugas')
@section('page-title', 'Data Pembayaran')
@section('page-subtitle', 'Kelola dan verifikasi pembayaran penghuni kos')

@section('content')
<div class="payment-page">

<<<<<<< HEAD
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        body, button, input, select, textarea {
            font-family: 'DM Sans', sans-serif;
        }

        button, input, select, textarea {
            font: inherit;
        }

        button { cursor: pointer; }

        a {
            color: inherit;
            text-decoration: none;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            background: var(--bg-deep);
            color: var(--text);
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border);
            transition: transform .3s ease;
        }

        .brand {
            padding: 27px 25px 24px;
            border-bottom: 1px solid var(--border);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .brand-name span { color: var(--gold); }

        .brand small {
            display: block;
            margin-top: 5px;
            color: var(--silver);
            font-size: 10px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-label {
            padding: 25px 25px 10px;
            color: var(--silver);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 0 13px;
            flex: 1;
            overflow-y: auto;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #B9C0C7;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link i {
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        .nav-link:hover {
            color: var(--ivory);
            background: rgba(255,255,255,.06);
        }

        .nav-link.active {
            color: var(--gold-light);
            background: rgba(198,164,119,.12);
            border-left: 3px solid var(--gold);
            padding-left: 11px;
        }

        .sidebar-bottom {
            padding: 16px;
            border-top: 1px solid var(--border);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 7px 15px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--gold);
            color: var(--bg-deep);
            font-weight: 700;
            font-size: 14px;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
            color: var(--text);
        }

        .user-info small {
            color: var(--silver);
            font-size: 10px;
        }

        /* SHARED LOGOUT COMPONENT */

        .sidebar-bottom .kh-logout-component-wrapper {
            width: 100%;
            margin-top: 0;
        }

        .sidebar-bottom .kh-logout-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            padding: 12px 14px;
            color: #D58F8F;
            background: rgba(213,143,143,.07);
            border: 1px solid rgba(213,143,143,.12);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-bottom .kh-logout-trigger:hover {
            color: #E5AAAA;
            background: rgba(213,143,143,.15);
            border-color: rgba(213,143,143,.25);
        }

        .sidebar-bottom .kh-logout-trigger i {
            font-size: 16px;
            flex-shrink: 0;
        }

        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 30px 35px 45px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: var(--gold);
            font-size: 20px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 5px;
        }

        .breadcrumb span {
            color: var(--gold);
            margin: 0 6px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            color: var(--ivory);
            font-size: 28px;
            font-weight: 700;
        }

        .topbar-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--silver-light);
            font-size: 12px;
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 10px 14px;
            border-radius: 9px;
        }

        .topbar-date i { color: var(--gold); }

        .intro { margin-bottom: 23px; }

        .intro h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--ivory);
            margin-bottom: 5px;
        }

        .intro p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.7;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 19px;
            box-shadow: var(--shadow);
            min-width: 0;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-size: 17px;
        }

        .icon-total {
            background: rgba(198,164,119,.13);
            color: var(--gold);
        }

        .icon-pending {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .icon-approved {
            background: var(--success-bg);
            color: var(--success);
        }

        .icon-rejected {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .stat-value {
            color: var(--ivory);
            font-size: 25px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .stat-note {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
        }

        .content-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-heading {
            padding: 21px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--border);
        }

        .card-heading h3 {
            color: var(--ivory);
            font-size: 15px;
            font-weight: 700;
        }

        .card-heading p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .record-count {
            background: rgba(198,164,119,.13);
            color: var(--gold-light);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 6px 11px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .filters {
            padding: 17px 22px;
            display: flex;
            align-items: center;
            gap: 11px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--border);
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 210px;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--silver);
            font-size: 14px;
        }

        .search-box input,
        .filter-select {
            width: 100%;
            height: 39px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            background: var(--bg);
            color: var(--text);
            font-size: 11px;
            transition: .2s;
        }

        .search-box input { padding: 0 12px 0 37px; }

        .search-box input::placeholder { color: #7F8993; }

        .filter-select {
            width: 185px;
            padding: 0 10px;
        }

        .search-box input:focus,
        .filter-select:focus,
        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(198,164,119,.12);
        }

        .filter-select option {
            background: var(--surface);
            color: var(--text);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead { background: var(--surface-light); }

        th {
            color: var(--silver);
            font-size: 10px;
            font-weight: 700;
            text-align: left;
            padding: 14px 17px;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        td {
            padding: 15px 17px;
            border-bottom: 1px solid rgba(255,255,255,.045);
            font-size: 11px;
            color: var(--silver-light);
            vertical-align: middle;
        }

        tbody tr { transition: .2s; }
        tbody tr:hover { background: rgba(255,255,255,.025); }

        .tenant-name {
            color: var(--ivory);
            font-weight: 700;
            font-size: 11px;
        }

        .sub-text {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .amount {
            color: var(--gold-light);
            font-weight: 700;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.pending {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .status.approved {
            background: var(--success-bg);
            color: var(--success);
        }

        .status.rejected {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 10px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--surface-light);
            color: var(--gold-light);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .action-btn:hover {
            background: rgba(198,164,119,.13);
            border-color: var(--gold);
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px;
            color: var(--muted);
            font-size: 12px;
        }

        .empty-state i {
            display: block;
            font-size: 30px;
            margin-bottom: 10px;
            color: var(--silver);
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 22px;
            color: var(--muted);
            font-size: 10px;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(0,0,0,.72);
            padding: 20px;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
        }

        .modal-overlay.show { display: flex; }

        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            width: 100%;
            max-width: 570px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 19px 22px;
            border-bottom: 1px solid var(--border);
        }

        .modal-header h3 {
            font-family: 'Playfair Display', serif;
            color: var(--ivory);
            font-size: 19px;
        }

        .close-modal {
            border: none;
            background: transparent;
            color: var(--silver);
            font-size: 21px;
        }

        .close-modal:hover { color: var(--gold); }

        .modal-body { padding: 22px; }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .detail-item small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 5px;
        }

        .detail-item strong {
            color: var(--ivory);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .detail-divider {
            border: 0;
            border-top: 1px solid var(--border);
            margin: 20px 0;
        }

        .proof-title {
            color: var(--ivory);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .proof-placeholder {
            min-height: 150px;
            border: 1px dashed rgba(198,164,119,.35);
            border-radius: 10px;
            background: rgba(255,255,255,.025);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--muted);
            text-align: center;
            padding: 20px;
            font-size: 11px;
        }

        .proof-placeholder i {
            color: var(--gold);
            font-size: 30px;
        }

        .proof-placeholder strong { color: var(--silver-light); }

        .reason-box {
            display: none;
            margin-top: 18px;
        }

        .reason-box.show { display: block; }

        .reason-box label {
            display: block;
            color: var(--ivory);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 11px;
            outline: none;
            resize: vertical;
            background: var(--bg);
            color: var(--text);
        }

        .form-control::placeholder { color: #7F8993; }

        .form-error {
            display: none;
            color: var(--danger);
            font-size: 10px;
            margin-top: 5px;
        }

        .form-error.show { display: block; }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            padding: 17px 22px;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .btn {
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-secondary {
            background: var(--surface-light);
            border-color: var(--border);
            color: var(--silver-light);
        }

        .btn-secondary:hover { background: var(--surface-soft); }

        .btn-success {
            background: rgba(145,174,155,.18);
            border-color: rgba(145,174,155,.3);
            color: var(--success);
        }

        .btn-success:hover { background: rgba(145,174,155,.27); }

        .btn-danger {
            background: rgba(213,143,143,.15);
            border-color: rgba(213,143,143,.3);
            color: var(--danger);
        }

        .btn-danger:hover { background: rgba(213,143,143,.24); }

        .btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .toast {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 3000;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: calc(100% - 40px);
            padding: 13px 17px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--bg-deep);
            color: var(--text);
            font-size: 11px;
            box-shadow: var(--shadow);
            opacity: 0;
            pointer-events: none;
            transform: translateY(10px);
            transition: .25s;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast i {
            color: var(--success);
            font-size: 16px;
        }

        .sidebar-overlay { display: none; }

        @media (max-width: 1100px) {
            .main { padding: 25px 22px 40px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 999;
                background: rgba(0,0,0,.6);
            }

            .main {
                margin-left: 0;
                padding: 20px 17px 35px;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .page-title { font-size: 23px; }
            .topbar-date { display: none; }

            .card-heading,
            .filters {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        @media (max-width: 480px) {
            .main { padding: 16px 12px 30px; }
            .topbar { margin-bottom: 23px; }
            .page-title { font-size: 21px; }
            .breadcrumb { font-size: 10px; }

            .stats-grid { gap: 10px; }

            .stat-card { padding: 14px; }
            .stat-value { font-size: 21px; }
            .stat-label { font-size: 10px; }

            .stat-icon {
                width: 31px;
                height: 31px;
                font-size: 15px;
            }

            .filters { align-items: stretch; }

            .search-box,
            .filter-select {
                width: 100%;
                min-width: 100%;
            }

            .card-heading { align-items: flex-start; }
            .record-count { font-size: 9px; }

            .detail-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .modal-overlay { padding: 10px; }

            .modal { max-height: calc(100vh - 20px); }
            .modal-body { padding: 17px; }

            .modal-header,
            .modal-actions {
                padding-left: 17px;
                padding-right: 17px;
            }

            .modal-actions .btn { flex: 1; }

            .table-footer {
                padding: 13px 15px;
                flex-direction: column;
            }

            .toast {
                right: 12px;
                bottom: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/koshaven-theme.css') }}">
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-name">Kos<span>Haven</span></div>
            <small>Boarding House Management</small>
        </div>

        <div class="sidebar-label">Menu Utama</div>

        <nav class="sidebar-nav">
            <a href="{{ route('petugas.dashboard') }}" class="nav-link">
                <i class="bi bi-grid-1x2"></i>
                Dashboard
            </a>

            <a href="{{ route('petugas.kamar.index') }}" class="nav-link">
                <i class="bi bi-door-closed"></i>
                Data Kamar
            </a>

            <a href="{{ route('petugas.penghuni.index') }}" class="nav-link">
                <i class="bi bi-people"></i>
                Data Penghuni
            </a>

            <a href="{{ route('petugas.tagihan.index') }}" class="nav-link">
                <i class="bi bi-receipt"></i>
                Tagihan Bulanan
            </a>

            <a href="{{ route('petugas.pembayaran.index') }}" class="nav-link active" aria-current="page">
                <i class="bi bi-wallet2"></i>
                Pembayaran
            </a>

            <a href="{{ route('petugas.aktivitas.index') }}" class="nav-link">
                <i class="bi bi-clock-history"></i>
                Aktivitas
            </a>

            <div class="sidebar-label">Akun</div>

            <a href="{{ route('petugas.profil.index') }}" class="nav-link">
                <i class="bi bi-person-circle"></i>
                Profil Saya
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="user-card">
                <div class="avatar">{{ $petugasInfo['inisial'] ?? 'PT' }}</div>
                <div class="user-info">
                    <strong>{{ $petugasInfo['nama'] ?? auth()->user()?->name ?? 'Petugas KosHaven' }}</strong>
                    <small>Staff Operasional</small>
                </div>
            </div>

            <div class="kh-logout-component-wrapper">
                @include('components.logout-modal')
            </div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" id="menuToggle" type="button"
                        aria-label="Buka navigasi" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <div class="breadcrumb">Menu Utama <span>/</span> Pembayaran</div>
                    <h1 class="page-title">Data Pembayaran</h1>
                </div>
            </div>

            <div class="topbar-date">
                <i class="bi bi-calendar3"></i>
                <span id="currentDate"></span>
            </div>
        </header>

        <section class="intro">
=======
    {{-- INTRO --}}
    <section class="payment-intro">
        <div class="payment-intro-content">
            <span class="payment-eyebrow">MANAJEMEN KEUANGAN</span>
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            <h2>Kelola Pembayaran Penghuni</h2>
            <p>Periksa transaksi pembayaran, lihat bukti pembayaran, dan lakukan verifikasi pembayaran penghuni.</p>
        </div>

        <div class="payment-date">
            <i class="bi bi-calendar3"></i>
            <span id="currentDate"></span>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="payment-stats">
        <div class="payment-stat-card">
            <div class="payment-stat-top">
                <span>Total Pembayaran</span>
                <div class="payment-stat-icon total"><i class="bi bi-wallet2"></i></div>
            </div>
            <div class="payment-stat-value" id="totalPayments">0</div>
            <small>Seluruh transaksi tercatat</small>
        </div>

        <div class="payment-stat-card">
            <div class="payment-stat-top">
                <span>Menunggu Verifikasi</span>
                <div class="payment-stat-icon pending"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="payment-stat-value" id="pendingPayments">0</div>
            <small>Perlu diperiksa petugas</small>
        </div>

        <div class="payment-stat-card">
            <div class="payment-stat-top">
                <span>Pembayaran Disetujui</span>
                <div class="payment-stat-icon approved"><i class="bi bi-check-circle"></i></div>
            </div>
            <div class="payment-stat-value" id="approvedPayments">0</div>
            <small>Transaksi berhasil diverifikasi</small>
        </div>

        <div class="payment-stat-card">
            <div class="payment-stat-top">
                <span>Pembayaran Ditolak</span>
                <div class="payment-stat-icon rejected"><i class="bi bi-x-circle"></i></div>
            </div>
            <div class="payment-stat-value" id="rejectedPayments">0</div>
            <small>Transaksi yang tidak disetujui</small>
        </div>
    </section>

    {{-- FORM PEMBAYARAN TUNAI --}}
    <section class="payment-card cash-payment-card">
        <div class="payment-card-heading">
            <div>
                <h3>Catat Pembayaran Tunai</h3>
                <p>Catat pembayaran yang diterima langsung oleh Petugas.</p>
            </div>
            <span class="cash-form-badge">
                <i class="bi bi-cash-stack"></i>
                Pembayaran Tunai
            </span>
        </div>

        @if ($tagihanTunai->isEmpty())
            <div class="payment-proof-placeholder">
                <i class="bi bi-receipt"></i>
                <strong>Tidak ada tagihan yang perlu dibayar</strong>
                <span>Tagihan penghuni yang masih memiliki sisa pembayaran akan muncul di sini.</span>
            </div>
        @else
            <form
                method="POST"
                id="cashPaymentForm"
                class="cash-payment-form"
                action="{{ route('petugas.pembayaran.tunai', ['tagihan' => '__TAGIHAN_ID__']) }}"
            >
                @csrf

                <div class="cash-form-grid">
                    <div class="cash-form-field cash-form-field-full">
                        <label for="cashTagihan">
                            Pilih Tagihan
                            <span class="cash-required">*</span>
                        </label>

                        <select
                            name="tagihan_pilihan"
                            id="cashTagihan"
                            class="payment-form-control"
                            required
                        >
                            <option value="">-- Pilih Tagihan Penghuni --</option>

                            @foreach ($tagihanTunai as $tagihan)
                                <option
                                    value="{{ $tagihan['id'] }}"
                                    data-sisa="{{ $tagihan['sisa'] }}"
                                >
                                    {{ $tagihan['penghuni'] }}
                                    - Kamar {{ $tagihan['kamar'] }}
                                    - {{ $tagihan['invoice'] }}
                                    - Sisa Rp {{ number_format($tagihan['sisa'], 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>

                        <small class="cash-field-hint">
                            Pilih tagihan penghuni yang akan dibayarkan secara tunai.
                        </small>
                    </div>

                    <div class="cash-form-field">
                        <label for="cashAmount">
                            Nominal Diterima
                            <span class="cash-required">*</span>
                        </label>

                        <div class="cash-input-wrapper">
                            <span>Rp</span>
                            <input
                                type="number"
                                name="jumlah_bayar"
                                id="cashAmount"
                                class="payment-form-control"
                                min="1"
                                step="1"
                                placeholder="Masukkan nominal"
                                required
                            >
                        </div>

                        <small class="cash-field-hint" id="cashRemainingInfo">
                            Pilih tagihan untuk melihat sisa pembayaran.
                        </small>
                    </div>

                    <div class="cash-form-field">
                        <label for="cashDate">
                            Tanggal Pembayaran
                            <span class="cash-required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tanggal_pembayaran"
                            id="cashDate"
                            class="payment-form-control"
                            value="{{ today()->toDateString() }}"
                            max="{{ today()->toDateString() }}"
                            required
                        >

                        <small class="cash-field-hint">
                            Tanggal penerimaan uang dari penghuni.
                        </small>
                    </div>

                    <div class="cash-form-field cash-form-field-full">
                        <label for="cashNote">
                            Catatan
                            <span class="cash-optional">(Opsional)</span>
                        </label>

                        <textarea
                            name="catatan"
                            id="cashNote"
                            class="payment-form-control"
                            rows="3"
                            maxlength="1000"
                            placeholder="Tambahkan catatan jika diperlukan..."
                        ></textarea>

                        <small class="cash-field-hint">
                            Contoh: pembayaran diterima langsung di kantor kos.
                        </small>
                    </div>
                </div>

                <div class="cash-form-footer">
                    <div class="cash-form-notice">
                        <i class="bi bi-info-circle"></i>
                        <span>Pastikan nominal yang diterima sesuai dengan pembayaran penghuni.</span>
                    </div>

                    <button
                        type="submit"
                        class="payment-btn success cash-submit-button"
                        id="cashSubmitBtn"
                        disabled
                    >
                        <i class="bi bi-cash-stack"></i>
                        Simpan Pembayaran Tunai
                    </button>
                </div>
            </form>
        @endif
    </section>

    {{-- TABEL PENGEMBALIAN DP --}}
    <section class="payment-card refund-card">
        <div class="payment-card-heading">
            <div>
                <h3>Pengembalian DP</h3>
                <p>Kelola pengembalian uang DP kepada penghuni akibat pembatalan oleh pihak pengelola.</p>
            </div>

            <span class="payment-record-count">
                {{ count($refunds ?? []) }} Pengembalian
            </span>
        </div>

        <div class="refund-info">
            <i class="bi bi-info-circle"></i>
            <span>
                Konfirmasi hanya dilakukan setelah uang benar-benar dikembalikan kepada penghuni,
                baik secara tunai maupun transfer.
            </span>
        </div>

        <div class="payment-table-wrap">
            <table class="payment-table refund-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Tanggal</th>
                        <th>Nominal Refund</th>
                        <th>Status</th>
                        <th>Metode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($refunds ?? [] as $refund)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="payment-tenant-name">
                                    {{ $refund['name'] ?? '-' }}
                                </span>
                                <span class="payment-sub-text">REFUND DP</span>
                            </td>

                            <td>{{ $refund['room'] ?? '-' }}</td>

                            <td>
                                {{ !empty($refund['date']) ? \Carbon\Carbon::parse($refund['date'])->format('d/m/Y') : '-' }}
                            </td>

                            <td>
                                <span class="payment-amount">
                                    Rp {{ number_format((float) ($refund['amount'] ?? 0), 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                @if (($refund['rawStatus'] ?? '') === 'disetujui')
                                    <span class="payment-status approved">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Disetujui
                                    </span>
                                @else
                                    <span class="payment-status pending">
                                        <i class="bi bi-hourglass-split"></i>
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if (($refund['method'] ?? '') === 'tunai')
                                    Tunai
                                @elseif (($refund['method'] ?? '') === 'transfer')
                                    Transfer
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if (($refund['rawStatus'] ?? '') === 'menunggu_verifikasi')
                                    <button
                                        type="button"
                                        class="payment-action-btn refund-open-btn"
                                        data-id="{{ $refund['id'] }}"
                                    >
                                        <i class="bi bi-cash-coin"></i>
                                        Konfirmasi
                                    </button>
                                @elseif (!empty($refund['receiptUrl']))
                                    <a
                                        href="{{ $refund['receiptUrl'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="payment-action-btn"
                                    >
                                        <i class="bi bi-receipt"></i>
                                        Kuitansi
                                    </a>
                                @else
                                    <span class="payment-sub-text">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="payment-empty-state">
                                    <i class="bi bi-wallet2"></i>
                                    Belum ada data pengembalian DP.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="payment-table-footer">
            <span>Data pengembalian DP penghuni</span>
            <span>Pengembalian KosHaven</span>
        </div>
    </section>

    {{-- TABEL PEMBAYARAN --}}
    <section class="payment-card">
        <div class="payment-card-heading">
            <div>
                <h3>Riwayat Pembayaran</h3>
                <p>Daftar pembayaran yang dikirimkan oleh penghuni kos.</p>
            </div>
            <span class="payment-record-count" id="recordCount">0 Transaksi</span>
        </div>

        <div class="payment-filters">
            <div class="payment-search">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    id="searchInput"
                    placeholder="Cari nama penghuni atau kamar..."
                    aria-label="Cari pembayaran"
                >
            </div>

            <select class="payment-filter-select" id="statusFilter" aria-label="Filter status pembayaran">
                <option value="Semua">Semua Status</option>
                <option value="Menunggu">Menunggu Verifikasi</option>
                <option value="Disetujui">Disetujui</option>
                <option value="Ditolak">Ditolak</option>
            </select>
        </div>

        <div class="payment-table-wrap">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Tanggal Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="paymentTableBody"></tbody>
            </table>
        </div>

        <div class="payment-table-footer">
            <span id="tableInfo">Menampilkan 0 dari 0 transaksi</span>
            <span>Data pembayaran KosHaven</span>
        </div>
    </section>
</div>

{{-- MODAL DETAIL PEMBAYARAN --}}
<div class="payment-modal-overlay" id="detailModal" role="dialog"
     aria-modal="true" aria-labelledby="modalTitle">

    <div class="payment-modal">
        <div class="payment-modal-header">
            <div>
                <span class="payment-eyebrow">INFORMASI TRANSAKSI</span>
                <h3 id="modalTitle">Detail Pembayaran</h3>
            </div>

            <button class="payment-close-modal" type="button" id="closeModal"
                    aria-label="Tutup modal">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="payment-modal-body">
            <div class="payment-detail-grid">
                <div class="payment-detail-item">
                    <small>Nama Penghuni</small>
                    <strong id="detailName">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Nomor Kamar</small>
                    <strong id="detailRoom">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Periode Tagihan</small>
                    <strong id="detailPeriod">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Jumlah Pembayaran</small>
                    <strong id="detailAmount">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Tanggal Pembayaran</small>
                    <strong id="detailDate">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Metode Pembayaran</small>
                    <strong id="detailMethod">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Nomor Referensi</small>
                    <strong id="detailReference">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Status Pembayaran</small>
                    <strong id="detailStatus">-</strong>
                </div>
            </div>

            <hr class="payment-detail-divider">

            <div class="payment-proof-title">Bukti Pembayaran</div>

            <div class="payment-proof-placeholder" id="proofContainer">
                <i class="bi bi-image"></i>
                <strong>Bukti pembayaran</strong>
                <span>File bukti pembayaran akan ditampilkan di sini.</span>
            </div>

            <div class="payment-reason-box" id="reasonBox">
                <label for="rejectionReason">
                    Alasan Penolakan <span class="payment-required">*</span>
                </label>

                <textarea
                    class="payment-form-control"
                    id="rejectionReason"
                    rows="3"
                    maxlength="300"
                    placeholder="Tuliskan alasan penolakan pembayaran..."
                    aria-describedby="reasonError"
                ></textarea>

                <div class="payment-form-error" id="reasonError">
                    Alasan penolakan wajib diisi minimal 5 karakter.
                </div>
            </div>
        </div>

        <div class="payment-modal-actions" id="modalActions">
            <button class="payment-btn secondary" type="button" id="cancelModal">
                Tutup
            </button>

            <button class="payment-btn danger" type="button" id="rejectBtn">
                <i class="bi bi-x-circle"></i> Tolak
            </button>

            <button class="payment-btn success" type="button" id="approveBtn">
                <i class="bi bi-check-circle"></i> Setujui
            </button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI PENGEMBALIAN DP --}}
<div class="payment-modal-overlay" id="refundModal" role="dialog"
     aria-modal="true" aria-labelledby="refundModalTitle">

    <div class="payment-modal refund-modal">
        <div class="payment-modal-header">
            <div>
                <span class="payment-eyebrow">PENGEMBALIAN DANA</span>
                <h3 id="refundModalTitle">Konfirmasi Refund DP</h3>
            </div>

            <button
                class="payment-close-modal"
                type="button"
                id="closeRefundModal"
                aria-label="Tutup modal"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="payment-modal-body">
            <div class="refund-confirm-warning">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <strong>Pastikan uang sudah dikembalikan!</strong>
                    <span>
                        Konfirmasi ini menandakan bahwa Petugas telah benar-benar
                        mengembalikan uang kepada penghuni.
                    </span>
                </div>
            </div>

            <div class="payment-detail-grid">
                <div class="payment-detail-item">
                    <small>Nama Penghuni</small>
                    <strong id="refundName">-</strong>
                </div>

                <div class="payment-detail-item">
                    <small>Nominal Pengembalian</small>
                    <strong id="refundAmount">-</strong>
                </div>
            </div>

            <div class="refund-method-field">
                <label for="refundMethod">
                    Metode Pengembalian <span class="payment-required">*</span>
                </label>

                <select
                    id="refundMethod"
                    class="payment-form-control"
                    required
                >
                    <option value="">-- Pilih Metode --</option>
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>

            <div class="refund-confirm-note">
                <i class="bi bi-shield-check"></i>
                <span>
                    Setelah dikonfirmasi, sistem akan mencatat Petugas,
                    tanggal pengembalian, metode, dan menerbitkan kuitansi.
                </span>
            </div>
        </div>

        <div class="payment-modal-actions">
            <button
                class="payment-btn secondary"
                type="button"
                id="cancelRefundModal"
            >
                Batal
            </button>

            <button
                class="payment-btn success"
                type="button"
                id="confirmRefundBtn"
            >
                <i class="bi bi-check-circle"></i>
                Konfirmasi Pengembalian
            </button>
        </div>
    </div>
</div>

{{-- TOAST --}}
<div class="payment-toast" id="toast" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill"></i>
    <span id="toastMessage">Berhasil</span>
</div>
@endsection

@push('styles')
<style>
    .payment-page {
        --payment-primary: #203d38;
        --payment-primary-light: #31574f;
        --payment-primary-soft: #eaf0ec;
        --payment-gold: #b99a5d;
        --payment-gold-light: #d2b77e;
        --payment-bg: #f8f7f2;
        --payment-surface: #ffffff;
        --payment-text: #263630;
        --payment-muted: #7c8780;
        --payment-border: #e8e8df;
        --payment-success: #39815c;
        --payment-success-bg: #e9f4ed;
        --payment-warning: #a9792e;
        --payment-warning-bg: #fbf2df;
        --payment-danger: #bd5c5c;
        --payment-danger-bg: #f9eaea;
        --payment-shadow: 0 5px 20px rgba(32,61,56,.055);

        width: 100%;
        min-width: 0;
        padding: 30px 36px 40px;
        color: var(--payment-text);
        box-sizing: border-box;
    }

    .payment-page *,
    .payment-modal-overlay * {
        box-sizing: border-box;
    }

    /* INTRO */

    .payment-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        width: 100%;
        min-width: 0;
        padding: 28px 30px;
        margin: 0 0 28px;
        background: rgba(255,255,255,.55);
        border: 1px solid rgba(232,232,223,.9);
        border-radius: 13px;
    }

    .payment-intro-content {
        min-width: 0;
        flex: 1;
    }

    .payment-eyebrow {
        display: inline-block;
        color: var(--payment-gold);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        line-height: 1.6;
        margin: 0 0 11px;
    }

    .payment-intro h2 {
        color: var(--payment-primary);
        font-size: 23px;
        font-weight: 700;
        line-height: 1.4;
        margin: 0 0 9px;
    }

    .payment-intro p {
        max-width: 700px;
        color: var(--payment-muted);
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
    }

    .payment-date {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 11px 14px;
        background: #fff;
        border: 1px solid var(--payment-border);
        border-radius: 9px;
        color: #69776e;
        font-size: 11px;
    }

    .payment-date i {
        color: var(--payment-gold);
    }

    /* STATISTIK */

    .payment-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 26px;
    }

    .payment-stat-card {
        min-width: 0;
        padding: 20px;
        background: var(--payment-surface);
        border: 1px solid var(--payment-border);
        border-radius: 12px;
        box-shadow: var(--payment-shadow);
        transition: transform .2s, box-shadow .2s;
    }

    .payment-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(32,61,56,.09);
    }

    .payment-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 9px;
        margin-bottom: 15px;
    }

    .payment-stat-top > span {
        color: var(--payment-muted);
        font-size: 10px;
        font-weight: 600;
    }

    .payment-stat-icon {
        display: grid;
        place-items: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 16px;
    }

    .payment-stat-icon.total {
        background: #f5efe3;
        color: var(--payment-gold);
    }

    .payment-stat-icon.pending {
        background: var(--payment-warning-bg);
        color: var(--payment-warning);
    }

    .payment-stat-icon.approved {
        background: var(--payment-success-bg);
        color: var(--payment-success);
    }

    .payment-stat-icon.rejected {
        background: var(--payment-danger-bg);
        color: var(--payment-danger);
    }

    .payment-stat-value {
        color: var(--payment-primary);
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .payment-stat-card > small {
        display: block;
        color: var(--payment-muted);
        font-size: 10px;
        margin-top: 6px;
    }

    /* FORM PEMBAYARAN TUNAI */

    .cash-payment-card {
        margin-bottom: 24px;
    }

    .cash-form-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
        padding: 8px 12px;
        background: var(--payment-success-bg);
        border: 1px solid #cce4d3;
        border-radius: 20px;
        color: var(--payment-success);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .cash-payment-form {
        width: 100%;
        padding: 24px;
        background: #fff;
    }

    .cash-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 20px;
        width: 100%;
    }

    .cash-form-field {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 8px;
    }

    .cash-form-field-full {
        grid-column: 1 / -1;
    }

    .cash-form-field label {
        display: block;
        margin: 0;
        color: var(--payment-primary);
        font-size: 11px;
        font-weight: 700;
        line-height: 1.5;
    }

    .cash-required {
        color: var(--payment-danger);
        margin-left: 2px;
    }

    .cash-optional {
        color: var(--payment-muted);
        font-size: 10px;
        font-weight: 400;
        margin-left: 3px;
    }

    .cash-form-field .payment-form-control {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 43px;
        padding: 11px 13px;
        border: 1px solid var(--payment-border);
        border-radius: 8px;
        background-color: #fff;
        color: var(--payment-text);
        font-family: inherit;
        font-size: 11px;
        line-height: 1.5;
        outline: none;
        box-shadow: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .cash-form-field select.payment-form-control {
        cursor: pointer;
    }

    .cash-form-field textarea.payment-form-control {
        min-height: 90px;
        resize: vertical;
    }

    .cash-form-field .payment-form-control:focus {
        border-color: var(--payment-gold);
        box-shadow: 0 0 0 3px rgba(185,154,93,.12);
    }

    .cash-form-field .payment-form-control::placeholder {
        color: #a0aaa3;
    }

    .cash-field-hint {
        display: block;
        min-height: 14px;
        color: var(--payment-muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .cash-input-wrapper {
        position: relative;
        width: 100%;
    }

    .cash-input-wrapper > span {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 1;
        transform: translateY(-50%);
        color: var(--payment-muted);
        font-size: 11px;
        font-weight: 700;
        pointer-events: none;
    }

    .cash-input-wrapper input {
        padding-left: 38px !important;
    }

    .cash-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid var(--payment-border);
    }

    .cash-form-notice {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        max-width: 450px;
        color: var(--payment-muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .cash-form-notice i {
        flex-shrink: 0;
        margin-top: 1px;
        color: var(--payment-gold);
        font-size: 13px;
    }

    .cash-submit-button {
        min-height: 40px;
        padding: 11px 17px;
        white-space: nowrap;
    }

    .cash-submit-button:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    /* KARTU TABEL */

    .payment-card {
        width: 100%;
        min-width: 0;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--payment-border);
        border-radius: 13px;
        box-shadow: var(--payment-shadow);
    }

    .payment-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid var(--payment-border);
    }

    .payment-card-heading h3 {
        color: var(--payment-primary);
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .payment-card-heading p {
        color: var(--payment-muted);
        font-size: 10px;
        margin: 5px 0 0;
    }

    .payment-record-count {
        flex-shrink: 0;
        padding: 6px 11px;
        background: var(--payment-primary-soft);
        border: 1px solid #dce7df;
        border-radius: 20px;
        color: var(--payment-primary);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* FILTER */

    .payment-filters {
        display: flex;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
        padding: 17px 24px;
        border-bottom: 1px solid var(--payment-border);
    }

    .payment-search {
        position: relative;
        flex: 1;
        min-width: 210px;
    }

    .payment-search i {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #929d95;
        font-size: 13px;
        pointer-events: none;
    }

    .payment-search input,
    .payment-filter-select {
        width: 100%;
        height: 39px;
        outline: none;
        border: 1px solid var(--payment-border);
        border-radius: 8px;
        background: #fff;
        color: var(--payment-text);
        font-family: inherit;
        font-size: 11px;
        transition: .2s;
    }

    .payment-search input {
        padding: 0 12px 0 37px;
    }

    .payment-search input::placeholder {
        color: #a0aaa3;
    }

    .payment-filter-select {
        width: 185px;
        padding: 0 10px;
    }

    .payment-search input:focus,
    .payment-filter-select:focus,
    .payment-form-control:focus {
        border-color: var(--payment-gold);
        box-shadow: 0 0 0 3px rgba(185,154,93,.12);
    }

    /* TABEL */

    .payment-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .payment-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .payment-table thead {
        background: #f4f5f0;
    }

    .payment-table th {
        padding: 14px 16px;
        color: #718077;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f0e9;
        color: #68766d;
        font-size: 10px;
        vertical-align: middle;
    }

    .payment-table tbody tr {
        transition: background .2s;
    }

    .payment-table tbody tr:hover {
        background: #fafbf8;
    }

    .payment-tenant-name {
        color: var(--payment-primary);
        font-size: 11px;
        font-weight: 700;
    }

    .payment-sub-text {
        display: block;
        color: var(--payment-muted);
        font-size: 9px;
        margin-top: 4px;
    }

    .payment-amount {
        color: var(--payment-primary);
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .payment-status.pending {
        background: var(--payment-warning-bg);
        color: var(--payment-warning);
    }

    .payment-status.approved {
        background: var(--payment-success-bg);
        color: var(--payment-success);
    }

    .payment-status.rejected {
        background: var(--payment-danger-bg);
        color: var(--payment-danger);
    }

    .payment-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 10px;
        border: 1px solid #e5e9e3;
        border-radius: 7px;
        background: #f7f8f5;
        color: var(--payment-primary);
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .payment-action-btn:hover {
        background: var(--payment-primary-soft);
        border-color: #cbd9cf;
    }

    .payment-empty-state {
        padding: 42px 15px;
        color: var(--payment-muted);
        font-size: 11px;
        text-align: center;
    }

    .payment-empty-state i {
        display: block;
        margin-bottom: 10px;
        color: #aab4ac;
        font-size: 29px;
    }

    .payment-table-footer {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 15px 24px;
        color: var(--payment-muted);
        font-size: 10px;
    }

    /* PENGEMBALIAN DP */

    .refund-card {
        margin-bottom: 24px;
    }

    .refund-table {
        min-width: 900px;
    }

    .refund-info {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 14px 20px;
        background: #fbf6e9;
        border-bottom: 1px solid #eee4ca;
        color: #8b713d;
        font-size: 10px;
        line-height: 1.7;
    }

    .refund-info i {
        flex-shrink: 0;
        margin-top: 1px;
        font-size: 14px;
    }

    .refund-confirm-warning {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        margin-bottom: 22px;
        background: var(--payment-warning-bg);
        border: 1px solid #eddfbd;
        border-radius: 9px;
        color: var(--payment-warning);
    }

    .refund-confirm-warning > i {
        flex-shrink: 0;
        font-size: 19px;
    }

    .refund-confirm-warning strong,
    .refund-confirm-warning span {
        display: block;
    }

    .refund-confirm-warning strong {
        margin-bottom: 5px;
        font-size: 11px;
    }

    .refund-confirm-warning span {
        font-size: 10px;
        line-height: 1.7;
    }

    .refund-method-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 22px;
    }

    .refund-method-field label {
        color: var(--payment-primary);
        font-size: 11px;
        font-weight: 700;
    }

    .refund-method-field select {
        min-height: 42px;
        cursor: pointer;
    }

    .refund-confirm-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-top: 15px;
        color: var(--payment-muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .refund-confirm-note i {
        flex-shrink: 0;
        color: var(--payment-success);
        font-size: 14px;
    }

    /* MODAL */

    .payment-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 2000;
        align-items: center;
        justify-content: center;
        overflow-y: auto;
        padding: 20px;
        background: rgba(20,35,29,.55);
    }

    .payment-modal-overlay.show {
        display: flex;
    }

    .payment-modal {
        width: 100%;
        max-width: 570px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        background: #fff;
        border: 1px solid var(--payment-border);
        border-radius: 14px;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
        animation: paymentModalIn .2s ease;
    }

    @keyframes paymentModalIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .payment-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--payment-border);
    }

    .payment-modal-header .payment-eyebrow {
        margin-bottom: 4px;
    }

    .payment-modal-header h3 {
        color: var(--payment-primary);
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        margin: 0;
    }

    .payment-close-modal {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border: 0;
        border-radius: 8px;
        background: #f5f6f2;
        color: #89958c;
        font-size: 16px;
        cursor: pointer;
    }

    .payment-close-modal:hover {
        background: var(--payment-primary-soft);
        color: var(--payment-primary);
    }

    .payment-modal-body {
        padding: 24px;
    }

    .payment-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .payment-detail-item {
        min-width: 0;
    }

    .payment-detail-item small {
        display: block;
        margin-bottom: 5px;
        color: var(--payment-muted);
        font-size: 10px;
    }

    .payment-detail-item strong {
        color: var(--payment-primary);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .payment-detail-divider {
        border: 0;
        border-top: 1px solid var(--payment-border);
        margin: 20px 0;
    }

    .payment-proof-title {
        margin-bottom: 10px;
        color: var(--payment-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .payment-proof-placeholder {
        display: flex;
        min-height: 145px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 20px;
        border: 1px dashed #d8dfd7;
        border-radius: 10px;
        background: #fafbf8;
        color: var(--payment-muted);
        font-size: 10px;
        text-align: center;
    }

    .payment-proof-placeholder > i {
        color: var(--payment-gold);
        font-size: 29px;
    }

    .payment-proof-placeholder > strong {
        color: var(--payment-primary);
    }

    .payment-reason-box {
        display: none;
        margin-top: 18px;
    }

    .payment-reason-box.show {
        display: block;
    }

    .payment-reason-box label {
        display: block;
        margin-bottom: 7px;
        color: var(--payment-primary);
        font-size: 11px;
        font-weight: 700;
    }

    .payment-required {
        color: var(--payment-danger);
    }

    .payment-form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--payment-border);
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--payment-text);
        font-family: inherit;
        font-size: 11px;
        resize: vertical;
    }

    .payment-form-control::placeholder {
        color: #a0aaa3;
    }

    .payment-form-error {
        display: none;
        margin-top: 5px;
        color: var(--payment-danger);
        font-size: 10px;
    }

    .payment-form-error.show {
        display: block;
    }

    .payment-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
        padding: 17px 24px;
        border-top: 1px solid var(--payment-border);
    }

    .payment-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .payment-btn.secondary {
        background: #f3f5f1;
        border-color: #e4e8e1;
        color: #65736a;
    }

    .payment-btn.secondary:hover {
        background: #e9ede7;
    }

    .payment-btn.success {
        background: var(--payment-success-bg);
        border-color: #cce4d3;
        color: var(--payment-success);
    }

    .payment-btn.success:hover {
        background: #dcefe2;
    }

    .payment-btn.danger {
        background: var(--payment-danger-bg);
        border-color: #f0d0d0;
        color: var(--payment-danger);
    }

    .payment-btn.danger:hover {
        background: #f4dddd;
    }

    .payment-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    /* TOAST */

    .payment-toast {
        position: fixed;
        right: 25px;
        bottom: 25px;
        z-index: 3000;
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: calc(100% - 40px);
        padding: 13px 17px;
        border: 1px solid var(--payment-border);
        border-radius: 9px;
        background: #fff;
        color: var(--payment-primary);
        font-size: 11px;
        box-shadow: 0 8px 25px rgba(32,61,56,.12);
        opacity: 0;
        pointer-events: none;
        transform: translateY(10px);
        transition: .25s;
    }

    .payment-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .payment-toast i {
        color: var(--payment-success);
        font-size: 16px;
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .payment-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .payment-page {
            padding: 26px 26px 34px;
        }
    }

    @media (max-width: 768px) {
        .payment-page {
            padding: 22px 22px 30px;
        }

        .payment-intro {
            align-items: flex-start;
            padding: 24px;
        }

        .payment-date {
            display: none;
        }

        .payment-card-heading,
        .payment-filters {
            padding-right: 18px;
            padding-left: 18px;
        }

        .cash-payment-form {
            padding: 20px;
        }

        .cash-form-grid {
            gap: 18px 15px;
        }

        .cash-form-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .cash-submit-button {
            width: 100%;
        }
    }

    @media (max-width: 520px) {
        .payment-page {
            padding: 18px 16px 26px;
        }

        .payment-intro {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 22px 20px;
            margin-bottom: 20px;
        }

        .payment-intro h2 {
            font-size: 19px;
        }

        .payment-intro p {
            font-size: 11px;
        }

        .payment-eyebrow {
            font-size: 9px;
            margin-bottom: 9px;
        }

        .payment-stats {
            gap: 10px;
            margin-bottom: 19px;
        }

        .payment-stat-card {
            padding: 13px;
        }

        .payment-stat-top {
            align-items: flex-start;
            margin-bottom: 11px;
        }

        .payment-stat-top > span {
            font-size: 9px;
            line-height: 1.5;
        }

        .payment-stat-icon {
            width: 29px;
            height: 29px;
            font-size: 14px;
        }

        .payment-stat-value {
            font-size: 21px;
        }

        .payment-stat-card > small {
            font-size: 9px;
            line-height: 1.5;
        }

        .payment-card-heading {
            align-items: flex-start;
            padding: 16px;
        }

        .payment-card-heading h3 {
            font-size: 13px;
        }

        .payment-card-heading p {
            font-size: 9px;
            line-height: 1.5;
        }

        .payment-record-count {
            padding: 5px 8px;
            font-size: 9px;
        }

        .payment-filters {
            align-items: stretch;
            padding: 14px 16px;
        }

        .payment-search,
        .payment-filter-select {
            width: 100%;
            min-width: 100%;
        }

        .payment-table-footer {
            flex-direction: column;
            padding: 13px 16px;
        }

        .payment-detail-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .payment-modal-overlay {
            padding: 10px;
        }

        .payment-modal {
            max-height: calc(100vh - 20px);
        }

        .payment-modal-header,
        .payment-modal-actions {
            padding-right: 16px;
            padding-left: 16px;
        }

        .payment-modal-body {
            padding: 17px;
        }

        .payment-modal-actions .payment-btn {
            flex: 1;
        }

        .payment-toast {
            right: 12px;
            bottom: 12px;
        }

        .cash-payment-card .payment-card-heading,
        .refund-card .payment-card-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .cash-payment-form {
            padding: 17px 16px;
        }

        .cash-form-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .cash-form-field-full {
            grid-column: auto;
        }

        .cash-form-footer {
            margin-top: 20px;
            padding-top: 17px;
        }

        .cash-form-notice {
            font-size: 9px;
        }

        .refund-info {
            padding: 12px 15px;
        }
    }

    @media (max-width: 360px) {
        .payment-page {
            padding-right: 12px;
            padding-left: 12px;
        }

        .payment-stats {
            grid-template-columns: 1fr;
        }

        .payment-stat-card {
            padding: 15px;
        }

        .payment-stat-top {
            align-items: center;
        }

        .payment-intro {
            padding: 19px 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .payment-page *,
        .payment-modal-overlay *,
        .payment-toast {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
(() => {
    'use strict';

    const csrfToken =
        document.querySelector('meta[name="csrf-token"]')?.content || '';

    const verifikasiUrlTemplate =
        @json(route('petugas.pembayaran.verifikasi', ['pembayaran' => '__ID__']));

    const tolakUrlTemplate =
        @json(route('petugas.pembayaran.tolak', ['pembayaran' => '__ID__']));

    const refundUrlTemplate =
        @json(route('petugas.pembayaran.refund.konfirmasi', ['pembayaran' => '__ID__']));

    const $ = selector => document.querySelector(selector);

    const ACTIVITY_KEY = 'koshaven_petugas_activities_v1';

    // FORM PEMBAYARAN TUNAI
    const cashForm = $('#cashPaymentForm');
    const cashTagihan = $('#cashTagihan');
    const cashAmount = $('#cashAmount');
    const cashRemainingInfo = $('#cashRemainingInfo');
    const cashSubmitBtn = $('#cashSubmitBtn');

    if (cashForm && cashTagihan) {
        const cashActionTemplate = cashForm.action;

        cashTagihan.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const tagihanId = this.value;
            const sisa = Number(selectedOption?.dataset?.sisa || 0);

            cashAmount.value = '';
            cashAmount.max = sisa > 0 ? sisa : '';

            if (!tagihanId || sisa <= 0) {
                cashForm.action = '#';
                cashRemainingInfo.textContent =
                    'Pilih tagihan yang masih memiliki sisa pembayaran.';
                cashSubmitBtn.disabled = true;
                return;
            }

            cashForm.action = cashActionTemplate.replace(
                '__TAGIHAN_ID__',
                encodeURIComponent(tagihanId)
            );

            cashRemainingInfo.textContent =
                'Sisa tagihan: ' + formatRupiah(sisa);

            cashSubmitBtn.disabled = false;
        });

        cashAmount.addEventListener('input', function () {
            const selectedOption =
                cashTagihan.options[cashTagihan.selectedIndex];

            const sisa = Number(selectedOption?.dataset?.sisa || 0);
            const nominal = Number(this.value || 0);

            if (nominal > sisa) {
                this.setCustomValidity(
                    'Nominal tidak boleh melebihi sisa tagihan.'
                );
            } else {
                this.setCustomValidity('');
            }
        });

        cashForm.addEventListener('submit', function (event) {
            const selectedOption =
                cashTagihan.options[cashTagihan.selectedIndex];

            const sisa = Number(selectedOption?.dataset?.sisa || 0);
            const nominal = Number(cashAmount.value || 0);

            if (!cashTagihan.value || nominal <= 0 || nominal > sisa) {
                event.preventDefault();

                alert(
                    'Periksa kembali tagihan dan nominal pembayaran. ' +
                    'Nominal tidak boleh melebihi sisa tagihan.'
                );
            }
        });
    }

    const tableBody = $('#paymentTableBody');
    const detailModal = $('#detailModal');
    const reasonBox = $('#reasonBox');
    const reasonInput = $('#rejectionReason');
    const reasonError = $('#reasonError');

    const refundModal = $('#refundModal');
    const refundMethod = $('#refundMethod');
    const confirmRefundBtn = $('#confirmRefundBtn');

    let payments = @json($payments ?? []);
    let refunds = @json($refunds ?? []);

    let selectedPaymentId = null;
    let selectedRefundId = null;
    let toastTimeout = null;

    if (!Array.isArray(payments)) {
        payments = [];
    }

    if (!Array.isArray(refunds)) {
        refunds = [];
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(value) || 0);
    }

    function formatDate(value) {
        if (!value) return '-';

        const rawDate = String(value);
        const dateOnly = rawDate.match(/^\d{4}-\d{2}-\d{2}$/);

        const date = dateOnly
            ? new Date(rawDate + 'T00:00:00')
            : new Date(rawDate);

        if (Number.isNaN(date.getTime())) return '-';

        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            timeZone: dateOnly ? undefined : 'Asia/Jakarta'
        }).format(date);
    }

    function statusClass(status) {
        if (status === 'Disetujui') return 'approved';
        if (status === 'Ditolak') return 'rejected';
        return 'pending';
    }

    function statusIcon(status) {
        if (status === 'Disetujui') return 'bi-check-circle-fill';
        if (status === 'Ditolak') return 'bi-x-circle-fill';
        return 'bi-hourglass-split';
    }

    function renderStats() {
        const total = payments.length;

        const pending = payments.filter(payment =>
            payment.status === 'Menunggu'
        ).length;

        const approved = payments.filter(payment =>
            payment.status === 'Disetujui'
        ).length;

        const rejected = payments.filter(payment =>
            payment.status === 'Ditolak'
        ).length;

        $('#totalPayments').textContent = total;
        $('#pendingPayments').textContent = pending;
        $('#approvedPayments').textContent = approved;
        $('#rejectedPayments').textContent = rejected;
    }

    function renderTable() {
        const keyword = $('#searchInput').value.trim().toLowerCase();
        const selectedStatus = $('#statusFilter').value;

        const filtered = payments.filter(payment => {
            const searchableText = [
                payment.name,
                payment.room,
                payment.reference,
                payment.period
            ].join(' ').toLowerCase();

            const matchesKeyword = searchableText.includes(keyword);

            const matchesStatus =
                selectedStatus === 'Semua' ||
                payment.status === selectedStatus;

            return matchesKeyword && matchesStatus;
        });

        $('#recordCount').textContent = `${filtered.length} Transaksi`;

        $('#tableInfo').textContent =
            `Menampilkan ${filtered.length} dari ${payments.length} transaksi`;

        if (filtered.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8">
                        <div class="payment-empty-state">
                            <i class="bi bi-inbox"></i>
                            Tidak ada data pembayaran yang ditemukan.
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = filtered.map((payment, index) => `
            <tr>
                <td>${index + 1}</td>

                <td>
                    <span class="payment-tenant-name">
                        ${escapeHTML(payment.name || '-')}
                    </span>
                    <span class="payment-sub-text">
                        ${escapeHTML(payment.reference || '-')}
                    </span>
                </td>

                <td>${escapeHTML(payment.room || '-')}</td>
                <td>${escapeHTML(payment.period || '-')}</td>

                <td>
                    <span class="payment-amount">
                        ${formatRupiah(payment.amount)}
                    </span>
                </td>

                <td>${formatDate(payment.date)}</td>

                <td>
                    <span class="payment-status ${statusClass(payment.status)}">
                        <i class="bi ${statusIcon(payment.status)}"></i>
                        ${escapeHTML(payment.status || 'Menunggu')}
                    </span>
                </td>

                <td>
                    <button
                        class="payment-action-btn"
                        type="button"
                        data-action="detail"
                        data-id="${escapeHTML(payment.id)}"
                    >
                        <i class="bi bi-eye"></i> Detail
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function renderAll() {
        renderStats();
        renderTable();
    }

    function showToast(message, success = true) {
        const toast = $('#toast');
        const icon = toast.querySelector('i');

        $('#toastMessage').textContent = message;

        icon.className = success
            ? 'bi bi-check-circle-fill'
            : 'bi bi-exclamation-circle-fill';

        icon.style.color = success
            ? 'var(--payment-success)'
            : 'var(--payment-danger)';

        toast.classList.add('show');

        clearTimeout(toastTimeout);

        toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    function openDetail(paymentId) {
        const payment = payments.find(item =>
            String(item.id) === String(paymentId)
        );

        if (!payment) {
            showToast('Data pembayaran tidak ditemukan.', false);
            return;
        }

        selectedPaymentId = payment.id;

        $('#detailName').textContent = payment.name || '-';
        $('#detailRoom').textContent = payment.room || '-';
        $('#detailPeriod').textContent = payment.period || '-';
        $('#detailAmount').textContent = formatRupiah(payment.amount);
        $('#detailDate').textContent = formatDate(payment.date);
        $('#detailMethod').textContent = payment.method || '-';
        $('#detailReference').textContent = payment.reference || '-';
        $('#detailStatus').textContent = payment.status || '-';

        const proofContainer = $('#proofContainer');
        proofContainer.replaceChildren();

        if (payment.proofUrl) {
            const isPdf = String(payment.proofName || '')
                .toLowerCase().endsWith('.pdf');

            if (!isPdf) {
                const img = document.createElement('img');

                img.src = payment.proofUrl;
                img.alt = 'Bukti pembayaran';
                img.style.maxWidth = '100%';
                img.style.maxHeight = '260px';
                img.style.objectFit = 'contain';
                img.style.borderRadius = '10px';
                img.style.marginBottom = '10px';

                img.onerror = () => {
                    img.remove();

                    const errorText = document.createElement('span');
                    errorText.textContent =
                        'Bukti pembayaran tidak dapat ditampilkan.';
                    proofContainer.appendChild(errorText);
                };

                proofContainer.appendChild(img);
            } else {
                const pdfIcon = document.createElement('i');
                pdfIcon.className = 'bi bi-file-earmark-pdf';
                proofContainer.appendChild(pdfIcon);
            }

            const link = document.createElement('a');
            link.href = payment.proofUrl;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.className = 'payment-action-btn';
            link.style.display = 'inline-flex';
            link.style.marginTop = '6px';
            link.innerHTML =
                '<i class="bi bi-box-arrow-up-right"></i> Buka Bukti Pembayaran';

            proofContainer.appendChild(link);
        } else {
            const proofIcon = document.createElement('i');
            proofIcon.className = 'bi bi-image';

            const proofTitle = document.createElement('strong');
            proofTitle.textContent = 'Tidak ada file bukti pembayaran';

            const proofDescription = document.createElement('span');
            proofDescription.textContent =
                'Pembayaran ini tidak melampirkan file bukti (misalnya pembayaran tunai).';

            proofContainer.append(
                proofIcon,
                proofTitle,
                proofDescription
            );
        }

        if (payment.receiptUrl) {
            const receiptLink = document.createElement('a');

            receiptLink.href = payment.receiptUrl;
            receiptLink.target = '_blank';
            receiptLink.rel = 'noopener noreferrer';
            receiptLink.className = 'payment-action-btn';
            receiptLink.style.display = 'inline-flex';
            receiptLink.style.marginTop = '8px';

            receiptLink.textContent =
                'Lihat Kuitansi ' + (payment.receiptNumber || '');

            proofContainer.appendChild(receiptLink);
        }

        if (payment.reason) {
            const reasonText = document.createElement('span');

            reasonText.style.color = 'var(--payment-danger)';
            reasonText.style.marginTop = '8px';
            reasonText.textContent =
                'Alasan penolakan: ' + payment.reason;

            proofContainer.appendChild(reasonText);
        }

        reasonBox.classList.remove('show');
        reasonInput.value = '';
        reasonError.classList.remove('show');

        reasonError.textContent =
            'Alasan penolakan wajib diisi minimal 5 karakter.';

        const isPending = payment.status === 'Menunggu';

        $('#approveBtn').style.display =
            isPending ? 'inline-flex' : 'none';

        $('#rejectBtn').style.display =
            isPending ? 'inline-flex' : 'none';

        detailModal.classList.add('show');
        document.body.style.overflow = 'hidden';

        $('#closeModal').focus();
    }

    function closeDetail() {
        detailModal.classList.remove('show');
        selectedPaymentId = null;

        reasonBox.classList.remove('show');
        reasonInput.value = '';
        reasonError.classList.remove('show');

        document.body.style.overflow = '';
    }

    function addActivity(title, description) {
        try {
            const saved = localStorage.getItem(ACTIVITY_KEY);
            const activities = saved ? JSON.parse(saved) : [];

            if (!Array.isArray(activities)) return;

            activities.unshift({
                id: 'ACT-' + Date.now(),
                title,
                description,
                category: 'Pembayaran',
                actor: 'Petugas Kos',
                date: new Date().toISOString()
            });

            localStorage.setItem(
                ACTIVITY_KEY,
                JSON.stringify(activities.slice(0, 100))
            );
        } catch (error) {
            console.warn('Aktivitas tidak dapat disimpan:', error);
        }
    }

    async function approvePayment() {
        const payment = payments.find(item =>
            String(item.id) === String(selectedPaymentId)
        );

        if (!payment || payment.status !== 'Menunggu') {
            showToast(
                'Pembayaran ini sudah diproses atau tidak ditemukan.',
                false
            );
            closeDetail();
            return;
        }

        const confirmed = confirm(
            `Setujui pembayaran ${payment.name} sebesar ${formatRupiah(payment.amount)}?`
        );

        if (!confirmed) return;

        const approveBtn = $('#approveBtn');
        approveBtn.disabled = true;

        try {
            const url = verifikasiUrlTemplate.replace(
                '__ID__',
                encodeURIComponent(payment.id)
            );

            const response = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok) {
                showToast(
                    result.message || 'Gagal menyetujui pembayaran.',
                    false
                );
                return;
            }

            payment.status = result.status || 'Disetujui';
            payment.reason = '';

            addActivity(
                'Pembayaran berhasil disetujui',
                `Pembayaran ${payment.name} sebesar ${formatRupiah(payment.amount)} telah diverifikasi dan disetujui.`
            );

            closeDetail();
            renderAll();

            showToast(
                result.message || 'Pembayaran berhasil disetujui.'
            );
        } catch (error) {
            showToast(
                'Terjadi gangguan jaringan saat menyetujui pembayaran.',
                false
            );
        } finally {
            approveBtn.disabled = false;
        }
    }

    async function rejectPayment() {
        const payment = payments.find(item =>
            String(item.id) === String(selectedPaymentId)
        );

        if (!payment || payment.status !== 'Menunggu') {
            showToast(
                'Pembayaran ini sudah diproses atau tidak ditemukan.',
                false
            );
            closeDetail();
            return;
        }

        if (!reasonBox.classList.contains('show')) {
            reasonBox.classList.add('show');
            reasonInput.focus();
            return;
        }

        const reason = reasonInput.value.trim();

        if (reason.length < 5) {
            reasonError.textContent =
                'Alasan penolakan wajib diisi minimal 5 karakter.';
            reasonError.classList.add('show');
            reasonInput.focus();
            return;
        }

        if (reason.length > 300) {
            reasonError.textContent =
                'Alasan penolakan maksimal 300 karakter.';
            reasonError.classList.add('show');
            reasonInput.focus();
            return;
        }

        const confirmed = confirm(
            `Tolak pembayaran ${payment.name}?\nAlasan: ${reason}`
        );

        if (!confirmed) return;

        const rejectBtn = $('#rejectBtn');
        rejectBtn.disabled = true;

        try {
            const url = tolakUrlTemplate.replace(
                '__ID__',
                encodeURIComponent(payment.id)
            );

            const response = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ catatan: reason })
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok) {
                const firstErr = result.errors
                    ? Object.values(result.errors).flat()[0]
                    : null;

                showToast(
                    firstErr || result.message ||
                    'Gagal menolak pembayaran.',
                    false
                );
                return;
            }

            payment.status = result.status || 'Ditolak';
            payment.reason = result.reason || reason;

            addActivity(
                'Pembayaran ditolak',
                `Pembayaran ${payment.name} sebesar ${formatRupiah(payment.amount)} ditolak. Alasan: ${reason}`
            );

            closeDetail();
            renderAll();

            showToast(
                result.message || 'Pembayaran berhasil ditolak.'
            );
        } catch (error) {
            showToast(
                'Terjadi gangguan jaringan saat menolak pembayaran.',
                false
            );
        } finally {
            rejectBtn.disabled = false;
        }
    }

    /* KONFIRMASI PENGEMBALIAN DP */

    function openRefundModal(refundId) {
        const refund = refunds.find(item =>
            String(item.id) === String(refundId)
        );

        if (!refund) {
            showToast('Data pengembalian DP tidak ditemukan.', false);
            return;
        }

        if (refund.rawStatus !== 'menunggu_verifikasi') {
            showToast('Pengembalian DP ini sudah diproses.', false);
            return;
        }

        selectedRefundId = refund.id;

        $('#refundName').textContent = refund.name || '-';
        $('#refundAmount').textContent = formatRupiah(refund.amount);

        refundMethod.value = '';
        confirmRefundBtn.disabled = false;

        refundModal.classList.add('show');
        document.body.style.overflow = 'hidden';

        $('#closeRefundModal').focus();
    }

    function closeRefundModal() {
        refundModal.classList.remove('show');
        selectedRefundId = null;
        refundMethod.value = '';
        confirmRefundBtn.disabled = false;

        document.body.style.overflow = '';
    }

    async function confirmRefund() {
        const refund = refunds.find(item =>
            String(item.id) === String(selectedRefundId)
        );

        if (!refund || refund.rawStatus !== 'menunggu_verifikasi') {
            showToast(
                'Pengembalian DP sudah diproses atau tidak ditemukan.',
                false
            );
            closeRefundModal();
            return;
        }

        const method = refundMethod.value;

        if (!['tunai', 'transfer'].includes(method)) {
            showToast('Pilih metode pengembalian terlebih dahulu.', false);
            refundMethod.focus();
            return;
        }

        const methodLabel = method === 'tunai'
            ? 'Tunai'
            : 'Transfer Bank';

        const confirmed = confirm(
            `Pastikan uang sebesar ${formatRupiah(refund.amount)} ` +
            `sudah benar-benar dikembalikan kepada ${refund.name} ` +
            `melalui ${methodLabel}.\n\nLanjutkan konfirmasi?`
        );

        if (!confirmed) return;

        confirmRefundBtn.disabled = true;

        try {
            const url = refundUrlTemplate.replace(
                '__ID__',
                encodeURIComponent(refund.id)
            );

            const response = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    metode_pengembalian: method
                })
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok) {
                const firstError = result.errors
                    ? Object.values(result.errors).flat()[0]
                    : null;

                showToast(
                    firstError || result.message ||
                    'Gagal mengonfirmasi pengembalian DP.',
                    false
                );
                return;
            }

            refund.rawStatus = 'disetujui';
            refund.status = 'Disetujui';
            refund.method = method;

            if (result.receipt_url) {
                refund.receiptUrl = result.receipt_url;
            }

            // Aktivitas refund sudah dicatat oleh backend.
            // Tidak perlu menambahkan aktivitas melalui localStorage.

            closeRefundModal();

            showToast(
                result.message || 'Pengembalian DP berhasil dikonfirmasi.'
            );

            window.location.reload();

        } catch (error) {
            showToast(
                'Terjadi gangguan jaringan saat mengonfirmasi pengembalian DP.',
                false
            );
        } finally {
            confirmRefundBtn.disabled = false;
        }
    }

    /* EVENT TABEL PEMBAYARAN */

    tableBody.addEventListener('click', event => {
        const button = event.target.closest('[data-action="detail"]');

        if (!button) return;

        openDetail(button.dataset.id);
    });

    $('#searchInput').addEventListener('input', renderTable);
    $('#statusFilter').addEventListener('change', renderTable);

    /* EVENT MODAL PEMBAYARAN */

    $('#closeModal').addEventListener('click', closeDetail);
    $('#cancelModal').addEventListener('click', closeDetail);
    $('#approveBtn').addEventListener('click', approvePayment);
    $('#rejectBtn').addEventListener('click', rejectPayment);

    reasonInput.addEventListener('input', () => {
        const length = reasonInput.value.trim().length;

        if (length >= 5 && length <= 300) {
            reasonError.classList.remove('show');
        }
    });

    detailModal.addEventListener('click', event => {
        if (event.target === detailModal) {
            closeDetail();
        }
    });

    /* EVENT MODAL REFUND */

    document.querySelectorAll('.refund-open-btn').forEach(button => {
        button.addEventListener('click', () => {
            openRefundModal(button.dataset.id);
        });
    });

    $('#closeRefundModal').addEventListener('click', closeRefundModal);
    $('#cancelRefundModal').addEventListener('click', closeRefundModal);
    confirmRefundBtn.addEventListener('click', confirmRefund);

    refundModal.addEventListener('click', event => {
        if (event.target === refundModal) {
            closeRefundModal();
        }
    });

    /* TANGGAL */

    $('#currentDate').textContent =
        new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(new Date());

    /* TUTUP MODAL DENGAN ESCAPE */

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            if (detailModal.classList.contains('show')) {
                closeDetail();
            }

            if (refundModal.classList.contains('show')) {
                closeRefundModal();
            }
        }
    });

    renderAll();
})();
</script>
@endpush
