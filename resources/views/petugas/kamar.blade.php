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
                <thead>
                    <tr>
                        <th>Kamar</th>
                        <th>Status</th>
                        <th>Penghuni / DP</th>
                        <th>Kebersihan &amp; Status Kamar</th>
                        <th>Pelunasan DP</th>
                    </tr>
                </thead>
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
