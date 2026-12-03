<<<<<<< HEAD
@extends('petugas.partials.layout')
@section('title', 'Kamar, Kebersihan & Dapur')
@section('page-title', 'Kamar, Kebersihan & Dapur Bersama')
@section('page-subtitle', 'Kelola kondisi kamar, check-in pelunasan DP, kebersihan, dan pengecekan Gas & Dapur')

@section('content')
    <!-- MONITORING DAPUR & GAS (#12) -->
    <section class="panel" id="dapur-gas">
        <div class="panel-head">
            <h3><i class="bi bi-fire"></i> Peninjauan Dapur Bersama, Kompor &amp; Gas</h3>
            @if($dapurTerbaru)
                <span class="badge {{ $dapurTerbaru->perlu_tindakan ? 'badge-red' : 'badge-green' }}">
                    Gas: {{ ucfirst($dapurTerbaru->status_gas) }} · Kebersihan: {{ ucfirst(str_replace('_', ' ', $dapurTerbaru->status_kebersihan)) }}
                </span>
            @endif
        </div>

        <form action="{{ route('petugas.dapur.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Area Dapur *</label>
                    <input type="text" name="area" class="form-control" value="Dapur Bersama KosHaven" required>
                </div>
                <div class="form-group">
                    <label>Status Gas Elpiji *</label>
                    <select name="status_gas" class="form-control" required>
                        <option value="tersedia">Tersedia (Aman)</option>
                        <option value="menipis">Menipis (Perlu Siap Ganti)</option>
                        <option value="habis">Habis (Segera Isi Ulang)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kondisi Kompor &amp; Selang *</label>
                    <select name="status_kompor" class="form-control" required>
                        <option value="baik">Baik &amp; Aman</option>
                        <option value="perlu_dibersihkan">Perlu Dibersihkan</option>
                        <option value="perlu_perbaikan">Perlu Perbaikan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kebersihan Area Dapur *</label>
                    <select name="status_kebersihan" class="form-control" required>
                        <option value="bersih">Bersih</option>
                        <option value="cukup">Cukup Bersih</option>
                        <option value="perlu_dibersihkan">Perlu Dibersihkan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Stok Galon / Air Minum</label>
                    <input type="number" name="stok_galon" class="form-control" min="0" max="50" value="2">
                </div>
                <div class="form-group">
                    <label>Biaya Isi Gas / Perlengkapan (Opsional, Rp)</label>
                    <input type="number" name="biaya_isi_gas" class="form-control" min="0" placeholder="0">
                </div>
            </div>
            <div class="form-group">
                <label>Catatan Inspeksi Dapur / Gas</label>
                <input type="text" name="catatan" class="form-control" placeholder="Contoh: Tabung gas baru diganti dan kompor sudah dibersihkan">
            </div>
            <button type="submit" class="btn btn-gold"><i class="bi bi-check2-circle"></i> Simpan Laporan Dapur &amp; Gas</button>
        </form>

        @if($riwayatDapur->isNotEmpty())
            <div class="table-wrap" style="margin-top:16px;">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Area</th>
                            <th>Gas</th>
                            <th>Kompor</th>
                            <th>Kebersihan</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayatDapur as $log)
                            <tr>
                                <td>{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $log->area }}</td>
                                <td><span class="badge {{ $log->status_gas === 'tersedia' ? 'badge-green' : ($log->status_gas === 'menipis' ? 'badge-yellow' : 'badge-red') }}">{{ ucfirst($log->status_gas) }}</span></td>
                                <td>{{ ucfirst(str_replace('_', ' ', $log->status_kompor)) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $log->status_kebersihan)) }}</td>
                                <td>{{ $log->catatan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- DAFTAR KAMAR & CHECK-IN / KEBERSIHAN -->
    <section class="panel">
        <div class="panel-head">
            <h3><i class="bi bi-door-open"></i> Daftar Kamar &amp; Kebersihan</h3>
        </div>
        <div class="table-wrap">
            <table>
=======

@extends('layouts.petugas')

@section('page-title', 'Data Kamar')
@section('page-subtitle', 'Pantau kondisi dan ketersediaan kamar kos.')

@php
    $statusLabel = [
        'tersedia' => 'Kosong',
        'terisi' => 'Terisi',
        'maintenance' => 'Maintenance',
        'booked_dp' => 'Booked (DP)',
    ];

    $statusClass = [
        'tersedia' => 'empty',
        'terisi' => 'occupied',
        'maintenance' => 'maintenance',
        'booked_dp' => 'booked',
    ];

    $daftarKamar = $kamars->map(function ($kamar) use ($statusLabel) {
        $kontrakAktif = $kamar->contracts
            ->whereIn('status', ['aktif', 'berjalan'])
            ->sortByDesc('id')
            ->first();

        $bookingAktif = $kamar->bookings->first();
        $penghuni = $kontrakAktif?->user ?? $bookingAktif?->user;

        $fasilitas = $kamar->facilities->pluck('nama')->filter()->values();

        if ($fasilitas->isEmpty()) {
            $fasilitas = collect($kamar->fasilitas ?? []);
        }

        return [
            'id' => $kamar->id,
            'nomor' => $kamar->nomor_kamar,
            'lantai' => $kamar->lantai,
            'tipe' => ucfirst($kamar->tipe),
            'penghuni' => $penghuni?->name ?? '-',
            'status' => $kamar->status,
            'status_label' => $statusLabel[$kamar->status] ?? ucfirst($kamar->status),
            'harga' => $kamar->harga,
            'kapasitas' => $kamar->kapasitas,
            'jumlah_penghuni' => $kamar->jumlah_penghuni,
            'kamar_mandi' => $kamar->jenis_kamar_mandi === 'dalam_kamar'
                ? 'Dalam Kamar'
                : 'Bersama',
            'fasilitas' => $fasilitas->implode(', ') ?: '-',
            'deskripsi' => $kamar->deskripsi ?: '-',
            'bisa_diubah' => in_array($kamar->status, ['tersedia', 'maintenance']),
        ];
    })->values();
@endphp

@section('content')
<div class="kamar-page">

    {{-- STATISTIK --}}
    <section class="kamar-stats">

        <article class="kamar-stat-card">
            <div class="kamar-stat-top">
                <div>
                    <span class="kamar-stat-label">Total Kamar</span>
                    <h3 class="kamar-stat-number">{{ $totalKamar }}</h3>
                </div>

                <div class="kamar-stat-icon icon-green">
                    <i class="bi bi-door-closed"></i>
                </div>
            </div>

            <div class="kamar-stat-footer">
                <span>Seluruh unit kamar kos</span>
            </div>
        </article>

        <article class="kamar-stat-card">
            <div class="kamar-stat-top">
                <div>
                    <span class="kamar-stat-label">Kamar Terisi</span>
                    <h3 class="kamar-stat-number">{{ $totalTerisi }}</h3>
                </div>

                <div class="kamar-stat-icon icon-blue">
                    <i class="bi bi-house-check"></i>
                </div>
            </div>

            <div class="kamar-stat-footer">
                <span>Sedang ditempati penghuni</span>
            </div>
        </article>

        <article class="kamar-stat-card">
            <div class="kamar-stat-top">
                <div>
                    <span class="kamar-stat-label">Kamar Kosong</span>
                    <h3 class="kamar-stat-number">{{ $totalKosong }}</h3>
                </div>

                <div class="kamar-stat-icon icon-gold">
                    <i class="bi bi-house"></i>
                </div>
            </div>

            <div class="kamar-stat-footer">
                <span>Siap untuk ditempati</span>
            </div>
        </article>

        <article class="kamar-stat-card">
            <div class="kamar-stat-top">
                <div>
                    <span class="kamar-stat-label">Maintenance</span>
                    <h3 class="kamar-stat-number">{{ $totalMaintenance }}</h3>
                </div>

                <div class="kamar-stat-icon icon-red">
                    <i class="bi bi-tools"></i>
                </div>
            </div>

            <div class="kamar-stat-footer">
                <span>Dalam proses perawatan</span>
            </div>
        </article>

    </section>

    {{-- DAFTAR KAMAR --}}
    <section class="kamar-content-card">

        <div class="kamar-card-heading">
            <div class="kamar-heading-icon">
                <i class="bi bi-buildings"></i>
            </div>

            <div>
                <h3>Daftar Kamar Kos</h3>
                <p>Informasi kamar dan kondisi terkini seluruh unit KosHaven.</p>
            </div>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <div class="kamar-filter-area">

            <div class="kamar-search">
                <i class="bi bi-search"></i>

                <input
                    type="search"
                    id="searchInput"
                    placeholder="Cari nomor kamar atau nama penghuni..."
                    maxlength="100"
                    aria-label="Cari kamar"
                >
            </div>

            <select
                id="statusFilter"
                class="kamar-filter-select"
                aria-label="Filter status"
            >
                <option value="all">Semua Status</option>
                <option value="terisi">Terisi</option>
                <option value="tersedia">Kosong</option>
                <option value="maintenance">Maintenance</option>
                <option value="booked_dp">Booked (DP)</option>
            </select>

            <select
                id="floorFilter"
                class="kamar-filter-select"
                aria-label="Filter lantai"
            >
                <option value="all">Semua Lantai</option>

                @foreach($kamars->pluck('lantai')->unique()->sort() as $lantai)
                    <option value="{{ $lantai }}">
                        Lantai {{ $lantai }}
                    </option>
                @endforeach
            </select>

        </div>

        {{-- TABEL KAMAR --}}
        <div class="kamar-table-wrap">

            <table class="kamar-table">
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                <thead>
                    <tr>
                        <th>Kamar</th>
                        <th>Status</th>
                        <th>Penghuni / DP</th>
                        <th>Kebersihan &amp; Status Kamar</th>
                        <th>Pelunasan DP</th>
                    </tr>
                </thead>
<<<<<<< HEAD
                <tbody>
                    @foreach($kamars as $kamar)
                        @php $activeBooking = $kamar->bookings->first(); @endphp
                        <tr>
                            <td><strong>Kamar {{ $kamar->nomor_kamar }}</strong><br><small style="color:var(--muted);">Lt {{ $kamar->lantai ?? 1 }} · {{ ucfirst($kamar->tipe) }} · Rp{{ number_format($kamar->harga, 0, ',', '.') }}</small></td>
                            <td>
                                <span class="badge {{ $kamar->status === 'tersedia' ? 'badge-green' : ($kamar->status === 'booked_dp' ? 'badge-yellow' : ($kamar->status === 'maintenance' ? 'badge-blue' : 'badge-red')) }}">
                                    {{ $kamar->status === 'booked_dp' ? 'Booked (DP)' : ucfirst($kamar->status) }}
                                </span>
                            </td>
                            <td>
                                @if($activeBooking)
                                    <strong>{{ $activeBooking->user?->name ?? '-' }}</strong><br>
                                    <small style="color:var(--muted);">Tgl Masuk: {{ $activeBooking->tanggal_masuk?->format('d/m/Y') ?? '-' }}</small>
                                @else
                                    <span style="color:var(--muted);">-</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('petugas.kamar.status', $kamar) }}" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-control" style="width:auto;padding:6px 8px;font-size:12px;">
                                        <option value="tersedia" {{ $kamar->status === 'tersedia' ? 'selected' : '' }}>Tersedia / Bersih</option>
                                        <option value="terisi" {{ $kamar->status === 'terisi' ? 'selected' : '' }}>Terisi</option>
                                        <option value="maintenance" {{ $kamar->status === 'maintenance' ? 'selected' : '' }}>Perbaikan / Pembersihan</option>
                                    </select>
                                    <input type="text" name="catatan_kebersihan" class="form-control" style="width:160px;padding:6px 8px;font-size:12px;" placeholder="Catatan kebersihan...">
                                    <button type="submit" class="btn btn-outline" style="padding:6px 10px;font-size:11.5px;">Simpan</button>
                                </form>
                            </td>
                            <td>
                                @if($kamar->status === 'booked_dp')
                                    <form action="{{ route('petugas.kamar.pelunasan-checkin', $kamar) }}" method="POST" style="display:flex;gap:6px;align-items:center;">
                                        @csrf
                                        <select name="metode_pembayaran" class="form-control" style="width:auto;padding:6px 8px;font-size:12px;">
                                            <option value="tunai">Tunai</option>
                                            <option value="transfer">Transfer</option>
                                            <option value="qris">QRIS</option>
                                        </select>
                                        <button type="submit" class="btn btn-green" style="padding:6px 10px;font-size:11.5px;">Lunasi &amp; Check-In</button>
                                    </form>
                                @else
                                    <span style="color:var(--muted);">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
