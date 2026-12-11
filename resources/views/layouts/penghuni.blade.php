<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#24483D">

    <title>@yield('page-title', 'Area Penghuni') - KosHaven</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --khp-green: #24483D;
            --khp-green-dark: #18372E;
            --khp-green-soft: #527665;
            --khp-cream: #F5F3EB;
            --khp-white: #FFF;
            --khp-ink: #24332D;
            --khp-muted: #75817A;
            --khp-line: #E5E9E3;
            --khp-gold: #C69B62;
            --khp-sidebar: 260px;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--khp-cream);
            color: var(--khp-ink);
            font-family: 'DM Sans', sans-serif;
        }

        button, input, select, textarea { font: inherit; }

        .khp-shell { min-height: 100vh; }

        .khp-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1200;
            width: var(--khp-sidebar);
            display: flex;
            flex-direction: column;
            padding: 25px 18px 18px;
            background: var(--khp-green);
            color: #fff;
            overflow-y: auto;
            transition: transform .25s ease;
            box-shadow: 8px 0 30px rgba(24,55,46,.08);
        }

        .khp-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 25px;
            border-bottom: 1px solid rgba(255,255,255,.16);
            text-decoration: none;
        }

        .khp-brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--khp-gold);
            color: var(--khp-green-dark);
            font-size: 21px;
            flex-shrink: 0;
        }

        .khp-brand-name {
            font: 700 22px 'Playfair Display', serif;
            color: #fff;
        }

        .khp-brand-caption {
            display: block;
            margin-top: 3px;
            font-size: 9px;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: rgba(255,255,255,.66);
        }

        .khp-menu-label {
            margin: 25px 10px 12px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,.58);
        }

        .khp-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .khp-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border: 1px solid transparent;
            border-radius: 11px;
            color: rgba(255,255,255,.78);
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }

        .khp-nav a i {
            width: 19px;
            text-align: center;
            font-size: 16px;
        }

        .khp-nav a:hover,
        .khp-nav a.active {
            background: rgba(255,255,255,.13);
            border-color: rgba(255,255,255,.12);
            color: #fff;
        }

        .khp-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 17px 8px 14px;
            margin-top: 20px;
            border-top: 1px solid rgba(255,255,255,.16);
        }

        .khp-avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex: none;
            border-radius: 50%;
            overflow: hidden;
            background: #EAF1EB;
            color: var(--khp-green);
            font-weight: 800;
            font-size: 12px;
        }

        .khp-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 50%;
        }

        .khp-user-name {
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            overflow-wrap: anywhere;
        }

        .khp-user-role {
            margin-top: 3px;
            font-size: 10px;
            color: rgba(255,255,255,.62);
        }

        .khp-logout { padding-top: 8px; }
        .khp-logout .logout-component-wrapper { width: 100%; }
        .khp-logout .kh-logout-trigger,
        .khp-logout button {
            width: 100%;
            justify-content: flex-start;
        }

        .khp-main {
            min-height: 100vh;
            margin-left: var(--khp-sidebar);
        }

        .khp-topbar {
            position: sticky;
            top: 0;
            z-index: 700;
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 15px 32px;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid var(--khp-line);
            backdrop-filter: blur(14px);
        }

        .khp-heading-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .khp-title {
            margin: 0;
            font-size: 19px;
            font-weight: 800;
            color: var(--khp-ink);
        }

        .khp-subtitle {
            margin: 4px 0 0;
            font-size: 11px;
            color: var(--khp-muted);
        }

        .khp-menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 1px solid var(--khp-line);
            border-radius: 11px;
            background: #fff;
            color: var(--khp-green);
            font-size: 20px;
            cursor: pointer;
        }

        .khp-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--khp-muted);
            font-size: 12px;
        }

        .khp-topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .khp-notice-button {
            position: relative;
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border: 1px solid var(--khp-line);
            border-radius: 11px;
            background: #fff;
            color: var(--khp-green);
            font-size: 17px;
            text-decoration: none;
        }

        .khp-notice-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            display: grid;
            place-items: center;
            border: 2px solid #fff;
            border-radius: 20px;
            background: #C65B50;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
        }

        .khp-content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
        }

        .khp-overlay { display: none; }

        @media(max-width:1000px) {
            .khp-sidebar { transform: translateX(-105%); }
            .khp-sidebar.show,
            .khp-sidebar.open { transform: translateX(0); }
            .khp-main { margin-left: 0; }
            .khp-menu-toggle { display: grid; }

            .khp-overlay.show,
            .khp-overlay.visible {
                position: fixed;
                inset: 0;
                z-index: 1100;
                display: block;
                background: rgba(18,35,29,.48);
            }
        }

        @media(max-width:600px) {
            .khp-topbar {
                min-height: 68px;
                padding: 12px 15px;
            }

            .khp-title { font-size: 16px; }
            .khp-subtitle { font-size: 10px; }
            .khp-date { display: none; }
            .khp-content { padding: 18px 14px; }
        }

        @media(max-width:760px) {
            .khp-content > * { max-width: 100%; }
            .khp-content table {
                display: block;
                max-width: 100%;
                overflow-x: auto;
            }
        }

        .kh-logout-modal {
            background: #fff !important;
            border: 1px solid #E5E9E3 !important;
            box-shadow: 0 24px 70px rgba(28,55,44,.18) !important;
        }

        .kh-logout-title { color: #24332D !important; }
        .kh-logout-description { color: #75817A !important; }

        .kh-logout-cancel {
            color: #527665 !important;
            background: #EAF1EB !important;
            border-color: #DDE7DE !important;
        }

        .kh-logout-cancel:hover {
            color: #24483D !important;
            background: #DDE9DF !important;
        }

        .kh-logout-trigger { color: #F4D8D8 !important; }
    </style>

    @stack('styles')
</head>
<body>
@php
    $khpUser = auth()->user();
    $khpName = $khpUser?->name ?? 'Penghuni';

    $khpInitials = collect(preg_split('/\s+/', trim($khpName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'P';

    $khpUnreadCount = $khpUser?->unreadNotifications()->count() ?? 0;
@endphp

<div class="khp-shell">
    <aside class="khp-sidebar" id="sidebar" aria-label="Navigasi penghuni">

        <a href="{{ route('penghuni.dashboard') }}" class="khp-brand">
            <span class="khp-brand-icon">
                <i class="bi bi-house-heart-fill"></i>
            </span>

            <span>
                <span class="khp-brand-name">KosHaven.</span>
                <span class="khp-brand-caption">Boarding House</span>
            </span>
        </a>

        <div class="khp-menu-label">MENU PENGHUNI</div>

        <nav class="khp-nav">
            <a href="{{ route('penghuni.dashboard') }}"
               class="{{ request()->routeIs('penghuni.dashboard') ? 'active' : '' }}"
               @if(request()->routeIs('penghuni.dashboard')) aria-current="page" @endif>
                <i class="bi bi-grid-1x2"></i>
                Dashboard
            </a>

            <a href="{{ route('penghuni.fasilitas.index') }}"
               class="{{ request()->routeIs('penghuni.fasilitas.*') ? 'active' : '' }}"
               @if(request()->routeIs('penghuni.fasilitas.*')) aria-current="page" @endif>
                <i class="bi bi-house-check"></i>
                Fasilitas Kos
            </a>

            <a href="{{ route('penghuni.profil.index') }}"
               class="{{ request()->routeIs('penghuni.profil.*') ? 'active' : '' }}"
               @if(request()->routeIs('penghuni.profil.*')) aria-current="page" @endif>
                <i class="bi bi-person-circle"></i>
                Profil
            </a>
        </nav>

        <div class="khp-user">
            <div class="khp-avatar" id="sidebarAvatar">
                @if($khpUser?->foto_url)
                    <img src="{{ $khpUser->foto_url }}" alt="Foto profil {{ $khpName }}">
                @else
                    {{ $khpInitials }}
                @endif
            </div>

            <div style="min-width:0">
                <div class="khp-user-name" id="sidebarName">{{ $khpName }}</div>
                <div class="khp-user-role">Penghuni KosHaven</div>
            </div>
        </div>

        <div class="khp-logout">
            @include('components.logout-modal')
        </div>
    </aside>

    <div class="khp-overlay" id="sidebarOverlay"></div>
    <div class="khp-overlay" id="sidebarBackdrop"></div>
    <div class="khp-overlay" id="overlay"></div>

    <main class="khp-main">
        <header class="khp-topbar">
            <div class="khp-heading-wrap">
                <button
                    class="khp-menu-toggle"
                    id="menuToggle"
                    type="button"
                    aria-label="Buka menu"
                    aria-controls="sidebar"
                    aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h1 class="khp-title">@yield('page-title', 'Area Penghuni')</h1>
                    <p class="khp-subtitle">@yield('page-subtitle', 'Selamat datang di KosHaven')</p>
                </div>
            </div>

            <div class="khp-topbar-right">
                <span class="khp-date">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </span>

                <a href="{{ route('penghuni.notifications.index') }}"
                   class="khp-notice-button"
                   aria-label="Buka halaman notifikasi"
                   title="Notifikasi">
                    <i class="bi bi-bell"></i>

                    @if($khpUnreadCount > 0)
                        <span class="khp-notice-badge">
                            {{ min(99, $khpUnreadCount) }}
                        </span>
                    @endif
                </a>

                <div class="khp-avatar" id="topbarAvatar">
                    @if($khpUser?->foto_url)
                        <img src="{{ $khpUser->foto_url }}" alt="Foto profil {{ $khpName }}">
                    @else
                        {{ $khpInitials }}
                    @endif
                </div>
            </div>
        </header>

        <section class="khp-content">
            @yield('content')
        </section>
    </main>
</div>

<script>
(() => {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('menuToggle');

    const overlays = [
        'sidebarOverlay',
        'sidebarBackdrop',
        'overlay'
    ].map(id => document.getElementById(id)).filter(Boolean);

    if (!sidebar || !toggle) return;

    const close = () => {
        sidebar.classList.remove('show', 'open');

        overlays.forEach(element => {
            element.classList.remove('show', 'visible');
        });

        toggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('sidebar-open');
    };

    const open = () => {
        sidebar.classList.add('show');

        overlays.forEach(element => {
            element.classList.add('show', 'visible');
        });

        toggle.setAttribute('aria-expanded', 'true');
        document.body.classList.add('sidebar-open');
    };

    toggle.addEventListener('click', () => {
        sidebar.classList.contains('show') ||
        sidebar.classList.contains('open')
            ? close()
            : open();
    });

    overlays.forEach(element => {
        element.addEventListener('click', close);
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') close();
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 1000) close();
    });
})();
</script>

@stack('scripts')
</body>
</html>
