<<<<<<< HEAD
﻿<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
=======
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

@extends('layouts.admin')

@section('page-title', 'Data Penghuni')
@section('page-subtitle', 'Kelola informasi akun dan tempat tinggal seluruh penghuni KosHaven')

@push('styles')
<style>
    /* =========================================
       DATA PENGHUNI - KOSHAVEN
       ========================================= */

    .resident-page {
        width: 100%;
        min-width: 0;
        color: var(--kh-ink);
    }

    .resident-page *,
    .resident-page *::before,
    .resident-page *::after {
        box-sizing: border-box;
    }

    .resident-page button,
    .resident-page input,
    .resident-page select,
    .resident-page textarea {
        font: inherit;
    }

    .resident-page button {
        cursor: pointer;
    }

    .resident-page button:focus-visible,
    .resident-page a:focus-visible,
    .resident-page input:focus-visible,
    .resident-page select:focus-visible,
    .resident-page textarea:focus-visible {
        outline: 2px solid var(--kh-gold);
        outline-offset: 3px;
    }

    /* WELCOME */

    .resident-welcome {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        padding: 29px 30px;
        margin-bottom: 29px;
        color: var(--kh-white);
        background:
            radial-gradient(circle at 88% 10%, rgba(198,155,98,.20), transparent 27%),
            linear-gradient(115deg, var(--kh-green), var(--kh-green-dark));
        border: 1px solid rgba(198,155,98,.3);
        border-radius: 17px;
        box-shadow: var(--kh-shadow);
    }

    .resident-welcome::before,
    .resident-welcome::after {
        position: absolute;
        content: "";
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .resident-welcome::before {
        width: 230px;
        height: 230px;
        right: 65px;
        top: -135px;
    }

    .resident-welcome::after {
        width: 145px;
        height: 145px;
        right: 15px;
        bottom: -105px;
    }

    .resident-welcome-text {
        position: relative;
        z-index: 1;
    }

    .resident-welcome-text small {
        color: #E5C89F;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .resident-welcome-text h2 {
        margin: 8px 0;
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        font-weight: 600;
    }

    .resident-welcome-text p {
        max-width: 570px;
        margin: 0;
        color: rgba(255,255,255,.78);
        font-size: 12px;
        line-height: 1.8;
    }

    .resident-welcome-icon {
        position: relative;
        z-index: 1;
        display: grid;
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        place-items: center;
        color: #E5C89F;
        background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 16px;
        font-size: 30px;
    }

    /* ALERT */

    .resident-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.7;
    }

    .resident-alert.success {
        color: #286347;
        background: #EAF4EC;
        border: 1px solid #CFE4D3;
    }

    .resident-alert.error {
        color: #A94F49;
        background: #FBEEEE;
        border: 1px solid #F0D4D1;
    }

    .resident-alert > i {
        margin-top: 2px;
    }

    .resident-alert-content {
        flex: 1;
        min-width: 0;
    }

    .resident-alert ul {
        padding-left: 18px;
        margin: 5px 0 0;
    }

    .resident-alert-close {
        flex-shrink: 0;
        padding: 0;
        color: inherit;
        background: transparent;
        border: 0;
        font-size: 18px;
    }

    .resident-password-info {
        padding: 12px;
        margin-top: 10px;
        overflow-wrap: anywhere;
        background: rgba(255,255,255,.7);
        border: 1px solid currentColor;
        border-radius: 8px;
    }

    /* SECTION HEADING */

    .resident-section-heading {
        margin-bottom: 17px;
    }

    .resident-section-heading h3 {
        margin: 0;
        color: var(--kh-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .resident-section-heading p {
        margin: 5px 0 0;
        color: var(--kh-muted);
        font-size: 11px;
    }

    /* STATISTICS */

    .resident-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 29px;
    }

    .resident-stat-card {
        min-width: 0;
        padding: 19px;
        background: var(--kh-white);
        border: 1px solid var(--kh-line);
        border-radius: 13px;
        box-shadow: 0 8px 24px rgba(28,55,44,.045);
        transition: transform .2s ease, border-color .2s ease;
    }

    .resident-stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(198,155,98,.55);
    }

    .resident-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .resident-stat-label {
        color: var(--kh-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .resident-stat-icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        place-items: center;
        border-radius: 10px;
        font-size: 17px;
    }

    .resident-stat-icon.gold {
        color: #A77A42;
        background: #F8F0E5;
    }

    .resident-stat-icon.green {
        color: #347653;
        background: #EAF4EC;
    }

    .resident-stat-icon.red {
        color: #B65C55;
        background: #FBEEEE;
    }

    .resident-stat-icon.blue {
        color: #507D9D;
        background: #EDF4F8;
    }

    .resident-stat-number {
        margin-top: 13px;
        color: var(--kh-green);
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .resident-stat-description {
        margin-top: 4px;
        color: var(--kh-muted);
        font-size: 10px;
    }

    /* TABLE CARD */

    .resident-table-card {
        overflow: hidden;
        background: var(--kh-white);
        border: 1px solid var(--kh-line);
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(28,55,44,.045);
    }

    .resident-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        padding: 21px 23px;
        border-bottom: 1px solid var(--kh-line);
    }

    .resident-table-title h3 {
        margin: 0;
        color: var(--kh-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .resident-table-title p {
        margin: 5px 0 0;
        color: var(--kh-muted);
        font-size: 11px;
    }

    .resident-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        color: var(--kh-white);
        background: var(--kh-green);
        border: 1px solid var(--kh-green);
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 5px 14px rgba(36,72,61,.12);
        transition: .2s ease;
    }

    .resident-btn-primary:hover {
        color: #fff;
        background: var(--kh-green-dark);
        border-color: var(--kh-green-dark);
        transform: translateY(-1px);
    }

    .resident-btn-primary:disabled {
        opacity: .65;
        cursor: not-allowed;
        transform: none;
    }

    /* SEARCH AND FILTER */

    .resident-table-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 17px 23px;
        border-bottom: 1px solid var(--kh-line);
    }

    .resident-search {
        position: relative;
        flex: 1;
        max-width: 340px;
    }

    .resident-search i {
        position: absolute;
        top: 50%;
        left: 12px;
        color: var(--kh-muted);
        font-size: 14px;
        transform: translateY(-50%);
    }

    .resident-search input,
    .resident-filter,
    .resident-form-control {
        width: 100%;
        height: 41px;
        padding: 0 12px;
        color: var(--kh-ink);
        background: #fff;
        border: 1px solid var(--kh-line);
        border-radius: 8px;
        outline: none;
        font-size: 11px;
        transition: .2s ease;
    }

    .resident-search input {
        padding-left: 36px;
    }

    .resident-search input::placeholder,
    .resident-form-control::placeholder {
        color: #9AA59D;
    }

    .resident-search input:focus,
    .resident-filter:focus,
    .resident-form-control:focus {
        border-color: var(--kh-green-soft);
        box-shadow: 0 0 0 3px rgba(82,118,101,.12);
    }

    .resident-filter {
        width: auto;
        min-width: 150px;
        cursor: pointer;
    }

    .resident-filter option,
    .resident-form-control option {
        color: var(--kh-ink);
        background: #fff;
    }

    /* TABLE */

    .resident-table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .resident-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .resident-table thead {
        background: #F4F7F3;
    }

    .resident-table th {
        padding: 15px 16px;
        color: #607268;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    .resident-table td {
        padding: 15px 16px;
        color: var(--kh-muted);
        border-top: 1px solid var(--kh-line);
        font-size: 11px;
        vertical-align: middle;
    }

    .resident-table tbody tr {
        transition: background .2s ease;
    }

    .resident-table tbody tr:hover {
        background: #FAFBF8;
    }

    .resident-number-cell {
        width: 45px;
        color: #98A39B !important;
    }

    .resident-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 190px;
    }

    .resident-avatar {
        display: grid;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        place-items: center;
        color: var(--kh-green);
        background: var(--kh-green-pale);
        border: 1px solid #DCE8DE;
        border-radius: 50%;
        font-size: 12px;
        font-weight: 800;
    }

    .resident-info strong {
        display: block;
        margin-bottom: 4px;
        color: var(--kh-ink);
        font-size: 11px;
        font-weight: 700;
    }

    .resident-info span {
        display: block;
        color: var(--kh-muted);
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .resident-room-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        color: var(--kh-green);
        background: var(--kh-green-pale);
        border: 1px solid #DCE8DE;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .resident-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .resident-status::before {
        width: 6px;
        height: 6px;
        content: "";
        background: currentColor;
        border-radius: 50%;
    }

    .resident-status.active {
        color: #347653;
        background: #EAF4EC;
    }

    .resident-status.inactive {
        color: #B65C55;
        background: #FBEEEE;
    }

    .resident-status.pending {
        color: #A77A42;
        background: #F8F0E5;
    }

    /* ACTION BUTTONS */

    .resident-action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .resident-action-buttons form {
        margin: 0;
    }

    .resident-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 32px;
        height: 32px;
        padding: 0;
        color: var(--kh-green);
        background: #F4F7F3;
        border: 1px solid var(--kh-line);
        border-radius: 7px;
        font-size: 13px;
        transition: .2s ease;
    }

    .resident-action-btn.edit:hover {
        color: #fff;
        background: #507D9D;
        border-color: #507D9D;
    }

    .resident-action-btn.delete {
        color: #B65C55;
    }

    .resident-action-btn.delete:hover {
        color: #fff;
        background: #B65C55;
        border-color: #B65C55;
    }

    .resident-action-btn.checkout {
        width: auto;
        padding: 0 10px;
        color: #986B36;
        background: #F8F0E5;
        border-color: #EBD9BD;
        font-size: 10px;
        font-weight: 700;
    }

    .resident-action-btn.checkout:hover {
        color: #fff;
        background: #A77A42;
        border-color: #A77A42;
    }

    /* EMPTY STATE */

    .resident-empty-state {
        padding: 45px 15px;
        color: var(--kh-muted);
        text-align: center;
    }

    .resident-empty-state i {
        display: block;
        margin-bottom: 12px;
        color: var(--kh-green-soft);
        font-size: 31px;
    }

    .resident-empty-state strong {
        display: block;
        margin-bottom: 6px;
        color: var(--kh-ink);
        font-size: 13px;
    }

    .resident-empty-state span {
        color: var(--kh-muted);
        font-size: 11px;
    }

    .resident-table-footer {
        padding: 14px 22px;
        color: var(--kh-muted);
        border-top: 1px solid var(--kh-line);
        font-size: 10px;
    }

    /* MODAL */

    .resident-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        overflow-y: auto;
        background: rgba(20,38,30,.58);
        backdrop-filter: blur(5px);
    }

    .resident-modal-overlay.show {
        display: flex;
    }

    .resident-modal {
        width: 100%;
        max-width: 570px;
        max-height: 92vh;
        overflow-y: auto;
        background: #fff;
        border: 1px solid var(--kh-line);
        border-radius: 15px;
        box-shadow: 0 25px 70px rgba(20,38,30,.22);
        animation: residentModalIn .2s ease;
    }

    .resident-modal.checkout-size {
        max-width: 480px;
    }

    @keyframes residentModalIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .resident-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 24px;
        border-bottom: 1px solid var(--kh-line);
    }

    .resident-modal-header h3 {
        margin: 0;
        color: var(--kh-green);
        font-family: 'Playfair Display', serif;
        font-size: 21px;
    }

    .resident-modal-header p {
        margin: 5px 0 0;
        color: var(--kh-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .resident-modal-close {
        display: grid;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        place-items: center;
        color: var(--kh-muted);
        background: #F5F7F4;
        border: 1px solid var(--kh-line);
        border-radius: 50%;
        font-size: 14px;
        transition: .2s ease;
    }

    .resident-modal-close:hover {
        color: #B65C55;
        background: #FBEEEE;
    }

    .resident-modal-body {
        padding: 22px 24px;
    }

    .resident-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .resident-form-group {
        min-width: 0;
    }

    .resident-form-group.full {
        grid-column: 1 / -1;
    }

    .resident-form-group label {
        display: block;
        margin-bottom: 7px;
        color: var(--kh-ink);
        font-size: 11px;
        font-weight: 700;
    }

    .resident-required {
        color: #B65C55;
    }

    .resident-form-control {
        display: block;
    }

    .resident-form-control:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    textarea.resident-form-control {
        height: auto;
        min-height: 90px;
        padding: 10px 12px;
        resize: vertical;
    }

    .resident-form-help {
        margin-top: 6px;
        color: var(--kh-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .resident-room-note {
        padding: 11px 13px;
        margin-top: 17px;
        color: #80613A;
        background: #FBF6ED;
        border: 1px solid #EEDFC6;
        border-radius: 8px;
        font-size: 10px;
        line-height: 1.7;
    }

    .resident-room-note i {
        margin-right: 5px;
    }

    .resident-checkout-note {
        margin-bottom: 16px;
    }

    .resident-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 17px 24px;
        border-top: 1px solid var(--kh-line);
    }

    .resident-btn-secondary {
        padding: 10px 16px;
        color: var(--kh-ink);
        background: #fff;
        border: 1px solid var(--kh-line);
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s ease;
    }

    .resident-btn-secondary:hover {
        background: #F4F7F3;
    }

    .resident-btn-danger {
        padding: 10px 16px;
        color: #fff;
        background: #B65C55;
        border: 1px solid #B65C55;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .resident-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .resident-welcome {
            padding: 23px 20px;
        }

        .resident-welcome-text h2 {
            font-size: 24px;
        }

        .resident-welcome-icon {
            width: 52px;
            height: 52px;
            font-size: 24px;
        }

        .resident-table-header,
        .resident-table-tools {
            padding: 16px;
        }

        .resident-search {
            max-width: none;
            flex-basis: 100%;
        }

        .resident-filter {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .resident-stats {
            gap: 10px;
        }

        .resident-stat-card {
            padding: 13px;
        }

        .resident-stat-number {
            font-size: 22px;
        }

        .resident-stat-label {
            font-size: 10px;
        }

        .resident-stat-icon {
            width: 31px;
            height: 31px;
            font-size: 14px;
        }

        .resident-welcome-icon {
            display: none;
        }

        .resident-welcome-text h2 {
            font-size: 22px;
        }

        .resident-welcome-text p {
            font-size: 11px;
        }

        .resident-form-grid {
            grid-template-columns: 1fr;
        }

        .resident-form-group.full {
            grid-column: auto;
        }

        .resident-modal-overlay {
            align-items: flex-start;
            padding: 10px;
        }

        .resident-modal {
            max-height: calc(100vh - 20px);
            margin: auto 0;
        }

        .resident-modal-header,
        .resident-modal-body,
        .resident-modal-footer {
            padding-right: 17px;
            padding-left: 17px;
        }

        .resident-table-header {
            align-items: flex-start;
        }

        .resident-table-header .resident-btn-primary {
            width: 100%;
        }

        .resident-table-tools {
            align-items: stretch;
        }

        .resident-filter {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .resident-page *,
        .resident-page *::before,
        .resident-page *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush


@section('content')

<div class="resident-page">

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="resident-alert success" role="alert">
            <i class="bi bi-check-circle-fill"></i>

            <div class="resident-alert-content">
                <strong>{{ session('success') }}</strong>

                @if(session('temporary_password'))
                    <div class="resident-password-info">
                        <strong>Informasi akun penghuni baru</strong>

                        <p style="margin-top:7px;">
                            Email:
                            <strong>{{ session('temporary_email') }}</strong>
                        </p>

                        <p style="margin-top:5px;">
                            Password sementara:
                            <strong>{{ session('temporary_password') }}</strong>
                        </p>

<<<<<<< HEAD
        .room-note i {
            margin-right: 5px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content {
                padding: 25px 23px 35px;
            }

            .topbar {
                padding: 0 23px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 110;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 105;
                background: rgba(0,0,0,.65);
            }

            .main {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .topbar {
                min-height: 65px;
                padding: 0 17px;
            }

            .date-display {
                display: none;
            }

            .content {
                padding: 22px 16px 30px;
            }

            .welcome {
                padding: 23px 20px;
            }

            .welcome-text h1 {
                font-size: 24px;
            }

            .welcome-icon {
                width: 52px;
                height: 52px;
                font-size: 24px;
            }

            .table-header,
            .table-tools {
                padding: 16px;
            }

            .search-box {
                max-width: none;
                flex-basis: 100%;
            }

            .filter-select {
                flex: 1;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 13px;
            }

            .stat-number {
                font-size: 22px;
            }

            .stat-label {
                font-size: 10px;
            }

            .stat-icon {
                width: 31px;
                height: 31px;
                font-size: 14px;
            }

            .welcome-icon {
                display: none;
            }

            .welcome-text h1 {
                font-size: 22px;
            }

            .welcome-text p {
                font-size: 11px;
            }

            .profile-info {
                display: none;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .modal-overlay {
                padding: 10px;
                align-items: flex-start;
            }

            .modal {
                margin: auto 0;
                max-height: calc(100vh - 20px);
            }

            .modal-header,
            .modal-body,
            .modal-footer {
                padding-left: 17px;
                padding-right: 17px;
            }

            .table-header {
                align-items: flex-start;
            }

            .table-header .btn-primary {
                width: 100%;
            }

            .table-tools {
                align-items: stretch;
            }

            .filter-select {
                width: 100%;
            }

            .topbar-right {
                gap: 8px;
            }

            .page-location {
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }

        /* LOGOUT MODAL - SIDEBAR DATA PENGHUNI */
        .sidebar-bottom .kh-logout-component-wrapper {
            width: 100%;
            margin-top: 0;
        }

        .sidebar-bottom .kh-logout-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 11px;
            padding: 11px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: rgba(255,255,255,.06);
            color: rgba(241,240,236,.75);
            text-align: left;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            cursor: pointer;
            transition: .2s;
        }

        .sidebar-bottom .kh-logout-trigger:hover {
            background: rgba(213,143,143,.1);
            border-color: rgba(213,143,143,.2);
            color: var(--red);
        }

        .sidebar-bottom .kh-logout-trigger i {
            font-size: 15px;
            flex-shrink: 0;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/koshaven-theme.css') }}">
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-house-heart-fill"></i>
=======
                        <p style="margin-top:7px;">
                            Simpan informasi ini dan sampaikan kepada penghuni melalui cara yang aman.
                        </p>
                    </div>
                @endif
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            </div>

            <button
                type="button"
                class="resident-alert-close"
                onclick="this.parentElement.remove()"
                aria-label="Tutup notifikasi">
                <i class="bi bi-x"></i>
            </button>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="resident-alert error" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>

            <div class="resident-alert-content">
                {{ session('error') }}
            </div>

            <button
                type="button"
                class="resident-alert-close"
                onclick="this.parentElement.remove()"
                aria-label="Tutup notifikasi">
                <i class="bi bi-x"></i>
            </button>
        </div>
    @endif

    {{-- VALIDASI LARAVEL --}}
    @if($errors->any())
        <div class="resident-alert error" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>

            <div class="resident-alert-content">
                <strong>Periksa kembali data yang kamu masukkan:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- WELCOME --}}
    <div class="resident-welcome">
        <div class="resident-welcome-text">
            <small>ADMINISTRATION / RESIDENTS</small>

            <h2>Data Penghuni</h2>

            <p>
                Kelola informasi penghuni, data kamar, dan status tinggal
                seluruh penghuni KosHaven dengan lebih mudah.
            </p>
        </div>

        <div class="resident-welcome-icon">
            <i class="bi bi-people-fill"></i>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="resident-section-heading">
        <h3>Ringkasan Penghuni</h3>
        <p>Informasi keseluruhan data penghuni KosHaven.</p>
    </div>

    <div class="resident-stats">

        <div class="resident-stat-card">
            <div class="resident-stat-top">
                <span class="resident-stat-label">Total Penghuni</span>
                <div class="resident-stat-icon gold">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>

            <div class="resident-stat-number">
                {{ number_format($totalPenghuni ?? 0, 0, ',', '.') }}
            </div>

            <div class="resident-stat-description">
                Seluruh akun penghuni
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-top">
                <span class="resident-stat-label">Penghuni Aktif</span>
                <div class="resident-stat-icon green">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>

            <div class="resident-stat-number">
                {{ number_format($penghuniAktif ?? 0, 0, ',', '.') }}
            </div>

            <div class="resident-stat-description">
                Memiliki booking disetujui
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-top">
                <span class="resident-stat-label">Penghuni Nonaktif</span>
                <div class="resident-stat-icon red">
                    <i class="bi bi-person-x-fill"></i>
                </div>
            </div>

            <div class="resident-stat-number">
                {{ number_format($penghuniNonaktif ?? 0, 0, ',', '.') }}
            </div>

            <div class="resident-stat-description">
                Tidak memiliki booking aktif
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-top">
                <span class="resident-stat-label">Kamar Terisi</span>
                <div class="resident-stat-icon blue">
                    <i class="bi bi-door-closed-fill"></i>
                </div>
            </div>

            <div class="resident-stat-number">
                {{ number_format($kamarTerisi ?? 0, 0, ',', '.') }}
            </div>

            <div class="resident-stat-description">
                Kamar dengan status terisi
            </div>
        </div>

    </div>

    {{-- DAFTAR PENGHUNI --}}
    <div class="resident-table-card">

        <div class="resident-table-header">
            <div class="resident-table-title">
                <h3>Daftar Penghuni</h3>
                <p>Data akun dan informasi tempat tinggal penghuni.</p>
            </div>

            <button
                type="button"
                class="resident-btn-primary"
                onclick="openAddModal()">
                <i class="bi bi-plus-lg"></i>
                Tambah Penghuni
            </button>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div class="resident-table-tools">

            <div class="resident-search">
                <i class="bi bi-search"></i>

                <input
                    type="search"
                    id="searchInput"
                    placeholder="Cari nama, email, nomor kamar..."
                    autocomplete="off"
                    aria-label="Cari data penghuni">
            </div>

            <select
                id="statusFilter"
                class="resident-filter"
                aria-label="Filter status penghuni">
                <option value="semua">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>

        </div>

        {{-- TABEL DATA --}}
        <div class="resident-table-responsive">

            <table class="resident-table" id="residentTable">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>INFORMASI PENGHUNI</th>
                        <th>NO. TELEPON</th>
                        <th>KAMAR</th>
                        <th>TANGGAL MASUK</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody id="residentTableBody">

                    @forelse($penghuni as $index => $item)

                        @php
                            $nomorKamar = $item->nomor_kamar ?? '-';

                            $statusClass = $item->status === 'aktif'
                                ? 'active'
                                : ($item->booking_status ? 'inactive' : 'pending');

                            $initial = strtoupper(
                                substr(trim($item->name ?? 'P'), 0, 1)
                            );

                            $tanggalMasuk = $item->tanggal_masuk
                                ? \Carbon\Carbon::parse($item->tanggal_masuk)->translatedFormat('d M Y')
                                : '-';
                        @endphp

                        <tr
                            class="resident-row"
                            data-search="{{ strtolower(($item->name ?? '') . ' ' . ($item->email ?? '') . ' ' . ($item->phone ?? '') . ' ' . $nomorKamar) }}"
                            data-status="{{ $item->status }}">

                            <td class="resident-number-cell">
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <div class="resident-info">
                                    <div class="resident-avatar">
                                        {{ $initial }}
                                    </div>

                                    <div>
                                        <strong>{{ $item->name }}</strong>
                                        <span>{{ $item->email }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ $item->phone ?: '-' }}
                            </td>

                            <td>
                                @if($nomorKamar !== '-')
                                    <span class="resident-room-badge">
                                        <i class="bi bi-door-open"></i>
                                        {{ $nomorKamar }}
                                    </span>
                                @else
                                    <span style="color:var(--kh-muted);">-</span>
                                @endif
                            </td>

                            <td>
                                {{ $tanggalMasuk }}
                            </td>

                            <td>
                                <span class="resident-status {{ $statusClass }}">
                                    {{ $item->status_label }}
                                </span>
                            </td>

                            <td>
                                <div class="resident-action-buttons">

                                    {{-- EDIT --}}
                                    <button
                                        type="button"
                                        class="resident-action-btn edit"
                                        title="Edit penghuni"
                                        aria-label="Edit penghuni {{ $item->name }}"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-email="{{ $item->email }}"
                                        data-phone="{{ $item->phone }}"
                                        data-room="{{ $nomorKamar }}"
                                        data-date="{{ $item->tanggal_masuk }}"
                                        data-status="{{ $item->status }}"
                                        onclick="openEditModal(this)">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    {{-- CHECK-OUT --}}
                                    @if($item->status === 'aktif')
                                        <button
                                            type="button"
                                            class="resident-action-btn checkout"
                                            title="Check-out / Keluar Kos"
                                            aria-label="Check-out penghuni {{ $item->name }}"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->name }}"
                                            data-room="{{ $nomorKamar }}"
                                            onclick="openCheckoutModal(this)">
                                            <i class="bi bi-box-arrow-right"></i>
                                            <span>Check-out</span>
                                        </button>
                                    @endif

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('admin.penghuni.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirmDelete(this)">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="resident-action-btn delete"
                                            title="Hapus penghuni"
                                            aria-label="Hapus penghuni {{ $item->name }}">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr id="noResidentData">
                            <td colspan="7">
                                <div class="resident-empty-state">
                                    <i class="bi bi-people"></i>
                                    <strong>Belum ada data penghuni</strong>
                                    <span>Data penghuni akan muncul setelah tersedia di database.</span>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                    {{-- HASIL PENCARIAN KOSONG --}}
                    <tr id="searchEmpty" style="display:none;">
                        <td colspan="7">
                            <div class="resident-empty-state">
                                <i class="bi bi-search"></i>
                                <strong>Data tidak ditemukan</strong>
                                <span>Coba gunakan kata kunci atau filter status yang berbeda.</span>
                            </div>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="resident-table-footer" id="tableCount">
            Menampilkan {{ $penghuni->count() }} data penghuni.
        </div>

    </div>

</div>


{{-- =========================================
     MODAL TAMBAH / EDIT PENGHUNI
========================================= --}}

<div class="resident-modal-overlay" id="residentModal">

    <div class="resident-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalTitle">

        <form
            id="residentForm"
            action="{{ route('admin.penghuni.store') }}"
            method="POST">

            @csrf

            <input
                type="hidden"
                name="_method"
                id="methodField"
                value="PUT"
                disabled>

            <div class="resident-modal-header">

                <div>
                    <h3 id="modalTitle">Tambah Penghuni</h3>

                    <p id="modalSubtitle">
                        Masukkan informasi akun dan tempat tinggal penghuni.
                    </p>
                </div>

                <button
                    type="button"
                    class="resident-modal-close"
                    onclick="closeModal()"
                    aria-label="Tutup modal">
                    <i class="bi bi-x-lg"></i>
                </button>

            </div>

            <div class="resident-modal-body">

                <div class="resident-form-grid">

                    <div class="resident-form-group full">
                        <label for="name">
                            Nama Lengkap <span class="resident-required">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="resident-form-control"
                            placeholder="Masukkan nama lengkap"
                            maxlength="255"
                            minlength="3"
                            autocomplete="name"
                            required>
                    </div>

                    <div class="resident-form-group">
                        <label for="email">
                            Alamat Email <span class="resident-required">*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="resident-form-control"
                            placeholder="nama@email.com"
                            maxlength="255"
                            autocomplete="email"
                            required>
                    </div>

                    <div class="resident-form-group">
                        <label for="phone">Nomor Telepon</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            class="resident-form-control"
                            placeholder="08xxxxxxxxxx"
                            maxlength="20"
                            pattern="[0-9+() -]{8,20}"
                            title="Masukkan nomor telepon yang valid."
                            autocomplete="tel">
                    </div>

                    <div class="resident-form-group full">
                        <label for="room">
                            Nomor Kamar <span class="resident-required">*</span>
                        </label>

                        <select
                            id="room"
                            name="room"
                            class="resident-form-control"
                            required>

                            <option value="">Pilih kamar</option>

                            @foreach($kamars as $kamar)
                                <option
                                    value="{{ $kamar->nomor_kamar }}"
                                    data-status="{{ $kamar->status }}">

                                    {{ $kamar->nomor_kamar }}
                                    -
                                    {{ ucfirst($kamar->tipe) }}
                                    -
                                    Rp{{ number_format($kamar->harga ?? 0, 0, ',', '.') }}

                                    @if($kamar->status === 'maintenance')
                                        (Maintenance)
                                    @elseif($kamar->status === 'terisi')
                                        (Terisi)
                                    @else
                                        (Tersedia)
                                    @endif

                                </option>
                            @endforeach

                        </select>

                        <div class="resident-form-help">
                            Pilih kamar yang akan ditempati. Ketersediaan kamar tetap diperiksa oleh sistem.
                        </div>
                    </div>

                    <div class="resident-form-group">
                        <label for="joinDate">
                            Tanggal Masuk <span class="resident-required">*</span>
                        </label>

                        <input
                            type="date"
                            id="joinDate"
                            name="joinDate"
                            class="resident-form-control"
                            required>
                    </div>

                    <div class="resident-form-group">
                        <label for="status">
                            Status Penghuni <span class="resident-required">*</span>
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="resident-form-control"
                            required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="resident-room-note">
                    <i class="bi bi-info-circle"></i>
                    Akun baru akan mendapatkan password sementara yang dibuat otomatis oleh sistem.
                    Pastikan informasi login disampaikan kepada penghuni melalui cara yang aman.
                </div>

            </div>

            <div class="resident-modal-footer">

                <button
                    type="button"
                    class="resident-btn-secondary"
                    onclick="closeModal()">
                    Batal
                </button>

                <button
                    type="submit"
                    class="resident-btn-primary"
                    id="submitButton">
                    <i class="bi bi-check-lg"></i>
                    Simpan Penghuni
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =========================================
     MODAL CHECK-OUT / KELUAR KOS
========================================= --}}

<div class="resident-modal-overlay" id="checkoutModal">

    <div class="resident-modal checkout-size"
         role="dialog"
         aria-modal="true"
         aria-labelledby="checkoutModalTitle">

        <form id="checkoutForm" method="POST" action="">

            @csrf
            @method('PATCH')

            <div class="resident-modal-header">

                <div>
                    <h3 id="checkoutModalTitle">
                        Check-out / Keluar Kos
                    </h3>

                    <p>
                        Konfirmasi penghentian sewa dan pengembalian status kamar.
                    </p>
                </div>

                <button
                    type="button"
                    class="resident-modal-close"
                    onclick="closeCheckoutModal()"
                    aria-label="Tutup modal check-out">
                    <i class="bi bi-x-lg"></i>
                </button>

            </div>

            <div class="resident-modal-body">

                <div class="resident-room-note resident-checkout-note">

                    <i class="bi bi-door-open"></i>

                    <span>
                        Penghuni:
                        <strong id="checkoutResidentName">-</strong>

                        (Kamar
                        <strong id="checkoutResidentRoom">-</strong>).

                        Pastikan seluruh tagihan telah lunas sebelum check-out.
                    </span>

                </div>

                <div class="resident-form-grid" style="grid-template-columns:1fr;">

                    <div class="resident-form-group">
                        <label for="checkoutDate">
                            Tanggal Keluar <span class="resident-required">*</span>
                        </label>

                        <input
                            type="date"
                            id="checkoutDate"
                            name="tanggal_keluar"
                            class="resident-form-control"
                            value="{{ now()->toDateString() }}"
                            required>
                    </div>

                    <div class="resident-form-group">
                        <label for="checkoutReason">
                            Alasan Keluar (Opsional)
                        </label>

                        <textarea
                            id="checkoutReason"
                            name="alasan_keluar"
                            class="resident-form-control"
                            rows="3"
                            maxlength="500"
                            placeholder="Contoh: Masa studi selesai, pindah kerja, atau alasan lainnya..."></textarea>
                    </div>

                </div>

            </div>

            <div class="resident-modal-footer">

                <button
                    type="button"
                    class="resident-btn-secondary"
                    onclick="closeCheckoutModal()">
                    Batal
                </button>

                <button
                    type="submit"
                    class="resident-btn-primary"
                    id="checkoutSubmitBtn">
                    <i class="bi bi-box-arrow-right"></i>
                    Konfirmasi Check-out
                </button>

            </div>

        </form>

    </div>

</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       ELEMENT
    ========================================= */

    const modal = document.getElementById('residentModal');
    const residentForm = document.getElementById('residentForm');
    const methodField = document.getElementById('methodField');

    const modalTitle = document.getElementById('modalTitle');
    const modalSubtitle = document.getElementById('modalSubtitle');
    const submitButton = document.getElementById('submitButton');

    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const roomInput = document.getElementById('room');
    const dateInput = document.getElementById('joinDate');
    const statusInput = document.getElementById('status');

    const checkoutModal = document.getElementById('checkoutModal');
    const checkoutForm = document.getElementById('checkoutForm');
    const checkoutResidentName = document.getElementById('checkoutResidentName');
    const checkoutResidentRoom = document.getElementById('checkoutResidentRoom');
    const checkoutDateInput = document.getElementById('checkoutDate');
    const checkoutReasonInput = document.getElementById('checkoutReason');
    const checkoutSubmitBtn = document.getElementById('checkoutSubmitBtn');

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const residentRows = document.querySelectorAll('.resident-row');
    const searchEmpty = document.getElementById('searchEmpty');
    const tableCount = document.getElementById('tableCount');

    const storeUrl = @json(route('admin.penghuni.store'));
    const updateUrl = @json(url('/admin/penghuni'));
    const today = @json(now()->toDateString());

    /* =========================================
       MODAL SCROLL CONTROL
    ========================================= */

    function updateBodyScroll() {
        const modalOpen =
            modal.classList.contains('show') ||
            checkoutModal.classList.contains('show');

        document.body.style.overflow = modalOpen ? 'hidden' : '';
    }

    /* =========================================
       OPEN CHECKOUT MODAL
    ========================================= */

    window.openCheckoutModal = function (button) {

        const id = button.dataset.id;

        if (!id) {
            alert('ID penghuni tidak ditemukan.');
            return;
        }

        checkoutForm.action =
            updateUrl + '/' + encodeURIComponent(id) + '/checkout';

        checkoutResidentName.textContent =
            button.dataset.name || '-';

        checkoutResidentRoom.textContent =
            button.dataset.room || '-';

        checkoutDateInput.value = today;
        checkoutReasonInput.value = '';

        checkoutSubmitBtn.disabled = false;
        checkoutSubmitBtn.innerHTML =
            '<i class="bi bi-box-arrow-right"></i> Konfirmasi Check-out';

        checkoutModal.classList.add('show');

        updateBodyScroll();

        setTimeout(function () {
            checkoutDateInput.focus();
        }, 100);
    };

    /* =========================================
       CLOSE CHECKOUT MODAL
    ========================================= */

    window.closeCheckoutModal = function () {
        checkoutModal.classList.remove('show');
        updateBodyScroll();
    };

    checkoutModal.addEventListener('click', function (event) {
        if (event.target === checkoutModal) {
            closeCheckoutModal();
        }
    });

    /* =========================================
       OPEN ADD MODAL
    ========================================= */

    window.openAddModal = function () {

        residentForm.reset();

        residentForm.action = storeUrl;

        methodField.disabled = true;

        modalTitle.textContent = 'Tambah Penghuni';

        modalSubtitle.textContent =
            'Masukkan informasi akun dan tempat tinggal penghuni.';

        submitButton.disabled = false;

        submitButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Penghuni';

        statusInput.value = 'aktif';

        modal.classList.add('show');

        updateBodyScroll();

        setTimeout(function () {
            nameInput.focus();
        }, 100);
    };

    /* =========================================
       OPEN EDIT MODAL
    ========================================= */

    window.openEditModal = function (button) {

        const id = button.dataset.id;

        if (!id) {
            alert('ID penghuni tidak ditemukan.');
            return;
        }

        residentForm.reset();

        residentForm.action =
            updateUrl + '/' + encodeURIComponent(id);

        methodField.disabled = false;

        modalTitle.textContent = 'Edit Data Penghuni';

        modalSubtitle.textContent =
            'Perbarui informasi akun dan tempat tinggal penghuni.';

        nameInput.value = button.dataset.name || '';
        emailInput.value = button.dataset.email || '';
        phoneInput.value = button.dataset.phone || '';
        roomInput.value = button.dataset.room === '-'
            ? ''
            : (button.dataset.room || '');

        dateInput.value = button.dataset.date || '';
        statusInput.value = button.dataset.status || 'aktif';

        submitButton.disabled = false;

        submitButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Perubahan';

        modal.classList.add('show');

        updateBodyScroll();

        setTimeout(function () {
            nameInput.focus();
        }, 100);
    };

    /* =========================================
       CLOSE RESIDENT MODAL
    ========================================= */

    window.closeModal = function () {
        modal.classList.remove('show');
        updateBodyScroll();
    };

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    /* =========================================
       SEARCH AND FILTER
    ========================================= */

    function filterResidents() {

        const keyword = searchInput.value
            .toLowerCase()
            .trim();

        const selectedStatus = statusFilter.value;

        let visibleCount = 0;

        residentRows.forEach(function (row) {

            const searchText =
                (row.dataset.search || '').toLowerCase();

            const rowStatus =
                (row.dataset.status || '').toLowerCase();

            const matchesSearch =
                searchText.includes(keyword);

            const matchesStatus =
                selectedStatus === 'semua' ||
                rowStatus === selectedStatus;

            const isVisible =
                matchesSearch && matchesStatus;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        if (searchEmpty) {
            searchEmpty.style.display =
                residentRows.length > 0 && visibleCount === 0
                    ? ''
                    : 'none';
        }

        if (tableCount) {
            tableCount.textContent =
                'Menampilkan ' + visibleCount +
                ' dari ' + residentRows.length +
                ' data penghuni.';
        }
    }

    searchInput.addEventListener('input', filterResidents);
    statusFilter.addEventListener('change', filterResidents);

    /* =========================================
       CONFIRM DELETE
    ========================================= */

    window.confirmDelete = function (form) {

        const confirmed = confirm(
            'Apakah kamu yakin ingin menghapus data penghuni ini?\n\n' +
            'Tindakan ini tidak dapat dibatalkan.'
        );

        if (!confirmed) {
            return false;
        }

        const button = form.querySelector('button[type="submit"]');

        if (button) {
            button.disabled = true;
            button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        }

        return true;
    };

    /* =========================================
       VALIDASI FORM PENGHUNI
    ========================================= */

    residentForm.addEventListener('submit', function (event) {

        const name = nameInput.value.trim();
        const email = emailInput.value.trim();
        const phone = phoneInput.value.trim();
        const room = roomInput.value;
        const date = dateInput.value;

        if (name.length < 3) {
            event.preventDefault();
            alert('Nama penghuni minimal terdiri dari 3 karakter.');
            nameInput.focus();
            return;
        }

        if (name.length > 255) {
            event.preventDefault();
            alert('Nama penghuni terlalu panjang.');
            nameInput.focus();
            return;
        }

        if (!emailInput.checkValidity()) {
            event.preventDefault();
            alert('Masukkan alamat email yang valid.');
            emailInput.focus();
            return;
        }

        if (phone && !/^[0-9+() -]{8,20}$/.test(phone)) {
            event.preventDefault();
            alert('Nomor telepon harus berisi 8 sampai 20 karakter yang valid.');
            phoneInput.focus();
            return;
        }

        if (!room) {
            event.preventDefault();
            alert('Silakan pilih kamar terlebih dahulu.');
            roomInput.focus();
            return;
        }

        if (!date) {
            event.preventDefault();
            alert('Tanggal masuk wajib diisi.');
            dateInput.focus();
            return;
        }

        const parsedDate = new Date(date + 'T00:00:00');

        if (Number.isNaN(parsedDate.getTime())) {
            event.preventDefault();
            alert('Format tanggal masuk tidak valid.');
            dateInput.focus();
            return;
        }

        if (!statusInput.value) {
            event.preventDefault();
            alert('Silakan pilih status penghuni.');
            statusInput.focus();
            return;
        }

        submitButton.disabled = true;

        submitButton.innerHTML =
            '<i class="bi bi-hourglass-split"></i> Menyimpan...';
    });

    /* =========================================
       VALIDASI FORM CHECKOUT
    ========================================= */

    checkoutForm.addEventListener('submit', function (event) {

        if (!checkoutDateInput.value) {
            event.preventDefault();
            alert('Tanggal keluar wajib diisi.');
            checkoutDateInput.focus();
            return;
        }

        const parsedDate =
            new Date(checkoutDateInput.value + 'T00:00:00');

        if (Number.isNaN(parsedDate.getTime())) {
            event.preventDefault();
            alert('Tanggal keluar tidak valid.');
            checkoutDateInput.focus();
            return;
        }

        checkoutSubmitBtn.disabled = true;

        checkoutSubmitBtn.innerHTML =
            '<i class="bi bi-hourglass-split"></i> Memproses...';
    });

    /* =========================================
       ESCAPE KEY
    ========================================= */

    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') {
            return;
        }

        if (checkoutModal.classList.contains('show')) {
            closeCheckoutModal();
            return;
        }

        if (modal.classList.contains('show')) {
            closeModal();
        }
    });

    /* =========================================
       RESTORE BUTTON AFTER BROWSER BACK
    ========================================= */

    window.addEventListener('pageshow', function () {

        submitButton.disabled = false;

        if (methodField.disabled) {
            submitButton.innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Penghuni';
        } else {
            submitButton.innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Perubahan';
        }

        checkoutSubmitBtn.disabled = false;

        checkoutSubmitBtn.innerHTML =
            '<i class="bi bi-box-arrow-right"></i> Konfirmasi Check-out';
    });

});
</script>
@endpush