=======

                <tbody id="roomTable">

                    @forelse($daftarKamar as $room)

                        <tr
                            data-id="{{ $room['id'] }}"
                            data-number="{{ $room['nomor'] }}"
                            data-floor="{{ $room['lantai'] }}"
                            data-type="{{ $room['tipe'] }}"
                            data-tenant="{{ $room['penghuni'] }}"
                            data-status="{{ $room['status'] }}"
                            data-status-label="{{ $room['status_label'] }}"
                            data-price="{{ $room['harga'] }}"
                            data-capacity="{{ $room['kapasitas'] }}"
                            data-occupants="{{ $room['jumlah_penghuni'] }}"
                            data-bathroom="{{ $room['kamar_mandi'] }}"
                            data-facilities="{{ $room['fasilitas'] }}"
                            data-description="{{ $room['deskripsi'] }}"
                            data-editable="{{ $room['bisa_diubah'] ? '1' : '0' }}"
                        >
                            <td>
                                <span class="kamar-room-number">
                                    {{ $room['nomor'] }}
                                </span>
                            </td>

                            <td>
                                Lantai {{ $room['lantai'] }}
                            </td>

                            <td>
                                {{ $room['tipe'] }}
                            </td>

                            <td>
                                <div class="kamar-tenant">
                                    <span class="kamar-tenant-icon">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    {{ $room['penghuni'] }}
                                </div>
                            </td>

                            <td>
                                <span class="kamar-status {{ $statusClass[$room['status']] ?? 'booked' }}">
                                    <span class="kamar-status-dot"></span>
                                    {{ $room['status_label'] }}
                                </span>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="kamar-detail-btn"
                                    onclick="showDetail({{ $room['id'] }})"
                                >
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </button>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="kamar-empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>Belum ada data kamar.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

            <div class="kamar-empty-state" id="emptyState" hidden>
                <i class="bi bi-search"></i>
                <p>Data kamar tidak ditemukan.</p>
                <span>Coba ubah kata kunci atau filter pencarian.</span>
            </div>

        </div>

        <div class="kamar-table-footer">
            <span id="resultCount">
                Menampilkan {{ $kamars->count() }} kamar
            </span>

            <span>
                <i class="bi bi-shield-check"></i>
                Data kamar KosHaven
            </span>
        </div>

    </section>

    {{-- MODAL DETAIL --}}
    <div
        class="kamar-modal"
        id="detailModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="detailModalTitle"
    >
        <div class="kamar-modal-box">

            <div class="kamar-modal-header">
                <div>
                    <span class="kamar-modal-eyebrow">INFORMASI UNIT</span>
                    <h3 id="detailModalTitle">Detail Kamar</h3>
                </div>

                <button
                    class="kamar-close-btn"
                    type="button"
                    onclick="closeModal('detailModal')"
                    aria-label="Tutup"
                >
                    &times;
                </button>
            </div>

            <div id="detailContent"></div>

            <div class="kamar-modal-actions">
                <button
                    class="kamar-secondary-btn"
                    type="button"
                    onclick="closeModal('detailModal')"
                >
                    Tutup
                </button>

                <button
                    class="kamar-primary-btn"
                    type="button"
                    id="detailUpdateBtn"
                >
                    <i class="bi bi-pencil-square"></i>
                    Perbarui Kondisi
                </button>
            </div>

        </div>
    </div>

    {{-- MODAL UPDATE KONDISI --}}
    <div
        class="kamar-modal"
        id="updateModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="updateModalTitle"
    >
        <div class="kamar-modal-box">

            <div class="kamar-modal-header">
                <div>
                    <span class="kamar-modal-eyebrow">PEMELIHARAAN UNIT</span>
                    <h3 id="updateModalTitle">Perbarui Kondisi</h3>
                </div>

                <button
                    class="kamar-close-btn"
                    type="button"
                    onclick="closeModal('updateModal')"
                    aria-label="Tutup"
                >
                    &times;
                </button>
            </div>

            <form id="updateForm">

                @csrf

                <input type="hidden" id="updateRoomId">

                <div class="kamar-form-group">
                    <label for="updateStatus">
                        Status Kondisi Kamar
                    </label>

                    <select id="updateStatus" required>
                        <option value="tersedia">Kosong</option>
                        <option value="maintenance">Maintenance</option>
                    </select>

                    <small>
                        Pilih kondisi terbaru kamar sesuai hasil pemeriksaan.
                    </small>
                </div>

                <div class="kamar-form-group">
                    <label for="updateNote">
                        Catatan Kondisi
                    </label>

                    <textarea
                        id="updateNote"
                        maxlength="250"
                        placeholder="Contoh: Lampu kamar perlu diganti..."
                    ></textarea>

                    <small>
                        Maksimal 250 karakter. Catatan dikirim bersama perubahan kondisi kamar.
                    </small>
                </div>

                <div class="kamar-modal-actions">

                    <button
                        type="button"
                        class="kamar-secondary-btn"
                        onclick="closeModal('updateModal')"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="kamar-primary-btn"
                        id="saveUpdateBtn"
                    >
                        <i class="bi bi-check2-circle"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

    {{-- TOAST NOTIFIKASI --}}
    <div
        class="kamar-toast"
        id="toast"
        role="status"
        aria-live="polite"
    ></div>

