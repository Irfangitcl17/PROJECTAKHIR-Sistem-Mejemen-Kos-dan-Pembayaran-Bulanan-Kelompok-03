@extends('layouts.admin')

@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun dan hak akses pengguna KosHaven')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
:root {
    --bg: #F5F3EB;
    --bg-deep: #18372E;
    --surface: #FFFFFF;
    --surface-light: #EAF1EB;
    --surface-hover: #F0F4EF;
    --gold: #C69B62;
    --gold-light: #DDBB89;
    --silver: #75817A;
    --silver-light: #AAB4AC;
    --ivory: #FFFFFF;
    --text: #24332D;
    --muted: #75817A;
    --muted-dark: #89948D;
    --border: #E5E9E3;
    --green: #527665;
    --green-bg: #EAF1EB;
    --yellow: #B88A45;
    --yellow-bg: #F8F0E2;
    --blue: #6485A0;
    --blue-bg: #EAF1F6;
    --red: #B96F6F;
    --red-bg: #F8EDED;
    --shadow: 0 12px 30px rgba(36,72,61,.08);
    --radius: 14px;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: auto;
}

body,
button,
input,
select {
    font-family: 'DM Sans', sans-serif;
}

body {
    background: var(--kh-cream, #F5F3EB) !important;
    color: var(--kh-ink, #24332D) !important;
    overflow-x: hidden;
}

button,
a {
    -webkit-tap-highlight-color: transparent;
}

button:focus-visible,
a:focus-visible,
input:focus-visible,
select:focus-visible {
    outline: 2px solid var(--gold);
    outline-offset: 3px;
}

/* Integrasi layout admin bersama */
.sidebar,
.topbar,
.main,
.overlay-backdrop,
.menu-toggle,
.admin-info,
.breadcrumb {
    display: none !important;
}

.main {
    margin: 0 !important;
    padding: 0 !important;
}

/* Halaman pengguna */
.pengguna-page {
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 0;
}

/* Welcome */
.welcome {
    margin-bottom: 25px;
    padding: 25px 27px;
    border: 1px solid rgba(198, 164, 119, .2);
    border-radius: var(--radius);
    background:
        radial-gradient(ellipse at 95% 0%, rgba(198, 164, 119, .13), transparent 42%),
        linear-gradient(115deg, #24483D, #18372E);
    position: relative;
    overflow: hidden;
}

.welcome::after {
    content: '';
    position: absolute;
    right: 35px;
    top: -45px;
    width: 150px;
    height: 150px;
    border: 1px solid rgba(198, 164, 119, .2);
    border-radius: 50%;
    box-shadow:
        0 0 0 18px rgba(198, 164, 119, .04),
        0 0 0 38px rgba(198, 164, 119, .025);
    pointer-events: none;
}

.welcome h2 {
    font-family: 'Playfair Display', serif;
    color: #FFFFFF;
    font-size: 23px;
    margin-bottom: 7px;
    position: relative;
    z-index: 1;
}

.welcome p {
    color: #D2DED5;
    font-size: 13px;
    line-height: 1.7;
    max-width: 650px;
    position: relative;
    z-index: 1;
}

/* Alert */
.alert {
    padding: 14px 17px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 12px;
    line-height: 1.7;
}

.alert-success {
    background: var(--green-bg);
    border: 1px solid rgba(82, 118, 101, .2);
    color: #315E45;
}

.alert-danger {
    background: var(--red-bg);
    border: 1px solid rgba(185, 111, 111, .2);
    color: #984B4B;
}

.alert ul {
    padding-left: 18px;
    margin-top: 5px;
}

/* Statistik */
.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.stat-card {
    background: #FFFFFF;
    border: 1px solid var(--border);
    border-radius: 13px;
    padding: 20px;
    box-shadow: var(--shadow);
    min-width: 0;
    transition: border-color .16s ease, transform .16s ease;
}

.stat-card:hover {
    border-color: rgba(198, 164, 119, .55);
    transform: translateY(-2px);
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 17px;
}

.stat-label {
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
}

.stat-icon {
    width: 37px;
    height: 37px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 17px;
    flex-shrink: 0;
}

.stat-icon.green {
    background: var(--green-bg);
    color: var(--green);
}

.stat-icon.gold {
    background: var(--yellow-bg);
    color: var(--yellow);
}

.stat-number {
    color: #203D38;
    font-size: 28px;
    font-weight: 800;
    overflow-wrap: anywhere;
    letter-spacing: -.5px;
}

.stat-description {
    color: var(--muted-dark);
    font-size: 11px;
    margin-top: 5px;
}

/* Konten */
.content-card {
    background: #FFFFFF;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    min-width: 0;
}

.card-heading {
    padding: 22px 23px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid var(--border);
}

.card-heading h3 {
    color: #203D38;
    font-size: 16px;
    font-weight: 800;
}

.card-heading p {
    font-size: 11px;
    color: var(--muted-dark);
    margin-top: 5px;
}

.btn-primary {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 11px 16px;
    border: 1px solid #203D38;
    border-radius: 8px;
    background: #203D38;
    color: #FFFFFF;
    cursor: pointer;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    transition: filter .16s ease, box-shadow .16s ease;
    white-space: nowrap;
}

.btn-primary:hover {
    background: #31574F;
    box-shadow: 0 5px 14px rgba(32, 61, 56, .16);
}

.btn-primary:disabled {
    cursor: not-allowed;
    opacity: .6;
    box-shadow: none;
}

/* Toolbar */
.toolbar {
    display: flex;
    gap: 12px;
    padding: 18px 23px;
    flex-wrap: wrap;
}

.search-box {
    position: relative;
    flex: 1;
    min-width: 200px;
}

.search-box i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted-dark);
}

.search-box input {
    width: 100%;
    height: 42px;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 0 13px 0 38px;
    outline: none;
    font-size: 12px;
    color: var(--text);
    background: #FFFFFF;
    transition: border-color .16s ease, box-shadow .16s ease;
}

.search-box input::placeholder,
.form-group input::placeholder {
    color: #89948D;
}

.search-box input:focus,
.toolbar select:focus,
.form-group input:focus,
.form-group select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(198, 164, 119, .13);
}

