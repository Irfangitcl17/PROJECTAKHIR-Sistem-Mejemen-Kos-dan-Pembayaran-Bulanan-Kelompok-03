<<<<<<< HEAD
@extends('petugas.partials.layout')
@section('title', 'User, Peninjauan & Pemberhentian')
@section('page-title', 'Peninjauan Penghuni & Pemberhentian Ngekos')
@section('page-subtitle', 'Tinjau user yang tidak menempati kamar dan kelola pengajuan berhenti ngekos')

@section('content')
    <!-- PENGAJUAN PEMBERHENTIAN NGEKOS (#1) -->
    <section class="panel">
        <div class="panel-head">
            <h3><i class="bi bi-box-arrow-right"></i> Pengajuan Pemberhentian Ngekos dari User</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>User (ID)</th>
                        <th>Kamar</th>
                        <th>Rencana Keluar &amp; Alasan</th>
                        <th>Status</th>
                        <th>Keputusan Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanBerhenti as $req)
                        <tr>
                            <td><strong>{{ $req->user?->name ?? '-' }}</strong><br><small style="color:var(--muted);">{{ $req->user?->kode_identitas }}</small></td>
                            <td>Kamar {{ $req->kamar?->nomor_kamar ?? '-' }}</td>
                            <td>
                                <strong>{{ $req->tanggal_keluar_rencana?->format('d/m/Y') }}</strong><br>
                                <small style="color:var(--muted);">{{ $req->alasan }}</small>
                            </td>
                            <td><span class="badge {{ $req->status === 'disetujui' ? 'badge-green' : ($req->status === 'menunggu' ? 'badge-yellow' : 'badge-red') }}">{{ ucfirst($req->status) }}</span></td>
                            <td>
                                @if($req->status === 'menunggu')
                                    <form action="{{ route('petugas.pemberhentian.review', $req) }}" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="catatan_petugas" class="form-control" style="width:170px;padding:6px 8px;font-size:12px;" placeholder="Catatan petugas...">
                                        <button type="submit" name="keputusan" value="disetujui" class="btn btn-green" style="padding:6px 10px;">Setujui</button>
                                        <button type="submit" name="keputusan" value="ditolak" class="btn btn-red" style="padding:6px 10px;">Tolak</button>
                                    </form>
                                @else
                                    <small style="color:var(--muted);">{{ $req->catatan_petugas ?: '-' }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:var(--muted);">Belum ada pengajuan pemberhentian ngekos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- PENINJAUAN PENGHUNI TIDAK MENEMPATI KAMAR (#17) -->
    <section class="panel">
        <div class="panel-head">
            <h3><i class="bi bi-clipboard-check"></i> Catat Peninjauan User Tidak Menempati Kamar</h3>
        </div>
        <form action="{{ route('petugas.peninjauan.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Pilih User / Kamar *</label>
                    <select name="booking_id" class="form-control" required>
                        <option value="">Pilih penghuni / booking DP...</option>
                        @foreach($bookingsAktif as $b)
                            <option value="{{ $b->id }}">
                                Kamar {{ $b->kamar?->nomor_kamar }} — {{ $b->user?->name }} ({{ $b->user?->kode_identitas }} · {{ $b->status === 'menunggu' ? 'DP Belum Check-in' : 'Aktif' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Jenis Temuan *</label>
                    <select name="jenis_temuan" class="form-control" required>
                        <option value="tidak_menempati_kamar">Tidak Menempati Kamar</option>
                        <option value="belum_checkin_lewat_jadwal">Sudah DP tapi Belum Check-in Lewat Jadwal</option>
                        <option value="kosong_tanpa_kabar">Kamar Kosong Tanpa Kabar</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status Tinjauan *</label>
                    <select name="status_tinjauan" class="form-control" required>
                        <option value="perlu_tinjauan">Perlu Tinjauan</option>
                        <option value="sedang_ditinjau">Sedang Ditinjau</option>
                        <option value="selesai">Selesai Ditinjau</option>
                    </select>
                </div>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Hasil Peninjauan Petugas *</label>
                    <input type="text" name="hasil_tinjauan" class="form-control" placeholder="Contoh: Kamar terkunci dan penghuni tidak berada di tempat selama 7 hari" required>
                </div>
                <div class="form-group">
                    <label>Tindakan / Follow-up</label>
                    <input type="text" name="tindakan" class="form-control" placeholder="Contoh: Sudah menghubungi via WhatsApp untuk konfirmasi penempatan">
                </div>
            </div>
            <button type="submit" class="btn btn-gold"><i class="bi bi-plus-circle"></i> Simpan Laporan Peninjauan</button>
        </form>

        <div class="table-wrap" style="margin-top:16px;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>User &amp; Kamar</th>
                        <th>Temuan &amp; Hasil</th>
                        <th>Status</th>
                        <th>Perbarui</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peninjauanList as $rev)
                        <tr>
                            <td>{{ $rev->tanggal_tinjauan?->format('d/m/Y') }}</td>
                            <td><strong>{{ $rev->user?->name }}</strong> ({{ $rev->user?->kode_identitas }})<br><small style="color:var(--muted);">Kamar {{ $rev->kamar?->nomor_kamar }}</small></td>
                            <td><strong>{{ ucfirst(str_replace('_', ' ', $rev->jenis_temuan)) }}</strong><br><small style="color:var(--muted);">{{ $rev->hasil_tinjauan }}</small></td>
                            <td><span class="badge {{ $rev->status_tinjauan === 'selesai' ? 'badge-green' : 'badge-yellow' }}">{{ ucfirst(str_replace('_', ' ', $rev->status_tinjauan)) }}</span></td>
                            <td>
                                <form action="{{ route('petugas.peninjauan.update', $rev) }}" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_tinjauan" class="form-control" style="width:auto;padding:5px 8px;font-size:12px;">
                                        <option value="perlu_tinjauan" {{ $rev->status_tinjauan === 'perlu_tinjauan' ? 'selected' : '' }}>Perlu Tinjauan</option>
                                        <option value="sedang_ditinjau" {{ $rev->status_tinjauan === 'sedang_ditinjau' ? 'selected' : '' }}>Sedang Ditinjau</option>
                                        <option value="selesai" {{ $rev->status_tinjauan === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <input type="text" name="hasil_tinjauan" class="form-control" style="width:160px;padding:5px 8px;font-size:12px;" value="{{ $rev->hasil_tinjauan }}" required>
                                    <button type="submit" class="btn btn-outline" style="padding:5px 10px;font-size:11.5px;">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:var(--muted);">Belum ada catatan peninjauan penghuni.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
=======
@extends('layouts.petugas')

@section('page-title', 'Data Penghuni')
@section('page-subtitle', 'Kelola informasi dan status penghuni KosHaven.')

@section('content')
<div class="resident-page">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="resident-alert success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="resident-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('temporary_password'))
        <div class="resident-alert info">
            <i class="bi bi-key-fill"></i>
            <div>
                <strong>Akun penghuni berhasil dibuat.</strong>
                <div>Email: {{ session('temporary_email') }}</div>
                <div>Password sementara: <strong>{{ session('temporary_password') }}</strong></div>
                <small>Sampaikan informasi login ini secara pribadi kepada penghuni.</small>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="resident-alert error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="resident-heading">
        <div class="resident-heading-text">
            <div class="resident-eyebrow">MANAJEMEN PENGHUNI</div>
            <h2>Daftar Penghuni</h2>
            <p>Pantau informasi penghuni, kamar, dan masa hunian secara teratur.</p>
        </div>

        <button type="button" class="resident-primary-btn" onclick="openResidentForm()">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Penghuni</span>
        </button>
    </div>

    {{-- STATISTIK --}}
    <div class="resident-stats">
        <div class="resident-stat-card">
            <div class="resident-stat-icon green"><i class="bi bi-people"></i></div>
            <div class="resident-stat-info">
                <span>Total Penghuni</span>
                <strong>{{ $totalPenghuni }}</strong>
                <small>Seluruh akun penghuni</small>
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-icon emerald"><i class="bi bi-house-check"></i></div>
            <div class="resident-stat-info">
                <span>Penghuni Aktif</span>
                <strong>{{ $penghuniAktif }}</strong>
                <small>Sedang menempati kamar</small>
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-icon orange"><i class="bi bi-calendar-event"></i></div>
            <div class="resident-stat-info">
                <span>Akan Berakhir</span>
                <strong>{{ $akanBerakhir }}</strong>
                <small>Berakhir dalam 30 hari</small>
            </div>
        </div>

        <div class="resident-stat-card">
            <div class="resident-stat-icon gray"><i class="bi bi-person-dash"></i></div>
            <div class="resident-stat-info">
                <span>Tidak Aktif</span>
                <strong>{{ $penghuniNonaktif }}</strong>
                <small>Tidak memiliki hunian aktif</small>
            </div>
        </div>
    </div>

    {{-- PANEL DATA --}}
    <div class="resident-panel">
        <div class="resident-panel-heading">
            <div>
                <h3>Informasi Penghuni</h3>
                <p>Data penghuni yang tersimpan dalam sistem KosHaven.</p>
            </div>
            <div class="resident-total-badge">{{ $penghuni->count() }} Data</div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('petugas.penghuni.index') }}" method="GET" class="resident-filter-form">
            <div class="resident-search">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, kamar, atau telepon..."
                >
            </div>

            <div class="resident-status-filter">
                <i class="bi bi-sliders"></i>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected($filterStatus === 'aktif')>Aktif</option>
                    <option value="akan_berakhir" @selected($filterStatus === 'akan_berakhir')>Akan Berakhir</option>
                    <option value="nonaktif" @selected($filterStatus === 'nonaktif')>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="resident-filter-btn">Terapkan</button>

            @if($search || $filterStatus)
                <a href="{{ route('petugas.penghuni.index') }}" class="resident-reset-btn">Reset</a>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="resident-table-wrap">
            <table class="resident-table">
                <thead>
                    <tr>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Nomor Telepon</th>
                        <th>Tanggal Masuk</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th class="action-heading">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penghuni as $item)
                        <tr>
                            <td>
                                <div class="resident-person">
                                    <div class="resident-avatar">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>
                                    <div class="resident-person-info">
                                        <strong>{{ $item->name }}</strong>
                                        <small>{{ $item->email }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="resident-room">
                                    <i class="bi bi-door-closed"></i>
                                    {{ $item->nomor_kamar ?? '-' }}
                                </div>
                                <small class="resident-room-type">{{ $item->tipe_kamar ?? '-' }}</small>
                            </td>

                            <td>{{ $item->phone ?: '-' }}</td>

                            <td>
                                {{ $item->tanggal_masuk
                                    ? \Carbon\Carbon::parse($item->tanggal_masuk)->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td>{{ $item->durasi !== null ? $item->durasi . ' bulan' : '-' }}</td>

                            <td>
                                <span class="resident-status {{ $item->status }}">
                                    <span></span>{{ $item->status_label }}
                                </span>
                            </td>

                            <td>
                                <div class="resident-actions">
                                    <button type="button" class="resident-icon-btn detail"
                                        title="Lihat detail"
                                        onclick="showResidentDetail({{ $item->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <button type="button" class="resident-icon-btn edit"
                                        title="Edit penghuni"
                                        onclick="editResident({{ $item->id }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    @if(!$item->booking_id)
                                        <form action="{{ route('petugas.penghuni.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus akun penghuni ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="resident-icon-btn delete" title="Hapus penghuni">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="resident-empty-row">
                            <td colspan="7">
                                <div class="resident-empty">
                                    <div><i class="bi bi-people"></i></div>
                                    <strong>Data penghuni belum ditemukan</strong>
                                    <p>Coba ubah kata kunci pencarian atau filter status.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="resident-table-footer">
            Menampilkan {{ $penghuni->count() }} data penghuni
        </div>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT --}}
<div class="resident-modal-backdrop" id="residentFormModal">
    <div class="resident-modal" role="dialog" aria-modal="true" aria-labelledby="residentFormTitle">
        <div class="resident-modal-header">
            <div>
                <span class="resident-eyebrow">FORMULIR PENGHUNI</span>
                <h3 id="residentFormTitle">Tambah Penghuni</h3>
                <p>Lengkapi informasi penghuni di bawah ini.</p>
            </div>
            <button type="button" class="resident-modal-close" onclick="closeResidentForm()" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="residentForm" action="{{ route('petugas.penghuni.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="residentMethod" value="POST">

            <div class="resident-form-grid">
                <div class="resident-form-group full">
                    <label for="residentName">Nama Lengkap <span>*</span></label>
                    <input type="text" id="residentName" name="name"
                        placeholder="Masukkan nama lengkap" minlength="3" maxlength="255" required>
                </div>

                <div class="resident-form-group">
                    <label for="residentEmail">Email <span>*</span></label>
                    <input type="email" id="residentEmail" name="email"
                        placeholder="nama@email.com" maxlength="255" required>
                </div>

                <div class="resident-form-group">
                    <label for="residentPhone">Nomor Telepon <span>*</span></label>
                    <input type="tel" id="residentPhone" name="phone"
                        placeholder="08xxxxxxxxxx" maxlength="20" required>
                </div>

                <div class="resident-form-group full">
                    <label for="residentRoom">Pilih Kamar <span>*</span></label>
                    <select id="residentRoom" name="kamar_id" required>
                        <option value="">Pilih kamar</option>
                        @foreach($kamars as $kamar)
                            <option value="{{ $kamar->id }}">
                                {{ $kamar->nomor_kamar }} — {{ $kamar->tipe }}
                                ({{ $kamar->jumlah_penghuni }}/{{ $kamar->kapasitas }} penghuni)
                                {{ $kamar->status === 'maintenance' ? '— Perbaikan' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="resident-help">Ketersediaan kamar akan diperiksa kembali saat data disimpan.</small>
                </div>

                <div class="resident-form-group">
                    <label for="residentJoinDate">Tanggal Masuk <span>*</span></label>
                    <input type="date" id="residentJoinDate" name="join_date"
                        max="{{ now()->toDateString() }}" required>
                </div>

                <div class="resident-form-group">
                    <label for="residentDuration">Durasi Sewa <span>*</span></label>
                    <select id="residentDuration" name="duration" required>
                        <option value="">Pilih durasi</option>
                        <option value="1">1 Bulan</option>
                        <option value="3">3 Bulan</option>
                        <option value="6">6 Bulan</option>
                    </select>
                </div>

                <div class="resident-form-group full">
                    <label for="residentStatus">Status Penghuni <span>*</span></label>
                    <select id="residentStatus" name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div class="resident-modal-footer">
                <button type="button" class="resident-cancel-btn" onclick="closeResidentForm()">Batal</button>
                <button type="submit" class="resident-primary-btn" id="residentSubmitBtn">
                    <i class="bi bi-check-lg"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DETAIL --}}
<div class="resident-modal-backdrop" id="residentDetailModal">
    <div class="resident-modal resident-detail-modal" role="dialog" aria-modal="true">
        <div class="resident-modal-header">
            <div>
                <span class="resident-eyebrow">INFORMASI PENGHUNI</span>
                <h3>Detail Penghuni</h3>
                <p>Informasi akun dan masa hunian penghuni.</p>
            </div>
            <button type="button" class="resident-modal-close" onclick="closeResidentDetail()" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="resident-detail-profile">
            <div class="resident-detail-avatar" id="detailAvatar">P</div>
            <div class="resident-detail-name">
                <h4 id="detailName">-</h4>
                <span id="detailStatus" class="resident-status aktif">Aktif</span>
            </div>
        </div>

        <div class="resident-detail-grid">
            <div><small>Email</small><strong id="detailEmail">-</strong></div>
            <div><small>Nomor Telepon</small><strong id="detailPhone">-</strong></div>
            <div><small>Nomor Kamar</small><strong id="detailRoom">-</strong></div>
            <div><small>Tipe Kamar</small><strong id="detailRoomType">-</strong></div>
            <div><small>Tanggal Masuk</small><strong id="detailJoinDate">-</strong></div>
            <div><small>Tanggal Berakhir</small><strong id="detailEndDate">-</strong></div>
            <div><small>Durasi Hunian</small><strong id="detailDuration">-</strong></div>
        </div>

        <div class="resident-modal-footer">
            <button type="button" class="resident-cancel-btn" onclick="closeResidentDetail()">Tutup</button>
            <button type="button" class="resident-primary-btn" id="detailEditButton">
                <i class="bi bi-pencil-square"></i> Edit Penghuni
            </button>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.resident-page {
    --rp-green: #24483D;
    --rp-green-dark: #18372E;
    --rp-green-soft: #527665;
    --rp-green-pale: #EAF1EB;
    --rp-ink: #24332D;
    --rp-muted: #75817A;
    --rp-line: #E5E9E3;

    position: relative;
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    margin: 0;
    padding: 0;
    color: var(--rp-ink);
    font-family: 'DM Sans', sans-serif;
    overflow-x: clip;
}

.resident-page *,
.resident-page *::before,
.resident-page *::after,
.resident-modal-backdrop *,
.resident-modal-backdrop *::before,
.resident-modal-backdrop *::after {
    box-sizing: border-box;
}

/* =====================================================
   HEADER - SPACING DAN TIPOGRAFI DIPERBAIKI
===================================================== */
.resident-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    width: 100%;
    min-width: 0;
    margin: 0 0 25px;
    padding: 28px 30px;
    border: 1px solid #E7ECE6;
    border-radius: 17px;
    background: linear-gradient(115deg, #FFFFFF 0%, #F8FAF7 100%);
    box-shadow: 0 5px 18px rgba(28,55,44,.035);
}

.resident-heading-text {
    flex: 1 1 auto;
    min-width: 0;
    padding: 0;
}

.resident-eyebrow {
    display: block;
    color: var(--rp-green-soft);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
    line-height: 1.5;
    margin: 0 0 11px;
}

.resident-heading h2 {
    color: var(--rp-green-dark);
    font-size: clamp(25px, 2.2vw, 32px);
    font-weight: 800;
    letter-spacing: -.8px;
    line-height: 1.25;
    margin: 0 0 9px;
}

.resident-heading p,
.resident-panel-heading p {
    color: var(--rp-muted);
    font-size: 13px;
    line-height: 1.75;
    margin: 0;
    max-width: 600px;
}

.resident-heading .resident-primary-btn {
    flex: 0 0 auto;
}

.resident-primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 43px;
    padding: 0 17px;
    border: 0;
    border-radius: 11px;
    background: var(--rp-green);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s ease;
}

.resident-primary-btn:hover {
    background: var(--rp-green-dark);
    color: #fff;
    transform: translateY(-1px);
}

/* STATISTIK */
.resident-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    width: 100%;
    min-width: 0;
    margin-bottom: 22px;
}

.resident-stat-card {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    min-height: 108px;
    padding: 17px;
    border: 1px solid var(--rp-line);
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(28,55,44,.035);
}

.resident-stat-icon {
    display: grid;
    place-items: center;
    flex: 0 0 43px;
    width: 43px;
    height: 43px;
    border-radius: 13px;
    font-size: 18px;
}

.resident-stat-icon.green { background: #EAF1EB; color: #315D4B; }
.resident-stat-icon.emerald { background: #E5F3EC; color: #26805A; }
.resident-stat-icon.orange { background: #FFF2E3; color: #C18136; }
.resident-stat-icon.gray { background: #F0F2F0; color: #78847D; }

.resident-stat-info {
    flex: 1;
    min-width: 0;
}

.resident-stat-info span {
    display: block;
    color: var(--rp-muted);
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 4px;
}

.resident-stat-info strong {
    display: block;
    color: var(--rp-green-dark);
    font-size: 24px;
    line-height: 1.15;
    font-weight: 800;
}

.resident-stat-info small {
    display: block;
    color: #9AA39D;
    font-size: 10px;
    line-height: 1.4;
    margin-top: 5px;
}

/* PANEL */
.resident-panel {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    border: 1px solid var(--rp-line);
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 7px 25px rgba(28,55,44,.04);
    overflow: hidden;
}

.resident-panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-width: 0;
    padding: 21px 22px 17px;
}

.resident-panel-heading > div:first-child {
    min-width: 0;
}

.resident-panel-heading h3 {
    color: var(--rp-green-dark);
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 5px;
}

.resident-total-badge {
    flex: 0 0 auto;
    padding: 7px 11px;
    border-radius: 9px;
    background: var(--rp-green-pale);
    color: var(--rp-green);
    font-size: 11px;
    font-weight: 800;
}

/* FILTER */
.resident-filter-form {
    display: flex;
    align-items: center;
    gap: 9px;
    width: 100%;
    min-width: 0;
    padding: 0 22px 18px;
}

.resident-search,
.resident-status-filter {
    display: flex;
    align-items: center;
    gap: 9px;
    height: 42px;
    min-width: 0;
    padding: 0 11px;
    border: 1px solid var(--rp-line);
    border-radius: 10px;
    background: #fff;
    color: #87938B;
}

.resident-search {
    flex: 1 1 auto;
}

.resident-search input,
.resident-status-filter select {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--rp-ink);
    font: inherit;
    font-size: 12px;
}

.resident-search input::placeholder {
    color: #A3ACA6;
}

.resident-status-filter {
    flex: 0 1 180px;
}

.resident-filter-btn,
.resident-reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    height: 42px;
    padding: 0 14px;
    border: 0;
    border-radius: 10px;
    background: var(--rp-green-pale);
    color: var(--rp-green);
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}

.resident-filter-btn:hover,
.resident-reset-btn:hover {
    background: #DCE9DE;
    color: var(--rp-green-dark);
}

/* TABEL DESKTOP */
.resident-table-wrap {
    width: 100%;
    min-width: 0;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.resident-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

.resident-table thead {
    background: #F7F9F6;
}

.resident-table th {
    padding: 13px 14px;
    color: #7C8980;
    font-size: 10px;
    font-weight: 800;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.resident-table th.action-heading {
    text-align: center;
}

.resident-table td {
    padding: 13px 14px;
    border-top: 1px solid #EEF1ED;
    color: #526158;
    font-size: 12px;
    vertical-align: middle;
}

.resident-table tbody tr {
    transition: background .15s ease;
}

.resident-table tbody tr:hover {
    background: #FBFCFA;
}

.resident-person {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 170px;
}

.resident-avatar,
.resident-detail-avatar {
    display: grid;
    place-items: center;
    flex: 0 0 37px;
    width: 37px;
    height: 37px;
    border-radius: 11px;
    background: var(--rp-green-pale);
    color: var(--rp-green);
    font-size: 14px;
    font-weight: 800;
}

.resident-person-info {
    min-width: 0;
}

.resident-person strong {
    display: block;
    color: var(--rp-ink);
    font-size: 12px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.resident-person small,
.resident-room-type {
    display: block;
    color: #9AA49D;
    font-size: 10px;
    margin-top: 4px;
    overflow-wrap: anywhere;
}

.resident-room {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--rp-green);
    font-weight: 800;
}

.resident-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.resident-status > span {
    width: 6px;
    height: 6px;
    flex: 0 0 6px;
    border-radius: 50%;
    background: currentColor;
}

.resident-status.aktif { background: #E8F5EC; color: #328052; }
.resident-status.akan_berakhir { background: #FFF3E5; color: #B77B32; }
.resident-status.nonaktif { background: #F0F2F0; color: #77827B; }

.resident-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.resident-actions form {
    display: inline-flex;
    margin: 0;
}

.resident-icon-btn {
    display: grid;
    place-items: center;
    width: 31px;
    height: 31px;
    border: 0;
    border-radius: 9px;
    cursor: pointer;
    transition: .15s ease;
}

.resident-icon-btn.detail { background: #EAF1EB; color: #315D4B; }
.resident-icon-btn.edit { background: #FFF3E5; color: #B77B32; }
.resident-icon-btn.delete { background: #FCECEC; color: #C45B5B; }

.resident-icon-btn:hover {
    transform: translateY(-2px);
    filter: brightness(.96);
}

.resident-table-footer {
    padding: 13px 21px;
    border-top: 1px solid var(--rp-line);
    color: #8B968E;
    font-size: 11px;
}

.resident-empty {
    padding: 40px 15px;
    text-align: center;
}

.resident-empty > div {
    display: grid;
    place-items: center;
    width: 50px;
    height: 50px;
    margin: 0 auto 12px;
    border-radius: 15px;
    background: var(--rp-green-pale);
    color: var(--rp-green);
    font-size: 22px;
}

.resident-empty strong {
    color: var(--rp-green-dark);
    font-size: 14px;
}

.resident-empty p {
    color: var(--rp-muted);
    font-size: 12px;
    margin: 6px 0 0;
}

/* NOTIFIKASI */
.resident-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 13px 15px;
    margin-bottom: 16px;
    border: 1px solid transparent;
    border-radius: 12px;
    font-size: 12px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.resident-alert > i {
    flex: 0 0 auto;
    margin-top: 1px;
    font-size: 16px;
}

.resident-alert.success { background: #EAF5ED; border-color: #D5EBDD; color: #2F7049; }
.resident-alert.error { background: #FFF0EF; border-color: #F5D9D6; color: #A84C45; }
.resident-alert.info { background: #EDF3F6; border-color: #D9E5EA; color: #365F70; }

.resident-alert ul {
    margin: 7px 0 0;
    padding-left: 17px;
}

.resident-alert small {
    display: block;
    margin-top: 6px;
}

/* MODAL */
.resident-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(19,38,31,.52);
    backdrop-filter: blur(4px);
    overflow-y: auto;
}

.resident-modal-backdrop.show {
    display: flex;
}

.resident-modal {
    width: min(100%, 650px);
    max-height: min(90vh, 850px);
    overflow-y: auto;
    overscroll-behavior: contain;
    padding: 24px;
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 25px 80px rgba(15,37,27,.2);
    animation: residentModalIn .2s ease;
}

@keyframes residentModalIn {
    from { opacity: 0; transform: translateY(9px); }
    to { opacity: 1; transform: translateY(0); }
}

.resident-modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 13px;
    margin-bottom: 21px;
}

.resident-modal-header h3 {
    color: var(--rp-green-dark);
    font-size: 21px;
    font-weight: 800;
    margin: 0 0 5px;
}

.resident-modal-header p {
    color: var(--rp-muted);
    font-size: 12px;
    line-height: 1.5;
    margin: 0;
}

.resident-modal-close {
    display: grid;
    place-items: center;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 10px;
    background: #F2F4F1;
    color: #66746B;
    cursor: pointer;
}

.resident-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.resident-form-group {
    min-width: 0;
}

.resident-form-group.full {
    grid-column: 1 / -1;
}

.resident-form-group label {
    display: block;
    margin-bottom: 7px;
    color: #43544A;
    font-size: 11px;
    font-weight: 800;
}

.resident-form-group label span {
    color: #D66A5D;
}

.resident-form-group input,
.resident-form-group select {
    display: block;
    width: 100%;
    max-width: 100%;
    height: 43px;
    padding: 0 11px;
    border: 1px solid #E2E8E1;
    border-radius: 10px;
    outline: none;
    background: #fff;
    color: var(--rp-ink);
    font-family: inherit;
    font-size: 12px;
    transition: .15s ease;
}

.resident-form-group input:focus,
.resident-form-group select:focus {
    border-color: #739481;
    box-shadow: 0 0 0 3px rgba(82,118,101,.1);
}

.resident-help {
    display: block;
    margin-top: 6px;
    color: #929D95;
    font-size: 10px;
    line-height: 1.5;
}

.resident-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    margin-top: 22px;
    padding-top: 16px;
    border-top: 1px solid var(--rp-line);
}

.resident-cancel-btn {
    min-height: 42px;
    padding: 0 17px;
    border: 1px solid #E2E8E1;
    border-radius: 10px;
    background: #fff;
    color: #65736A;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.resident-cancel-btn:hover {
    background: #F6F8F5;
}

/* DETAIL */
.resident-detail-modal {
    width: min(100%, 570px);
}

.resident-detail-profile {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px;
    margin-bottom: 16px;
    border-radius: 14px;
    background: #F6F8F5;
}

.resident-detail-avatar {
    width: 48px;
    height: 48px;
    flex-basis: 48px;
    border-radius: 15px;
    font-size: 18px;
}

.resident-detail-name {
    min-width: 0;
}

.resident-detail-profile h4 {
    color: var(--rp-green-dark);
    font-size: 15px;
    font-weight: 800;
    overflow-wrap: anywhere;
    margin: 0 0 7px;
}

.resident-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 11px;
}

.resident-detail-grid > div {
    min-width: 0;
    padding: 12px;
    border: 1px solid var(--rp-line);
    border-radius: 11px;
}

.resident-detail-grid small {
    display: block;
    margin-bottom: 6px;
    color: #89958D;
    font-size: 10px;
}

.resident-detail-grid strong {
    display: block;
    overflow-wrap: anywhere;
    color: var(--rp-ink);
    font-size: 12px;
}

/* LAPTOP DAN TABLET */
@media (max-width: 1100px) {
    .resident-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .resident-heading {
        padding: 25px 24px;
    }
}

@media (max-width: 850px) {
    .resident-heading {
        align-items: flex-start;
        gap: 16px;
        padding: 24px 22px;
    }

    .resident-heading h2 {
        font-size: 27px;
    }

    .resident-filter-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 170px auto;
    }

    .resident-search {
        grid-column: 1 / -1;
    }
}

/* TABLET KECIL DAN HP */
@media (max-width: 700px) {
    .resident-heading {
        flex-direction: column;
        align-items: stretch;
        gap: 17px;
        padding: 23px 20px;
        margin-bottom: 18px;
        border-radius: 14px;
    }

    .resident-heading-text {
        width: 100%;
    }

    .resident-eyebrow {
        font-size: 9px;
        letter-spacing: 1.6px;
        margin-bottom: 9px;
    }

    .resident-heading h2 {
        font-size: 25px;
        line-height: 1.3;
        margin-bottom: 7px;
    }

    .resident-heading p {
        font-size: 12px;
        line-height: 1.7;
    }

    .resident-heading .resident-primary-btn {
        width: 100%;
    }

    .resident-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 16px;
    }

    .resident-stat-card {
        min-height: 100px;
        padding: 12px;
        gap: 9px;
    }

    .resident-stat-icon {
        width: 36px;
        height: 36px;
        flex-basis: 36px;
        border-radius: 11px;
        font-size: 16px;
    }

    .resident-stat-info span {
        font-size: 10px;
    }

    .resident-stat-info strong {
        font-size: 21px;
    }

    .resident-stat-info small {
        font-size: 9px;
    }

    .resident-panel {
        border-radius: 15px;
    }

    .resident-panel-heading {
        padding: 16px 13px;
    }

    .resident-panel-heading h3 {
        font-size: 14px;
    }

    .resident-panel-heading p {
        font-size: 10px;
    }

    .resident-total-badge {
        font-size: 10px;
        padding: 6px 8px;
    }

    .resident-filter-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 8px;
        padding: 0 13px 14px;
    }

    .resident-search {
        grid-column: 1 / -1;
        width: 100%;
    }

    .resident-status-filter {
        width: 100%;
        min-width: 0;
        flex: initial;
    }

    .resident-filter-btn,
    .resident-reset-btn {
        min-width: 0;
        padding: 0 11px;
        font-size: 10px;
    }

    /* TABEL MENJADI KARTU */
    .resident-table-wrap {
        overflow: visible;
        padding: 0 11px;
    }

    .resident-table {
        display: block;
        width: 100%;
        min-width: 0;
        border-collapse: separate;
    }

    .resident-table thead {
        display: none;
    }

    .resident-table tbody {
        display: grid;
        gap: 11px;
        width: 100%;
    }

    .resident-table tbody tr:not(.resident-empty-row) {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 4px 11px;
        border: 1px solid var(--rp-line);
        border-radius: 13px;
        background: #fff;
    }

    .resident-table tbody tr:hover {
        background: #FBFCFA;
    }

    .resident-table td {
        display: grid;
        grid-template-columns: minmax(88px, 34%) minmax(0, 1fr);
        align-items: center;
        gap: 7px;
        width: 100%;
        min-width: 0;
        padding: 10px 0;
        border: 0;
        border-bottom: 1px solid #EEF1ED;
        font-size: 11px;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .resident-table td:last-child {
        border-bottom: 0;
    }

    .resident-table td::before {
        color: #89958D;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
    }

    .resident-table td:nth-child(1)::before { content: "Penghuni"; }
    .resident-table td:nth-child(2)::before { content: "Kamar"; }
    .resident-table td:nth-child(3)::before { content: "Telepon"; }
    .resident-table td:nth-child(4)::before { content: "Tanggal Masuk"; }
    .resident-table td:nth-child(5)::before { content: "Durasi"; }
    .resident-table td:nth-child(6)::before { content: "Status"; }
    .resident-table td:nth-child(7)::before { content: "Aksi"; }

    .resident-person {
        justify-content: flex-end;
        min-width: 0;
        text-align: right;
    }

    .resident-person-info {
        min-width: 0;
    }

    .resident-person strong,
    .resident-person small {
        overflow-wrap: anywhere;
    }

    .resident-room {
        justify-content: flex-end;
    }

    .resident-room-type {
        text-align: right;
    }

    .resident-actions {
        justify-content: flex-end;
    }

    .resident-empty-row {
        display: block;
        width: 100%;
        border: 0;
    }

    .resident-table td[colspan] {
        display: block;
        border: 0;
        text-align: center;
    }

    .resident-table td[colspan]::before {
        display: none;
    }

    .resident-empty {
        padding: 28px 8px;
    }

    .resident-table-footer {
        padding: 12px 14px;
        font-size: 10px;
    }

    .resident-modal-backdrop {
        align-items: center;
        padding: 12px;
    }

    .resident-modal {
        width: 100%;
        max-width: 100%;
        max-height: 88dvh;
        padding: 17px;
        border-radius: 16px;
    }

    .resident-form-grid,
    .resident-detail-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    .resident-form-group.full {
        grid-column: 1 / -1;
    }
}

/* HP */
@media (max-width: 600px) {
    .resident-page {
        position: relative;
        left: auto;
        right: auto;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    .resident-heading {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        width: 100%;
        padding: 22px 17px;
        margin-bottom: 18px;
    }

    .resident-heading-text {
        width: 100%;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .resident-eyebrow {
        font-size: 9px;
        letter-spacing: 1.5px;
        margin-bottom: 9px;
    }

    .resident-heading h2 {
        font-size: 24px;
        line-height: 1.3;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .resident-heading p {
        font-size: 12px;
        line-height: 1.7;
    }

    .resident-heading .resident-primary-btn {
        width: 100%;
        min-height: 45px;
    }

    /* Statistik */
    .resident-stats {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 10px;
        width: 100%;
        margin-bottom: 16px;
    }

    .resident-stat-card {
        display: flex;
        flex-direction: row;
        align-items: center;
        width: 100%;
        min-height: 85px;
        padding: 14px;
    }

    .resident-stat-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
    }

    .resident-stat-info {
        flex: 1;
        min-width: 0;
    }

    .resident-stat-info span {
        font-size: 11px;
    }

    .resident-stat-info strong {
        font-size: 22px;
    }

    .resident-stat-info small {
        font-size: 10px;
    }

    /* Panel */
    .resident-panel {
        width: 100%;
        min-width: 0;
        border-radius: 14px;
    }

    .resident-panel-heading {
        align-items: flex-start;
        padding: 16px 13px;
    }

    .resident-panel-heading h3 {
        font-size: 14px;
    }

    .resident-panel-heading p {
        font-size: 11px;
    }

    /* Filter */
    .resident-filter-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 8px;
        padding: 0 13px 14px;
    }

    .resident-search {
        grid-column: 1 / -1;
        width: 100%;
    }

    .resident-status-filter {
        width: 100%;
        min-width: 0;
        flex: initial;
    }

    .resident-filter-btn,
    .resident-reset-btn {
        width: 100%;
        min-width: 0;
        padding: 0 8px;
        font-size: 10px;
    }

    /* Kartu data */
    .resident-table-wrap {
        width: 100%;
        min-width: 0;
        overflow: visible;
        padding: 0 10px;
    }

    .resident-table {
        display: block;
        width: 100%;
        min-width: 0;
    }

    .resident-table tbody tr:not(.resident-empty-row) {
        width: 100%;
        min-width: 0;
        padding: 5px 10px;
    }

    .resident-table td {
        grid-template-columns: minmax(85px, 35%) minmax(0, 1fr);
        gap: 8px;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .resident-person {
        justify-content: flex-start;
        text-align: left;
    }

    .resident-room {
        justify-content: flex-start;
    }

    .resident-room-type {
        text-align: left;
    }

    .resident-actions {
        justify-content: flex-start;
    }

    /* Modal */
    .resident-modal-backdrop {
        padding: 10px;
    }

    .resident-modal {
        width: 100%;
        max-width: 100%;
        max-height: 88dvh;
        padding: 16px;
    }
}

/* HP KECIL */
@media (max-width: 430px) {
    .resident-heading {
        padding: 20px 15px;
    }

    .resident-heading h2 {
        font-size: 23px;
    }

    .resident-heading p {
        font-size: 11px;
    }

    .resident-stat-card {
        align-items: center;
        flex-direction: row;
        min-height: 85px;
        padding: 12px;
    }

    .resident-stat-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
        font-size: 16px;
    }

    .resident-stat-info strong {
        font-size: 21px;
    }

    .resident-stat-info span {
        font-size: 10px;
    }

    .resident-stat-info small {
        font-size: 9px;
    }

    .resident-table tbody tr:not(.resident-empty-row) {
        padding: 3px 9px;
    }

    .resident-table td {
        grid-template-columns: minmax(75px, 32%) minmax(0, 1fr);
        gap: 5px;
        font-size: 10px;
    }

    .resident-table td::before {
        font-size: 9px;
    }

    .resident-avatar {
        width: 31px;
        height: 31px;
        flex-basis: 31px;
    }

    .resident-person strong {
        font-size: 10px;
    }

    .resident-person small {
        font-size: 9px;
    }

    .resident-form-grid,
    .resident-detail-grid {
        grid-template-columns: 1fr;
    }

    .resident-form-group.full {
        grid-column: auto;
    }

    .resident-modal-header h3 {
        font-size: 18px;
    }

    .resident-modal-footer {
        gap: 7px;
    }

    .resident-modal-footer button {
        flex: 1;
        padding: 0 9px;
        font-size: 11px;
    }
}

/* HP SANGAT KECIL */
@media (max-width: 380px) {
    .resident-filter-form {
        grid-template-columns: minmax(0, 1fr);
    }

    .resident-search {
        grid-column: auto;
    }

    .resident-status-filter,
    .resident-filter-btn,
    .resident-reset-btn {
        width: 100%;
    }

    .resident-panel-heading {
        flex-wrap: wrap;
    }

    .resident-total-badge {
        white-space: nowrap;
    }

    .resident-table td {
        grid-template-columns: minmax(72px, 32%) minmax(0, 1fr);
    }
}

/* HP SANGAT SEMPIT */
@media (max-width: 350px) {
    .resident-heading {
        padding: 18px 13px;
    }

    .resident-heading h2 {
        font-size: 21px;
    }

    .resident-stat-card {
        padding: 10px;
    }

    .resident-table td {
        grid-template-columns: minmax(65px, 30%) minmax(0, 1fr);
        gap: 5px;
    }

    .resident-panel-heading {
        gap: 8px;
    }
}
</style>
@endpush

@push('scripts')
<script>
const residentData = @json($penghuni->values());

const residentFormModal = document.getElementById('residentFormModal');
const residentDetailModal = document.getElementById('residentDetailModal');
const residentForm = document.getElementById('residentForm');

const residentFields = {
    name: document.getElementById('residentName'),
    email: document.getElementById('residentEmail'),
    phone: document.getElementById('residentPhone'),
    room: document.getElementById('residentRoom'),
    joinDate: document.getElementById('residentJoinDate'),
    duration: document.getElementById('residentDuration'),
    status: document.getElementById('residentStatus')
};

const storeResidentUrl = @json(route('petugas.penghuni.store'));
const updateResidentBaseUrl = @json(url('/petugas/penghuni'));

function setResidentBodyLock(locked) {
    document.body.style.overflow = locked ? 'hidden' : '';
}

function openResidentForm() {
    residentForm.reset();

    residentForm.action = storeResidentUrl;
    document.getElementById('residentMethod').value = 'POST';
    document.getElementById('residentFormTitle').textContent = 'Tambah Penghuni';
    document.getElementById('residentSubmitBtn').innerHTML =
        '<i class="bi bi-check-lg"></i> Simpan Data';

    residentFields.status.value = 'aktif';
    residentFields.joinDate.max = new Date().toISOString().split('T')[0];

    closeResidentDetail();
    residentFormModal.classList.add('show');
    setResidentBodyLock(true);
}

function closeResidentForm() {
    residentFormModal.classList.remove('show');
    setResidentBodyLock(residentDetailModal.classList.contains('show'));
}

function editResident(id) {
    const resident = residentData.find(item => Number(item.id) === Number(id));

    if (!resident) {
        alert('Data penghuni tidak ditemukan.');
        return;
    }

    residentForm.reset();

    residentForm.action = updateResidentBaseUrl + '/' + resident.id;
    document.getElementById('residentMethod').value = 'PUT';
    document.getElementById('residentFormTitle').textContent = 'Edit Penghuni';
    document.getElementById('residentSubmitBtn').innerHTML =
        '<i class="bi bi-check-lg"></i> Simpan Perubahan';

    residentFields.name.value = resident.name || '';
    residentFields.email.value = resident.email || '';
    residentFields.phone.value = resident.phone || '';
    residentFields.room.value = resident.kamar_id || '';

    residentFields.joinDate.value = resident.tanggal_masuk
        ? String(resident.tanggal_masuk).substring(0, 10)
        : '';

    residentFields.duration.value = resident.durasi || '';
    residentFields.status.value =
        resident.status === 'nonaktif' ? 'nonaktif' : 'aktif';

    closeResidentDetail();
    residentFormModal.classList.add('show');
    setResidentBodyLock(true);
}

function showResidentDetail(id) {
    const resident = residentData.find(item => Number(item.id) === Number(id));

    if (!resident) {
        alert('Data penghuni tidak ditemukan.');
        return;
    }

    document.getElementById('detailAvatar').textContent =
        (resident.name || 'P').charAt(0).toUpperCase();

    document.getElementById('detailName').textContent = resident.name || '-';
    document.getElementById('detailEmail').textContent = resident.email || '-';
    document.getElementById('detailPhone').textContent = resident.phone || '-';
    document.getElementById('detailRoom').textContent = resident.nomor_kamar || '-';
    document.getElementById('detailRoomType').textContent = resident.tipe_kamar || '-';
    document.getElementById('detailJoinDate').textContent =
        formatResidentDate(resident.tanggal_masuk);
    document.getElementById('detailEndDate').textContent =
        formatResidentDate(resident.tanggal_keluar);
    document.getElementById('detailDuration').textContent =
        resident.durasi !== null && resident.durasi !== undefined
            ? resident.durasi + ' bulan'
            : '-';

    const statusElement = document.getElementById('detailStatus');
    statusElement.className = 'resident-status ' + (resident.status || 'nonaktif');
    statusElement.innerHTML =
        '<span></span>' + (resident.status_label || '-');

    document.getElementById('detailEditButton').onclick = function () {
        editResident(resident.id);
    };

    residentDetailModal.classList.add('show');
    setResidentBodyLock(true);
}

function closeResidentDetail() {
    residentDetailModal.classList.remove('show');
    setResidentBodyLock(residentFormModal.classList.contains('show'));
}

function formatResidentDate(dateValue) {
    if (!dateValue) return '-';

    const date = new Date(String(dateValue).substring(0, 10) + 'T00:00:00');

    if (Number.isNaN(date.getTime())) return '-';

    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    }).format(date);
}

// Tutup modal jika area luar modal diklik.
[residentFormModal, residentDetailModal].forEach(modal => {
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.remove('show');

            setResidentBodyLock(
                residentFormModal.classList.contains('show') ||
                residentDetailModal.classList.contains('show')
            );
        }
    });
});

// Tutup modal menggunakan tombol Escape.
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeResidentForm();
        closeResidentDetail();
    }
});

