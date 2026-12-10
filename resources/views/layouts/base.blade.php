
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#203D35">

    <title>@yield('page-title', 'Dashboard') - KosHaven</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('head')

    <style>
        :root {
            /* IDENTITAS KOSHAVEN */
            --kh-green: #203D35;
            --kh-green-dark: #172F29;
            --kh-green-light: #365B4D;
            --kh-green-soft: #6F8A78;
            --kh-green-pale: #EAF0E9;

            --kh-gold: #B99660;
            --kh-gold-light: #D8BF96;
            --kh-gold-pale: #F5EFE4;

            --kh-cream: #F7F6F1;
            --kh-ivory: #FBFAF7;
            --kh-white: #FFFFFF;

            --kh-ink: #27352E;
            --kh-text: #34433A;
            --kh-muted: #879188;
            --kh-line: #E9E8DF;

            --kh-red: #A95F58;
            --kh-red-pale: #FBF0EE;

            /* LAYOUT */
            --kh-sidebar-width: 270px;
            --kh-topbar-height: 84px;

            /* SHADOW */
            --kh-shadow-sm: 0 3px 14px rgba(32,61,53,.045);
            --kh-shadow: 0 10px 32px rgba(32,61,53,.065);
            --kh-shadow-lg: 0 18px 50px rgba(32,61,53,.10);

            /* RADIUS */
            --kh-radius-sm: 9px;
            --kh-radius: 14px;
            --kh-radius-lg: 20px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
            scroll-behavior: smooth;
            scroll-padding-top: 95px;
            scrollbar-color: #C9D3CA #F7F6F1;
            scrollbar-width: thin;
        }

        body {
            width: 100%;
            max-width: 100%;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;

            background: var(--kh-cream);
            color: var(--kh-ink);

            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            -webkit-tap-highlight-color: transparent;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img,
        video,
        iframe {
            max-width: 100%;
        }

        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(185,150,96,.35);
            outline-offset: 3px;
        }

        /* =====================================================
           MAIN LAYOUT
        ===================================================== */

        .kh-layout {
            position: relative;
            display: flex;

            width: 100%;
            max-width: 100%;
            min-height: 100vh;
            min-width: 0;

            overflow-x: clip;
        }

        /* =====================================================
           SIDEBAR
        ===================================================== */

        .kh-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;

            display: flex;
            flex-direction: column;

            width: var(--kh-sidebar-width);
            max-width: 85vw;
            height: 100vh;
            height: 100dvh;

            padding: 27px 19px 19px;

            overflow-y: auto;
            overflow-x: hidden;

            background: var(--kh-ivory);
            border-right: 1px solid var(--kh-line);

            box-shadow: 5px 0 25px rgba(32,61,53,.035);

            transition: transform .3s ease;
        }

        /* BRAND */

        .kh-brand {
            position: relative;

            display: flex;
            align-items: center;
            gap: 13px;

            padding: 2px 9px 25px;
            border-bottom: 1px solid var(--kh-line);
        }

        .kh-brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 47px;
            height: 47px;
            flex-shrink: 0;

            color: #F8F5ED;
            background: linear-gradient(145deg, #365B4D, #172F29);
            border: 1px solid rgba(185,150,96,.45);
            border-radius: 14px;

            font-size: 22px;

            box-shadow: 0 7px 17px rgba(32,61,53,.16);
        }

        .kh-brand-name {
            color: var(--kh-green);

            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.7px;
            line-height: 1.1;
        }

        .kh-brand-caption {
            display: block;
            margin-top: 6px;

            color: #89948B;

            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1.45px;
        }

        /* MENU LABEL */

        .kh-role-label {
            margin: 29px 12px 13px;

            color: #9A9F96;

            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        /* NAVIGATION */

        .kh-sidebar-nav {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 5px;

            min-height: 0;
            overflow-y: auto;

            scrollbar-width: thin;
            scrollbar-color: #DCE5DD transparent;
        }

        .kh-sidebar-nav a {
            position: relative;

            display: flex;
            align-items: center;
            gap: 13px;

            width: 100%;
            min-height: 45px;
            flex-shrink: 0;

            padding: 11px 13px;

            color: #707D74;
            background: transparent;

            border: 1px solid transparent;
            border-radius: 10px;

            font-size: 12px;
            font-weight: 600;
            letter-spacing: .05px;

            transition:
                background .2s ease,
                color .2s ease,
                border-color .2s ease,
                transform .2s ease;
        }

        .kh-sidebar-nav a:hover {
            color: var(--kh-green);
            background: #F0F3ED;
            transform: translateX(2px);
        }

        .kh-sidebar-nav a.active {
            color: var(--kh-green);
            background: #EAF0E9;
            border-color: #DCE7DB;

            font-weight: 700;
            box-shadow: inset 3px 0 0 var(--kh-gold);
        }

        .kh-sidebar-nav a i {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 21px;
            flex-shrink: 0;

            color: #829187;
            font-size: 17px;
            text-align: center;

            transition: color .2s ease;
        }

        .kh-sidebar-nav a:hover i,
        .kh-sidebar-nav a.active i {
            color: var(--kh-green);
        }

        /* SIDEBAR BOTTOM */

        .kh-sidebar-bottom {
            flex-shrink: 0;
            margin-top: auto;
            padding-top: 13px;

            border-top: 1px solid var(--kh-line);
        }

        /* =====================================================
           PROFILE
        ===================================================== */

        .kh-profile-mini {
            display: flex;
            align-items: center;
            gap: 11px;

            min-width: 0;
            padding: 13px 8px 5px;
            margin-top: 8px;
        }

        .kh-profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 41px;
            height: 41px;
            flex-shrink: 0;

            color: #FFFFFF;
            background: linear-gradient(145deg, #6F8A78, #203D35);

            border: 2px solid #E5EDE4;
            border-radius: 50%;

            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 700;
        }

        .kh-profile-info {
            min-width: 0;
            flex: 1;
        }

        .kh-profile-info strong {
            display: block;
            overflow: hidden;

            color: var(--kh-ink);

            font-size: 11px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kh-profile-info span {
            display: block;
            margin-top: 4px;

            color: var(--kh-muted);
            font-size: 10px;
        }

        /* =====================================================
           LOGOUT
        ===================================================== */

        .kh-logout-component-wrapper {
            width: 100%;
            margin-top: 9px;
        }

        .kh-logout-component-wrapper .kh-logout-trigger {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;

            width: 100%;
            padding: 11px 13px;

            color: var(--kh-red);
            background: var(--kh-red-pale);
            border: 1px solid #F0E1DE;
            border-radius: 10px;

            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 700;

            transition: .2s ease;
            cursor: pointer;
        }

        .kh-logout-component-wrapper .kh-logout-trigger:hover {
            color: #914B45;
            background: #F7E8E5;
            border-color: #EBCFCB;
        }

        .kh-logout-component-wrapper .kh-logout-trigger i {
            flex-shrink: 0;
            font-size: 16px;
        }

        /* =====================================================
           SIDEBAR BACKDROP
        ===================================================== */

        .kh-sidebar-backdrop {
            display: none;
        }

        /* =====================================================
           MAIN CONTENT
        ===================================================== */

        .kh-main {
            width: calc(100% - var(--kh-sidebar-width));
            min-width: 0;
            max-width: 100%;
            min-height: 100vh;

            margin-left: var(--kh-sidebar-width);

            background: var(--kh-cream);

            animation: khPageEnter .35s ease;
        }

        /* =====================================================
           TOPBAR
        ===================================================== */

        .kh-topbar {
            position: sticky;
            top: 0;
            z-index: 500;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            width: 100%;
            min-width: 0;
            min-height: var(--kh-topbar-height);

            padding: 0 38px;

            background: rgba(251,250,247,.94);
            border-bottom: 1px solid var(--kh-line);

            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .kh-topbar-left {
            display: flex;
            align-items: center;
            gap: 17px;

            flex: 1;
            min-width: 0;
        }

        .kh-heading {
            min-width: 0;
            flex: 1;
        }

        .kh-heading h1 {
            margin: 0;

            color: var(--kh-green);

            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -.35px;
            line-height: 1.25;

            overflow-wrap: anywhere;
        }

        .kh-heading p {
            margin: 5px 0 0;

            color: var(--kh-muted);

            font-size: 11px;
            font-weight: 400;
            line-height: 1.5;
        }

        .kh-topbar-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;

            flex-shrink: 0;
            min-width: 0;
        }

        .kh-role-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            padding: 8px 14px;

            color: #80623B;
            background: var(--kh-gold-pale);
            border: 1px solid #E9DCC6;
            border-radius: 30px;

            font-size: 10px;
            font-weight: 700;
            letter-spacing: .2px;
            white-space: nowrap;
        }

        .kh-role-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            flex-shrink: 0;

            background: var(--kh-gold);
            border-radius: 50%;
        }

        /* MENU TOGGLE */

        .kh-menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;

            width: 40px;
            height: 40px;
            flex-shrink: 0;

            padding: 0;

            color: #FFFFFF;
            background: var(--kh-green);
            border: 1px solid var(--kh-green);
            border-radius: 11px;

            font-size: 22px;
            cursor: pointer;

            transition: background .2s ease, transform .2s ease;
        }

        .kh-menu-toggle:hover {
            background: var(--kh-green-dark);
            transform: translateY(-1px);
        }

        /* =====================================================
           CONTENT
        ===================================================== */

        .kh-content {
            display: block;

            width: 100%;
            min-width: 0;
            max-width: 1900px;

            min-height: calc(100vh - var(--kh-topbar-height) - 58px);

            margin: 0 auto;
            padding: 30px 38px 38px;
        }

        .kh-content > * {
            min-width: 0;
            max-width: 100%;
        }

        .kh-content img,
        .kh-content video,
        .kh-content iframe {
            max-width: 100%;
        }

        /* Default typography for content */
        .kh-content h1,
        .kh-content h2,
        .kh-content h3 {
            color: var(--kh-green);
        }

        .kh-content p {
            line-height: 1.65;
        }

        /* =====================================================
           GLOBAL ANIMATION
        ===================================================== */

        @keyframes khPageEnter {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Elemen yang akan muncul saat masuk layar */
        .kh-reveal {
            opacity: 0;
            transform: translateY(22px);

            transition:
                opacity .65s ease,
                transform .65s cubic-bezier(.22, 1, .36, 1);

            transition-delay: var(--kh-delay, 0ms);
        }

        .kh-reveal.kh-revealed {
            opacity: 1;
            transform: none;
        }

        /* Efek hover card */
        .kh-content .card,
        .kh-content .stat-card,
        .kh-content .dashboard-card,
        .kh-content .admin-card,
        .kh-content .penghuni-card {
            transition:
                transform .3s ease,
                box-shadow .3s ease;
        }

        .kh-content .card:hover,
        .kh-content .stat-card:hover,
        .kh-content .dashboard-card:hover,
        .kh-content .admin-card:hover,
        .kh-content .penghuni-card:hover {
            transform: translateY(-3px);
        }

        /* Efek tombol */
        .kh-content .btn,
        .kh-content button {
            transition:
                transform .2s ease,
                box-shadow .2s ease,
                background-color .2s ease;
        }

        .kh-content .btn:active,
        .kh-content button:active {
            transform: scale(.98);
        }

        /* Animasi navigasi sidebar */
        .kh-sidebar-nav a {
            transition:
                background .2s ease,
                color .2s ease,
                border-color .2s ease,
                transform .2s ease;
        }

        /* Menjaga konten tidak melebar */
        .kh-content,
        .kh-content > *,
        .kh-content .row,
        .kh-content [class*="col-"] {
            min-width: 0;
        }

        .kh-content .table-responsive {
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* =====================================================
           FOOTER
        ===================================================== */

        .kh-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            width: 100%;
            min-width: 0;

            padding: 18px 38px;

            color: #929B92;
            background: var(--kh-ivory);
            border-top: 1px solid var(--kh-line);

            font-size: 10px;
            line-height: 1.6;
        }

        .kh-footer span:last-child {
            text-align: right;
        }

        /* =====================================================
           TABLET
        ===================================================== */

        @media (max-width: 1100px) {
            .kh-sidebar {
                width: min(270px, 85vw);
                max-width: 85vw;

                transform: translateX(-105%);
                box-shadow: 15px 0 40px rgba(24,55,46,.15);
            }

            .kh-sidebar.is-open {
                transform: translateX(0);
            }

            .kh-main {
                width: 100%;
                max-width: 100%;
                margin-left: 0;
            }

            .kh-menu-toggle {
                display: inline-flex;
            }

            .kh-sidebar-backdrop.is-visible {
                position: fixed;
                inset: 0;
                z-index: 900;

                display: block;

                background: rgba(24,55,46,.43);
                backdrop-filter: blur(3px);
                -webkit-backdrop-filter: blur(3px);
            }

            .kh-topbar {
                padding: 0 27px;
            }

            .kh-content {
                padding: 27px 27px 32px;
            }

            .kh-footer {
                padding: 17px 27px;
            }
        }

        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 600px) {
            :root {
                --kh-topbar-height: 68px;
            }

            .kh-topbar {
                min-height: 68px;
                padding: 9px 16px;
                gap: 9px;
            }

            .kh-topbar-left {
                gap: 10px;
            }

            .kh-menu-toggle {
                width: 37px;
                height: 37px;
                border-radius: 10px;
                font-size: 20px;
            }

            .kh-heading h1 {
                font-size: 19px;
                line-height: 1.3;
            }

            .kh-heading p {
                display: none;
            }

            .kh-topbar-actions {
                gap: 7px;
                max-width: 40%;
            }

            .kh-role-badge {
                padding: 7px 10px;
                font-size: 9px;
            }

            .kh-content {
                min-height: calc(100vh - 68px - 65px);
                padding: 20px 15px 26px;
            }

            .kh-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;

                padding: 15px 16px;
                line-height: 1.7;
            }

            .kh-footer span:last-child {
                text-align: left;
            }
        }

        /* =====================================================
           SMALL MOBILE
        ===================================================== */

        @media (max-width: 380px) {
            .kh-topbar {
                padding-left: 10px;
                padding-right: 10px;
            }

            .kh-menu-toggle {
                width: 34px;
                height: 34px;
            }

            .kh-topbar-left {
                gap: 8px;
            }

            .kh-heading h1 {
                font-size: 16px;
            }

            .kh-role-badge {
                gap: 5px;
                padding: 6px 8px;
                font-size: 8px;
            }

            .kh-brand-name {
                font-size: 24px;
            }

            .kh-content {
                padding: 16px 11px 22px;
            }

            .kh-footer {
                font-size: 9px;
            }
        }

        /* =====================================================
           REDUCED MOTION
        ===================================================== */

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }

            .kh-reveal {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
<div class="kh-layout">

    {{-- SIDEBAR --}}
    <aside class="kh-sidebar" id="khSidebar">

        <div class="kh-brand">
            <div class="kh-brand-icon">
                <i class="bi bi-house-heart-fill"></i>
            </div>

            <div>
                <div class="kh-brand-name">KosHaven.</div>
                <span class="kh-brand-caption">BOARDING HOUSE MANAGEMENT</span>
            </div>
        </div>

        <div class="kh-role-label">
            MENU {{ strtoupper(trim($__env->yieldContent('role-label', 'PENGGUNA'))) }}
        </div>

        <nav class="kh-sidebar-nav" aria-label="Navigasi utama">
            @yield('sidebar')
        </nav>

        <div class="kh-sidebar-bottom">

            <div class="kh-logout-component-wrapper">
                @include('components.logout-modal')
            </div>

            <div class="kh-profile-mini">
                <div class="kh-profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>

                <div class="kh-profile-info">
                    <strong>{{ auth()->user()->name ?? 'Pengguna KosHaven' }}</strong>
                    <span>{{ trim($__env->yieldContent('role-label', 'Pengguna')) }}</span>
                </div>
            </div>

        </div>
    </aside>

    {{-- BACKDROP --}}
    <div
        class="kh-sidebar-backdrop"
        id="khSidebarBackdrop"
        aria-hidden="true">
    </div>

    {{-- MAIN --}}
    <main class="kh-main">

        {{-- HEADER --}}
        <header class="kh-topbar">

            <div class="kh-topbar-left">

                <button
                    type="button"
                    class="kh-menu-toggle"
                    id="khMenuToggle"
                    aria-label="Buka menu navigasi"
                    aria-controls="khSidebar"
                    aria-expanded="false">

                    <i class="bi bi-list"></i>
                </button>

                <div class="kh-heading">
                    <h1>@yield('page-title', 'Dashboard')</h1>
                    <p>@yield('page-subtitle', 'Selamat datang di KosHaven')</p>
                </div>

            </div>

            <div class="kh-topbar-actions">
                @yield('topbar-actions')

                @hasSection('topbar-actions')
                @else
                    <span class="kh-role-badge">
                        @yield('role-label', 'Pengguna')
                    </span>
                @endif
            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <section class="kh-content">
            @yield('content')
        </section>

        {{-- FOOTER --}}
        <footer class="kh-footer">
            <span>© {{ date('Y') }} KosHaven. All rights reserved.</span>
            <span>Smart Boarding House Management System</span>
        </footer>

    </main>
</div>

{{-- SIDEBAR SCRIPT --}}
<script>
(function () {
    const sidebar = document.getElementById('khSidebar');
    const toggle = document.getElementById('khMenuToggle');
    const backdrop = document.getElementById('khSidebarBackdrop');

    if (!sidebar || !toggle || !backdrop) return;

    function openSidebar() {
        sidebar.classList.add('is-open');
        backdrop.classList.add('is-visible');

        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu navigasi');

        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-visible');

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');

        document.body.style.overflow = '';
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('is-open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    backdrop.addEventListener('click', closeSidebar);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 1100) {
                closeSidebar();
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            const logoutModal = document.getElementById('khLogoutModal');

            if (logoutModal && logoutModal.classList.contains('is-visible')) {
                return;
            }

            closeSidebar();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 1100) {
            closeSidebar();
        } else if (!sidebar.classList.contains('is-open')) {
            backdrop.classList.remove('is-visible');
            document.body.style.overflow = '';
        }
    });
})();
</script>

