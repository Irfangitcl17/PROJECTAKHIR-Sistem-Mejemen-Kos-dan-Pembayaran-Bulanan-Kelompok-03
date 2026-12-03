<<<<<<< HEAD
@extends('petugas.partials.layout')
@section('title', 'Keluhan & Tugas Harian')
@section('page-title', 'Keluhan Penghuni & Tugas Petugas')
@section('page-subtitle', 'Tangani keluhan bergambar dari user serta catat aktivitas Penjaga, Pembersih & Pengelola')

@section('content')
    <!-- PENANGANAN KELUHAN BERGAMBAR (#4) -->
    <section class="panel">
        <div class="panel-head">
            <h3><i class="bi bi-exclamation-diamond"></i> Daftar Keluhan &amp; Bukti Foto dari User</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>User &amp; Kamar</th>
                        <th>Keluhan</th>
                        <th>Bukti Gambar (Storage)</th>
                        <th>Status &amp; Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($keluhanList as $c)
                        <tr>
                            <td>{{ $c->created_at?->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $c->user?->name ?? '-' }}</strong><br><small style="color:var(--muted);">{{ $c->kamar ? 'Kamar ' . $c->kamar->nomor_kamar : 'Dapur / Umum' }}</small></td>
                            <td><strong>{{ $c->judul }}</strong><br><small style="color:var(--muted);">{{ ucfirst(str_replace('_', ' ', $c->kategori)) }} · {{ $c->deskripsi }}</small></td>
                            <td>
                                @if($c->foto)
                                    <a href="{{ route('keluhan.foto', $c) }}" target="_blank" class="btn btn-outline" style="padding:5px 10px;font-size:11.5px;">
                                        <i class="bi bi-image"></i> Buka Foto
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('petugas.keluhan.update', $c) }}" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-control" style="width:auto;padding:6px 8px;font-size:12px;">
                                        <option value="baru" {{ $c->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                        <option value="diproses" {{ $c->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $c->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <input type="text" name="catatan_petugas" class="form-control" style="width:180px;padding:6px 8px;font-size:12px;" value="{{ $c->catatan_petugas }}" placeholder="Catatan perbaikan...">
                                    <button type="submit" class="btn btn-gold" style="padding:6px 10px;font-size:11.5px;">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:var(--muted);">Belum ada keluhan masuk dari user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- TUGAS HARIAN PETUGAS: PENJAGA, PEMBERSIH, PENGELOLA (#7) -->
    <section class="panel">
        <div class="panel-head">
            <h3><i class="bi bi-list-check"></i> Catat Aktivitas Petugas (Penjaga / Pembersih / Pengelola)</h3>
        </div>
        <form action="{{ route('petugas.tugas.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Peran Tugas *</label>
                    <select name="peran_tugas" class="form-control" required>
                        <option value="penjaga">Penjaga Kos (Keamanan &amp; Pintu/Tamu)</option>
                        <option value="pembersih">Pembersih (Kamar, Lorong &amp; Dapur)</option>
                        <option value="pengelola">Pengelola (Koordinasi &amp; Inventaris)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kamar Terkait (Opsional)</label>
                    <select name="kamar_id" class="form-control">
                        <option value="">Area Umum / Seluruh Kos</option>
                        @foreach($kamars as $k)
                            <option value="{{ $k->id }}">Kamar {{ $k->nomor_kamar }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal *</label>
                    <input type="date" name="tanggal_tugas" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="selesai">Selesai</option>
                        <option value="dikerjakan">Sedang Dikerjakan</option>
                        <option value="terjadwal">Terjadwal</option>
                    </select>
                </div>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Judul Aktivitas *</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Pembersihan dapur & pengecekan gas malam" required>
                </div>
                <div class="form-group">
                    <label>Catatan Hasil</label>
                    <input type="text" name="catatan_hasil" class="form-control" placeholder="Hasil kegiatan...">
                </div>
            </div>
            <button type="submit" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Catat Aktivitas Petugas</button>
        </form>

        <div class="table-wrap" style="margin-top:16px;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Peran</th>
                        <th>Aktivitas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tugasList as $t)
                        <tr>
                            <td>{{ $t->tanggal_tugas?->format('d/m/Y') }}</td>
                            <td><span class="badge badge-blue">{{ ucfirst($t->peran_tugas) }}</span></td>
                            <td><strong>{{ $t->judul }}</strong><br><small style="color:var(--muted);">{{ $t->kamar ? 'Kamar ' . $t->kamar->nomor_kamar . ' · ' : '' }}{{ $t->catatan_hasil ?: $t->deskripsi }}</small></td>
                            <td>
                                <form action="{{ route('petugas.tugas.update', $t) }}" method="POST" style="display:flex;gap:6px;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-control" style="width:auto;padding:5px 8px;font-size:12px;">
                                        <option value="terjadwal" {{ $t->status === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                                        <option value="dikerjakan" {{ $t->status === 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                                        <option value="selesai" {{ $t->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline" style="padding:5px 9px;font-size:11.5px;">Ubah</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada aktivitas tugas tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
=======

@extends('layouts.petugas')

@section('role-label', 'Petugas')
@section('page-title', 'Riwayat Aktivitas')
@section('page-subtitle', 'Pantau seluruh kegiatan operasional petugas.')

@section('content')
<div class="activity-page">

    {{-- INTRO --}}
    <section class="activity-intro">
        <div>
            <span class="activity-eyebrow">MONITORING OPERASIONAL</span>
            <h2>Aktivitas Operasional Petugas</h2>
            <p>
                Pantau riwayat kegiatan dan perubahan data yang dilakukan
                selama pengelolaan kos secara terstruktur.
            </p>
        </div>

        <div class="activity-intro-icon">
            <i class="bi bi-clock-history"></i>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="activity-stats">
        <article class="activity-stat-card">
            <div class="activity-stat-top">
                <span>Total Aktivitas</span>
                <div class="activity-stat-icon total">
                    <i class="bi bi-activity"></i>
                </div>
            </div>
            <h3 id="totalActivities">0</h3>
            <p>Seluruh aktivitas tercatat</p>
        </article>

        <article class="activity-stat-card">
            <div class="activity-stat-top">
                <span>Aktivitas Hari Ini</span>
                <div class="activity-stat-icon today">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
            <h3 id="todayActivities">0</h3>
            <p>Kegiatan pada hari ini</p>
        </article>

        <article class="activity-stat-card">
            <div class="activity-stat-top">
                <span>Aktivitas Pembayaran</span>
                <div class="activity-stat-icon payment">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
            <h3 id="paymentActivities">0</h3>
            <p>Kegiatan terkait pembayaran</p>
        </article>

        <article class="activity-stat-card">
            <div class="activity-stat-top">
                <span>Aktivitas Lainnya</span>
                <div class="activity-stat-icon other">
                    <i class="bi bi-journal-text"></i>
                </div>
            </div>
            <h3 id="otherActivities">0</h3>
            <p>Penghuni, kamar, dan sistem</p>
        </article>
    </section>

    {{-- RIWAYAT AKTIVITAS --}}
    <section class="activity-card">

        <div class="activity-card-heading">
            <div>
                <h3>Daftar Riwayat Aktivitas</h3>
                <p>Catatan kegiatan petugas berdasarkan waktu kejadian.</p>
            </div>

            <span class="activity-record-count" id="recordCount">
                0 Aktivitas
            </span>
        </div>

        {{-- FILTER --}}
        <div class="activity-filters">
            <div class="activity-search">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    id="searchInput"
                    placeholder="Cari aktivitas, penghuni, atau kamar..."
                    aria-label="Cari aktivitas"
                    autocomplete="off"
                >
            </div>

            <select
                class="activity-filter-select"
                id="categoryFilter"
                aria-label="Filter kategori"
            >
                <option value="Semua">Semua Kategori</option>
                <option value="Pembayaran">Pembayaran</option>
                <option value="Penghuni">Penghuni</option>
                <option value="Kamar">Kamar</option>
                <option value="Sistem">Sistem</option>
            </select>

            <select
                class="activity-filter-select"
                id="dateFilter"
                aria-label="Filter tanggal"
            >
                <option value="Semua">Semua Tanggal</option>
                <option value="HariIni">Hari Ini</option>
                <option value="7Hari">7 Hari Terakhir</option>
                <option value="30Hari">30 Hari Terakhir</option>
            </select>
        </div>

        {{-- TIMELINE --}}
        <div class="activity-timeline" id="activityTimeline">
            <div class="activity-loading">
                <span class="activity-spinner"></span>
                <p>Memuat riwayat aktivitas...</p>
            </div>
        </div>

        <div class="activity-card-footer">
            <span>
                <i class="bi bi-info-circle"></i>
                Data ditampilkan berdasarkan aktivitas terbaru.
            </span>
        </div>
    </section>
</div>

{{-- MODAL DETAIL --}}
<div
    class="activity-modal-overlay"
    id="detailModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTitle"
    aria-hidden="true"
>
    <div class="activity-modal">

        <div class="activity-modal-header">
            <div>
                <span class="activity-modal-eyebrow">INFORMASI AKTIVITAS</span>
                <h3 id="modalTitle">Detail Aktivitas</h3>
            </div>

            <button
                class="activity-modal-close"
                type="button"
                id="closeModal"
                aria-label="Tutup modal"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="activity-modal-body">
            <div class="activity-detail-row">
                <span>Aktivitas</span>
                <strong id="detailTitle">-</strong>
            </div>

            <div class="activity-detail-row">
                <span>Kategori</span>
                <strong id="detailCategory">-</strong>
            </div>

            <div class="activity-detail-row">
                <span>Deskripsi</span>
                <strong id="detailDescription">-</strong>
            </div>

            <div class="activity-detail-row">
                <span>Petugas</span>
                <strong id="detailActor">-</strong>
            </div>

            <div class="activity-detail-row">
                <span>Tanggal dan Waktu</span>
                <strong id="detailTime">-</strong>
            </div>

            <div class="activity-detail-row">
                <span>ID Aktivitas</span>
                <strong id="detailId">-</strong>
            </div>
        </div>

        <div class="activity-modal-footer">
            <button type="button" id="cancelModal">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- TOAST --}}
<div class="activity-toast" id="activityToast" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill"></i>
    <span id="toastMessage">Berhasil</span>
</div>
@endsection

@push('styles')
<style>
    /* =========================================
       KOSHAVEN - PETUGAS ACTIVITY
    ========================================= */

    .activity-page {
        --activity-primary: #203d38;
        --activity-secondary: #31574f;
        --activity-gold: #b99a5d;
        --activity-gold-light: #d2b77e;
        --activity-bg: #f8f7f2;
        --activity-white: #ffffff;
        --activity-text: #263b35;
        --activity-muted: #7c8780;
        --activity-border: #e9e6dc;

        width: 100%;
        min-width: 0;
        color: var(--activity-text);
    }

    .activity-page *,
    .activity-modal-overlay *,
    .activity-toast * {
        box-sizing: border-box;
    }

    /* INTRO */

    .activity-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 27px 29px;
        margin-bottom: 25px;
        background: linear-gradient(115deg, #203d38, #31574f);
        border-radius: 15px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .activity-intro::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 50%;
        right: 65px;
        top: -135px;
        pointer-events: none;
    }

    .activity-eyebrow {
        display: block;
        color: #d2b77e;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.8px;
        margin-bottom: 10px;
    }

    .activity-intro h2 {
        color: #fff;
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 8px;
        line-height: 1.4;
    }

    .activity-intro p {
        color: rgba(255,255,255,.72);
        font-size: 12px;
        line-height: 1.8;
        max-width: 560px;
        margin: 0;
    }

    .activity-intro-icon {
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        color: #d2b77e;
        background: rgba(255,255,255,.09);
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 17px;
        font-size: 28px;
        position: relative;
        z-index: 1;
    }

    /* STATISTICS */

    .activity-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .activity-stat-card {
        min-width: 0;
        padding: 20px;
        background: var(--activity-white);
        border: 1px solid var(--activity-border);
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(32,61,56,.035);
        transition: transform .2s, box-shadow .2s;
    }

    .activity-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(32,61,56,.07);
    }

    .activity-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .activity-stat-top > span {
        color: var(--activity-muted);
        font-size: 11px;
        font-weight: 600;
        line-height: 1.5;
    }

    .activity-stat-icon {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 17px;
    }

    .activity-stat-icon.total {
        color: #a5854d;
        background: #f5efe2;
    }

    .activity-stat-icon.today {
        color: #a37c36;
        background: #faf2df;
    }

    .activity-stat-icon.payment {
        color: #3f7961;
        background: #eaf3ed;
    }

    .activity-stat-icon.other {
        color: #637b70;
        background: #edf1ed;
    }

    .activity-stat-card h3 {
        color: var(--activity-primary);
        font-size: 27px;
        font-weight: 700;
        line-height: 1.2;
        margin: 0;
    }

    .activity-stat-card p {
        color: var(--activity-muted);
        font-size: 10px;
        margin: 8px 0 0;
        line-height: 1.5;
    }

    /* CONTENT CARD */

    .activity-card {
        background: var(--activity-white);
        border: 1px solid var(--activity-border);
        border-radius: 13px;
        box-shadow: 0 4px 18px rgba(32,61,56,.035);
        overflow: hidden;
    }

    .activity-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 23px 25px;
        border-bottom: 1px solid var(--activity-border);
    }

    .activity-card-heading h3 {
        color: var(--activity-primary);
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .activity-card-heading p {
        color: var(--activity-muted);
        font-size: 11px;
        margin: 6px 0 0;
        line-height: 1.6;
    }

    .activity-record-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        border-radius: 30px;
        background: #f5f0e5;
        border: 1px solid #eee4d1;
        color: #987b48;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* FILTERS */

    .activity-filters {
        display: flex;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
        padding: 19px 24px;
        border-bottom: 1px solid var(--activity-border);
    }

    .activity-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .activity-search i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #929b94;
        font-size: 14px;
        pointer-events: none;
    }

    .activity-search input,
    .activity-filter-select {
        width: 100%;
        height: 42px;
        outline: none;
        border: 1px solid #e7e8e1;
        border-radius: 8px;
        background: #fbfbf8;
        color: var(--activity-text);
        font-family: inherit;
        font-size: 11px;
        transition: border-color .2s, box-shadow .2s;
    }

    .activity-search input {
        padding: 0 13px 0 39px;
    }

    .activity-search input::placeholder {
        color: #a0a79f;
    }

    .activity-filter-select {
        width: 175px;
        padding: 0 12px;
        cursor: pointer;
    }

    .activity-filter-select option {
        background: #fff;
        color: var(--activity-text);
    }

    .activity-search input:focus,
    .activity-filter-select:focus {
        border-color: var(--activity-gold);
        box-shadow: 0 0 0 3px rgba(185,154,93,.12);
    }

    /* TIMELINE */

    .activity-timeline {
        padding: 27px 28px;
        min-height: 230px;
    }

    .activity-timeline-group {
        margin-bottom: 30px;
    }

    .activity-timeline-group:last-child {
        margin-bottom: 0;
    }

    .activity-timeline-date {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 21px;
        color: #9b804c;
        font-size: 11px;
        font-weight: 700;
    }

    .activity-timeline-date::after {
        content: "";
        height: 1px;
        flex: 1;
        background: #eee9de;
    }

    .activity-item {
        display: flex;
        gap: 16px;
        position: relative;
        padding-bottom: 27px;
    }

    .activity-item:last-child {
        padding-bottom: 0;
    }

    .activity-item:not(:last-child)::before {
        content: "";
        position: absolute;
        top: 42px;
        bottom: 0;
        left: 19px;
        width: 1px;
        background: #e9e9e2;
    }

    .activity-item-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        position: relative;
        z-index: 1;
        border-radius: 50%;
        border: 1px solid transparent;
        font-size: 16px;
    }

    .activity-item-icon.payment {
        color: #438066;
        background: #eaf3ed;
        border-color: #dcebe0;
    }

    .activity-item-icon.tenant {
        color: #557b9d;
        background: #edf3f8;
        border-color: #e0eaf2;
    }

    .activity-item-icon.room {
        color: #a17e3c;
        background: #faf3e3;
        border-color: #f0e6ce;
    }

    .activity-item-icon.system {
        color: #718477;
        background: #eef2ed;
        border-color: #e3eae2;
    }

    .activity-item-content {
        flex: 1;
        min-width: 0;
        padding-top: 2px;
    }

    .activity-item-title-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
    }

    .activity-item-title {
        color: var(--activity-primary);
        font-size: 12px;
        font-weight: 700;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .activity-item-time {
        color: #929b94;
        font-size: 10px;
        white-space: nowrap;
        padding-top: 3px;
    }

    .activity-item-description {
        color: var(--activity-muted);
        font-size: 11px;
        line-height: 1.8;
        margin-top: 5px;
        overflow-wrap: anywhere;
    }

    .activity-item-meta {
        display: flex;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .activity-category-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        background: #f5f1e7;
        border: 1px solid #eee6d6;
        color: #987c4c;
        font-size: 9px;
        font-weight: 700;
    }

    .activity-detail-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none;
        padding: 5px 2px;
        background: transparent;
        color: #55776a;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: color .2s;
    }

    .activity-detail-link:hover {
        color: var(--activity-gold);
        text-decoration: underline;
    }

    /* EMPTY STATE */

    .activity-empty-state {
        text-align: center;
        padding: 55px 15px;
        color: var(--activity-muted);
    }

    .activity-empty-state > i {
        display: block;
        font-size: 37px;
        color: #b3b9b1;
        margin-bottom: 14px;
    }

    .activity-empty-state strong {
        display: block;
        color: var(--activity-primary);
        font-size: 13px;
        margin-bottom: 7px;
    }

    .activity-empty-state p {
        color: var(--activity-muted);
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    .activity-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 12px;
        padding: 45px 15px;
        color: var(--activity-muted);
        font-size: 11px;
    }

    .activity-spinner {
        width: 27px;
        height: 27px;
        border: 3px solid #e8e8df;
        border-top-color: var(--activity-gold);
        border-radius: 50%;
        animation: activitySpin .8s linear infinite;
    }

    @keyframes activitySpin {
        to { transform: rotate(360deg); }
    }

    .activity-card-footer {
        padding: 14px 25px;
        border-top: 1px solid var(--activity-border);
        background: #fcfcf9;
    }

    .activity-card-footer span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #8b958d;
        font-size: 10px;
    }

    .activity-card-footer i {
        color: var(--activity-gold);
    }

    /* MODAL */

    .activity-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow-y: auto;
        background: rgba(16,32,27,.58);
        backdrop-filter: blur(4px);
    }

    .activity-modal-overlay.show {
        display: flex;
    }

    .activity-modal {
        width: 100%;
        max-width: 510px;
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        background: #fff;
        border: 1px solid #e9e5da;
        border-radius: 14px;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
        animation: activityModalIn .2s ease;
    }

    @keyframes activityModalIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .activity-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid var(--activity-border);
    }

    .activity-modal-eyebrow {
        display: block;
        color: var(--activity-gold);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.4px;
        margin-bottom: 5px;
    }

    .activity-modal-header h3 {
        color: var(--activity-primary);
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }

    .activity-modal-close {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border: 1px solid #e9e8e0;
        border-radius: 8px;
        background: #fafaf7;
        color: #7f8981;
        font-size: 14px;
        cursor: pointer;
        transition: .2s;
    }

    .activity-modal-close:hover {
        color: #b45d55;
        background: #fff5f3;
        border-color: #f0d8d4;
    }

    .activity-modal-body {
        padding: 20px 24px;
    }

    .activity-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        padding: 13px 0;
        border-bottom: 1px solid #f0efe9;
        font-size: 11px;
    }

    .activity-detail-row:first-child {
        padding-top: 0;
    }

    .activity-detail-row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .activity-detail-row span {
        flex-shrink: 0;
        color: #8b958d;
    }

    .activity-detail-row strong {
        max-width: 65%;
        color: var(--activity-primary);
        font-weight: 600;
        line-height: 1.7;
        text-align: right;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .activity-modal-footer {
        display: flex;
        justify-content: flex-end;
        padding: 15px 23px;
        border-top: 1px solid var(--activity-border);
        background: #fcfcf9;
    }

    .activity-modal-footer button {
        padding: 10px 20px;
        border: 1px solid var(--activity-primary);
        border-radius: 8px;
        background: var(--activity-primary);
        color: #fff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .activity-modal-footer button:hover {
        background: var(--activity-secondary);
    }

    /* TOAST */

    .activity-toast {
        position: fixed;
        right: 25px;
        bottom: 25px;
        z-index: 3000;
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: calc(100% - 40px);
        padding: 13px 17px;
        border: 1px solid #e4e8df;
        border-radius: 9px;
        background: #fff;
        color: var(--activity-primary);
        font-size: 11px;
        box-shadow: 0 8px 25px rgba(32,61,56,.13);
        opacity: 0;
        pointer-events: none;
        transform: translateY(10px);
        transition: .25s;
    }

    .activity-toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .activity-toast i {
        color: #4b8a68;
        font-size: 16px;
    }

    /* RESPONSIVE */

    @media (max-width: 1200px) {
        .activity-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .activity-intro {
            padding: 24px;
        }

        .activity-filters {
            gap: 9px;
        }

        .activity-search {
            min-width: 100%;
        }

        .activity-filter-select {
            flex: 1;
            width: auto;
        }
    }

    @media (max-width: 768px) {
        .activity-intro h2 {
            font-size: 19px;
        }

        .activity-intro p {
            font-size: 11px;
        }

        .activity-intro-icon {
            width: 55px;
            height: 55px;
            font-size: 23px;
        }

        .activity-timeline {
            padding: 23px 20px;
        }
    }

    @media (max-width: 520px) {
        .activity-intro {
            padding: 20px 18px;
            margin-bottom: 17px;
            border-radius: 12px;
        }

        .activity-intro h2 {
            font-size: 16px;
        }

        .activity-intro p {
            font-size: 10px;
            line-height: 1.7;
        }

        .activity-eyebrow {
            font-size: 8px;
        }

        .activity-intro-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            font-size: 19px;
        }

        .activity-stats {
            gap: 10px;
            margin-bottom: 18px;
        }

        .activity-stat-card {
            padding: 14px;
            border-radius: 10px;
        }

        .activity-stat-top {
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .activity-stat-top > span {
            font-size: 9px;
        }

        .activity-stat-icon {
            width: 31px;
            height: 31px;
            border-radius: 8px;
            font-size: 14px;
        }

        .activity-stat-card h3 {
            font-size: 22px;
        }

        .activity-stat-card p {
            font-size: 9px;
        }

        .activity-card-heading {
            align-items: flex-start;
            padding: 17px 15px;
        }

        .activity-card-heading h3 {
            font-size: 12px;
        }

        .activity-card-heading p {
            font-size: 9px;
        }

        .activity-record-count {
            padding: 6px 9px;
            font-size: 9px;
        }

        .activity-filters {
            padding: 14px;
        }

        .activity-search,
        .activity-filter-select {
            width: 100%;
            min-width: 100%;
            flex: 1 1 100%;
        }

        .activity-timeline {
            padding: 21px 15px;
        }

        .activity-item {
            gap: 11px;
            padding-bottom: 23px;
        }

        .activity-item-icon {
            width: 34px;
            height: 34px;
            font-size: 13px;
        }

        .activity-item:not(:last-child)::before {
            left: 16px;
            top: 37px;
        }

        .activity-item-title-row {
            flex-direction: column;
            gap: 3px;
        }

        .activity-item-title {
            font-size: 11px;
        }

        .activity-item-time {
            font-size: 9px;
            white-space: normal;
        }

        .activity-item-description {
            font-size: 10px;
        }

        .activity-card-footer {
            padding: 13px 15px;
        }

        .activity-card-footer span {
            font-size: 9px;
            line-height: 1.5;
        }

        .activity-modal-overlay {
            padding: 12px;
        }

        .activity-modal-header,
        .activity-modal-body,
        .activity-modal-footer {
            padding-left: 16px;
            padding-right: 16px;
        }

        .activity-detail-row {
            font-size: 10px;
            gap: 10px;
        }

        .activity-toast {
            right: 12px;
            bottom: 12px;
        }
    }

    @media (max-width: 360px) {
        .activity-intro {
            gap: 10px;
        }

        .activity-intro-icon {
            width: 38px;
            height: 38px;
            font-size: 17px;
        }

        .activity-stats {
            gap: 8px;
        }

        .activity-stat-card {
            padding: 11px;
        }

        .activity-stat-card h3 {
            font-size: 20px;
        }

        .activity-card-heading {
            flex-direction: column;
        }

        .activity-record-count {
            align-self: flex-start;
        }

        .activity-timeline {
            padding-left: 12px;
            padding-right: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .activity-page *,
        .activity-modal-overlay *,
        .activity-toast {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
(() => {
    'use strict';

    /* =========================================
       ELEMENT
    ========================================= */

    const $ = (selector) => document.querySelector(selector);

    const timeline = $('#activityTimeline');
    const searchInput = $('#searchInput');
    const categoryFilter = $('#categoryFilter');
    const dateFilter = $('#dateFilter');
    const detailModal = $('#detailModal');

    if (
        !timeline ||
        !searchInput ||
        !categoryFilter ||
        !dateFilter ||
        !detailModal
    ) {
        return;
    }

    /* =========================================
       DATA DARI CONTROLLER
    ========================================= */

    const rawActivities = @json($activities ?? []);

    const activities = Array.isArray(rawActivities)
        ? rawActivities
            .filter((item) => {
                return item &&
                    typeof item === 'object' &&
                    item.id !== undefined &&
                    item.id !== null &&
                    typeof item.title === 'string' &&
                    typeof item.category === 'string';
            })
            .map((item) => ({
                id: String(item.id),
                title: String(item.title || ''),
                description: String(item.description || ''),
                category: String(item.category || ''),
                actor: String(item.actor || 'Petugas Kos'),
                date: item.date || null
            }))
        : [];

    /* =========================================
       HELPER
    ========================================= */

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function validDate(value) {
        if (!value) return null;

        const date = new Date(value);

        return Number.isNaN(date.getTime()) ? null : date;
    }

    function getJakartaDateKey(date) {
        if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
            return 'unknown';
        }

        const parts = new Intl.DateTimeFormat('en-CA', {
            timeZone: 'Asia/Jakarta',
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        }).formatToParts(date);

        const values = {};

        parts.forEach((part) => {
            if (part.type !== 'literal') {
                values[part.type] = part.value;
            }
        });

        return `${values.year}-${values.month}-${values.day}`;
    }

    function getJakartaTodayStart() {
        const todayKey = getJakartaDateKey(new Date());
        const [year, month, day] = todayKey.split('-').map(Number);

        return new Date(Date.UTC(year, month - 1, day) - (7 * 60 * 60 * 1000));
    }

    function getJakartaDateFromKey(dateKey) {
        if (!dateKey || dateKey === 'unknown') return null;

        const [year, month, day] = dateKey.split('-').map(Number);

        if (
            !Number.isInteger(year) ||
            !Number.isInteger(month) ||
            !Number.isInteger(day)
        ) {
            return null;
        }

        return new Date(Date.UTC(year, month - 1, day, 12));
    }

    function formatDate(value) {
        const date = value instanceof Date ? value : validDate(value);

        if (!date) return 'Tanggal tidak tersedia';

        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(date);
    }

    function formatTime(value) {
        const date = validDate(value);

        if (!date) return '-';

        return new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
            timeZone: 'Asia/Jakarta'
        }).format(date) + ' WIB';
    }

    function formatFullDate(value) {
        const date = validDate(value);

        if (!date) return 'Tanggal tidak tersedia';

        return new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        }).format(date);
    }

    function isSameDay(dateA, dateB) {
        if (!dateA || !dateB) return false;

        return getJakartaDateKey(dateA) === getJakartaDateKey(dateB);
    }

    function getCategoryIcon(category) {
        const icons = {
            Pembayaran: 'bi-wallet2',
            Penghuni: 'bi-people',
            Kamar: 'bi-door-closed',
            Sistem: 'bi-gear'
        };

        return icons[category] || 'bi-activity';
    }

    function getCategoryClass(category) {
        const classes = {
            Pembayaran: 'payment',
            Penghuni: 'tenant',
            Kamar: 'room',
            Sistem: 'system'
        };

        return classes[category] || 'system';
    }

    /* =========================================
       STATISTIK
    ========================================= */

    function renderStats() {
        const today = new Date();

        const todayCount = activities.filter((item) => {
            const date = validDate(item.date);
            return date && isSameDay(date, today);
        }).length;

        const paymentCount = activities.filter((item) => {
            return item.category.toLowerCase() === 'pembayaran';
        }).length;

        const otherCount = activities.length - paymentCount;

        $('#totalActivities').textContent = activities.length;
        $('#todayActivities').textContent = todayCount;
        $('#paymentActivities').textContent = paymentCount;
        $('#otherActivities').textContent = Math.max(0, otherCount);
    }

    /* =========================================
       FILTER AKTIVITAS
    ========================================= */

    function getFilteredActivities() {
        const keyword = searchInput.value.trim().toLowerCase();
        const category = categoryFilter.value;
        const dateRange = dateFilter.value;

        const today = new Date();
        const todayStart = getJakartaTodayStart();

        return activities
            .filter((item) => {
                const searchable = [
                    item.title,
                    item.description,
                    item.actor,
                    item.category,
                    item.id
                ].join(' ').toLowerCase();

                const matchesSearch = searchable.includes(keyword);

                const matchesCategory =
                    category === 'Semua' ||
                    item.category === category;

                const date = validDate(item.date);

                let matchesDate = true;

                if (!date) {
                    matchesDate = dateRange === 'Semua';
                } else if (dateRange === 'HariIni') {
                    matchesDate = isSameDay(date, today);
                } else if (
                    dateRange === '7Hari' ||
                    dateRange === '30Hari'
                ) {
                    const days = dateRange === '7Hari' ? 7 : 30;

                    const start = new Date(todayStart);
                    start.setUTCDate(start.getUTCDate() - (days - 1));

                    matchesDate =
                        date >= start &&
                        date <= today;
                }

                return matchesSearch &&
                    matchesCategory &&
                    matchesDate;
            })
            .sort((a, b) => {
                const dateA = validDate(a.date)?.getTime() ?? 0;
                const dateB = validDate(b.date)?.getTime() ?? 0;

                return dateB - dateA;
            });
    }

    /* =========================================
       RENDER TIMELINE
    ========================================= */

    function renderEmptyState() {
        timeline.innerHTML = `
            <div class="activity-empty-state">
                <i class="bi bi-journal-x"></i>
                <strong>Tidak ada aktivitas ditemukan.</strong>
                <p>
                    Coba ubah kata kunci atau filter pencarian.
                    Aktivitas akan muncul ketika terdapat catatan kegiatan
                    yang tersimpan di sistem.
                </p>
            </div>
        `;
    }

    function renderActivities() {
        const filtered = getFilteredActivities();

        $('#recordCount').textContent = `${filtered.length} Aktivitas`;

        if (filtered.length === 0) {
            renderEmptyState();
            return;
        }

        const groups = new Map();

        filtered.forEach((activity) => {
            const date = validDate(activity.date);

            const key = date
                ? getJakartaDateKey(date)
                : 'unknown';

            if (!groups.has(key)) {
                groups.set(key, []);
            }

            groups.get(key).push(activity);
        });

        const groupHTML = [...groups.entries()].map(([dateKey, items]) => {
            const localDate = getJakartaDateFromKey(dateKey);

            const dateLabel = dateKey === 'unknown'
                ? 'Tanggal tidak tersedia'
                : formatDate(localDate);

            const itemsHTML = items.map((activity) => {
                const categoryClass = getCategoryClass(activity.category);
                const categoryIcon = getCategoryIcon(activity.category);

                return `
                    <article class="activity-item">
                        <div class="activity-item-icon ${categoryClass}">
                            <i class="bi ${categoryIcon}"></i>
                        </div>

                        <div class="activity-item-content">
                            <div class="activity-item-title-row">
                                <div class="activity-item-title">
                                    ${escapeHTML(activity.title)}
                                </div>

                                <div class="activity-item-time">
                                    ${escapeHTML(formatTime(activity.date))}
                                </div>
                            </div>

                            <div class="activity-item-description">
                                ${escapeHTML(
                                    activity.description || 'Tidak ada deskripsi.'
                                )}
                            </div>

                            <div class="activity-item-meta">
                                <span class="activity-category-badge">
                                    ${escapeHTML(activity.category)}
                                </span>

                                <button
                                    class="activity-detail-link"
                                    type="button"
                                    data-action="detail"
                                    data-id="${escapeHTML(activity.id)}"
                                >
                                    Lihat detail
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                `;
            }).join('');

            return `
                <section class="activity-timeline-group">
                    <div class="activity-timeline-date">
                        ${escapeHTML(dateLabel)}
                    </div>

                    ${itemsHTML}
                </section>
            `;
        }).join('');

        timeline.innerHTML = groupHTML;
    }

    function renderAll() {
        renderStats();
        renderActivities();
    }

    /* =========================================
       MODAL DETAIL
    ========================================= */

    let previousFocus = null;

    function openDetail(id) {
        const activity = activities.find((item) => item.id === String(id));

        if (!activity) {
            showToast('Aktivitas tidak ditemukan.');
            return;
        }

        previousFocus = document.activeElement;

        $('#detailTitle').textContent = activity.title || '-';
        $('#detailCategory').textContent = activity.category || '-';
        $('#detailDescription').textContent =
            activity.description || 'Tidak ada deskripsi.';
        $('#detailActor').textContent = activity.actor || 'Petugas Kos';

        const date = validDate(activity.date);

        $('#detailTime').textContent = date
            ? `${formatFullDate(date)} • ${formatTime(date)}`
            : 'Tanggal tidak tersedia';

        $('#detailId').textContent = activity.id || '-';

        detailModal.classList.add('show');
        detailModal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

        $('#closeModal').focus();
    }

    function closeDetail() {
        if (!detailModal.classList.contains('show')) return;

        detailModal.classList.remove('show');
        detailModal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    }

    /* =========================================
       TOAST
    ========================================= */

    let toastTimeout = null;

    function showToast(message) {
        const toast = $('#activityToast');

        if (!toast) return;

        $('#toastMessage').textContent = message;
        toast.classList.add('show');

        if (toastTimeout) {
            clearTimeout(toastTimeout);
        }

        toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 2800);
    }

    /* =========================================
       EVENT FILTER
    ========================================= */

    timeline.addEventListener('click', (event) => {
        const button = event.target.closest('[data-action="detail"]');

        if (!button) return;

        openDetail(button.dataset.id);
    });

    searchInput.addEventListener('input', renderActivities);
    categoryFilter.addEventListener('change', renderActivities);
    dateFilter.addEventListener('change', renderActivities);

    /* =========================================
       EVENT MODAL
    ========================================= */

    $('#closeModal').addEventListener('click', closeDetail);
    $('#cancelModal').addEventListener('click', closeDetail);

    detailModal.addEventListener('click', (event) => {
        if (event.target === detailModal) {
            closeDetail();
        }
    });

    /* =========================================
       KEYBOARD ACCESSIBILITY
    ========================================= */

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDetail();
        }

        if (
            event.key === 'Tab' &&
            detailModal.classList.contains('show')
        ) {
            const focusable = detailModal.querySelectorAll(
                'button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled])'
            );

            if (!focusable.length) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (
                !event.shiftKey &&
                document.activeElement === last
            ) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    /* =========================================
       INITIAL RENDER
    ========================================= */

    renderAll();

})();
</script>
@endpush
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