.toolbar select {
    height: 42px;
    min-width: 150px;
    padding: 0 12px;
    border: 1px solid var(--border);
    border-radius: 8px;
    color: var(--text);
    background: #FFFFFF;
    outline: none;
    font-size: 12px;
    color-scheme: light;
}

.toolbar select option,
.form-group select option {
    background: #FFFFFF;
    color: var(--text);
}

.btn-filter {
    min-height: 42px;
    border: 1px solid var(--border);
    background: #F5F7F4;
    border-radius: 8px;
    padding: 0 15px;
    color: #31574F;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
    transition: background .16s ease, border-color .16s ease, color .16s ease;
}

.btn-filter:hover {
    background: #EAF1EB;
    border-color: rgba(198, 164, 119, .5);
    color: #203D38;
}

/* Tabel */
.table-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}

thead {
    background: #EEF3EE;
}

th {
    color: #31574F;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .7px;
    text-align: left;
    padding: 15px 17px;
    white-space: nowrap;
}

td {
    padding: 15px 17px;
    border-top: 1px solid var(--border);
    font-size: 12px;
    vertical-align: middle;
    color: #46574E;
}

tbody tr {
    transition: background .14s ease;
}

tbody tr:hover {
    background: #F7F9F6;
}

.user-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 180px;
}

.user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #EAF1EB;
    border: 1px solid #DCE8DD;
    color: #31574F;
    font-weight: 800;
    flex-shrink: 0;
}

.user-name {
    font-weight: 700;
    color: #24332D;
}

.user-email {
    color: var(--muted-dark);
    font-size: 10px;
    margin-top: 4px;
}