</div>
@endsection


{{-- =====================================================
     CSS DATA KAMAR PETUGAS
     PALET MENGIKUTI HOME.BLADE.PHP
===================================================== --}}
@push('styles')
<style>
.kamar-page {
    --pt-green: #24483D;
    --pt-green-dark: #18372E;
    --pt-green-soft: #527665;
    --pt-green-pale: #EAF1EB;
    --pt-cream: #F5F3EB;
    --pt-white: #FFFFFF;
    --pt-ink: #24332D;
    --pt-muted: #75817A;
    --pt-line: #E5E9E3;
    --pt-gold: #C69B62;
    --pt-shadow: 0 18px 50px rgba(28, 55, 44, .10);

    width: 100%;
    color: var(--pt-ink);
    font-family: 'DM Sans', sans-serif;
}

.kamar-page,
.kamar-page * {
    box-sizing: border-box;
}

/* =========================
   STATISTIK
========================= */

.kamar-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.kamar-stat-card {
    min-width: 0;
    padding: 22px;
    background: var(--pt-white);
    border: 1px solid var(--pt-line);
    border-radius: 22px;
    box-shadow: 0 8px 25px rgba(28, 55, 44, .045);
    transition: transform .2s ease, box-shadow .2s ease;
}

.kamar-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 30px rgba(28, 55, 44, .09);
}

.kamar-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.kamar-stat-label {
    display: block;
    color: var(--pt-muted);
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

.kamar-stat-number {
    margin: 0;
    color: var(--pt-green);
    font-family: 'Manrope', sans-serif;
    font-size: 30px;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.8px;
}

.kamar-stat-icon {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 15px;
    font-size: 19px;
}

.kamar-stat-icon.icon-green {
    color: var(--pt-green);
    background: var(--pt-green-pale);
}

.kamar-stat-icon.icon-blue {
    color: #5C8190;
    background: #EDF3F5;
}

.kamar-stat-icon.icon-gold {
    color: #A77D45;
    background: #F7F0E5;
}

.kamar-stat-icon.icon-red {
    color: #B66D66;
    background: #F8EEEE;
}

.kamar-stat-footer {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 16px;
    padding-top: 13px;
    border-top: 1px solid var(--pt-line);
    color: var(--pt-muted);
    font-size: 10px;
}

/* =========================
   KARTU DAFTAR KAMAR
========================= */

.kamar-content-card {
    overflow: hidden;
    background: var(--pt-white);
    border: 1px solid var(--pt-line);
    border-radius: 22px;
    box-shadow: 0 8px 28px rgba(28, 55, 44, .045);
}

.kamar-card-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 24px 26px;
    border-bottom: 1px solid var(--pt-line);
}

