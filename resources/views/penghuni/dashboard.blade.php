<<<<<<< HEAD
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard User - KosHaven</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --orange: #F48120;
            --amber: #F9B916;
            --teal-mid: #2A7289;
            --teal-deep: #1B5568;
            --aqua: #3AB8BA;
            --teal: #289698;
            --white: #FFFFFF;
            --canvas: #F4F8F9;
            --muted: #527482;
            --border: rgba(27, 85, 104, .11);
            --shadow: 0 6px 24px rgba(27, 85, 104, .06);
            --sidebar-w: 256px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        [hidden] { display: none !important; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--canvas);
            color: var(--teal-deep);
            min-height: 100vh;
            overflow-x: hidden;
        }
        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; cursor: pointer; }

        /* SIDEBAR (#1B5568) */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            height: 100dvh;
            background: var(--teal-deep);
            color: var(--white);
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 16px 20px;
            display: flex;
            flex-direction: column;
            z-index: 200;
            overflow-y: auto;
            transition: transform .22s ease-out;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, .14);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--orange), var(--amber));
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(244, 129, 32, .32);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--white);
            line-height: 1.1;
        }

        .brand-sub {
            display: block;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, .72);
            margin-top: 3px;
        }

        .menu-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: rgba(255, 255, 255, .55);
            padding: 22px 12px 10px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: rgba(255, 255, 255, .82);
            font-size: 13.5px;
            font-weight: 500;
            transition: background .18s ease, color .18s ease;
        }

        .menu a i { font-size: 17px; width: 20px; text-align: center; }

        .menu a:hover {
            background: rgba(255, 255, 255, .11);
            color: var(--white);
        }

        .menu a.active {
            background: var(--teal-mid);
            color: var(--white);
            font-weight: 700;
            box-shadow: inset 3px 0 0 var(--amber);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, .14);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 6px 8px 14px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--white);
            color: var(--teal-deep);
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-info strong {
            display: block;
            font-size: 13.5px;
            color: var(--white);
        }

        .user-info small {
            display: block;
            font-size: 11px;
            color: rgba(255, 255, 255, .74);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(27, 85, 104, .45);
            z-index: 150;
        }
        .sidebar-overlay.show { display: block; }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR (#FFFFFF) */
        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }

        .topbar-left > div {
            min-width: 0;
        }

        .menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--canvas);
            color: var(--teal-deep);
            font-size: 20px;
            align-items: center;
            justify-content: center;
        }

        .topbar h2 {
            font-size: 19px;
            font-weight: 800;
            color: var(--teal-deep);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar p {
            font-size: 12.5px;
            color: var(--muted);
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .topbar-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            color: var(--muted);
            font-weight: 500;
            white-space: nowrap;
        }

        .notification-wrap { position: relative; flex-shrink: 0; }

        .notification {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: var(--white);
            color: var(--teal-deep);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            position: relative;
        }

        .notification-count {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--orange);
            color: var(--white);
            font-size: 10px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-panel {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 330px;
            max-width: 90vw;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(27, 85, 104, .16);
            overflow: hidden;
            z-index: 300;
        }
        .notification-panel.open { display: block; }

        .notification-head {
            padding: 13px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }
        .notification-head button {
            border: none;
            background: none;
            color: var(--teal);
            font-size: 12px;
            font-weight: 700;
        }
        .notification-list { max-height: 300px; overflow-y: auto; }
        .notification-item {
            display: flex;
            gap: 10px;
            padding: 12px 16px;
            border-bottom: 1px solid rgba(27, 85, 104, .06);
            font-size: 12.5px;
        }
        .notification-item.unread { background: rgba(58, 184, 186, .08); }
        .notification-loading, .notification-empty {
            padding: 20px;
            text-align: center;
            font-size: 12.5px;
            color: var(--muted);
        }

        .topbar-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            background: rgba(58, 184, 186, .18);
            color: var(--teal-deep);
            font-weight: 800;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* CONTENT */
        .content {
            padding: 28px 32px 44px;
            max-width: 1240px;
            width: 100%;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 24px;
        }

        .welcome h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--teal-deep);
            line-height: 1.2;
        }

        .welcome p {
            margin-top: 6px;
            font-size: 13.5px;
            color: var(--muted);
=======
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
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        }
    }

<<<<<<< HEAD
        .date-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border-radius: 10px;
            background: var(--white);
            border: 1px solid var(--border);
            color: var(--teal-deep);
            font-size: 12.5px;
            font-weight: 600;
            box-shadow: var(--shadow);
        }

        .date-chip i { color: var(--orange); }
