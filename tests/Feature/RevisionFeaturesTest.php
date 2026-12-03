<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Complaint;
use App\Models\DapurLog;
use App\Models\Kamar;
use App\Models\OccupancyReview;
use App\Models\PetugasTask;
use App\Models\Setting;
use App\Models\Tagihan;
use App\Models\TerminationRequest;
use App\Models\User;
use App\Services\TagihanBulananService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RevisionFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_dapat_menggunakan_email_atau_nomor_telepon(): void
    {
        $user = User::factory()->create([
            'email' => 'budi@gmail.com',
            'phone' => '081234567899',
            'password' => Hash::make('Rahasia123'),
            'role' => 'user',
        ]);

        // Login via email
        $this->post(route('login.authenticate'), [
            'login' => 'budi@gmail.com',
            'password' => 'Rahasia123',
        ])->assertRedirect(route('penghuni.dashboard'));

        $this->post(route('logout'));

        // Login via nomor telepon
        $this->post(route('login.authenticate'), [
            'login' => '081234567899',
            'password' => 'Rahasia123',
        ])->assertRedirect(route('penghuni.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_owner_dapat_menambah_owner_lain_dan_user_memiliki_kode_id_unik(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $user = User::factory()->create(['role' => 'user']);

        $this->assertStringStartsWith('OWN-', $owner->kode_identitas);
        $this->assertStringStartsWith('USR-', $user->kode_identitas);

        $this->actingAs($owner)
            ->post(route('admin.pengguna.store'), [
                'name' => 'Owner Kedua',
                'email' => 'owner2@koshaven.test',
                'phone' => '081299998888',
                'password' => 'Password123',
                'role' => 'owner',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'owner2@koshaven.test',
            'role' => 'owner',
        ]);
    }

    public function test_keluhan_wajib_bukti_foto_tersimpan_di_storage_dan_isolasi_keamanan_user(): void
    {
        Storage::fake('public');

        $userA = User::factory()->create(['role' => 'user']);
        $userB = User::factory()->create(['role' => 'user']);
        $petugas = User::factory()->create(['role' => 'petugas']);

        $kamar = Kamar::create([
            'nomor_kamar' => 'A01',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 1,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'terisi',
        ]);

        Booking::create([
            'user_id' => $userA->id,
            'kamar_id' => $kamar->id,
            'tanggal_booking' => today(),
            'tanggal_masuk' => today(),
            'status' => 'disetujui',
        ]);

        // Tanpa foto harus gagal validasi
        $this->actingAs($userA)
            ->post(route('penghuni.kamar.keluhan.store'), [
                'kamar_id' => $kamar->id,
                'kategori' => 'kamar',
                'judul' => 'Lampu mati',
                'deskripsi' => 'Lampu kamar utama mati sejak malam.',
            ])
            ->assertSessionHasErrors('foto');

        // Dengan foto tersimpan di storage public
        $foto = UploadedFile::fake()->image('bukti-lampu.jpg');
        $this->actingAs($userA)
            ->post(route('penghuni.kamar.keluhan.store'), [
                'kamar_id' => $kamar->id,
                'kategori' => 'kamar',
                'judul' => 'Lampu mati',
                'deskripsi' => 'Lampu kamar utama mati sejak malam.',
                'foto' => $foto,
            ])
            ->assertRedirect(route('penghuni.kamar.index'));

        $complaint = Complaint::firstOrFail();
        Storage::disk('public')->assertExists($complaint->foto);

        // User A & Petugas boleh melihat, User B ditolak (403)
        $this->actingAs($userA)->get(route('keluhan.foto', $complaint))->assertOk();
        $this->actingAs($petugas)->get(route('keluhan.foto', $complaint))->assertOk();
        $this->actingAs($userB)->get(route('keluhan.foto', $complaint))->assertForbidden();
    }

    public function test_pengajuan_pemberhentian_ngekos_dan_persetujuan_petugas(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $petugas = User::factory()->create(['role' => 'petugas']);

        $kamar = Kamar::create([
            'nomor_kamar' => 'A02',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 1,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'terisi',
        ]);

        $booking = Booking::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tanggal_booking' => today()->subMonth(),
            'tanggal_masuk' => today()->subMonth(),
            'status' => 'disetujui',
        ]);

        $this->actingAs($user)
            ->post(route('penghuni.kamar.pemberhentian.store'), [
                'tanggal_keluar_rencana' => today()->addDays(5)->toDateString(),
                'alasan' => 'Pindah lokasi kerja ke luar kota.',
            ])
            ->assertRedirect(route('penghuni.kamar.index'));

        $req = TerminationRequest::firstOrFail();
        $this->assertSame('menunggu', $req->status);

        $this->actingAs($petugas)
            ->patch(route('petugas.pemberhentian.review', $req), [
                'keputusan' => 'disetujui',
                'catatan_petugas' => 'Kamar sudah dicek dan bersih.',
            ])
            ->assertRedirect();

        $this->assertSame('disetujui', $req->fresh()->status);
        $this->assertSame('selesai', $booking->fresh()->status);
        $this->assertSame('tersedia', $kamar->fresh()->status);
        $this->assertSame(0, $kamar->fresh()->jumlah_penghuni);
    }

    public function test_atur_tanggal_penempatan_setelah_dp_dan_siklus_tagihan_6_bulan_serta_denda(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);

        $kamar = Kamar::create([
            'nomor_kamar' => 'B02',
            'tipe' => 'double',
            'harga' => 2000000,
            'kapasitas' => 2,
            'jumlah_penghuni' => 0,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'booked_dp',
        ]);

        $booking = Booking::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tanggal_booking' => today(),
            'tanggal_masuk' => today()->addDays(3),
            'nominal_dp' => 600000,
            'siklus_tagihan' => 'per_6_bulan',
            'status' => 'menunggu',
        ]);

        // User lain dilarang ubah jadwal penempatan
        $this->actingAs($otherUser)
            ->patch(route('penghuni.kamar.booking.penempatan', $booking), [
                'tanggal_masuk' => today()->addDays(7)->toDateString(),
            ])
            ->assertForbidden();

        // Pemilik DP boleh menentukan tanggal penempatan & jam kedatangan
        $tanggalBaru = today()->addDays(5)->toDateString();
        $this->actingAs($user)
            ->patch(route('penghuni.kamar.booking.penempatan', $booking), [
                'tanggal_masuk' => $tanggalBaru,
                'jam_kedatangan' => '14:00',
                'kontak_darurat_nama' => 'Siti',
                'kontak_darurat_telepon' => '081111222233',
            ])
            ->assertRedirect(route('penghuni.kamar.index'));

        $this->assertSame($tanggalBaru, $booking->fresh()->tanggal_masuk->toDateString());
        $this->assertSame('14:00', $booking->fresh()->jam_kedatangan);

        // Uji tagihan otomatis siklus 6 bulan + denda keterlambatan
        Setting::setVal('masa_tenggang_hari', '0');
        Setting::setVal('denda_harian', '25000');

        $bookingAktif = Booking::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tanggal_booking' => today()->subDays(15),
            'tanggal_masuk' => today()->subDays(10),
            'siklus_tagihan' => 'per_6_bulan',
            'status' => 'disetujui',
        ]);

        $service = app(TagihanBulananService::class);
        $hasil = $service->terbitkanUntukBooking($bookingAktif);

        $this->assertSame(1, $hasil['dibuat']);
        $tagihan = Tagihan::where('booking_id', $bookingAktif->id)->firstOrFail();
        $this->assertSame(12000000, $tagihan->jumlah);
        $this->assertSame('terlambat', $tagihan->status);
        $this->assertGreaterThan(0, $tagihan->denda);
    }

    public function test_petugas_dapur_gas_peninjauan_penghuni_dan_landing_page_status(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $user = User::factory()->create(['role' => 'user']);

        $kamarTersedia = Kamar::create([
            'nomor_kamar' => 'A03',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 0,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'tersedia',
        ]);

        $kamarTerisi = Kamar::create([
            'nomor_kamar' => 'A04',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 1,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'terisi',
        ]);

        $booking = Booking::create([
            'user_id' => $user->id,
            'kamar_id' => $kamarTerisi->id,
            'tanggal_booking' => today()->subDays(10),
            'tanggal_masuk' => today()->subDays(5),
            'status' => 'disetujui',
        ]);

        // Petugas mencatat status Dapur & Gas
        $this->actingAs($petugas)
            ->post(route('petugas.dapur.store'), [
                'area' => 'Dapur Bersama Lt 1',
                'status_gas' => 'menipis',
                'status_kompor' => 'baik',
                'status_kebersihan' => 'bersih',
                'stok_galon' => 2,
                'biaya_isi_gas' => 25000,
                'catatan' => 'Gas hampir habis, perlu isi ulang besok.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('dapur_logs', [
            'area' => 'Dapur Bersama Lt 1',
            'status_gas' => 'menipis',
            'perlu_tindakan' => true,
        ]);

        // User melihat status dapur & gas di halaman fasilitas
        $this->actingAs($user)
            ->get(route('penghuni.fasilitas.index'))
            ->assertOk()
            ->assertSee('Menipis');

        // Petugas melakukan peninjauan penghuni tidak menempati kamar
        $this->actingAs($petugas)
            ->post(route('petugas.peninjauan.store'), [
                'booking_id' => $booking->id,
                'jenis_temuan' => 'tidak_menempati_kamar',
                'status_tinjauan' => 'sedang_ditinjau',
                'hasil_tinjauan' => 'Kamar kosong lebih dari 5 hari tanpa konfirmasi.',
                'tindakan' => 'Dihubungi via WhatsApp',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('occupancy_reviews', [
            'user_id' => $user->id,
            'kamar_id' => $kamarTerisi->id,
            'jenis_temuan' => 'tidak_menempati_kamar',
        ]);

        // Petugas mencatat aktivitas peran pembersih/penjaga/pengelola
        $this->actingAs($petugas)
            ->post(route('petugas.tugas.store'), [
                'peran_tugas' => 'pembersih',
                'kamar_id' => $kamarTersedia->id,
                'judul' => 'Bersihkan kamar A03',
                'status' => 'selesai',
                'tanggal_tugas' => today()->toDateString(),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('petugas_tasks', [
            'peran_tugas' => 'pembersih',
            'judul' => 'Bersihkan kamar A03',
        ]);

        // Halaman utama menampilkan ringkasan status terisi & tersedia
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kamar Tersedia')
            ->assertSee('Kamar Terisi')
            ->assertSee('Booked (DP)');
    }
}
