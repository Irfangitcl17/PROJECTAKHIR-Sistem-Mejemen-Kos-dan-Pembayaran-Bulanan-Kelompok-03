@extends('layouts.petugas')

@section('page-title', 'Jadwal & Checklist Kebersihan')
@section('page-subtitle', 'Kelola dan pantau tugas kebersihan yang diberikan kepada kamu.')

@section('content')

<style>
    .petugas-cleaning {
        color: #263b35;
        padding-bottom: 35px;
    }

    .petugas-cleaning * {
        box-sizing: border-box;
    }

    .cleaning-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 25px;
    }

    .cleaning-header h2 {
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
        color: #203d38;
    }

    .cleaning-header p {
        color: #7b8781;
        font-size: 13px;
        margin: 0;
    }

    .cleaning-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #e7eee9;
        color: #31574f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .cleaning-alert {
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .cleaning-alert.success {
        background: #e8f5ed;
        color: #237447;
        border: 1px solid #cce8d5;
    }

    .cleaning-alert.error {
        background: #fff0ef;
        color: #b43c35;
        border: 1px solid #f2d0cd;
    }

    .cleaning-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 23px;
    }

    .cleaning-stat {
        background: #fff;
        border: 1px solid #e9ece8;
        border-radius: 14px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .cleaning-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .stat-total .cleaning-stat-icon {
        background: #e9efec;
        color: #31574f;
    }

    .stat-scheduled .cleaning-stat-icon {
        background: #fff4df;
        color: #b17a21;
    }

    .stat-progress .cleaning-stat-icon {
        background: #e8efff;
        color: #4568ad;
    }

    .stat-done .cleaning-stat-icon {
        background: #e4f4e9;
        color: #27804a;
    }

    .cleaning-stat small {
        display: block;
        color: #84908a;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .cleaning-stat strong {
        display: block;
        font-size: 23px;
        color: #203d38;
        line-height: 1;
    }

    .cleaning-card {
        background: #fff;
        border: 1px solid #e9ece8;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .cleaning-card-heading {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0ed;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .cleaning-card-heading h3 {
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 5px;
        color: #203d38;
    }

    .cleaning-card-heading p {
        margin: 0;
        color: #87918b;
        font-size: 12px;
    }

    .cleaning-filter {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        padding: 17px 22px;
        border-bottom: 1px solid #edf0ed;
    }

    .cleaning-filter input,
    .cleaning-filter select {
        border: 1px solid #e1e7e2;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 12px;
        outline: none;
        color: #35443d;
        background: #fff;
        min-height: 39px;
    }

    .cleaning-filter input {
        flex: 1;
        min-width: 180px;
    }

    .cleaning-filter input:focus,
    .cleaning-filter select:focus {
        border-color: #31574f;
        box-shadow: 0 0 0 3px rgba(49, 87, 79, .08);
    }

    .cleaning-btn {
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        transition: .2s;
    }

    .cleaning-btn-primary {
        background: #31574f;
        color: #fff;
    }

    .cleaning-btn-primary:hover {
        background: #203d38;
        color: #fff;
    }

    .cleaning-btn-light {
        background: #edf1ee;
        color: #31574f;
    }

    .cleaning-btn-light:hover {
        background: #dfe8e2;
        color: #203d38;
    }

    .cleaning-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .cleaning-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .cleaning-table th {
        background: #fafbf9;
        color: #829087;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 18px;
        text-align: left;
        white-space: nowrap;
    }

    .cleaning-table td {
        padding: 16px 18px;
        border-top: 1px solid #f0f2ef;
        font-size: 12px;
        vertical-align: middle;
        color: #4d5b53;
    }

    .cleaning-table tbody tr:hover {
        background: #fcfdfb;
    }

    .schedule-title {
        font-weight: 700;
        color: #263e36;
        margin-bottom: 4px;
    }

    .schedule-subtitle {
        color: #929b95;
        font-size: 11px;
    }

    .cleaning-status {
        display: inline-flex;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-dijadwalkan {
        color: #9b6b17;
        background: #fff3dc;
    }

    .status-dikerjakan {
        color: #4264a5;
        background: #e9efff;
    }

    .status-selesai {
        color: #267748;
        background: #e5f4e9;
    }

    .status-dibatalkan {
        color: #a13d3d;
        background: #fceaea;
    }

    .progress-track {
        width: 110px;
        height: 6px;
        background: #edf0ed;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 5px;
    }

    .progress-fill {
        height: 100%;
        background: #4c806b;
        border-radius: 20px;
    }

    .progress-label {
        font-size: 10px;
        color: #87918b;
    }

    .cleaning-empty {
        text-align: center;
        padding: 55px 20px;
        color: #87918b;
    }

    .cleaning-empty i {
        font-size: 35px;
        color: #b4c3ba;
        display: block;
        margin-bottom: 12px;
    }

    .cleaning-empty strong {
        display: block;
        color: #43564b;
        margin-bottom: 5px;
        font-size: 14px;
    }

    .cleaning-empty p {
        font-size: 12px;
        margin: 0;
    }

    .cleaning-pagination {
        padding: 17px 22px;
    }

    .schedule-detail {
        padding: 22px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 20px;
    }

    .detail-item {
        background: #f8faf8;
        padding: 13px;
        border-radius: 10px;
        min-width: 0;
    }

    .detail-item small {
        display: block;
        color: #89948d;
        font-size: 10px;
        margin-bottom: 6px;
    }

    .detail-item strong {
        color: #30483d;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .detail-section-title {
        color: #29443a;
        font-size: 13px;
        font-weight: 750;
        margin: 20px 0 12px;
    }

    .checklist-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .checklist-item {
        border: 1px solid #e8ede8;
        border-radius: 11px;
        padding: 14px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .checklist-item.completed {
        background: #f5faf6;
        border-color: #d9ebdc;
    }

    .checklist-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #31574f;
        margin-top: 2px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .checklist-content {
        flex: 1;
        min-width: 0;
    }

    .checklist-content strong {
        font-size: 12px;
        color: #34483d;
        display: block;
        margin-bottom: 7px;
    }

    .checklist-item.completed .checklist-content strong {
        color: #789083;
        text-decoration: line-through;
    }

    .checklist-content textarea,
    .schedule-note textarea {
        width: 100%;
        border: 1px solid #e1e8e2;
        border-radius: 8px;
        padding: 10px;
        font-size: 11px;
        color: #43534a;
        resize: vertical;
        min-height: 55px;
        outline: none;
        background: #fff;
    }

    .checklist-content textarea:focus,
    .schedule-note textarea:focus {
        border-color: #31574f;
    }

    .checklist-save {
        margin-top: 7px;
    }

    .schedule-note {
        margin-top: 20px;
    }

    .schedule-note label {
        display: block;
        font-size: 12px;
        color: #43564b;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .schedule-note .cleaning-btn {
        margin-top: 10px;
    }

    .detail-instruction {
        padding: 13px 15px;
        background: #f8faf8;
        border-left: 3px solid #789b87;
        border-radius: 5px 9px 9px 5px;
        color: #65756a;
        font-size: 12px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .detail-footer {
        display: flex;
        justify-content: flex-end;
        padding: 15px 22px;
        border-top: 1px solid #edf0ed;
    }

    .cleaning-modal {
        position: fixed;
        inset: 0;
        background: rgba(19, 34, 29, .55);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }

    .cleaning-modal.active {
        display: flex;
    }

    .cleaning-modal-content {
        width: 100%;
        max-width: 700px;
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
    }

    .cleaning-modal-header {
        padding: 19px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #edf0ed;
    }

    .cleaning-modal-header h3 {
        font-size: 16px;
        font-weight: 750;
        color: #203d38;
        margin: 0;
    }

    .cleaning-modal-close {
        border: none;
        background: #f0f3f0;
        color: #52645a;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
    }

    @media(max-width: 1100px) {
        .cleaning-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .cleaning-header {
            align-items: center;
        }

        .cleaning-header h2 {
            font-size: 21px;
        }

        .cleaning-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .cleaning-stat {
            padding: 13px;
            gap: 9px;
        }

        .cleaning-stat-icon {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .cleaning-stat strong {
            font-size: 19px;
        }

        .cleaning-card-heading,
        .cleaning-filter {
            padding: 15px;
        }

        .cleaning-filter input,
        .cleaning-filter select {
            width: 100%;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .schedule-detail {
            padding: 16px;
        }
    }

    @media(max-width: 380px) {
        .cleaning-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="petugas-cleaning">

    {{-- HEADER --}}
    <div class="cleaning-header">
        <div>
            <h2>Jadwal & Checklist Kebersihan</h2>
            <p>Kelola dan pantau tugas kebersihan yang diberikan kepada kamu.</p>
        </div>

        <div class="cleaning-header-icon">
            <i class="bi bi-clipboard2-check"></i>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="cleaning-alert success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="cleaning-alert error">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="cleaning-alert error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="cleaning-stats">

        <div class="cleaning-stat stat-total">
            <div class="cleaning-stat-icon">
                <i class="bi bi-calendar-week"></i>
            </div>
            <div>
                <small>Total Jadwal</small>
                <strong>{{ $statistik['total'] ?? 0 }}</strong>
            </div>
        </div>

        <div class="cleaning-stat stat-scheduled">
            <div class="cleaning-stat-icon">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div>
                <small>Dijadwalkan</small>
                <strong>{{ $statistik['dijadwalkan'] ?? 0 }}</strong>
            </div>
        </div>

        <div class="cleaning-stat stat-progress">
            <div class="cleaning-stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <small>Sedang Dikerjakan</small>
                <strong>{{ $statistik['dikerjakan'] ?? 0 }}</strong>
            </div>
        </div>

        <div class="cleaning-stat stat-done">
            <div class="cleaning-stat-icon">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <small>Selesai</small>
                <strong>{{ $statistik['selesai'] ?? 0 }}</strong>
            </div>
        </div>

    </div>

    {{-- DAFTAR JADWAL --}}
    <div class="cleaning-card">

        <div class="cleaning-card-heading">
            <div>
                <h3>Daftar Tugas Kebersihan</h3>
                <p>Jadwal yang ditugaskan oleh Owner kepada kamu.</p>
            </div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('petugas.jadwal-kebersihan.index') }}"
              method="GET"
              class="cleaning-filter">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari judul atau area tugas..."
            >

            <select name="status">
                <option value="">Semua Status</option>
                <option value="dijadwalkan" @selected(request('status') === 'dijadwalkan')>
                    Dijadwalkan
                </option>
                <option value="dikerjakan" @selected(request('status') === 'dikerjakan')>
                    Dikerjakan
                </option>
                <option value="selesai" @selected(request('status') === 'selesai')>
                    Selesai
                </option>
                <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>
                    Dibatalkan
                </option>
            </select>

            <button type="submit" class="cleaning-btn cleaning-btn-primary">
                <i class="bi bi-search"></i>
                Cari
            </button>

            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('petugas.jadwal-kebersihan.index') }}"
                   class="cleaning-btn cleaning-btn-light">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            @endif
        </form>

        {{-- TABEL --}}
        <div class="cleaning-table-wrap">
            <table class="cleaning-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Tugas</th>
                        <th>Area</th>
                        <th>Jadwal</th>
                        <th>Progres Checklist</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jadwals as $index => $jadwal)

                        @php
                            $totalChecklist = $jadwal->checklists->count();

                            $selesaiChecklist = $jadwal->checklists
                                ->where('selesai', true)
                                ->count();

                            $progress = $totalChecklist > 0
                                ? round(($selesaiChecklist / $totalChecklist) * 100)
                                : 0;

                            $statusLabel = [
                                'dijadwalkan' => 'Dijadwalkan',
                                'dikerjakan' => 'Dikerjakan',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ][$jadwal->status] ?? ucfirst($jadwal->status);
                        @endphp

                        <tr>
                            <td>
                                {{ $jadwals->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="schedule-title">
                                    {{ $jadwal->judul }}
                                </div>
                                <div class="schedule-subtitle">
                                    {{ $jadwal->kamar?->nomor_kamar
                                        ? 'Kamar ' . $jadwal->kamar->nomor_kamar
                                        : 'Area umum' }}
                                </div>
                            </td>

                            <td>
                                {{ $jadwal->area }}
                            </td>

                            <td>
                                <div>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $jadwal->tanggal?->format('d M Y') ?? '-' }}
                                </div>
                                <div class="schedule-subtitle mt-1">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $jadwal->waktu_mulai
                                        ? \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i')
                                        : '--:--' }}
                                    -
                                    {{ $jadwal->waktu_selesai
                                        ? \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H:i')
                                        : '--:--' }}
                                </div>
                            </td>

                            <td>
                                <div class="progress-track">
                                    <div class="progress-fill"
                                         style="width: {{ $progress }}%">
                                    </div>
                                </div>

                                <div class="progress-label">
                                    {{ $selesaiChecklist }}/{{ $totalChecklist }} tugas
                                    ({{ $progress }}%)
                                </div>
                            </td>

                            <td>
                                <span class="cleaning-status status-{{ $jadwal->status }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="cleaning-btn cleaning-btn-primary"
                                    onclick="openScheduleDetail({{ $jadwal->id }})">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </button>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="cleaning-empty">
                                    <i class="bi bi-calendar2-x"></i>
                                    <strong>Belum Ada Jadwal Kebersihan</strong>
                                    <p>
                                        Jadwal yang diberikan Owner akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($jadwals->hasPages())
            <div class="cleaning-pagination">
                {{ $jadwals->links() }}
            </div>
        @endif

    </div>

