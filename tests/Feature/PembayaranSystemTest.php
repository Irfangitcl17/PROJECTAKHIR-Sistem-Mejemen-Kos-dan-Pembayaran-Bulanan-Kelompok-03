<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PembayaranSystemTest extends TestCase
{
    use RefreshDatabase;

    private function buatSkenarioTagihan(int $nominal = 1500000): array
    {
        $penghuni = User::factory()->create([
            'name' => 'Mohammad Irfan',
            'role' => 'penghuni',
        ]);

        $petugas = User::factory()->create([
            'name' => 'Petugas KosHaven',
            'role' => 'petugas',
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin KosHaven',
            'role' => 'admin',
        ]);

        $kamar = Kamar::create([
            'nomor_kamar' => 'A06',
            'tipe' => 'single',
            'harga' => $nominal,
            'kapasitas' => 1,
            'jumlah_penghuni' => 1,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'terisi',
            'fasilitas' => ['AC', 'Wi-Fi'],
        ]);

        $booking = Booking::create([
            'user_id' => $penghuni->id,
            'kamar_id' => $kamar->id,
            'tanggal_booking' => today()->subDays(7),
            'tanggal_masuk' => today()->subDays(5),
            'status' => 'disetujui',
        ]);

        $tagihan = Tagihan::create([
            'nomor_invoice' => 'INV-202611-0001',
            'booking_id' => $booking->id,
            'periode' => now()->format('Y-m'),
            'jumlah' => $nominal,
            'denda' => 0,
            'tanggal_terbit' => today()->subDays(2),
            'tanggal_jatuh_tempo' => today()->addDays(5),
            'status' => 'belum_dibayar',
            'keterangan' => 'Tagihan bulanan kamar A06',
        ]);

        return compact('penghuni', 'petugas', 'admin', 'kamar', 'booking', 'tagihan');
    }

    public function test_penghuni_tidak_bisa_membayar_tagihan_milik_penghuni_lain(): void
    {
        Storage::fake('public');
        ['tagihan' => $tagihan] = $this->buatSkenarioTagihan();

        $penghuniLain = User::factory()->create(['role' => 'penghuni']);

        $response = $this->actingAs($penghuniLain)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
            ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('pembayarans', 0);
    }

    public function test_alur_cicilan_pelunasan_dan_akses_bukti_pembayaran(): void
    {
        Storage::fake('public');
        ['penghuni' => $penghuni, 'petugas' => $petugas, 'admin' => $admin, 'tagihan' => $tagihan] = $this->buatSkenarioTagihan(1500000);
        $penghuniLain = User::factory()->create(['role' => 'penghuni']);

        $bukti1 = UploadedFile::fake()->create('bukti-cicilan-1.pdf', 100, 'application/pdf');

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'metode_pembayaran' => 'transfer',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
                'bukti_pembayaran' => $bukti1,
                'catatan' => 'Cicilan pertama',
            ])
            ->assertCreated();

        $pembayaran1 = Pembayaran::firstOrFail();
        Storage::disk('public')->assertExists($pembayaran1->bukti_pembayaran);

        // Bukti pembayaran dapat diakses oleh pemilik, petugas, & admin, tetapi 403 untuk penghuni lain
        $this->actingAs($penghuni)->get(route('pembayaran.bukti', $pembayaran1))->assertOk();
        $this->actingAs($petugas)->get(route('pembayaran.bukti', $pembayaran1))->assertOk();
        $this->actingAs($admin)->get(route('pembayaran.bukti', $pembayaran1))->assertOk();
        $this->actingAs($penghuniLain)->get(route('pembayaran.bukti', $pembayaran1))->assertForbidden();

        // Double submit saat masih menunggu verifikasi ditolak
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertStatus(422);

        // Petugas menyetujui cicilan -> dibayar_sebagian
        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $pembayaran1))
            ->assertOk()
            ->assertJsonPath('status', 'Disetujui');

        $tagihan->refresh();
        $this->assertSame('dibayar_sebagian', $tagihan->status);
        $this->assertSame(1000000, $tagihan->sisa_tagihan);

        // Penghuni melunasi sisa -> petugas menyetujui -> lunas
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 1000000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $pembayaran2 = Pembayaran::latest('id')->firstOrFail();

        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $pembayaran2))
            ->assertOk()
            ->assertJsonPath('status', 'Disetujui');

        $tagihan->refresh();
        $this->assertSame('lunas', $tagihan->status);
        $this->assertSame(0, $tagihan->sisa_tagihan);
    }

    public function test_penolakan_pembayaran_oleh_petugas_mengembalikan_status_tagihan(): void
    {
        Storage::fake('public');
        ['penghuni' => $penghuni, 'petugas' => $petugas, 'tagihan' => $tagihan] = $this->buatSkenarioTagihan(1500000);

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 1500000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $pembayaran = Pembayaran::firstOrFail();

        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.tolak', $pembayaran), [
                'catatan' => 'Nominal tidak sesuai dengan bukti mutasi.',
            ])
            ->assertOk()
            ->assertJsonPath('status', 'Ditolak');

        $tagihan->refresh();
        $this->assertSame('belum_dibayar', $tagihan->status);
        $this->assertSame(1500000, $tagihan->sisa_tagihan);
    }

    public function test_kuitansi_terbit_setelah_verifikasi_dan_aksesnya_dibatasi(): void
    {
        Storage::fake('public');
        ['penghuni' => $penghuni, 'petugas' => $petugas, 'tagihan' => $tagihan] = $this->buatSkenarioTagihan(1500000);
        $penghuniLain = User::factory()->create(['role' => 'penghuni']);

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $pembayaran = Pembayaran::firstOrFail();

        // Belum diverifikasi: kuitansi belum ada
        $this->assertNull($pembayaran->nomor_kuitansi);
        $this->actingAs($penghuni)->get(route('kuitansi.show', $pembayaran))->assertNotFound();

        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $pembayaran))
            ->assertOk();

        $pembayaran->refresh();
        $this->assertMatchesRegularExpression('/^KWT-\d{6}-\d{5}$/', $pembayaran->nomor_kuitansi);

        $this->actingAs($penghuni)
            ->get(route('kuitansi.show', $pembayaran))
            ->assertOk()
            ->assertSee($pembayaran->nomor_kuitansi)
            ->assertSee('lima ratus ribu rupiah')
            ->assertSee('PEMBAYARAN SEBAGIAN')
            ->assertSee('1.000.000');

        $this->actingAs($petugas)->get(route('kuitansi.show', $pembayaran))->assertOk();
        $this->actingAs($penghuniLain)->get(route('kuitansi.show', $pembayaran))->assertForbidden();

        // Nomor kuitansi bersifat tetap
        $nomorAwal = $pembayaran->nomor_kuitansi;
        $this->assertSame($nomorAwal, $pembayaran->fresh()->terbitkanKuitansi());
    }

    public function test_terbilang_rupiah(): void
    {
        $service = new \App\Services\KuitansiService();

        $this->assertSame('satu juta lima ratus ribu', $service->terbilang(1500000));
        $this->assertSame('seratus dua puluh lima ribu', $service->terbilang(125000));
        $this->assertSame('seribu', $service->terbilang(1000));
        $this->assertSame('dua juta', $service->terbilang(2000000));
        $this->assertSame('sebelas', $service->terbilang(11));
    }

    public function test_profil_saya_menampilkan_sesi_akun_yang_login_bukan_orang_lain(): void
    {
        $penghuniA = User::factory()->create([
            'name' => 'Irfan Maulana',
            'email' => 'irfan@koshaven.test',
            'phone' => '081234560001',
            'role' => 'penghuni',
        ]);

        $penghuniB = User::factory()->create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@koshaven.test',
            'phone' => '081234560002',
            'role' => 'penghuni',
        ]);

        $respA = $this->actingAs($penghuniA)->get(route('penghuni.profil.index'));
        $respA->assertOk()
            ->assertSee('Irfan Maulana')
            ->assertSee('irfan@koshaven.test')
            ->assertDontSee('Andi Pratama')
            ->assertDontSee('siti@koshaven.test');

        $respB = $this->actingAs($penghuniB)->get(route('penghuni.profil.index'));
        $respB->assertOk()
            ->assertSee('Siti Nurhaliza')
            ->assertSee('siti@koshaven.test')
            ->assertDontSee('Irfan Maulana')
            ->assertDontSee('Andi Pratama');

        // Update profil penghuni A tersimpan ke database
        $this->actingAs($penghuniA)
            ->putJson(route('penghuni.profil.update'), [
                'name' => 'Irfan Maulana Putra',
                'email' => 'irfan.putra@koshaven.test',
                'phone' => '081299998888',
                'address' => 'Jl. Trunojoyo No. 12, Bangkalan',
            ])
            ->assertOk()
            ->assertJsonPath('profile.name', 'Irfan Maulana Putra');

        $this->assertDatabaseHas('users', [
            'id' => $penghuniA->id,
            'name' => 'Irfan Maulana Putra',
            'email' => 'irfan.putra@koshaven.test',
        ]);
    }

    public function test_checkout_ditolak_jika_masih_ada_tagihan_belum_lunas_dan_berhasil_setelah_lunas(): void
    {
        ['penghuni' => $penghuni, 'admin' => $admin, 'kamar' => $kamar, 'booking' => $booking, 'tagihan' => $tagihan] = $this->buatSkenarioTagihan(1500000);

        // Ditolak karena masih ada tagihan belum_dibayar
        $this->actingAs($admin)
            ->patch(route('admin.penghuni.checkout', $penghuni->id), [
                'tanggal_keluar' => today()->toDateString(),
                'alasan_keluar' => 'Lulus kuliah',
            ])
            ->assertRedirect(route('admin.penghuni.index'))
            ->assertSessionHas('error');

        $booking->refresh();
        $kamar->refresh();
        $this->assertSame('disetujui', $booking->status);
        $this->assertSame('terisi', $kamar->status);

        // Lunasi tagihan -> check-out berhasil
        $tagihan->update(['status' => 'lunas']);

        $this->actingAs($admin)
            ->patch(route('admin.penghuni.checkout', $penghuni->id), [
                'tanggal_keluar' => today()->toDateString(),
                'alasan_keluar' => 'Lulus kuliah',
            ])
            ->assertRedirect(route('admin.penghuni.index'))
            ->assertSessionHas('success');

        $booking->refresh();
        $kamar->refresh();
        $this->assertSame('selesai', $booking->status);
        $this->assertSame(today()->toDateString(), $booking->tanggal_keluar->toDateString());
        $this->assertSame('Lulus kuliah', $booking->alasan_keluar);
        $this->assertSame('tersedia', $kamar->status);
        $this->assertSame(0, $kamar->jumlah_penghuni);

        // TagihanBulananService tidak menerbitkan tagihan lagi untuk booking berstatus selesai
        $service = new \App\Services\TagihanBulananService();
        $hasil = $service->terbitkanUntukBooking($booking);
        $this->assertSame(0, $hasil['dibuat']);
    }

    public function test_validasi_minimal_cicilan_dan_pelunasan_sisa_kurang_dari_100rb(): void
    {
        Storage::fake('public');
        ['penghuni' => $penghuni, 'petugas' => $petugas, 'tagihan' => $tagihan] = $this->buatSkenarioTagihan(150000);

        // Cicilan di bawah Rp 100.000 ditolak saat sisa >= Rp 100.000
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 50000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['jumlah_bayar']);

        // Cicilan Rp 100.000 diterima -> disetujui -> sisa Rp 50.000 (status dibayar_sebagian)
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 100000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $cicilan1 = Pembayaran::firstOrFail();
        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $cicilan1))
            ->assertOk();

        $tagihan->refresh();
        $this->assertSame('dibayar_sebagian', $tagihan->status);
        $this->assertSame(50000, $tagihan->sisa_tagihan);

        // Sisa Rp 50.000 (< Rp 100.000) tidak boleh dicicil sebagian -> ditolak
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 30000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['jumlah_bayar']);

        // Sisa Rp 50.000 dibayar lunas sekaligus -> diterima & lunas
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'lunas',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 50000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $cicilan2 = Pembayaran::latest('id')->firstOrFail();
        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $cicilan2))
            ->assertOk();

        $tagihan->refresh();
        $this->assertSame('lunas', $tagihan->status);
        $this->assertSame(0, $tagihan->sisa_tagihan);

        // Halaman tagihan penghuni memuat riwayat cicilan untuk tagihan tersebut
        $this->actingAs($penghuni)
            ->get(route('penghuni.tagihan.index'))
            ->assertOk()
            ->assertSee('Bayar Lunas')
            ->assertSee('Bayar Cicil');
    }

    public function test_booking_kamar_dengan_dp_pelunasan_checkin_dan_pembatalan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kamar = Kamar::create([
            'nomor_kamar' => 'A09',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 0,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'tersedia',
            'fasilitas' => ['AC', 'Wi-Fi'],
        ]);

        // 1. Validasi: DP < 30% (Rp 450.000) ditolak
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Raka Pratama',
                'no_whatsapp' => '081234567777',
                'rencana_checkin' => today()->addDays(2)->toDateString(),
                'metode_pembayaran' => 'transfer',
                'nominal_dp' => 300000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nominal_dp']);

        // 2. Validasi: tanggal check-in sudah lewat ditolak
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Raka Pratama',
                'no_whatsapp' => '081234567777',
                'rencana_checkin' => today()->subDay()->toDateString(),
                'metode_pembayaran' => 'transfer',
                'nominal_dp' => 500000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['rencana_checkin']);

        // 3. Booking DP sukses -> kamar menjadi booked_dp + tagihan bulan 1 dicicil
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Raka Pratama',
                'no_whatsapp' => '081234567777',
                'rencana_checkin' => today()->addDays(2)->toDateString(),
                'metode_pembayaran' => 'transfer',
                'nominal_dp' => 500000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'Booked (DP)');

        $kamar->refresh();
        $this->assertSame('booked_dp', $kamar->status);

        $tagihan = Tagihan::firstOrFail();
        $this->assertSame('dibayar_sebagian', $tagihan->status);
        $this->assertSame(1000000, $tagihan->sisa_tagihan);

        // 4. Double-booking pada kamar booked_dp ditolak
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Calon Lain',
                'no_whatsapp' => '081299990000',
                'rencana_checkin' => today()->addDays(3)->toDateString(),
                'metode_pembayaran' => 'tunai',
                'nominal_dp' => 500000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertStatus(422);

        // 5. Pelunasan & Check-in -> tagihan lunas, kamar terisi
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.pelunasan-checkin', $kamar), [
                'metode_pembayaran' => 'tunai',
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'Terisi');

        $kamar->refresh();
        $tagihan->refresh();
        $this->assertSame('terisi', $kamar->status);
        $this->assertSame(1, $kamar->jumlah_penghuni);
        $this->assertSame('lunas', $tagihan->status);
        $this->assertSame(0, $tagihan->sisa_tagihan);

        // 6. Test Batalkan Booking pada kamar kedua
        $kamar2 = Kamar::create([
            'nomor_kamar' => 'A10',
            'tipe' => 'single',
            'harga' => 1000000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 0,
            'jenis_kamar_mandi' => 'bersama',
            'status' => 'tersedia',
            'fasilitas' => ['Wi-Fi'],
        ]);

        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar2), [
                'nama_lengkap' => 'Dina Lestari',
                'no_whatsapp' => '081288887777',
                'rencana_checkin' => today()->addDays(4)->toDateString(),
                'metode_pembayaran' => 'tunai',
                'nominal_dp' => 300000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertCreated();

        $this->actingAs($admin)
            ->patchJson(route('admin.kamar.batal-booking', $kamar2))
            ->assertOk()
            ->assertJsonPath('data.status', 'Kosong');

        $kamar2->refresh();
        $this->assertSame('tersedia', $kamar2->status);
    }

    public function test_penghuni_baru_dapat_booking_kamar_dengan_dp_di_halaman_penghuni(): void
    {
        $penghuniBaru = User::factory()->create([
            'name' => 'Fajar Ramadhan',
            'phone' => '081277776666',
            'role' => 'penghuni',
        ]);

        $kamar = Kamar::create([
            'nomor_kamar' => 'A11',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 0,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'tersedia',
            'fasilitas' => ['AC', 'Wi-Fi'],
        ]);

        // Halaman /penghuni/kamar menampilkan form Booking Kamar dengan DP
        $this->actingAs($penghuniBaru)
            ->get(route('penghuni.kamar.index'))
            ->assertOk()
            ->assertSee('Booking Kamar dengan DP')
            ->assertSee('Sisa Pelunasan saat Check-in');

        // DP kurang dari 30% (Rp 450.000) ditolak
        $this->actingAs($penghuniBaru)
            ->post(route('penghuni.kamar.booking.store'), [
                'kamar_id' => $kamar->id,
                'nama_lengkap' => 'Fajar Ramadhan',
                'no_whatsapp' => '081277776666',
                'tanggal_masuk' => today()->addDays(2)->toDateString(),
                'metode_pembayaran' => 'transfer',
                'nominal_dp' => 250000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertSessionHasErrors('nominal_dp');

        // DP valid Rp 500.000 -> sukses, kamar booked_dp, tagihan bulan pertama dibayar_sebagian (sisa 1.000.000)
        $this->actingAs($penghuniBaru)
            ->post(route('penghuni.kamar.booking.store'), [
                'kamar_id' => $kamar->id,
                'nama_lengkap' => 'Fajar Ramadhan',
                'no_whatsapp' => '081277776666',
                'tanggal_masuk' => today()->addDays(2)->toDateString(),
                'metode_pembayaran' => 'transfer',
                'nominal_dp' => 500000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertRedirect(route('penghuni.kamar.index'))
            ->assertSessionHas('success');

        $kamar->refresh();
        $this->assertSame('booked_dp', $kamar->status);

        $tagihan = Tagihan::latest('id')->firstOrFail();
        $this->assertSame('menunggu_verifikasi', $tagihan->status);
        $this->assertSame(1500000, $tagihan->sisa_tagihan);

        // Pastikan halaman /penghuni/kamar tetap 200 OK saat status booking menunggu
        $this->actingAs($penghuniBaru)
            ->get(route('penghuni.kamar.index'))
            ->assertOk()
            ->assertSee('Booking Sedang Ditinjau');
    }

    public function test_alur_lengkap_kamar_booking_dp_penghuni_aktif_tagihan_pembayaran_checkout(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $penghuni = User::factory()->create([
            'name' => 'Raka Pratama',
            'phone' => '081233334444',
            'role' => 'penghuni',
        ]);

        // 1. KAMAR (tersedia)
        $kamar = Kamar::create([
            'nomor_kamar' => 'C01',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 0,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'tersedia',
            'fasilitas' => ['AC', 'Wi-Fi'],
        ]);

        // 2. BOOKING + DP oleh penghuni
        $this->actingAs($penghuni)
            ->post(route('penghuni.kamar.booking.store'), [
                'kamar_id' => $kamar->id,
                'nama_lengkap' => 'Raka Pratama',
                'no_whatsapp' => '081233334444',
                'tanggal_masuk' => today()->toDateString(),
                'metode_pembayaran' => 'qris',
                'nominal_dp' => 500000,
                'tanggal_bayar_dp' => today()->toDateString(),
                'bukti_pembayaran' => UploadedFile::fake()->image('dp-qris.png'),
            ])
            ->assertRedirect(route('penghuni.kamar.index'))
            ->assertSessionHas('success');

        $booking = Booking::where('user_id', $penghuni->id)->latest('id')->firstOrFail();
        $pembayaranDp = Pembayaran::where('booking_id', $booking->id)
            ->where('jenis_pembayaran', 'dp_booking')
            ->firstOrFail();
        $tagihanPertama = Tagihan::where('booking_id', $booking->id)->firstOrFail();

        $this->assertSame('booked_dp', $kamar->fresh()->status);
        $this->assertSame('menunggu', $booking->status);
        $this->assertSame('menunggu_verifikasi', $pembayaranDp->status);

        // Approve sebelum DP diverifikasi wajib ditolak
        $this->actingAs($admin)
            ->patch(route('admin.booking.approve', $booking))
            ->assertRedirect(route('admin.booking.index'))
            ->assertSessionHas('error');

        // 3. VERIFIKASI DP oleh Admin
        $hasilDp = app(\App\Services\PembayaranService::class)
            ->verifikasiPembayaran($pembayaranDp, $admin);
        $this->assertTrue($hasilDp['ok']);
        $this->assertSame('dibayar_sebagian', $tagihanPertama->fresh()->status);
        $this->assertSame(1000000, $tagihanPertama->fresh()->sisa_tagihan);

        // 4. PENGHUNI AKTIF (Admin menyetujui booking -> kamar terisi & penghuni aktif)
        $this->actingAs($admin)
            ->patch(route('admin.booking.approve', $booking))
            ->assertRedirect(route('admin.booking.index'))
            ->assertSessionHas('success');

        $booking->refresh();
        $kamar->refresh();
        $this->assertSame('disetujui', $booking->status);
        $this->assertSame(1, $kamar->jumlah_penghuni);
        $this->assertSame('terisi', $kamar->status);
        $this->assertDatabaseHas('tenant_profiles', [
            'user_id' => $penghuni->id,
            'status_penghuni' => 'aktif',
        ]);

        // Halaman /penghuni/kamar menampilkan kamar aktif tanpa 500
        $this->actingAs($penghuni)
            ->get(route('penghuni.kamar.index'))
            ->assertOk()
            ->assertSee('C01');

        // 5. TAGIHAN BULANAN & PEMBAYARAN (lunasi sisa bulan pertama + bayar bulan berikutnya)
        $this->actingAs($penghuni)
            ->post(route('penghuni.tagihan.bayar', $tagihanPertama), [
                'opsi_pembayaran' => 'lunas',
                'metode_pembayaran' => 'transfer',
                'jumlah_bayar' => 1000000,
                'tanggal_pembayaran' => today()->toDateString(),
                'bukti_pembayaran' => UploadedFile::fake()->image('pelunasan-1.png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $pelunasanPertama = Pembayaran::where('tagihan_id', $tagihanPertama->id)
            ->where('status', 'menunggu_verifikasi')
            ->latest('id')
            ->firstOrFail();

        $verifPelunasan = app(\App\Services\PembayaranService::class)
            ->verifikasiPembayaran($pelunasanPertama, $admin);
        $this->assertTrue($verifPelunasan['ok']);
        $this->assertSame('lunas', $tagihanPertama->fresh()->status);

        // Generate tagihan bulanan bulan depan menggunakan TagihanBulananService
        $periodeBerikut = now()->addMonth()->format('Y-m');
        $this->travel(1)->months();
        $gen = app(\App\Services\TagihanBulananService::class)->terbitkanSemua();
        $this->assertGreaterThanOrEqual(1, $gen['dibuat']);

        $tagihanBulanan = Tagihan::where('booking_id', $booking->id)
            ->where('periode', $periodeBerikut)
            ->firstOrFail();

        // Check-out ditolak jika masih ada tagihan bulanan belum lunas
        $this->actingAs($admin)
            ->patch(route('admin.booking.checkout', $booking), [
                'tanggal_keluar' => today()->toDateString(),
                'alasan_keluar' => 'Pindah kerja',
            ])
            ->assertRedirect(route('admin.booking.index'))
            ->assertSessionHas('error');

        // Bayar lunas tagihan bulanan & verifikasi
        $this->actingAs($penghuni)
            ->post(route('penghuni.tagihan.bayar', $tagihanBulanan), [
                'opsi_pembayaran' => 'lunas',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 1500000,
                'tanggal_pembayaran' => today()->toDateString(),
                'bukti_pembayaran' => UploadedFile::fake()->image('bulanan.png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $bayarBulanan = Pembayaran::where('tagihan_id', $tagihanBulanan->id)->latest('id')->firstOrFail();
        $this->assertTrue(app(\App\Services\PembayaranService::class)->verifikasiPembayaran($bayarBulanan, $admin)['ok']);
        $this->assertSame('lunas', $tagihanBulanan->fresh()->status);

        // 6. CHECK-OUT (semua tagihan lunas -> booking selesai, kamar kembali tersedia, penghuni keluar)
        $this->actingAs($admin)
            ->patch(route('admin.booking.checkout', $booking), [
                'tanggal_keluar' => today()->toDateString(),
                'alasan_keluar' => 'Masa sewa selesai',
            ])
            ->assertRedirect(route('admin.booking.index'))
            ->assertSessionHas('success');

        $booking->refresh();
        $kamar->refresh();
        $this->assertSame('selesai', $booking->status);
        $this->assertSame('Masa sewa selesai', $booking->alasan_keluar);
        $this->assertSame(0, $kamar->jumlah_penghuni);
        $this->assertSame('tersedia', $kamar->status);
        $this->assertDatabaseHas('tenant_profiles', [
            'user_id' => $penghuni->id,
            'status_penghuni' => 'keluar',
        ]);
    }

    public function test_endpoint_qris_terproteksi_autentikasi_dan_tidak_ada_di_public(): void
    {
        // Pastikan aset QRIS berada di folder privat dan tidak di public/
        $this->assertFileExists(storage_path('app/private/qris-koshaven.svg'));
        $this->assertFileDoesNotExist(public_path('qris-koshaven.svg'));

        // Guest (tanpa login) wajib ditolak dengan 401 Unauthorized (baik request biasa maupun JSON)
        $this->get('/api/payment/qris')->assertUnauthorized();
        $this->getJson('/api/payment/qris')->assertUnauthorized();

        // User terautentikasi (penghuni) mendapatkan SVG privat dengan Cache-Control: private, no-store
        $penghuni = User::factory()->create(['role' => 'penghuni']);

        $response = $this->actingAs($penghuni)->get('/api/payment/qris');
        $response->assertOk();
        $this->assertStringContainsString('image/svg+xml', (string) $response->headers->get('Content-Type'));
        $cacheControl = strtolower((string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $cacheControl);
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('QRIS KosHaven', $response->getContent());
    }

    public function test_pembayaran_metode_qris_berhasil_untuk_dp_cicil_dan_pelunasan(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $kamar = Kamar::create([
            'nomor_kamar' => 'B09',
            'tipe' => 'single',
            'harga' => 1500000,
            'kapasitas' => 1,
            'jumlah_penghuni' => 0,
            'jenis_kamar_mandi' => 'dalam_kamar',
            'status' => 'tersedia',
            'fasilitas' => ['AC', 'Wi-Fi'],
        ]);

        // 1. Booking DP via QRIS
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Nadia Kusuma',
                'no_whatsapp' => '081288889999',
                'rencana_checkin' => today()->addDay()->toDateString(),
                'metode_pembayaran' => 'qris',
                'nominal_dp' => 500000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('pembayarans', [
            'metode_pembayaran' => 'qris',
            'jenis_pembayaran' => 'dp_booking',
            'jumlah_bayar' => 500000,
        ]);

        // 2. Pelunasan & Check-in via QRIS
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.pelunasan-checkin', $kamar), [
                'metode_pembayaran' => 'qris',
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('pembayarans', [
            'metode_pembayaran' => 'qris',
            'jenis_pembayaran' => 'cicilan_tagihan',
            'jumlah_bayar' => 1000000,
        ]);

        // 3. Bayar Cicil tagihan bulanan via QRIS oleh penghuni
        $booking = Booking::where('kamar_id', $kamar->id)->latest('id')->firstOrFail();
        $penghuni = User::findOrFail($booking->user_id);

        $tagihanBulanDepan = Tagihan::create([
            'booking_id' => $booking->id,
            'periode' => now()->addMonth()->format('Y-m'),
            'nomor_invoice' => 'KH-QRIS-001',
            'jumlah' => 1500000,
            'tanggal_terbit' => today()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addMonth()->day(10)->toDateString(),
            'status' => 'belum_dibayar',
        ]);

        $this->actingAs($penghuni)
            ->post(route('penghuni.tagihan.bayar', $tagihanBulanDepan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
                'bukti_pembayaran' => UploadedFile::fake()->image('bukti-qris.png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayarans', [
            'tagihan_id' => $tagihanBulanDepan->id,
            'metode_pembayaran' => 'qris',
            'jumlah_bayar' => 500000,
        ]);

        // Simulasi container ephemeral Vercel: hapus file bukti dari disk lokal, pastikan /pembayaran/{id}/bukti tetap 200 OK dari database
        $pembayaranQris = Pembayaran::where('tagihan_id', $tagihanBulanDepan->id)->latest('id')->firstOrFail();
        $this->assertNotEmpty($pembayaranQris->bukti_data);
        Storage::disk('public')->delete((string) $pembayaranQris->bukti_pembayaran);

        $buktiResponse = $this->actingAs($admin)->get(route('pembayaran.bukti', $pembayaranQris));
        $buktiResponse->assertOk();
        $this->assertStringContainsString('image/png', (string) $buktiResponse->headers->get('Content-Type'));
    }
}
