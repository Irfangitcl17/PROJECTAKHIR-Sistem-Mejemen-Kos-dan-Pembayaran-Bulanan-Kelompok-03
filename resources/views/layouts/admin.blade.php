@extends('layouts.base')

@section('role-label', 'Owner')
@section('page-title', trim($__env->yieldContent('page-title', 'Dashboard Owner')))
@section('page-subtitle', trim($__env->yieldContent('page-subtitle', 'Kelola dan pantau seluruh aktivitas KosHaven')))

@section('sidebar')

    @php
        $operasionalAktif = request()->routeIs(
            'admin.kamar.*',
            'admin.penghuni.*',
            'admin.petugas.*',
            'admin.jadwal-kebersihan.*',
            'admin.pengguna.*'
        );

        $transaksiAktif = request()->routeIs(
            'admin.booking.*',
            'admin.tagihan.*',
            'admin.pembayaran.*'
        );
    @endphp

    {{-- 1. DASHBOARD --}}
    <a href="{{ route('admin.dashboard') }}"
       class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>


    {{-- 2. OPERASIONAL --}}
    <div class="admin-sidebar-group">

        <button type="button"
                class="admin-sidebar-toggle {{ $operasionalAktif ? 'active' : '' }}"
                data-sidebar-toggle="operasional"
                aria-expanded="{{ $operasionalAktif ? 'true' : 'false' }}">

            <span class="admin-sidebar-toggle-label">
                <i class="bi bi-building"></i>
                <span>Operasional</span>
            </span>

            <i class="bi bi-chevron-down admin-sidebar-chevron"></i>
        </button>

        <div class="admin-sidebar-submenu"
             id="submenu-operasional"
             @if(!$operasionalAktif) hidden @endif>

            @if(Route::has('admin.kamar.index'))
                <a href="{{ route('admin.kamar.index') }}"
                   class="{{ request()->routeIs('admin.kamar.*') ? 'active' : '' }}">
                    <i class="bi bi-door-open-fill"></i>
                    <span>Data Kamar</span>
                </a>
            @endif

            @if(Route::has('admin.penghuni.index'))
                <a href="{{ route('admin.penghuni.index') }}"
                   class="{{ request()->routeIs('admin.penghuni.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Penghuni</span>
                </a>
            @endif

            @if(Route::has('admin.petugas.index'))
                <a href="{{ route('admin.petugas.index') }}"
                   class="{{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i>
                    <span>Data Petugas</span>
                </a>
            @endif

            @if(Route::has('admin.jadwal-kebersihan.index'))
                <a href="{{ route('admin.jadwal-kebersihan.index') }}"
                   class="{{ request()->routeIs('admin.jadwal-kebersihan.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-week-fill"></i>
                    <span>Jadwal Piket Petugas</span>
                </a>
            @endif

            @if(Route::has('admin.pengguna.index'))
                <a href="{{ route('admin.pengguna.index') }}"
                   class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Manajemen Pengguna</span>
                </a>
            @endif

        </div>
    </div>


    {{-- 3. TRANSAKSI --}}
    <div class="admin-sidebar-group">

        <button type="button"
                class="admin-sidebar-toggle {{ $transaksiAktif ? 'active' : '' }}"
                data-sidebar-toggle="transaksi"
                aria-expanded="{{ $transaksiAktif ? 'true' : 'false' }}">

            <span class="admin-sidebar-toggle-label">
                <i class="bi bi-receipt-cutoff"></i>
                <span>Transaksi</span>
            </span>

            <i class="bi bi-chevron-down admin-sidebar-chevron"></i>
        </button>

        <div class="admin-sidebar-submenu"
             id="submenu-transaksi"
             @if(!$transaksiAktif) hidden @endif>

            @if(Route::has('admin.booking.index'))
                <a href="{{ route('admin.booking.index') }}"
                   class="{{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check-fill"></i>
                    <span>Booking Kos</span>
                </a>
            @endif

            @if(Route::has('admin.tagihan.index'))
                <a href="{{ route('admin.tagihan.index') }}"
                   class="{{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Tagihan Bulanan</span>
                </a>
            @endif

            @if(Route::has('admin.pembayaran.index'))
                <a href="{{ route('admin.pembayaran.index') }}"
                   class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Pembayaran</span>
                </a>
            @endif

        </div>
    </div>


    {{-- 4. PENGAJUAN KONTRAK --}}
    @if(Route::has('admin.pengajuan-kontrak.index'))
        <a href="{{ route('admin.pengajuan-kontrak.index') }}"
           class="admin-sidebar-link {{ request()->routeIs('admin.pengajuan-kontrak.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-check-fill"></i>
            <span>Pengajuan Kontrak</span>
        </a>
    @endif


    {{-- 5. LAPORAN --}}
    @if(Route::has('admin.laporan.index'))
        <a href="{{ route('admin.laporan.index') }}"
           class="admin-sidebar-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i>
            <span>Laporan</span>
        </a>
    @endif


    {{-- 6. LAPORAN KERUSAKAN --}}
    @if(Route::has('admin.laporan-kerusakan.index'))
        <a href="{{ route('admin.laporan-kerusakan.index') }}"
           class="admin-sidebar-link {{ request()->routeIs('admin.laporan-kerusakan.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i>
            <span>Laporan Kerusakan</span>
        </a>
    @endif


    {{-- 7. PROFIL OWNER --}}
    @if(Route::has('admin.profil.index'))
        <a href="{{ route('admin.profil.index') }}"
           class="admin-sidebar-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Profil Owner</span>
        </a>
    @endif

@endsection


