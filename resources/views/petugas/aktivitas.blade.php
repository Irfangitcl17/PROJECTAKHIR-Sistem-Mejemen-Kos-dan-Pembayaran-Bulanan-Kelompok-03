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
