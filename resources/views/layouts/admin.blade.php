@extends('layouts.base')

@section('role-label', 'Owner')
@section('page-title', trim($__env->yieldContent('page-title', 'Dashboard Owner')))
@section('page-subtitle', trim($__env->yieldContent('page-subtitle', 'Kelola dan pantau seluruh aktivitas KosHaven')))

@section('sidebar')

    {{-- 1. DASHBOARD --}}
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>


    {{-- 2. OPERASIONAL --}}
    @php
        $operasionalAktif = request()->routeIs(
            'admin.kamar.*',
            'admin.penghuni.*',
            'admin.petugas.*',
            'admin.pengguna.*'
        );
    @endphp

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
    @php
        $transaksiAktif = request()->routeIs(
            'admin.booking.*',
            'admin.tagihan.*',
            'admin.pembayaran.*'
        );
    @endphp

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


    {{-- 4. LAPORAN --}}
    @if(Route::has('admin.laporan.index'))
        <a href="{{ route('admin.laporan.index') }}"
           class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i>
            <span>Laporan</span>
        </a>
    @endif


    {{-- 5. LAPORAN KERUSAKAN --}}
    @if(Route::has('admin.laporan-kerusakan.index'))
        <a href="{{ route('admin.laporan-kerusakan.index') }}"
           class="{{ request()->routeIs('admin.laporan-kerusakan.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i>
            <span>Laporan Kerusakan</span>
        </a>
    @endif


    {{-- 6. PROFIL OWNER --}}
    @if(Route::has('admin.profil.index'))
        <a href="{{ route('admin.profil.index') }}"
           class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Profil Owner</span>
        </a>
    @endif

@endsection


@push('styles')
<style>
    /* =====================================
       SIDEBAR DROPDOWN OWNER
    ===================================== */

    .admin-sidebar-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 100%;
        margin-top: 5px;
        margin-bottom: 5px;
    }

    /* Tombol menu utama dropdown */
    .admin-sidebar-toggle {
        width: 100%;
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 13px;

        border: none;
        border-radius: 10px;
        background: transparent;

        color: inherit;
        font-family: inherit;
        font-size: inherit;
        font-weight: 500;
        text-align: left;

        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .admin-sidebar-toggle-label {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .admin-sidebar-toggle-label > i {
        width: 19px;
        min-width: 19px;
        font-size: 17px;
        text-align: center;
    }

    /* Hover menu utama */
    .admin-sidebar-toggle:hover {
        background: rgba(255, 255, 255, .08);
    }

    /* Menu utama saat submenu aktif */
    .admin-sidebar-toggle.active {
        background: rgba(185, 154, 93, .15);
        color: #D9BD86;
    }

    /* Ikon panah */
    .admin-sidebar-chevron {
        font-size: 11px;
        transition: transform .25s ease;
    }

    .admin-sidebar-toggle[aria-expanded="true"] .admin-sidebar-chevron {
        transform: rotate(180deg);
    }

    /* =====================================
       SUBMENU
    ===================================== */

    .admin-sidebar-submenu {
        display: flex;
        flex-direction: column;
        gap: 4px;

        margin-left: 16px;
        padding-left: 13px;
        border-left: 1px solid rgba(255, 255, 255, .16);
    }

    .admin-sidebar-submenu[hidden] {
        display: none !important;
    }

    .admin-sidebar-submenu a {
        display: flex;
        align-items: center;
        gap: 11px;

        min-height: 39px;
        padding: 9px 12px;

        border-radius: 8px;
        color: inherit;
        text-decoration: none;

        font-size: 12px;
        transition: background .2s ease, color .2s ease;
    }

    .admin-sidebar-submenu a i {
        width: 16px;
        min-width: 16px;
        font-size: 14px;
        text-align: center;
    }

    /* Hover submenu */
    .admin-sidebar-submenu a:hover {
        background: rgba(255, 255, 255, .08);
    }

    /* Submenu aktif */
    .admin-sidebar-submenu a.active {
        background: rgba(185, 154, 93, .17);
        color: #D9BD86;
        font-weight: 700;
    }

    /* Fokus keyboard */
    .admin-sidebar-toggle:focus-visible,
    .admin-sidebar-submenu a:focus-visible {
        outline: 2px solid #D9BD86;
        outline-offset: 3px;
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media (max-width: 768px) {
        .admin-sidebar-toggle {
            min-height: 43px;
        }

        .admin-sidebar-submenu a {
            min-height: 40px;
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

            // Tutup semua submenu lainnya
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
