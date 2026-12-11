
@extends('layouts.admin')

@section('page-title', 'Laporan Kerusakan & Perbaikan')
@section('page-subtitle', 'Pantau laporan kerusakan kamar dan perkembangan penanganannya.')

@section('content')

@php
    $formatTanggal = function ($tanggal) {
        if (!$tanggal) return '-';

        try {
            return \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $statusLabel = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
    ];
@endphp

<div class="lk-page">

    {{-- HEADER --}}
    <div class="lk-header">
        <div>
            <span class="lk-eyebrow">PUSAT PEMANTAUAN KELUHAN</span>
            <h1>Laporan Kerusakan</h1>
            <p>Pantau kondisi kamar, laporan penghuni, dan hasil penanganan Petugas.</p>
        </div>

        <div class="lk-header-icon">
            <i class="bi bi-tools"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="lk-alert lk-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="lk-alert lk-alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="lk-stats">
        <div class="lk-stat-card">
            <div class="lk-stat-icon icon-total">
                <i class="bi bi-clipboard-data"></i>
            </div>
            <div>
                <span>Total Laporan</span>
                <strong>{{ $totalLaporan }}</strong>
                <small>Seluruh laporan penghuni</small>
            </div>
        </div>

        <div class="lk-stat-card">
            <div class="lk-stat-icon icon-new">
                <i class="bi bi-bell"></i>
            </div>
            <div>
                <span>Laporan Baru</span>
                <strong>{{ $laporanBaru }}</strong>
                <small>Belum mulai ditangani</small>
            </div>
        </div>

        <div class="lk-stat-card">
            <div class="lk-stat-icon icon-process">
                <i class="bi bi-arrow-repeat"></i>
            </div>
            <div>
                <span>Sedang Diproses</span>
                <strong>{{ $laporanDiproses }}</strong>
                <small>Dalam penanganan</small>
            </div>
        </div>

        <div class="lk-stat-card">
            <div class="lk-stat-icon icon-done">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <span>Selesai</span>
                <strong>{{ $laporanSelesai }}</strong>
                <small>Penanganan telah selesai</small>
            </div>
        </div>
    </div>

    {{-- DAFTAR LAPORAN --}}
    <div class="lk-panel">

        <div class="lk-panel-heading">
            <div>
                <h2>Daftar Laporan Penghuni</h2>
                <p>Seluruh laporan kerusakan yang masuk ke KosHaven.</p>
            </div>

            <span class="lk-total-badge">
                {{ $laporans->total() }} laporan
            </span>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.laporan-kerusakan.index') }}"
              method="GET"
              class="lk-filter">

            <div class="lk-search">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari penghuni, kamar, judul, kategori..."
                    maxlength="100"
                >
            </div>

            <select name="status" aria-label="Filter status laporan">
                <option value="">Semua Status</option>
                <option value="baru" @selected(request('status') === 'baru')>
                    Baru
                </option>
                <option value="diproses" @selected(request('status') === 'diproses')>
                    Diproses
                </option>
                <option value="selesai" @selected(request('status') === 'selesai')>
                    Selesai
                </option>
            </select>

            <button type="submit" class="lk-btn lk-btn-primary">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.laporan-kerusakan.index') }}"
                   class="lk-btn lk-btn-light">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="lk-table-wrap">
            <table class="lk-table">
                <thead>
                    <tr>
                        <th>Penghuni</th>
                        <th>Informasi Laporan</th>
                        <th>Kamar</th>
                        <th>Tanggal</th>
                        <th>Penangan</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($laporans as $laporan)
                        <tr>
                            <td>
                                <div class="lk-person">
                                    <div class="lk-avatar">
                                        {{ strtoupper(substr($laporan->user->name ?? 'P', 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $laporan->user->name ?? 'Penghuni tidak ditemukan' }}</strong>
                                        <small>Pelapor</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="lk-report-info">
                                    <strong>{{ $laporan->judul }}</strong>
                                    <small>{{ $laporan->kategori }}</small>
                                </div>
                            </td>

                            <td>
                                <span class="lk-room">
                                    {{ $laporan->kamar->nomor_kamar ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="lk-date">
                                    {{ $formatTanggal($laporan->tanggal_laporan ?? $laporan->created_at) }}
                                </span>
                            </td>

                            <td>
                                @if($laporan->petugas)
                                    <div class="lk-handler">
                                        <strong>{{ $laporan->petugas->name }}</strong>
                                        <small>
                                            {{ $laporan->petugas->role === 'owner' ? 'Admin/Owner' : 'Petugas' }}
                                        </small>
                                    </div>
                                @else
                                    <span class="lk-unassigned">Belum ditangani</span>
                                @endif
                            </td>

                            <td>
                                <span class="lk-status status-{{ $laporan->status }}">
                                    {{ $statusLabel[$laporan->status] ?? ucfirst($laporan->status) }}
                                </span>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="lk-detail-btn"
                                    onclick="lkOpenDetail('detail-{{ $laporan->id }}')"
                                >
                                    <i class="bi bi-eye"></i>
                                    Lihat
                                </button>
                            </td>
                        </tr>

                        {{-- DETAIL MODAL --}}
                        <div class="lk-detail-source" id="detail-{{ $laporan->id }}">
                            <div class="lk-detail-content">

                                <div class="lk-detail-heading">
                                    <div>
                                        <span class="lk-eyebrow">DETAIL PENGADUAN</span>
                                        <h2>{{ $laporan->judul }}</h2>
                                    </div>

                                    <button type="button"
                                            class="lk-close"
                                            onclick="lkCloseDetail('detail-{{ $laporan->id }}')"
                                            aria-label="Tutup detail">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>

                                <div class="lk-detail-grid">
                                    <div>
                                        <span>Nama Penghuni</span>
                                        <strong>{{ $laporan->user->name ?? '-' }}</strong>
                                    </div>

                                    <div>
                                        <span>Nomor Kamar</span>
                                        <strong>{{ $laporan->kamar->nomor_kamar ?? '-' }}</strong>
                                    </div>

                                    <div>
                                        <span>Kategori</span>
                                        <strong>{{ $laporan->kategori }}</strong>
                                    </div>

                                    <div>
                                        <span>Tanggal Laporan</span>
                                        <strong>{{ $formatTanggal($laporan->tanggal_laporan ?? $laporan->created_at) }}</strong>
                                    </div>

                                    <div>
                                        <span>Status Saat Ini</span>
                                        <strong>
                                            {{ $statusLabel[$laporan->status] ?? ucfirst($laporan->status) }}
                                        </strong>
                                    </div>

                                    <div>
                                        <span>Penangan Saat Ini</span>
                                        <strong>
                                            {{ $laporan->petugas->name ?? 'Belum ditangani' }}
                                        </strong>
                                    </div>
                                </div>

                                <div class="lk-detail-section">
                                    <h3>Deskripsi Kerusakan</h3>
                                    <p>{{ $laporan->deskripsi }}</p>
                                </div>

                                <div class="lk-detail-section">
                                    <h3>Foto Kerusakan</h3>

                                    @if($laporan->foto_url)
                                        <a href="{{ $laporan->foto_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="lk-photo-wrap">
                                            <img
                                                class="lk-photo"
                                                src="{{ $laporan->foto_url }}"
                                                alt="Foto kerusakan laporan {{ $laporan->id }}"
                                                loading="lazy"
                                                onerror="this.style.display='none';this.nextElementSibling.innerHTML='<i class=\'bi bi-exclamation-circle\'></i> Foto bukti tidak ditemukan di server (perlu unggah ulang).';"
                                            >
                                            <span class="lk-photo-caption">
                                                <i class="bi bi-arrows-fullscreen"></i>
                                                Klik foto untuk melihat ukuran penuh
                                            </span>
                                        </a>
                                    @else
                                        <div class="lk-no-photo">
                                            <i class="bi bi-image"></i>
                                            <span>Tidak ada foto yang dilampirkan.</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="lk-detail-section">
                                    <h3>Catatan dan Riwayat Penanganan</h3>

                                    @if($laporan->catatan_petugas)
                                        <div class="lk-note">
                                            {{ $laporan->catatan_petugas }}
                                        </div>
                                    @else
                                        <div class="lk-no-note">
                                            Belum ada catatan penanganan.
                                        </div>
                                    @endif
                                </div>

                                @if($laporan->status !== 'selesai')
                                    <div class="lk-takeover">
                                        <div>
                                            <h3>
                                                <i class="bi bi-person-gear"></i>
                                                Penanganan oleh Admin/Owner
                                            </h3>
                                            <p>
                                                Gunakan bagian ini jika Admin perlu mengambil alih
                                                atau melanjutkan penanganan laporan.
                                            </p>
                                        </div>

                                        <form
                                            action="{{ route('admin.laporan-kerusakan.update', $laporan->id) }}"
                                            method="POST"
                                            class="lk-handle-form"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <div class="lk-field">
                                                <label for="status-{{ $laporan->id }}">
                                                    Status Penanganan
                                                </label>

                                                <select
                                                    name="status"
                                                    id="status-{{ $laporan->id }}"
                                                    required
                                                >
                                                    <option value="diproses"
                                                        @selected($laporan->status === 'diproses')>
                                                        Diproses
                                                    </option>
                                                    <option value="selesai">
                                                        Selesai
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="lk-field">
                                                <label for="catatan-{{ $laporan->id }}">
                                                    Catatan Admin/Owner
                                                </label>

                                                <textarea
                                                    name="catatan_petugas"
                                                    id="catatan-{{ $laporan->id }}"
                                                    rows="4"
                                                    minlength="3"
                                                    maxlength="1000"
                                                    required
                                                    placeholder="Tuliskan tindakan yang dilakukan atau perkembangan penanganan..."
                                                ></textarea>
                                            </div>

                                            <div class="lk-form-help">
                                                Catatan baru akan ditambahkan ke riwayat penanganan.
                                            </div>

                                            <div class="lk-form-actions">
                                                <button type="submit"
                                                        class="lk-btn lk-btn-primary"
                                                        style="background:#1F6E4A;border-color:#1F6E4A;color:#FFFFFF;font-weight:700;padding:11px 20px;box-shadow:0 6px 16px rgba(31,110,74,.22);"
                                                        onclick="return confirm('Simpan pembaruan penanganan laporan ini?')">
                                                    <i class="bi bi-check2-circle"></i>
                                                    Simpan Penanganan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    <div class="lk-completed-notice">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Laporan ini sudah dinyatakan selesai.
                                    </div>
                                @endif

                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="lk-empty">
                                    <i class="bi bi-clipboard-x"></i>
                                    <strong>Belum ada laporan kerusakan</strong>
                                    <span>
                                        @if(request()->hasAny(['search', 'status']))
                                            Tidak ditemukan laporan yang sesuai dengan filter.
                                        @else
                                            Laporan dari penghuni akan muncul di halaman ini.
                                        @endif
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($laporans->hasPages())
            <div class="lk-pagination">
                <div class="lk-pagination-info">
                    Menampilkan {{ $laporans->firstItem() }}–{{ $laporans->lastItem() }}
                    dari {{ $laporans->total() }} laporan
                </div>

                <div class="lk-pagination-links">
                    {{ $laporans->links() }}
                </div>
            </div>
        @endif

    </div>
</div>

@endsection

@push('styles')
<style>
    .lk-page {
        --lk-green: #203d38;
        --lk-green-light: #31574f;
        --lk-gold: #b99a5d;
        --lk-cream: #f8f7f2;
        --lk-border: #e9e7df;
        --lk-muted: #7d847f;
        color: #263b35;
        width: 100%;
    }

    .lk-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .lk-eyebrow {
        color: var(--lk-gold);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.8px;
    }

    .lk-header h1 {
        margin: 7px 0;
        color: var(--lk-green);
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 700;
    }

    .lk-header p {
        margin: 0;
        color: var(--lk-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .lk-header-icon {
        display: grid;
        place-items: center;
        width: 62px;
        height: 62px;
        flex-shrink: 0;
        border-radius: 18px;
        background: #e9eee9;
        color: var(--lk-green);
        font-size: 27px;
    }

    .lk-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 11px;
        font-size: 13px;
    }

    .lk-alert-success {
        color: #245c3c;
        background: #e9f5ec;
        border: 1px solid #cde7d2;
    }

    .lk-alert-danger {
        color: #963e3e;
        background: #fff0ee;
        border: 1px solid #f0d0ca;
    }

    .lk-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 23px;
    }

    .lk-stat-card {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 19px 17px;
        border: 1px solid var(--lk-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(32, 61, 56, .035);
    }

    .lk-stat-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 19px;
    }

    .icon-total { background: #eaf0ed; color: #31574f; }
    .icon-new { background: #fff3df; color: #b27a2d; }
    .icon-process { background: #e9eff9; color: #5074a5; }
    .icon-done { background: #e8f4eb; color: #39804c; }

    .lk-stat-card span,
    .lk-stat-card small {
        display: block;
        color: var(--lk-muted);
        font-size: 11px;
    }

    .lk-stat-card strong {
        display: block;
        margin: 3px 0;
        color: var(--lk-green);
        font-size: 25px;
        line-height: 1.2;
    }

    .lk-panel {
        overflow: hidden;
        border: 1px solid var(--lk-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(32, 61, 56, .035);
    }

    .lk-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 21px 22px;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-panel-heading h2 {
        margin: 0 0 5px;
        color: var(--lk-green);
        font-size: 16px;
        font-weight: 800;
    }

    .lk-panel-heading p {
        margin: 0;
        color: var(--lk-muted);
        font-size: 12px;
    }

    .lk-total-badge {
        padding: 7px 11px;
        border-radius: 20px;
        background: var(--lk-cream);
        color: var(--lk-green);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .lk-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 17px 22px;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-search {
        position: relative;
        flex: 1 1 260px;
    }

    .lk-search i {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #8b938e;
        transform: translateY(-50%);
    }

    .lk-search input,
    .lk-filter select,
    .lk-handle-form select,
    .lk-handle-form textarea {
        width: 100%;
        min-height: 42px;
        border: 1px solid #e4e5df;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #34463f;
        font-family: inherit;
        font-size: 12px;
    }

    .lk-search input {
        padding: 10px 12px 10px 37px;
    }

    .lk-filter select {
        width: 165px;
        padding: 9px 12px;
    }

    .lk-search input:focus,
    .lk-filter select:focus,
    .lk-handle-form select:focus,
    .lk-handle-form textarea:focus {
        border-color: var(--lk-gold);
        box-shadow: 0 0 0 3px rgba(185, 154, 93, .12);
    }

    .lk-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 9px 15px;
        border: 0;
        border-radius: 9px;
        text-decoration: none;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .lk-btn-primary {
        background: var(--lk-green);
        color: #fff;
    }

    .lk-btn-primary:hover {
        background: var(--lk-green-light);
        color: #fff;
        transform: translateY(-1px);
    }

    .lk-btn-light {
        background: #f0f1ec;
        color: #52645c;
    }

    .lk-btn-light:hover {
        background: #e5e8e1;
        color: var(--lk-green);
    }

    .lk-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .lk-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .lk-table th {
        padding: 13px 15px;
        background: #fafaf7;
        color: #818981;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lk-table td {
        padding: 15px;
        border-top: 1px solid #f0f0eb;
        vertical-align: middle;
        font-size: 12px;
    }

    .lk-table tbody tr:hover {
        background: #fcfcf9;
    }

    .lk-person {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 155px;
    }

    .lk-avatar {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #e9eee9;
        color: var(--lk-green);
        font-weight: 800;
    }

    .lk-person strong,
    .lk-handler strong,
    .lk-report-info strong {
        display: block;
        color: #33483f;
        font-size: 11px;
        font-weight: 800;
    }

    .lk-person small,
    .lk-handler small,
    .lk-report-info small {
        display: block;
        margin-top: 4px;
        color: #929990;
        font-size: 10px;
    }

    .lk-report-info {
        max-width: 210px;
    }

    .lk-report-info strong {
        line-height: 1.5;
    }

    .lk-room {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 7px;
        background: #f0f3ef;
        color: var(--lk-green);
        font-size: 11px;
        font-weight: 800;
    }

    .lk-date {
        color: #6d776f;
        font-size: 11px;
        white-space: nowrap;
    }

    .lk-unassigned {
        color: #a47a3d;
        font-size: 11px;
        font-weight: 700;
    }

    .lk-status {
        display: inline-flex;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-baru { background: #fff2dc; color: #a46d22; }
    .status-diproses { background: #eaf0fb; color: #4d6d9d; }
    .status-selesai { background: #e8f4eb; color: #347749; }

    .lk-detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #dfe7df;
        border-radius: 8px;
        background: #f6f8f5;
        color: var(--lk-green);
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .lk-detail-btn:hover {
        border-color: var(--lk-gold);
        background: #f8f5ed;
    }

    .lk-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 55px 15px;
        color: #89928a;
        text-align: center;
    }

    .lk-empty i {
        font-size: 35px;
        color: #b5bdb5;
    }

    .lk-empty strong {
        color: var(--lk-green);
        font-size: 14px;
    }

    .lk-empty span {
        font-size: 12px;
    }

    .lk-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px 22px;
        border-top: 1px solid var(--lk-border);
    }

    .lk-pagination-info {
        color: var(--lk-muted);
        font-size: 11px;
    }

    .lk-pagination-links nav {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .lk-pagination-links p {
        margin: 0;
    }

    /* DETAIL MODAL */

    .lk-detail-source {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(16, 31, 27, .65);
        backdrop-filter: blur(4px);
    }

    .lk-detail-source.lk-modal-open {
        display: flex;
    }

    .lk-detail-content {
        width: 100%;
        max-width: 720px;
        max-height: 90vh;
        overflow-y: auto;
        padding: 25px;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 20px 70px rgba(0, 0, 0, .2);
    }

    .lk-detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-detail-heading h2 {
        margin: 6px 0 0;
        color: var(--lk-green);
        font-size: 21px;
        font-weight: 800;
    }

    .lk-close {
        display: grid;
        place-items: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border: 0;
        border-radius: 9px;
        background: #f0f1ec;
        color: #52645c;
        cursor: pointer;
    }

    .lk-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        padding: 20px 0;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-detail-grid span {
        display: block;
        margin-bottom: 5px;
        color: #89918a;
        font-size: 10px;
    }

    .lk-detail-grid strong {
        color: #35483f;
        font-size: 12px;
    }

    .lk-detail-section {
        padding: 17px 0;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-detail-section h3,
    .lk-takeover h3 {
        margin: 0 0 10px;
        color: var(--lk-green);
        font-size: 13px;
        font-weight: 800;
    }

    .lk-detail-section p {
        margin: 0;
        color: #5d6a62;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .lk-photo {
        display: block;
        width: 100%;
        max-width: 380px;
        max-height: 300px;
        object-fit: contain;
        border: 1px solid var(--lk-border);
        border-radius: 10px;
        background: #f7f7f3;
    }

    .lk-no-photo,
    .lk-no-note {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 15px;
        border-radius: 9px;
        background: #f7f7f3;
        color: #8a918b;
        font-size: 12px;
    }

    .lk-no-photo i {
        font-size: 20px;
    }

    .lk-note {
        padding: 14px;
        border-left: 3px solid var(--lk-gold);
        border-radius: 0 9px 9px 0;
        background: #faf8f1;
        color: #53645a;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .lk-takeover {
        margin-top: 19px;
        padding: 18px;
        border: 1px solid #e8e4d8;
        border-radius: 12px;
        background: #fbfaf6;
    }

    .lk-takeover h3 {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .lk-takeover p {
        margin: 0 0 15px;
        color: #788179;
        font-size: 11px;
        line-height: 1.6;
    }

    .lk-handle-form {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .lk-handle-form label {
        margin-top: 5px;
        color: #506057;
        font-size: 11px;
        font-weight: 800;
    }

    .lk-handle-form select,
    .lk-handle-form textarea {
        padding: 10px 12px;
    }

    .lk-handle-form textarea {
        resize: vertical;
        min-height: 95px;
        line-height: 1.6;
    }

    .lk-form-help {
        color: #858d85;
        font-size: 10px;
    }

    .lk-handle-form .lk-btn {
        align-self: flex-start;
        margin-top: 5px;
    }

    .lk-completed-notice {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 18px;
        padding: 13px;
        border-radius: 9px;
        background: #eaf5ec;
        color: #347749;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 1100px) {
        .lk-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .lk-header {
            align-items: flex-start;
        }

        .lk-header-icon {
            width: 47px;
            height: 47px;
            border-radius: 13px;
            font-size: 21px;
        }

        .lk-stats {
            gap: 9px;
        }

        .lk-stat-card {
            gap: 9px;
            padding: 13px 10px;
        }

        .lk-stat-icon {
            width: 35px;
            height: 35px;
            font-size: 16px;
        }

        .lk-stat-card strong {
            font-size: 21px;
        }

        .lk-stat-card span,
        .lk-stat-card small {
            font-size: 9px;
        }

        .lk-panel-heading {
            padding: 16px;
        }

        .lk-filter {
            padding: 13px 15px;
        }

        .lk-filter select {
            flex: 1 1 100%;
            width: 100%;
        }

        .lk-filter .lk-btn {
            flex: 1;
        }

        .lk-detail-content {
            padding: 18px;
        }

        .lk-detail-grid {
            gap: 13px;
        }

        .lk-pagination {
            padding: 13px 15px;
        }
    }

    @media (max-width: 380px) {
        .lk-stats {
            grid-template-columns: 1fr;
        }

        .lk-detail-grid {
            grid-template-columns: 1fr;
        }
    }

    /* RAPIKAN FOTO & FORM PENANGANAN ADMIN/OWNER */
    .lk-photo-wrap {
        display: inline-flex;
        flex-direction: column;
        gap: 8px;
        text-decoration: none;
        max-width: 100%;
    }
    .lk-photo {
        display: block;
        width: 100%;
        max-width: 360px;
        max-height: 240px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #E5E8E2;
        box-shadow: 0 6px 18px rgba(32, 61, 53, .08);
    }
    .lk-photo-caption {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: #24483D;
    }
    .lk-handle-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-top: 14px;
    }
    .lk-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .lk-field label {
        font-size: 12px;
        font-weight: 700;
        color: #203D35;
    }
    .lk-field select,
    .lk-field textarea {
        width: 100%;
        padding: 10px 13px;
        border: 1px solid #D7DDD6;
        border-radius: 10px;
        background: #FFFFFF;
        color: #24332D;
        font-size: 13px;
        line-height: 1.5;
        transition: border-color .18s ease, box-shadow .18s ease;
    }
    .lk-field textarea {
        min-height: 104px;
        resize: vertical;
    }
    .lk-field select:focus,
    .lk-field textarea:focus {
        outline: none;
        border-color: #203D35;
        box-shadow: 0 0 0 3px rgba(32, 61, 53, .12);
    }
    .lk-form-actions {
        display: flex;
        justify-content: flex-start;
        padding-top: 2px;
    }
</style>
@endpush

@push('scripts')
<script>
    function lkOpenDetail(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        if (modal.parentNode !== document.body) {
            document.body.appendChild(modal);
        }

        modal.classList.add('lk-modal-open');
        document.body.style.overflow = 'hidden';
    }

    function lkCloseDetail(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.remove('lk-modal-open');
        document.body.style.overflow = '';
    }

    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('lk-detail-source')) {
            event.target.classList.remove('lk-modal-open');
            document.body.style.overflow = '';
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.lk-detail-source.lk-modal-open')
                .forEach(function (modal) {
                    modal.classList.remove('lk-modal-open');
                });

            document.body.style.overflow = '';
        }
    });
</script>
@endpush