@push('styles')
<style>
    /* =========================================
       SIDEBAR OWNER
    ========================================= */

    .admin-sidebar-link,
    .admin-sidebar-toggle {
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        min-height: 46px;

        display: flex;
        align-items: center;
        gap: 13px;

        padding: 11px 16px;
        margin: 2px 0;

        border: none;
        border-radius: 10px;

        color: inherit;
        background: transparent;

        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.45;
        text-align: left;
        text-decoration: none;

        cursor: pointer;
        transition:
            background .2s ease,
            color .2s ease;
    }

    .admin-sidebar-link > i,
    .admin-sidebar-toggle-label > i {
        width: 20px;
        min-width: 20px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 17px;
    }

    .admin-sidebar-link > span,
    .admin-sidebar-toggle-label > span {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .admin-sidebar-link:hover,
    .admin-sidebar-toggle:hover {
        background: rgba(255, 255, 255, .08);
        color: inherit;
    }

    .admin-sidebar-link.active,
    .admin-sidebar-toggle.active {
        background: rgba(185, 154, 93, .17);
        color: #D9BD86;
        font-weight: 700;
    }


    /* =========================================
       GROUP DROPDOWN
    ========================================= */

    .admin-sidebar-group {
        display: flex;
        flex-direction: column;
        gap: 3px;

        width: 100%;
        min-width: 0;

        margin: 5px 0;
    }

    .admin-sidebar-toggle {
        justify-content: space-between;
    }

    .admin-sidebar-toggle-label {
        display: flex;
        align-items: center;
        gap: 13px;

        min-width: 0;
        flex: 1;
    }

    .admin-sidebar-chevron {
        flex-shrink: 0;
        margin-left: 8px;

        font-size: 11px;
        transition: transform .25s ease;
    }

    .admin-sidebar-toggle[aria-expanded="true"] .admin-sidebar-chevron {
        transform: rotate(180deg);
    }


    /* =========================================
       SUBMENU
    ========================================= */

    .admin-sidebar-submenu {
        display: flex;
        flex-direction: column;
        gap: 3px;

        width: calc(100% - 12px);
        min-width: 0;

        margin: 3px 0 5px 12px;
        padding: 4px 0 4px 10px;

        border-left: 1px solid rgba(255, 255, 255, .18);
        box-sizing: border-box;
    }

    .admin-sidebar-submenu[hidden] {
        display: none !important;
    }

    .admin-sidebar-submenu a {
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        min-height: 40px;

        display: flex;
        align-items: center;
        gap: 10px;

        padding: 9px 12px;
        border-radius: 8px;

        color: inherit;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;

        transition:
            background .2s ease,
            color .2s ease;
    }

    .admin-sidebar-submenu a i {
        width: 17px;
        min-width: 17px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 14px;
    }

    .admin-sidebar-submenu a span {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .admin-sidebar-submenu a:hover {
        background: rgba(255, 255, 255, .08);
    }

    .admin-sidebar-submenu a.active {
        background: rgba(185, 154, 93, .17);
        color: #D9BD86;
        font-weight: 700;
    }


    /* =========================================
       FOCUS
    ========================================= */

    .admin-sidebar-link:focus-visible,
    .admin-sidebar-toggle:focus-visible,
    .admin-sidebar-submenu a:focus-visible {
        outline: 2px solid #D9BD86;
        outline-offset: 2px;
    }


    /* =========================================
       RESPONSIVE TABLET
    ========================================= */

    @media (max-width: 992px) {
        .admin-sidebar-link,
        .admin-sidebar-toggle {
            min-height: 45px;
            padding: 10px 14px;
            gap: 11px;
        }

        .admin-sidebar-submenu {
            width: calc(100% - 10px);
            margin-left: 10px;
            padding-left: 9px;
        }

        .admin-sidebar-submenu a {
            padding: 9px 10px;
        }
    }


    /* =========================================
       RESPONSIVE MOBILE
    ========================================= */

    @media (max-width: 576px) {
        .admin-sidebar-link,
        .admin-sidebar-toggle {
            min-height: 44px;
            padding: 10px 13px;
            font-size: 12.5px;
            gap: 10px;
        }

        .admin-sidebar-link > i,
        .admin-sidebar-toggle-label > i {
            width: 19px;
            min-width: 19px;
            font-size: 16px;
        }

        .admin-sidebar-group {
            margin: 4px 0;
        }

        .admin-sidebar-submenu {
            width: calc(100% - 8px);
            margin-left: 8px;
            padding-left: 8px;
        }

        .admin-sidebar-submenu a {
            min-height: 39px;
            padding: 8px 10px;
            font-size: 11.5px;
            gap: 9px;
        }

        .admin-sidebar-submenu a i {
            width: 16px;
            min-width: 16px;
        }
    }
</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggleButtons = document.querySelectorAll('[data-sidebar-toggle]');

    toggleButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const menuName = button.getAttribute('data-sidebar-toggle');
            const submenu = document.getElementById('submenu-' + menuName);

            if (!submenu) return;

            const isExpanded = button.getAttribute('aria-expanded') === 'true';

            // Tutup submenu lainnya
            toggleButtons.forEach(function (otherButton) {

                if (otherButton === button) return;

                const otherName = otherButton.getAttribute('data-sidebar-toggle');
                const otherSubmenu = document.getElementById('submenu-' + otherName);

                otherButton.setAttribute('aria-expanded', 'false');

                if (otherSubmenu) {
                    otherSubmenu.hidden = true;
                }
            });

            // Buka atau tutup submenu yang dipilih
            button.setAttribute('aria-expanded', String(!isExpanded));
            submenu.hidden = isExpanded;

        });

    });

});
</script>
@endpush
