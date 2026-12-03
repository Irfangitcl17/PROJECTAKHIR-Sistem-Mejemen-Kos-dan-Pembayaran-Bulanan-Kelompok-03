<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Petugas') - KosHaven</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #F4F8F9;
            --bg-deep: #1B5568;
            --surface: #FFFFFF;
            --surface-2: #EEF6F7;
            --gold: #F48120;
            --gold-light: #1B5568;
            --amber: #F9B916;
            --teal-mid: #2A7289;
            --aqua: #3AB8BA;
            --teal: #289698;
            --ivory: #1B5568;
            --text: #1B5568;
            --muted: #527482;
            --border: rgba(27, 85, 104, .12);
            --green: #289698;
            --yellow: #F9B916;
            --red: #F48120;
            --blue: #2A7289;
            --sidebar-w: 260px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w);
            background: #1B5568; color: #FFFFFF; border-right: 1px solid rgba(255,255,255,.1);
            padding: 24px 16px; display: flex; flex-direction: column; z-index: 1000;
            overflow-y: auto; transition: transform .25s ease;
        }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 8px 20px; border-bottom: 1px solid rgba(255,255,255,.14); }
        .brand-icon {
            width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center;
            background: linear-gradient(135deg, #F48120, #F9B916); color: #FFFFFF; font-size: 20px;
            box-shadow: 0 6px 16px rgba(244,129,32,.3);
        }
        .brand h2 { font-family: 'Playfair Display', serif; font-size: 21px; color: #FFFFFF; }
        .brand small { color: rgba(255,255,255,.72); font-size: 10px; letter-spacing: 1.2px; text-transform: uppercase; }
        .nav-label { color: rgba(255,255,255,.55); font-size: 10px; font-weight: 700; letter-spacing: 1.4px; margin: 20px 10px 8px; }
        .nav-menu { display: flex; flex-direction: column; gap: 5px; }
        .nav-link {
            display: flex; align-items: center; gap: 12px; padding: 11px 13px; border-radius: 10px;
            color: rgba(255,255,255,.84); font-size: 13px; font-weight: 500; transition: .2s;
        }
        .nav-link:hover { background: rgba(255,255,255,.11); color: #FFFFFF; }
        .nav-link.active { background: #2A7289; color: #FFFFFF; border-left: 3px solid #F9B916; padding-left: 10px; font-weight: 700; }
        .sidebar-bottom { margin-top: auto; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.14); color: #FFFFFF; }
        .main { margin-left: var(--sidebar-w); padding: 0 0 40px; }
        .topbar {
            background: #FFFFFF; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;
            padding: 18px 28px; margin-bottom: 24px; border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(27,85,104,.04);
        }
        .topbar h1 { font-family: 'Playfair Display', serif; font-size: 22px; color: #1B5568; }
        .topbar p { color: var(--muted); font-size: 12.5px; margin-top: 3px; }
        .role-pill {
            display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px;
            background: rgba(58,184,186,.14); border: 1px solid rgba(40,150,152,.25); color: #1B5568; font-size: 12px; font-weight: 700;
        }
        .menu-toggle {
            display: none; background: var(--bg); color: #1B5568; border: 1px solid var(--border);
            border-radius: 9px; padding: 8px 11px; font-size: 18px; cursor: pointer;
        }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin: 0 28px 22px; }
        .stat-card {
            background: #FFFFFF; border: 1px solid var(--border); border-radius: 16px; padding: 18px 20px;
            box-shadow: 0 6px 22px rgba(27,85,104,.06);
        }
        .stat-card small { color: var(--muted); font-size: 12px; display: block; }
        .stat-card strong { font-family: 'Playfair Display', serif; font-size: 22px; color: #1B5568; display: block; margin-top: 6px; }
        .panel {
            background: #FFFFFF; border: 1px solid var(--border); border-radius: 16px;
            padding: 22px; margin: 0 28px 22px; box-shadow: 0 6px 22px rgba(27,85,104,.06);
        }
        .panel-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
        .panel-head h3 { font-size: 16px; color: #1B5568; display: flex; align-items: center; gap: 8px; }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 18px; margin: 0 28px 22px; }
        .grid-2 .panel { margin: 0; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; font-size: 12px; color: var(--muted); margin-bottom: 5px; font-weight: 600; }
        .form-control {
            width: 100%; padding: 9px 12px; border-radius: 9px; border: 1px solid rgba(27,85,104,.18);
            background: #F8FBFC; color: #1B5568; font-size: 13px;
        }
        .btn {
            display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; border-radius: 9px;
            border: 1px solid transparent; font-size: 12.5px; font-weight: 700; cursor: pointer;
        }
        .btn-gold { background: #1B5568; color: #FFFFFF; }
        .btn-gold:hover { background: #2A7289; }
        .btn-outline { background: #FFFFFF; border-color: var(--border); color: #1B5568; }
        .btn-outline:hover { background: rgba(58,184,186,.1); }
        .btn-green { background: #289698; color: #FFFFFF; }
        .btn-red { background: #F48120; color: #FFFFFF; }
        .badge {
            display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 700;
        }
        .badge-green { background: rgba(40,150,152,.15); color: #1B5568; }
        .badge-yellow { background: rgba(249,185,22,.24); color: #8A5E00; }
        .badge-red { background: rgba(244,129,32,.18); color: #C25906; }
        .badge-blue { background: rgba(42,114,137,.14); color: #1B5568; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        th, td { text-align: left; padding: 11px 10px; border-bottom: 1px solid rgba(27,85,104,.08); vertical-align: top; }
        th { background: #F4F8F9; color: #2A7289; font-size: 11px; text-transform: uppercase; letter-spacing: .7px; }
        .alert { padding: 12px 15px; border-radius: 10px; margin: 0 28px 16px; font-size: 13px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: rgba(40,150,152,.14); border: 1px solid rgba(40,150,152,.3); color: #1B5568; }
        .alert-error { background: rgba(244,129,32,.14); border: 1px solid rgba(244,129,32,.35); color: #B85206; }
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .topbar { padding: 16px; }
            .stats-grid, .panel, .grid-2, .alert { margin-left: 16px; margin-right: 16px; }
            .menu-toggle { display: inline-flex; }
        }
    </style>
</head>
<body>
@php $petugasUser = auth()->user(); @endphp
<aside class="sidebar" id="petugasSidebar">
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-shield-check"></i></div>
        <div>
            <h2>KosHaven</h2>
            <small>Petugas Operasional</small>
        </div>
    </div>

    <div class="nav-label">PENJAGA, PEMBERSIH &amp; PENGELOLA</div>
    <nav class="nav-menu">
        <a href="{{ route('petugas.dashboard') }}" class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard Petugas
        </a>
        <a href="{{ route('petugas.kamar.index') }}" class="nav-link {{ request()->routeIs('petugas.kamar.*') ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Kamar, Kebersihan &amp; Dapur
        </a>
        <a href="{{ route('petugas.penghuni.index') }}" class="nav-link {{ request()->routeIs('petugas.penghuni.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> User, Peninjauan &amp; Keluar
        </a>
        <a href="{{ route('petugas.aktivitas.index') }}" class="nav-link {{ request()->routeIs('petugas.aktivitas.*') ? 'active' : '' }}">
            <i class="bi bi-wrench-adjustable-circle"></i> Keluhan &amp; Tugas Harian
        </a>
        <a href="{{ route('petugas.tagihan.index') }}" class="nav-link {{ request()->routeIs('petugas.tagihan.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Tagihan Sewa
        </a>
        <a href="{{ route('petugas.pembayaran.index') }}" class="nav-link {{ request()->routeIs('petugas.pembayaran.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i> Verifikasi Pembayaran
        </a>
        <a href="{{ route('petugas.profil.index') }}" class="nav-link {{ request()->routeIs('petugas.profil.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profil Petugas
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div style="margin-bottom:12px;padding:0 6px;">
            <strong style="display:block;font-size:13px;">{{ $petugasUser->name ?? 'Petugas' }}</strong>
            <small style="color:var(--muted);font-size:11px;">ID: {{ $petugasUser->kode_identitas ?? 'PTG' }}</small>
        </div>
        @include('components.logout-modal')
    </div>
</aside>

<main class="main">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button type="button" class="menu-toggle" onclick="document.getElementById('petugasSidebar').classList.toggle('open')">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h1>@yield('page-title', 'Dashboard Petugas')</h1>
                <p>@yield('page-subtitle', 'Penjaga Kos, Pembersih & Pengelola Operasional Harian')</p>
            </div>
        </div>
        <div class="role-pill">
            <i class="bi bi-person-badge"></i>
            Petugas · Penjaga / Pembersih / Pengelola
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
