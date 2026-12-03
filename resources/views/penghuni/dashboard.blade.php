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
        }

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

        /* 3 STAT CARDS */
        .stats {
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

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Tanggal Bayar</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Bukti &amp; Kuitansi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatPembayaran as $pembayaran)
                                @php
                                    $statusBayar = $statusPembayaran[$pembayaran->status] ?? ['Menunggu', 'pending'];
                                    $namaMetode = match (strtolower((string) $pembayaran->metode_pembayaran)) {
                                        'transfer' => 'Transfer Bank',
                                        'qris' => 'QRIS KosHaven',
                                        default => 'Tunai',
                                    };
                                @endphp
                                <tr>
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
