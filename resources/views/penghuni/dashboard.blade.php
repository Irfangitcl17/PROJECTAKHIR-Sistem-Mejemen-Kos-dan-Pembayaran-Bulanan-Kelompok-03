@extends('layouts.penghuni')

@section('page-title', 'Dashboard Penghuni')
@section('page-subtitle', 'Ringkasan kamar, tagihan, dan aktivitas akun')

@push('styles')
<style>
    :root {
        --primary: #24483D;
        --primary-light: #527665;
        --primary-soft: rgba(36,72,61,.10);
        --background: #F5F3EB;
        --surface: #FFFFFF;
        --surface-2: #EAF1EB;
        --surface-3: #E2E9E2;
        --text: #24332D;
        --muted: #75817A;
        --muted-dark: #8A958D;
        --border: rgba(36,72,61,.12);
        --gold: #C69B62;
        --danger: #C65B50;
        --shadow: 0 12px 34px rgba(28,55,44,.08);
    }

    .dashboard {
        width: 100%;
        min-width: 0;
    }

    .welcome {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        margin-bottom: 25px;
    }

    .welcome h1 {
        font: 700 27px 'Playfair Display', serif;
        color: var(--text);
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .welcome p {
        margin-top: 7px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .date-label {
        padding: 11px 15px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 9px;
        color: var(--muted);
        font-size: 11px;
        white-space: nowrap;
    }

    .date-label i {
        color: var(--gold);
        margin-right: 5px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        position: relative;
        min-width: 0;
        overflow: hidden;
        padding: 21px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        box-shadow: var(--shadow);
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        border-color: rgba(198,155,98,.45);
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        margin-bottom: 15px;
        border-radius: 10px;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 19px;
    }

    .stat-card h3 {
        position: relative;
        z-index: 1;
        margin-bottom: 6px;
        color: var(--text);
        font: 700 22px 'Playfair Display', serif;
        overflow-wrap: anywhere;
    }

    .stat-card p {
        color: var(--muted);
        font-size: 11px;
    }

    .panel {
        min-width: 0;
        margin-bottom: 21px;
        padding: 23px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        box-shadow: var(--shadow);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 19px;
    }

    .panel-heading h3 {
        color: var(--text);
        font: 700 18px 'Playfair Display', serif;
    }

    .panel-heading a {
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .panel-heading a:hover {
        color: var(--gold);
    }

    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pending {
        color: #98733F;
        background: rgba(198,155,98,.14);
        border: 1px solid rgba(198,155,98,.2);
    }

    .paid {
        color: #3F7659;
        background: rgba(82,118,101,.13);
        border: 1px solid rgba(82,118,101,.2);
    }

    .overdue,
    .rejected {
        color: #B64F48;
        background: rgba(198,91,80,.11);
        border: 1px solid rgba(198,91,80,.18);
    }

    .bill-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 22px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: linear-gradient(120deg, #F0F4EE, #E5EDE5);
    }

    .bill-label {
        margin-bottom: 8px;
        color: var(--muted);
        font-size: 11px;
    }

    .bill-amount {
        margin-bottom: 8px;
        color: var(--primary);
        font-size: 27px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .bill-period,
    .due-date {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .bill-status {
        flex-shrink: 0;
        text-align: right;
    }

    .due-date {
        margin-top: 11px;
    }

    .action-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 14px;
        padding: 11px 16px;
        border: 1px solid var(--primary);
        border-radius: 8px;
        background: var(--primary);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .action-button:hover {
        background: #18372E;
        color: #fff;
        transform: translateY(-1px);
    }

    .action-button.secondary {
        background: #fff;
        color: var(--primary);
    }

    .action-button.secondary:hover {
        background: var(--surface-2);
        color: var(--primary);
    }

    .room-card {
        display: grid;
        grid-template-columns: 180px minmax(0, 1fr);
        align-items: center;
        gap: 22px;
    }

    .room-image {
        width: 100%;
        height: 145px;
        object-fit: cover;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-2);
    }

    .room-details {
        min-width: 0;
    }

    .room-details h4 {
        margin-bottom: 10px;
        color: var(--text);
        font: 700 20px 'Playfair Display', serif;
    }

    .room-details p {
        margin-bottom: 8px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .room-details p i {
        margin-right: 5px;
        color: var(--gold);
    }

    .room-features {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 14px;
        margin-top: 14px;
    }

    .room-features span {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        font-size: 10px;
    }

    .room-features i {
        color: var(--primary-light);
    }

    .room-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .available-room {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #fff;
        transition: .2s ease;
    }

    .available-room:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow);
        border-color: rgba(198,155,98,.4);
    }

    .available-room-image {
        display: block;
        width: 100%;
        height: 165px;
        object-fit: cover;
        background: var(--surface-2);
    }

    .available-room-body {
        padding: 16px;
    }

    .available-room-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
    }

    .available-room-top h4 {
        color: var(--text);
        font: 700 17px 'Playfair Display', serif;
    }

    .room-type {
        margin-top: 4px;
        color: var(--muted);
        font-size: 10px;
    }

    .room-price {
        margin: 12px 0;
        color: var(--primary);
        font-size: 16px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .room-price small {
        color: var(--muted);
        font-size: 10px;
        font-weight: 500;
    }

    .available-room-info {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 13px;
        color: var(--muted);
        font-size: 10px;
    }

    .available-room-info i {
        margin-right: 4px;
        color: var(--gold);
    }

    .room-action {
        width: 100%;
        margin-top: 15px;
    }

    .booking-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 17px;
        padding: 13px 15px;
        border: 1px solid rgba(198,155,98,.24);
        border-radius: 9px;
        background: rgba(198,155,98,.09);
        color: #80643D;
        font-size: 11px;
        line-height: 1.6;
    }

    .booking-notice i {
        margin-top: 1px;
        font-size: 15px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--border);
        border-radius: 9px;
    }

    table {
        width: 100%;
        min-width: 570px;
        border-collapse: collapse;
    }

    th {
        padding: 13px 14px;
        background: var(--surface-2);
        color: var(--primary);
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    td {
        padding: 14px;
        border-bottom: 1px solid var(--border);
        color: var(--muted);
        font-size: 11px;
        white-space: nowrap;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    tbody tr:hover {
        background: rgba(234,241,235,.55);
    }

    .empty-state {
        padding: 28px 16px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: var(--surface-2);
        color: var(--muted);
        text-align: center;
    }

    .empty-state i {
        display: block;
        margin-bottom: 10px;
        color: var(--primary-light);
        font-size: 29px;
    }

    .empty-state strong {
        display: block;
        margin-bottom: 6px;
        color: var(--text);
        font-size: 12px;
    }

    .empty-state p {
        font-size: 10px;
        line-height: 1.7;
    }

    .notification-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px 19px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-2);
    }

    .notification-summary-content {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .notification-summary-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 11px;
        background: rgba(36,72,61,.1);
        color: var(--primary);
        font-size: 19px;
    }

    .notification-summary strong {
        display: block;
        margin-bottom: 4px;
        color: var(--text);
        font-size: 12px;
    }

    .notification-summary p {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .notification-summary > a {
        flex-shrink: 0;
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    /* PERPANJANGAN MASA SEWA */

    .extension-card {
        padding: 21px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: linear-gradient(120deg, #F0F4EE, #FFFFFF);
    }

    .extension-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 17px;
    }

    .extension-info-item {
        padding: 14px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #fff;
    }

    .extension-info-item span {
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 10px;
    }

    .extension-info-item strong {
        color: var(--text);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .extension-description {
        margin-bottom: 15px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .extension-history {
        margin-top: 19px;
    }

    .extension-history h4 {
        margin-bottom: 12px;
        color: var(--text);
        font: 700 15px 'Playfair Display', serif;
    }

    .extension-note {
        margin-top: 12px;
        padding: 12px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #fff;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .extension-note strong {
        color: var(--text);
    }

    .extension-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 16px;
        border: 1px solid var(--primary);
        border-radius: 8px;
        background: var(--primary);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
        cursor: pointer;
    }

    .extension-button:hover {
        background: #18372E;
        color: #fff;
        transform: translateY(-1px);
    }

    .extension-button.disabled {
        border-color: #B8C2BA;
        background: #E5EAE5;
        color: #75817A;
        cursor: not-allowed;
        pointer-events: none;
    }

    .extension-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .extension-table th,
    .extension-table td {
        padding: 12px 14px;
        text-align: left;
        white-space: nowrap;
    }

    .extension-table th {
        background: var(--surface-2);
        color: var(--primary);
        font-size: 10px;
    }

    .extension-table td {
        border-bottom: 1px solid var(--border);
        color: var(--muted);
        font-size: 10px;
    }

    .extension-table tr:last-child td {
        border-bottom: none;
    }

    .extension-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 700;
    }

    .extension-status.menunggu {
        color: #98733F;
        background: rgba(198,155,98,.14);
    }

    .extension-status.disetujui {
        color: #3F7659;
        background: rgba(82,118,101,.13);
    }

    .extension-status.ditolak {
        color: #B64F48;
        background: rgba(198,91,80,.11);
    }

    /* PEMBERHENTIAN KONTRAK */

    .termination-card {
        padding: 21px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: linear-gradient(120deg, #F8F1EC, #FFFFFF);
    }

    .termination-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 17px;
    }

    .termination-info-item {
        min-width: 0;
        padding: 14px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #fff;
    }

    .termination-info-item span {
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 10px;
    }

    .termination-info-item strong {
        color: var(--text);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .termination-description {
        margin-bottom: 15px;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .termination-obligation {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin: 17px 0;
    }

    .termination-obligation-item {
        min-width: 0;
        padding: 13px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #fff;
    }

    .termination-obligation-item span {
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 9px;
    }

    .termination-obligation-item strong {
        color: var(--text);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .termination-note {
        margin-top: 12px;
        padding: 12px 14px;
        border: 1px solid rgba(198,155,98,.24);
        border-radius: 8px;
        background: rgba(198,155,98,.09);
        color: #80643D;
        font-size: 10px;
        line-height: 1.7;
    }

    .termination-note strong {
        color: var(--text);
    }

    .termination-form {
        margin-top: 20px;
        padding: 19px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
    }

    .termination-form h4 {
        margin-bottom: 7px;
        color: var(--text);
        font: 700 16px 'Playfair Display', serif;
    }

    .termination-form-description {
        margin-bottom: 17px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .termination-form-group {
        margin-bottom: 15px;
    }

    .termination-form-group label {
        display: block;
        margin-bottom: 7px;
        color: var(--text);
        font-size: 11px;
        font-weight: 700;
    }

    .termination-form-group label .required {
        color: var(--danger);
    }

    .termination-form-control {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 11px 13px;
        border: 1px solid var(--border);
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 11px;
        transition: .2s ease;
    }

    .termination-form-control:focus {
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(36,72,61,.08);
    }

    .termination-form-control.is-invalid {
        border-color: var(--danger);
    }

    textarea.termination-form-control {
        min-height: 115px;
        resize: vertical;
        line-height: 1.6;
    }

    .termination-form-help {
        display: block;
        margin-top: 6px;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .termination-field-error {
        display: block;
        margin-top: 6px;
        color: var(--danger);
        font-size: 10px;
    }

    .termination-error-summary {
        margin-bottom: 16px;
        padding: 12px 14px;
        border: 1px solid rgba(198,91,80,.25);
        border-radius: 8px;
        background: rgba(198,91,80,.07);
        color: #A74740;
        font-size: 10px;
        line-height: 1.7;
    }

    .termination-error-summary strong {
        display: block;
        margin-bottom: 5px;
    }

    .termination-error-summary ul {
        padding-left: 17px;
    }

    .termination-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 44px;
        padding: 12px 17px;
        border: 1px solid var(--primary);
        border-radius: 8px;
        background: var(--primary);
        color: #fff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .termination-submit:hover {
        background: #18372E;
        border-color: #18372E;
    }

    .termination-submit:focus-visible {
        outline: 3px solid rgba(36,72,61,.2);
        outline-offset: 2px;
    }

    .termination-history {
        margin-top: 19px;
    }

    .termination-history h4 {
        margin-bottom: 12px;
        color: var(--text);
        font: 700 15px 'Playfair Display', serif;
    }

    .termination-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .termination-table th,
    .termination-table td {
        padding: 12px 14px;
        text-align: left;
        white-space: nowrap;
    }

    .termination-table th {
        background: var(--surface-2);
        color: var(--primary);
        font-size: 10px;
    }

    .termination-table td {
        border-bottom: 1px solid var(--border);
        color: var(--muted);
        font-size: 10px;
    }

    .termination-table tr:last-child td {
        border-bottom: none;
    }

    .termination-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 700;
    }

    .termination-status.menunggu {
        color: #98733F;
        background: rgba(198,155,98,.14);
    }

    .termination-status.disetujui {
        color: #3F7659;
        background: rgba(82,118,101,.13);
    }

    .termination-status.ditolak {
        color: #B64F48;
        background: rgba(198,91,80,.11);
    }

    .termination-status.selesai {
        color: #3F7659;
        background: rgba(82,118,101,.13);
    }

    .footer {
        padding: 15px 0 5px;
        color: var(--muted-dark);
        font-size: 10px;
        text-align: center;
    }

    @media(max-width:1100px) {
        .stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width:760px) {
        .welcome {
            align-items: flex-start;
            flex-direction: column;
        }

        .room-list {
            grid-template-columns: 1fr;
        }

        .room-card {
            grid-template-columns: 150px minmax(0, 1fr);
            gap: 16px;
        }
    }

    @media(max-width:600px) {
        .welcome h1 { font-size: 23px; }
        .welcome p { font-size: 11px; }

        .stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .stat-card { padding: 17px; }

        .stat-icon {
            width: 38px;
            height: 38px;
            margin-bottom: 11px;
        }

        .stat-card h3 { font-size: 20px; }

        .panel {
            padding: 17px;
            margin-bottom: 15px;
        }

        .panel-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
        }

        .bill-card {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .bill-status {
            width: 100%;
            padding-top: 13px;
            border-top: 1px solid var(--border);
            text-align: left;
        }

        .bill-amount { font-size: 24px; }

        .room-card {
            grid-template-columns: 1fr;
        }

        .room-image { height: 190px; }

        .available-room-image { height: 180px; }

        .notification-summary {
            align-items: flex-start;
            flex-direction: column;
        }

        .notification-summary > a {
            margin-left: 55px;
        }

        .extension-card {
            padding: 16px;
        }

        .extension-info {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .extension-button {
            width: 100%;
        }

        .termination-card {
            padding: 16px;
        }

        .termination-info {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .termination-obligation {
            grid-template-columns: 1fr;
        }

        .termination-form {
            padding: 15px;
        }

        .termination-submit {
            width: 100%;
        }
    }

    @media(max-width:360px) {
        .panel { padding: 14px; }
        .bill-amount { font-size: 21px; }
        .welcome h1 { font-size: 21px; }
    }

    @media(prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $namaPenghuni = $user->name ?? 'Penghuni';

    $formatRupiah = function ($jumlah) {
        return 'Rp' . number_format((int) $jumlah, 0, ',', '.');
    };

    $formatTanggal = function ($tanggal) {
        return $tanggal
            ? \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y')
            : '-';
    };

    $formatPeriode = function ($periode) {
        try {
            return \Illuminate\Support\Carbon::createFromFormat('Y-m', $periode)
                ->translatedFormat('F Y');
        } catch (\Throwable $e) {
            return $periode ?? '-';
        }
    };

    $statusTagihan = [
        'belum_dibayar' => ['Belum Dibayar', 'pending'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'pending'],
        'dibayar_sebagian' => ['Dibayar Sebagian', 'pending'],
        'lunas' => ['Lunas', 'paid'],
        'terlambat' => ['Terlambat', 'overdue'],
        'dibatalkan' => ['Dibatalkan', 'rejected'],
    ];

    $statusPembayaran = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'pending'],
        'disetujui' => ['Disetujui', 'paid'],
        'ditolak' => ['Ditolak', 'rejected'],
    ];

    $statusPerpanjangan = [
        'menunggu' => ['Menunggu Persetujuan', 'menunggu'],
        'disetujui' => ['Disetujui', 'disetujui'],
        'ditolak' => ['Ditolak', 'ditolak'],
    ];

    $statusPemberhentian = [
        'menunggu' => ['Menunggu Persetujuan', 'menunggu'],
        'disetujui' => ['Disetujui', 'disetujui'],
        'ditolak' => ['Ditolak', 'ditolak'],
        'selesai' => ['Selesai', 'selesai'],
    ];

    $statusTagihanSaatIni = $tagihanUtama
        ? ($statusTagihan[$tagihanUtama->status] ?? ['Tidak diketahui', 'pending'])
        : null;

    /*
     * Booking yang masih berjalan:
     * - Booking menunggu persetujuan.
     * - Booking disetujui dengan tanggal keluar belum lewat.
     */
    $punyaBookingBerjalan = (bool) $bookingMenunggu;

    if (
        !$punyaBookingBerjalan
        && $bookingTerakhir
        && $bookingTerakhir->status === 'disetujui'
    ) {
        $tanggalKeluarTerakhir = $bookingTerakhir->tanggal_keluar;

        $punyaBookingBerjalan = !$tanggalKeluarTerakhir
            || \Illuminate\Support\Carbon::parse($tanggalKeluarTerakhir)
                ->endOfDay()
                ->gte(today());
    }

    $jumlahNotifikasiBelumDibaca = $user->unreadNotifications()->count();

    $fasilitasIkon = [
        'wifi' => 'bi-wifi',
        'internet' => 'bi-wifi',
        'ac' => 'bi-snow',
        'pendingin ruangan' => 'bi-snow',
        'kamar mandi' => 'bi-droplet',
        'lemari' => 'bi-door-closed',
        'kasur' => 'bi-house',
        'meja' => 'bi-table',
        'kursi' => 'bi-chair',
        'televisi' => 'bi-tv',
        'tv' => 'bi-tv',
        'parkir' => 'bi-car-front',
        'cctv' => 'bi-camera-video',
        'dapur' => 'bi-cup-hot',
        'air bersih' => 'bi-droplet',
        'laundry' => 'bi-basket',
    ];

    $getFasilitasNama = function ($fasilitas) {
        if (is_array($fasilitas)) {
            return $fasilitas['nama'] ?? $fasilitas['name'] ?? 'Fasilitas';
        }

        return is_string($fasilitas) ? $fasilitas : 'Fasilitas';
    };

    $getFasilitasIkon = function ($nama) use ($fasilitasIkon) {
        $key = \Illuminate\Support\Str::lower($nama);

        foreach ($fasilitasIkon as $kataKunci => $ikon) {
            if (str_contains($key, $kataKunci)) {
                return $ikon;
            }
        }

        return 'bi-check-circle';
    };
@endphp

<div class="dashboard">

    {{-- WELCOME --}}
    <section class="welcome">
        <div>
            <h1>Halo, {{ $namaPenghuni }}!</h1>
            <p>Selamat datang kembali di Dashboard Penghuni KosHaven.</p>
        </div>

        <div class="date-label">
            <i class="bi bi-calendar3"></i>
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </section>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="booking-notice" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="termination-error-summary" role="alert">
            <strong>
                <i class="bi bi-exclamation-circle"></i>
                Proses belum berhasil.
            </strong>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-door-open"></i>
            </div>
            <h3>{{ $kamar?->nomor_kamar ?? 'Belum ada' }}</h3>
            <p>Nomor Kamar</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <h3>
                {{ $tagihanUtama ? $formatRupiah($tagihanUtama->jumlah) : 'Belum ada' }}
            </h3>
            <p>Tagihan Bulan Ini</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-bell"></i>
            </div>
            <h3>{{ $jumlahNotifikasiBelumDibaca }}</h3>
            <p>Notifikasi Belum Dibaca</p>
        </div>
    </section>

    {{-- TAGIHAN BULANAN --}}
    <section class="panel" id="tagihan">
        <div class="panel-heading">
            <h3>Tagihan Bulanan</h3>

            <a href="{{ route('penghuni.tagihan.index') }}">
                Lihat Semua Tagihan
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if($tagihanUtama)
            <div class="bill-card">
                <div>
                    <p class="bill-label">
                        Total tagihan periode {{ $formatPeriode($tagihanUtama->periode) }}
                    </p>

                    <h2 class="bill-amount">
                        {{ $formatRupiah($tagihanUtama->jumlah) }}
                    </h2>

                    <p class="bill-period">
                        <i class="bi bi-calendar3"></i>
                        Periode {{ $formatPeriode($tagihanUtama->periode) }}
                    </p>
                </div>

                <div class="bill-status">
                    <span class="status {{ $statusTagihanSaatIni[1] }}">
                        {{ $statusTagihanSaatIni[0] }}
                    </span>

                    <p class="due-date">
                        <i class="bi bi-clock"></i>
                        Jatuh tempo:
                        {{ $formatTanggal($tagihanUtama->tanggal_jatuh_tempo) }}
                    </p>

                    <a href="{{ route('penghuni.tagihan.index') }}" class="action-button">
                        <i class="bi bi-receipt"></i>
                        Lihat Informasi Tagihan
                    </a>
                </div>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-receipt"></i>
                <strong>Belum Ada Tagihan</strong>
                <p>Tagihan pembayaran akan ditampilkan di sini setelah tersedia.</p>
            </div>
        @endif
    </section>

    {{-- KAMAR SAYA --}}
    <section class="panel" id="kamar">
        <div class="panel-heading">
            <h3>Kamar Saya</h3>

            @if($bookingAktif && $kamar)
                <span class="status paid">Sedang Ditempati</span>
            @elseif($bookingMenunggu)
                <span class="status pending">Menunggu Persetujuan</span>
            @else
                <span class="status pending">Belum Memiliki Kamar Aktif</span>
            @endif
        </div>

        @if($bookingAktif && $kamar)
            <div class="room-card">
                @if($kamar->foto)
                    <img
                        src="{{ asset('storage/' . $kamar->foto) }}"
                        alt="Foto Kamar {{ $kamar->nomor_kamar }}"
                        class="room-image"
                        onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80';"
                    >
                @else
                    <img
                        src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80"
                        alt="Interior kamar kos"
                        class="room-image"
                    >
                @endif

                <div class="room-details">
                    <h4>Kamar {{ $kamar->nomor_kamar }}</h4>

                    <p>
                        <i class="bi bi-geo-alt"></i>
                        KosHaven
                    </p>

                    <p>
                        <i class="bi bi-cash"></i>
                        Harga sewa: {{ $formatRupiah($kamar->harga) }} / bulan
                    </p>

                    <p>
                        <i class="bi bi-calendar3"></i>
                        Tanggal masuk: {{ $formatTanggal($bookingAktif->tanggal_masuk) }}
                    </p>

                    <p>
                        <i class="bi bi-house-check"></i>
                        Status:
                        {{ $kamar->status === 'maintenance'
                            ? 'Maintenance'
                            : ($kamar->status === 'terisi' ? 'Terisi' : 'Tersedia') }}
                    </p>

                    <div class="room-features">
                        <span>
                            <i class="bi bi-people"></i>
                            Kapasitas {{ $kamar->kapasitas }} orang
                        </span>

                        <span>
                            <i class="bi bi-droplet"></i>
                            {{ $kamar->jenis_kamar_mandi === 'dalam_kamar'
                                ? 'Kamar Mandi Dalam'
                                : 'Kamar Mandi Bersama' }}
                        </span>

                        @foreach(array_slice($fasilitasKamar, 0, 5) as $fasilitas)
                            @php
                                $namaFasilitas = $getFasilitasNama($fasilitas);
                                $ikonFasilitas = $getFasilitasIkon($namaFasilitas);
                            @endphp

                            <span>
                                <i class="bi {{ $ikonFasilitas }}"></i>
                                {{ $namaFasilitas }}
                            </span>
                        @endforeach
                    </div>

                    <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:14px;">
                        <a href="{{ route('penghuni.kamar.index') }}" class="action-button secondary">
                            Lihat Detail Kamar
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#perpanjangan" class="action-button" style="background:var(--primary);color:#fff;">
                            <i class="bi bi-calendar-plus"></i>
                            Perpanjangan Masa Sewa
                        </a>

                        <a href="#pemberhentian" class="action-button" style="background:#C65B50;color:#fff;border-color:#C65B50;">
                            <i class="bi bi-x-octagon"></i>
                            Pembatalan Kontrak Sewa
                        </a>
                    </div>
                </div>
            </div>

        @elseif($bookingMenunggu)
            <div class="empty-state">
                <i class="bi bi-hourglass-split"></i>

                <strong>Booking Sedang Diproses</strong>

                <p>
                    Pengajuan kamar
                    {{ $bookingMenunggu->kamar?->nomor_kamar
                        ? 'nomor ' . $bookingMenunggu->kamar->nomor_kamar
                        : '' }}
                    sedang menunggu persetujuan Admin atau Petugas.
                </p>

                <a href="{{ route('penghuni.kamar.index') }}" class="action-button">
                    <i class="bi bi-info-circle"></i>
                    Lihat Informasi Booking
                </a>

                {{-- PEMBATALAN BOOKING --}}
                @if($bookingMenunggu->status === 'menunggu')
                    <form
                        action="{{ route('penghuni.kamar.booking.batalkan', $bookingMenunggu->id) }}"
                        method="POST"
                        style="margin-top: 12px;"
                        onsubmit="return confirm('Apakah kamu yakin ingin membatalkan booking kamar ini?');"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="extension-button"
                            style="background:#C65B50;border-color:#C65B50;width:100%;"
                        >
                            <i class="bi bi-x-circle"></i>
                            Batalkan Booking
                        </button>
                    </form>
                @endif
            </div>

        @else
            <div class="empty-state">
                <i class="bi bi-door-open"></i>
                <strong>Belum Ada Kamar Aktif</strong>
                <p>
                    Informasi kamar akan muncul setelah booking kamu disetujui
                    oleh Admin atau Petugas.
                </p>

                <a href="{{ route('penghuni.kamar.index') }}" class="action-button">
                    Jelajahi Kamar
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif
    </section>

    {{-- PERPANJANGAN MASA SEWA --}}
    <section class="panel" id="perpanjangan">
        <div class="panel-heading">
            <h3>Perpanjangan Masa Sewa</h3>

            @if($pengajuanPerpanjanganMenunggu ?? false)
                <span class="status pending">Menunggu Persetujuan</span>
            @elseif(isset($pengajuanPerpanjanganDisetujuiTerbaru) && $pengajuanPerpanjanganDisetujuiTerbaru)
                <span class="status paid">Perpanjangan Disetujui</span>
            @elseif(isset($kontrakPenghuni) && $kontrakPenghuni)
                <span class="status paid">Kontrak Aktif</span>
            @else
                <span class="status pending">Belum Ada Kontrak Aktif</span>
            @endif
        </div>

        @if(isset($kontrakPenghuni) && $kontrakPenghuni)
            <div class="extension-card">

                <div class="extension-info">
                    <div class="extension-info-item">
                        <span>Nomor Kamar</span>
                        <strong>
                            {{ $kontrakPenghuni->kamar?->nomor_kamar ?? '-' }}
                        </strong>
                    </div>

                    <div class="extension-info-item">
                        <span>Tanggal Mulai Kontrak</span>
                        <strong>
                            {{ $formatTanggal($kontrakPenghuni->tanggal_mulai) }}
                        </strong>
                    </div>

                    <div class="extension-info-item">
                        <span>Tanggal Akhir Kontrak</span>
                        <strong>
                            {{ $formatTanggal($kontrakPenghuni->tanggal_akhir) }}
                        </strong>
                    </div>

                    <div class="extension-info-item">
                        <span>Status Kontrak</span>
                        <strong>
                            {{ ucfirst($kontrakPenghuni->status) }}
                        </strong>
                    </div>
                </div>

                <p class="extension-description">
                    Kamu dapat mengajukan perpanjangan masa sewa tanpa perlu
                    melakukan booking kamar kembali. Pengajuan akan diperiksa
                    dan disetujui terlebih dahulu oleh Admin.
                </p>

                @if(!($pengajuanPerpanjanganMenunggu ?? false) && isset($pengajuanPerpanjanganDisetujuiTerbaru) && $pengajuanPerpanjanganDisetujuiTerbaru)
                    <div class="booking-notice" style="background:rgba(82,118,101,.12);border-color:rgba(82,118,101,.32);color:#203D35;margin-bottom:14px;">
                        <i class="bi bi-check-circle-fill" style="color:#2E7D5B;"></i>
                        <span>
                            <strong>Perpanjangan Masa Sewa Disetujui!</strong>
                            Masa sewa telah diperpanjang <strong>{{ $pengajuanPerpanjanganDisetujuiTerbaru->durasi_bulan }} bulan</strong>
                            hingga <strong>{{ $formatTanggal($kontrakPenghuni->tanggal_akhir) }}</strong>.
                            @if(!empty($pengajuanPerpanjanganDisetujuiTerbaru->catatan_admin))
                                Catatan Admin: {{ $pengajuanPerpanjanganDisetujuiTerbaru->catatan_admin }}
                            @endif
                        </span>
                    </div>
                @endif

                @if($pengajuanPerpanjanganMenunggu ?? false)
                    <div class="booking-notice">
                        <i class="bi bi-hourglass-split"></i>
                        <span>
                            Pengajuan perpanjanganmu sedang menunggu persetujuan Admin.
                            Kamu belum dapat membuat pengajuan baru sampai pengajuan
                            sebelumnya selesai diproses.
                        </span>
                    </div>

                    <span class="extension-button disabled" aria-disabled="true">
                        <i class="bi bi-clock-history"></i>
                        Pengajuan Sedang Diproses
                    </span>

                @elseif($bisaAjukanPerpanjangan ?? false)

                    {{-- FORM PENGAJUAN PERPANJANGAN --}}
                    <form
                        action="{{ route('penghuni.perpanjangan.store') }}"
                        method="POST"
                        class="termination-form"
                    >
                        @csrf

                        <h4>Formulir Perpanjangan Masa Sewa</h4>

                        <p class="termination-form-description">
                            Isi formulir berikut untuk mengajukan perpanjangan masa sewa.
                            Pengajuan akan diperiksa dan disetujui terlebih dahulu oleh Admin.
                        </p>

                        @if($errors->has('durasi_bulan') || $errors->has('catatan_penghuni'))
                            <div class="termination-error-summary" role="alert">
                                <strong>
                                    <i class="bi bi-exclamation-circle"></i>
                                    Pengajuan belum dapat dikirim.
                                </strong>

                                <ul>
                                    @error('durasi_bulan')
                                        <li>{{ $message }}</li>
                                    @enderror

                                    @error('catatan_penghuni')
                                        <li>{{ $message }}</li>
                                    @enderror
                                </ul>
                            </div>
                        @endif

                        <div class="termination-form-group">
                            <label for="durasi_bulan">
                                Durasi Perpanjangan
                                <span class="required">*</span>
                            </label>

                            <select
                                name="durasi_bulan"
                                id="durasi_bulan"
                                class="termination-form-control @error('durasi_bulan') is-invalid @enderror"
                                required
                            >
                                <option value="">Pilih durasi perpanjangan</option>

                                <option value="1" {{ old('durasi_bulan') == '1' ? 'selected' : '' }}>
                                    1 Bulan
                                </option>

                                <option value="2" {{ old('durasi_bulan') == '2' ? 'selected' : '' }}>
                                    2 Bulan
                                </option>

                                <option value="3" {{ old('durasi_bulan') == '3' ? 'selected' : '' }}>
                                    3 Bulan
                                </option>

                                <option value="6" {{ old('durasi_bulan') == '6' ? 'selected' : '' }}>
                                    6 Bulan
                                </option>

                                <option value="12" {{ old('durasi_bulan') == '12' ? 'selected' : '' }}>
                                    12 Bulan
                                </option>
                            </select>

                            @error('durasi_bulan')
                                <span class="termination-field-error">{{ $message }}</span>
                            @enderror

                            <small class="termination-form-help">
                                Pilih berapa lama kamu ingin memperpanjang masa sewa.
                            </small>
                        </div>

                        <div class="termination-form-group">
                            <label for="catatan_penghuni">
                                Catatan Tambahan
                            </label>

                            <textarea
                                name="catatan_penghuni"
                                id="catatan_penghuni"
                                class="termination-form-control @error('catatan_penghuni') is-invalid @enderror"
                                placeholder="Tuliskan catatan tambahan jika ada..."
                                maxlength="1000"
                            >{{ old('catatan_penghuni') }}</textarea>

                            @error('catatan_penghuni')
                                <span class="termination-field-error">{{ $message }}</span>
                            @enderror

                            <small class="termination-form-help">
                                Opsional, maksimal 1.000 karakter.
                            </small>
                        </div>

                        <div class="extension-note">
                            <strong>Informasi:</strong>
                            Pengajuan perpanjangan belum otomatis memperpanjang kontrak.
                            Perpanjangan berlaku setelah mendapatkan persetujuan Admin.
                        </div>

                        <button
                            type="submit"
                            class="termination-submit"
                            onclick="return confirm('Yakin ingin mengirim pengajuan perpanjangan masa sewa?')"
                        >
                            <i class="bi bi-calendar-plus"></i>
                            Kirim Pengajuan Perpanjangan
                        </button>
                    </form>

                @else
                    <div class="booking-notice">
                        <i class="bi bi-info-circle"></i>
                        <span>
                            Saat ini kontrakmu belum memenuhi kondisi untuk mengajukan
                            perpanjangan melalui dashboard. Periksa apakah terdapat
                            pengajuan pemberhentian yang masih diproses.
                        </span>
                    </div>
                @endif
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <strong>Belum Ada Kontrak Aktif</strong>
                <p>
                    Informasi perpanjangan masa sewa akan muncul setelah
                    kamu memiliki kontrak sewa yang aktif.
                </p>
            </div>
        @endif

        {{-- RIWAYAT PENGAJUAN PERPANJANGAN --}}
        <div class="extension-history">
            <h4>Riwayat Pengajuan</h4>

            @if(isset($riwayatPerpanjangan) && $riwayatPerpanjangan->isNotEmpty())
                <div class="table-wrapper">
                    <table class="extension-table">
                        <thead>
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <th>Kamar</th>
                                <th>Akhir Kontrak Sebelumnya</th>
                                <th>Tanggal Akhir Diajukan</th>
                                <th>Durasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($riwayatPerpanjangan as $pengajuan)
                                @php
                                    $statusPengajuan = $statusPerpanjangan[$pengajuan->status]
                                        ?? ['Tidak diketahui', 'menunggu'];
                                @endphp

                                <tr>
                                    <td>{{ $formatTanggal($pengajuan->created_at) }}</td>
                                    <td>{{ $pengajuan->contract?->kamar?->nomor_kamar ?? '-' }}</td>
                                    <td>{{ $formatTanggal($pengajuan->tanggal_akhir_sebelumnya) }}</td>
                                    <td>{{ $formatTanggal($pengajuan->tanggal_akhir_diajukan) }}</td>
                                    <td>{{ $pengajuan->durasi_bulan }} bulan</td>
                                    <td>
                                        <span class="extension-status {{ $statusPengajuan[1] }}">
                                            {{ $statusPengajuan[0] }}
                                        </span>
                                    </td>
                                </tr>

                                @if($pengajuan->status === 'ditolak' && $pengajuan->catatan_admin)
                                    <tr>
                                        <td colspan="6">
                                            <strong>Catatan Admin:</strong>
                                            {{ $pengajuan->catatan_admin }}
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-calendar2-check"></i>
                    <strong>Belum Ada Riwayat Pengajuan</strong>
                    <p>
                        Riwayat pengajuan perpanjangan masa sewa akan ditampilkan di sini.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- PEMBERHENTIAN KONTRAK --}}
    <section class="panel" id="pemberhentian">
        <div class="panel-heading">
            <h3>Pengajuan Pemberhentian Kontrak</h3>

            @if($pengajuanPemberhentianMenunggu ?? false)
                <span class="status pending">Menunggu Persetujuan</span>
            @elseif(isset($pengajuanPemberhentianDisetujui) && $pengajuanPemberhentianDisetujui)
                <span class="status paid">Disetujui — Menunggu Check-out</span>
            @elseif(isset($kontrakPenghuni) && $kontrakPenghuni)
                <span class="status paid">Kontrak Aktif</span>
            @else
                <span class="status pending">Belum Ada Kontrak Aktif</span>
            @endif
        </div>

        @if(isset($kontrakPenghuni) && $kontrakPenghuni)
            <div class="termination-card">
                <div class="termination-info">
                    <div class="termination-info-item">
                        <span>Nomor Kamar</span>
                        <strong>{{ $kontrakPenghuni->kamar?->nomor_kamar ?? '-' }}</strong>
                    </div>

                    <div class="termination-info-item">
                        <span>Tanggal Mulai Kontrak</span>
                        <strong>{{ $formatTanggal($kontrakPenghuni->tanggal_mulai) }}</strong>
                    </div>

                    <div class="termination-info-item">
                        <span>Tanggal Akhir Kontrak</span>
                        <strong>{{ $formatTanggal($kontrakPenghuni->tanggal_akhir) }}</strong>
                    </div>

                    <div class="termination-info-item">
                        <span>Status Kontrak</span>
                        <strong>{{ ucfirst($kontrakPenghuni->status) }}</strong>
                    </div>
                </div>

                <p class="termination-description">
                    Jika ingin mengakhiri masa sewa sebelum tanggal kontrak berakhir,
                    kamu dapat mengajukan pemberhentian kontrak kepada Admin.
                    Pengajuan akan diperiksa terlebih dahulu sebelum mendapatkan keputusan.
                </p>

                <div class="termination-note">
                    <strong>Informasi penting:</strong>
                    Pengajuan pemberhentian tidak otomatis menghapus kewajiban pembayaran
                    sewa. Kewajiban sewa tetap dihitung sesuai ketentuan kontrak sampai
                    tanggal akhir kontrak. Kontrak baru dapat diselesaikan setelah
                    pengajuan disetujui dan seluruh kewajiban pembayaran dilunasi.
                </div>

                @if($pengajuanPemberhentianMenunggu ?? false)
                    <div class="booking-notice">
                        <i class="bi bi-hourglass-split"></i>
                        <span>
                            Pengajuan pemberhentian kontrakmu sedang menunggu persetujuan Admin.
                            Kamu belum dapat membuat pengajuan baru sampai proses sebelumnya selesai.
                        </span>
                    </div>

                    <button type="button" class="extension-button disabled" disabled>
                        <i class="bi bi-clock-history"></i>
                        Menunggu Persetujuan Admin
                    </button>

                @elseif(isset($pengajuanPemberhentianDisetujui) && $pengajuanPemberhentianDisetujui)
                    <div class="booking-notice" style="background:rgba(82,118,101,.12);border-color:rgba(82,118,101,.32);color:#203D35;">
                        <i class="bi bi-check-circle-fill" style="color:#2E7D5B;"></i>
                        <span>
                            <strong>Pengajuan Pemberhentian Kontrak Disetujui!</strong>
                            Rencana tanggal keluar: <strong>{{ $formatTanggal($pengajuanPemberhentianDisetujui->tanggal_pengajuan_keluar) }}</strong>.
                            Silakan pastikan seluruh tagihan lunas agar Admin dapat menyelesaikan proses check-out.
                            @if(!empty($pengajuanPemberhentianDisetujui->catatan_admin))
                                Catatan Admin: {{ $pengajuanPemberhentianDisetujui->catatan_admin }}
                            @endif
                        </span>
                    </div>

                    <button type="button" class="extension-button disabled" disabled>
                        <i class="bi bi-box-arrow-right"></i>
                        Disetujui — Menunggu Proses Check-out
                    </button>

                @elseif($bisaAjukanPemberhentian ?? false)
                    {{-- FORM PENGAJUAN PEMBERHENTIAN --}}
                    <form
                        action="{{ route('penghuni.pemberhentian.store') }}"
                        method="POST"
                        class="termination-form"
                    >
                        @csrf

                        <h4>Formulir Pengajuan Pemberhentian</h4>

                        <p class="termination-form-description">
                            Lengkapi informasi berikut untuk mengajukan pemberhentian
                            kontrak. Pengajuan akan dikirim kepada Admin untuk diperiksa.
                        </p>

                        @if($errors->has('tanggal_pengajuan_keluar') || $errors->has('alasan_penghentian'))
                            <div class="termination-error-summary" role="alert">
                                <strong>
                                    <i class="bi bi-exclamation-circle"></i>
                                    Pengajuan belum dapat dikirim.
                                </strong>

                                <ul>
                                    @error('tanggal_pengajuan_keluar')
                                        <li>{{ $message }}</li>
                                    @enderror

                                    @error('alasan_penghentian')
                                        <li>{{ $message }}</li>
                                    @enderror
                                </ul>
                            </div>
                        @endif

                        <div class="termination-form-group">
                            <label for="tanggal_pengajuan_keluar">
                                Tanggal Rencana Keluar
                                <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                id="tanggal_pengajuan_keluar"
                                name="tanggal_pengajuan_keluar"
                                class="termination-form-control @error('tanggal_pengajuan_keluar') is-invalid @enderror"
                                value="{{ old('tanggal_pengajuan_keluar') }}"
                                min="{{ today()->toDateString() }}"
                                @if($kontrakPenghuni->tanggal_akhir)
                                    max="{{ \Illuminate\Support\Carbon::parse($kontrakPenghuni->tanggal_akhir)->toDateString() }}"
                                @endif
                                required
                            >

                            @error('tanggal_pengajuan_keluar')
                                <span class="termination-field-error">{{ $message }}</span>
                            @enderror

                            <small class="termination-form-help">
                                Pilih tanggal rencana keluar. Tanggal tidak boleh sebelum hari ini
                                atau melewati tanggal akhir kontrak.
                            </small>
                        </div>

                        <div class="termination-form-group">
                            <label for="alasan_penghentian">
                                Alasan Pemberhentian Kontrak
                                <span class="required">*</span>
                            </label>

                            <textarea
                                id="alasan_penghentian"
                                name="alasan_penghentian"
                                class="termination-form-control @error('alasan_penghentian') is-invalid @enderror"
                                placeholder="Jelaskan alasan kamu ingin mengakhiri kontrak sewa..."
                                minlength="10"
                                maxlength="1000"
                                required
                            >{{ old('alasan_penghentian') }}</textarea>

                            @error('alasan_penghentian')
                                <span class="termination-field-error">{{ $message }}</span>
                            @enderror

                            <small class="termination-form-help">
                                Minimal 10 karakter dan maksimal 1.000 karakter.
                            </small>
                        </div>

                        <div class="termination-note">
                            <strong>Perlu diperhatikan:</strong>
                            Mengirim formulir ini belum berarti kontrak langsung berakhir.
                            Kamu tetap memiliki kewajiban sewa sesuai masa kontrak.
                            Pengakhiran kontrak hanya dapat diselesaikan setelah
                            persetujuan Admin dan seluruh kewajiban pembayaran terpenuhi.
                        </div>

                        <button
                            type="submit"
                            class="termination-submit"
                            onclick="return confirm('Yakin ingin mengirim pengajuan pemberhentian kontrak?')"
                        >
                            <i class="bi bi-send"></i>
                            Kirim Pengajuan Pemberhentian
                        </button>
                    </form>

                @else
                    <div class="booking-notice">
                        <i class="bi bi-info-circle"></i>
                        <span>
                            Saat ini kamu belum dapat mengajukan pemberhentian kontrak.
                            Pastikan tidak ada pengajuan perpanjangan atau pemberhentian
                            lain yang masih diproses.
                        </span>
                    </div>

                    <button type="button" class="extension-button disabled" disabled>
                        <i class="bi bi-lock"></i>
                        Pengajuan Belum Dapat Dilakukan
                    </button>
                @endif
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <strong>Belum Ada Kontrak Aktif</strong>
                <p>
                    Fitur pemberhentian kontrak dapat digunakan setelah
                    kamu memiliki kontrak sewa yang aktif.
                </p>
            </div>
        @endif

        {{-- RIWAYAT PEMBERHENTIAN KONTRAK --}}
        <div class="termination-history">
            <h4>Riwayat Pengajuan Pemberhentian</h4>

            @if(isset($riwayatPemberhentian) && $riwayatPemberhentian->isNotEmpty())
                <div class="table-wrapper">
                    <table class="termination-table">
                        <thead>
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <th>Kamar</th>
                                <th>Tanggal Keluar Diajukan</th>
                                <th>Total Kewajiban</th>
                                <th>Sudah Dibayar</th>
                                <th>Sisa Kewajiban</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($riwayatPemberhentian as $pengajuan)
                                @php
                                    $statusPengajuan =
                                        $statusPemberhentian[$pengajuan->status]
                                        ?? ['Tidak diketahui', 'menunggu'];
                                @endphp

                                <tr>
                                    <td>{{ $formatTanggal($pengajuan->created_at) }}</td>
                                    <td>{{ $pengajuan->contract?->kamar?->nomor_kamar ?? '-' }}</td>
                                    <td>{{ $formatTanggal($pengajuan->tanggal_pengajuan_keluar) }}</td>
                                    <td>{{ $formatRupiah($pengajuan->total_kewajiban_sewa) }}</td>
                                    <td>{{ $formatRupiah($pengajuan->total_sudah_dibayar) }}</td>
                                    <td>{{ $formatRupiah($pengajuan->sisa_kewajiban) }}</td>
                                    <td>
                                        <span class="termination-status {{ $statusPengajuan[1] }}">
                                            {{ $statusPengajuan[0] }}
                                        </span>
                                    </td>
                                </tr>

                                @if($pengajuan->alasan_penghentian)
                                    <tr>
                                        <td colspan="7">
                                            <strong>Alasan Penghentian:</strong>
                                            {{ $pengajuan->alasan_penghentian }}
                                        </td>
                                    </tr>
                                @endif

                                @if($pengajuan->catatan_admin)
                                    <tr>
                                        <td colspan="7">
                                            <strong>Catatan Admin:</strong>
                                            {{ $pengajuan->catatan_admin }}
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="bi bi-file-earmark-text"></i>
                    <strong>Belum Ada Riwayat Pengajuan</strong>
                    <p>
                        Riwayat pengajuan pemberhentian kontrak akan ditampilkan
                        di sini setelah kamu mengajukan pemberhentian masa sewa.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- DAFTAR KAMAR TERSEDIA --}}
    <section class="panel" id="daftar-kamar">
        <div class="panel-heading">
            <h3>Daftar Kamar Tersedia</h3>

            <a href="{{ route('penghuni.kamar.index') }}">
                Lihat Daftar Kamar
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if($kamarsTersedia->isNotEmpty())
            <div class="room-list">
                @foreach($kamarsTersedia as $kamarTersedia)
                    <article class="available-room">
                        @if($kamarTersedia->foto)
                            <img
                                src="{{ asset('storage/' . $kamarTersedia->foto) }}"
                                alt="Foto Kamar {{ $kamarTersedia->nomor_kamar }}"
                                class="available-room-image"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80';"
                            >
                        @else
                            <img
                                src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80"
                                alt="Interior kamar kos"
                                class="available-room-image"
                                loading="lazy"
                            >
                        @endif

                        <div class="available-room-body">
                            <div class="available-room-top">
                                <div>
                                    <h4>Kamar {{ $kamarTersedia->nomor_kamar }}</h4>
                                    <p class="room-type">
                                        {{ $kamarTersedia->tipe ?: 'Tipe kamar' }}
                                    </p>
                                </div>

                                <span class="status paid">Tersedia</span>
                            </div>

                            <div class="room-price">
                                {{ $formatRupiah($kamarTersedia->harga) }}
                                <small>/ bulan</small>
                            </div>

                            <div class="available-room-info">
                                <span>
                                    <i class="bi bi-layers"></i>
                                    Lantai {{ $kamarTersedia->lantai ?? '-' }}
                                </span>

                                <span>
                                    <i class="bi bi-people"></i>
                                    Kapasitas {{ $kamarTersedia->kapasitas }} orang
                                </span>

                                <span>
                                    <i class="bi bi-droplet"></i>
                                    {{ $kamarTersedia->jenis_kamar_mandi === 'dalam_kamar'
                                        ? 'Kamar mandi dalam'
                                        : 'Kamar mandi bersama' }}
                                </span>
                            </div>

                            @if($punyaBookingBerjalan)
                                <div class="booking-notice">
                                    <i class="bi bi-info-circle"></i>
                                    <span>
                                        Kamu masih memiliki booking atau masa sewa yang berjalan.
                                        Selesaikan proses tersebut sebelum mengajukan booking kamar baru.
                                    </span>
                                </div>
                            @else
                                <a
                                    href="{{ route('penghuni.kamar.index') }}"
                                    class="action-button room-action">
                                    Lihat dan Pilih Kamar
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div style="text-align:center;margin-top:19px">
                <a href="{{ route('penghuni.kamar.index') }}" class="action-button secondary">
                    Lihat Semua Kamar
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-house-x"></i>
                <strong>Belum Ada Kamar Tersedia</strong>
                <p>
                    Saat ini belum ada kamar yang tersedia.
                    Silakan periksa kembali nanti.
                </p>
            </div>
        @endif
    </section>

    {{-- RIWAYAT PEMBAYARAN --}}
    <section class="panel" id="riwayat">
        <div class="panel-heading">
            <h3>Riwayat Pembayaran</h3>

            <a href="{{ route('penghuni.riwayat.index') }}">
                Lihat Semua Riwayat
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Tanggal Bayar</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayatPembayaran as $pembayaran)
                        @php
                            $statusBayar = $statusPembayaran[$pembayaran->status]
                                ?? ['Tidak diketahui', 'pending'];

                            $namaMetode = match ($pembayaran->metode_pembayaran) {
                                'transfer' => 'Transfer Bank',
                                'qris' => 'QRIS',
                                'tunai' => 'Tunai',
                                default => ucfirst($pembayaran->metode_pembayaran ?? '-'),
                            };
                        @endphp

                        <tr>
                            <td>
                                {{ $pembayaran->tagihan
                                    ? $formatPeriode($pembayaran->tagihan->periode)
                                    : '-' }}
                            </td>

                            <td>
                                {{ $formatTanggal($pembayaran->tanggal_pembayaran) }}
                            </td>

                            <td>
                                {{ $formatRupiah($pembayaran->jumlah_bayar) }}
                            </td>

                            <td>{{ $namaMetode }}</td>

                            <td>
                                <span class="status {{ $statusBayar[1] }}">
                                    {{ $statusBayar[0] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:30px">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    <section class="panel" id="notifikasi">
        <div class="panel-heading">
            <h3>Notifikasi</h3>
        </div>

        <div class="notification-summary">
            <div class="notification-summary-content">
                <div class="notification-summary-icon">
                    <i class="bi bi-bell"></i>
                </div>

                <div>
                    <strong>
                        @if($jumlahNotifikasiBelumDibaca > 0)
                            Kamu memiliki {{ $jumlahNotifikasiBelumDibaca }} notifikasi belum dibaca.
                        @else
                            Tidak ada notifikasi baru.
                        @endif
                    </strong>

                    <p>
                        Periksa informasi booking, pembayaran, dan pemberitahuan terbaru dari KosHaven.
                    </p>
                </div>
            </div>

            <a href="{{ route('penghuni.notifications.index') }}">
                Buka Notifikasi
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </section>

    <footer class="footer">
        © {{ date('Y') }} KosHaven. Sistem Manajemen Kos.
    </footer>
</div>
@endsection