.kamar-heading-icon {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 15px;
    color: var(--pt-green);
    background: var(--pt-green-pale);
    font-size: 20px;
}

.kamar-card-heading h3 {
    margin: 0;
    color: var(--pt-green);
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 800;
}

.kamar-card-heading p {
    margin: 5px 0 0;
    color: var(--pt-muted);
    font-size: 11px;
    line-height: 1.6;
}

/* =========================
   SEARCH DAN FILTER
========================= */

.kamar-filter-area {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 11px;
    padding: 21px 25px;
}

.kamar-search {
    position: relative;
    flex: 1;
    min-width: 210px;
}

.kamar-search > i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--pt-muted);
    font-size: 14px;
    pointer-events: none;
}

.kamar-search input,
.kamar-filter-select,
.kamar-form-group select,
.kamar-form-group textarea {
    width: 100%;
    min-height: 43px;
    border: 1px solid var(--pt-line);
    border-radius: 12px;
    background: var(--pt-white);
    color: var(--pt-ink);
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.kamar-search input {
    padding: 11px 13px 11px 39px;
}

.kamar-search input::placeholder,
.kamar-form-group textarea::placeholder {
    color: #A0AAA2;
}

.kamar-filter-select {
    width: auto;
    min-width: 150px;
    padding: 10px 30px 10px 12px;
    cursor: pointer;
}

.kamar-search input:focus,
.kamar-filter-select:focus,
.kamar-form-group select:focus,
.kamar-form-group textarea:focus {
    border-color: var(--pt-green-soft);
    box-shadow: 0 0 0 3px rgba(82, 118, 101, .12);
}

/* =========================
   TABEL
========================= */

.kamar-table-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.kamar-table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

.kamar-table thead th {
    padding: 16px 20px;
    background: var(--pt-cream);
    color: var(--pt-green);
    text-align: left;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .65px;
    text-transform: uppercase;
    white-space: nowrap;
}

.kamar-table tbody td {
    padding: 17px 20px;
    border-bottom: 1px solid #EDF0EB;
    color: #58675F;
    font-size: 11px;
    vertical-align: middle;
}

.kamar-table tbody tr {
    transition: background .18s ease;
}

.kamar-table tbody tr:hover {
    background: #F7FAF7;
}

.kamar-table tbody tr:last-child td {
    border-bottom: none;
}

.kamar-table tbody tr[hidden] {
    display: none;
}

.kamar-room-number {
    color: var(--pt-green);
    font-size: 12px;
    font-weight: 800;
}

.kamar-tenant {
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}

.kamar-tenant-icon {
    width: 29px;
    height: 29px;
    display: inline-grid;
    place-items: center;
    border-radius: 50%;
    background: var(--pt-green-pale);
    color: var(--pt-green);
    font-size: 12px;
}

/* =========================
   STATUS KAMAR
========================= */

.kamar-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.kamar-status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.kamar-status.occupied {
    color: #397653;
    background: #EAF3EC;
}

.kamar-status.empty {
    color: #527665;
    background: #EAF1EB;
}

.kamar-status.maintenance {
    color: #A77D45;
    background: #F7F0E5;
}

.kamar-status.booked {
    color: #8F794F;
    background: #F3EFE4;
}

/* =========================
   TOMBOL
========================= */

.kamar-detail-btn,
.kamar-primary-btn,
.kamar-secondary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 37px;
    padding: 9px 14px;
    border-radius: 11px;
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
}