</div>

{{-- MODAL DETAIL JADWAL --}}
<div class="cleaning-modal" id="scheduleDetailModal">

    <div class="cleaning-modal-content">

        <div class="cleaning-modal-header">
            <h3>Detail Jadwal Kebersihan</h3>

            <button type="button"
                    class="cleaning-modal-close"
                    onclick="closeScheduleDetail()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="schedule-detail" id="scheduleDetailContent">
            <div class="cleaning-empty">
                <i class="bi bi-clipboard2"></i>
                <p>Memuat detail jadwal...</p>
            </div>
        </div>

        <div class="detail-footer">
            <button type="button"
                    class="cleaning-btn cleaning-btn-light"
                    onclick="closeScheduleDetail()">
                Tutup
            </button>
        </div>

    </div>
</div>

{{-- DATA JADWAL UNTUK MODAL --}}
@foreach($jadwals as $jadwal)
    @php
        $scheduleData = [
            'id' => $jadwal->id,
            'judul' => $jadwal->judul,
            'area' => $jadwal->area,
            'nomor_kamar' => $jadwal->kamar?->nomor_kamar,
            'tanggal' => $jadwal->tanggal?->format('d M Y'),
            'waktu_mulai' => $jadwal->waktu_mulai,
            'waktu_selesai' => $jadwal->waktu_selesai,
            'instruksi' => $jadwal->instruksi,
            'status' => $jadwal->status,
            'catatan_petugas' => $jadwal->catatan_petugas,
            'checklists' => $jadwal->checklists->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nama_tugas' => $item->nama_tugas,
                    'selesai' => (bool) $item->selesai,
                    'catatan' => $item->catatan,
                ];
            })->values(),
        ];
    @endphp

    <script type="application/json" id="schedule-data-{{ $jadwal->id }}">@json($scheduleData)</script>
