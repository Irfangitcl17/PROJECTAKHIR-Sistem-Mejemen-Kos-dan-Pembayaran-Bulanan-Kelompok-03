<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Kamar;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintFotoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\KeluhanFotoController;
use App\Http\Controllers\PembayaranBuktiController;
use App\Http\Controllers\PaymentQrisController;
use App\Http\Controllers\KuitansiController;
use App\Http\Controllers\ProfileController;

// ==========================================
// CONTROLLER OWNER
// ==========================================

use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ContractRequestController;
use App\Http\Controllers\Admin\TagihanController as AdminTagihanController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\JadwalKebersihanController;
use App\Http\Controllers\Admin\LaporanKerusakanController;

// ==========================================
// CONTROLLER PENGHUNI / USER
// ==========================================

use App\Http\Controllers\Penghuni\ComplaintController;
use App\Http\Controllers\Penghuni\DashboardController;
use App\Http\Controllers\Penghuni\FasilitasController as PenghuniFasilitasController;
use App\Http\Controllers\Penghuni\NotificationController;
use App\Http\Controllers\Penghuni\KamarController as PenghuniKamarController;
use App\Http\Controllers\Penghuni\RiwayatPembayaranController;
use App\Http\Controllers\Penghuni\TagihanController as PenghuniTagihanController;
use App\Http\Controllers\Penghuni\ContractTerminationController;

// ==========================================
// CONTROLLER PETUGAS
// ==========================================

use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\AktivitasController as PetugasAktivitasController;
use App\Http\Controllers\Petugas\PembayaranController as PetugasPembayaranController;
use App\Http\Controllers\Petugas\PenghuniController as PetugasPenghuniController;
use App\Http\Controllers\Petugas\TagihanController as PetugasTagihanController;
use App\Http\Controllers\Petugas\KamarController as PetugasKamarController;
use App\Http\Controllers\Petugas\BookingController as PetugasBookingController;
use App\Http\Controllers\Petugas\LaporanKerusakanController as PetugasLaporanKerusakanController;
use App\Http\Controllers\Petugas\JadwalKebersihanController as PetugasJadwalKebersihanController;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ==========================================
// DETAIL KAMAR
// ==========================================

Route::get('/kamar/{id}', function ($id) {

    // Ambil data kamar berdasarkan ID
    $kamar = Kamar::find($id);

    // Jika kamar tidak ditemukan
    if (!$kamar) {
        return view('detail-kamar', ['room' => null]);
    }

    // Menyesuaikan status kamar dari database
    $status = match ($kamar->status) {
        'tersedia' => $kamar->tersedia ? 'Tersedia' : 'Penuh',
        'booked_dp' => 'Dipesan (DP)',
        'terisi' => 'Terisi',
        'maintenance' => 'Dalam perbaikan',
        default => ucfirst(str_replace('_', ' ', $kamar->status)),
    };

    // Menyiapkan data kamar untuk halaman detail
    $room = [
        'name' => 'Kamar ' . $kamar->nomor_kamar,

        'type' => 'KAMAR ' . strtoupper($kamar->tipe),

        'status' => $status,

        // Mengambil foto dari Supabase Storage
        'image' => $kamar->foto
            ? Storage::disk('s3')->url($kamar->foto)
            : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=85',

        // Mengambil deskripsi kamar
        'description' => $kamar->deskripsi
            ?: 'Informasi deskripsi kamar belum tersedia.',

        // Mengambil fasilitas kamar
        'facilities' => is_array($kamar->fasilitas)
            ? $kamar->fasilitas
            : [],
    ];

    return view('detail-kamar', compact('room'));

})->whereNumber('id')->name('kamar.detail');


// ==========================================
// AUTENTIKASI KOSHAVEN
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.authenticate');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:3,1')
    ->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// BUKTI PEMBAYARAN DAN KUITANSI
// ==========================================

Route::get('/pembayaran/{pembayaran}/bukti', [
    PembayaranBuktiController::class,
    'show',
])
    ->middleware('auth')
    ->name('pembayaran.bukti');

