<<<<<<< HEAD
﻿<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#191D22">
    <title>Profil Admin - KosHaven</title>
=======
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

@extends('layouts.admin')

@section('page-title', 'Profil Admin')
@section('page-subtitle', 'Pengaturan informasi akun administrator')

@php
    $authUser = auth()->user();

    $serverProfile = [
        'id' => $authUser?->id ?? 0,
        'fullName' => $profileData['fullName'] ?? $profileData['name'] ?? $authUser?->name ?? 'Admin KosHaven',
        'email' => $profileData['email'] ?? $authUser?->email ?? '',
        'phone' => $profileData['phone'] ?? $authUser?->phone ?? '',
        'address' => $profileData['address'] ?? $authUser?->address ?? '',
    ];
@endphp

@push('styles')
<style>
    :root {
        --profile-green: #24483D;
        --profile-green-dark: #18372E;
        --profile-green-soft: #527665;
        --profile-green-pale: #EAF1EB;
        --profile-cream: #F5F3EB;
        --profile-gold: #C69B62;
        --profile-white: #FFFFFF;
        --profile-ink: #24332D;
        --profile-muted: #75817A;
        --profile-line: #E5E9E3;
        --profile-danger: #B85C5C;
        --profile-success: #3E8060;
    }

    .profile-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        color: var(--profile-ink);
    }

    .profile-page,
    .profile-page * {
        box-sizing: border-box;
    }

    .profile-page button,
    .profile-page input,
    .profile-page textarea {
        font-family: inherit;
    }

    .profile-heading {
        margin-bottom: 24px;
    }

    .profile-heading h1 {
        margin: 0;
        color: var(--profile-green-dark);
        font-size: 27px;
        font-weight: 700;
    }

    .profile-heading p {
        margin: 7px 0 0;
        color: var(--profile-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    /* PROFILE HEADER */
    .profile-hero {
        position: relative;
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 28px;
        margin-bottom: 24px;
        overflow: hidden;
        color: white;
        background:
            radial-gradient(circle at 90% 10%, rgba(198,155,98,.22), transparent 30%),
            linear-gradient(120deg, #31574B, #18372E);
        border: 1px solid rgba(198,155,98,.3);
        border-radius: 15px;
    }

    .profile-hero::before,
    .profile-hero::after {
        position: absolute;
        content: "";
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 50%;
        pointer-events: none;
    }

    .profile-hero::before {
        width: 200px;
        height: 200px;
        right: -35px;
        top: -90px;
    }

    .profile-hero::after {
        width: 130px;
        height: 130px;
        right: 100px;
        bottom: -95px;
    }

    .profile-hero-avatar {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 82px;
        height: 82px;
        color: var(--profile-green-dark);
        background: linear-gradient(135deg, #E8D2AD, #C69B62);
        border: 4px solid rgba(255,255,255,.2);
        border-radius: 50%;
        font-size: 30px;
        font-weight: 800;
    }

    .profile-hero-info {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .profile-hero-info h2 {
        margin: 0 0 6px;
        color: white;
        font-size: 23px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .profile-hero-info p {
        margin: 0;
        color: rgba(255,255,255,.75);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .profile-role {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        padding: 6px 12px;
        color: #F0D6AE;
        background: rgba(198,155,98,.16);
        border: 1px solid rgba(198,155,98,.3);
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .6px;
    }

    /* GRID */
    .profile-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(270px, 1fr);
        align-items: start;
        gap: 22px;
    }

    .profile-column {
        min-width: 0;
    }

    .profile-panel {
        min-width: 0;
        padding: 24px;
        margin-bottom: 22px;
        background: var(--profile-white);
        border: 1px solid var(--profile-line);
        border-radius: 13px;
        box-shadow: 0 5px 20px rgba(36,72,61,.045);
    }

    .profile-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--profile-line);
    }

    .profile-panel-heading h3 {
        margin: 0;
        color: var(--profile-green-dark);
        font-size: 17px;
        font-weight: 700;
    }

    .profile-panel-heading > i {
        color: var(--profile-gold);
        font-size: 21px;
    }

    /* FORM */
    .profile-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 17px;
    }

    .profile-form-group {
        min-width: 0;
        margin-bottom: 18px;
    }

    .profile-form-group.full {
        grid-column: 1 / -1;
    }

    .profile-form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--profile-ink);
        font-size: 12px;
        font-weight: 700;
    }

    .profile-form-group input,
    .profile-form-group textarea {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 12px 13px;
        color: var(--profile-ink);
        background: #FCFDFB;
        border: 1px solid #DDE5DD;
        border-radius: 8px;
        outline: none;
        font-size: 12px;
        transition: .2s ease;
    }

    .profile-form-group input {
        min-height: 43px;
    }

    .profile-form-group textarea {
        min-height: 90px;
        resize: vertical;
        line-height: 1.6;
    }

    .profile-form-group input:focus,
    .profile-form-group textarea:focus {
        background: white;
        border-color: var(--profile-green-soft);
        box-shadow: 0 0 0 3px rgba(82,118,101,.1);
    }

    .profile-form-group input:disabled {
        color: var(--profile-muted);
        background: #F0F2EF;
        cursor: not-allowed;
    }

    .profile-form-group input::placeholder,
    .profile-form-group textarea::placeholder {
        color: #A0AAA2;
    }

    .profile-hint {
        display: block;
        margin-top: 6px;
        color: var(--profile-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .profile-error {
        display: none;
        margin-top: 6px;
        color: var(--profile-danger);
        font-size: 11px;
    }

    .profile-error.show {
        display: block;
    }

    .profile-form-group.has-error input,
    .profile-form-group.has-error textarea {
        border-color: var(--profile-danger);
    }

    /* BUTTON */
    .profile-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 11px 18px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .profile-btn:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .profile-btn-primary {
        color: white;
        background: var(--profile-green);
    }

    .profile-btn-primary:hover:not(:disabled) {
        background: var(--profile-green-dark);
        transform: translateY(-1px);
    }

    .profile-btn-light {
        color: var(--profile-green);
        background: #F1F4F0;
        border-color: #E1E8E0;
    }

    .profile-btn-light:hover:not(:disabled) {
        background: #E7EEE7;
    }

    .profile-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 5px;
    }

    /* PASSWORD */
    .profile-password-field {
        position: relative;
    }

    .profile-password-field input {
        padding-right: 45px;
    }

    .profile-toggle-password {
        position: absolute;
        top: 50%;
        right: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        color: var(--profile-muted);
        background: transparent;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transform: translateY(-50%);
    }

    .profile-toggle-password:hover {
        color: var(--profile-green);
        background: var(--profile-green-pale);
    }

    /* ACCOUNT INFORMATION */
    .profile-info-list {
        display: flex;
        flex-direction: column;
    }

    .profile-info-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px 0;
        border-bottom: 1px solid var(--profile-line);
    }

    .profile-info-item:first-child {
        padding-top: 0;
    }

    .profile-info-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .profile-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 39px;
        height: 39px;
        color: var(--profile-green);
        background: var(--profile-green-pale);
        border: 1px solid #DCE9DE;
        border-radius: 10px;
        font-size: 17px;
    }

    .profile-info-text {
        min-width: 0;
    }

    .profile-info-text strong {
        display: block;
        margin-bottom: 5px;
        color: var(--profile-ink);
        font-size: 12px;
    }

    .profile-info-text small {
        display: block;
        color: var(--profile-muted);
        font-size: 11px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .profile-status-active {
        color: var(--profile-success) !important;
        font-weight: 700;
    }

    /* SECURITY NOTE */
    .profile-security-note {
        padding: 16px;
        color: #65746A;
        background: #F0F5EF;
        border: 1px solid #DFEADF;
        border-radius: 10px;
        font-size: 11px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .profile-security-note > i {
        margin-right: 5px;
        color: var(--profile-green-soft);
    }

    .profile-security-note strong {
        color: var(--profile-green-dark);
    }

    .profile-footer {
        padding: 18px 0 5px;
        color: var(--profile-muted);
        font-size: 11px;
        line-height: 1.6;
        text-align: center;
    }

    @media (max-width: 1100px) {
        .profile-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .profile-column:last-child {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .profile-column:last-child .profile-panel {
            margin-bottom: 0;
        }
    }

    @media (max-width: 700px) {
        .profile-column:last-child {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .profile-column:last-child .profile-panel {
            margin-bottom: 18px;
        }

        .profile-panel {
            padding: 20px;
        }

        .profile-hero {
            padding: 22px;
        }
    }

    @media (max-width: 550px) {
        .profile-heading h1 {
            font-size: 23px;
        }

        .profile-heading p {
            font-size: 12px;
        }

        .profile-hero {
            gap: 14px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .profile-hero-avatar {
            width: 62px;
            height: 62px;
            font-size: 23px;
        }

        .profile-hero-info h2 {
            font-size: 18px;
        }

        .profile-hero-info p {
            font-size: 11px;
        }

        .profile-role {
            padding: 5px 9px;
            font-size: 9px;
        }

        .profile-panel {
            padding: 17px;
            margin-bottom: 17px;
        }

        .profile-panel-heading {
            margin-bottom: 18px;
        }

        .profile-panel-heading h3 {
            font-size: 16px;
        }

        .profile-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .profile-form-group.full {
            grid-column: auto;
        }

        .profile-form-actions {
            flex-direction: column-reverse;
        }

        .profile-form-actions .profile-btn {
            width: 100%;
        }
    }

    @media (max-width: 360px) {
        .profile-hero {
            gap: 11px;
            padding: 15px;
        }

        .profile-hero-avatar {
            width: 54px;
            height: 54px;
            font-size: 20px;
        }

        .profile-hero-info h2 {
            font-size: 16px;
        }

        .profile-panel {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="profile-page">

    <section class="profile-heading">
        <h1>Profil Administrator</h1>
        <p>
            Kelola informasi pribadi dan keamanan akun administrator KosHaven.
        </p>
    </section>

<<<<<<< HEAD
            .topbar {
                padding-left: 27px;
                padding-right: 27px;
            }

            .profile-grid {
                grid-template-columns: minmax(0, 1.3fr) minmax(260px, 1fr);
                gap: 17px;
            }

            .panel {
                padding: 20px;
            }
        }

        @media (max-width: 1050px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }

            .profile-column:last-child {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 17px;
                align-items: start;
            }

            .profile-column:last-child .panel {
                margin-bottom: 0;
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: 8px 0 25px rgba(0,0,0,.35);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.62);
                z-index: 1000;
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: inline-flex;
            }

            .topbar {
                padding-left: 22px;
                padding-right: 22px;
            }

            .content {
                padding: 27px 22px;
            }
        }

        @media (max-width: 650px) {
            .profile-column:last-child {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .profile-column:last-child .panel {
                margin-bottom: 20px;
            }

            .profile-header {
                padding: 22px;
            }

            .profile-avatar {
                width: 72px;
                height: 72px;
                font-size: 27px;
            }

            .profile-header h2 {
                font-size: 20px;
            }
        }

        @media (max-width: 550px) {
            .topbar {
                min-height: 68px;
                padding: 10px 15px;
            }

            .topbar-left {
                gap: 10px;
            }

            .topbar h2 {
                font-size: 17px;
            }

            .topbar p {
                display: none;
            }

            .content {
                padding: 23px 15px;
            }

            .page-heading {
                margin-bottom: 20px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .page-heading p {
                font-size: 12px;
            }

            .profile-header {
                padding: 19px;
                gap: 14px;
                margin-bottom: 18px;
            }

            .profile-avatar {
                width: 62px;
                height: 62px;
                font-size: 24px;
            }

            .profile-header h2 {
                font-size: 18px;
            }

            .profile-header p {
                font-size: 11px;
            }

            .role-badge {
                font-size: 9px;
                padding: 5px 9px;
            }

            .profile-grid {
                gap: 0;
            }

            .panel {
                padding: 18px;
                margin-bottom: 17px;
            }

            .panel-heading {
                margin-bottom: 19px;
            }

            .panel-heading h3 {
                font-size: 17px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }

            .footer {
                padding-top: 12px;
            }
        }

        @media (max-width: 360px) {
            .content {
                padding-left: 11px;
                padding-right: 11px;
            }

            .profile-header {
                padding: 15px;
                gap: 11px;
            }

            .profile-avatar {
                width: 54px;
                height: 54px;
                font-size: 21px;
            }

            .profile-header h2 {
                font-size: 16px;
            }

            .panel {
                padding: 15px;
            }

            .topbar h2 {
                font-size: 16px;
            }
        }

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

<body>

    <!-- SIDEBAR OVERLAY -->
    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
        aria-hidden="true"
    ></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-house-heart-fill"></i>
            </div>

            <div>
                <div class="brand-name">Kos<span>Haven</span></div>
                <small>BOARDING HOUSE MANAGEMENT</small>
            </div>
=======
    {{-- PROFILE HEADER --}}
    <section class="profile-hero">
        <div class="profile-hero-avatar" id="profileAvatar">
            {{ strtoupper(substr(trim($serverProfile['fullName']), 0, 1)) }}
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        </div>

        <div class="profile-hero-info">
            <h2 id="headerName">{{ $serverProfile['fullName'] }}</h2>
            <p id="headerEmail">{{ $serverProfile['email'] }}</p>

            <span class="profile-role">
                <i class="bi bi-shield-check"></i>
                ADMINISTRATOR
            </span>
        </div>
    </section>

    <div class="profile-grid">

        {{-- KOLOM KIRI --}}
        <div class="profile-column">

            {{-- INFORMASI PRIBADI --}}
            <section class="profile-panel">
                <div class="profile-panel-heading">
                    <h3>Informasi Pribadi</h3>
                    <i class="bi bi-person-lines-fill"></i>
                </div>

                <form id="profileForm" novalidate>
                    <div class="profile-form-grid">

                        <div class="profile-form-group">
                            <label for="fullName">Nama Lengkap</label>
                            <input
                                type="text"
                                id="fullName"
                                name="fullName"
                                value="{{ $serverProfile['fullName'] }}"
                                minlength="3"
                                maxlength="60"
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                            <small class="profile-hint">
                                Minimal 3 dan maksimal 60 karakter.
                            </small>
                            <small class="profile-error" id="fullNameError"></small>
                        </div>

                        <div class="profile-form-group">
                            <label for="email">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ $serverProfile['email'] }}"
                                maxlength="100"
                                autocomplete="email"
                                placeholder="Masukkan email"
                                required
                            >
                            <small class="profile-error" id="emailError"></small>
                        </div>

                        <div class="profile-form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ $serverProfile['phone'] }}"
                                maxlength="20"
                                autocomplete="tel"
                                placeholder="Contoh: 081234567890"
                            >
                            <small class="profile-hint">
                                Contoh: 081234567890 atau +6281234567890.
                            </small>
                            <small class="profile-error" id="phoneError"></small>
                        </div>

                        <div class="profile-form-group">
                            <label for="role">Jabatan</label>
                            <input
                                type="text"
                                id="role"
                                value="Administrator"
                                disabled
                            >
                            <small class="profile-hint">
                                Jabatan mengikuti hak akses akun.
                            </small>
                        </div>

                        <div class="profile-form-group full">
                            <label for="address">Alamat</label>
                            <textarea
                                id="address"
                                name="address"
                                maxlength="250"
                                placeholder="Masukkan alamat lengkap"
                            >{{ $serverProfile['address'] }}</textarea>
                            <small class="profile-hint">
                                Maksimal 250 karakter.
                            </small>
                            <small class="profile-error" id="addressError"></small>
                        </div>

                    </div>

                    <div class="profile-form-actions">
                        <button type="reset" class="profile-btn profile-btn-light">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset
                        </button>

                        <button type="submit" class="profile-btn profile-btn-primary" id="saveProfileButton">
                            <i class="bi bi-check-circle"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>

            {{-- KEAMANAN AKUN --}}
            <section class="profile-panel">
                <div class="profile-panel-heading">
                    <h3>Keamanan Akun</h3>
                    <i class="bi bi-shield-lock"></i>
                </div>

                <form id="passwordForm" novalidate>

<<<<<<< HEAD
            <footer class="footer">
                Â© 2026 KosHaven. Sistem Manajemen Kos.
            </footer>
=======
                    <div class="profile-form-group">
                        <label for="oldPassword">Password Saat Ini</label>
                        <div class="profile-password-field">
                            <input
                                type="password"
                                id="oldPassword"
                                autocomplete="current-password"
                                placeholder="Masukkan password saat ini"
                                required
                            >
                            <button
                                type="button"
                                class="profile-toggle-password"
                                data-target="oldPassword"
                                aria-label="Tampilkan password saat ini"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small class="profile-error" id="oldPasswordError"></small>
                    </div>

                    <div class="profile-form-group">
                        <label for="newPassword">Password Baru</label>
                        <div class="profile-password-field">
                            <input
                                type="password"
                                id="newPassword"
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                                placeholder="Masukkan password baru"
                                required
                            >
                            <button
                                type="button"
                                class="profile-toggle-password"
                                data-target="newPassword"
                                aria-label="Tampilkan password baru"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small class="profile-hint">
                            Password baru minimal 8 karakter.
                        </small>
                        <small class="profile-error" id="newPasswordError"></small>
                    </div>

                    <div class="profile-form-group">
                        <label for="confirmPassword">Konfirmasi Password Baru</label>
                        <div class="profile-password-field">
                            <input
                                type="password"
                                id="confirmPassword"
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                                placeholder="Ulangi password baru"
                                required
                            >
                            <button
                                type="button"
                                class="profile-toggle-password"
                                data-target="confirmPassword"
                                aria-label="Tampilkan konfirmasi password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <small class="profile-error" id="confirmPasswordError"></small>
                    </div>

                    <div class="profile-form-actions">
                        <button
                            type="submit"
                            class="profile-btn profile-btn-primary"
                            id="updatePasswordButton"
                        >
                            <i class="bi bi-lock"></i>
                            Perbarui Password
                        </button>
                    </div>

                </form>
            </section>
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

        </div>

        {{-- KOLOM KANAN --}}
        <div class="profile-column">

            {{-- INFORMASI AKUN --}}
            <section class="profile-panel">
                <div class="profile-panel-heading">
                    <h3>Informasi Akun</h3>
                    <i class="bi bi-info-circle"></i>
                </div>

                <div class="profile-info-list">

                    <div class="profile-info-item">
                        <div class="profile-info-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <div class="profile-info-text">
                            <strong>Jenis Akun</strong>
                            <small>Administrator KosHaven</small>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <div class="profile-info-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="profile-info-text">
                            <strong>Status Akun</strong>
                            <small class="profile-status-active">
                                <i class="bi bi-check-circle-fill"></i>
                                Aktif
                            </small>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <div class="profile-info-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="profile-info-text">
                            <strong>Hak Akses</strong>
                            <small>Pengelolaan fitur administrasi KosHaven</small>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <div class="profile-info-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="profile-info-text">
                            <strong>Nama Sistem</strong>
                            <small>KosHaven - Boarding House Management</small>
                        </div>
                    </div>

                </div>
            </section>

            {{-- CATATAN KEAMANAN --}}
            <div class="profile-security-note">
                <i class="bi bi-info-circle-fill"></i>
                <strong>Informasi Keamanan</strong>

                <br><br>

                Perubahan profil dan password dikirim ke server Laravel.
                Pastikan menggunakan password yang kuat dan tidak membagikan
                informasi login kepada orang lain.

                <br><br>

                Password diproses melalui mekanisme autentikasi Laravel.
                Browser tidak digunakan untuk menyimpan password akun.
            </div>

        </div>

    </div>

    <footer class="profile-footer">
        © {{ date('Y') }} KosHaven. Sistem Manajemen Kos.
    </footer>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const serverProfile = @json($serverProfile);
    const csrfToken = @json(csrf_token());

    const updateProfileUrl = @json(route('admin.profil.update'));
    const updatePasswordUrl = @json(route('admin.profil.password'));

    const profileForm = document.getElementById('profileForm');
    const passwordForm = document.getElementById('passwordForm');

    const profileFields = {
        fullName: document.getElementById('fullName'),
        email: document.getElementById('email'),
        phone: document.getElementById('phone'),
        address: document.getElementById('address')
    };

    let currentProfile = {
        fullName: serverProfile.fullName || '',
        email: serverProfile.email || '',
        phone: serverProfile.phone || '',
        address: serverProfile.address || ''
    };

    /* =====================================
       TAMPILAN PROFIL
    ===================================== */

    function updateProfileDisplay(profile) {
        const name = profile.fullName || 'Administrator';
        const email = profile.email || '';
        const initial = name.trim().charAt(0).toUpperCase() || 'A';

        profileFields.fullName.value = name;
        profileFields.email.value = email;
        profileFields.phone.value = profile.phone || '';
        profileFields.address.value = profile.address || '';

        document.getElementById('headerName').textContent = name;
        document.getElementById('headerEmail').textContent = email;
        document.getElementById('profileAvatar').textContent = initial;
    }

    updateProfileDisplay(currentProfile);

    /* =====================================
       ERROR VALIDATION
    ===================================== */

    function clearErrors(form) {
        form.querySelectorAll('.profile-error').forEach(function (element) {
            element.textContent = '';
            element.classList.remove('show');
        });

        form.querySelectorAll('.profile-form-group').forEach(function (group) {
            group.classList.remove('has-error');
        });
    }

    function showError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const error = document.getElementById(fieldId + 'Error');

        if (error) {
            error.textContent = message;
            error.classList.add('show');
        }

        if (field) {
            const group = field.closest('.profile-form-group');

            if (group) {
                group.classList.add('has-error');
            }

            field.focus();
        }
    }

    function showServerErrors(errors, fallbackMessage) {
        if (errors && typeof errors === 'object') {
            const firstField = Object.keys(errors)[0];

            if (firstField) {
                const fieldMap = {
                    name: 'fullName',
                    email: 'email',
                    phone: 'phone',
                    address: 'address',
                    current_password: 'oldPassword',
                    password: 'newPassword',
                    password_confirmation: 'confirmPassword'
                };

                const target = fieldMap[firstField];

                if (target) {
                    const message = Array.isArray(errors[firstField])
                        ? errors[firstField][0]
                        : errors[firstField];

                    showError(target, message);
                    return;
                }
            }
        }

        alert(fallbackMessage || 'Terjadi kesalahan. Silakan periksa kembali data.');
    }

    /* =====================================
       VALIDASI PROFIL
    ===================================== */

    function validateProfile(profile) {
        clearErrors(profileForm);

        if (!profile.fullName) {
            showError('fullName', 'Nama lengkap wajib diisi.');
            return false;
        }

        if (profile.fullName.length < 3 || profile.fullName.length > 60) {
            showError('fullName', 'Nama harus terdiri dari 3 sampai 60 karakter.');
            return false;
        }

        const namePattern = /^[\p{L}\p{M} .'-]+$/u;

        if (!namePattern.test(profile.fullName)) {
            showError('fullName', 'Nama hanya boleh berisi huruf, spasi, titik, petik, dan tanda hubung.');
            return false;
        }

        if (!profile.email) {
            showError('email', 'Email wajib diisi.');
            return false;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        if (!emailPattern.test(profile.email) || profile.email.length > 100) {
            showError('email', 'Format email tidak valid atau melebihi 100 karakter.');
            return false;
        }

        if (profile.phone) {
            const normalizedPhone = profile.phone.replace(/[\s()-]/g, '');

            if (!/^\+?\d{9,15}$/.test(normalizedPhone)) {
                showError('phone', 'Nomor telepon harus berisi 9 sampai 15 digit.');
                return false;
            }

            profile.phone = normalizedPhone;
        }

        if (profile.address.length > 250) {
            showError('address', 'Alamat maksimal 250 karakter.');
            return false;
        }

        return true;
    }

    /* =====================================
       REQUEST JSON
    ===================================== */

    async function sendRequest(url, payload) {
        const response = await fetch(url, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json().catch(function () {
            return {};
        });

        return { response, result };
    }

    /* =====================================
       SIMPAN PROFIL
    ===================================== */

    profileForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        const profile = {
            fullName: profileFields.fullName.value.trim().replace(/\s+/g, ' '),
            email: profileFields.email.value.trim().toLowerCase(),
            phone: profileFields.phone.value.trim(),
            address: profileFields.address.value.trim()
        };

        if (!validateProfile(profile)) {
            return;
        }

        const button = document.getElementById('saveProfileButton');
        const originalContent = button.innerHTML;

        button.disabled = true;
        button.innerHTML = '<i class="bi bi-arrow-repeat"></i> Menyimpan...';

        try {
            const { response, result } = await sendRequest(updateProfileUrl, {
                name: profile.fullName,
                email: profile.email,
                phone: profile.phone,
                address: profile.address
            });

            if (!response.ok) {
                showServerErrors(
                    result.errors,
                    result.message || 'Gagal memperbarui profil.'
                );
                return;
            }

            currentProfile = { ...profile };
            updateProfileDisplay(currentProfile);

            alert(result.message || 'Profil admin berhasil diperbarui.');

        } catch (error) {
            console.error('Kesalahan menyimpan profil:', error);
            alert('Terjadi gangguan jaringan saat menyimpan profil.');

        } finally {
            button.disabled = false;
            button.innerHTML = originalContent;
        }
    });

    /* =====================================
       RESET FORM
    ===================================== */

    profileForm.addEventListener('reset', function () {
        setTimeout(function () {
            clearErrors(profileForm);
            updateProfileDisplay(currentProfile);
        }, 0);
    });

    /* =====================================
       TAMPILKAN / SEMBUNYIKAN PASSWORD
    ===================================== */

    document.querySelectorAll('.profile-toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');

            if (!input || !icon) return;

            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';

            this.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    });

    /* =====================================
       VALIDASI PASSWORD
    ===================================== */

    function validatePassword(oldPassword, newPassword, confirmPassword) {
        clearErrors(passwordForm);

        if (!oldPassword) {
            showError('oldPassword', 'Password saat ini wajib diisi.');
            return false;
        }

        if (!newPassword) {
            showError('newPassword', 'Password baru wajib diisi.');
            return false;
        }

        if (newPassword.length < 8 || newPassword.length > 72) {
            showError('newPassword', 'Password baru harus terdiri dari 8 sampai 72 karakter.');
            return false;
        }

        if (newPassword === oldPassword) {
            showError('newPassword', 'Password baru harus berbeda dari password saat ini.');
            return false;
        }

        if (!confirmPassword) {
            showError('confirmPassword', 'Konfirmasi password wajib diisi.');
            return false;
        }

        if (newPassword !== confirmPassword) {
            showError('confirmPassword', 'Konfirmasi password tidak sama.');
            return false;
        }

        return true;
    }

    /* =====================================
       PERBARUI PASSWORD
    ===================================== */

    passwordForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        const oldPassword = document.getElementById('oldPassword').value;
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (!validatePassword(oldPassword, newPassword, confirmPassword)) {
            return;
        }

        const button = document.getElementById('updatePasswordButton');
        const originalContent = button.innerHTML;

        button.disabled = true;
        button.innerHTML = '<i class="bi bi-arrow-repeat"></i> Memproses...';

        try {
            const { response, result } = await sendRequest(updatePasswordUrl, {
                current_password: oldPassword,
                password: newPassword,
                password_confirmation: confirmPassword
            });

            if (!response.ok) {
                showServerErrors(
                    result.errors,
                    result.message || 'Gagal memperbarui password.'
                );
                return;
            }

            passwordForm.reset();
            clearErrors(passwordForm);

            document.querySelectorAll('.profile-password-field input').forEach(function (input) {
                input.type = 'password';
            });

            document.querySelectorAll('.profile-toggle-password i').forEach(function (icon) {
                icon.className = 'bi bi-eye';
            });

            document.querySelectorAll('.profile-toggle-password').forEach(function (toggle) {
                toggle.setAttribute('aria-label', 'Tampilkan password');
            });

            alert(result.message || 'Password berhasil diperbarui.');

        } catch (error) {
            console.error('Kesalahan memperbarui password:', error);
            alert('Terjadi gangguan jaringan saat mengubah password.');

        } finally {
            button.disabled = false;
            button.innerHTML = originalContent;
        }
    });

});
</script>
@endpush