.role-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.role-owner {
    background: var(--yellow-bg);
    color: #946B2E;
    border: 1px solid rgba(184, 138, 69, .2);
}

.role-petugas {
    background: var(--blue-bg);
    color: #52718C;
    border: 1px solid rgba(100, 133, 160, .2);
}

.role-user {
    background: var(--green-bg);
    color: #426B52;
    border: 1px solid rgba(82, 118, 101, .2);
}

.master-badge {
    display: inline-block;
    margin-top: 5px;
    padding: 5px 9px;
    border-radius: 20px;
    background: #F8F0E2;
    border: 1px solid rgba(198, 164, 119, .35);
    color: #946B2E;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.protected-text {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: var(--muted-dark);
    font-size: 10px;
    white-space: nowrap;
}

.action-group {
    display: flex;
    gap: 7px;
    align-items: center;
}

.action-btn {
    width: 32px;
    height: 32px;
    border: 1px solid transparent;
    border-radius: 7px;
    cursor: pointer;
    display: grid;
    place-items: center;
    font-size: 14px;
    transition: background .15s ease, border-color .15s ease;
}

.edit-btn {
    background: var(--blue-bg);
    color: var(--blue);
    border-color: rgba(100, 133, 160, .12);
}

.edit-btn:hover {
    background: #DCEAF4;
}

.delete-btn {
    background: var(--red-bg);
    color: var(--red);
    border-color: rgba(185, 111, 111, .12);
}

.delete-btn:hover {
    background: #F4DDDD;
}

.empty-state {
    padding: 48px 20px;
    text-align: center;
    color: var(--muted);
}

.empty-state i {
    display: block;
    font-size: 38px;
    margin-bottom: 13px;
    color: #AAB4AC;
}

.empty-state strong {
    color: #31574F;
}

.pagination-wrap {
    padding: 17px 23px;
    border-top: 1px solid var(--border);
    overflow-x: auto;
}

.pagination-wrap nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.pagination-wrap p {
    color: var(--muted-dark);
    font-size: 11px;
}

.pagination-wrap nav > div:last-child {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.pagination-wrap a,
.pagination-wrap span[aria-current="page"] span,
.pagination-wrap span[aria-disabled="true"] span {
    display: inline-block;
    padding: 7px 11px;
    border: 1px solid var(--border);
    border-radius: 6px;
    color: #52645A;
    text-decoration: none;
    font-size: 11px;
    background: #FFFFFF;
}

.pagination-wrap a:hover {
    border-color: var(--gold);
    color: #31574F;
}

.pagination-wrap span[aria-current="page"] span {
    background: #203D38;
    color: #FFFFFF;
    border-color: #203D38;
}

.pagination-wrap span[aria-disabled="true"] span {
    color: #AAB4AC;
}

/* Modal */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(14, 25, 20, .65);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
    z-index: 2000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    overflow-y: auto;
}

.modal-overlay.show {
    display: flex;
    animation: overlayIn .16s ease-out;
}

@keyframes overlayIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal {
    background: #FFFFFF;
    width: 100%;
    max-width: 510px;
    border: 1px solid #E5E9E3;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0, 0, 0, .22);
    margin: auto;
    max-height: calc(100vh - 36px);
    max-height: calc(100dvh - 36px);
    overflow-y: auto;
    animation: modalIn .17s ease-out;
}

@keyframes modalIn {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}

.modal-header {
    padding: 20px 23px;
    background: #F5F7F3;
    border-bottom: 1px solid var(--border);
    color: #203D38;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    position: sticky;
    top: 0;
    z-index: 1;
}

.modal-header h3 {
    font-family: 'Playfair Display', serif;
    font-size: 19px;
}

.modal-close {
    width: 33px;
    height: 33px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: #FFFFFF;
    color: #75817A;
    font-size: 17px;
    cursor: pointer;
    display: grid;
    place-items: center;
    transition: background .15s ease, color .15s ease;
}

.modal-close:hover {
    background: var(--red-bg);
    color: var(--red);
}

