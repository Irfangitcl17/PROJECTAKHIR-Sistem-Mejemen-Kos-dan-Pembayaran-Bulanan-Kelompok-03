@php
    $sidebarUser = auth()->user();
    $sidebarNama = $sidebarUser->name ?? 'User';
    $sidebarInisial = collect(preg_split('/\s+/', trim($sidebarNama)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('') ?: 'U';
    $isDashboardActive = request()->routeIs(
        'penghuni.dashboard',
        'penghuni.kamar.*',
        'penghuni.tagihan.*',
        'penghuni.riwayat.*'
    );
@endphp

@once
<style>
    .sidebar {
        width: 256px !important;
        height: 100vh !important;
        height: 100dvh !important;
        background: #1B5568 !important;
        color: #FFFFFF !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        padding: 24px 16px 20px !important;
        display: flex !important;
        flex-direction: column !important;
        z-index: 1050 !important;
        overflow-y: auto !important;
        border-right: 1px solid rgba(255, 255, 255, .10) !important;
    }

    .sidebar .brand {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        padding: 0 8px 22px !important;
        border-bottom: 1px solid rgba(255, 255, 255, .14) !important;
    }

    .sidebar .brand-icon {
        width: 42px !important;
        height: 42px !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #F48120, #F9B916) !important;
        color: #FFFFFF !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 20px !important;
        flex-shrink: 0 !important;
        box-shadow: 0 6px 16px rgba(244, 129, 32, .32) !important;
    }

    .sidebar .brand-name {
        font-family: 'Playfair Display', serif !important;
        font-size: 22px !important;
        font-weight: 700 !important;
        color: #FFFFFF !important;
        line-height: 1.1 !important;
    }

    .sidebar .brand-sub {
        display: block !important;
        font-size: 9px !important;
        font-weight: 700 !important;
        letter-spacing: 1.5px !important;
        color: rgba(255, 255, 255, .72) !important;
        margin-top: 3px !important;
    }

    .sidebar .menu-label {
        font-size: 10px !important;
        font-weight: 700 !important;
        letter-spacing: 1.4px !important;
        color: rgba(255, 255, 255, .55) !important;
        padding: 22px 12px 10px !important;
    }

    .sidebar .menu {
        display: flex !important;
        flex-direction: column !important;
        gap: 6px !important;
    }

    .sidebar .menu a {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        padding: 11px 14px !important;
        border-radius: 10px !important;
        color: rgba(255, 255, 255, .84) !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
        border-left: 3px solid transparent !important;
        transition: background .18s ease, color .18s ease !important;
    }

    .sidebar .menu a i {
        font-size: 17px !important;
        width: 20px !important;
        text-align: center !important;
    }

    .sidebar .menu a:hover {
        background: rgba(255, 255, 255, .11) !important;
        color: #FFFFFF !important;
    }

    .sidebar .menu a.active {
        background: #2A7289 !important;
        color: #FFFFFF !important;
        font-weight: 700 !important;
        border-left-color: #F9B916 !important;
    }

    .sidebar .sidebar-bottom {
        margin-top: auto !important;
        padding-top: 18px !important;
        border-top: 1px solid rgba(255, 255, 255, .14) !important;
    }

    .sidebar .user-info {
        display: flex !important;
        align-items: center !important;
        gap: 11px !important;
        padding: 6px 8px 14px !important;
    }

    .sidebar .user-avatar {
        width: 38px !important;
        height: 38px !important;
        border-radius: 50% !important;
        background: #FFFFFF !important;
        color: #1B5568 !important;
        font-weight: 800 !important;
        font-size: 13px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
    }

    .sidebar .user-info strong {
        display: block !important;
        font-size: 13.5px !important;
        color: #FFFFFF !important;
    }

    .sidebar .user-info small {
        display: block !important;
        font-size: 11px !important;
        color: rgba(255, 255, 255, .74) !important;
    }

    @media (max-width: 960px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform .22s ease-out !important;
        }
        .sidebar.show,
        .sidebar.open {
            transform: translateX(0) !important;
        }
    }
</style>
@endonce

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-house-heart-fill"></i>
        </div>
        <div>
            <div class="brand-name">KosHaven.</div>
            <span class="brand-sub">BOARDING HOUSE</span>
        </div>
    </div>

    <div class="menu-label">MENU USER</div>

    <nav class="menu" aria-label="Navigasi user">
        <a href="{{ route('penghuni.dashboard') }}" class="{{ $isDashboardActive ? 'active' : '' }}" @if($isDashboardActive) aria-current="page" @endif>
            <i class="bi bi-grid-1x2"></i>
            Dashboard
        </a>

        <a href="{{ route('penghuni.fasilitas.index') }}" class="{{ request()->routeIs('penghuni.fasilitas.*') ? 'active' : '' }}" @if(request()->routeIs('penghuni.fasilitas.*')) aria-current="page" @endif>
            <i class="bi bi-house-check"></i>
            Fasilitas Kos
        </a>

        <a href="{{ route('penghuni.profil.index') }}" class="{{ request()->routeIs('penghuni.profil.*') ? 'active' : '' }}" @if(request()->routeIs('penghuni.profil.*')) aria-current="page" @endif>
            <i class="bi bi-person-circle"></i>
            Profil
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="user-avatar">{{ $sidebarInisial }}</div>
            <div>
                <strong>{{ $sidebarNama }}</strong>
                <small>User · {{ $sidebarUser->kode_identitas ?? 'USR' }}</small>
            </div>
        </div>

        <div class="logout-component-wrapper">
            @include('components.logout-modal')
        </div>
    </div>
</aside>
