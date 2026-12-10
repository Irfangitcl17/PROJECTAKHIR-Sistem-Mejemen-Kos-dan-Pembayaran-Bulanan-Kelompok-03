
@extends('layouts.admin')

@section('page-title', 'Pengajuan Kontrak')
@section('page-subtitle', 'Kelola pengajuan perpanjangan dan pemberhentian kontrak penghuni.')

@section('content')
<div class="contract-request-page">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <span>Perpanjangan Menunggu</span>
            <strong>{{ $statistik['perpanjangan_menunggu'] }}</strong>
        </div>
        <div class="stat-card">
            <span>Perpanjangan Disetujui</span>
            <strong>{{ $statistik['perpanjangan_disetujui'] }}</strong>
        </div>
        <div class="stat-card">
            <span>Pemberhentian Menunggu</span>
            <strong>{{ $statistik['pemberhentian_menunggu'] }}</strong>
        </div>
        <div class="stat-card">
            <span>Pemberhentian Disetujui</span>
            <strong>{{ $statistik['pemberhentian_disetujui'] }}</strong>
        </div>
    </div>

    <section class="request-section">
        <div class="section-heading">
            <div>
                <h4>Pengajuan Perpanjangan</h4>
                <p>Pengajuan penambahan masa sewa dari penghuni.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Kontrak Berakhir</th>
                        <th>Durasi Tambahan</th>
                        <th>Tanggal Akhir Diajukan</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perpanjangan as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->user?->name ?? '-' }}</strong>
                                <small>{{ $item->user?->email ?? '-' }}</small>
                            </td>
                            <td>
                                {{ $item->contract?->kamar?->nomor_kamar ?? '-' }}
                                <small>{{ $item->contract?->kamar?->tipe ?? '' }}</small>
                            </td>
                            <td>
                                {{ $item->tanggal_akhir_sebelumnya
                                    ? \Illuminate\Support\Carbon::parse($item->tanggal_akhir_sebelumnya)->format('d/m/Y')
                                    : '-' }}
                            </td>
                            <td>{{ $item->durasi_bulan }} bulan</td>
                            <td>
                                {{ $item->tanggal_akhir_diajukan
                                    ? \Illuminate\Support\Carbon::parse($item->tanggal_akhir_diajukan)->format('d/m/Y')
                                    : '-' }}
                            </td>
                            <td>
                                <span class="status status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <span>{{ $item->catatan_penghuni ?: '-' }}</span>
                                @if($item->catatan_admin)
                                    <small>Owner: {{ $item->catatan_admin }}</small>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'menunggu')
                                    <div class="action-forms">
                                        <form method="POST"
                                            action="{{ route('admin.pengajuan-kontrak.perpanjangan.setujui', $item) }}"
                                            onsubmit="return confirm('Setujui pengajuan perpanjangan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-approve" type="submit">Setujui</button>
                                        </form>

                                        <form method="POST"
                                            action="{{ route('admin.pengajuan-kontrak.perpanjangan.tolak', $item) }}"
                                            class="reject-form">
                                            @csrf
                                            @method('PATCH')
                                            <textarea name="catatan_admin" placeholder="Alasan penolakan..." required minlength="5"></textarea>
                                            <button class="btn btn-reject" type="submit">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <small>
                                        Diproses oleh: {{ $item->diprosesOleh?->name ?? '-' }}
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-row">Belum ada pengajuan perpanjangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $perpanjangan->links() }}
    </section>

    <section class="request-section">
        <div class="section-heading">
            <div>
                <h4>Pengajuan Pemberhentian</h4>
                <p>Pengajuan penghuni yang ingin mengakhiri masa tinggal.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Tanggal Keluar</th>
                        <th>Alasan</th>
                        <th>Sisa Kewajiban Saat Pengajuan</th>
                        <th>Status</th>
                        <th>Catatan Owner</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pemberhentian as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->user?->name ?? '-' }}</strong>
                                <small>{{ $item->user?->email ?? '-' }}</small>
                            </td>
                            <td>
                                {{ $item->contract?->kamar?->nomor_kamar ?? '-' }}
                                <small>{{ $item->contract?->kamar?->tipe ?? '' }}</small>
                            </td>
                            <td>
                                {{ $item->tanggal_pengajuan_keluar
                                    ? \Illuminate\Support\Carbon::parse($item->tanggal_pengajuan_keluar)->format('d/m/Y')
                                    : '-' }}
                            </td>
                            <td>{{ $item->alasan_penghentian }}</td>
                            <td>
                                Rp {{ number_format((int) $item->sisa_kewajiban, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="status status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>{{ $item->catatan_admin ?: '-' }}</td>
                            <td>
                                @if($item->status === 'menunggu')
                                    <div class="action-forms">
                                        <form method="POST"
                                            action="{{ route('admin.pengajuan-kontrak.pemberhentian.setujui', $item) }}"
                                            onsubmit="return confirm('Setujui pengajuan pemberhentian ini? Penghuni belum langsung dikeluarkan.')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-approve" type="submit">Setujui</button>
                                        </form>

                                        <form method="POST"
                                            action="{{ route('admin.pengajuan-kontrak.pemberhentian.tolak', $item) }}"
                                            class="reject-form">
                                            @csrf
                                            @method('PATCH')
                                            <textarea name="catatan_admin" placeholder="Alasan penolakan..." required minlength="5"></textarea>
                                            <button class="btn btn-reject" type="submit">Tolak</button>
                                        </form>
                                    </div>
                                @elseif($item->status === 'disetujui')
                                    <form method="POST"
                                        action="{{ route('admin.pengajuan-kontrak.pemberhentian.selesaikan', $item) }}"
                                        class="finish-form"
                                        onsubmit="return confirm('Selesaikan checkout penghuni ini? Pastikan kondisi kamar dan potongan deposit sudah benar.')">
                                        @csrf
                                        @method('PATCH')

                                        <label>Kondisi akhir kamar</label>
                                        <input type="text" name="kondisi_akhir" value="baik" required>

                                        <label>Potongan kerusakan (Rp)</label>
                                        <input type="number" name="potongan_kerusakan" min="0" value="0">

                                        <label>Catatan potongan</label>
                                        <textarea name="catatan_potongan" placeholder="Opsional"></textarea>

                                        <label>Status kamar setelah checkout</label>
                                        <select name="status_kamar" required>
                                            <option value="tersedia">Tersedia</option>
                                            <option value="perbaikan">Perbaikan</option>
                                        </select>

                                        <button class="btn btn-finish" type="submit">Selesaikan Checkout</button>
                                        <small>Hanya bisa dilakukan setelah tanggal keluar tiba dan kewajiban sewa lunas.</small>
                                    </form>
                                @else
                                    <small>
                                        Diproses oleh: {{ $item->diprosesOleh?->name ?? '-' }}
                                        @if($item->diselesaikan_at)
                                            <br>Selesai: {{ $item->diselesaikan_at->format('d/m/Y H:i') }}
                                        @endif
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-row">Belum ada pengajuan pemberhentian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pemberhentian->links() }}
    </section>
</div>
@endsection

@push('styles')
<style>
.contract-request-page {
    color: #24483D;
}
.contract-request-page .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 24px;
}
.contract-request-page .stat-card,
.contract-request-page .request-section {
    background: #fff;
    border: 1px solid #e8e5dc;
    border-radius: 12px;
    padding: 18px;
}
.contract-request-page .stat-card span {
    display: block;
    color: #777;
    font-size: 13px;
    margin-bottom: 8px;
}
.contract-request-page .stat-card strong {
    font-size: 26px;
    color: #24483D;
}
.contract-request-page .request-section {
    margin-bottom: 24px;
}
.contract-request-page .section-heading {
    margin-bottom: 16px;
}
.contract-request-page .section-heading h4 {
    margin: 0 0 5px;
    font-weight: 700;
    color: #24483D;
}
.contract-request-page .section-heading p {
    margin: 0;
    color: #777;
    font-size: 13px;
}
.contract-request-page table {
    min-width: 1050px;
    font-size: 13px;
}
.contract-request-page thead th {
    color: #24483D;
    background: #F5F3EB;
    white-space: nowrap;
}
.contract-request-page td small {
    display: block;
    color: #777;
    margin-top: 4px;
}
.contract-request-page .status {
    display: inline-block;
    border-radius: 20px;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 700;
    text-transform: capitalize;
    white-space: nowrap;
}
.contract-request-page .status-menunggu {
    color: #856404;
    background: #fff3cd;
}
.contract-request-page .status-disetujui {
    color: #155724;
    background: #d4edda;
}
.contract-request-page .status-ditolak {
    color: #721c24;
    background: #f8d7da;
}
.contract-request-page .status-selesai {
    color: #24483D;
    background: #dcebe4;
}
.contract-request-page .action-forms {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 170px;
}
.contract-request-page .btn {
    border: 0;
    border-radius: 7px;
    padding: 7px 11px;
    font-size: 12px;
    font-weight: 600;
}
.contract-request-page .btn-approve {
    color: #fff;
    background: #24483D;
}
.contract-request-page .btn-reject {
    color: #fff;
    background: #a94442;
}
.contract-request-page .btn-finish {
    color: #fff;
    background: #9a7445;
    width: 100%;
    margin-top: 8px;
}
.contract-request-page textarea,
.contract-request-page input,
.contract-request-page select {
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 7px;
    font-size: 12px;
    margin: 4px 0 7px;
}
.contract-request-page textarea {
    min-height: 55px;
    resize: vertical;
}
.contract-request-page .finish-form {
    min-width: 175px;
}
.contract-request-page .finish-form label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    margin-top: 5px;
}
.contract-request-page .empty-row {
    text-align: center;
    padding: 25px;
    color: #888;
}
@media (max-width: 900px) {
    .contract-request-page .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 500px) {
    .contract-request-page .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush
