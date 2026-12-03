@extends('petugas.partials.layout')
@section('title', 'Dashboard Petugas')
@section('page-title', 'Dashboard Petugas KosHaven')
@section('page-subtitle', 'Ringkasan operasional Penjaga Kos, Pembersih, dan Pengelola Harian')

@section('content')
    <section class="stats-grid">
        <div class="stat-card">
            <small>Status Kamar ({{ $totalKamar }} Total)</small>
            <strong>{{ $kamarTerisi }} Terisi · {{ $kamarTersedia }} Kosong</strong>
            <small style="margin-top:4px;">{{ $kamarBookedDp }} Booked DP · {{ $kamarMaintenance }} Perbaikan</small>
        </div>
        <div class="stat-card">
            <small>Menunggu Verifikasi Bayar</small>
            <strong>{{ $pembayaranMenunggu->count() }}</strong>
            <small style="margin-top:4px;"><a href="{{ route('petugas.pembayaran.index') }}" style="color:var(--gold-light);text-decoration:underline;">Buka Verifikasi &rarr;</a></small>
        </div>
        <div class="stat-card">
            <small>Keluhan Masuk / Diproses</small>
            <strong>{{ $keluhanAktif->count() }}</strong>
            <small style="margin-top:4px;"><a href="{{ route('petugas.aktivitas.index') }}" style="color:var(--gold-light);text-decoration:underline;">Tangani Keluhan &rarr;</a></small>
        </div>
        <div class="stat-card">
            <small>Pengajuan Berhenti &amp; Peninjauan</small>
            <strong>{{ $pemberhentianMenunggu->count() + $peninjauanAktif->count() + $dpLewatJadwal->count() }}</strong>
            <small style="margin-top:4px;"><a href="{{ route('petugas.penghuni.index') }}" style="color:var(--gold-light);text-decoration:underline;">Tinjau Sekarang &rarr;</a></small>
        </div>
    </section>

    <div class="grid-2">
        <!-- 3 PILAR TUGAS PETUGAS -->
        <section class="panel">
            <div class="panel-head">
                <h3><i class="bi bi-fire"></i> Status Dapur Bersama &amp; Gas (Pembersih)</h3>
                <a href="{{ route('petugas.kamar.index') }}#dapur-gas" class="btn btn-outline">Update Dapur/Gas</a>
            </div>
            @if($dapurTerbaru)
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:12px;">
                    <div style="padding:10px;border-radius:10px;background:var(--bg-deep);">
                        <small style="color:var(--muted);">Gas Elpiji</small>
                        <div style="font-weight:700;margin-top:3px;color:{{ $dapurTerbaru->status_gas === 'tersedia' ? 'var(--green)' : 'var(--red)' }};">{{ ucfirst($dapurTerbaru->status_gas) }}</div>
                    </div>
                    <div style="padding:10px;border-radius:10px;background:var(--bg-deep);">
                        <small style="color:var(--muted);">Kompor</small>
                        <div style="font-weight:700;margin-top:3px;">{{ ucfirst(str_replace('_', ' ', $dapurTerbaru->status_kompor)) }}</div>
                    </div>
                    <div style="padding:10px;border-radius:10px;background:var(--bg-deep);">
                        <small style="color:var(--muted);">Kebersihan</small>
                        <div style="font-weight:700;margin-top:3px;">{{ ucfirst(str_replace('_', ' ', $dapurTerbaru->status_kebersihan)) }}</div>
                    </div>
                </div>
                <p style="font-size:12px;color:var(--muted);">Terakhir dicek: {{ $dapurTerbaru->created_at?->format('d/m/Y H:i') }} · {{ $dapurTerbaru->catatan ?: 'Tidak ada catatan khusus.' }}</p>
            @else
                <p style="font-size:13px;color:var(--muted);">Belum ada pencatatan pengecekan dapur &amp; gas. Lakukan inspeksi awal di menu Kamar &amp; Dapur.</p>
            @endif
        </section>

        <!-- PENGAWASAN HUNIAN / PENJAGA KOS -->
        <section class="panel">
            <div class="panel-head">
                <h3><i class="bi bi-eye"></i> Peninjauan Penjaga Kos</h3>
                <a href="{{ route('petugas.penghuni.index') }}" class="btn btn-outline">Kelola Peninjauan</a>
            </div>
            @if($dpLewatJadwal->isNotEmpty())
                <div class="alert alert-error" style="margin-bottom:10px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><strong>{{ $dpLewatJadwal->count() }} user DP belum check-in melewati tanggal penempatan!</strong> Segera lakukan peninjauan.</div>
                </div>
            @endif
            @if($pemberhentianMenunggu->isNotEmpty())
                <p style="font-size:13px;margin-bottom:8px;">
                    <span class="badge badge-yellow">{{ $pemberhentianMenunggu->count() }} Pengajuan Berhenti Ngekos</span> menunggu peninjauan Anda.
                </p>
            @endif
            <p style="font-size:12.5px;color:var(--muted);">
                User aktif: <strong style="color:var(--text);">{{ $penghuniAktif->count() }}</strong> · Menunggu check-in DP: <strong style="color:var(--text);">{{ $dpMenungguPenempatan->count() }}</strong> · Peninjauan aktif: <strong style="color:var(--text);">{{ $peninjauanAktif->count() }}</strong>.
            </p>
        </section>
    </div>

    <!-- KELUHAN TERBARU -->
    <section class="panel">
        <div class="panel-head">
            <h3><i class="bi bi-tools"></i> Keluhan Masuk (Pengelola)</h3>
            <a href="{{ route('petugas.aktivitas.index') }}" class="btn btn-gold">Semua Keluhan &amp; Tugas</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Kamar / Area</th>
                        <th>Keluhan</th>
                        <th>Bukti Foto</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($keluhanAktif->take(5) as $k)
                        <tr>
                            <td><strong>{{ $k->user?->name ?? '-' }}</strong><br><small style="color:var(--muted);">{{ $k->user?->kode_identitas }}</small></td>
                            <td>{{ $k->kamar?->nomor_kamar ?? 'Area Umum / Dapur' }}</td>
                            <td><strong>{{ $k->judul }}</strong><br><small style="color:var(--muted);">{{ $k->deskripsi }}</small></td>
                            <td>
                                @if($k->foto)
                                    <a href="{{ route('keluhan.foto', $k) }}" target="_blank" style="color:var(--gold-light);text-decoration:underline;">Lihat Foto</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td><span class="badge badge-yellow">{{ ucfirst($k->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="color:var(--muted);text-align:center;">Tidak ada keluhan aktif saat ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
