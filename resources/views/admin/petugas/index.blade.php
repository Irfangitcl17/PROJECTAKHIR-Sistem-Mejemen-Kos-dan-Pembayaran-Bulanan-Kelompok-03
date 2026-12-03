<<<<<<< HEAD
﻿
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Petugas - KosHaven</title>
=======

@extends('layouts.admin')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

@section('page-title', 'Data Petugas')
@section('page-subtitle', 'Kelola akun dan informasi petugas KosHaven.')

@push('styles')
<style>
    :root {
        --kh-green: #24483D;
        --kh-green-dark: #18372E;
        --kh-green-soft: #527665;
        --kh-green-pale: #EAF1EB;
        --kh-cream: #F5F3EB;
        --kh-white: #FFFFFF;
        --kh-ink: #24332D;
        --kh-muted: #75817A;
        --kh-line: #E5E9E3;
        --kh-gold: #C69B62;
        --kh-red: #B94B4B;
    }

    .staff-page {
        width: 100%;
        color: var(--kh-ink);
    }

    .staff-welcome {
        margin-bottom: 25px;
    }

    .staff-breadcrumb {
        font-size: 11px;
        color: var(--kh-muted);
        margin-bottom: 10px;
    }

    .staff-breadcrumb span {
        color: var(--kh-green);
        font-weight: 700;
    }

    .staff-welcome h1 {
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        font-weight: 700;
        color: var(--kh-green-dark);
        margin: 0 0 7px;
    }

    .staff-welcome p {
        font-size: 12px;
        color: var(--kh-muted);
        line-height: 1.7;
        margin: 0;
    }

    /* ALERT */

    .staff-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12px;
        line-height: 1.7;
    }

    .staff-alert-success {
        background: #EAF4EC;
        color: #285D39;
        border: 1px solid #CDE4D2;
    }

    .staff-alert-error {
        background: #FFF0EF;
        color: #9B3434;
        border: 1px solid #F0D0CD;
    }

    .staff-alert ul {
        padding-left: 18px;
        margin: 5px 0 0;
    }

    /* STATISTIK */

    .staff-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 23px;
    }

    .staff-stat-card {
        position: relative;
        overflow: hidden;
        background: var(--kh-white);
        border: 1px solid var(--kh-line);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        transition: .2s ease;
    }

    .staff-stat-card:hover {
        transform: translateY(-2px);
        border-color: #C8D8CD;
    }

    .staff-stat-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: var(--kh-green-pale);
        color: var(--kh-green);
        font-size: 21px;
    }

    .staff-stat-card h3 {
        font-size: 25px;
        font-weight: 700;
        color: var(--kh-green-dark);
        margin: 0 0 4px;
    }

    .staff-stat-card p {
        font-size: 11px;
        color: var(--kh-muted);
        margin: 0;
    }

    /* PANEL */

    .staff-panel {
        background: var(--kh-white);
        border: 1px solid var(--kh-line);
        border-radius: 13px;
        padding: 23px;
        min-width: 0;
        box-shadow: 0 5px 20px rgba(30, 55, 43, .04);
    }

    .staff-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 21px;
    }

    .staff-panel-heading h2 {
        font-family: 'Playfair Display', serif;
        color: var(--kh-green-dark);
        font-size: 19px;
        font-weight: 700;
        margin: 0;
    }

    .staff-panel-heading p {
        color: var(--kh-muted);
        font-size: 10px;
        margin: 5px 0 0;
    }

    .staff-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .staff-search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .staff-input {
        width: 100%;
        min-width: 0;
        padding: 11px 13px;
        background: #FFFFFF;
        border: 1px solid var(--kh-line);
        border-radius: 8px;
        color: var(--kh-ink);
        font-family: inherit;
        font-size: 11px;
        outline: none;
        transition: .2s ease;
    }

    .staff-input::placeholder {
        color: #A0AAA3;
    }

    .staff-input:focus {
        border-color: var(--kh-green-soft);
        box-shadow: 0 0 0 3px rgba(36, 72, 61, .08);
    }

    .staff-search-input {
        width: 235px;
    }

    .staff-btn {
        min-height: 39px;
        padding: 10px 14px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
        transition: .18s ease;
    }

    .staff-btn-primary {
        background: var(--kh-green);
        color: #FFFFFF;
    }

    .staff-btn-primary:hover {
        background: var(--kh-green-dark);
        color: #FFFFFF;
    }

    .staff-btn-light {
        background: #FFFFFF;
        color: var(--kh-green);
        border-color: var(--kh-line);
    }

    .staff-btn-light:hover {
        background: var(--kh-green-pale);
    }

    .staff-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    /* TABEL */

    .staff-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--kh-line);
        border-radius: 9px;
        -webkit-overflow-scrolling: touch;
    }

    .staff-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .staff-table thead {
        background: #F3F6F2;
    }

    .staff-table th {
        padding: 14px 13px;
        text-align: left;
        color: #627168;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .6px;
        white-space: nowrap;
        border-bottom: 1px solid var(--kh-line);
    }

    .staff-table td {
        padding: 13px;
        border-bottom: 1px solid #EEF0EC;
        color: #536159;
        font-size: 11px;
        vertical-align: middle;
    }

    .staff-table tbody tr:last-child td {
        border-bottom: none;
    }

    .staff-table tbody tr {
        transition: background .15s ease;
    }

    .staff-table tbody tr:hover {
        background: #FAFCF9;
    }

    .staff-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 180px;
    }

    .staff-avatar {
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background: var(--kh-green-pale);
        color: var(--kh-green);
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #DCE8DE;
    }

    .staff-person strong {
        display: block;
        color: var(--kh-ink);
        font-size: 11px;
        margin-bottom: 3px;
    }

    .staff-person small {
        color: var(--kh-muted);
        font-size: 9px;
    }

    .staff-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #EAF4EC;
        color: #367047;
        border: 1px solid #D3E8D7;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* BADGE PETUGAS MASTER */

    .staff-master-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #F8F1E3;
        color: #98743B;
        border: 1px solid #EADBBE;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .staff-protected-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #98743B;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .staff-row-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .staff-icon-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        transition: .18s ease;
    }

    .staff-edit-btn {
        background: #F7F0E5;
        color: #9B733E;
        border-color: #EFE2CD;
    }

    .staff-edit-btn:hover {
        background: #EFE1C9;
    }

    .staff-delete-btn {
        background: #FFF0EF;
        color: #B94B4B;
        border-color: #F2D9D6;
    }

    .staff-delete-btn:hover {
        background: #F9DEDB;
    }

    .staff-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: var(--kh-muted) !important;
        line-height: 1.8;
    }

    .staff-empty i {
        display: block;
        font-size: 27px;
        color: #A8B8AC;
        margin-bottom: 8px;
    }

    /* PAGINATION */

    .staff-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        margin-top: 19px;
    }

    .staff-pagination-info {
        font-size: 10px;
        color: var(--kh-muted);
    }

    .staff-pagination nav {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .staff-pagination nav > div:first-child {
        display: none;
    }

    .staff-pagination nav > div:last-child > span,
    .staff-pagination nav > div:last-child > a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
    }

    .staff-pagination nav span[aria-current="page"] span,
    .staff-pagination nav a {
        min-width: 31px;
        min-height: 31px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 9px;
        border: 1px solid var(--kh-line);
        border-radius: 7px;
        background: #FFFFFF;
        color: var(--kh-green);
        text-decoration: none;
    }

    .staff-pagination nav span[aria-current="page"] span {
        background: var(--kh-green);
        color: #FFFFFF;
        border-color: var(--kh-green);
    }

    .staff-pagination nav a:hover {
        background: var(--kh-green-pale);
    }

    .staff-footer {
        text-align: center;
        padding: 24px 0 5px;
        font-size: 10px;
        color: var(--kh-muted);
    }

    /* MODAL */

    .staff-modal-bg {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 15px;
        background: rgba(14, 29, 22, .58);
        backdrop-filter: blur(4px);
    }

    .staff-modal-bg.show {
        display: flex;
    }

    .staff-modal {
        width: 100%;
        max-width: 490px;
        max-height: 90vh;
        max-height: 90dvh;
        overflow-y: auto;
        padding: 25px;
        background: #FFFFFF;
        border: 1px solid var(--kh-line);
        border-radius: 13px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        animation: staffModalIn .18s ease;
    }

    @keyframes staffModalIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .staff-modal-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-bottom: 15px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--kh-line);
    }

    .staff-modal-head h3 {
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        color: var(--kh-green-dark);
        margin: 0;
    }

    .staff-modal-close {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 7px;
        background: transparent;
        color: var(--kh-muted);
        font-size: 22px;
        cursor: pointer;
    }

    .staff-modal-close:hover {
        background: #FFF0EF;
        color: var(--kh-red);
    }

    .staff-field {
        margin-bottom: 15px;
    }

    .staff-field label {
        display: block;
        margin-bottom: 7px;
        color: #46574C;
        font-size: 11px;
        font-weight: 700;
    }

    .staff-field label .required {
        color: var(--kh-red);
    }

    .staff-field .staff-input {
        min-height: 41px;
    }

    .staff-field small {
        display: block;
        margin-top: 6px;
        color: var(--kh-muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .staff-field-error {
        display: block;
        margin-top: 5px;
        color: var(--kh-red);
        font-size: 10px;
    }

    .staff-input.is-invalid {
        border-color: #D36B6B;
        background: #FFFAFA;
    }

    .staff-modal-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px solid var(--kh-line);
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .staff-panel-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .staff-actions {
            width: 100%;
        }

        .staff-search-form {
            flex: 1;
        }

        .staff-search-input {
            width: 100%;
        }
    }

    @media (max-width: 700px) {
        .staff-welcome h1 {
            font-size: 25px;
        }

        .staff-panel {
            padding: 17px;
        }

        .staff-stats {
            gap: 10px;
        }

        .staff-stat-card {
            padding: 15px;
        }

        .staff-stat-card h3 {
            font-size: 22px;
        }

        .staff-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .staff-search-form {
            width: 100%;
        }

        .staff-actions > .staff-btn {
            width: 100%;
        }

        .staff-pagination {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .staff-stats {
            grid-template-columns: 1fr;
        }

        .staff-stat-card {
            padding: 15px;
        }

        .staff-panel {
            padding: 14px;
        }

        .staff-search-form {
            flex-wrap: wrap;
        }

        .staff-search-input {
            flex: 1 1 100%;
        }

        .staff-search-form .staff-btn {
            flex: 1;
        }

        .staff-modal {
            padding: 19px;
        }

        .staff-modal-buttons {
            flex-direction: column-reverse;
        }

        .staff-modal-buttons .staff-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .staff-page *,
        .staff-page *::before,
        .staff-page *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

<<<<<<< HEAD
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/koshaven-theme.css') }}">
</head>
=======
@section('content')
<div class="staff-page">
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

    {{-- BREADCRUMB DAN WELCOME --}}
    <section class="staff-welcome">
        <div class="staff-breadcrumb">
            Dashboard / <span>Data Petugas</span>
        </div>

        <h1>Data Petugas</h1>

        <p>
            Kelola informasi akun petugas yang membantu operasional KosHaven.
        </p>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="staff-alert staff-alert-success" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="staff-alert staff-alert-error" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="staff-alert staff-alert-error" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="staff-stats">

        <div class="staff-stat-card">
            <div class="staff-stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <h3>{{ number_format($totalPetugas, 0, ',', '.') }}</h3>
                <p>Total Petugas Terdaftar</p>
            </div>
        </div>

        <div class="staff-stat-card">
            <div class="staff-stat-icon">
                <i class="bi bi-person-check"></i>
            </div>
            <div>
                <h3>{{ number_format($petugas->total(), 0, ',', '.') }}</h3>
                <p>Petugas pada Hasil Pencarian</p>
            </div>
        </div>

    </section>

    {{-- PANEL DAFTAR PETUGAS --}}
    <section class="staff-panel">

        <div class="staff-panel-heading">
            <div>
                <h2>Daftar Petugas</h2>
                <p>Informasi akun petugas yang terdaftar di sistem.</p>
            </div>

            <div class="staff-actions">

                {{-- FORM PENCARIAN --}}
                <form
                    action="{{ route('admin.petugas.index') }}"
                    method="GET"
                    class="staff-search-form"
                >
                    <input
                        type="search"
                        name="search"
                        class="staff-input staff-search-input"
                        value="{{ $search }}"
                        placeholder="Cari nama, email, atau telepon..."
                        aria-label="Cari petugas"
                    >

                    <button type="submit" class="staff-btn staff-btn-light">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    @if($search !== '')
                        <a
                            href="{{ route('admin.petugas.index') }}"
                            class="staff-btn staff-btn-light"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset
                        </a>
                    @endif
                </form>

                <button
                    type="button"
                    class="staff-btn staff-btn-primary"
                    onclick="openAddModal()"
                >
                    <i class="bi bi-plus-lg"></i>
                    Tambah Petugas
                </button>

            </div>
        </div>

        {{-- TABEL --}}
        <div class="staff-table-wrap">
            <table class="staff-table">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA PETUGAS</th>
                        <th>NO. TELEPON</th>
                        <th>EMAIL</th>
                        <th>STATUS AKUN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($petugas as $index => $item)
                        <tr>

                            <td>
                                {{ $petugas->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="staff-person">
                                    <div class="staff-avatar">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $item->name }}</strong>
                                        <small>
                                            {{ $item->is_master ? 'Petugas Master KosHaven' : 'Petugas KosHaven' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ $item->phone ?: '-' }}
                            </td>

                            <td>
                                {{ $item->email }}
                            </td>

                            {{-- STATUS AKUN --}}
                            <td>
                                @if($item->is_master)
                                    <span class="staff-master-status">
                                        <i class="bi bi-shield-fill-check"></i>
                                        Petugas Master
                                    </span>
                                @else
                                    <span class="staff-status">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Petugas
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="staff-row-actions">

                                    {{-- EDIT --}}
                                    <button
                                        type="button"
                                        class="staff-icon-btn staff-edit-btn"
                                        title="Edit petugas"
                                        aria-label="Edit petugas {{ $item->name }}"
                                        onclick="openEditModal(
                                            {{ $item->id }},
                                            {{ Js::from($item->name) }},
                                            {{ Js::from($item->email) }},
                                            {{ Js::from($item->phone ?? '') }}
                                        )"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    {{-- HAPUS --}}
                                    @if(!$item->is_master)

                                        <form
                                            action="{{ route('admin.petugas.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirmDelete({{ Js::from($item->name) }})"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="staff-icon-btn staff-delete-btn"
                                                title="Hapus petugas"
                                                aria-label="Hapus petugas {{ $item->name }}"
                                            >
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>

                                    @else

                                        <span
                                            class="staff-protected-label"
                                            title="Akun Petugas Master tidak dapat dihapus"
                                        >
                                            <i class="bi bi-lock-fill"></i>
                                            Dilindungi
                                        </span>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="staff-empty">
                                <i class="bi bi-people"></i>

                                @if($search !== '')
                                    Data petugas dengan kata kunci
                                    <strong>{{ $search }}</strong>
                                    tidak ditemukan.
                                @else
                                    Belum ada data petugas yang terdaftar.
                                @endif
                            </td>
                        </tr>
                    @endforelse

<<<<<<< HEAD
                            @endforeach

                            @if($petugas->hasMorePages())
                                <a href="{{ $petugas->nextPageUrl() }}"
                                   aria-label="Halaman berikutnya">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            @else
                                <span class="disabled">
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            @endif

                        </div>

                    </div>

                @endif

            </section>

            <div class="footer">
                Â© {{ date('Y') }} KosHaven. Sistem Manajemen Kos.
            </div>

=======
                </tbody>
            </table>
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        </div>

        {{-- PAGINATION --}}
        @if($petugas->total() > 0)
            <div class="staff-pagination">

                <div class="staff-pagination-info">
                    Menampilkan
                    {{ $petugas->firstItem() ?? 0 }}
                    sampai
                    {{ $petugas->lastItem() ?? 0 }}
                    dari
                    {{ $petugas->total() }}
                    petugas
                </div>

                {{ $petugas->onEachSide(1)->links() }}

            </div>
        @endif

    </section>

    <div class="staff-footer">
        © {{ date('Y') }} KosHaven. Sistem Manajemen Kos.
    </div>

</div>

{{-- MODAL TAMBAH DAN EDIT --}}
<div
    class="staff-modal-bg"
    id="staffModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="staffModalTitle"
>
    <div class="staff-modal">

        <div class="staff-modal-head">
            <h3 id="staffModalTitle">Tambah Petugas</h3>

            <button
                type="button"
                class="staff-modal-close"
                onclick="closeStaffModal()"
                aria-label="Tutup modal"
            >
                &times;
            </button>
        </div>

        <form
            id="staffForm"
            action="{{ route('admin.petugas.store') }}"
            method="POST"
        >
            @csrf

            <input
                type="hidden"
                name="_method"
                id="staffMethod"
                value="POST"
            >

            <input
                type="hidden"
                name="petugas_id"
                id="staffId"
                value="{{ old('petugas_id') }}"
            >

            {{-- NAMA --}}
            <div class="staff-field">
                <label for="staffName">
                    Nama Lengkap <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="staffName"
                    name="name"
                    class="staff-input @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap petugas"
                    minlength="3"
                    maxlength="255"
                    autocomplete="name"
                    required
                >

                @error('name')
                    <span class="staff-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="staff-field">
                <label for="staffEmail">
                    Email <span class="required">*</span>
                </label>

                <input
                    type="email"
                    id="staffEmail"
                    name="email"
                    class="staff-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    maxlength="255"
                    autocomplete="email"
                    required
                >

                @error('email')
                    <span class="staff-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- TELEPON --}}
            <div class="staff-field">
                <label for="staffPhone">
                    Nomor Telepon <span class="required">*</span>
                </label>

                <input
                    type="tel"
                    id="staffPhone"
                    name="phone"
                    class="staff-input @error('phone') is-invalid @enderror"
                    value="{{ old('phone') }}"
                    placeholder="08xxxxxxxxxx"
                    maxlength="20"
                    inputmode="tel"
                    autocomplete="tel"
                    required
                >

                @error('phone')
                    <span class="staff-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="staff-field">
                <label for="staffPassword">
                    Password <span id="passwordRequired" class="required">*</span>
                </label>

                <input
                    type="password"
                    id="staffPassword"
                    name="password"
                    class="staff-input @error('password') is-invalid @enderror"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                >

                <small id="passwordHelp">
                    Password wajib diisi untuk akun petugas baru.
                </small>

                @error('password')
                    <span class="staff-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="staff-field">
                <label for="staffPasswordConfirmation">
                    Konfirmasi Password
                    <span id="confirmationRequired" class="required">*</span>
                </label>

                <input
                    type="password"
                    id="staffPasswordConfirmation"
                    name="password_confirmation"
                    class="staff-input"
                    placeholder="Ulangi password"
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                >
            </div>

            <div class="staff-modal-buttons">

                <button
                    type="button"
                    class="staff-btn staff-btn-light"
                    onclick="closeStaffModal()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="staff-btn staff-btn-primary"
                    id="staffSubmitButton"
                >
                    <i class="bi bi-check-lg"></i>
                    Simpan Petugas
                </button>

            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ==========================================
    // KONFIGURASI
    // ==========================================

    const staffModal = document.getElementById('staffModal');
    const staffForm = document.getElementById('staffForm');

    const staffMethod = document.getElementById('staffMethod');
    const staffId = document.getElementById('staffId');

    const staffName = document.getElementById('staffName');
    const staffEmail = document.getElementById('staffEmail');
    const staffPhone = document.getElementById('staffPhone');

    const staffPassword = document.getElementById('staffPassword');
    const staffPasswordConfirmation =
        document.getElementById('staffPasswordConfirmation');

    const staffModalTitle = document.getElementById('staffModalTitle');
    const staffSubmitButton =
        document.getElementById('staffSubmitButton');

    const passwordHelp = document.getElementById('passwordHelp');
    const passwordRequired =
        document.getElementById('passwordRequired');

    const confirmationRequired =
        document.getElementById('confirmationRequired');

    const staffStoreUrl = @json(route('admin.petugas.store'));
    const staffUpdateBaseUrl = @json(url('/admin/petugas'));

    // ==========================================
    // MODAL
    // ==========================================

    function showStaffModal() {
        staffModal.classList.add('show');
        document.body.style.overflow = 'hidden';

        setTimeout(() => {
            staffName.focus();
        }, 100);
    }

    function closeStaffModal() {
        staffModal.classList.remove('show');
        document.body.style.overflow = '';
    }

    function resetStaffForm() {
        staffForm.reset();

        staffForm.action = staffStoreUrl;
        staffMethod.value = 'POST';
        staffId.value = '';

        staffName.value = '';
        staffEmail.value = '';
        staffPhone.value = '';

        staffPassword.value = '';
        staffPasswordConfirmation.value = '';

        staffPassword.required = true;
        staffPasswordConfirmation.required = true;

        staffPasswordConfirmation.setCustomValidity('');

        passwordRequired.style.display = 'inline';
        confirmationRequired.style.display = 'inline';

        passwordHelp.textContent =
            'Password wajib diisi untuk akun petugas baru.';

        staffSubmitButton.disabled = false;
        staffSubmitButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Petugas';
    }

    // ==========================================
    // TAMBAH PETUGAS
    // ==========================================

    function openAddModal() {
        resetStaffForm();

        staffModalTitle.textContent = 'Tambah Petugas';

        showStaffModal();
    }

    // ==========================================
    // EDIT PETUGAS
    // ==========================================

    function openEditModal(id, name, email, phone) {
        resetStaffForm();

        staffForm.action =
            staffUpdateBaseUrl + '/' + encodeURIComponent(id);

        staffMethod.value = 'PUT';
        staffId.value = id;

        staffName.value = name;
        staffEmail.value = email;
        staffPhone.value = phone;

        staffPassword.required = false;
        staffPasswordConfirmation.required = false;

        passwordRequired.style.display = 'none';
        confirmationRequired.style.display = 'none';

        passwordHelp.textContent =
            'Kosongkan password jika tidak ingin mengubah password lama.';

        staffModalTitle.textContent = 'Edit Data Petugas';

        staffSubmitButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Perubahan';

        showStaffModal();
    }

    // ==========================================
    // KONFIRMASI HAPUS
    // ==========================================

    function confirmDelete(name) {
        return confirm(
            'Apakah kamu yakin ingin menghapus akun petugas "' +
            name +
            '"? Tindakan ini tidak dapat dibatalkan.'
        );
    }

    // ==========================================
    // KLIK AREA LUAR MODAL
    // ==========================================

    staffModal.addEventListener('click', function(event) {
        if (event.target === staffModal) {
            closeStaffModal();
        }
    });

    // ==========================================
    // TOMBOL ESCAPE
    // ==========================================

    document.addEventListener('keydown', function(event) {
        if (
            event.key === 'Escape' &&
            staffModal.classList.contains('show')
        ) {
            closeStaffModal();
        }
    });

    // ==========================================
    // VALIDASI KONFIRMASI PASSWORD
    // ==========================================

    function checkPasswordConfirmation() {
        if (
            staffPasswordConfirmation.value !== '' &&
            staffPassword.value !== staffPasswordConfirmation.value
        ) {
            staffPasswordConfirmation.setCustomValidity(
                'Konfirmasi password tidak sama.'
            );
        } else {
            staffPasswordConfirmation.setCustomValidity('');
        }
    }

    staffPassword.addEventListener('input', checkPasswordConfirmation);

    staffPasswordConfirmation.addEventListener(
        'input',
        checkPasswordConfirmation
    );

    staffForm.addEventListener('submit', function(event) {
        checkPasswordConfirmation();

        if (!staffForm.checkValidity()) {
            event.preventDefault();
            staffForm.reportValidity();
            return;
        }

        staffSubmitButton.disabled = true;

        staffSubmitButton.innerHTML =
            '<i class="bi bi-hourglass-split"></i> Menyimpan...';
    });

    // ==========================================
    // BUKA KEMBALI MODAL JIKA VALIDASI GAGAL
    // ==========================================

    @if($errors->any())

        @if(old('_method') === 'PUT' && old('petugas_id'))

            staffForm.action =
                staffUpdateBaseUrl + '/' +
                encodeURIComponent(@json(old('petugas_id')));

            staffMethod.value = 'PUT';
            staffId.value = @json(old('petugas_id'));

            staffModalTitle.textContent = 'Edit Data Petugas';

            staffPassword.required = false;
            staffPasswordConfirmation.required = false;

            passwordRequired.style.display = 'none';
            confirmationRequired.style.display = 'none';

            passwordHelp.textContent =
                'Kosongkan password jika tidak ingin mengubah password lama.';

            staffSubmitButton.innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Perubahan';

        @else

            staffForm.action = staffStoreUrl;

            staffMethod.value = 'POST';
            staffId.value = '';

            staffModalTitle.textContent = 'Tambah Petugas';

            staffPassword.required = true;
            staffPasswordConfirmation.required = true;

            passwordRequired.style.display = 'inline';
            confirmationRequired.style.display = 'inline';

            passwordHelp.textContent =
                'Password wajib diisi untuk akun petugas baru.';

            staffSubmitButton.innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Petugas';

        @endif

        staffSubmitButton.disabled = false;

        showStaffModal();

    @endif
</script>
@endpush
