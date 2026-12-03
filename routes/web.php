
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeluhanFotoController;
use App\Http\Controllers\PembayaranBuktiController;
use App\Http\Controllers\PaymentQrisController;
use App\Http\Controllers\KuitansiController;
use App\Http\Controllers\ProfileController;

// ==========================================
// CONTROLLER ADMIN
// ==========================================

use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TagihanController as AdminTagihanController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\AnnouncementController;

// ==========================================
// CONTROLLER PETUGAS / PENGHUNI
// ==========================================

use App\Http\Controllers\Penghuni\DashboardController;
use App\Http\Controllers\Penghuni\FasilitasController as PenghuniFasilitasController;
use App\Http\Controllers\Penghuni\NotificationController;
use App\Http\Controllers\Penghuni\KamarController as PenghuniKamarController;
use App\Http\Controllers\Penghuni\RiwayatPembayaranController;
use App\Http\Controllers\Penghuni\TagihanController as PenghuniTagihanController;
use App\Http\Controllers\Petugas\AktivitasController as PetugasAktivitasController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\KamarController as PetugasKamarController;
use App\Http\Controllers\Petugas\PembayaranController as PetugasPembayaranController;
use App\Http\Controllers\Petugas\PenghuniController as PetugasPenghuniController;
use App\Http\Controllers\Petugas\TagihanController as PetugasTagihanController;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ==========================================
// DETAIL KAMAR
// ==========================================

Route::get('/kamar/{id}', function ($id) {
    return view('detail-kamar', compact('id'));
})->name('kamar.detail');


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


// ==========================================
// ROUTE ADMIN KOSHAVEN
// ==========================================

Route::middleware(['auth', 'role:owner'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // DATA KAMAR ADMIN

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


        // BOOKING DP DAN PELUNASAN CHECK-IN ADMIN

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


        // MASTER FASILITAS & PENGUMUMAN ADMIN

        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->except(['create', 'edit', 'show']);

        Route::resource('pengumuman', AnnouncementController::class)
            ->parameters(['pengumuman' => 'announcement'])
            ->except(['create', 'edit', 'show']);


        // BOOKING KOS & CHECK-OUT ADMIN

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

        Route::patch('/booking/{booking}/checkout', [BookingController::class, 'checkout'])
            ->name('booking.checkout');

        Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])
            ->name('booking.destroy');


        // DATA PENGHUNI ADMIN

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


        // DATA PETUGAS ADMIN

        Route::get('/petugas', [PetugasController::class, 'index'])
            ->name('petugas.index');

        Route::post('/petugas', [PetugasController::class, 'store'])
            ->name('petugas.store');

        Route::put('/petugas/{petugas}', [PetugasController::class, 'update'])
            ->name('petugas.update');

        Route::delete('/petugas/{petugas}', [PetugasController::class, 'destroy'])
            ->name('petugas.destroy');


        // MANAJEMEN PENGGUNA ADMIN

        Route::get('/pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna.index');

        Route::post('/pengguna', [PenggunaController::class, 'store'])
            ->name('pengguna.store');

        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])
            ->name('pengguna.update');

        Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])
            ->name('pengguna.destroy');


        // DATA TAGIHAN ADMIN

        Route::get('/tagihan', [AdminTagihanController::class, 'index'])
            ->name('tagihan.index');

        Route::post('/tagihan', [AdminTagihanController::class, 'store'])
            ->name('tagihan.store');

        Route::put('/tagihan/{tagihan}', [AdminTagihanController::class, 'update'])
            ->name('tagihan.update');

        Route::delete('/tagihan/{tagihan}', [AdminTagihanController::class, 'destroy'])
            ->name('tagihan.destroy');


        // DATA PEMBAYARAN ADMIN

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


        // LAPORAN ADMIN

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');


        // PROFIL ADMIN

        Route::get('/profil', [ProfileController::class, 'showAdmin'])
            ->name('profil.index');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
            ->name('profil.password');
    });