.kamar-detail-btn {
    color: var(--pt-green);
    background: var(--pt-green-pale);
    border: 1px solid #DCE8DE;
}

.kamar-detail-btn:hover {
    color: var(--pt-white);
    background: var(--pt-green);
    border-color: var(--pt-green);
}

.kamar-primary-btn {
    color: var(--pt-white);
    background: var(--pt-green);
    border: 1px solid var(--pt-green);
}

.kamar-primary-btn:hover:not(:disabled) {
    background: var(--pt-green-dark);
    border-color: var(--pt-green-dark);
    transform: translateY(-1px);
}

.kamar-secondary-btn {
    color: var(--pt-ink);
    background: var(--pt-white);
    border: 1px solid var(--pt-line);
}

.kamar-secondary-btn:hover {
    background: var(--pt-cream);
}

.kamar-page button:disabled {
    opacity: .55;
    cursor: not-allowed;
    transform: none;
}

/* =========================
   FOOTER TABEL
========================= */

.kamar-table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 17px 25px;
    border-top: 1px solid var(--pt-line);
    color: var(--pt-muted);
    font-size: 10px;
}

.kamar-table-footer i {
    margin-right: 4px;
    color: var(--pt-green-soft);
}

/* =========================
   EMPTY STATE
========================= */

.kamar-empty-state {
    padding: 35px 20px !important;
    color: var(--pt-muted) !important;
    text-align: center !important;
    font-size: 11px !important;
}

.kamar-empty-state > i {
    color: var(--pt-green-soft);
    font-size: 27px;
}

.kamar-empty-state p {
    margin: 8px 0 3px;
    color: var(--pt-green);
    font-weight: 700;
}

.kamar-empty-state span {
    font-size: 10px;
}

/* =========================
   MODAL
========================= */

.kamar-modal {
    position: fixed;
    inset: 0;
    z-index: 2000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(24, 55, 46, .55);
    backdrop-filter: blur(5px);
}

.kamar-modal.show {
    display: flex;
}

.kamar-modal-box {
    width: 100%;
    max-width: 480px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 26px;
    border: 1px solid var(--pt-line);
    border-radius: 22px;
    background: var(--pt-white);
    box-shadow: 0 20px 60px rgba(24, 55, 46, .2);
    animation: kamarModalIn .2s ease;
}

@keyframes kamarModalIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.kamar-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 17px;
    border-bottom: 1px solid var(--pt-line);
}

.kamar-modal-eyebrow {
    display: block;
    margin-bottom: 6px;
    color: var(--pt-gold);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.kamar-modal-header h3 {
    margin: 0;
    color: var(--pt-green);
    font-family: 'Manrope', sans-serif;
    font-size: 21px;
    font-weight: 800;
}

.kamar-close-btn {
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border: 1px solid var(--pt-line);
    border-radius: 11px;
    background: var(--pt-green-pale);
    color: var(--pt-green);
    font-size: 21px;
    cursor: pointer;
    line-height: 1;
    transition: all .2s ease;
}

.kamar-close-btn:hover {
    color: var(--pt-white);
    background: var(--pt-green);
}

.kamar-detail-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #EEF0EC;
    font-size: 11px;
}

.kamar-detail-row span {
    color: var(--pt-muted);
    flex-shrink: 0;
}

.kamar-detail-row strong {
    color: var(--pt-ink);
    text-align: right;
    overflow-wrap: anywhere;
}

/* =========================
   FORM UPDATE
========================= */

.kamar-form-group {
    margin-bottom: 17px;
}

.kamar-form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--pt-ink);
    font-size: 11px;
    font-weight: 700;
}

.kamar-form-group select {
    padding: 10px 12px;
    cursor: pointer;
}

.kamar-form-group textarea {
    min-height: 100px;
    padding: 12px;
    resize: vertical;
}

.kamar-form-group small {
    display: block;
    margin-top: 7px;
    color: var(--pt-muted);
    font-size: 10px;
    line-height: 1.6;
}

.kamar-modal-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 22px;
}

/* =========================
   TOAST
========================= */

.kamar-toast {
    position: fixed;
    right: 25px;
    bottom: 25px;
    z-index: 3000;
    display: none;
    max-width: calc(100% - 40px);
    padding: 14px 19px;
    border: 1px solid rgba(255, 255, 255, .15);
    border-radius: 13px;
    background: var(--pt-green-dark);
    color: var(--pt-white);
    font-size: 11px;
    box-shadow: 0 8px 25px rgba(24, 55, 46, .2);
}

/* =========================
   TABLET
========================= */