@endforeach

<script>
    const checklistUpdateUrl =
        @json(route('petugas.jadwal-kebersihan.checklist.update', [
            'jadwalKebersihan' => '__JADWAL__',
            'checklist' => '__CHECKLIST__'
        ]));

    const noteUpdateUrl =
        @json(route('petugas.jadwal-kebersihan.catatan.update', [
            'jadwalKebersihan' => '__JADWAL__'
        ]));

    const csrfToken = @json(csrf_token());

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function openScheduleDetail(id) {
        const dataElement = document.getElementById('schedule-data-' + id);

        if (!dataElement) {
            return;
        }

        const jadwal = JSON.parse(dataElement.textContent);
        const modal = document.getElementById('scheduleDetailModal');
        const content = document.getElementById('scheduleDetailContent');

        const isLocked = ['selesai', 'dibatalkan'].includes(jadwal.status);

        const statusLabels = {
            dijadwalkan: 'Dijadwalkan',
            dikerjakan: 'Dikerjakan',
            selesai: 'Selesai',
            dibatalkan: 'Dibatalkan'
        };

        let checklistHtml = '';

        if (jadwal.checklists.length > 0) {
            jadwal.checklists.forEach(function (item) {
                checklistHtml += `
                    <div class="checklist-item ${item.selesai ? 'completed' : ''}">
                        <input
                            type="checkbox"
                            id="check-${item.id}"
                            ${item.selesai ? 'checked' : ''}
                            ${isLocked ? 'disabled' : ''}
                            onchange="submitChecklist(${jadwal.id}, ${item.id}, this.checked)"
                        >

                        <div class="checklist-content">
                            <strong>${escapeHtml(item.nama_tugas)}</strong>

                            <form
                                method="POST"
                                action="${checklistUpdateUrl
                                    .replace('__JADWAL__', jadwal.id)
                                    .replace('__CHECKLIST__', item.id)}"
                            >
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                <input type="hidden" name="_method" value="PATCH">
                                <input type="hidden" name="selesai" value="${item.selesai ? 1 : 0}">

                                <textarea
                                    name="catatan"
                                    placeholder="Tambahkan catatan tugas..."
                                    ${isLocked ? 'disabled' : ''}
                                >${escapeHtml(item.catatan || '')}</textarea>

                                ${!isLocked ? `
                                    <button type="submit" class="cleaning-btn cleaning-btn-light checklist-save">
                                        <i class="bi bi-save"></i>
                                        Simpan Catatan
                                    </button>
                                ` : ''}
                            </form>
                        </div>
                    </div>
                `;
            });
        } else {
            checklistHtml = `
                <div class="cleaning-empty">
                    <i class="bi bi-list-check"></i>
                    <strong>Belum Ada Checklist</strong>
                    <p>Owner belum menambahkan rincian tugas untuk jadwal ini.</p>
                </div>
            `;
        }

        content.innerHTML = `
            <div class="detail-grid">
                <div class="detail-item">
                    <small>Nama Tugas</small>
                    <strong>${escapeHtml(jadwal.judul)}</strong>
                </div>

                <div class="detail-item">
                    <small>Area</small>
                    <strong>${escapeHtml(jadwal.area)}</strong>
                </div>

                <div class="detail-item">
                    <small>Kamar</small>
                    <strong>${escapeHtml(jadwal.nomor_kamar ? 'Kamar ' + jadwal.nomor_kamar : 'Area umum')}</strong>
                </div>

                <div class="detail-item">
                    <small>Tanggal</small>
                    <strong>${escapeHtml(jadwal.tanggal || '-')}</strong>
                </div>

                <div class="detail-item">
                    <small>Waktu</small>
                    <strong>${escapeHtml(jadwal.waktu_mulai || '--:--')} - ${escapeHtml(jadwal.waktu_selesai || '--:--')}</strong>
                </div>

                <div class="detail-item">
                    <small>Status</small>
                    <strong>${escapeHtml(statusLabels[jadwal.status] || jadwal.status)}</strong>
                </div>
            </div>

            <div class="detail-section-title">Instruksi Pekerjaan</div>

            <div class="detail-instruction">
                ${escapeHtml(jadwal.instruksi || 'Tidak ada instruksi tambahan.')}
            </div>

            <div class="detail-section-title">
                <i class="bi bi-list-check me-1"></i>
                Checklist Pekerjaan
            </div>

            <div class="checklist-list">
                ${checklistHtml}
            </div>

            <form
                class="schedule-note"
                method="POST"
                action="${noteUpdateUrl.replace('__JADWAL__', jadwal.id)}"
            >
                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                <input type="hidden" name="_method" value="PATCH">

                <label for="catatan-petugas">
                    <i class="bi bi-pencil-square me-1"></i>
                    Catatan Keseluruhan Pekerjaan
                </label>

                <textarea
                    id="catatan-petugas"
                    name="catatan_petugas"
                    placeholder="Tuliskan kondisi atau hasil pekerjaan..."
                    ${isLocked ? 'disabled' : ''}
                >${escapeHtml(jadwal.catatan_petugas || '')}</textarea>

                ${!isLocked ? `
                    <button type="submit" class="cleaning-btn cleaning-btn-primary">
                        <i class="bi bi-save"></i>
                        Simpan Catatan
                    </button>
                ` : ''}
            </form>
        `;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function submitChecklist(jadwalId, checklistId, selesai) {
        const form = document.createElement('form');

        form.method = 'POST';

        form.action = checklistUpdateUrl
            .replace('__JADWAL__', jadwalId)
            .replace('__CHECKLIST__', checklistId);

        const fields = {
            _token: csrfToken,
            _method: 'PATCH',
            selesai: selesai ? 1 : 0,
            catatan: ''
        };

        Object.entries(fields).forEach(function ([name, value]) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
    }

    function closeScheduleDetail() {
        document.getElementById('scheduleDetailModal')
            .classList.remove('active');

        document.body.style.overflow = '';
    }

    document.getElementById('scheduleDetailModal')
        .addEventListener('click', function (event) {
            if (event.target === this) {
                closeScheduleDetail();
            }
        });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeScheduleDetail();
        }
    });
</script>

@endsection