Route::get('/keluhan/{complaint}/foto', [
    KeluhanFotoController::class,
    'show',
])
    ->middleware('auth')
    ->name('keluhan.foto');

Route::get('/kuitansi/{pembayaran}', [
    KuitansiController::class,
    'show',
])
    ->middleware('auth')
    ->name('kuitansi.show');

Route::get('/api/payment/qris', PaymentQrisController::class)
    ->middleware('auth')
    ->name('api.payment.qris');

// Webhook Midtrans (CSRF-exempt di bootstrap/app.php)
Route::post('/midtrans/notification', [MidtransController::class, 'notification'])
    ->name('midtrans.notification');

// Sinkronisasi status Midtrans (Owner, Petugas, maupun User pemilik transaksi)
Route::post('/midtrans/pembayaran/{pembayaran}/sync', [MidtransController::class, 'checkStatus'])
    ->middleware(['auth', 'throttle:20,1'])
    ->name('midtrans.sync');

Route::get('/laporan-kerusakan/{complaint}/foto', ComplaintFotoController::class)
    ->middleware('auth')
    ->name('laporan-kerusakan.foto');

Route::get('/profil/foto/{user}', [ProfileController::class, 'showFoto'])
    ->middleware('auth')
    ->name('profil.foto');


// ==========================================
// ROUTE OWNER KOSHAVEN
// ==========================================

Route::middleware(['auth', 'role:owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD OWNER

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // ==========================================
        // DATA KAMAR OWNER
        // ==========================================

        Route::get('/kamar', [KamarController::class, 'index'])
            ->name('kamar.index');

        Route::get('/kamar/data', [KamarController::class, 'data'])
            ->name('kamar.data');

        Route::post('/kamar', [KamarController::class, 'store'])
            ->name('kamar.store');

        Route::put('/kamar/{kamar}', [KamarController::class, 'update'])
            ->name('kamar.update');

        Route::delete('/kamar/{kamar}', [KamarController::class, 'destroy'])
            ->name('kamar.destroy');


        // BOOKING DP DAN PELUNASAN CHECK-IN OWNER

        Route::post('/kamar/{kamar}/booking-dp', [
            KamarController::class,
            'bookingDp',
        ])->name('kamar.booking-dp');

        Route::post('/kamar/{kamar}/pelunasan-checkin', [
            KamarController::class,
            'pelunasanCheckIn',
        ])->name('kamar.pelunasan-checkin');

        Route::patch('/kamar/{kamar}/batal-booking', [
            KamarController::class,
            'batalBookingDp',
        ])->name('kamar.batal-booking');


        // ==========================================
        // MASTER FASILITAS DAN PENGUMUMAN
        // ==========================================

        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->except(['create', 'edit', 'show']);

        Route::resource('pengumuman', AnnouncementController::class)
            ->parameters(['pengumuman' => 'announcement'])
            ->except(['create', 'edit', 'show']);


        // ==========================================
        // BOOKING KOS OWNER
        // ==========================================

        Route::get('/booking', [BookingController::class, 'index'])
            ->name('booking.index');

        Route::post('/booking', [BookingController::class, 'store'])
            ->name('booking.store');

        Route::get('/booking/{booking}', [BookingController::class, 'show'])
            ->name('booking.show');

        Route::patch('/booking/{booking}/setujui', [BookingController::class, 'approve'])
            ->name('booking.approve');

        Route::patch('/booking/{booking}/tolak', [BookingController::class, 'reject'])
            ->name('booking.reject');

        Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])
            ->name('booking.destroy');


        // ==========================================
        // PENGAJUAN PERPANJANGAN DAN PEMBERHENTIAN KONTRAK
        // ==========================================

        Route::prefix('pengajuan-kontrak')
            ->name('pengajuan-kontrak.')
            ->controller(ContractRequestController::class)
            ->group(function () {

                // Halaman daftar pengajuan kontrak
                Route::get('/', 'index')
                    ->name('index');

                // Pengajuan perpanjangan
                Route::patch('/perpanjangan/{extension}/setujui', 'approveExtension')
                    ->name('perpanjangan.setujui');

                Route::patch('/perpanjangan/{extension}/tolak', 'rejectExtension')
                    ->name('perpanjangan.tolak');

                // Pengajuan pemberhentian
                Route::patch('/pemberhentian/{termination}/setujui', 'approveTermination')
                    ->name('pemberhentian.setujui');

                Route::patch('/pemberhentian/{termination}/tolak', 'rejectTermination')
                    ->name('pemberhentian.tolak');

                // Penyelesaian checkout setelah tanggal keluar dan kewajiban terpenuhi
                Route::patch('/pemberhentian/{termination}/selesaikan', 'finishTermination')
                    ->name('pemberhentian.selesaikan');
            });


        // ==========================================
        // DATA PENGHUNI OWNER
        // ==========================================

        Route::get('/penghuni', [PenghuniController::class, 'index'])
            ->name('penghuni.index');

        Route::post('/penghuni', [PenghuniController::class, 'store'])
            ->name('penghuni.store');

        Route::put('/penghuni/{id}', [PenghuniController::class, 'update'])
            ->name('penghuni.update');

        Route::patch('/penghuni/{id}/checkout', [PenghuniController::class, 'checkout'])
            ->name('penghuni.checkout');

        Route::delete('/penghuni/{id}', [PenghuniController::class, 'destroy'])
            ->name('penghuni.destroy');


        // ==========================================
        // DATA PETUGAS OWNER
        // ==========================================

        Route::get('/petugas', [PetugasController::class, 'index'])
            ->name('petugas.index');

        Route::post('/petugas', [PetugasController::class, 'store'])
            ->name('petugas.store');

        Route::put('/petugas/{petugas}', [PetugasController::class, 'update'])
            ->name('petugas.update');

        Route::delete('/petugas/{petugas}', [PetugasController::class, 'destroy'])
            ->name('petugas.destroy');


        // ==========================================
        // MANAJEMEN PENGGUNA OWNER
        // ==========================================

        Route::get('/pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna.index');

        Route::post('/pengguna', [PenggunaController::class, 'store'])
            ->name('pengguna.store');

        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])
            ->name('pengguna.update');

        Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])
            ->name('pengguna.destroy');


        // ==========================================
        // DATA TAGIHAN OWNER
        // ==========================================

        Route::get('/tagihan', [AdminTagihanController::class, 'index'])
            ->name('tagihan.index');

        Route::post('/tagihan', [AdminTagihanController::class, 'store'])
            ->name('tagihan.store');

        Route::put('/tagihan/{tagihan}', [AdminTagihanController::class, 'update'])
            ->name('tagihan.update');

        Route::delete('/tagihan/{tagihan}', [AdminTagihanController::class, 'destroy'])
            ->name('tagihan.destroy');


        // ==========================================
        // DATA PEMBAYARAN OWNER
        // ==========================================

        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::patch('/pembayaran/{pembayaran}/verifikasi', [
            PembayaranController::class,
            'verifikasi',
        ])->name('pembayaran.verifikasi');

        Route::patch('/pembayaran/{pembayaran}/tolak', [
            PembayaranController::class,
            'tolak',
        ])->name('pembayaran.tolak');

        Route::patch('/pembayaran/{pembayaran}/refund/konfirmasi', [
            PembayaranController::class,
            'konfirmasiRefund',
        ])->name('pembayaran.refund.konfirmasi');


        // ==========================================
        // LAPORAN OWNER
        // ==========================================

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');


        // ==========================================
        // PROFIL OWNER
        // ==========================================

        Route::get('/profil', [ProfileController::class, 'showAdmin'])
            ->name('profil.index');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
            ->name('profil.password');


        // ==========================================
        // JADWAL & CHECKLIST KEBERSIHAN OWNER
        // ==========================================

        Route::get('/jadwal-kebersihan', [
            JadwalKebersihanController::class,
            'index',
        ])->name('jadwal-kebersihan.index');

        Route::post('/jadwal-kebersihan', [
            JadwalKebersihanController::class,
            'store',
        ])->name('jadwal-kebersihan.store');

        Route::put('/jadwal-kebersihan/{jadwalKebersihan}', [
            JadwalKebersihanController::class,
            'update',
        ])->name('jadwal-kebersihan.update');

        Route::delete('/jadwal-kebersihan/{jadwalKebersihan}', [
            JadwalKebersihanController::class,
            'destroy',
        ])->name('jadwal-kebersihan.destroy');


        // ==========================================
        // LAPORAN KERUSAKAN DAN PERBAIKAN OWNER
        // ==========================================

        Route::get('/laporan-kerusakan', [
            LaporanKerusakanController::class,
            'index',
        ])->name('laporan-kerusakan.index');

        Route::patch('/laporan-kerusakan/{complaint}', [
            LaporanKerusakanController::class,
            'update',
        ])->name('laporan-kerusakan.update');

    });


// ==========================================
// ROUTE PETUGAS KOSHAVEN
// ==========================================

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // DASHBOARD PETUGAS

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        // KELOLA AKUN PETUGAS MASTER
        Route::prefix('akun')
            ->name('akun.')
            ->controller(PetugasController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::put('/{petugas}', 'update')->name('update');
                Route::delete('/{petugas}', 'destroy')->name('destroy');
            });

        // DATA KAMAR & DAPUR PETUGAS
        Route::get('/kamar', [PetugasKamarController::class, 'index'])
            ->name('kamar.index');

        Route::patch('/kamar/{kamar}/status', [PetugasKamarController::class, 'updateStatus'])
            ->name('kamar.status');

        Route::patch('/kamar/{kamar}/kondisi', [PetugasKamarController::class, 'updateKondisi'])
            ->name('kamar.kondisi');

        Route::post('/kamar/{kamar}/pelunasan-checkin', [PetugasKamarController::class, 'pelunasanCheckIn'])
            ->name('kamar.pelunasan-checkin');

        Route::post('/dapur-log', [PetugasKamarController::class, 'storeDapurLog'])
            ->name('dapur.store');

        // LAPORAN KERUSAKAN DAN PERBAIKAN PETUGAS
        Route::get('/laporan-kerusakan', [PetugasLaporanKerusakanController::class, 'index'])
            ->name('laporan-kerusakan.index');

        Route::patch('/laporan-kerusakan/{complaint}', [PetugasLaporanKerusakanController::class, 'update'])
            ->name('laporan-kerusakan.update');

        // DATA PENGHUNI, PENINJAUAN & PEMBERHENTIAN PETUGAS
        Route::get('/penghuni', [PetugasPenghuniController::class, 'index'])
            ->name('penghuni.index');

        Route::post('/penghuni', [PetugasPenghuniController::class, 'store'])
            ->name('penghuni.store');

        Route::put('/penghuni/{id}', [PetugasPenghuniController::class, 'update'])
            ->name('penghuni.update');

        Route::delete('/penghuni/{id}', [PetugasPenghuniController::class, 'destroy'])
            ->name('penghuni.destroy');

        Route::post('/peninjauan', [PetugasPenghuniController::class, 'storePeninjauan'])
            ->name('peninjauan.store');

        Route::patch('/peninjauan/{occupancyReview}', [PetugasPenghuniController::class, 'updatePeninjauan'])
            ->name('peninjauan.update');

        Route::patch('/pemberhentian/{terminationRequest}', [PetugasPenghuniController::class, 'reviewPemberhentian'])
            ->name('pemberhentian.review');

        // BOOKING KOS PETUGAS
        Route::get('/booking', [PetugasBookingController::class, 'index'])
            ->name('booking.index');

        Route::get('/booking/{booking}', [PetugasBookingController::class, 'show'])
            ->name('booking.show');

        Route::patch('/booking/{booking}/setujui', [PetugasBookingController::class, 'approve'])
            ->name('booking.approve');

        Route::patch('/booking/{booking}/tolak', [PetugasBookingController::class, 'reject'])
            ->name('booking.reject');

        Route::get('/tagihan', [PetugasTagihanController::class, 'index'])
            ->name('tagihan.index');

        Route::post('/tagihan/{tagihan}/pengingat', [
            PetugasTagihanController::class,
            'kirimPengingat',
        ])
            ->middleware('throttle:10,1')
            ->name('tagihan.pengingat');


        // ==========================================
        // DATA PEMBAYARAN PETUGAS
        // ==========================================

        Route::get('/pembayaran', [PetugasPembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::post('/pembayaran/tagihan/{tagihan}/tunai', [
            PetugasPembayaranController::class,
            'storeTunai',
        ])->name('pembayaran.tunai');

        Route::patch('/pembayaran/{pembayaran}/verifikasi', [
            PetugasPembayaranController::class,
            'verifikasi',
        ])->name('pembayaran.verifikasi');

        Route::patch('/pembayaran/{pembayaran}/tolak', [
            PetugasPembayaranController::class,
            'tolak',
        ])->name('pembayaran.tolak');

        Route::patch('/pembayaran/{pembayaran}/refund/konfirmasi', [
            PetugasPembayaranController::class,
            'konfirmasiRefund',
        ])->name('pembayaran.refund.konfirmasi');

        // AKTIVITAS, KELUHAN & TUGAS PETUGAS
        Route::get('/aktivitas', [PetugasAktivitasController::class, 'index'])
            ->name('aktivitas.index');

        Route::patch('/keluhan/{complaint}', [PetugasAktivitasController::class, 'updateKeluhan'])
            ->name('keluhan.update');

        Route::post('/tugas', [PetugasAktivitasController::class, 'storeTugas'])
            ->name('tugas.store');

        Route::patch('/tugas/{petugasTask}', [PetugasAktivitasController::class, 'updateTugas'])
            ->name('tugas.update');

        // JADWAL & CHECKLIST KEBERSIHAN PETUGAS
        Route::get('/jadwal-kebersihan', [
            PetugasJadwalKebersihanController::class,
            'index',
        ])->name('jadwal-kebersihan.index');

        Route::patch('/jadwal-kebersihan/{jadwalKebersihan}/checklist/{checklist}', [
            PetugasJadwalKebersihanController::class,
            'updateChecklist',
        ])->name('jadwal-kebersihan.checklist.update');

        Route::patch('/jadwal-kebersihan/{jadwalKebersihan}/catatan', [
            PetugasJadwalKebersihanController::class,
            'updateCatatan',
        ])->name('jadwal-kebersihan.catatan.update');

        Route::get('/profil', [ProfileController::class, 'showPetugas'])
            ->name('profil.index');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
            ->name('profil.password');

    });