=======
    @media(max-width:600px) {
        .welcome h1 { font-size: 23px; }
        .welcome p { font-size: 11px; }
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

        /* 3 STAT CARDS */
        .stats {
<<<<<<< HEAD
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: var(--shadow);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(27, 85, 104, .09);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(58, 184, 186, .14);
            color: var(--teal-deep);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            margin-bottom: 20px;
        }

        .stat-icon.orange {
            background: rgba(244, 129, 32, .13);
            color: var(--orange);
        }

        .stat-icon.amber {
            background: rgba(249, 185, 22, .18);
            color: #A66E00;
        }

        .stat-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--teal-deep);
            margin-bottom: 6px;
        }

        .stat-card p {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        /* PANELS */
        .panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px 26px;
            box-shadow: var(--shadow);
            margin-bottom: 22px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .panel-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--teal-deep);
        }

        .panel-heading a {
            font-size: 13px;
            font-weight: 700;
            color: var(--teal);
        }
        .panel-heading a:hover { color: var(--orange); }

        /* FEATURED BILL CARD (Inner Soft Aqua Card) */
        .bill-card {
            background: rgba(58, 184, 186, .09);
            border: 1px solid rgba(40, 150, 152, .22);
            border-radius: 14px;
            padding: 22px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .bill-label {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        .bill-amount {
            font-size: 32px;
            font-weight: 800;
            color: var(--teal-deep);
            margin: 8px 0;
            letter-spacing: -.5px;
        }

        .bill-period {
            font-size: 13px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .bill-status {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .status.paid {
            background: rgba(40, 150, 152, .16);
            color: var(--teal-deep);
        }

        .status.pending {
            background: rgba(249, 185, 22, .24);
            color: #8A5E00;
        }

        .status.overdue,
        .status.rejected {
            background: rgba(244, 129, 32, .18);
            color: #C25906;
        }

        .due-date {
            font-size: 12.5px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pay-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            background: var(--teal-deep);
            color: var(--white);
            font-size: 13px;
            font-weight: 700;
            transition: background .18s ease, transform .15s ease;
        }

        .pay-button:hover {
            background: var(--teal-mid);
            transform: translateY(-1px);
        }

        .pay-button.urgent {
            background: var(--orange);
        }

        .pay-button.urgent:hover {
            background: #DC6D12;
        }

        /* DP BANNER */
        .dp-alert {
            background: rgba(249, 185, 22, .14);
            border: 1px solid rgba(244, 129, 32, .35);
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* ROOM & TABLE */
        .room-card {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 20px;
            align-items: center;
        }

        .room-image {
            width: 100%;
            height: 165px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .room-details h4 {
            font-size: 18px;
            color: var(--teal-deep);
            margin-bottom: 8px;
        }

        .room-details p {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .room-features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .room-features span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 999px;
            background: rgba(58, 184, 186, .12);
            color: var(--teal-deep);
            font-size: 12px;
            font-weight: 600;
        }

        .quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: var(--white);
            color: var(--teal-deep);
            font-size: 12.5px;
            font-weight: 700;
        }

        .btn-outline:hover {
            border-color: var(--teal);
            background: rgba(58, 184, 186, .08);
        }

        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th {
            text-align: left;
            padding: 12px 14px;
            background: var(--canvas);
            color: var(--teal-mid);
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: .6px;
            border-bottom: 1px solid var(--border);
        }
        td {
            padding: 13px 14px;
            border-bottom: 1px solid rgba(27, 85, 104, .07);
            color: var(--teal-deep);
        }

        .empty-state {
            text-align: center;
            padding: 28px 16px;
            color: var(--muted);
        }
        .empty-state i {
            font-size: 30px;
            color: var(--teal);
            display: block;
            margin-bottom: 8px;
        }

        .dash-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        .dash-tab {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--white);
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            transition: .18s;
        }
        .dash-tab:hover {
            border-color: var(--teal);
            color: var(--teal-deep);
        }
        .dash-tab.active {
            background: var(--teal-deep);
            border-color: var(--teal-deep);
            color: var(--white);
        }
        .dash-section[hidden] { display: none !important; }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }
        .form-group { margin-bottom: 12px; }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 5px;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border-radius: 9px;
            border: 1px solid rgba(27, 85, 104, .18);
            background: #F8FBFC;
            color: var(--teal-deep);
            font-size: 13px;
        }
        .alert-flash {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-flash.success {
            background: rgba(40, 150, 152, .14);
            border: 1px solid rgba(40, 150, 152, .3);
            color: var(--teal-deep);
        }
        .alert-flash.error {
            background: rgba(244, 129, 32, .14);
            border: 1px solid rgba(244, 129, 32, .35);
            color: #B85206;
        }

        @media (max-width: 960px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show, .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .menu-toggle { display: inline-flex; }
            .topbar { padding: 12px 16px; gap: 10px; }
            .topbar-date { display: none; }
            .topbar h2 { font-size: 16.5px; }
            .topbar p { font-size: 11.5px; }
            .content { padding: 18px 16px 36px; }
            .stats { grid-template-columns: 1fr; gap: 12px; }
            .room-card { grid-template-columns: 1fr; }
            .bill-status { align-items: flex-start; width: 100%; }
        }

        @media (max-width: 600px) {
            .topbar p { display: none; }
            .welcome { margin-bottom: 18px; gap: 10px; }
            .welcome h1 { font-size: 24px; }
            .welcome p { font-size: 12.5px; }
            .date-chip { padding: 7px 12px; font-size: 12px; }
            .stat-card { padding: 16px 18px; }
            .stat-icon { width: 38px; height: 38px; margin-bottom: 12px; font-size: 17px; }
            .stat-card h3 { font-size: 22px; }
            .panel { padding: 18px 16px; border-radius: 14px; }
            .panel-heading h3 { font-size: 17.5px; }
            .bill-card { padding: 16px; }
            .bill-amount { font-size: 25px; }
            .pay-button { width: 100%; justify-content: center; }
            .dash-tabs {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 4px;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .dash-tabs::-webkit-scrollbar { display: none; }
            .dash-tab { white-space: nowrap; flex-shrink: 0; padding: 8px 13px; font-size: 12.5px; }
            .dp-alert { padding: 14px 16px; }
            .notification-panel { right: -44px; width: min(320px, calc(100vw - 24px)); }
        }
    </style>
</head>
<body>
    @php
        $namaPenghuni = $user->name ?? 'User';
        $inisial = collect(preg_split('/\s+/', trim($namaPenghuni)))
            ->filter()
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('') ?: 'U';

        $formatRupiah = fn ($jumlah) => 'Rp' . number_format((int) $jumlah, 0, ',', '.');
        $formatTanggal = fn ($tanggal) => $tanggal
            ? \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y')
            : '-';

        $formatPeriode = function ($periode) {
            try {
                return \Illuminate\Support\Carbon::createFromFormat('Y-m', $periode)
                    ->locale('id')
                    ->translatedFormat('F Y');
            } catch (\Throwable) {
                return $periode ?? '-';
            }
        };

        $statusTagihan = [
            'belum_dibayar' => ['Belum Dibayar', 'pending'],
            'menunggu_verifikasi' => ['Menunggu Verifikasi', 'pending'],
            'dibayar_sebagian' => ['Dicicil', 'pending'],
            'lunas' => ['Lunas', 'paid'],
            'terlambat' => ['Terlambat', 'overdue'],
        ];

        $statusPembayaran = [
            'menunggu_verifikasi' => ['Menunggu Verifikasi', 'pending'],
            'disetujui' => ['Disetujui', 'paid'],
            'ditolak' => ['Ditolak', 'rejected'],
        ];

        $statusTagihanSaatIni = $tagihanUtama
            ? ($statusTagihan[$tagihanUtama->status] ?? ['Belum Dibayar', 'pending'])
            : null;
    @endphp

    <!-- SIDEBAR TERPADU USER -->
    @include('penghuni.partials.sidebar')

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- MAIN -->
    <main class="main">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu" aria-expanded="false" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h2>Dashboard User</h2>
                    <p>Ringkasan kamar, tagihan, dan aktivitas akun</p>
                </div>
            </div>

            <div class="topbar-right">
                <div class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    <span id="topbarDate">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>

                @include('penghuni.partials.notification-bell')

                <div class="topbar-avatar" title="{{ $namaPenghuni }}">{{ $inisial }}</div>
            </div>
        </header>

        <div class="content" id="dashboard">
            <!-- WELCOME -->
            <section class="welcome">
                <div>
                    <h1>Halo, {{ $namaPenghuni }}!</h1>
                    <p>Selamat datang kembali di Dashboard User KosHaven · ID Akun: <strong style="color:var(--teal);">{{ $user->kode_identitas }}</strong></p>
                </div>

                <div class="date-chip" id="currentDate">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>
            </section>

            @if ($bookingMenunggu)
                <div class="dp-alert">
                    <div>
                        <strong style="color:var(--teal-deep);font-size:14px;">
                            <i class="bi bi-calendar2-check" style="color:var(--orange);"></i>
                            Booking DP Kamar {{ $bookingMenunggu->kamar?->nomor_kamar }} Menunggu Penempatan
                        </strong>
                        <p style="font-size:12.5px;color:var(--muted);margin-top:4px;">
                            Rencana penempatan: <strong>{{ $formatTanggal($bookingMenunggu->tanggal_masuk) }}</strong>. Anda dapat mengatur/memperbarui tanggal penempatan &amp; detail kedatangan.
                        </p>
                    </div>
                    <a href="{{ route('penghuni.kamar.index') }}" class="pay-button urgent">
                        <i class="bi bi-calendar-event"></i> Atur Tanggal Penempatan
                    </a>
                </div>
            @endif

            <!-- 3 STAT CARDS (SESUAI REFERENSI) -->
            <section class="stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-door-open"></i>
                    </div>
                    <h3>{{ $kamar?->nomor_kamar ?? ($bookingMenunggu?->kamar?->nomor_kamar ? $bookingMenunggu->kamar->nomor_kamar . ' (DP)' : 'Belum ada') }}</h3>
                    <p>Nomor Kamar</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h3>{{ $tagihanUtama ? $formatRupiah($totalSisaTagihan > 0 ? $totalSisaTagihan : $tagihanUtama->total_tagihan) : 'Rp0' }}</h3>
                    <p>{{ $totalSisaTagihan > 0 ? 'Sisa Tagihan Aktif' : 'Tagihan Bulan Ini' }}</p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon amber">
                        <i class="bi bi-bell"></i>
                    </div>
                    <h3 id="dashboardUnreadCount">{{ $unreadNotificationsCount ?? 0 }}</h3>
                    <p>Notifikasi Belum Dibaca</p>
                </div>
            </section>

            @if (session('success'))
                <div class="alert-flash success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-flash error"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-flash error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>
                </div>
            @endif

            <!-- NAVIGASI TAB TERPADU (TAGIHAN, KAMAR, RIWAYAT DALAM 1 DASHBOARD) -->
            <div class="dash-tabs" role="tablist" aria-label="Bagian Dashboard User">
                <button type="button" class="dash-tab active" data-dash-tab="all">
                    <i class="bi bi-grid"></i> Semua Ringkasan
                </button>
                <button type="button" class="dash-tab" data-dash-tab="tagihan">
                    <i class="bi bi-receipt"></i> Tagihan Bulanan ({{ $tagihans->count() }})
                </button>
                <button type="button" class="dash-tab" data-dash-tab="kamar">
                    <i class="bi bi-door-open"></i> Kamar, Keluhan &amp; Berhenti
                </button>
                <button type="button" class="dash-tab" data-dash-tab="riwayat">
                    <i class="bi bi-clock-history"></i> Riwayat Pembayaran ({{ $riwayatPembayaran->count() }})
                </button>
            </div>

            <!-- TAGIHAN BULANAN (LANGSUNG KE INTI + DAFTAR TAGIHAN) -->
            <section class="panel dash-section" id="tagihan" data-dash-panel="tagihan">
                <div class="panel-heading">
                    <h3>Tagihan Bulanan</h3>
                    <a href="{{ route('penghuni.tagihan.index') }}">Buka Halaman Bayar / Cicilan &rarr;</a>
                </div>

                @if ($tagihanUtama)
                    @php
                        $pokokUtama = (int) $tagihanUtama->jumlah;
                        $dendaUtama = (int) $tagihanUtama->denda;
                        $sisaUtama = (int) $tagihanUtama->sisa_tagihan;
                    @endphp
                    <div class="bill-card">
                        <div>
                            <p class="bill-label">Total tagihan periode {{ $formatPeriode($tagihanUtama->periode) }}</p>
                            <h2 class="bill-amount">{{ $formatRupiah($sisaUtama > 0 ? $sisaUtama : $tagihanUtama->total_tagihan) }}</h2>
                            <p class="bill-period">
                                <i class="bi bi-calendar3"></i>
                                Periode {{ $formatPeriode($tagihanUtama->periode) }}
                                · Pokok: {{ $formatRupiah($pokokUtama) }}
                                @if ($dendaUtama > 0)
                                    · <strong style="color:var(--orange);">Denda: {{ $formatRupiah($dendaUtama) }}</strong>
                                @endif
                            </p>
                        </div>

                        <div class="bill-status">
                            <span class="status {{ $statusTagihanSaatIni[1] }}">
                                {{ $statusTagihanSaatIni[0] }}
                            </span>
                            <p class="due-date">
                                <i class="bi bi-clock"></i>
                                Jatuh tempo: {{ $formatTanggal($tagihanUtama->tanggal_jatuh_tempo) }}
                            </p>
                            <a href="{{ route('penghuni.tagihan.index') }}" class="pay-button {{ $sisaUtama > 0 ? 'urgent' : '' }}">
                                <i class="bi bi-receipt-cutoff"></i>
                                {{ $sisaUtama > 0 ? 'Bayar Tagihan Sekarang' : 'Lihat Informasi Tagihan' }}
                            </a>
                        </div>
                    </div>

                    @if ($tagihans->count() > 0)
                        <div class="table-wrapper" style="margin-top:18px;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Invoice &amp; Periode</th>
                                        <th>Pokok</th>
                                        <th>Denda</th>
                                        <th>Sisa</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tagihans as $t)
                                        @php $st = $statusTagihan[$t->status] ?? ['Belum Dibayar', 'pending']; @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ $formatPeriode($t->periode) }}</strong><br>
                                                <small style="color:var(--muted);">{{ $t->nomor_invoice ?: ('KH-' . $t->id) }}</small>
                                            </td>
                                            <td>{{ $formatRupiah($t->jumlah) }}</td>
                                            <td style="{{ $t->denda > 0 ? 'color:var(--orange);font-weight:700;' : '' }}">{{ $formatRupiah($t->denda) }}</td>
                                            <td><strong>{{ $formatRupiah($t->sisa_tagihan) }}</strong></td>
                                            <td>{{ $formatTanggal($t->tanggal_jatuh_tempo) }}</td>
                                            <td><span class="status {{ $st[1] }}">{{ $st[0] }}</span></td>
                                            <td>
                                                <a href="{{ route('penghuni.tagihan.index') }}" class="btn-outline" style="padding:6px 11px;font-size:12px;">
                                                    {{ $t->sisa_tagihan > 0 ? 'Bayar' : 'Detail' }}
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <i class="bi bi-check-circle"></i>
                        <strong>Tidak Ada Tagihan Tertunggak</strong>
                        <p style="font-size:13px;margin-top:4px;">Tagihan akan terbit otomatis sesuai siklus sewa (Bulanan / 6 Bulan).</p>
                    </div>
                @endif
            </section>

            <!-- INFORMASI KAMAR SAYA, KELUHAN & PEMBERHENTIAN NGEKOS -->
            <section class="panel dash-section" id="kamar" data-dash-panel="kamar">
                <div class="panel-heading">
                    <h3>Kamar Saya, Keluhan &amp; Pemberhentian</h3>
                    @if ($bookingAktif && $kamar)
                        <span class="status paid">Sedang Ditempati</span>
                    @elseif ($bookingMenunggu)
                        <span class="status pending">Booking DP · Menunggu Check-in</span>
                    @else
                        <span class="status pending">Belum Memiliki Kamar Aktif</span>
                    @endif
                </div>

                @if ($bookingAktif && $kamar)
                    <div class="room-card">
                        <img
                            src="{{ $kamar->foto ? asset('storage/' . $kamar->foto) : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80' }}"
                            alt="Foto {{ $kamar->nomor_kamar }}"
                            class="room-image"
                            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80';"
                        >
                        <div class="room-details">
                            <h4>Kamar {{ $kamar->nomor_kamar }} · {{ ucfirst($kamar->tipe) }} (Lantai {{ $kamar->lantai ?? 1 }})</h4>
                            <p><i class="bi bi-cash-stack"></i> Harga sewa: <strong>{{ $formatRupiah($kamar->harga) }} / bulan</strong> · Siklus: <strong>{{ $bookingAktif->siklus_tagihan === 'per_6_bulan' ? 'Per 6 Bulan' : 'Bulanan' }}</strong></p>
                            <p><i class="bi bi-calendar-check"></i> Tanggal masuk: {{ $formatTanggal($bookingAktif->tanggal_masuk) }}</p>

                            <div class="room-features">
                                <span><i class="bi bi-people"></i> Kapasitas {{ $kamar->kapasitas }} orang</span>
                                <span><i class="bi bi-droplet"></i> {{ $kamar->jenis_kamar_mandi === 'dalam_kamar' ? 'Kamar Mandi Dalam' : 'Kamar Mandi Bersama' }}</span>
                                @foreach (array_slice($fasilitasKamar, 0, 4) as $fasilitas)
                                    <span><i class="bi bi-check-circle"></i> {{ is_array($fasilitas) ? ($fasilitas['nama'] ?? 'Fasilitas') : $fasilitas }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- FORM KELUHAN + BUKTI FOTO STORAGE -->
                    <div style="margin-top:22px;padding-top:20px;border-top:1px solid var(--border);" id="keluhan">
                        <h4 style="font-size:16px;color:var(--teal-deep);margin-bottom:10px;">
                            <i class="bi bi-camera" style="color:var(--orange);"></i> Ajukan Keluhan Kamar / Dapur (Wajib Bukti Foto)
                        </h4>
                        <form action="{{ route('penghuni.kamar.keluhan.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label>Kategori Keluhan *</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="">Pilih kategori</option>
                                        <option value="kamar">Kondisi Kamar</option>
                                        <option value="kamar_mandi">Air &amp; Kamar Mandi</option>
                                        <option value="dapur_gas">Dapur &amp; Gas</option>
                                        <option value="listrik_air">Listrik / AC / Wi-Fi</option>
                                        <option value="kebersihan">Kebersihan</option>
                                        <option value="keamanan">Keamanan</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Judul Keluhan *</label>
                                    <input type="text" name="judul" class="form-control" maxlength="150" placeholder="Contoh: Keran bocor / Gas dapur habis" required>
                                </div>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label>Deskripsi Keluhan *</label>
                                    <input type="text" name="deskripsi" class="form-control" maxlength="1000" placeholder="Jelaskan kendala secara detail..." required>
                                </div>
                                <div class="form-group">
                                    <label>Bukti Foto * (JPG/PNG/WEBP maks 3MB)</label>
                                    <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                                </div>
                            </div>
                            <button type="submit" class="pay-button">
                                <i class="bi bi-send"></i> Kirim Keluhan + Bukti Foto
                            </button>
                        </form>

                        @if($keluhanList->isNotEmpty())
                            <div class="table-wrapper" style="margin-top:14px;">
                                <table>
                                    <thead>
                                        <tr><th>Tanggal</th><th>Keluhan</th><th>Bukti</th><th>Status &amp; Catatan</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach($keluhanList->take(5) as $kel)
                                            <tr>
                                                <td>{{ $kel->created_at?->format('d/m/Y') }}</td>
                                                <td><strong>{{ $kel->judul }}</strong><br><small style="color:var(--muted);">{{ $kel->deskripsi }}</small></td>
                                                <td>
                                                    @if($kel->foto)
                                                        <a href="{{ route('keluhan.foto', $kel) }}" target="_blank" style="color:var(--teal);font-weight:700;text-decoration:underline;">Lihat Foto</a>
                                                    @else - @endif
                                                </td>
                                                <td>
                                                    <span class="status {{ $kel->status === 'selesai' ? 'paid' : 'pending' }}">{{ ucfirst($kel->status) }}</span>
                                                    @if($kel->catatan_petugas)
                                                        <div style="font-size:11.5px;color:var(--muted);margin-top:4px;">{{ $kel->catatan_petugas }}</div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <!-- FORM PENGAJUAN PEMBERHENTIAN NGEKOS -->
                    <div style="margin-top:22px;padding-top:20px;border-top:1px solid var(--border);" id="berhenti-ngekos">
                        <h4 style="font-size:16px;color:var(--teal-deep);margin-bottom:10px;">
                            <i class="bi bi-box-arrow-right" style="color:var(--orange);"></i> Pengajuan Pemberhentian Ngekos
                        </h4>
                        @php $adaBerhentiMenunggu = $pengajuanBerhenti->contains('status', 'menunggu'); @endphp
                        @if(! $adaBerhentiMenunggu)
                            <form action="{{ route('penghuni.kamar.pemberhentian.store') }}" method="POST">
                                @csrf
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label>Rencana Tanggal Keluar *</label>
                                        <input type="date" name="tanggal_keluar_rencana" class="form-control" min="{{ now()->format('Y-m-d') }}" value="{{ now()->addDays(7)->format('Y-m-d') }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Alasan Berhenti Ngekos *</label>
                                        <input type="text" name="alasan" class="form-control" maxlength="500" placeholder="Contoh: Pindah kerja / lulus kuliah" required>
                                    </div>
                                </div>
                                <button type="submit" class="pay-button urgent">
                                    <i class="bi bi-box-arrow-right"></i> Ajukan Pemberhentian Ngekos
                                </button>
                            </form>
                        @else
                            <div class="alert-flash success" style="margin-bottom:10px;">
                                <i class="bi bi-hourglass-split"></i> Pengajuan pemberhentian ngekos Anda sedang menunggu peninjauan Petugas/Owner.
                            </div>
                        @endif

                        @if($pengajuanBerhenti->isNotEmpty())
                            <div class="table-wrapper" style="margin-top:12px;">
                                <table>
                                    <thead><tr><th>Rencana Keluar</th><th>Alasan</th><th>Status</th><th>Aksi / Catatan</th></tr></thead>
                                    <tbody>
                                        @foreach($pengajuanBerhenti as $req)
                                            <tr>
                                                <td>{{ $req->tanggal_keluar_rencana?->format('d/m/Y') }}</td>
                                                <td>{{ $req->alasan }}</td>
                                                <td><span class="status {{ $req->status === 'disetujui' ? 'paid' : 'pending' }}">{{ ucfirst($req->status) }}</span></td>
                                                <td>
                                                    @if($req->status === 'menunggu')
                                                        <form action="{{ route('penghuni.kamar.pemberhentian.batalkan', $req) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn-outline" style="padding:5px 10px;font-size:11.5px;">Batalkan</button>
                                                        </form>
                                                    @else
                                                        <small style="color:var(--muted);">{{ $req->catatan_petugas ?: '-' }}</small>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                @elseif ($bookingMenunggu)
                    <div class="bill-card" style="margin-bottom:18px;">
                        <div>
                            <p class="bill-label">Kamar {{ $bookingMenunggu->kamar?->nomor_kamar }} · Status DP Menunggu Check-in</p>
                            <h2 class="bill-amount" style="font-size:22px;">Rencana Penempatan: {{ $formatTanggal($bookingMenunggu->tanggal_masuk) }}</h2>
                            <p class="bill-period">Siklus: {{ $bookingMenunggu->siklus_tagihan === 'per_6_bulan' ? 'Per 6 Bulan' : 'Bulanan' }} {{ $bookingMenunggu->jam_kedatangan ? '· Jam tiba ' . $bookingMenunggu->jam_kedatangan : '' }}</p>
                        </div>
                        <form action="{{ route('penghuni.kamar.booking.batalkan', $bookingMenunggu) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
                            @csrf
                            <button type="submit" class="btn-outline" style="border-color:var(--orange);color:var(--orange);">Batalkan Booking</button>
                        </form>
                    </div>

                    <form action="{{ route('penghuni.kamar.booking.penempatan', $bookingMenunggu) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Tanggal Penempatan (Check-in) *</label>
                                <input type="date" name="tanggal_masuk" class="form-control" min="{{ now()->format('Y-m-d') }}" value="{{ $bookingMenunggu->tanggal_masuk?->format('Y-m-d') ?? now()->format('Y-m-d') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Perkiraan Jam Kedatangan</label>
                                <input type="time" name="jam_kedatangan" class="form-control" value="{{ $bookingMenunggu->jam_kedatangan }}">
                            </div>
                            <div class="form-group">
                                <label>Kontak Darurat (Nama)</label>
                                <input type="text" name="kontak_darurat_nama" class="form-control" value="{{ $user->tenantProfile?->kontak_darurat_nama }}" placeholder="Nama keluarga/kerabat">
                            </div>
                            <div class="form-group">
                                <label>Kontak Darurat (Telepon)</label>
                                <input type="text" name="kontak_darurat_telepon" class="form-control" value="{{ $user->tenantProfile?->kontak_darurat_telepon }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Catatan Penempatan</label>
                            <input type="text" name="catatan_penempatan" class="form-control" value="{{ $bookingMenunggu->catatan_penempatan }}" placeholder="Catatan kedatangan...">
                        </div>
                        <button type="submit" class="pay-button"><i class="bi bi-check2-circle"></i> Simpan Tanggal &amp; Detail Penempatan</button>
                    </form>
                @else
                    <div class="empty-state">
                        <i class="bi bi-door-open"></i>
                        <strong>Belum Ada Kamar Aktif</strong>
                        <p style="font-size:13px;margin:6px 0 14px;">Tersedia {{ $kamarsTersedia->count() }} kamar siap huni. Klik tombol di bawah untuk memilih kamar dan melakukan booking DP.</p>
                        <a href="{{ route('penghuni.kamar.index') }}" class="pay-button">
                            <i class="bi bi-search"></i> Pilih &amp; Booking Kamar Tersedia
                        </a>
                    </div>
                @endif
            </section>

            <!-- RIWAYAT PEMBAYARAN -->
            <section class="panel dash-section" id="riwayat" data-dash-panel="riwayat">
                <div class="panel-heading">
                    <h3>Riwayat Pembayaran</h3>
                    <a href="{{ route('penghuni.riwayat.index') }}">Buka Filter Lengkap &rarr;</a>
                </div>
=======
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

                    <a href="{{ route('penghuni.kamar.index') }}" class="action-button secondary">
                        Lihat Detail Kamar
                        <i class="bi bi-arrow-right"></i>
                    </a>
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
                <span class="status pending">Sedang Diproses</span>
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
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

            @if(isset($riwayatPerpanjangan) && $riwayatPerpanjangan->isNotEmpty())
                <div class="table-wrapper">
<<<<<<< HEAD
                    <table>
=======
                    <table class="extension-table">
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                        <thead>
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <th>Kamar</th>
                                <th>Akhir Kontrak Sebelumnya</th>
                                <th>Tanggal Akhir Diajukan</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Bukti &amp; Kuitansi</th>
                            </tr>
                        </thead>
                        <tbody>
<<<<<<< HEAD
                            @forelse ($riwayatPembayaran as $pembayaran)
                                @php
                                    $statusBayar = $statusPembayaran[$pembayaran->status] ?? ['Menunggu', 'pending'];
                                    $namaMetode = match (strtolower((string) $pembayaran->metode_pembayaran)) {
                                        'transfer' => 'Transfer Bank',
                                        'qris' => 'QRIS KosHaven',
                                        default => 'Tunai',
                                    };
=======
                            @foreach($riwayatPerpanjangan as $pengajuan)
                                @php
                                    $statusPengajuan = $statusPerpanjangan[$pengajuan->status]
                                        ?? ['Tidak diketahui', 'menunggu'];
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                                @endphp
                                <tr>
<<<<<<< HEAD
                                    <td>{{ $pembayaran->tagihan ? $formatPeriode($pembayaran->tagihan->periode) : 'DP Booking' }}</td>
                                    <td>{{ $formatTanggal($pembayaran->tanggal_pembayaran) }}</td>
                                    <td><strong>{{ $formatRupiah($pembayaran->jumlah_bayar) }}</strong></td>
                                    <td>{{ $namaMetode }}</td>
                                    <td><span class="status {{ $statusBayar[1] }}">{{ $statusBayar[0] }}</span></td>
                                    <td>
                                        @if($pembayaran->bukti_pembayaran)
                                            <a href="{{ route('pembayaran.bukti', $pembayaran) }}" target="_blank" style="color:var(--teal);font-weight:700;margin-right:8px;">Bukti</a>
                                        @endif
                                        @if($pembayaran->status === 'disetujui')
                                            <a href="{{ route('kuitansi.show', $pembayaran) }}" target="_blank" style="color:var(--orange);font-weight:700;">Kuitansi</a>
                                        @elseif(!$pembayaran->bukti_pembayaran)
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center;padding:24px;color:var(--muted);">Belum ada riwayat pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');

        function toggleSidebar() {
            const isOpen = sidebar.classList.contains('show');
            sidebar.classList.toggle('show', !isOpen);
            sidebarOverlay.classList.toggle('show', !isOpen);
            menuToggle?.setAttribute('aria-expanded', String(!isOpen));
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
            menuToggle?.setAttribute('aria-expanded', 'false');
        }

        // Tab navigasi terpadu Dashboard (Semua / Tagihan / Kamar / Riwayat)
        const dashTabs = document.querySelectorAll('[data-dash-tab]');
        const dashPanels = document.querySelectorAll('[data-dash-panel]');
        dashTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.dashTab;
                dashTabs.forEach(t => t.classList.toggle('active', t === tab));
                dashPanels.forEach(panel => {
                    panel.hidden = target !== 'all' && panel.dataset.dashPanel !== target;
                });
            });
        });
    </script>
</body>
</html>
=======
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
                <span class="status pending">Sedang Diproses</span>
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
                            Pengajuan pemberhentian kontrakmu sedang diproses.
                            Kamu belum dapat membuat pengajuan baru sampai proses sebelumnya selesai.
                        </span>
                    </div>

                    <button type="button" class="extension-button disabled" disabled>
                        <i class="bi bi-clock-history"></i>
                        Pengajuan Sedang Diproses
                    </button>

                @else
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
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
