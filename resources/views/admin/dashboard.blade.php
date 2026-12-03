<<<<<<< HEAD
﻿
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#191D22">

    <title>Dashboard Admin - KosHaven</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --bg: #191D22;
            --bg-deep: #12161B;
            --surface: #242A31;
            --surface-light: #2D343D;
            --surface-soft: #363E48;
            --silver: #929DA8;
            --silver-light: #BBC4CD;
            --silver-soft: rgba(185,195,205,.12);
            --gold: #C6A477;
            --gold-light: #E0C49B;
            --gold-soft: rgba(198,164,119,.13);
            --ivory: #F4F0E8;
            --text: #F1F0EC;
            --muted: #A9B0B8;
            --muted-dark: #7E8994;
            --green: #91AE9B;
            --yellow: #D9B77F;
            --red: #D58F8F;
            --border: rgba(198,164,119,.15);
            --border-strong: rgba(198,164,119,.32);
            --shadow: 0 14px 38px rgba(0,0,0,.25);
            --shadow-hover: 0 18px 38px rgba(0,0,0,.30);
            --sidebar-width: 270px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: auto;
            overflow-x: hidden;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 85% 5%, rgba(198,164,119,.09), transparent 27%),
                radial-gradient(circle at 5% 80%, rgba(146,157,168,.07), transparent 30%),
                var(--bg);
        }

        button, input, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 25px 17px;
            background: linear-gradient(180deg, #15191E 0%, #1D232A 100%);
            border-right: 1px solid var(--border);
            transition: transform .25s ease;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #626D78 transparent;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 28px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            flex-shrink: 0;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 14px;
            color: #191D22;
            font-size: 21px;
            background: linear-gradient(135deg, #E0C49B, #B99360);
            box-shadow: 0 6px 18px rgba(198,164,119,.2);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            color: var(--ivory);
            letter-spacing: .2px;
        }

        .brand-subtitle {
            color: var(--muted-dark);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-label {
            margin: 25px 10px 12px;
            color: var(--muted-dark);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
            border-radius: 10px;
            border-left: 3px solid transparent;
            transition: color .2s ease, background-color .2s ease, border-color .2s ease;
        }

        .sidebar-nav a i {
            font-size: 17px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav a:hover {
            color: var(--ivory);
            background: rgba(255,255,255,.055);
        }

        .sidebar-nav a.active {
            color: var(--gold-light);
            background: linear-gradient(110deg, rgba(198,164,119,.19), rgba(198,164,119,.06));
            border-left-color: var(--gold);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            flex-shrink: 0;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 10px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .admin-avatar {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: #191D22;
            background: linear-gradient(135deg, #E0C49B, #B99360);
            font-weight: 800;
            border-radius: 50%;
        }

        .admin-info {
            min-width: 0;
            flex: 1;
        }

        .admin-info strong {
            display: block;
            color: var(--ivory);
            font-size: 12px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-info span {
            color: var(--muted-dark);
            font-size: 11px;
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

        /* MAIN CONTENT */

        .main-content {
            width: calc(100% - var(--sidebar-width));
            min-width: 0;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding: 28px 35px 35px;
            animation: dashboardEnter .65s cubic-bezier(.22,1,.36,1) both;
        }

        @keyframes dashboardEnter {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* TOPBAR */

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
            gap: 14px;
            min-width: 0;
        }

        .page-title {
            color: var(--ivory);
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 600;
        }

        .page-subtitle {
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .date-display {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            color: var(--muted);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 12px;
        }

        .date-display i {
            color: var(--gold);
        }

        .icon-button {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            position: relative;
            flex-shrink: 0;
            color: var(--silver-light);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 17px;
            transition: color .2s ease, border-color .2s ease, background-color .2s ease;
        }

        .icon-button:hover {
            color: var(--gold-light);
            border-color: var(--gold);
        }

        .notification-dot {
            width: 7px;
            height: 7px;
            position: absolute;
            top: 9px;
            right: 9px;
            background: var(--gold);
            border-radius: 50%;
        }

        .mobile-toggle {
            display: none;
        }

        /* WELCOME */

        .welcome-card {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 190px;
            padding: 30px 34px;
            margin-bottom: 25px;
            overflow: hidden;
            background:
                radial-gradient(circle at 85% 40%, rgba(198,164,119,.18), transparent 35%),
                linear-gradient(115deg, #303943, #222830 65%, #292D32);
            border: 1px solid var(--border-strong);
            border-radius: 19px;
            box-shadow: var(--shadow);
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            right: 5%;
            top: -130px;
            border: 1px solid rgba(224,196,155,.15);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome-card::after {
            content: '';
            position: absolute;
            width: 190px;
            height: 190px;
            right: 10%;
            top: -95px;
            border: 1px solid rgba(224,196,155,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .welcome-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: var(--gold-light);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .welcome-title {
            color: var(--ivory);
            font-family: 'Playfair Display', serif;
            font-size: clamp(25px, 3vw, 34px);
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .welcome-title span {
            color: var(--gold-light);
        }

        .welcome-description {
            max-width: 520px;
            margin-top: 10px;
            color: #B8C0C8;
            font-size: 13px;
            line-height: 1.8;
        }

        .welcome-date {
            position: relative;
            z-index: 1;
            min-width: 155px;
            padding: 17px;
            text-align: center;
            background: rgba(18,22,27,.72);
            border: 1px solid rgba(224,196,155,.2);
            border-radius: 14px;
        }

        .welcome-date i {
            display: block;
            margin-bottom: 8px;
            color: var(--gold-light);
            font-size: 23px;
        }

        .welcome-date span {
            color: var(--muted);
            font-size: 11px;
        }

        .welcome-date strong {
            display: block;
            margin-top: 5px;
            color: var(--ivory);
            font-size: 13px;
        }

        /* SECTION */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 30px 0 17px;
        }

        .section-heading h2 {
            color: var(--ivory);
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 600;
        }

        .section-heading p {
            margin-top: 4px;
            color: var(--muted-dark);
            font-size: 11px;
        }

        .section-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--gold-light);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            transition: color .2s ease;
        }

        .section-link:hover {
            color: var(--ivory);
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .stat-card {
            position: relative;
            min-width: 0;
            padding: 20px;
            overflow: hidden;
            background: linear-gradient(145deg, #2B323A, #222830);
            border: 1px solid rgba(185,195,205,.12);
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: var(--border-strong);
            box-shadow: var(--shadow-hover);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            width: 110px;
            height: 110px;
            right: -45px;
            bottom: -55px;
            border-radius: 50%;
            background: var(--card-glow, rgba(198,164,119,.1));
            pointer-events: none;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: var(--gold-light);
            background: var(--gold-soft);
            border: 1px solid rgba(198,164,119,.17);
            border-radius: 12px;
            font-size: 18px;
        }

        .stat-card:nth-child(2) .stat-icon {
            color: var(--silver-light);
            background: var(--silver-soft);
        }

        .stat-card:nth-child(3) .stat-icon {
            color: var(--yellow);
            background: rgba(217,183,127,.12);
        }

        .stat-card:nth-child(4) .stat-icon {
            color: var(--green);
            background: rgba(145,174,155,.12);
        }

        .stat-value {
            margin-top: 17px;
            color: var(--ivory);
            font-size: clamp(23px, 2.2vw, 29px);
            font-weight: 800;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .stat-note {
            margin-top: 7px;
            color: var(--muted-dark);
            font-size: 10px;
        }

        /* CHARTS */

        .charts-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(280px, 1fr);
            gap: 18px;
        }

        .panel {
            min-width: 0;
            padding: 21px;
            background: linear-gradient(145deg, #2B323A, #222830);
            border: 1px solid rgba(185,195,205,.12);
            border-radius: 16px;
            box-shadow: var(--shadow);
        }

        .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .panel-title {
            color: var(--ivory);
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 600;
        }

        .panel-description {
            margin-top: 5px;
            color: var(--muted-dark);
            font-size: 10px;
        }

        .chart-filter {
            max-width: 120px;
            padding: 8px 10px;
            color: var(--gold-light);
            background: #20262D;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            font-size: 11px;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 260px;
        }

        .room-chart-container {
            position: relative;
            height: 220px;
            max-width: 280px;
            margin: auto;
        }

        .room-legend {
            display: grid;
            gap: 11px;
            margin-top: 20px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--muted);
            font-size: 11px;
        }

        .legend-left {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .legend-item strong {
            color: var(--ivory);
            font-size: 12px;
            font-variant-numeric: tabular-nums;
        }

        /* INCOME */

        .income-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 25px;
            margin-top: 18px;
            background: linear-gradient(110deg, rgba(198,164,119,.14), rgba(198,164,119,.035)), #252B32;
            border: 1px solid var(--border-strong);
            border-radius: 15px;
        }

        .income-label {
            color: var(--muted);
            font-size: 11px;
        }

        .income-value {
            margin-top: 7px;
            color: var(--gold-light);
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 800;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .income-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: var(--gold-light);
            background: var(--gold-soft);
            border: 1px solid var(--border-strong);
            border-radius: 15px;
            font-size: 23px;
        }

        /* ROOM SUMMARY */

        .room-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
        }

        .room-summary-item {
            min-width: 0;
            padding: 17px;
            background: var(--surface);
            border: 1px solid rgba(185,195,205,.1);
            border-radius: 12px;
        }

        .room-summary-item span {
            color: var(--muted);
            font-size: 10px;
        }

        .room-summary-item strong {
            display: block;
            margin-top: 8px;
            color: var(--ivory);
            font-size: 22px;
            font-variant-numeric: tabular-nums;
        }

        /* ACTIVITY */

        .activity-list {
            display: flex;
            flex-direction: column;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid rgba(185,195,205,.09);
        }

        .activity-item:last-child {
            border-bottom: 0;
        }

        .activity-icon {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: var(--gold-light);
            background: var(--gold-soft);
            border-radius: 11px;
        }

        .activity-content {
            flex: 1;
            min-width: 0;
        }

        .activity-content strong {
            display: block;
            color: var(--ivory);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .activity-content p {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .activity-time {
            display: block;
            margin-top: 6px;
            color: var(--muted-dark);
            font-size: 10px;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-lunas,
        .status-disetujui {
            color: var(--green);
            background: rgba(145,174,155,.12);
        }

        .status-menunggu,
        .status-belum_dibayar,
        .status-terlambat {
            color: var(--yellow);
            background: rgba(217,183,127,.12);
        }

        .status-ditolak {
            color: var(--red);
            background: rgba(213,143,143,.12);
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            overscroll-behavior-x: contain;
            scrollbar-width: thin;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        .payment-table th {
            padding: 13px 14px;
            color: var(--gold-light);
            background: rgba(185,195,205,.07);
            text-align: left;
            font-size: 10px;
            font-weight: 700;
        }

        .payment-table th:first-child {
            border-radius: 8px 0 0 8px;
        }

        .payment-table th:last-child {
            border-radius: 0 8px 8px 0;
        }

        .payment-table td {
            padding: 14px;
            color: var(--muted);
            border-bottom: 1px solid rgba(185,195,205,.09);
            font-size: 11px;
        }

        .payment-table tbody tr {
            transition: background-color .2s ease;
        }

        .payment-table tbody tr:hover {
            background: rgba(198,164,119,.055);
        }

        .payment-table td:first-child {
            color: var(--ivory);
            font-weight: 600;
        }

        .empty-state {
            padding: 30px 15px !important;
            color: var(--muted-dark) !important;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 8px;
            font-size: 25px;
        }

        /* FOOTER */

        .footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid rgba(185,195,205,.1);
            color: var(--muted-dark);
            font-size: 10px;
        }

        .footer strong {
            color: var(--gold-light);
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        /* OVERLAY */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(0,0,0,.65);
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .main-content {
                padding: 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .charts-grid {
                grid-template-columns: minmax(0, 1.4fr) minmax(250px, 1fr);
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }

            .sidebar.open {
                transform: translateX(0);
                box-shadow: 15px 0 40px rgba(0,0,0,.3);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                width: 100%;
                margin-left: 0;
            }

            .mobile-toggle {
                display: grid;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .room-chart-container {
                max-width: 250px;
            }
        }

        @media (max-width: 600px) {
            .main-content {
                padding: 19px 15px 25px;
            }

            .topbar {
                margin-bottom: 22px;
            }

            .topbar-left {
                gap: 10px;
            }

            .page-title {
                font-size: 21px;
            }

            .page-subtitle {
                font-size: 10px;
                line-height: 1.5;
            }

            .date-display {
                display: none;
            }

            .welcome-card {
                align-items: flex-start;
                flex-direction: column;
                padding: 23px 20px;
            }

            .welcome-title {
                font-size: 26px;
            }

            .welcome-description {
                font-size: 12px;
            }

            .welcome-date {
                display: flex;
                align-items: center;
                gap: 10px;
                width: 100%;
                text-align: left;
                padding: 11px 13px;
            }

            .welcome-date i {
                margin: 0;
            }

            .welcome-date strong {
                margin: 0;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 22px;
            }

            .stat-icon {
                width: 34px;
                height: 34px;
                font-size: 15px;
            }

            .panel {
                padding: 16px;
            }

            .chart-container {
                height: 230px;
            }

            .room-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .income-card {
                padding: 17px;
            }

            .footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .activity-item {
                gap: 10px;
            }
        }

        @media (max-width: 400px) {
            .main-content {
                padding-left: 12px;
                padding-right: 12px;
            }

            .topbar-actions {
                gap: 7px;
            }

            .welcome-title {
                font-size: 23px;
            }

            .section-heading h2 {
                font-size: 17px;
            }

            .section-heading p {
                font-size: 10px;
            }

            .panel-header {
                flex-wrap: wrap;
            }

            .chart-filter {
                max-width: 100%;
            }
        }

        @media (max-width: 360px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .topbar-actions {
                gap: 7px;
            }

            .stat-card {
                padding: 18px;
            }
        }

        /* SCROLLBAR */

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-deep);
        }

        ::-webkit-scrollbar-thumb {
            background: #626D78;
            border-radius: 20px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gold);
        }

        /* ACCESSIBILITY */

        button:focus-visible,
        a:focus-visible,
        select:focus-visible {
            outline: 2px solid var(--gold-light);
            outline-offset: 3px;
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

<div class="app-layout">

    <!-- SIDEBAR OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-logo">
                <i class="bi bi-house-heart-fill"></i>
            </div>

            <div>
                <div class="brand-name">KosHaven</div>
                <div class="brand-subtitle">Management System</div>
            </div>
=======

@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Selamat datang di pusat pengelolaan KosHaven.')

@section('admin-menu')
    @if(Route::has('admin.pengguna.index'))
        <a href="{{ route('admin.pengguna.index') }}"
           class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Manajemen Pengguna</span>
        </a>
    @endif
@endsection

@section('topbar-actions')
    <div class="ad-topbar-actions">
        <div class="ad-date-display">
            <i class="bi bi-calendar3"></i>
            <span id="currentDate"></span>
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        </div>

        <button class="ad-icon-button"
                type="button"
                id="notificationButton"
                aria-label="Notifikasi">
            <i class="bi bi-bell"></i>
            <span class="ad-notification-dot"></span>
        </button>
    </div>
@endsection

@section('content')

@php
    // ==========================================
    // DEFAULT DATA
    // ==========================================

    $totalKamar = $totalKamar ?? 0;
    $totalPenghuni = $totalPenghuni ?? 0;
    $totalTagihanBelumLunas = $totalTagihanBelumLunas ?? 0;
    $totalPembayaranDiterima = $totalPembayaranDiterima ?? 0;

    $kamarTerisi = $kamarTerisi ?? 0;
    $kamarTersedia = $kamarTersedia ?? 0;
    $kamarMaintenance = $kamarMaintenance ?? 0;
    $totalPendapatan = $totalPendapatan ?? 0;

    // Booking
    $totalBooking = $totalBooking ?? 0;
    $totalBookingMenunggu = $totalBookingMenunggu ?? 0;
    $totalBookingDisetujui = $totalBookingDisetujui ?? 0;
    $totalBookingDitolak = $totalBookingDitolak ?? 0;
    $totalBookingDibatalkan = $totalBookingDibatalkan ?? 0;
    $totalBookingSelesai = $totalBookingSelesai ?? 0;

<<<<<<< HEAD
            <a href="{{ route('admin.penghuni.index') }}" data-page-transition>
                <i class="bi bi-person-vcard"></i>
                Data User (Penghuni)
            </a>
=======
    $bookingTerbaru = $bookingTerbaru ?? collect();
    $bookingMenungguTerbaru = $bookingMenungguTerbaru ?? collect();
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

    // Tagihan
    $totalTagihan = $totalTagihan ?? 0;
    $totalTagihanTerlambat = $totalTagihanTerlambat ?? 0;
    $totalTagihanMenungguVerifikasi = $totalTagihanMenungguVerifikasi ?? 0;
    $totalTagihanDibayarSebagian = $totalTagihanDibayarSebagian ?? 0;
    $totalTagihanLunas = $totalTagihanLunas ?? 0;

    $tagihanTerbaru = $tagihanTerbaru ?? collect();

    // Pembayaran
    $totalPembayaranMenunggu = $totalPembayaranMenunggu ?? 0;

    // Aktivitas dan pembayaran
    $aktivitasTerbaru = $aktivitasTerbaru ?? collect();
    $pembayaranTerbaru = $pembayaranTerbaru ?? collect();

    // Grafik
    $chart6Bulan = $chart6Bulan ?? [
        'labels' => [],
        'pembayaran' => [],
        'tagihan' => [],
    ];

    $chart12Bulan = $chart12Bulan ?? [
        'labels' => [],
        'pembayaran' => [],
        'tagihan' => [],
    ];

<<<<<<< HEAD
        <nav class="sidebar-nav">
            <a href="{{ route('admin.profil.index') }}" data-page-transition>
                <i class="bi bi-gear"></i>
                Profil Owner
            </a>
        </nav>
=======
    // Helper tampilan status
    $statusLabel = function ($status) {
        return ucfirst(str_replace('_', ' ', $status ?? '-'));
    };
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

    $statusClass = function ($status) {
        return match (strtolower($status ?? '')) {
            'disetujui', 'lunas', 'selesai' => 'ad-status-success',
            'ditolak', 'dibatalkan', 'terlambat' => 'ad-status-danger',
            default => 'ad-status-warning',
        };
    };
@endphp

<<<<<<< HEAD
            <div class="admin-profile">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'O', 0, 1)) }}
                </div>

                <div class="admin-info">
                    <strong>{{ auth()->user()->name ?? 'Owner' }}</strong>
                    <span>Owner KosHaven</span>
                </div>

                <i class="bi bi-three-dots-vertical" style="color:var(--muted-dark)"></i>
=======
<div class="ad-dashboard">

    {{-- ==========================================
         WELCOME
    =========================================== --}}
    <section class="ad-welcome-card">
        <div class="ad-welcome-content">
            <div class="ad-welcome-eyebrow">
                <i class="bi bi-stars"></i>
                KOSHAVEN MANAGEMENT
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            </div>

            <h2 class="ad-welcome-title">
                Halo, {{ auth()->user()->name ?? 'Administrator' }}!
                <br>
                Selamat datang di <span>KosHaven.</span>
            </h2>

            <p class="ad-welcome-description">
                Kelola seluruh aktivitas kos dengan lebih mudah,
                mulai dari data kamar, penghuni, booking, tagihan,
                hingga pembayaran dalam satu dashboard.
            </p>
        </div>

        <div class="ad-welcome-date">
            <i class="bi bi-calendar2-week"></i>
            <span>Hari ini</span>
            <strong id="welcomeDate"></strong>
        </div>
    </section>

<<<<<<< HEAD
    <!-- MAIN CONTENT -->
    <main class="main-content" data-page-enter>

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">

                <button class="icon-button mobile-toggle"
                        type="button"
                        onclick="toggleSidebar()"
                        aria-label="Buka menu navigasi"
                        aria-controls="sidebar"
                        aria-expanded="false"
                        id="mobileToggle">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h1 class="page-title">Dashboard Owner</h1>
                    <p class="page-subtitle">
                        Selamat datang di pusat pengelolaan KosHaven.
                    </p>
                </div>

            </div>

            <div class="topbar-actions">

                <div class="date-display">
                    <i class="bi bi-calendar3"></i>
                    <span id="currentDate"></span>
                </div>

                <button class="icon-button"
                        type="button"
                        onclick="showNotification()"
                        aria-label="Notifikasi">
                    <i class="bi bi-bell"></i>
                    <span class="notification-dot"></span>
                </button>

            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome-card">

            <div class="welcome-content">

                <div class="welcome-eyebrow">
                    <i class="bi bi-stars"></i>
                    KOSHAVEN MANAGEMENT
                </div>

                <h2 class="welcome-title">
                    Halo, {{ auth()->user()->name ?? 'Administrator' }}!
                    <br>
                    Selamat datang di <span>KosHaven.</span>
                </h2>

                <p class="welcome-description">
                    Kelola seluruh aktivitas kos dengan lebih mudah,
                    mulai dari data kamar, penghuni, tagihan, hingga
                    pembayaran dalam satu dashboard.
                </p>

            </div>

            <div class="welcome-date">
                <i class="bi bi-calendar2-week"></i>
                <span>Hari ini</span>
                <strong id="welcomeDate"></strong>
            </div>

        </section>

        <!-- STATISTICS -->
        <div class="section-heading">
=======
    {{-- ==========================================
         STATISTICS
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            <div>
                <h2>Ringkasan Dashboard</h2>
                <p>Informasi utama pengelolaan kos</p>
            </div>
        </div>

        <div class="ad-stats-grid">

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Total Kamar</span>
                    <div class="ad-stat-icon ad-icon-green">
                        <i class="bi bi-door-open"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalKamar }}">
                    {{ number_format($totalKamar, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-buildings"></i>
                    Seluruh kamar terdaftar
                </div>
            </article>

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Total Penghuni</span>
                    <div class="ad-stat-icon ad-icon-blue">
                        <i class="bi bi-people"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalPenghuni }}">
                    {{ number_format($totalPenghuni, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-person-check"></i>
                    Penghuni aktif
                </div>
            </article>

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Tagihan Belum Lunas</span>
                    <div class="ad-stat-icon ad-icon-red">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalTagihanBelumLunas }}">
                    {{ number_format($totalTagihanBelumLunas, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-clock-history"></i>
                    Menunggu penyelesaian
                </div>
            </article>

            <article class="ad-stat-card">
                <div class="ad-stat-top">
                    <span class="ad-stat-label">Pembayaran Diterima</span>
                    <div class="ad-stat-icon ad-icon-gold">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>

                <div class="ad-stat-value"
                     data-count-up="{{ (int) $totalPembayaranDiterima }}">
                    {{ number_format($totalPembayaranDiterima, 0, ',', '.') }}
                </div>

                <div class="ad-stat-note">
                    <i class="bi bi-check-circle"></i>
                    Pembayaran disetujui
                </div>
            </article>

        </div>
    </section>

    {{-- ==========================================
         CHARTS
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Analisis Keuangan & Kamar</h2>
                <p>Pantau perkembangan pembayaran dan kondisi kamar</p>
            </div>
        </div>

        <div class="ad-charts-grid">

            <article class="ad-panel">
                <div class="ad-panel-header">
                    <div>
                        <h3>Grafik Pembayaran</h3>
                        <p>Perbandingan jumlah pembayaran dan tagihan</p>
                    </div>

                    <select class="ad-chart-filter"
                            id="paymentFilter"
                            aria-label="Periode grafik pembayaran">
                        <option value="6">6 Bulan</option>
                        <option value="12">12 Bulan</option>
                    </select>
                </div>

                <div class="ad-chart-container">
                    <canvas id="paymentChart"></canvas>
                </div>
            </article>

            <article class="ad-panel">
                <div class="ad-panel-header">
                    <div>
                        <h3>Status Kamar</h3>
                        <p>Ringkasan kondisi kamar saat ini</p>
                    </div>
                </div>

                <div class="ad-room-chart-container">
                    <canvas id="roomChart"></canvas>
                </div>

                <div class="ad-room-legend">
                    <div class="ad-legend-item">
                        <div class="ad-legend-left">
                            <span class="ad-legend-dot ad-dot-occupied"></span>
                            Kamar Terisi
                        </div>
                        <strong>{{ number_format($kamarTerisi, 0, ',', '.') }}</strong>
                    </div>

                    <div class="ad-legend-item">
                        <div class="ad-legend-left">
                            <span class="ad-legend-dot ad-dot-available"></span>
                            Kamar Tersedia
                        </div>
                        <strong>{{ number_format($kamarTersedia, 0, ',', '.') }}</strong>
                    </div>

                    <div class="ad-legend-item">
                        <div class="ad-legend-left">
                            <span class="ad-legend-dot ad-dot-maintenance"></span>
                            Maintenance
                        </div>
                        <strong>{{ number_format($kamarMaintenance, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </article>

        </div>
    </section>

    {{-- ==========================================
         INCOME
    =========================================== --}}
    <section class="ad-income-card">
        <div>
            <div class="ad-income-label">
                <i class="bi bi-graph-up-arrow"></i>
                Total Pendapatan Diterima
            </div>

            <div class="ad-income-value"
                 data-count-up="{{ (float) $totalPendapatan }}"
                 data-count-prefix="Rp ">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
        </div>

        <div class="ad-income-icon">
            <i class="bi bi-cash-stack"></i>
        </div>
    </section>

    {{-- ==========================================
         ROOM SUMMARY
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Ringkasan Kamar</h2>
                <p>Informasi ketersediaan kamar kos</p>
            </div>

            @if(Route::has('admin.kamar.index'))
                <a href="{{ route('admin.kamar.index') }}" class="ad-section-link">
                    Lihat Semua
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        <div class="ad-room-summary-grid">

            <div class="ad-room-summary-item">
                <span>Total Kamar</span>
                <strong data-count-up="{{ (int) $totalKamar }}">
                    {{ number_format($totalKamar, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ad-room-summary-item">
                <span>Kamar Terisi</span>
                <strong class="ad-summary-occupied"
                        data-count-up="{{ (int) $kamarTerisi }}">
                    {{ number_format($kamarTerisi, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ad-room-summary-item">
                <span>Kamar Tersedia</span>
                <strong class="ad-summary-available"
                        data-count-up="{{ (int) $kamarTersedia }}">
                    {{ number_format($kamarTersedia, 0, ',', '.') }}
                </strong>
            </div>

            <div class="ad-room-summary-item">
                <span>Maintenance</span>
                <strong class="ad-summary-maintenance"
                        data-count-up="{{ (int) $kamarMaintenance }}">
                    {{ number_format($kamarMaintenance, 0, ',', '.') }}
                </strong>
            </div>

        </div>
    </section>

    {{-- ==========================================
         BOOKING SUMMARY
    =========================================== --}}
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <h2>Ringkasan Booking</h2>
                <p>Pantau permohonan pemesanan kamar dari calon penghuni</p>
            </div>

            @if(Route::has('admin.booking.index'))
                <a href="{{ route('admin.booking.index') }}" class="ad-section-link">
                    Kelola Booking
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        {{-- BOOKING COUNTERS --}}
        <div class="ad-booking-stats">

            <div class="ad-mini-stat ad-mini-pending">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <span>Menunggu</span>
                    <strong>{{ number_format($totalBookingMenunggu, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-approved">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span>Disetujui</span>
                    <strong>{{ number_format($totalBookingDisetujui, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-rejected">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <span>Ditolak</span>
                    <strong>{{ number_format($totalBookingDitolak, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-cancelled">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <div>
                    <span>Dibatalkan</span>
                    <strong>{{ number_format($totalBookingDibatalkan, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-mini-stat ad-mini-finished">
                <div class="ad-mini-stat-icon">
                    <i class="bi bi-flag"></i>
                </div>
                <div>
                    <span>Selesai</span>
                    <strong>{{ number_format($totalBookingSelesai, 0, ',', '.') }}</strong>
                </div>
            </div>

        </div>

        {{-- PENDING BOOKING TABLE --}}
        <article class="ad-panel ad-data-panel">
            <div class="ad-panel-header">
                <div>
                    <h3>Booking Menunggu Persetujuan</h3>
                    <p>Pengajuan yang perlu diperiksa oleh Owner</p>
                </div>

                @if(Route::has('admin.booking.index'))
                    <a href="{{ route('admin.booking.index') }}" class="ad-panel-link">
                        Lihat Semua
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="ad-table-wrapper">
                <table class="ad-data-table">
                    <thead>
                        <tr>
                            <th>Nama Penghuni</th>
                            <th>Nomor Kamar</th>
                            <th>Tanggal Booking</th>
                            <th>Tanggal Masuk</th>
                            <th>Nominal DP</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookingMenungguTerbaru as $booking)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $booking->nama_penghuni ?? '-' }}
                                    </strong>
                                </td>

                                <td>{{ $booking->nomor_kamar ?? '-' }}</td>

                                <td>
                                    @if(!empty($booking->tanggal_booking))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if(!empty($booking->tanggal_masuk))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_masuk)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($booking->nominal_dp ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="ad-status ad-status-warning">
                                        Menunggu
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-calendar-check"></i>
                                        <strong>Tidak Ada Booking Menunggu</strong>
                                        <p>Pengajuan booking yang belum diproses akan muncul di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        {{-- LATEST BOOKING --}}
        <article class="ad-panel ad-data-panel ad-panel-spaced">
            <div class="ad-panel-header">
                <div>
                    <h3>Booking Terbaru</h3>
                    <p>Lima aktivitas pemesanan kamar terakhir</p>
                </div>

                @if(Route::has('admin.booking.index'))
                    <a href="{{ route('admin.booking.index') }}" class="ad-panel-link">
                        Kelola Booking
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="ad-table-wrapper">
                <table class="ad-data-table">
                    <thead>
                        <tr>
                            <th>Nama Penghuni</th>
                            <th>Kamar</th>
                            <th>Tanggal Booking</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookingTerbaru as $booking)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $booking->nama_penghuni ?? '-' }}
                                    </strong>
                                </td>

                                <td>{{ $booking->nomor_kamar ?? '-' }}</td>

                                <td>
                                    @if(!empty($booking->tanggal_booking))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if(!empty($booking->tanggal_masuk))
                                        {{ \Carbon\Carbon::parse($booking->tanggal_masuk)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="ad-status {{ $statusClass($booking->status ?? '') }}">
                                        {{ $statusLabel($booking->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <strong>Belum Ada Data Booking</strong>
                                        <p>Data pemesanan kamar akan ditampilkan di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

    </section>

    {{-- ==========================================
         BILL SUMMARY
    =========================================== --}}
    <section class="ad-section">

        <div class="ad-section-heading">
            <div>
                <h2>Ringkasan Tagihan</h2>
                <p>Pantau kewajiban pembayaran seluruh penghuni</p>
            </div>

            @if(Route::has('admin.tagihan.index'))
                <a href="{{ route('admin.tagihan.index') }}" class="ad-section-link">
                    Kelola Tagihan
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        {{-- BILL COUNTERS --}}
        <div class="ad-bill-stats">

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-total">
                    <i class="bi bi-receipt"></i>
                </span>
                <div>
                    <span>Total Tagihan</span>
                    <strong>{{ number_format($totalTagihan, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-unpaid">
                    <i class="bi bi-clock-history"></i>
                </span>
                <div>
                    <span>Belum Lunas</span>
                    <strong>{{ number_format($totalTagihanBelumLunas, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-late">
                    <i class="bi bi-exclamation-circle"></i>
                </span>
                <div>
                    <span>Terlambat</span>
                    <strong>{{ number_format($totalTagihanTerlambat, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-review">
                    <i class="bi bi-hourglass"></i>
                </span>
                <div>
                    <span>Menunggu Verifikasi</span>
                    <strong>{{ number_format($totalTagihanMenungguVerifikasi, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-partial">
                    <i class="bi bi-pie-chart"></i>
                </span>
                <div>
                    <span>Dibayar Sebagian</span>
                    <strong>{{ number_format($totalTagihanDibayarSebagian, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="ad-bill-stat">
                <span class="ad-bill-stat-icon ad-bill-icon-paid">
                    <i class="bi bi-check-circle"></i>
                </span>
                <div>
                    <span>Lunas</span>
                    <strong>{{ number_format($totalTagihanLunas, 0, ',', '.') }}</strong>
                </div>
            </div>

        </div>

        {{-- LATEST BILLS --}}
        <article class="ad-panel ad-data-panel">
            <div class="ad-panel-header">
                <div>
                    <h3>Tagihan Terbaru</h3>
                    <p>Daftar tagihan yang tercatat dalam sistem</p>
                </div>

                @if(Route::has('admin.tagihan.index'))
                    <a href="{{ route('admin.tagihan.index') }}" class="ad-panel-link">
                        Lihat Semua
                        <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="ad-table-wrapper">
                <table class="ad-data-table">
                    <thead>
                        <tr>
                            <th>Nomor Invoice</th>
                            <th>Nama Penghuni</th>
                            <th>Kamar</th>
                            <th>Periode</th>
                            <th>Total Tagihan</th>
                            <th>Sisa Tagihan</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tagihanTerbaru as $tagihan)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $tagihan->nomor_invoice ?: 'INV-' . $tagihan->id }}
                                    </strong>
                                </td>

                                <td>{{ $tagihan->nama_penghuni ?? '-' }}</td>

                                <td>{{ $tagihan->nomor_kamar ?? '-' }}</td>

                                <td>{{ $tagihan->periode ?? '-' }}</td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($tagihan->total_kewajiban ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($tagihan->sisa_tagihan ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if(!empty($tagihan->tanggal_jatuh_tempo))
                                        {{ \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="ad-status {{ $statusClass($tagihan->status_tampilan ?? $tagihan->status ?? '') }}">
                                        {{ $statusLabel($tagihan->status_tampilan ?? $tagihan->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-receipt"></i>
                                        <strong>Belum Ada Data Tagihan</strong>
                                        <p>Tagihan penghuni akan muncul di sini setelah dibuat.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

    </section>

    {{-- ==========================================
         RECENT ACTIVITY
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Aktivitas Terbaru</h2>
                <p>Aktivitas terakhir dalam sistem KosHaven</p>
            </div>
        </div>

        <article class="ad-panel">
            <div class="ad-activity-list">

                @forelse($aktivitasTerbaru as $aktivitas)
                    @php
                        $jenisAktivitas = data_get($aktivitas, 'jenis', '');
                    @endphp

                    <div class="ad-activity-item">
                        <div class="ad-activity-icon">
                            @if($jenisAktivitas === 'pembayaran')
                                <i class="bi bi-wallet2"></i>
                            @elseif($jenisAktivitas === 'booking')
                                <i class="bi bi-calendar-check"></i>
                            @else
                                <i class="bi bi-activity"></i>
                            @endif
                        </div>

                        <div class="ad-activity-content">
                            <strong>
                                {{ data_get($aktivitas, 'nama', 'Aktivitas sistem') }}
                            </strong>

                            <p>
                                {{ data_get($aktivitas, 'keterangan', '-') }}
                            </p>

                            <span class="ad-activity-time">
                                <i class="bi bi-clock"></i>
                                @if(data_get($aktivitas, 'created_at'))
                                    {{ \Carbon\Carbon::parse(data_get($aktivitas, 'created_at'))->diffForHumans() }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>

                        @if(data_get($aktivitas, 'status'))
                            <span class="ad-status {{ $statusClass(data_get($aktivitas, 'status')) }}">
                                {{ $statusLabel(data_get($aktivitas, 'status')) }}
                            </span>
                        @endif
                    </div>

                @empty
                    <div class="ad-empty-state">
                        <i class="bi bi-inbox"></i>
                        <strong>Belum Ada Aktivitas</strong>
                        <p>Aktivitas terbaru sistem akan ditampilkan di sini.</p>
                    </div>
                @endforelse

            </div>
        </article>
    </section>

    {{-- ==========================================
         RECENT PAYMENTS
    =========================================== --}}
    <section class="ad-section">
        <div class="ad-section-heading">
            <div>
                <h2>Pembayaran Terbaru</h2>
                <p>Daftar transaksi pembayaran penghuni</p>
            </div>

            @if(Route::has('admin.pembayaran.index'))
                <a href="{{ route('admin.pembayaran.index') }}" class="ad-section-link">
                    Lihat Semua
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            @endif
        </div>

        <article class="ad-panel ad-payment-panel">
            <div class="ad-table-wrapper">
                <table class="ad-payment-table">
                    <thead>
                        <tr>
                            <th>Nama Penghuni</th>
                            <th>Nomor Kamar</th>
                            <th>Periode</th>
                            <th>Jenis Pembayaran</th>
                            <th>Jumlah Bayar</th>
                            <th>Tanggal Bayar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pembayaranTerbaru as $pembayaran)
                            <tr>
                                <td>
                                    <strong class="ad-table-name">
                                        {{ $pembayaran->nama_penghuni ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $pembayaran->nomor_kamar ?? '-' }}
                                </td>

                                <td>
                                    {{ $pembayaran->periode ?? '-' }}
                                </td>

                                <td>
                                    {{ $statusLabel($pembayaran->jenis_pembayaran ?? '-') }}
                                </td>

                                <td class="ad-table-money">
                                    Rp{{ number_format($pembayaran->jumlah_bayar ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if(!empty($pembayaran->tanggal_pembayaran))
                                        {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <span class="ad-status {{ $statusClass($pembayaran->status ?? '') }}">
                                        {{ $statusLabel($pembayaran->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="ad-empty-state">
                                        <i class="bi bi-receipt"></i>
                                        <strong>Belum Ada Data Pembayaran</strong>
                                        <p>Transaksi pembayaran akan muncul setelah tersedia.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
<<<<<<< HEAD

        </section>

        <!-- FOOTER -->
        <footer class="footer">
            <span>
                Â© {{ date('Y') }} <strong>KosHaven</strong>.
                All rights reserved.
            </span>

            <span>Smart Boarding House Management System</span>
        </footer>

    </main>
=======
        </article>
    </section>
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

</div>
@endsection

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('styles')
<style>
/* =========================================================
   KOSHAVEN ADMIN DASHBOARD
   WARNA MENGIKUTI DESAIN DASHBOARD LAMA
========================================================= */

.ad-dashboard {
    --ad-primary: #24483D;
    --ad-primary-dark: #18372E;
    --ad-green-soft: #527665;
    --ad-green-pale: #EAF1EB;
    --ad-cream: #F5F3EB;
    --ad-white: #FFFFFF;
    --ad-gold: #C69B62;
    --ad-text: #24332D;
    --ad-muted: #75817A;
    --ad-border: #E5E9E3;
    --ad-green: #397C59;
    --ad-red: #B96D67;
    --ad-orange: #A9824E;
    --ad-blue: #527665;

    width: 100%;
    max-width: 1650px;
    margin: 0 auto;
    padding: 30px 35px;
    color: var(--ad-text);
    background: var(--ad-cream);
    font-family: 'DM Sans', sans-serif;
}

.ad-dashboard *,
.ad-dashboard *::before,
.ad-dashboard *::after {
    box-sizing: border-box;
}

.ad-dashboard a {
    text-decoration: none;
}

/* TOPBAR */

.ad-topbar-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ad-date-display {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 10px 14px;
    color: var(--ad-muted);
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 10px;
    font-size: 11px;
}

.ad-date-display i {
    color: var(--ad-primary);
}

.ad-icon-button {
    position: relative;
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    color: var(--ad-primary);
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 12px;
    font-size: 17px;
    cursor: pointer;
    transition: .2s ease;
}

.ad-icon-button:hover {
    color: var(--ad-gold);
    border-color: var(--ad-gold);
}

.ad-notification-dot {
    position: absolute;
    top: 9px;
    right: 9px;
    width: 7px;
    height: 7px;
    background: var(--ad-gold);
    border-radius: 50%;
}

/* WELCOME */

.ad-welcome-card {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    min-height: 205px;
    padding: 30px 34px;
    margin-bottom: 30px;
    overflow: hidden;
    color: var(--ad-white);
    background: linear-gradient(110deg, var(--ad-primary-dark), var(--ad-primary));
    border: 1px solid rgba(36,72,61,.12);
    border-radius: 22px;
    box-shadow: 0 18px 50px rgba(28,55,44,.13);
}

.ad-welcome-card::before,
.ad-welcome-card::after {
    position: absolute;
    content: "";
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    pointer-events: none;
}

.ad-welcome-card::before {
    width: 260px;
    height: 260px;
    top: -160px;
    right: 80px;
}

.ad-welcome-card::after {
    width: 190px;
    height: 190px;
    right: -55px;
    bottom: -125px;
}

.ad-welcome-content {
    position: relative;
    z-index: 1;
    max-width: 720px;
    min-width: 0;
}

.ad-welcome-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 13px;
    color: #E5D0AF;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.ad-welcome-title {
    margin: 0;
    color: #FFFFFF !important;
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: clamp(24px, 3vw, 31px);
    font-weight: 800;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.ad-welcome-title span {
    color: #FFFFFF !important;
}

.ad-welcome-description {
    max-width: 610px;
    margin: 10px 0 0;
    color: #E1EAE4;
    font-size: 12px;
    line-height: 1.8;
}

.ad-welcome-date {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 150px;
    padding: 18px;
    text-align: center;
    background: rgba(255,255,255,.09);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 15px;
}

.ad-welcome-date i {
    margin-bottom: 8px;
    color: #E5D0AF;
    font-size: 23px;
}

.ad-welcome-date span {
    color: #D5E1D9;
    font-size: 10px;
}

.ad-welcome-date strong {
    margin-top: 5px;
    color: var(--ad-white);
    font-size: 11px;
    line-height: 1.5;
}

/* SECTION */

.ad-section {
    margin-bottom: 29px;
}

.ad-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 17px;
}

.ad-section-heading h2 {
    margin: 0;
    color: var(--ad-primary-dark);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 21px;
    font-weight: 800;
}

.ad-section-heading p {
    margin: 5px 0 0;
    color: var(--ad-muted);
    font-size: 11px;
}

.ad-section-link,
.ad-panel-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    flex-shrink: 0;
    color: var(--ad-primary);
    font-size: 10px;
    font-weight: 700;
    transition: color .2s ease;
}

.ad-section-link:hover,
.ad-panel-link:hover {
    color: var(--ad-gold);
}

/* STATISTICS */

.ad-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.ad-stat-card {
    min-width: 0;
    padding: 21px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(28,55,44,.055);
    transition: transform .2s ease, box-shadow .2s ease;
}

.ad-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 30px rgba(28,55,44,.09);
}

.ad-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.ad-stat-label {
    color: var(--ad-muted);
    font-size: 11px;
    line-height: 1.5;
}

.ad-stat-icon {
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 13px;
    font-size: 19px;
}

.ad-icon-green {
    color: var(--ad-primary);
    background: var(--ad-green-pale);
}

.ad-icon-blue {
    color: var(--ad-green-soft);
    background: #EEF3EF;
}

.ad-icon-red {
    color: var(--ad-red);
    background: #F7ECE9;
}

.ad-icon-gold {
    color: var(--ad-orange);
    background: #F5EFE4;
}

.ad-stat-value {
    margin-top: 15px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: clamp(23px, 2.2vw, 29px);
    font-weight: 800;
    letter-spacing: -.5px;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}

.ad-stat-note {
    margin-top: 7px;
    color: var(--ad-muted);
    font-size: 9px;
}

.ad-stat-note i {
    margin-right: 4px;
}

/* PANELS AND CHARTS */

.ad-panel {
    min-width: 0;
    padding: 23px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(28,55,44,.055);
}

.ad-panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.ad-panel-header h3 {
    margin: 0;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 17px;
    font-weight: 800;
}

.ad-panel-header p {
    margin: 5px 0 0;
    color: var(--ad-muted);
    font-size: 10px;
    line-height: 1.6;
}

.ad-charts-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(280px, 1fr);
    gap: 20px;
}

.ad-chart-filter {
    max-width: 120px;
    padding: 8px 10px;
    color: var(--ad-primary);
    background: var(--ad-green-pale);
    border: 1px solid var(--ad-border);
    border-radius: 8px;
    outline: none;
    font-size: 10px;
}

.ad-chart-container {
    position: relative;
    width: 100%;
    height: 260px;
}

.ad-room-chart-container {
    position: relative;
    width: 100%;
    max-width: 280px;
    height: 220px;
    margin: auto;
}

.ad-room-legend {
    display: grid;
    gap: 11px;
    margin-top: 20px;
}

.ad-legend-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    color: var(--ad-muted);
    font-size: 10px;
}

.ad-legend-left {
    display: flex;
    align-items: center;
    gap: 9px;
}

.ad-legend-dot {
    width: 9px;
    height: 9px;
    flex-shrink: 0;
    border-radius: 3px;
}

.ad-dot-occupied {
    background: #527665;
}

.ad-dot-available {
    background: #C69B62;
}

.ad-dot-maintenance {
    background: #AAB7AD;
}

.ad-legend-item strong {
    color: var(--ad-primary);
    font-size: 12px;
    font-variant-numeric: tabular-nums;
}

/* INCOME */

.ad-income-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 22px 25px;
    margin-bottom: 29px;
    background: linear-gradient(110deg, #F5EFE4, #FFFFFF);
    border: 1px solid rgba(198,155,98,.35);
    border-radius: 17px;
}

.ad-income-label {
    color: var(--ad-muted);
    font-size: 11px;
}

.ad-income-label i {
    margin-right: 5px;
    color: var(--ad-gold);
}

.ad-income-value {
    margin-top: 7px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 800;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}

.ad-income-icon {
    display: grid;
    place-items: center;
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    color: var(--ad-orange);
    background: #F5EFE4;
    border: 1px solid rgba(198,155,98,.25);
    border-radius: 15px;
    font-size: 23px;
}

/* ROOM SUMMARY */

.ad-room-summary-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
}

.ad-room-summary-item {
    min-width: 0;
    padding: 18px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(28,55,44,.04);
}

.ad-room-summary-item span {
    color: var(--ad-muted);
    font-size: 10px;
}

.ad-room-summary-item strong {
    display: block;
    margin-top: 8px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 23px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.ad-room-summary-item .ad-summary-occupied {
    color: var(--ad-green-soft);
}

.ad-room-summary-item .ad-summary-available {
    color: var(--ad-gold);
}

.ad-room-summary-item .ad-summary-maintenance {
    color: var(--ad-muted);
}

/* BOOKING SUMMARY */

.ad-booking-stats {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 17px;
}

.ad-mini-stat {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    padding: 15px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(28,55,44,.04);
}

.ad-mini-stat-icon {
    display: grid;
    place-items: center;
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    border-radius: 11px;
    font-size: 15px;
}

.ad-mini-stat span:not(.ad-mini-stat-icon) {
    display: block;
    color: var(--ad-muted);
    font-size: 9px;
    line-height: 1.4;
}

.ad-mini-stat strong {
    display: block;
    margin-top: 4px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 20px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.ad-mini-pending .ad-mini-stat-icon {
    color: #A9824E;
    background: #F5EFE4;
}

.ad-mini-approved .ad-mini-stat-icon {
    color: #397C59;
    background: #EAF4ED;
}

.ad-mini-rejected .ad-mini-stat-icon {
    color: #B96D67;
    background: #F7ECE9;
}

.ad-mini-cancelled .ad-mini-stat-icon {
    color: #8B7771;
    background: #F1ECEA;
}

.ad-mini-finished .ad-mini-stat-icon {
    color: #527665;
    background: #EAF1EB;
}

/* BILL SUMMARY */

.ad-bill-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 17px;
}

.ad-bill-stat {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 15px;
    background: var(--ad-white);
    border: 1px solid var(--ad-border);
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(28,55,44,.04);
}

.ad-bill-stat-icon {
    display: grid;
    place-items: center;
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 16px;
}

.ad-bill-stat > div {
    min-width: 0;
}

.ad-bill-stat > div > span {
    display: block;
    color: var(--ad-muted);
    font-size: 9px;
    line-height: 1.5;
}

.ad-bill-stat strong {
    display: block;
    margin-top: 4px;
    color: var(--ad-primary);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 20px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.ad-bill-icon-total {
    color: var(--ad-primary);
    background: var(--ad-green-pale);
}

.ad-bill-icon-unpaid,
.ad-bill-icon-review {
    color: #A9824E;
    background: #F5EFE4;
}

.ad-bill-icon-late {
    color: #B96D67;
    background: #F7ECE9;
}

.ad-bill-icon-partial {
    color: #527665;
    background: #EEF3EF;
}

.ad-bill-icon-paid {
    color: #397C59;
    background: #EAF4ED;
}

/* DATA TABLES */

.ad-data-panel {
    margin-top: 0;
}

.ad-panel-spaced {
    margin-top: 17px;
}

.ad-table-wrapper {
    width: 100%;
    overflow-x: auto;
    overscroll-behavior-x: contain;
    scrollbar-width: thin;
    scrollbar-color: #C9D5CC transparent;
    -webkit-overflow-scrolling: touch;
}

.ad-data-table,
.ad-payment-table {
    width: 100%;
    min-width: 680px;
    border-collapse: collapse;
}

.ad-data-table th,
.ad-payment-table th {
    padding: 14px 13px;
    color: var(--ad-primary);
    background: var(--ad-green-pale);
    text-align: left;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .3px;
    white-space: nowrap;
}

.ad-data-table th:first-child,
.ad-payment-table th:first-child {
    border-radius: 9px 0 0 9px;
}

.ad-data-table th:last-child,
.ad-payment-table th:last-child {
    border-radius: 0 9px 9px 0;
}

.ad-data-table td,
.ad-payment-table td {
    padding: 14px 13px;
    color: var(--ad-muted);
    border-bottom: 1px solid var(--ad-border);
    font-size: 10px;
    white-space: nowrap;
}

.ad-data-table tbody tr,
.ad-payment-table tbody tr {
    transition: background .2s ease;
}

.ad-data-table tbody tr:hover,
.ad-payment-table tbody tr:hover {
    background: #F8FAF7;
}

.ad-data-table tbody tr:last-child td,
.ad-payment-table tbody tr:last-child td {
    border-bottom: none;
}

.ad-table-name {
    color: var(--ad-primary);
    font-size: 10px;
    font-weight: 700;
}

.ad-table-money {
    color: var(--ad-primary) !important;
    font-weight: 700;
}

/* ACTIVITY */

.ad-activity-list {
    display: flex;
    flex-direction: column;
}

.ad-activity-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 15px 0;
    border-bottom: 1px solid var(--ad-border);
}

.ad-activity-item:first-child {
    padding-top: 0;
}

.ad-activity-item:last-child {
    padding-bottom: 0;
    border-bottom: none;
}

.ad-activity-icon {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    color: var(--ad-primary);
    background: var(--ad-green-pale);
    border-radius: 12px;
    font-size: 16px;
}

.ad-activity-content {
    flex: 1;
    min-width: 0;
}

.ad-activity-content strong {
    display: block;
    color: var(--ad-text);
    font-size: 11px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.ad-activity-content p {
    margin: 4px 0 0;
    color: var(--ad-muted);
    font-size: 10px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.ad-activity-time {
    display: block;
    margin-top: 6px;
    color: #8B968F;
    font-size: 9px;
}

.ad-activity-time i {
    margin-right: 4px;
}

/* STATUS */

.ad-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    flex-shrink: 0;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.ad-status-success {
    color: #397C59;
    background: #EAF4ED;
}

.ad-status-warning {
    color: #A9824E;
    background: #F5EFE4;
}

.ad-status-danger {
    color: #B96D67;
    background: #F7ECE9;
}

/* EMPTY STATE */

.ad-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 145px;
    padding: 25px 15px;
    text-align: center;
}

.ad-empty-state > i {
    color: #9AA79E;
    font-size: 25px;
}

.ad-empty-state strong {
    color: var(--ad-primary);
    font-size: 11px;
}

.ad-empty-state p {
    margin: 0;
    color: var(--ad-muted);
    font-size: 10px;
    line-height: 1.6;
}

/* RESPONSIVE */

@media (max-width: 1250px) {
    .ad-stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ad-charts-grid {
        grid-template-columns: 1fr;
    }

    .ad-room-chart-container {
        max-width: 250px;
    }

    .ad-booking-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .ad-bill-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .ad-dashboard {
        padding: 27px 25px;
    }

    .ad-welcome-card {
        min-height: 185px;
    }

    .ad-booking-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ad-bill-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .ad-dashboard {
        padding: 21px 15px;
    }

    .ad-welcome-card {
        align-items: flex-start;
        flex-direction: column;
        min-height: auto;
        padding: 24px 20px;
        margin-bottom: 25px;
    }

    .ad-welcome-title {
        font-size: 23px;
    }

    .ad-welcome-description {
        font-size: 10px;
    }

    .ad-welcome-date {
        flex-direction: row;
        justify-content: flex-start;
        gap: 10px;
        width: 100%;
        padding: 11px 13px;
        text-align: left;
    }

    .ad-welcome-date i {
        margin: 0;
    }

    .ad-welcome-date strong {
        margin: 0;
    }

    .ad-section-heading h2 {
        font-size: 19px;
    }

    .ad-stats-grid {
        grid-template-columns: 1fr;
        gap: 11px;
    }

    .ad-stat-card {
        padding: 17px;
    }

    .ad-stat-value {
        font-size: 25px;
    }

    .ad-panel {
        padding: 17px;
    }

    .ad-panel-header h3 {
        font-size: 16px;
    }

    .ad-chart-container {
        height: 230px;
    }

    .ad-room-summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ad-income-card {
        padding: 17px;
    }

    .ad-income-value {
        font-size: 23px;
    }

    .ad-booking-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .ad-mini-stat {
        padding: 12px;
    }

    .ad-bill-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .ad-bill-stat {
        padding: 12px;
    }

    .ad-activity-item {
        gap: 10px;
    }

    .ad-activity-item .ad-status {
        font-size: 8px;
        padding: 5px 7px;
    }

    .ad-data-table,
    .ad-payment-table {
        min-width: 680px;
    }

    .ad-date-display {
        display: none;
    }

    .ad-topbar-actions {
        gap: 7px;
    }
}

@media (max-width: 400px) {
    .ad-dashboard {
        padding-right: 12px;
        padding-left: 12px;
    }

    .ad-welcome-title {
        font-size: 21px;
    }

    .ad-section-heading h2 {
        font-size: 17px;
    }

    .ad-panel-header {
        flex-wrap: wrap;
    }

    .ad-chart-filter {
        max-width: 100%;
    }

    .ad-room-summary-item {
        padding: 14px;
    }

    .ad-room-summary-item strong {
        font-size: 21px;
    }

    .ad-mini-stat {
        gap: 8px;
    }

    .ad-mini-stat-icon {
        width: 32px;
        height: 32px;
    }

    .ad-mini-stat strong,
    .ad-bill-stat strong {
        font-size: 18px;
    }
}

@media (max-width: 360px) {
    .ad-stats-grid {
        grid-template-columns: 1fr;
    }

    .ad-panel {
        padding: 14px;
    }

    .ad-activity-item {
        flex-wrap: wrap;
    }

    .ad-activity-content {
        flex-basis: calc(100% - 55px);
    }

    .ad-booking-stats,
    .ad-bill-stats {
        grid-template-columns: 1fr;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ad-dashboard *,
    .ad-dashboard *::before,
    .ad-dashboard *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    /* ==========================================
       NOTIFICATION
    ========================================== */

    const notificationButton = document.getElementById('notificationButton');

    if (notificationButton) {
        notificationButton.addEventListener('click', function () {
            window.alert('Belum ada notifikasi baru.');
        });
    }

    /* ==========================================
       DATE
    ========================================== */

    const today = new Date();

    const formattedDate = today.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    const currentDateElement = document.getElementById('currentDate');
    const welcomeDateElement = document.getElementById('welcomeDate');

    if (currentDateElement) {
        currentDateElement.textContent = formattedDate;
    }

    if (welcomeDateElement) {
        welcomeDateElement.textContent = formattedDate;
    }

    /* ==========================================
       COUNT UP ANIMATION
    ========================================== */

    function formatNumber(value) {
        return Math.round(value).toLocaleString('id-ID');
    }

    function animateCounter(element) {
        if (!element || element.dataset.countAnimated === 'true') {
            return;
        }

        const target = Number(element.dataset.countUp || 0);

        if (!Number.isFinite(target)) {
            return;
        }

        element.dataset.countAnimated = 'true';

        const prefix = element.dataset.countPrefix || '';
        const duration = prefersReducedMotion ? 0 : 1500;

        if (duration === 0) {
            element.textContent = prefix + formatNumber(target);
            return;
        }

        const startTime = performance.now();

        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easedProgress = 1 - Math.pow(1 - progress, 3);
            const currentValue = target * easedProgress;

            element.textContent = prefix + formatNumber(currentValue);

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = prefix + formatNumber(target);
            }
        }

        requestAnimationFrame(updateCounter);
    }

    const counterElements = document.querySelectorAll(
        '.ad-dashboard [data-count-up]'
    );

    if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.35
        });

        counterElements.forEach(function (element) {
            counterObserver.observe(element);
        });
    } else {
        counterElements.forEach(animateCounter);
    }

    /* ==========================================
       DATA GRAFIK DARI LARAVEL
    ========================================== */

    const paymentData = {
        6: {
            labels: @json($chart6Bulan['labels'] ?? []),
            pembayaran: @json($chart6Bulan['pembayaran'] ?? []),
            tagihan: @json($chart6Bulan['tagihan'] ?? [])
        },
        12: {
            labels: @json($chart12Bulan['labels'] ?? []),
            pembayaran: @json($chart12Bulan['pembayaran'] ?? []),
            tagihan: @json($chart12Bulan['tagihan'] ?? [])
        }
    };

    const roomData = [
        {{ (int) $kamarTerisi }},
        {{ (int) $kamarTersedia }},
        {{ (int) $kamarMaintenance }}
    ];

    /* ==========================================
       CHART.JS
    ========================================== */

    if (typeof Chart === 'undefined') {
        console.error(
            'Chart.js gagal dimuat. Periksa koneksi internet atau CDN Chart.js.'
        );
        return;
    }

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#75817A';

    const chartAnimationDuration = prefersReducedMotion ? 0 : 1200;

    /* PAYMENT CHART */

    const paymentCanvas = document.getElementById('paymentChart');
    let paymentChart = null;

    if (paymentCanvas) {
        const initialPaymentData = paymentData[6] || {
            labels: [],
            pembayaran: [],
            tagihan: []
        };

        paymentChart = new Chart(paymentCanvas, {
            type: 'bar',

            data: {
                labels: initialPaymentData.labels,

                datasets: [
                    {
                        label: 'Pembayaran Diterima',
                        data: initialPaymentData.pembayaran,
                        backgroundColor: '#C69B62',
                        borderColor: '#B58B53',
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 25
                    },
                    {
                        label: 'Tagihan Belum Lunas',
                        data: initialPaymentData.tagihan,
                        backgroundColor: '#527665',
                        borderColor: '#24483D',
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 25
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                animation: {
                    duration: chartAnimationDuration,
                    easing: 'easeOutQuart'
                },

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 7,
                            padding: 20,
                            color: '#75817A',
                            font: {
                                size: 10
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#18372E',
                        titleColor: '#E5D0AF',
                        bodyColor: '#FFFFFF',
                        borderColor: 'rgba(198,155,98,.35)',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 9,

                        callbacks: {
                            label: function (context) {
                                return context.dataset.label + ': ' +
                                    Number(context.raw || 0).toLocaleString('id-ID') +
                                    ' transaksi/tagihan';
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#75817A',
                            font: {
                                size: 10
                            }
                        },
                        border: {
                            color: '#E5E9E3'
                        }
                    },

                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E5E9E3'
                        },
                        ticks: {
                            precision: 0,
                            color: '#75817A',
                            font: {
                                size: 10
                            },
                            callback: function (value) {
                                return Number(value).toLocaleString('id-ID');
                            }
                        },
                        border: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    /* FILTER 6 / 12 BULAN */

    const paymentFilter = document.getElementById('paymentFilter');

    if (paymentFilter && paymentChart) {
        paymentFilter.addEventListener('change', function () {
            const selectedData = paymentData[this.value];

            if (!selectedData) {
                return;
            }

            paymentChart.data.labels = selectedData.labels;
            paymentChart.data.datasets[0].data = selectedData.pembayaran;
            paymentChart.data.datasets[1].data = selectedData.tagihan;

            paymentChart.update();
        });
    }

    /* ROOM DOUGHNUT CHART */

    const roomCanvas = document.getElementById('roomChart');

    if (roomCanvas) {
        new Chart(roomCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Terisi',
                    'Tersedia',
                    'Maintenance'
                ],

                datasets: [{
                    data: roomData,

                    backgroundColor: [
                        '#527665',
                        '#C69B62',
                        '#AAB7AD'
                    ],

                    borderColor: '#FFFFFF',
                    borderWidth: 4,
                    hoverOffset: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                rotation: -90,
                circumference: 360,

                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: prefersReducedMotion ? 0 : 1400,
                    easing: 'easeOutQuart'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#18372E',
                        titleColor: '#E5D0AF',
                        bodyColor: '#FFFFFF',
                        borderColor: 'rgba(198,155,98,.35)',
                        borderWidth: 1,
                        padding: 11,
                        cornerRadius: 8
                    }
                }
            }
        });
    }

});
</script>
@endpush