// ==========================================
// ROUTE PETUGAS KOSHAVEN
// ==========================================

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/kamar', [PetugasKamarController::class, 'index'])
            ->name('kamar.index');

        Route::patch('/kamar/{kamar}/status', [PetugasKamarController::class, 'updateStatus'])
            ->name('kamar.status');

        Route::post('/kamar/{kamar}/pelunasan-checkin', [PetugasKamarController::class, 'pelunasanCheckIn'])
            ->name('kamar.pelunasan-checkin');

        Route::post('/dapur-log', [PetugasKamarController::class, 'storeDapurLog'])
            ->name('dapur.store');

        Route::get('/penghuni', [PetugasPenghuniController::class, 'index'])
            ->name('penghuni.index');

        Route::post('/peninjauan', [PetugasPenghuniController::class, 'storePeninjauan'])
            ->name('peninjauan.store');

        Route::patch('/peninjauan/{occupancyReview}', [PetugasPenghuniController::class, 'updatePeninjauan'])
            ->name('peninjauan.update');

        Route::patch('/pemberhentian/{terminationRequest}', [PetugasPenghuniController::class, 'reviewPemberhentian'])
            ->name('pemberhentian.review');

        Route::get('/tagihan', [PetugasTagihanController::class, 'index'])
            ->name('tagihan.index');

        Route::get('/pembayaran', [PetugasPembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::patch('/pembayaran/{pembayaran}/verifikasi', [
            PetugasPembayaranController::class,
            'verifikasi',
        ])->name('pembayaran.verifikasi');

        Route::patch('/pembayaran/{pembayaran}/tolak', [
            PetugasPembayaranController::class,
            'tolak',
        ])->name('pembayaran.tolak');

        Route::get('/aktivitas', [PetugasAktivitasController::class, 'index'])
            ->name('aktivitas.index');

        Route::patch('/keluhan/{complaint}', [PetugasAktivitasController::class, 'updateKeluhan'])
            ->name('keluhan.update');

        Route::post('/tugas', [PetugasAktivitasController::class, 'storeTugas'])
            ->name('tugas.store');

        Route::patch('/tugas/{petugasTask}', [PetugasAktivitasController::class, 'updateTugas'])
            ->name('tugas.update');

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

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{id}/read', [NotificationController::class, 'read'])
            ->name('notifications.read');

        Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
            ->name('notifications.read-all');

        Route::get('/kamar', [PenghuniKamarController::class, 'index'])
            ->name('kamar.index');

        Route::post('/kamar/booking', [PenghuniKamarController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('kamar.booking.store');


        // BATALKAN BOOKING PENGHUNI

        Route::post('/kamar/booking/{booking}/batalkan', [
            PenghuniKamarController::class,
            'batalkan',
        ])
            ->middleware('throttle:5,1')
            ->name('kamar.booking.batalkan');


        // PEMBAYARAN DP & PENEMPATAN BOOKING USER

        Route::post('/kamar/booking/{booking}/bayar-dp', [
            PenghuniKamarController::class,
            'bayarDp',
        ])
            ->middleware('throttle:5,1')
            ->name('kamar.booking.bayar-dp');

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


        // TAGIHAN PENGHUNI

        Route::get('/tagihan', [PenghuniTagihanController::class, 'index'])
            ->name('tagihan.index');

        Route::post('/tagihan/{tagihan}/bayar', [PenghuniTagihanController::class, 'bayar'])
            ->middleware('throttle:10,1')
            ->name('tagihan.bayar');


        // RIWAYAT PEMBAYARAN PENGHUNI

        Route::get('/riwayat-pembayaran', [RiwayatPembayaranController::class, 'index'])
            ->name('riwayat.index');


        // FASILITAS USER

        Route::get('/fasilitas', [PenghuniFasilitasController::class, 'index'])
            ->name('fasilitas.index');


        // PROFIL PENGHUNI

        Route::get('/profil', [ProfileController::class, 'showPenghuni'])
            ->name('profil.index');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
            ->name('profil.password');
    });


// ==========================================
// JADWAL PENERBITAN TAGIHAN
// ==========================================

Schedule::command('tagihan:terbitkan')
    ->dailyAt('01:00')
    ->withoutOverlapping();