.modal-body {
    padding: 23px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group {
    margin-bottom: 16px;
    min-width: 0;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 8px;
    color: #52645A;
}

.form-group input,
.form-group select {
    width: 100%;
    height: 43px;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 0 12px;
    outline: none;
    font-size: 12px;
    color: #24332D;
    background: #FFFFFF;
    min-width: 0;
    color-scheme: light;
    transition: border-color .16s ease, box-shadow .16s ease;
}

.form-help {
    color: var(--muted-dark);
    font-size: 10px;
    margin-top: 7px;
    line-height: 1.6;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    padding-top: 8px;
    flex-wrap: wrap;
}

.btn-cancel {
    border: 1px solid var(--border);
    background: #F5F7F4;
    color: #52645A;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    transition: background .15s ease;
}

.btn-cancel:hover {
    background: #EAF1EB;
}

.overlay-backdrop {
    display: none;
}

/* Responsive */
@media (max-width: 1100px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 850px) {
    .pengguna-page {
        width: 100%;
    }
}

@media (max-width: 600px) {
    .welcome {
        padding: 20px;
        margin-bottom: 18px;
    }

    .welcome h2 {
        font-size: 20px;
    }

    .welcome p {
        font-size: 12px;
    }

    .stats {
        gap: 10px;
        margin-bottom: 18px;
    }

    .stat-card {
        padding: 15px;
    }

    .stat-number {
        font-size: 24px;
    }

    .card-heading {
        align-items: flex-start;
        padding: 17px;
    }

    .card-heading h3 {
        font-size: 14px;
    }

    .card-heading p {
        max-width: 230px;
        line-height: 1.5;
    }

    .card-heading .btn-primary {
        padding: 10px;
        font-size: 0;
        min-width: 39px;
        min-height: 39px;
    }

    .card-heading .btn-primary i {
        font-size: 15px;
    }

    .toolbar {
        padding: 14px 16px;
        gap: 9px;
    }

    .search-box {
        flex-basis: 100%;
        min-width: 100%;
    }

    .toolbar select {
        flex: 1;
        min-width: 0;
    }

    .btn-filter {
        padding: 0 11px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .form-group.full {
        grid-column: auto;
    }

    .modal-body {
        padding: 18px;
    }

    .modal-header {
        padding: 17px 18px;
    }

    .pagination-wrap {
        padding: 15px;
    }
}

@media (max-width: 400px) {
    .stats {
        grid-template-columns: 1fr 1fr;
    }

    .stat-label {
        font-size: 10px;
    }

    .stat-number {
        font-size: 21px;
    }

    .stat-icon {
        width: 31px;
        height: 31px;
    }

    .card-heading {
        gap: 8px;
    }

    .card-heading p {
        font-size: 10px;
    }

    .welcome::after {
        right: -65px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
@endpush

@section('content')

@php
    $admin = auth()->user();

    $isOwnerMaster = $admin
        && $admin->role === 'owner'
        && (bool) $admin->is_master;

    $roleLabels = [
        'owner' => 'Owner',
        'petugas' => 'Petugas',
        'user' => 'Penghuni',
    ];
@endphp

<div class="pengguna-page">

    <!-- WELCOME -->
    <section class="welcome" data-scroll-reveal>
        <h2>Kelola Akun Pengguna</h2>
        <p>
            Kelola akun Owner, Petugas, dan Penghuni yang terdaftar
            dalam sistem manajemen KosHaven.
        </p>
    </section>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Data belum dapat disimpan:</strong>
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
                <span class="stat-label">Total Akun</span>
                <span class="stat-icon green">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <div class="stat-number">
                {{ number_format($ringkasan['total']) }}
            </div>
            <div class="stat-description">Seluruh akun terdaftar</div>
        </div>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <span class="stat-label">Owner</span>
                <span class="stat-icon gold">
                    <i class="bi bi-shield-lock-fill"></i>
                </span>
            </div>
            <div class="stat-number">
                {{ number_format($ringkasan['owner']) }}
            </div>
            <div class="stat-description">Akun dengan role Owner</div>
        </div>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <span class="stat-label">Petugas</span>
                <span class="stat-icon green">
                    <i class="bi bi-person-badge-fill"></i>
                </span>
            </div>
            <div class="stat-number">
                {{ number_format($ringkasan['petugas']) }}
            </div>
            <div class="stat-description">Akun dengan role Petugas</div>
        </div>

        <div class="stat-card" data-motion-card>
            <div class="stat-top">
                <span class="stat-label">Penghuni</span>
                <span class="stat-icon gold">
                    <i class="bi bi-house-check-fill"></i>
                </span>
            </div>
            <div class="stat-number">
                {{ number_format($ringkasan['user']) }}
            </div>
            <div class="stat-description">Akun dengan role Penghuni</div>
        </div>

    </section>

    <!-- DAFTAR PENGGUNA -->
    <section class="content-card" data-scroll-reveal>

        <div class="card-heading">
            <div>
                <h3>Daftar Akun Pengguna</h3>
                <p>Data akun yang tersimpan di database KosHaven.</p>
            </div>

            <button
                type="button"
                class="btn-primary"
                onclick="openAddModal()"
            >
                <i class="bi bi-plus-lg"></i>
                Tambah Pengguna
            </button>
        </div>

        <!-- SEARCH DAN FILTER -->
        <form
            action="{{ route('admin.pengguna.index') }}"
            method="GET"
            class="toolbar"
        >

            <div class="search-box">
                <i class="bi bi-search"></i>

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, atau nomor HP..."
                    aria-label="Cari pengguna"
                >
            </div>

            <select name="role" aria-label="Filter role">
                <option value="">Semua Role</option>

                <option
                    value="owner"
                    {{ request('role') === 'owner' ? 'selected' : '' }}
                >
                    Owner
                </option>

                <option
                    value="petugas"
                    {{ request('role') === 'petugas' ? 'selected' : '' }}
                >
                    Petugas
                </option>

                <option
                    value="user"
                    {{ request('role') === 'user' ? 'selected' : '' }}
                >
                    Penghuni
                </option>
            </select>

            <button type="submit" class="btn-filter">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            @if(request()->filled('search') || request()->filled('role'))
                <a
                    href="{{ route('admin.pengguna.index') }}"
                    class="btn-filter"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            @endif

        </form>

        <!-- TABEL PENGGUNA -->
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA PENGGUNA</th>
                        <th>EMAIL</th>
                        <th>NOMOR HP</th>
                        <th>ROLE</th>
                        <th>TERDAFTAR</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengguna as $index => $user)

                        @php
                            $isOwnerMasterAccount = $user->role === 'owner'
                                && (bool) $user->is_master;

                            $isPetugasMasterAccount = $user->role === 'petugas'
                                && (bool) $user->is_master;

                            $canManageUser = !$isOwnerMasterAccount
                                && (!$isPetugasMasterAccount || $isOwnerMaster)
                                && ($user->role !== 'owner' || $isOwnerMaster);
                        @endphp

                        <tr>
                            <td>
                                {{ $pengguna->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="user-name">
                                            {{ $user->name }}
                                        </div>

                                        <div class="user-email">
                                            ID Akun: #{{ $user->id }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>{{ $user->phone ?: '-' }}</td>

                            <td>
                                <span class="role-badge role-{{ $user->role }}">
                                    {{ $roleLabels[$user->role] ?? ucfirst($user->role) }}
                                </span>

                                @if($user->is_master)
                                    <div class="master-badge">
                                        <i class="bi bi-shield-fill-check"></i>
                                        AKUN MASTER
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at
                                    ? $user->created_at->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <!-- AKSI PENGELOLAAN AKUN -->
                            <td>
                                <div class="action-group">

                                    @if($canManageUser)

                                        <button
                                            type="button"
                                            class="action-btn edit-btn"
                                            title="Edit akun"
                                            aria-label="Edit akun {{ $user->name }}"
                                            onclick="openEditModal(this)"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-phone="{{ $user->phone }}"
                                            data-role="{{ $user->role }}"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form
                                            action="{{ route('admin.pengguna.destroy', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-btn delete-btn"
                                                title="Hapus akun"
                                                aria-label="Hapus akun {{ $user->name }}"
                                            >
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>

                                    @else

                                        <span class="protected-text">
                                            <i class="bi bi-lock-fill"></i>

                                            @if($isOwnerMasterAccount)
                                                Owner Master Dilindungi
                                            @elseif($isPetugasMasterAccount)
                                                Khusus Owner Master
                                            @else
                                                Dilindungi
                                            @endif
                                        </span>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-person-x"></i>

                                    <strong>
                                        Data pengguna tidak ditemukan
                                    </strong>

                                    <p style="margin-top:6px;font-size:11px;">
                                        Coba ubah kata kunci pencarian atau filter role.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($pengguna->hasPages())
            <div class="pagination-wrap">
                {{ $pengguna->links() }}
            </div>
        @endif

    </section>

</div>

<!-- MODAL TAMBAH / EDIT PENGGUNA -->
<div class="modal-overlay" id="userModal">

    <div
        class="modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
    >

        <div class="modal-header">
            <h3 id="modalTitle">Tambah Pengguna</h3>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal()"
                aria-label="Tutup"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            id="userForm"
            action="{{ route('admin.pengguna.store') }}"
            method="POST"
        >
            @csrf

            <div id="methodField"></div>

            <input
                type="hidden"
                name="user_id"
                id="editUserId"
                value="{{ old('user_id') }}"
            >

            <div class="modal-body">

                <div class="form-group">
                    <label for="name">Nama Lengkap *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        minlength="3"
                        maxlength="100"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email *</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="255"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="phone">Nomor HP</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            maxlength="20"
                            value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            inputmode="tel"
                        >
                    </div>

                    <div class="form-group">
                        <label for="role">Role Pengguna *</label>

                        <select name="role" id="role" required>
                            <option value="">Pilih Role</option>

                            @if($isOwnerMaster)
                                <option
                                    value="owner"
                                    {{ old('role') === 'owner' ? 'selected' : '' }}
                                >
                                    Owner
                                </option>
                            @endif

                            <option
                                value="petugas"
                                {{ old('role') === 'petugas' ? 'selected' : '' }}
                            >
                                Petugas
                            </option>

                            <option
                                value="user"
                                {{ old('role') === 'user' ? 'selected' : '' }}
                            >
                                Penghuni
                            </option>
                        </select>

                        @if($isOwnerMaster)
                            <div class="form-help">
                                Kamu memiliki akses Owner Master dan dapat
                                menambahkan akun Owner baru.
                            </div>
                        @else
                            <div class="form-help">
                                Akun Owner baru hanya dapat dibuat oleh Owner Master.
                            </div>
                        @endif
                    </div>

                </div>

                <div class="form-group">
                    <label for="password">
                        Password <span id="passwordRequired">*</span>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="8"
                        maxlength="72"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                    >

                    <div class="form-help" id="passwordHelp">
                        Password wajib diisi untuk akun baru.
                    </div>
                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-cancel"
                        onclick="closeModal()"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn-primary"
                        id="submitButton"
                    >
                        <i class="bi bi-check-lg"></i>
                        Simpan Pengguna
                    </button>

                </div>

            </div>
        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
    const modal = document.getElementById('userModal');
    const userForm = document.getElementById('userForm');
    const methodField = document.getElementById('methodField');
    const editUserId = document.getElementById('editUserId');

    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const roleInput = document.getElementById('role');
    const passwordInput = document.getElementById('password');

    const modalTitle = document.getElementById('modalTitle');
    const submitButton = document.getElementById('submitButton');
    const passwordRequired = document.getElementById('passwordRequired');
    const passwordHelp = document.getElementById('passwordHelp');

    const sidebar = document.querySelector('.sidebar');

    const storeUrl = @json(route('admin.pengguna.store'));
    const penggunaBaseUrl = @json(url('/admin/pengguna'));

    function openAddModal() {
        userForm.reset();

        userForm.action = storeUrl;
        methodField.innerHTML = '';
        editUserId.value = '';

        modalTitle.textContent = 'Tambah Pengguna';

        submitButton.disabled = false;
        submitButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Pengguna';

        passwordInput.required = true;
        passwordInput.value = '';

        passwordRequired.style.display = 'inline';

        passwordHelp.textContent =
            'Password wajib diisi untuk akun baru.';

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';

        setTimeout(() => nameInput.focus(), 80);
    }

    function openEditModal(button) {
        const id = button.dataset.id;

        if (!id) {
            alert('ID pengguna tidak ditemukan.');
            return;
        }

        userForm.reset();

        userForm.action =
            penggunaBaseUrl + '/' + encodeURIComponent(id);

        methodField.innerHTML =
            '<input type="hidden" name="_method" value="PUT">';

        editUserId.value = id;

        nameInput.value = button.dataset.name || '';
        emailInput.value = button.dataset.email || '';
        phoneInput.value = button.dataset.phone || '';
        roleInput.value = button.dataset.role || '';

        passwordInput.value = '';
        passwordInput.required = false;

        passwordRequired.style.display = 'none';

        passwordHelp.textContent =
            'Kosongkan password jika tidak ingin menggantinya.';

        modalTitle.textContent = 'Edit Pengguna';

        submitButton.disabled = false;
        submitButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Perubahan';

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';

        setTimeout(() => nameInput.focus(), 80);
    }

    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    // Tutup modal ketika area luar modal diklik.
    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Tutup modal dengan tombol Escape.
    document.addEventListener('keydown', function(event) {
        if (
            event.key === 'Escape' &&
            modal.classList.contains('show')
        ) {
            closeModal();
        }

        if (
            event.key === 'Escape' &&
            sidebar &&
            sidebar.classList.contains('open') &&
            window.innerWidth <= 850
        ) {
            if (typeof closeSidebar === 'function') {
                closeSidebar();
            } else {
                sidebar.classList.remove('open');

                const backdrop = document.querySelector('.overlay-backdrop');

                if (backdrop) {
                    backdrop.classList.remove('show');
                }
            }
        }
    });

    // Cegah pengiriman form berulang kali.
    userForm.addEventListener('submit', function(event) {
        if (!userForm.checkValidity()) {
            event.preventDefault();
            userForm.reportValidity();
            return;
        }

        submitButton.disabled = true;

        submitButton.innerHTML =
            '<i class="bi bi-hourglass-split"></i> Menyimpan...';
    });

    // Buka kembali modal apabila validasi server gagal.
    @if($errors->any())

        @if(old('_method') === 'PUT' && old('user_id'))

            userForm.action =
                penggunaBaseUrl + '/' +
                encodeURIComponent(@json(old('user_id')));

            methodField.innerHTML =
                '<input type="hidden" name="_method" value="PUT">';

            editUserId.value = @json(old('user_id'));

            modalTitle.textContent = 'Edit Pengguna';

            passwordInput.required = false;
            passwordRequired.style.display = 'none';

            passwordHelp.textContent =
                'Kosongkan password jika tidak ingin menggantinya.';

            submitButton.innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Perubahan';

        @else

            userForm.action = storeUrl;
            methodField.innerHTML = '';
            editUserId.value = '';

            modalTitle.textContent = 'Tambah Pengguna';

            passwordInput.required = true;
            passwordRequired.style.display = 'inline';

            passwordHelp.textContent =
                'Password wajib diisi untuk akun baru.';

            submitButton.innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Pengguna';

        @endif

        submitButton.disabled = false;

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';

        setTimeout(() => nameInput.focus(), 80);

    @endif
</script>
@endpush