@media (max-width: 1150px) {
    .kamar-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 760px) {
    .kamar-card-heading {
        padding: 19px;
    }

    .kamar-filter-area {
        padding: 16px;
    }

    .kamar-search {
        flex-basis: 100%;
    }

    .kamar-filter-select {
        flex: 1;
        min-width: 0;
    }

    .kamar-table-footer {
        padding: 15px 17px;
    }
}

/* =========================
   MOBILE
========================= */

@media (max-width: 480px) {
    .kamar-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 17px;
    }

    .kamar-stat-card {
        padding: 14px;
        border-radius: 16px;
    }

    .kamar-stat-label {
        font-size: 10px;
        margin-bottom: 8px;
    }

    .kamar-stat-number {
        font-size: 23px;
    }

    .kamar-stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        font-size: 15px;
    }

    .kamar-stat-footer {
        margin-top: 11px;
        padding-top: 9px;
        font-size: 9px;
    }

    .kamar-content-card {
        border-radius: 16px;
    }

    .kamar-card-heading {
        padding: 15px;
        gap: 10px;
    }

    .kamar-heading-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        font-size: 16px;
    }

    .kamar-card-heading h3 {
        font-size: 13px;
    }

    .kamar-card-heading p {
        font-size: 10px;
    }

    .kamar-filter-area {
        gap: 9px;
        padding: 13px;
    }

    .kamar-search,
    .kamar-filter-select {
        flex-basis: 100%;
        width: 100%;
    }

    .kamar-table-footer {
        align-items: flex-start;
        flex-direction: column;
        gap: 7px;
        padding: 13px;
    }

    .kamar-modal {
        padding: 12px;
    }

    .kamar-modal-box {
        padding: 18px;
        border-radius: 17px;
        max-height: 88vh;
    }

    .kamar-modal-header h3 {
        font-size: 19px;
    }

    .kamar-detail-row {
        gap: 10px;
        font-size: 10px;
    }

    .kamar-modal-actions {
        flex-direction: column-reverse;
    }

    .kamar-modal-actions button {
        width: 100%;
        min-height: 42px;
    }

    .kamar-toast {
        right: 15px;
        bottom: 15px;
        max-width: calc(100% - 30px);
    }
}

/* =========================
   AKSESIBILITAS
========================= */

@media (prefers-reduced-motion: reduce) {
    .kamar-page *,
    .kamar-page *::before,
    .kamar-page *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}
</style>
@endpush


{{-- =====================================================
     JAVASCRIPT DATA KAMAR PETUGAS
===================================================== --}}
@push('scripts')
<script>
'use strict';

/* DATA KAMAR DARI LARAVEL */
const rooms = @json($daftarKamar);

/* ROUTE UPDATE KONDISI */
const updateUrlTemplate = @json(
    route('petugas.kamar.kondisi', ['kamar' => '__ID__'])
);

/* CSRF TOKEN */
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
    || @json(csrf_token());

let toastTimeout = null;


/* =========================
   MENCARI DATA KAMAR
========================= */

function roomById(id) {
    return rooms.find(room => Number(room.id) === Number(id));
}


/* =========================
   DETAIL KAMAR
========================= */

function showDetail(id) {
    const room = roomById(id);

    if (!room) {
        showToast('Data kamar tidak ditemukan.');
        return;
    }

    const content = document.getElementById('detailContent');

    content.replaceChildren();

    const details = [
        ['Nomor Kamar', room.nomor],
        ['Lantai', 'Lantai ' + room.lantai],
        ['Tipe Kamar', room.tipe],
        ['Nama Penghuni', room.penghuni],
        ['Status', room.status_label],
        [
            'Harga Sewa',
            'Rp ' + Number(room.harga).toLocaleString('id-ID')
        ],
        [
            'Kapasitas',
            room.jumlah_penghuni + ' / ' + room.kapasitas + ' penghuni'
        ],
        ['Kamar Mandi', room.kamar_mandi],
        ['Fasilitas', room.fasilitas],
        ['Deskripsi', room.deskripsi]
    ];

    details.forEach(([label, value]) => {
        const row = document.createElement('div');
        row.className = 'kamar-detail-row';

        const left = document.createElement('span');
        left.textContent = label;

        const right = document.createElement('strong');
        right.textContent = value || '-';

        row.append(left, right);

        content.appendChild(row);
    });

    const updateButton = document.getElementById('detailUpdateBtn');

    updateButton.disabled = !room.bisa_diubah;

    updateButton.innerHTML = room.bisa_diubah
        ? '<i class="bi bi-pencil-square"></i> Perbarui Kondisi'
        : 'Tidak Dapat Diubah';

    updateButton.onclick = () => {
        closeModal('detailModal');
        openUpdate(id);
    };

    openModal('detailModal');
}


/* =========================
   FORM UPDATE KONDISI
========================= */