{{-- GLOBAL REVEAL ANIMATION SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    const content = document.querySelector('.kh-content');

    if (!content) return;

    /*
     * Pindahkan seluruh modal overlay keluar dari .kh-content langsung ke
     * document.body agar position: fixed selalu mengacu ke viewport dan
     * modal edit (Penghuni, Kamar, Pengguna, Tagihan, dll.) tidak terpotong.
     */
    content.querySelectorAll(
        '.modal-overlay, .resident-modal-overlay, .kh-bill-modal-overlay, .overlay[id]'
    ).forEach(function (modalEl) {
        if (modalEl.parentNode !== document.body) {
            document.body.appendChild(modalEl);
        }
    });

    if (reducedMotion) return;

    /*
     * Elemen yang dianimasikan.
     * Selektor ini mencakup card Bootstrap dan beberapa
     * pola nama card yang umum dipakai di halaman KosHaven.
     */
    const selectors = [
        '.card',
        '.stat-card',
        '.dashboard-card',
        '.admin-card',
        '.penghuni-card',
        '.room-card',
        '.booking-card',
        '.invoice-card',
        '.summary-card',
        '.info-card',
        '.notification-card',
        '.table-responsive',
        '.alert',
        '.kh-content-section'
    ];

    const elements = Array.from(
        content.querySelectorAll(selectors.join(','))
    );

    /*
     * Hindari animasi bertumpuk pada elemen
     * yang berada di dalam card lain.
     */
    const animatedElements = elements.filter(function (element) {
        return !element.parentElement.closest('.kh-reveal');
    });

    /*
     * Jika tidak ada elemen yang cocok,
     * halaman tetap tampil normal.
     */
    if (animatedElements.length === 0) return;

    /*
     * Aktifkan animasi hanya setelah JavaScript siap.
     * Dengan begitu, jika JavaScript tidak berjalan,
     * konten tetap terlihat.
     */
    animatedElements.forEach(function (element, index) {
        element.classList.add('kh-reveal');

        /*
         * Delay dibuat bertahap dan dibatasi
         * agar card tidak menunggu terlalu lama.
         */
        const delay = Math.min(index * 85, 425);

        element.style.setProperty(
            '--kh-delay',
            delay + 'ms'
        );
    });

    /*
     * Fallback untuk browser tanpa IntersectionObserver.
     */
    if (!('IntersectionObserver' in window)) {
        animatedElements.forEach(function (element) {
            element.classList.add('kh-revealed');
        });

        return;
    }

    /*
     * Animasi dijalankan ketika elemen mulai
     * terlihat pada layar pengguna.
     */
    const observer = new IntersectionObserver(
        function (entries, observerInstance) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('kh-revealed');

                    observerInstance.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.01,
            rootMargin: '0px'
        }
    );

    animatedElements.forEach(function (element) {
        observer.observe(element);
    });
});
</script>

@stack('scripts')

</body>
</html>
