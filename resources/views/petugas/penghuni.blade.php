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
