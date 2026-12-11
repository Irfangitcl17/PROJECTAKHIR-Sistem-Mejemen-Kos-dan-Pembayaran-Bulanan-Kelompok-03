@extends('layouts.admin')

@section('title', 'Jadwal Piket & Kebersihan Petugas')
@section('page-title', 'Jadwal Piket Petugas')
@section('page-subtitle', 'Atur jadwal piket dan pantau checklist kebersihan petugas kos')

@section('content')
@php
    $statusLabels = [
        'dijadwalkan' => 'Dijadwalkan',
        'dikerjakan' => 'Sedang Dikerjakan',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    $statusColors = [
        'dijadwalkan' => 'scheduled',
        'dikerjakan' => 'progress',
        'selesai' => 'completed',
        'dibatalkan' => 'cancelled',
    ];
@endphp

<div class="cleaning-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">OPERASIONAL KOSHAVEN</span>
            <h1>Jadwal & Checklist Kebersihan</h1>
            <p>Atur jadwal kebersihan dan pantau pekerjaan petugas kos.</p>
        </div>

        <button type="button" class="btn-primary" onclick="openCreateModal()">
            <i class="bi bi-plus-lg"></i>
            Buat Jadwal
        </button>
    </div>

    @if(session('success'))
        <div class="alert-message success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-message error">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-message error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-calendar-week"></i></div>
            <div>
                <span>Total Jadwal</span>
                <h2>{{ $totalJadwal ?? 0 }}</h2>
                <small>Seluruh jadwal kebersihan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-calendar-check"></i></div>
            <div>
                <span>Dijadwalkan</span>
                <h2>{{ $jadwalDijadwalkan ?? 0 }}</h2>
                <small>Menunggu pengerjaan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-arrow-repeat"></i></div>
            <div>
                <span>Sedang Dikerjakan</span>
                <h2>{{ $jadwalDikerjakan ?? 0 }}</h2>
                <small>Dalam proses kebersihan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon gold"><i class="bi bi-check-circle"></i></div>
            <div>
                <span>Selesai</span>
                <h2>{{ $jadwalSelesai ?? 0 }}</h2>
                <small>Pekerjaan telah diselesaikan</small>
            </div>
        </div>
    </div>

    {{-- DAFTAR JADWAL --}}
    <div class="content-card">
        <div class="card-heading">
            <div>
                <h3>Daftar Jadwal Kebersihan</h3>
                <p>Kelola dan pantau seluruh kegiatan kebersihan.</p>
            </div>
            <span class="total-label">
                {{ $jadwals->total() }} Jadwal
            </span>
        </div>

        {{-- FILTER --}}
        <form method="GET" action="{{ route('admin.jadwal-kebersihan.index') }}" class="filter-form">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul, area, atau petugas..."
                >
            </div>

            <select name="status" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-filter">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.jadwal-kebersihan.index') }}" class="btn-reset">
                    Reset
                </a>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="table-responsive">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>JADWAL</th>
                        <th>AREA</th>
                        <th>PETUGAS</th>
                        <th>TANGGAL & WAKTU</th>
                        <th>CHECKLIST</th>
                        <th>STATUS</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr>
                            <td>
                                <div class="schedule-title">
                                    <strong>{{ $jadwal->judul }}</strong>
                                    <small>
                                        {{ $jadwal->kamar ? 'Kamar ' . $jadwal->kamar->nomor_kamar : 'Area umum' }}
                                    </small>
                                </div>
                            </td>

                            <td>{{ $jadwal->area }}</td>

                            <td>
                                <div class="staff-info">
                                    <div class="staff-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <span>{{ $jadwal->petugas->name ?? 'Belum ditentukan' }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="date-info">
                                    <strong>{{ $jadwal->tanggal->format('d M Y') }}</strong>
                                    <small>
                                        {{ $jadwal->waktu_mulai ? substr($jadwal->waktu_mulai, 0, 5) : '--:--' }}
                                        -
                                        {{ $jadwal->waktu_selesai ? substr($jadwal->waktu_selesai, 0, 5) : '--:--' }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                @php
                                    $jumlahChecklist = $jadwal->checklists->count();
                                    $jumlahSelesai = $jadwal->checklists->where('selesai', true)->count();
                                @endphp

                                <div class="check-progress">
                                    <strong>{{ $jumlahSelesai }}/{{ $jumlahChecklist }}</strong>
                                    <div class="progress-track">
                                        <div class="progress-fill"
                                            style="width: {{ $jumlahChecklist > 0 ? ($jumlahSelesai / $jumlahChecklist) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusColors[$jadwal->status] ?? '' }}">
                                    {{ $statusLabels[$jadwal->status] ?? ucfirst($jadwal->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <button type="button"
                                        class="action-btn detail"
                                        title="Lihat detail"
                                        onclick="showDetail({{ $jadwal->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    @if(!in_array($jadwal->status, ['selesai', 'dibatalkan']))
                                        <button type="button"
                                            class="action-btn edit"
                                            title="Edit jadwal"
                                            onclick="openEditModal({{ $jadwal->id }})">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form method="POST"
                                            action="{{ route('admin.jadwal-kebersihan.destroy', $jadwal->id) }}"
                                            onsubmit="return confirm('Yakin ingin membatalkan jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete" title="Batalkan jadwal">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <script type="application/json" id="schedule-data-{{ $jadwal->id }}">
                            {!! json_encode([
                                'id' => $jadwal->id,
                                'judul' => $jadwal->judul,
                                'area' => $jadwal->area,
                                'kamar_id' => $jadwal->kamar_id,
                                'petugas_id' => $jadwal->petugas_id,
                                'instruksi' => $jadwal->instruksi,
                                'tanggal' => $jadwal->tanggal->format('Y-m-d'),
                                'waktu_mulai' => $jadwal->waktu_mulai ? substr($jadwal->waktu_mulai, 0, 5) : '',
                                'waktu_selesai' => $jadwal->waktu_selesai ? substr($jadwal->waktu_selesai, 0, 5) : '',
                                'status' => $jadwal->status,
                                'catatan_petugas' => $jadwal->catatan_petugas,
                                'petugas' => $jadwal->petugas->name ?? 'Belum ditentukan',
                                'checklists' => $jadwal->checklists->map(fn($item) => [
                                    'nama_tugas' => $item->nama_tugas,
                                    'selesai' => $item->selesai,
                                    'catatan' => $item->catatan,
                                ])->values(),
                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
                        </script>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-calendar-x"></i>
                                    <strong>Belum ada jadwal kebersihan</strong>
                                    <span>Buat jadwal baru untuk mulai mengatur kegiatan kebersihan.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $jadwals->links() }}
        </div>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT --}}
<div class="modal-overlay" id="scheduleModal">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <span class="eyebrow">PENGELOLAAN KEBERSIHAN</span>
                <h3 id="modalTitle">Buat Jadwal Baru</h3>
            </div>
            <button type="button" class="modal-close" onclick="closeModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form method="POST" id="scheduleForm" action="{{ route('admin.jadwal-kebersihan.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Judul Jadwal <span>*</span></label>
                        <input type="text" name="judul" id="judul" maxlength="150"
                            placeholder="Contoh: Pembersihan kamar A-01" required>
                    </div>

                    <div class="form-group">
                        <label>Area Kebersihan <span>*</span></label>
                        <input type="text" name="area" id="area" maxlength="100"
                            placeholder="Contoh: Kamar, Dapur, Koridor" required>
                    </div>

                    <div class="form-group">
                        <label>Petugas <span>*</span></label>
                        <select name="petugas_id" id="petugas_id" required>
                            <option value="">Pilih petugas</option>
                            @foreach($petugas as $staff)
                                <option value="{{ $staff->id }}">{{ $staff->name }} ({{ $staff->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kamar (Opsional)</label>
                        <select name="kamar_id" id="kamar_id">
                            <option value="">Area umum / Tidak terkait kamar</option>
                            @foreach($kamars as $kamar)
                                <option value="{{ $kamar->id }}">{{ $kamar->nomor_kamar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal <span>*</span></label>
                        <input type="date" name="tanggal" id="tanggal"
                            min="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="form-group">
                        <label>Waktu Mulai</label>
                        <input type="time" name="waktu_mulai" id="waktu_mulai">
                    </div>

                    <div class="form-group">
                        <label>Waktu Selesai</label>
                        <input type="time" name="waktu_selesai" id="waktu_selesai">
                    </div>

                    <div class="form-group full">
                        <label>Instruksi Tambahan</label>
                        <textarea name="instruksi" id="instruksi" rows="3"
                            placeholder="Tuliskan instruksi khusus untuk petugas..."></textarea>
                    </div>
                </div>

                <div class="checklist-editor">
                    <div class="checklist-heading">
                        <div>
                            <h4>Checklist Pekerjaan</h4>
                            <p>Tambahkan tugas yang harus diselesaikan petugas.</p>
                        </div>
                        <button type="button" class="btn-add-task" onclick="addTask()">
                            <i class="bi bi-plus-lg"></i> Tambah Tugas
                        </button>
                    </div>

                    <div id="taskList"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DETAIL --}}
<div class="modal-overlay" id="detailModal">
    <div class="modal-box detail-modal">
        <div class="modal-header">
            <div>
                <span class="eyebrow">INFORMASI JADWAL</span>
                <h3>Detail Kebersihan</h3>
            </div>
            <button type="button" class="modal-close" onclick="closeDetail()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body" id="detailContent"></div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeDetail()">Tutup</button>
        </div>
    </div>
</div>

<style>
    .cleaning-page,
    .modal-overlay {
        --forest: #203d38;
        --forest-light: #31574f;
        --gold: #b99a5d;
        --cream: #f8f7f2;
        --muted: #858b87;
    }

    .cleaning-page {
        color: #283b35;
        padding-bottom: 30px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .eyebrow {
        display: block;
        color: var(--gold);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.6px;
        margin-bottom: 7px;
    }

    .page-heading h1 {
        font-size: 25px;
        font-weight: 750;
        color: var(--forest);
        margin: 0 0 7px;
    }

    .page-heading p,
    .card-heading p {
        color: var(--muted);
        font-size: 13px;
        margin: 0;
    }

    .btn-primary {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border: 0;
        border-radius: 9px;
        background: var(--forest, #203d38);
        color: white;
        padding: 12px 17px;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
        transition: .2s;
        text-decoration: none;
    }

    .btn-primary:hover {
        background: var(--forest-light, #31574f);
        color: white;
        transform: translateY(-1px);
    }

    .alert-message {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-message ul {
        margin: 6px 0 0;
        padding-left: 18px;
    }

    .alert-message.success {
        background: #e9f5ed;
        color: #27643c;
    }

    .alert-message.error {
        background: #fff0ed;
        color: #a33b30;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 23px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        background: white;
        border: 1px solid #eeeee8;
        border-radius: 13px;
        padding: 19px 17px;
        box-shadow: 0 3px 12px rgba(32, 61, 56, .035);
        min-width: 0;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .stat-icon.green { background: #e9f2ed; color: #315e4a; }
    .stat-icon.blue { background: #eaf1f8; color: #50799f; }
    .stat-icon.orange { background: #fff1e3; color: #c17b37; }
    .stat-icon.gold { background: #f8f1df; color: #a58643; }

    .stat-card span {
        display: block;
        color: #78817c;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .stat-card h2 {
        font-size: 24px;
        color: var(--forest);
        font-weight: 750;
        margin: 0 0 3px;
    }

    .stat-card small {
        color: #a0a59f;
        font-size: 10px;
    }

    .content-card {
        background: white;
        border: 1px solid #eeeee8;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(32, 61, 56, .035);
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .card-heading h3 {
        color: var(--forest);
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .total-label {
        background: var(--cream);
        color: var(--forest);
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 19px;
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 9px;
        flex: 1;
        min-width: 180px;
        border: 1px solid #e7e9e4;
        border-radius: 8px;
        padding: 0 12px;
        color: #909991;
    }

    .search-box input {
        width: 100%;
        min-width: 0;
        height: 40px;
        border: 0;
        outline: 0;
        font-size: 12px;
        color: #35443d;
        background: transparent;
    }

    .filter-form select,
    .form-group input,
    .form-group select,
    .form-group textarea {
        border: 1px solid #e4e8e2;
        border-radius: 8px;
        outline: none;
        background: white;
        color: #35443d;
        font-size: 12px;
        padding: 10px 12px;
        width: 100%;
    }

    .filter-form select {
        width: 175px;
        height: 42px;
    }

    .filter-form input:focus,
    .filter-form select:focus,
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--forest-light);
        box-shadow: 0 0 0 3px rgba(49, 87, 79, .08);
    }

    .btn-filter,
    .btn-reset {
        height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border-radius: 8px;
        padding: 0 14px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-filter {
        border: 0;
        background: var(--forest);
        color: white;
    }

    .btn-reset {
        border: 1px solid #e4e8e2;
        color: #68736c;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .schedule-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .schedule-table th {
        background: #fafaf7;
        color: #929990;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        padding: 13px 12px;
        text-align: left;
        white-space: nowrap;
        border-top: 1px solid #f0f0eb;
        border-bottom: 1px solid #eeeeea;
    }

    .schedule-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #f0f1ed;
        color: #58635c;
        font-size: 11px;
        vertical-align: middle;
    }

    .schedule-title strong,
    .date-info strong {
        display: block;
        color: #34483e;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .schedule-title small,
    .date-info small {
        color: #9a9f99;
        font-size: 10px;
    }

    .staff-info {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .staff-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        color: var(--forest);
        background: #edf2ed;
        font-size: 13px;
    }

    .check-progress {
        min-width: 75px;
    }

    .check-progress strong {
        display: block;
        color: var(--forest);
        font-size: 11px;
        margin-bottom: 6px;
    }

    .progress-track {
        width: 65px;
        height: 5px;
        border-radius: 10px;
        overflow: hidden;
        background: #edf0eb;
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
        background: #71957b;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-badge.scheduled { background: #edf2fa; color: #54759c; }
    .status-badge.progress { background: #fff2df; color: #ad752e; }
    .status-badge.completed { background: #e8f4eb; color: #3c8050; }
    .status-badge.cancelled { background: #fbecea; color: #ae5b52; }

    .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .action-buttons form {
        margin: 0;
    }

    .action-btn {
        width: 29px;
        height: 29px;
        display: grid;
        place-items: center;
        border: 0;
        border-radius: 7px;
        cursor: pointer;
        font-size: 12px;
    }

    .action-btn.detail { background: #edf2ed; color: #426b53; }
    .action-btn.edit { background: #f9f1df; color: #9d7a37; }
    .action-btn.delete { background: #fbecea; color: #b45a50; }

    .action-btn:hover { filter: brightness(.95); }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 45px 15px;
        gap: 9px;
        color: #929b93;
    }

    .empty-state i {
        font-size: 32px;
        color: #b7c2b8;
    }

    .empty-state strong {
        color: var(--forest);
        font-size: 13px;
    }

    .empty-state span {
        font-size: 11px;
        text-align: center;
    }

    .pagination-wrapper {
        padding-top: 18px;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: flex-end;
    }

    /* MODAL */
    .modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(20, 34, 29, .55);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        overflow-y: auto;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-box {
        width: 100%;
        max-width: 700px;
        max-height: 92vh;
        overflow-y: auto;
        background: white;
        border-radius: 14px;
        box-shadow: 0 15px 60px rgba(0, 0, 0, .18);
        animation: modalIn .2s ease;
    }

    @keyframes modalIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 21px 24px;
        border-bottom: 1px solid #eff0eb;
    }

    .modal-header h3 {
        margin: 0;
        color: var(--forest);
        font-size: 18px;
        font-weight: 750;
    }

    .modal-close {
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 8px;
        background: #f3f4f0;
        color: #69756d;
        cursor: pointer;
    }

    .modal-body {
        padding: 22px 24px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group {
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #47574e;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .form-group label span {
        color: #c45b4d;
    }

    .form-group input,
    .form-group select {
        height: 42px;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 75px;
    }

    .checklist-editor {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eff0eb;
    }

    .checklist-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 13px;
    }

    .checklist-heading h4 {
        margin: 0 0 5px;
        font-size: 13px;
        color: var(--forest);
        font-weight: 750;
    }

    .checklist-heading p {
        color: #929a93;
        font-size: 10px;
        margin: 0;
    }

    .btn-add-task {
        border: 1px solid #dce5dc;
        background: #f4f8f3;
        color: var(--forest);
        border-radius: 7px;
        padding: 8px 10px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .task-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
    }

    .task-row input {
        flex: 1;
        min-width: 0;
        height: 38px;
        border: 1px solid #e5e9e3;
        border-radius: 7px;
        padding: 0 11px;
        outline: none;
        font-size: 11px;
    }

    .task-row button {
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 7px;
        color: #b45a50;
        background: #fbecea;
        cursor: pointer;
        flex-shrink: 0;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 16px 24px;
        background: #fcfcfa;
        border-top: 1px solid #eff0eb;
    }

    .btn-secondary {
        border: 1px solid #e1e5df;
        background: white;
        color: #69746d;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
    }

    .detail-modal {
        max-width: 560px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .detail-item {
        background: #fafaf7;
        border-radius: 8px;
        padding: 12px;
        min-width: 0;
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-item small {
        display: block;
        color: #929a93;
        font-size: 10px;
        margin-bottom: 6px;
    }

    .detail-item strong {
        color: var(--forest);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .detail-checklist {
        margin-top: 18px;
    }

    .detail-checklist h4 {
        font-size: 13px;
        color: var(--forest);
        margin-bottom: 10px;
    }

    .detail-task {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 9px 0;
        border-bottom: 1px solid #eff0eb;
        font-size: 11px;
        color: #58635c;
    }

    .detail-task i {
        color: #54805f;
    }

    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .cleaning-page {
            padding: 0 0 20px;
        }

        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-heading h1 {
            font-size: 21px;
        }

        .page-heading .btn-primary {
            width: 100%;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .stat-card {
            padding: 13px 10px;
            gap: 9px;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            font-size: 15px;
        }

        .stat-card h2 {
            font-size: 20px;
        }

        .stat-card small {
            font-size: 9px;
        }

        .content-card {
            padding: 15px 11px;
        }

        .card-heading {
            align-items: flex-start;
        }

        .filter-form {
            flex-wrap: wrap;
        }

        .search-box {
            flex-basis: 100%;
        }

        .filter-form select {
            flex: 1;
            width: auto;
            min-width: 0;
        }

        .modal-overlay {
            padding: 9px;
            align-items: flex-start;
        }

        .modal-box {
            margin: 10px 0;
            max-height: calc(100vh - 38px);
        }

        .modal-header,
        .modal-body {
            padding: 17px;
        }

        .modal-footer {
            padding: 13px 17px;
        }
    }

    @media (max-width: 430px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .form-grid,
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full,
        .detail-item.full {
            grid-column: auto;
        }

        .checklist-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .modal-footer button {
            flex: 1;
        }
    }
</style>

<script>
    const storeUrl = @json(route('admin.jadwal-kebersihan.store'));
    const updateUrlTemplate = @json(route('admin.jadwal-kebersihan.update', ['jadwalKebersihan' => '__ID__']));

    function openCreateModal() {
        const form = document.getElementById('scheduleForm');

        form.reset();
        form.action = storeUrl;
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('modalTitle').textContent = 'Buat Jadwal Baru';
        document.getElementById('taskList').innerHTML = '';

        addTask();
        addTask();

        document.getElementById('scheduleModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function openEditModal(id) {
        const element = document.getElementById('schedule-data-' + id);

        if (!element) {
            alert('Data jadwal tidak ditemukan.');
            return;
        }

        const data = JSON.parse(element.textContent);
        const form = document.getElementById('scheduleForm');

        form.action = updateUrlTemplate.replace('__ID__', id);
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('modalTitle').textContent = 'Edit Jadwal Kebersihan';

        document.getElementById('judul').value = data.judul || '';
        document.getElementById('area').value = data.area || '';
        document.getElementById('petugas_id').value = data.petugas_id || '';
        document.getElementById('kamar_id').value = data.kamar_id || '';
        document.getElementById('tanggal').value = data.tanggal || '';
        document.getElementById('waktu_mulai').value = data.waktu_mulai || '';
        document.getElementById('waktu_selesai').value = data.waktu_selesai || '';
        document.getElementById('instruksi').value = data.instruksi || '';

        const taskList = document.getElementById('taskList');
        taskList.innerHTML = '';

        (data.checklists || []).forEach(function(item) {
            addTask(item.nama_tugas);
        });

        if (!data.checklists || data.checklists.length === 0) {
            addTask();
        }

        document.getElementById('scheduleModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function addTask(value = '') {
        const taskList = document.getElementById('taskList');

        if (taskList.children.length >= 30) {
            alert('Maksimal 30 tugas checklist.');
            return;
        }

        const row = document.createElement('div');
        row.className = 'task-row';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'checklists[]';
        input.maxLength = 150;
        input.placeholder = 'Contoh: Menyapu dan mengepel lantai';
        input.required = true;
        input.value = value;

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.title = 'Hapus tugas';
        removeButton.innerHTML = '<i class="bi bi-trash"></i>';
        removeButton.addEventListener('click', function() {
            row.remove();
        });

        row.appendChild(input);
        row.appendChild(removeButton);
        taskList.appendChild(row);
    }

    function closeModal() {
        document.getElementById('scheduleModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function closeDetail() {
        document.getElementById('detailModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function showDetail(id) {
        const element = document.getElementById('schedule-data-' + id);

        if (!element) {
            alert('Data jadwal tidak ditemukan.');
            return;
        }

        const data = JSON.parse(element.textContent);

        const statuses = {
            dijadwalkan: 'Dijadwalkan',
            dikerjakan: 'Sedang Dikerjakan',
            selesai: 'Selesai',
            dibatalkan: 'Dibatalkan'
        };

        const safe = function(value) {
            return String(value ?? '-').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        };

        let checklistHtml = '';

        if (data.checklists && data.checklists.length) {
            checklistHtml = data.checklists.map(function(item) {
                return `
                    <div class="detail-task">
                        <i class="bi ${item.selesai ? 'bi-check-circle-fill' : 'bi-circle'}"></i>
                        <span>${safe(item.nama_tugas)}${item.catatan ? '<br><small>' + safe(item.catatan) + '</small>' : ''}</span>
                    </div>
                `;
            }).join('');
        } else {
            checklistHtml = '<p>Belum ada checklist pekerjaan.</p>';
        }

        document.getElementById('detailContent').innerHTML = `
            <div class="detail-grid">
                <div class="detail-item">
                    <small>Judul Jadwal</small>
                    <strong>${safe(data.judul)}</strong>
                </div>
                <div class="detail-item">
                    <small>Area</small>
                    <strong>${safe(data.area)}</strong>
                </div>
                <div class="detail-item">
                    <small>Petugas</small>
                    <strong>${safe(data.petugas)}</strong>
                </div>
                <div class="detail-item">
                    <small>Status</small>
                    <strong>${safe(statuses[data.status] || data.status)}</strong>
                </div>
                <div class="detail-item">
                    <small>Tanggal</small>
                    <strong>${safe(data.tanggal)}</strong>
                </div>
                <div class="detail-item">
                    <small>Waktu</small>
                    <strong>${safe(data.waktu_mulai || '--:--')} - ${safe(data.waktu_selesai || '--:--')}</strong>
                </div>
                <div class="detail-item full">
                    <small>Instruksi</small>
                    <strong>${safe(data.instruksi || 'Tidak ada instruksi tambahan')}</strong>
                </div>
                <div class="detail-item full">
                    <small>Catatan Petugas</small>
                    <strong>${safe(data.catatan_petugas || 'Belum ada catatan')}</strong>
                </div>
            </div>
            <div class="detail-checklist">
                <h4>Checklist Pekerjaan</h4>
                ${checklistHtml}
            </div>
        `;

        document.getElementById('detailModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    document.getElementById('scheduleModal').addEventListener('click', function(event) {
        if (event.target === this) closeModal();
    });

    document.getElementById('detailModal').addEventListener('click', function(event) {
        if (event.target === this) closeDetail();
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
            closeDetail();
        }
    });

    document.getElementById('scheduleForm').addEventListener('submit', function(event) {
        const tasks = document.querySelectorAll('#taskList input[name="checklists[]"]');
        let valid = tasks.length > 0 && tasks.length <= 30;

        tasks.forEach(function(task) {
            if (!task.value.trim()) {
                valid = false;
                task.style.borderColor = '#c45b4d';
            } else {
                task.style.borderColor = '';
            }
        });

        if (!valid) {
            event.preventDefault();
            alert('Isi minimal satu tugas checklist. Maksimal 30 tugas dan tidak boleh kosong.');
        }
    });
</script>

@endsection