// Validasi sebelum data dikirim ke server.
residentForm.addEventListener('submit', function (event) {
    const name = residentFields.name.value.trim();
    const phone = residentFields.phone.value.trim();
    const email = residentFields.email.value.trim();
    const room = residentFields.room.value;
    const joinDate = residentFields.joinDate.value;
    const duration = residentFields.duration.value;

    if (name.length < 3) {
        event.preventDefault();
        alert('Nama penghuni minimal 3 karakter.');
        residentFields.name.focus();
        return;
    }

    if (!email) {
        event.preventDefault();
        alert('Email wajib diisi.');
        residentFields.email.focus();
        return;
    }

    if (!/^(08|628|\+628)[0-9]{8,13}$/.test(phone)) {
        event.preventDefault();
        alert('Masukkan nomor telepon Indonesia yang valid.');
        residentFields.phone.focus();
        return;
    }

    if (!room) {
        event.preventDefault();
        alert('Silakan pilih kamar terlebih dahulu.');
        residentFields.room.focus();
        return;
    }

    if (!joinDate) {
        event.preventDefault();
        alert('Tanggal masuk wajib diisi.');
        residentFields.joinDate.focus();
        return;
    }

    if (!duration) {
        event.preventDefault();
        alert('Silakan pilih durasi sewa.');
        residentFields.duration.focus();
    }
});
</script>
@endpush
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