// ==========================================
// ROUTE USER / PENGHUNI KOSHAVEN
// ==========================================

Route::middleware(['auth', 'role:user'])
    ->prefix('penghuni')
    ->name('penghuni.')
    ->group(function () {

        // DASHBOARD PENGHUNI

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ==========================================
        // NOTIFIKASI USER
        // ==========================================

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{id}/read', [NotificationController::class, 'read'])
            ->name('notifications.read');

        Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
            ->name('notifications.read-all');

        Route::post('/notifications/{id}/read-page', [NotificationController::class, 'readFromPage'])
            ->name('notifications.read-page');

        Route::post('/notifications/read-all-page', [NotificationController::class, 'readAllFromPage'])
            ->name('notifications.read-all-page');


        // ==========================================
        // KAMAR DAN BOOKING USER
        // ==========================================

        Route::get('/kamar', [PenghuniKamarController::class, 'index'])
            ->name('kamar.index');

        Route::post('/kamar/booking', [PenghuniKamarController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('kamar.booking.store');

        Route::post('/kamar/booking/{booking}/batalkan', [
            PenghuniKamarController::class,
            'batalkan',
        ])
            ->middleware('throttle:5,1')
            ->name('kamar.booking.batalkan');


        // ==========================================
        // PEMBAYARAN DP, PENEMPATAN & PERPANJANGAN KONTRAK
        // ==========================================

        Route::post('/perpanjangan', [
            \App\Http\Controllers\Penghuni\ContractExtensionController::class,
            'store',
        ])
            ->middleware('throttle:5,1')
            ->name('perpanjangan.store');

        Route::patch('/kamar/booking/{booking}/penempatan', [
            PenghuniKamarController::class,
            'aturPenempatan',
        ])
            ->middleware('throttle:10,1')
            ->name('kamar.booking.penempatan');

        // KELUHAN KAMAR & PEMBERHENTIAN NGEKOS

        Route::post('/kamar/keluhan', [
            PenghuniKamarController::class,
            'storeKeluhan',
        ])
            ->middleware('throttle:10,1')
            ->name('kamar.keluhan.store');

        Route::post('/kamar/pemberhentian', [
            PenghuniKamarController::class,
            'ajukanPemberhentian',
        ])
            ->middleware('throttle:5,1')
            ->name('kamar.pemberhentian.store');

        Route::patch('/kamar/pemberhentian/{terminationRequest}/batalkan', [
            PenghuniKamarController::class,
            'batalkanPemberhentian',
        ])
            ->middleware('throttle:5,1')
            ->name('kamar.pemberhentian.batalkan');


        // ==========================================
        // PEMBERHENTIAN KONTRAK PENGHUNI
        // ==========================================

        Route::post('/pemberhentian', [
            ContractTerminationController::class,
            'store',
        ])
            ->middleware('throttle:5,1')
            ->name('pemberhentian.store');


        // ==========================================
        // LAPORAN KONDISI KAMAR
        // ==========================================

        Route::get('/kamar/laporan-kondisi', [
            ComplaintController::class,
            'index',
        ])->name('kamar.laporan-kondisi.index');

        Route::post('/kamar/laporan-kondisi', [
            ComplaintController::class,
            'store',
        ])
            ->middleware('throttle:5,1')
            ->name('kamar.laporan-kondisi.store');


        // ==========================================
        // TAGIHAN USER
        // ==========================================

        Route::get('/tagihan', [PenghuniTagihanController::class, 'index'])
            ->name('tagihan.index');

        Route::post('/tagihan/{tagihan}/bayar', [
            PenghuniTagihanController::class,
            'bayar',
        ])
            ->middleware('throttle:10,1')
            ->name('tagihan.bayar');

        // MIDTRANS PAYMENT GATEWAY (SANDBOX / PRODUCTION)
        Route::post('/tagihan/{tagihan}/midtrans', [
            MidtransController::class,
            'createSnap',
        ])
            ->middleware('throttle:10,1')
            ->name('tagihan.midtrans.create');

        Route::get('/midtrans/finish', [
            MidtransController::class,
            'finish',
        ])->name('midtrans.finish');

        Route::post('/midtrans/pembayaran/{pembayaran}/status', [
            MidtransController::class,
            'checkStatus',
        ])
            ->middleware('throttle:20,1')
            ->name('midtrans.status');

        Route::post('/midtrans/pembayaran/{pembayaran}/cancel', [
            MidtransController::class,
            'cancel',
        ])
            ->middleware('throttle:20,1')
            ->name('midtrans.cancel');


        // ==========================================
        // RIWAYAT PEMBAYARAN USER
        // ==========================================

        Route::get('/riwayat-pembayaran', [RiwayatPembayaranController::class, 'index'])
            ->name('riwayat.index');


        // ==========================================
        // FASILITAS USER
        // ==========================================

        Route::get('/fasilitas', [PenghuniFasilitasController::class, 'index'])
            ->name('fasilitas.index');


        // ==========================================
        // PROFIL USER
        // ==========================================

        Route::get('/profil', [ProfileController::class, 'showPenghuni'])
            ->name('profil.index');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
            ->name('profil.password');

    });
