
@extends('layouts.petugas')

@section('page-title', 'Laporan Kerusakan & Perbaikan')
@section('page-subtitle', 'Pantau dan tangani laporan kerusakan fasilitas kos')

@section('content')

<div class="lk-page">

    {{-- HEADER --}}
    <div class="lk-header">
        <div>
            <div class="lk-eyebrow">
                <i class="bi bi-tools"></i>
                OPERASIONAL PETUGAS
            </div>

            <h2>Laporan Kerusakan & Perbaikan</h2>

            <p>
                Kelola laporan kerusakan dan pantau proses penanganan
                fasilitas KosHaven.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="lk-alert lk-alert-success" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="lk-alert lk-alert-danger" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="lk-stats">

        <div class="lk-stat-card">
            <div class="lk-stat-icon lk-icon-total">
                <i class="bi bi-clipboard-data"></i>
            </div>

            <div class="lk-stat-info">
                <span>Total Laporan</span>
                <h3>{{ number_format($totalLaporan) }}</h3>
                <small>Seluruh laporan masuk</small>
            </div>
        </div>

        <div class="lk-stat-card">
            <div class="lk-stat-icon lk-icon-new">
                <i class="bi bi-bell"></i>
            </div>

            <div class="lk-stat-info">
                <span>Laporan Baru</span>
                <h3>{{ number_format($laporanBaru) }}</h3>
                <small>Menunggu penanganan</small>
            </div>
        </div>

        <div class="lk-stat-card">
            <div class="lk-stat-icon lk-icon-process">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <div class="lk-stat-info">
                <span>Sedang Diproses</span>
                <h3>{{ number_format($laporanDiproses) }}</h3>
                <small>Dalam proses perbaikan</small>
            </div>
        </div>

        <div class="lk-stat-card">
            <div class="lk-stat-icon lk-icon-done">
                <i class="bi bi-check2-circle"></i>
            </div>

            <div class="lk-stat-info">
                <span>Selesai</span>
                <h3>{{ number_format($laporanSelesai) }}</h3>
                <small>Sudah ditangani</small>
            </div>
        </div>

    </div>

    {{-- DAFTAR LAPORAN --}}
    <div class="lk-panel">

        <div class="lk-panel-heading">
            <div>
                <h3>Daftar Laporan Penghuni</h3>
                <p>Lihat detail laporan dan lakukan tindak lanjut.</p>
            </div>

            <div class="lk-total-badge">
                <i class="bi bi-file-earmark-text"></i>
                {{ $laporans->total() }} Laporan
            </div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('petugas.laporan-kerusakan.index') }}"
              method="GET"
              class="lk-filter">

            <div class="lk-search">
                <i class="bi bi-search"></i>

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul, penghuni, kamar, atau kategori..."
                    maxlength="100"
                    aria-label="Cari laporan">
            </div>

            <div class="lk-filter-status">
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
            </div>

            <button type="submit" class="lk-btn-filter">
                <i class="bi bi-funnel"></i>
                Terapkan
            </button>

            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('petugas.laporan-kerusakan.index') }}"
                   class="lk-btn-reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            @endif

        </form>

        {{-- TABEL --}}
        <div class="lk-table-wrapper">

            <table class="lk-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi Laporan</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Penanganan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($laporans as $index => $laporan)

                        <tr>

                            {{-- NOMOR --}}
                            <td class="lk-number">
                                {{ $laporans->firstItem() + $index }}
                            </td>

                            {{-- INFORMASI LAPORAN --}}
                            <td class="lk-report-cell">

                                <strong>
                                    {{ $laporan->judul ?: 'Laporan Kerusakan' }}
                                </strong>

                                <span class="lk-category">
                                    {{ ucfirst($laporan->kategori) }}
                                </span>

                                <p>
                                    {{ \Illuminate\Support\Str::limit($laporan->deskripsi, 100) }}
                                </p>

                                @if($laporan->foto_url)
                                    <div style="display:flex;align-items:center;gap:10px;margin-top:8px;">
                                        <a href="{{ $laporan->foto_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           style="display:inline-block;flex-shrink:0;">
                                            <img
                                                src="{{ $laporan->foto_url }}"
                                                alt="Foto kerusakan {{ $laporan->id }}"
                                                loading="lazy"
                                                style="width:64px;height:48px;object-fit:cover;border-radius:8px;border:1px solid #DDE3DC;display:block;"
                                                onerror="this.closest('div').style.display='none';"
                                            >
                                        </a>
                                        <a href="{{ $laporan->foto_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="lk-photo-link">
                                            <i class="bi bi-image"></i>
                                            Lihat Foto
                                        </a>
                                    </div>
                                @endif

                            </td>

                            {{-- PENGHUNI --}}
                            <td>
                                <div class="lk-person">
                                    <div class="lk-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <span>
                                        {{ $laporan->user->name ?? 'Penghuni tidak ditemukan' }}
                                    </span>
                                </div>
                            </td>

                            {{-- KAMAR --}}
                            <td>
                                <span class="lk-room">
                                    <i class="bi bi-door-closed"></i>
                                    {{ $laporan->kamar->nomor_kamar ?? '-' }}
                                </span>
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <span class="lk-date">
                                    {{ $laporan->tanggal_laporan
                                        ? $laporan->tanggal_laporan->format('d/m/Y')
                                        : $laporan->created_at?->format('d/m/Y') ?? '-' }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($laporan->status === 'baru')
                                    <span class="lk-status status-baru">
                                        <span></span>
                                        Baru
                                    </span>
                                @elseif($laporan->status === 'diproses')
                                    <span class="lk-status status-diproses">
                                        <span></span>
                                        Diproses
                                    </span>
                                @elseif($laporan->status === 'selesai')
                                    <span class="lk-status status-selesai">
                                        <span></span>
                                        Selesai
                                    </span>
                                @else
                                    <span class="lk-status status-lain">
                                        {{ ucfirst($laporan->status) }}
                                    </span>
                                @endif
                            </td>

                            {{-- PENANGANAN --}}
                            <td class="lk-action-cell">

                                @if($laporan->status !== 'selesai')

                                    <button
                                        type="button"
                                        class="lk-btn-handle"
                                        data-lk-open="{{ $laporan->id }}">

                                        <i class="bi bi-pencil-square"></i>
                                        Tangani
                                    </button>

                                @else

                                    <span class="lk-completed">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Selesai ditangani
                                    </span>

                                @endif

                                @if($laporan->petugas)
                                    <small class="lk-handler">
                                        Ditangani: {{ $laporan->petugas->name }}
                                    </small>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="lk-empty">
                                    <div class="lk-empty-icon">
                                        <i class="bi bi-clipboard-x"></i>
                                    </div>

                                    <h4>Belum Ada Laporan</h4>

                                    <p>
                                        Belum ada laporan kerusakan yang sesuai
                                        dengan pencarian atau filter.
                                    </p>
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
                {{ $laporans->links() }}
            </div>
        @endif

    </div>

</div>


{{-- =========================================================
    MODAL PENANGANAN LAPORAN
========================================================= --}}

<div class="lk-modal-overlay"
     id="lkModal"
     aria-hidden="true">

    <div class="lk-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="lkModalTitle">

        <div class="lk-modal-header">

            <div>
                <span class="lk-modal-eyebrow">TINDAK LANJUT</span>
                <h3 id="lkModalTitle">Penanganan Laporan</h3>
                <p>Perbarui status dan catatan penanganan kerusakan.</p>
            </div>

            <button type="button"
                    class="lk-modal-close"
                    id="lkModalClose"
                    aria-label="Tutup modal">
                <i class="bi bi-x-lg"></i>
            </button>

        </div>

        <form method="POST"
              id="lkHandleForm"
              action="">

            @csrf
            @method('PATCH')

            <div class="lk-modal-body">

                <div class="lk-form-group">

                    <label for="lkStatus">
                        Status Penanganan
                        <span>*</span>
                    </label>

                    <select name="status"
                            id="lkStatus"
                            required>

                        <option value="diproses">
                            Sedang Diproses
                        </option>

                        <option value="selesai">
                            Selesai
                        </option>

                    </select>

                    <small>
                        Pilih Diproses jika perbaikan masih berlangsung.
                        Pilih Selesai jika masalah sudah ditangani.
                    </small>

                </div>

                <div class="lk-form-group">

                    <label for="lkCatatan">
                        Catatan Penanganan
                    </label>

                    <textarea
                        name="catatan_petugas"
                        id="lkCatatan"
                        rows="4"
                        maxlength="1000"
                        placeholder="Tuliskan tindakan yang telah dilakukan atau informasi perbaikan..."
                    ></textarea>

                    <div class="lk-char-count">
                        Maksimal 1000 karakter.
                    </div>

                </div>

            </div>

            <div class="lk-modal-footer">

                <button type="button"
                        class="lk-btn-cancel"
                        id="lkModalCancel">
                    Batal
                </button>

                <button type="submit"
                        class="lk-btn-submit"
                        style="background:#1F6E4A;border-color:#1F6E4A;color:#FFFFFF;font-weight:700;padding:11px 20px;box-shadow:0 6px 16px rgba(31,110,74,.22);">
                    <i class="bi bi-check2-circle"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =========================================================
    STYLE
========================================================= --}}

