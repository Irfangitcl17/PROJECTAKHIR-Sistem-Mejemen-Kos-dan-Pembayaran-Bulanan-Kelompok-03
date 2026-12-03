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
            'role' => 'user',
        ]);

        $petugas = User::factory()->create([
            'name' => 'Petugas KosHaven',
            'role' => 'petugas',
        ]);

        $admin = User::factory()->create([
            'name' => 'Admin KosHaven',
            'role' => 'owner',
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
        Storage::fake('local');

        ['tagihan' => $tagihan] = $this->buatSkenarioTagihan();

        $penghuniLain = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($penghuniLain)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
            ]);

        $response->assertForbidden();

        $this->assertDatabaseCount('pembayarans', 0);
    }

    public function test_alur_cicilan_pelunasan_dan_akses_bukti_pembayaran(): void
    {
        Storage::fake('local');

        [
            'penghuni' => $penghuni,
            'petugas' => $petugas,
            'admin' => $admin,
            'tagihan' => $tagihan,
        ] = $this->buatSkenarioTagihan(1500000);

        $penghuniLain = User::factory()->create(['role' => 'user']);

        // Membuat file PDF dengan header PDF yang valid.
        $bukti1 = UploadedFile::fake()->createWithContent(
            'bukti-cicilan-1.pdf',
            "%PDF-1.4\nBukti pembayaran cicilan pertama\n%%EOF"
        );

        $this->actingAs($penghuni)
            ->post(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'transfer',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
                'bukti_pembayaran' => $bukti1,
                'catatan' => 'Cicilan pertama',
            ], [
                'Accept' => 'application/json',
            ])
            ->assertCreated();

        $pembayaran1 = Pembayaran::firstOrFail();

        Storage::disk('local')->assertExists($pembayaran1->bukti_pembayaran);

        $this->actingAs($penghuni)
            ->get(route('pembayaran.bukti', $pembayaran1))
            ->assertOk();

        $this->actingAs($petugas)
            ->get(route('pembayaran.bukti', $pembayaran1))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('pembayaran.bukti', $pembayaran1))
            ->assertOk();

        $this->actingAs($penghuniLain)
            ->get(route('pembayaran.bukti', $pembayaran1))
            ->assertForbidden();

        // Double submit saat masih menunggu verifikasi ditolak.
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertStatus(422);

        // Petugas menyetujui cicilan.
        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $pembayaran1))
            ->assertOk()
            ->assertJsonPath('status', 'Disetujui');

        $tagihan->refresh();

        $this->assertSame('dibayar_sebagian', $tagihan->status);
        $this->assertSame(1000000, $tagihan->sisa_tagihan);

        // Penghuni melunasi sisa tagihan.
        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'lunas',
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
        Storage::fake('local');

        [
            'penghuni' => $penghuni,
            'petugas' => $petugas,
            'tagihan' => $tagihan,
        ] = $this->buatSkenarioTagihan(1500000);

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'lunas',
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
        Storage::fake('local');

        [
            'penghuni' => $penghuni,
            'petugas' => $petugas,
            'tagihan' => $tagihan,
        ] = $this->buatSkenarioTagihan(1500000);

        $penghuniLain = User::factory()->create(['role' => 'user']);

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 500000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $pembayaran = Pembayaran::firstOrFail();

        $this->assertNull($pembayaran->nomor_kuitansi);

        $this->actingAs($penghuni)
            ->get(route('kuitansi.show', $pembayaran))
            ->assertNotFound();

        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $pembayaran))
            ->assertOk();

        $pembayaran->refresh();

        $this->assertMatchesRegularExpression(
            '/^KWT-\d{6}-\d{5}$/',
            $pembayaran->nomor_kuitansi
        );

        $this->actingAs($penghuni)
            ->get(route('kuitansi.show', $pembayaran))
            ->assertOk()
            ->assertSee($pembayaran->nomor_kuitansi)
            ->assertSee('lima ratus ribu rupiah')
            ->assertSee('PEMBAYARAN SEBAGIAN')
            ->assertSee('1.000.000');

        $this->actingAs($petugas)
            ->get(route('kuitansi.show', $pembayaran))
            ->assertOk();

        $this->actingAs($penghuniLain)
            ->get(route('kuitansi.show', $pembayaran))
            ->assertForbidden();

        $nomorAwal = $pembayaran->nomor_kuitansi;

        $this->assertSame(
            $nomorAwal,
            $pembayaran->fresh()->terbitkanKuitansi()
        );
    }

    public function test_terbilang_rupiah(): void
    {
        $service = new \App\Services\KuitansiService();

        $this->assertSame(
            'satu juta lima ratus ribu',
            $service->terbilang(1500000)
        );

        $this->assertSame(
            'seratus dua puluh lima ribu',
            $service->terbilang(125000)
        );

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
            'role' => 'user',
        ]);

        $penghuniB = User::factory()->create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@koshaven.test',
            'phone' => '081234560002',
            'role' => 'user',
        ]);

        $respA = $this->actingAs($penghuniA)
            ->get(route('penghuni.profil.index'));

        $respA->assertOk()
            ->assertSee('Irfan Maulana')
            ->assertSee('irfan@koshaven.test')
            ->assertDontSee('Andi Pratama')
            ->assertDontSee('siti@koshaven.test');

        $respB = $this->actingAs($penghuniB)
            ->get(route('penghuni.profil.index'));

        $respB->assertOk()
            ->assertSee('Siti Nurhaliza')
            ->assertSee('siti@koshaven.test')
            ->assertDontSee('Irfan Maulana')
            ->assertDontSee('Andi Pratama');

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
        [
            'penghuni' => $penghuni,
            'admin' => $admin,
            'kamar' => $kamar,
            'booking' => $booking,
            'tagihan' => $tagihan,
        ] = $this->buatSkenarioTagihan(1500000);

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

        $this->assertSame(
            today()->toDateString(),
            $booking->tanggal_keluar->toDateString()
        );

        $this->assertSame('Lulus kuliah', $booking->alasan_keluar);
        $this->assertSame('tersedia', $kamar->status);
        $this->assertSame(0, $kamar->jumlah_penghuni);

        $service = new \App\Services\TagihanBulananService();

        $hasil = $service->terbitkanUntukBooking($booking);

        $this->assertSame(0, $hasil['dibuat']);
    }

    public function test_pembayaran_cicilan_tidak_memiliki_minimum_100rb_dan_sisa_dapat_dilunasi(): void
    {
        Storage::fake('local');

        [
            'penghuni' => $penghuni,
            'petugas' => $petugas,
            'tagihan' => $tagihan,
        ] = $this->buatSkenarioTagihan(150000);

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 50000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $cicilan1 = Pembayaran::firstOrFail();

        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $cicilan1))
            ->assertOk();

        $tagihan->refresh();

        $this->assertSame('dibayar_sebagian', $tagihan->status);
        $this->assertSame(100000, $tagihan->sisa_tagihan);

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'cicil',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 30000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $cicilan2 = Pembayaran::latest('id')->firstOrFail();

        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $cicilan2))
            ->assertOk();

        $tagihan->refresh();

        $this->assertSame('dibayar_sebagian', $tagihan->status);
        $this->assertSame(70000, $tagihan->sisa_tagihan);

        $this->actingAs($penghuni)
            ->postJson(route('penghuni.tagihan.bayar', $tagihan), [
                'opsi_pembayaran' => 'lunas',
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => 70000,
                'tanggal_pembayaran' => today()->toDateString(),
            ])
            ->assertCreated();

        $pelunasan = Pembayaran::latest('id')->firstOrFail();

        $this->actingAs($petugas)
            ->patchJson(route('petugas.pembayaran.verifikasi', $pelunasan))
            ->assertOk();

        $tagihan->refresh();

        $this->assertSame('lunas', $tagihan->status);
        $this->assertSame(0, $tagihan->sisa_tagihan);

        $this->actingAs($penghuni)
            ->get(route('penghuni.tagihan.index'))
            ->assertOk()
            ->assertSee('Bayar Lunas')
            ->assertSee('Bayar Cicil');
    }

    public function test_booking_kamar_dengan_dp_pelunasan_checkin_dan_pembatalan(): void
    {
        $admin = User::factory()->create(['role' => 'owner']);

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

        // DP kurang dari 30% ditolak.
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

        // Tanggal check-in yang sudah lewat ditolak.
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Raka Pratama',
                'no_whatsapp' => '081234567777',
                'rencana_checkin' => today()->subDay()->toDateString(),
                'metode_pembayaran' => 'transfer',
                'nominal_dp' => 450000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['rencana_checkin']);

        // Booking DP berhasil dengan nominal tepat 30%.
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Raka Pratama',
                'no_whatsapp' => '081234567777',
                'rencana_checkin' => today()->addDays(2)->toDateString(),
                'metode_pembayaran' => 'transfer',
                'nominal_dp' => 450000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $booking = Booking::where('kamar_id', $kamar->id)
            ->latest('id')
            ->firstOrFail();

        $tagihan = Tagihan::where('booking_id', $booking->id)
            ->latest('id')
            ->firstOrFail();

        $pembayaranDp = Pembayaran::where('booking_id', $booking->id)
            ->where('jenis_pembayaran', 'dp_booking')
            ->firstOrFail();

        $this->assertSame('menunggu', $booking->status);
        $this->assertSame('menunggu_verifikasi', $pembayaranDp->status);
        $this->assertSame('menunggu_verifikasi', $tagihan->status);

        $kamar->refresh();

        $this->assertSame('tersedia', $kamar->status);

        // Owner memverifikasi DP. Controller mengembalikan redirect.
        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.verifikasi', $pembayaranDp))
            ->assertRedirect()
            ->assertSessionHas('success');

        $pembayaranDp->refresh();
        $tagihan->refresh();

        $this->assertSame('disetujui', $pembayaranDp->status);
        $this->assertSame('dibayar_sebagian', $tagihan->status);
        $this->assertSame(1050000, $tagihan->sisa_tagihan);

        // Owner menyetujui booking setelah DP terverifikasi.
        $this->actingAs($admin)
            ->patch(route('admin.booking.approve', $booking))
            ->assertRedirect();

        $booking->refresh();
        $kamar->refresh();

        $this->assertSame('disetujui', $booking->status);
        $this->assertSame('booked_dp', $kamar->status);
        $this->assertSame(0, $kamar->jumlah_penghuni);

        // Double-booking ditolak.
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Calon Lain',
                'no_whatsapp' => '081299990000',
                'rencana_checkin' => today()->addDays(3)->toDateString(),
                'metode_pembayaran' => 'tunai',
                'nominal_dp' => 450000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertStatus(422);

        // Pelunasan dan check-in setelah DP diverifikasi dan booking disetujui.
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

        // Booking kedua untuk menguji pembatalan.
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

        $booking2 = Booking::where('kamar_id', $kamar2->id)
            ->latest('id')
            ->firstOrFail();

        $pembayaranDp2 = Pembayaran::where('booking_id', $booking2->id)
            ->where('jenis_pembayaran', 'dp_booking')
            ->firstOrFail();

        // DP diverifikasi sebelum booking disetujui.
        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.verifikasi', $pembayaranDp2))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->patch(route('admin.booking.approve', $booking2))
            ->assertRedirect();

        // Booking yang sudah disetujui dapat dibatalkan.
        $this->actingAs($admin)
            ->patchJson(route('admin.kamar.batal-booking', $kamar2))
            ->assertOk()
            ->assertJsonPath('data.status', 'Kosong');

        $kamar2->refresh();

        $this->assertSame('tersedia', $kamar2->status);
    }

    public function test_penghuni_baru_dapat_booking_kamar_dengan_dp_di_halaman_penghuni(): void
    {
        Storage::fake('local');

        $penghuniBaru = User::factory()->create([
            'name' => 'Fajar Ramadhan',
            'phone' => '081277776666',
            'role' => 'user',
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

        $this->actingAs($penghuniBaru)
            ->get(route('penghuni.kamar.index'))
            ->assertOk()
            ->assertSee('Booking Kamar dengan DP')
            ->assertSee('Sisa Pelunasan saat Check-in');

        $dataBooking = [
            'kamar_id' => $kamar->id,
            'nama_lengkap' => 'Fajar Ramadhan',
            'no_whatsapp' => '081277776666',
            'tanggal_masuk' => today()->addDays(2)->toDateString(),
            'durasi_sewa_bulan' => 1,
            'skema_pembayaran' => 'bulanan',
            'metode_pembayaran' => 'transfer',
            'tanggal_bayar_dp' => today()->toDateString(),
            'bukti_pembayaran' => UploadedFile::fake()->createWithContent(
                'bukti-dp.pdf',
                "%PDF-1.4\nBukti pembayaran DP\n%%EOF"
            ),
        ];

        $dataDpTidakValid = $dataBooking;
        $dataDpTidakValid['nominal_dp'] = 250000;

        $this->actingAs($penghuniBaru)
            ->post(route('penghuni.kamar.booking.store'), $dataDpTidakValid)
            ->assertSessionHasErrors('nominal_dp');

        $dataDpValid = $dataBooking;
        $dataDpValid['nominal_dp'] = 450000;
        $dataDpValid['bukti_pembayaran'] = UploadedFile::fake()->createWithContent(
            'bukti-dp-valid.pdf',
            "%PDF-1.4\nBukti pembayaran DP valid\n%%EOF"
        );

        $this->actingAs($penghuniBaru)
            ->post(route('penghuni.kamar.booking.store'), $dataDpValid)
            ->assertRedirect(route('penghuni.kamar.index'))
            ->assertSessionHas('success');

        $kamar->refresh();

        $booking = Booking::where('kamar_id', $kamar->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertSame('menunggu', $booking->status);
        $this->assertSame('tersedia', $kamar->status);

        $tagihan = Tagihan::where('booking_id', $booking->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertSame('menunggu_verifikasi', $tagihan->status);
        $this->assertSame(1500000, $tagihan->sisa_tagihan);

        $pembayaran = Pembayaran::where('booking_id', $booking->id)
            ->where('jenis_pembayaran', 'dp_booking')
            ->firstOrFail();

        $this->assertSame('menunggu_verifikasi', $pembayaran->status);
        $this->assertSame(450000, (int) $pembayaran->jumlah_bayar);
    }

    public function test_endpoint_qris_terproteksi_autentikasi_dan_tidak_ada_di_public(): void
    {
        $this->assertFileExists(storage_path('app/private/qris-koshaven.svg'));
        $this->assertFileDoesNotExist(public_path('qris-koshaven.svg'));

        $this->get('/api/payment/qris')->assertUnauthorized();
        $this->getJson('/api/payment/qris')->assertUnauthorized();

        $penghuni = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($penghuni)
            ->get('/api/payment/qris');

        $response->assertOk();

        $this->assertStringContainsString(
            'image/svg+xml',
            (string) $response->headers->get('Content-Type')
        );

        $cacheControl = strtolower(
            (string) $response->headers->get('Cache-Control')
        );

        $this->assertStringContainsString('private', $cacheControl);
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('QRIS KosHaven', $response->getContent());
    }

    public function test_pembayaran_metode_qris_berhasil_untuk_dp_cicil_dan_pelunasan(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'owner']);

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

        // Booking DP menggunakan QRIS.
        $this->actingAs($admin)
            ->postJson(route('admin.kamar.booking-dp', $kamar), [
                'nama_lengkap' => 'Nadia Kusuma',
                'no_whatsapp' => '081288889999',
                'rencana_checkin' => today()->addDay()->toDateString(),
                'metode_pembayaran' => 'qris',
                'nominal_dp' => 450000,
                'tanggal_bayar_dp' => today()->toDateString(),
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $booking = Booking::where('kamar_id', $kamar->id)
            ->latest('id')
            ->firstOrFail();

        $pembayaranDp = Pembayaran::where('booking_id', $booking->id)
            ->where('jenis_pembayaran', 'dp_booking')
            ->firstOrFail();

        $this->assertDatabaseHas('pembayarans', [
            'id' => $pembayaranDp->id,
            'metode_pembayaran' => 'qris',
            'jenis_pembayaran' => 'dp_booking',
            'jumlah_bayar' => 450000,
        ]);

        // Verifikasi DP oleh Owner menghasilkan redirect.
        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.verifikasi', $pembayaranDp))
            ->assertRedirect()
            ->assertSessionHas('success');

        // Owner menyetujui booking.
        $this->actingAs($admin)
            ->patch(route('admin.booking.approve', $booking))
            ->assertRedirect();

        $kamar->refresh();

        $this->assertSame('booked_dp', $kamar->status);

        // Pelunasan dan check-in menggunakan QRIS.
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
            'jumlah_bayar' => 1050000,
        ]);

        // Bayar cicilan tagihan bulanan via QRIS oleh penghuni.
        $booking = $booking->fresh();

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
                'bukti_pembayaran' => UploadedFile::fake()->createWithContent(
                    'bukti-qris.png',
                    base64_decode(
                        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'
                    )
                ),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayarans', [
            'tagihan_id' => $tagihanBulanDepan->id,
            'metode_pembayaran' => 'qris',
            'jumlah_bayar' => 500000,
        ]);

        // Simulasi container ephemeral Vercel.
        $pembayaranQris = Pembayaran::where('tagihan_id', $tagihanBulanDepan->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertNotEmpty($pembayaranQris->bukti_data);

        Storage::disk('local')->delete(
            (string) $pembayaranQris->bukti_pembayaran
        );

        $buktiResponse = $this->actingAs($admin)
            ->get(route('pembayaran.bukti', $pembayaranQris));

        $buktiResponse->assertOk();

        $this->assertStringContainsString(
            'image/png',
            (string) $buktiResponse->headers->get('Content-Type')
        );
    }
}