function openUpdate(id) {
    const room = roomById(id);

    if (!room || !room.bisa_diubah) {
        showToast('Kondisi kamar ini tidak dapat diubah oleh Petugas.');
        return;
    }

    document.getElementById('updateRoomId').value = id;
    document.getElementById('updateStatus').value = room.status;
    document.getElementById('updateNote').value = '';

    openModal('updateModal');
}


/* =========================
   SIMPAN PERUBAHAN
========================= */

document.getElementById('updateForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const id = Number(
        document.getElementById('updateRoomId').value
    );

    const status = document.getElementById('updateStatus').value;

    const catatan = document.getElementById('updateNote')
        .value
        .trim();

    const room = roomById(id);

    const button = document.getElementById('saveUpdateBtn');

    /* VALIDASI DATA KAMAR */
    if (!room || !room.bisa_diubah) {
        showToast('Kamar tidak dapat diubah.');
        return;
    }

    /* VALIDASI STATUS */
    if (!['tersedia', 'maintenance'].includes(status)) {
        showToast('Status kamar tidak valid.');
        return;
    }

    /* VALIDASI CATATAN */
    if (catatan.length > 250) {
        showToast('Catatan maksimal 250 karakter.');
        return;
    }

    button.disabled = true;

    button.innerHTML = `
        <i class="bi bi-arrow-repeat"></i>
        Menyimpan...
    `;

    try {
        const url = updateUrlTemplate.replace(
            '__ID__',
            encodeURIComponent(id)
        );

        const response = await fetch(url, {
            method: 'PATCH',

            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },

            body: JSON.stringify({
                status: status,
                catatan: catatan
            })
        });

        const result = await response.json();

        if (!response.ok) {
            const message = result.message
                || Object.values(result.errors || {}).flat()[0]
                || 'Gagal memperbarui kondisi kamar.';

            throw new Error(message);
        }

        showToast(
            result.message || 'Kondisi kamar berhasil diperbarui.'
        );

        closeModal('updateModal');

        setTimeout(() => {
            window.location.reload();
        }, 650);

    } catch (error) {
        showToast(
            error.message || 'Terjadi kesalahan saat menyimpan.'
        );

    } finally {
        button.disabled = false;

        button.innerHTML = `
            <i class="bi bi-check2-circle"></i>
            Simpan Perubahan
        `;
    }
});


/* =========================
   PENCARIAN DAN FILTER
========================= */

function renderRooms() {
    const keyword = document.getElementById('searchInput')
        .value
        .trim()
        .toLowerCase();

    const status = document.getElementById('statusFilter').value;

    const floor = document.getElementById('floorFilter').value;

    let visible = 0;

    document.querySelectorAll('#roomTable tr[data-id]').forEach(row => {

        const matchesKeyword =
            row.dataset.number.toLowerCase().includes(keyword)
            || row.dataset.tenant.toLowerCase().includes(keyword);

        const matchesStatus =
            status === 'all' || row.dataset.status === status;

        const matchesFloor =
            floor === 'all' || row.dataset.floor === floor;

        const show = matchesKeyword && matchesStatus && matchesFloor;

        row.hidden = !show;

        if (show) {
            visible++;
        }
    });

    document.getElementById('emptyState').hidden = visible !== 0;

    document.getElementById('resultCount').textContent =
        `Menampilkan ${visible} dari ${rooms.length} kamar`;
}


/* =========================
   MODAL
========================= */

function openModal(id) {
    const modal = document.getElementById(id);

    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(id) {
    const modal = document.getElementById(id);

    if (modal) {
        modal.classList.remove('show');
    }

    if (!document.querySelector('.kamar-modal.show')) {
        document.body.style.overflow = '';
    }
}


/* TUTUP MODAL KETIKA AREA LUAR DIKLIK */

document.querySelectorAll('.kamar-modal').forEach(modal => {

    modal.addEventListener('click', event => {

        if (event.target === modal) {
            closeModal(modal.id);
        }

    });

});


/* =========================
   NOTIFIKASI TOAST
========================= */

function showToast(message) {
    const toast = document.getElementById('toast');

    toast.textContent = message;
    toast.style.display = 'block';

    clearTimeout(toastTimeout);

    toastTimeout = setTimeout(() => {
        toast.style.display = 'none';
    }, 3000);
}


/* =========================
   EVENT LISTENERS
========================= */

document.getElementById('searchInput')
    .addEventListener('input', renderRooms);

document.getElementById('statusFilter')
    .addEventListener('change', renderRooms);

document.getElementById('floorFilter')
    .addEventListener('change', renderRooms);


/* TUTUP MODAL DENGAN TOMBOL ESCAPE */

document.addEventListener('keydown', event => {

    if (event.key === 'Escape') {

        document.querySelectorAll('.kamar-modal.show').forEach(modal => {
            closeModal(modal.id);
        });

    }

});


/* =========================
   INISIALISASI HALAMAN
========================= */

renderRooms();

</script>
@endpush
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