<style>
    .lk-page {
        --lk-primary: #24483D;
        --lk-primary-dark: #18372E;
        --lk-green-soft: #527665;
        --lk-green-pale: #EAF1EB;
        --lk-cream: #F5F3EB;
        --lk-gold: #C69B62;
        --lk-text: #24332D;
        --lk-muted: #75817A;
        --lk-border: #E5E9E3;

        width: 100%;
        color: var(--lk-text);
    }

    .lk-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .lk-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--lk-green-soft);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.4px;
        margin-bottom: 9px;
    }

    .lk-header h2 {
        color: var(--lk-primary-dark);
        font-size: clamp(21px, 3vw, 28px);
        font-weight: 800;
        margin: 0 0 7px;
    }

    .lk-header p {
        color: var(--lk-muted);
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    /* ALERT */

    .lk-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 17px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .lk-alert-success {
        background: #EAF5ED;
        color: #28633D;
        border: 1px solid #CDE6D3;
    }

    .lk-alert-danger {
        background: #FFF0EE;
        color: #A63B32;
        border: 1px solid #F1D0CB;
    }

    .lk-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    /* STATISTICS */

    .lk-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .lk-stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        background: #fff;
        border: 1px solid var(--lk-border);
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(32, 61, 56, .035);
        min-width: 0;
    }

    .lk-stat-icon {
        width: 47px;
        height: 47px;
        min-width: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 20px;
    }

    .lk-icon-total {
        background: #EAF1EB;
        color: #315F4B;
    }

    .lk-icon-new {
        background: #FFF3E4;
        color: #C17D32;
    }

    .lk-icon-process {
        background: #EAF0FA;
        color: #4772B1;
    }

    .lk-icon-done {
        background: #E8F5ED;
        color: #328052;
    }

    .lk-stat-info {
        min-width: 0;
    }

    .lk-stat-info span {
        display: block;
        color: var(--lk-muted);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .lk-stat-info h3 {
        color: var(--lk-primary-dark);
        font-size: 25px;
        line-height: 1.1;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .lk-stat-info small {
        color: #929C95;
        font-size: 10px;
    }

    /* PANEL */

    .lk-panel {
        background: #fff;
        border: 1px solid var(--lk-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(32, 61, 56, .035);
    }

    .lk-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-panel-heading h3 {
        color: var(--lk-primary-dark);
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .lk-panel-heading p {
        color: var(--lk-muted);
        font-size: 12px;
        margin: 0;
    }

    .lk-total-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
        background: var(--lk-green-pale);
        color: var(--lk-primary);
        padding: 9px 12px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
    }

    /* FILTER */

    .lk-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding: 18px 24px;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .lk-search > i {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #89958D;
        font-size: 14px;
    }

    .lk-search input,
    .lk-filter-status select {
        width: 100%;
        height: 42px;
        border: 1px solid var(--lk-border);
        background: #fff;
        border-radius: 9px;
        color: var(--lk-text);
        font-size: 12px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .lk-search input {
        padding: 0 13px 0 37px;
    }

    .lk-filter-status {
        width: 165px;
    }

    .lk-filter-status select {
        padding: 0 12px;
        cursor: pointer;
    }

    .lk-search input:focus,
    .lk-filter-status select:focus,
    .lk-form-group select:focus,
    .lk-form-group textarea:focus {
        border-color: var(--lk-green-soft);
        box-shadow: 0 0 0 3px rgba(82, 118, 101, .10);
    }

    .lk-btn-filter,
    .lk-btn-reset {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 9px;
        padding: 0 15px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .lk-btn-filter {
        background: var(--lk-primary);
        color: #fff;
    }

    .lk-btn-filter:hover {
        background: var(--lk-primary-dark);
    }

    .lk-btn-reset {
        background: #F1F3F1;
        color: #68766D;
    }

    .lk-btn-reset:hover {
        background: #E5EAE6;
        color: var(--lk-primary);
    }

    /* TABLE */

    .lk-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .lk-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .lk-table thead th {
        background: #F8F9F6;
        color: #69766D;
        padding: 14px 13px;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .55px;
        white-space: nowrap;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-table tbody td {
        padding: 16px 13px;
        border-bottom: 1px solid #EEF0EC;
        vertical-align: middle;
        font-size: 12px;
    }

    .lk-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .lk-table tbody tr:hover {
        background: #FCFDFB;
    }

    .lk-number {
        color: #89958D;
        font-weight: 700;
    }

    .lk-report-cell {
        max-width: 260px;
    }

    .lk-report-cell > strong {
        display: block;
        color: var(--lk-primary-dark);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .lk-category {
        display: inline-block;
        padding: 4px 8px;
        background: #F2F4F0;
        color: #65766A;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .lk-report-cell p {
        color: var(--lk-muted);
        font-size: 11px;
        line-height: 1.6;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .lk-photo-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 7px;
        color: #4772B1;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .lk-photo-link:hover {
        text-decoration: underline;
    }

    .lk-person {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 145px;
    }

    .lk-avatar {
        width: 30px;
        height: 30px;
        min-width: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--lk-green-pale);
        color: var(--lk-primary);
    }

    .lk-person span {
        color: #46544B;
        font-weight: 600;
        font-size: 11px;
    }

    .lk-room {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #F6F5F0;
        color: #596B5E;
        padding: 7px 9px;
        border-radius: 7px;
        font-weight: 700;
        white-space: nowrap;
    }

    .lk-date {
        color: #69766D;
        white-space: nowrap;
        font-size: 11px;
    }

    /* STATUS */

    .lk-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .lk-status > span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-baru {
        background: #FFF3E4;
        color: #B97729;
    }

    .status-diproses {
        background: #EAF0FA;
        color: #4772B1;
    }

    .status-selesai {
        background: #E8F5ED;
        color: #328052;
    }

    .status-lain {
        background: #F0F1EF;
        color: #69766D;
    }

    /* ACTION */

    .lk-action-cell {
        min-width: 150px;
    }

    .lk-btn-handle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #DCE6DD;
        background: #F1F6F1;
        color: var(--lk-primary);
        padding: 8px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .lk-btn-handle:hover {
        background: var(--lk-primary);
        border-color: var(--lk-primary);
        color: #fff;
    }

    .lk-completed {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #328052;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .lk-handler {
        display: block;
        margin-top: 7px;
        color: #89958D;
        font-size: 10px;
    }

    /* EMPTY */

    .lk-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .lk-empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--lk-green-pale);
        color: var(--lk-green-soft);
        font-size: 27px;
        border-radius: 20px;
        margin: 0 auto 15px;
    }

    .lk-empty h4 {
        color: var(--lk-primary-dark);
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .lk-empty p {
        color: var(--lk-muted);
        font-size: 12px;
        margin: 0;
    }

    /* PAGINATION */

    .lk-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 17px 24px;
        border-top: 1px solid var(--lk-border);
    }

    /* MODAL */

    .lk-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(20, 37, 30, .55);
        backdrop-filter: blur(3px);
    }

    .lk-modal-overlay.show {
        display: flex;
    }

    .lk-modal {
        width: 100%;
        max-width: 490px;
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 17px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
        animation: lkModalIn .2s ease;
    }

    @keyframes lkModalIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .lk-modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 23px 24px;
        border-bottom: 1px solid var(--lk-border);
    }

    .lk-modal-eyebrow {
        color: var(--lk-gold);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
    }

    .lk-modal-header h3 {
        color: var(--lk-primary-dark);
        font-size: 19px;
        font-weight: 800;
        margin: 6px 0;
    }

    .lk-modal-header p {
        color: var(--lk-muted);
        font-size: 11px;
        margin: 0;
        line-height: 1.5;
    }

    .lk-modal-close {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 9px;
        background: #F1F3F0;
        color: #69766D;
        cursor: pointer;
        flex-shrink: 0;
    }

    .lk-modal-close:hover {
        background: #FCEBE9;
        color: #B94A40;
    }

    .lk-modal-body {
        padding: 23px 24px;
    }

    .lk-form-group {
        margin-bottom: 20px;
    }

    .lk-form-group:last-child {
        margin-bottom: 0;
    }

    .lk-form-group label {
        display: block;
        color: var(--lk-text);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .lk-form-group label span {
        color: #C54B42;
    }

    .lk-form-group select,
    .lk-form-group textarea {
        width: 100%;
        border: 1px solid var(--lk-border);
        border-radius: 9px;
        padding: 11px 12px;
        color: var(--lk-text);
        background: #fff;
        font: inherit;
        font-size: 12px;
        outline: none;
        transition: .2s;
    }

    .lk-form-group select {
        height: 43px;
    }

    .lk-form-group textarea {
        resize: vertical;
        min-height: 105px;
        line-height: 1.6;
    }

    .lk-form-group small {
        display: block;
        margin-top: 7px;
        color: var(--lk-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .lk-char-count {
        text-align: right;
        color: #929C95;
        font-size: 10px;
        margin-top: 6px;
    }

    .lk-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 17px 24px;
        border-top: 1px solid var(--lk-border);
        background: #FCFDFB;
    }

    .lk-btn-cancel,
    .lk-btn-submit {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 8px;
        padding: 0 15px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .lk-btn-cancel {
        background: #F0F2EF;
        color: #65736A;
    }

    .lk-btn-cancel:hover {
        background: #E4E8E3;
    }

    .lk-btn-submit {
        background: var(--lk-primary);
        color: #fff;
    }

    .lk-btn-submit:hover {
        background: var(--lk-primary-dark);
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .lk-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .lk-header {
            align-items: flex-start;
        }

        .lk-panel-heading {
            padding: 18px;
        }

        .lk-filter {
            padding: 16px 18px;
        }

        .lk-search {
            flex-basis: 100%;
        }

        .lk-filter-status {
            flex: 1;
        }

        .lk-pagination {
            padding: 15px 18px;
        }
    }

    @media (max-width: 480px) {
        .lk-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .lk-stat-card {
            padding: 15px;
        }

        .lk-stat-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
        }

        .lk-panel-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .lk-filter-status {
            width: 100%;
            flex-basis: 100%;
        }

        .lk-btn-filter,
        .lk-btn-reset {
            flex: 1;
        }

        .lk-modal-footer {
            flex-direction: column-reverse;
        }

        .lk-btn-cancel,
        .lk-btn-submit {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lk-page *,
        .lk-modal {
            animation: none !important;
            transition: none !important;
        }
    }
</style>


{{-- =========================================================
    JAVASCRIPT MODAL
========================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('lkModal');
    const form = document.getElementById('lkHandleForm');
    const statusInput = document.getElementById('lkStatus');
    const catatanInput = document.getElementById('lkCatatan');

    const closeButton = document.getElementById('lkModalClose');
    const cancelButton = document.getElementById('lkModalCancel');

    const openButtons = document.querySelectorAll('[data-lk-open]');

    const baseUrl = @json(url('/petugas/laporan-kerusakan'));

    function openModal(complaintId) {

        form.action = baseUrl + '/' + encodeURIComponent(complaintId);

        statusInput.value = 'diproses';
        catatanInput.value = '';

        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        statusInput.focus();
    }

    function closeModal() {

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';
    }

    openButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const complaintId = button.dataset.lkOpen;

            openModal(complaintId);

        });

    });

    closeButton.addEventListener('click', closeModal);

    cancelButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {
            closeModal();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }

    });

});
</script>

@endsection
