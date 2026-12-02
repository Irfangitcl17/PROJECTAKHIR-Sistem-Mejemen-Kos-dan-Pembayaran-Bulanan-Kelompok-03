@extends('layouts.base')

{{-- =========================================================
    KOSHAVEN — LAYOUT UTAMA ROLE PETUGAS
    Sidebar operasional, transaksi, dan pelaporan.
========================================================= --}}

@section('role-label', 'Petugas')

@section(
    'page-title',
    trim($__env->yieldContent('page-title', 'Dashboard Petugas'))
)

@section(
    'page-subtitle',
    trim($__env->yieldContent(
        'page-subtitle',
        'Kelola aktivitas operasional KosHaven'
    ))
)

{{-- =========================================================
    SIDEBAR NAVIGATION
========================================================= --}}

@section('sidebar')

    @php
        $operasionalAktif = request()->routeIs(
            'petugas.kamar.*',
            'petugas.penghuni.*',
            'petugas.jadwal-kebersihan.*',
            'petugas.laporan-kerusakan.*'
        );

        $transaksiAktif = request()->routeIs(
            'petugas.booking.*',
            'petugas.tagihan.*',
            'petugas.pembayaran.*'
        );

        $pelaporanAktif = request()->routeIs(
            'petugas.aktivitas.*',
            'petugas.laporan-kos.*'
        );

        $akunPetugasAktif = request()->routeIs(
            'petugas.akun.*'
        );
    @endphp

    {{-- DASHBOARD --}}
    <a href="{{ route('petugas.dashboard') }}"
       class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
       @if(request()->routeIs('petugas.dashboard'))
           aria-current="page"
       @endif>

        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>


    {{-- =====================================================
        OPERASIONAL
    ====================================================== --}}

    <div class="admin-sidebar-group">

        <button
            type="button"
            class="admin-sidebar-toggle {{ $operasionalAktif ? 'active' : '' }}"
            data-sidebar-toggle="operasional"
            aria-expanded="{{ $operasionalAktif ? 'true' : 'false' }}"
            aria-controls="submenu-operasional">

            <span class="admin-sidebar-toggle-label">
                <i class="bi bi-gear-fill"></i>
                <span>Operasional</span>
            </span>

            <i class="bi bi-chevron-down admin-sidebar-chevron"></i>
        </button>

        <div
            class="admin-sidebar-submenu"
            id="submenu-operasional"
            @if(!$operasionalAktif) hidden @endif>

            {{-- DATA KAMAR --}}
            @if(Route::has('petugas.kamar.index'))

                <a href="{{ route('petugas.kamar.index') }}"
                   class="{{ request()->routeIs('petugas.kamar.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.kamar.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-door-open-fill"></i>
                    <span>Data Kamar</span>
                </a>

            @endif

            {{-- DATA PENGHUNI --}}
            @if(Route::has('petugas.penghuni.index'))

                <a href="{{ route('petugas.penghuni.index') }}"
                   class="{{ request()->routeIs('petugas.penghuni.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.penghuni.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-people-fill"></i>
                    <span>Data Penghuni</span>
                </a>

            @endif

            {{-- JADWAL DAN CHECKLIST KEBERSIHAN --}}
            @if(Route::has('petugas.jadwal-kebersihan.index'))

                <a href="{{ route('petugas.jadwal-kebersihan.index') }}"
                   class="{{ request()->routeIs('petugas.jadwal-kebersihan.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.jadwal-kebersihan.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-clipboard2-check-fill"></i>
                    <span>Jadwal & Checklist Kebersihan</span>
                </a>

            @endif

            {{-- LAPORAN KERUSAKAN DAN PERBAIKAN --}}
            @if(Route::has('petugas.laporan-kerusakan.index'))

                <a href="{{ route('petugas.laporan-kerusakan.index') }}"
                   class="{{ request()->routeIs('petugas.laporan-kerusakan.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.laporan-kerusakan.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-tools"></i>
                    <span>Laporan Kerusakan & Perbaikan</span>
                </a>

            @endif

        </div>
    </div>


    {{-- =====================================================
        TRANSAKSI
    ====================================================== --}}

    <div class="admin-sidebar-group">

        <button
            type="button"
            class="admin-sidebar-toggle {{ $transaksiAktif ? 'active' : '' }}"
            data-sidebar-toggle="transaksi"
            aria-expanded="{{ $transaksiAktif ? 'true' : 'false' }}"
            aria-controls="submenu-transaksi">

            <span class="admin-sidebar-toggle-label">
                <i class="bi bi-receipt-cutoff"></i>
                <span>Transaksi</span>
            </span>

            <i class="bi bi-chevron-down admin-sidebar-chevron"></i>
        </button>

        <div
            class="admin-sidebar-submenu"
            id="submenu-transaksi"
            @if(!$transaksiAktif) hidden @endif>

            {{-- BOOKING KOS --}}
            @if(Route::has('petugas.booking.index'))

                <a href="{{ route('petugas.booking.index') }}"
                   class="{{ request()->routeIs('petugas.booking.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.booking.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-calendar-check-fill"></i>
                    <span>Booking Kos</span>
                </a>

            @endif

            {{-- TAGIHAN BULANAN --}}
            @if(Route::has('petugas.tagihan.index'))

                <a href="{{ route('petugas.tagihan.index') }}"
                   class="{{ request()->routeIs('petugas.tagihan.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.tagihan.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-receipt"></i>
                    <span>Tagihan Bulanan</span>
                </a>

            @endif

            {{-- PEMBAYARAN --}}
            @if(Route::has('petugas.pembayaran.index'))

                <a href="{{ route('petugas.pembayaran.index') }}"
                   class="{{ request()->routeIs('petugas.pembayaran.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.pembayaran.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-wallet2"></i>
                    <span>Pembayaran</span>
                </a>

            @endif

        </div>
    </div>


    {{-- =====================================================
        PELAPORAN
    ====================================================== --}}

    <div class="admin-sidebar-group">

        <button
            type="button"
            class="admin-sidebar-toggle {{ $pelaporanAktif ? 'active' : '' }}"
            data-sidebar-toggle="pelaporan"
            aria-expanded="{{ $pelaporanAktif ? 'true' : 'false' }}"
            aria-controls="submenu-pelaporan">

            <span class="admin-sidebar-toggle-label">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                <span>Pelaporan</span>
            </span>

            <i class="bi bi-chevron-down admin-sidebar-chevron"></i>
        </button>

        <div
            class="admin-sidebar-submenu"
            id="submenu-pelaporan"
            @if(!$pelaporanAktif) hidden @endif>

            {{-- LAPORAN KOS --}}
            @if(Route::has('petugas.laporan-kos.index'))

                <a href="{{ route('petugas.laporan-kos.index') }}"
                   class="{{ request()->routeIs('petugas.laporan-kos.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.laporan-kos.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-file-earmark-text-fill"></i>
                    <span>Laporan Kos</span>
                </a>

            @endif

            {{-- RIWAYAT AKTIVITAS --}}
            @if(Route::has('petugas.aktivitas.index'))

                <a href="{{ route('petugas.aktivitas.index') }}"
                   class="{{ request()->routeIs('petugas.aktivitas.*') ? 'active' : '' }}"
                   @if(request()->routeIs('petugas.aktivitas.*'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-activity"></i>
                    <span>Riwayat Aktivitas</span>
                </a>

            @endif

        </div>
    </div>


    {{-- =====================================================
        KELOLA AKUN PETUGAS
        KHUSUS PETUGAS MASTER
    ====================================================== --}}

    @if(auth()->check() && auth()->user()->is_master)

        @if(Route::has('petugas.akun.index'))

            <a href="{{ route('petugas.akun.index') }}"
               class="{{ $akunPetugasAktif ? 'active' : '' }}"
               @if($akunPetugasAktif)
                   aria-current="page"
               @endif>

                <i class="bi bi-person-gear"></i>
                <span>Kelola Akun Petugas</span>
            </a>

        @endif

    @endif


    {{-- =====================================================
        PROFIL PETUGAS
    ====================================================== --}}

    @if(Route::has('petugas.profil.index'))

        <a href="{{ route('petugas.profil.index') }}"
           class="{{ request()->routeIs('petugas.profil.*') ? 'active' : '' }}"
           @if(request()->routeIs('petugas.profil.*'))
               aria-current="page"
           @endif>

            <i class="bi bi-person-circle"></i>
            <span>Profil Saya</span>
        </a>

    @endif


    {{-- SLOT MENU TAMBAHAN --}}
    @yield('petugas-menu')

@endsection


{{-- =========================================================
    SIDEBAR STYLE
    Menggunakan pola visual sidebar Owner.
========================================================= --}}

@push('styles')
<style>
    .admin-sidebar-group {
        width: 100%;
        display: flex;
        flex-direction: column;
    }

    .admin-sidebar-toggle {
        width: 100%;
        border: 0;
        background: transparent;
        color: inherit;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 15px;
        border-radius: 10px;
        cursor: pointer;
        font: inherit;
        text-align: left;
        transition: background .2s ease, color .2s ease;
    }

    .admin-sidebar-toggle-label {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .admin-sidebar-toggle-label > i {
        width: 20px;
        flex-shrink: 0;
        text-align: center;
    }

    .admin-sidebar-chevron {
        font-size: 12px;
        transition: transform .2s ease;
    }

    .admin-sidebar-toggle[aria-expanded="true"]
    .admin-sidebar-chevron {
        transform: rotate(180deg);
    }

    .admin-sidebar-toggle:hover,
    .admin-sidebar-toggle.active {
        background: rgba(185, 154, 93, .12);
        color: #b99a5d;
    }

    .admin-sidebar-toggle:focus-visible,
    .admin-sidebar-submenu a:focus-visible {
        outline: 2px solid #b99a5d;
        outline-offset: 3px;
    }

    .admin-sidebar-submenu {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin: 5px 0 8px 20px;
        padding-left: 13px;
        border-left: 1px solid rgba(185, 154, 93, .35);
    }

    .admin-sidebar-submenu[hidden] {
        display: none !important;
    }

    .admin-sidebar-submenu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 8px;
        color: inherit;
        text-decoration: none;
        transition: background .2s ease, color .2s ease;
    }

    .admin-sidebar-submenu a:hover,
    .admin-sidebar-submenu a.active {
        background: rgba(185, 154, 93, .12);
        color: #b99a5d;
    }

    .admin-sidebar-submenu a i {
        width: 18px;
        flex-shrink: 0;
        text-align: center;
    }

    @media (max-width: 768px) {
        .admin-sidebar-submenu {
            margin-left: 15px;
        }

        .admin-sidebar-toggle {
            padding-top: 11px;
            padding-bottom: 11px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .admin-sidebar-toggle,
        .admin-sidebar-chevron,
        .admin-sidebar-submenu a {
            transition: none;
        }
    }
</style>
@endpush


{{-- =========================================================
    SIDEBAR DROPDOWN SCRIPT
========================================================= --}}

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebarToggles = document.querySelectorAll(
        '[data-sidebar-toggle]'
    );

    sidebarToggles.forEach(function (toggle) {

        toggle.addEventListener('click', function () {

            const targetName = toggle.dataset.sidebarToggle;

            const targetSubmenu = document.getElementById(
                'submenu-' + targetName
            );

            if (!targetSubmenu) {
                return;
            }

            const sedangTerbuka =
                toggle.getAttribute('aria-expanded') === 'true';

            // Tutup seluruh dropdown lainnya.
            sidebarToggles.forEach(function (otherToggle) {

                const otherName = otherToggle.dataset.sidebarToggle;

                const otherSubmenu = document.getElementById(
                    'submenu-' + otherName
                );

                otherToggle.setAttribute('aria-expanded', 'false');

                if (otherSubmenu) {
                    otherSubmenu.hidden = true;
                }
            });

            // Buka dropdown yang dipilih jika sebelumnya tertutup.
            if (!sedangTerbuka) {

                toggle.setAttribute('aria-expanded', 'true');

                targetSubmenu.hidden = false;

            }

        });

    });

});
</script>
@endpush
