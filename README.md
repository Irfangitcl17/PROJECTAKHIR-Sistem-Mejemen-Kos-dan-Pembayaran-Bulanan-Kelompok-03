# KosHaven — Sistem Manajemen Kos dan Pembayaran Bulanan

KosHaven adalah platform berbasis web yang dirancang untuk membantu pengelolaan operasional rumah kos secara terintegrasi, mulai dari pengelolaan kamar, data penghuni, pemesanan kamar, pembayaran, hingga pengelolaan tagihan bulanan.

Platform ini dikembangkan untuk mempermudah pemilik kos dan petugas dalam mengelola kegiatan operasional kos serta membantu penghuni memperoleh informasi dan melakukan berbagai kebutuhan administrasi secara online. KosHaven menyediakan sistem pengelolaan yang terstruktur sehingga proses pemesanan kamar, verifikasi pembayaran, dan pemantauan informasi kos dapat dilakukan dengan lebih mudah dan efisien.

## 🌐 Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Aplikasi | KosHaven |
| Kategori | Sistem Manajemen Kos dan Pembayaran Bulanan |
| Kelompok | 3 |
| Kelas | PBWL C |
| Mata Kuliah | Praktikum Pemrograman Berbasis Web Lanjut (PBWL) |
| Framework | Laravel |
| Bahasa Pemrograman | PHP |
| Database | MySQL, PostgreSQL, Supabase |
| Repository | `Sistem-Menejemen-Kos` |
| Website | https://sistem-menejemen-kos.vercel.app/ |
| Link Repository | https://github.com/intannuraini040806-collab/PROJECTAKHIR-Sistem-Menejemen-Kos-dan-Pembayaran-Bulanan-Kelompok3.git |

## 🎯 Tujuan Pengembangan

1. Mempermudah pemilik kos dalam mengelola data kamar, penghuni, petugas, dan kegiatan operasional kos.
2. Memudahkan calon penghuni dalam melihat informasi kamar dan melakukan pemesanan secara online.
3. Menyediakan sistem pengelolaan booking kamar yang terstruktur dan transparan.
4. Mempermudah pengelolaan tagihan serta pencatatan pembayaran kos setiap bulan.
5. Membantu petugas dalam menjalankan tugas operasional dan memantau aktivitas kos.
6. Menyediakan informasi yang terintegrasi antara pemilik kos, petugas, dan penghuni.
7. Meningkatkan efisiensi pengelolaan kos melalui sistem berbasis web.

## ✨ Fitur Utama

### 1. Fitur Pengunjung (Guest)
- Melihat halaman utama KosHaven.
- Melihat daftar kamar yang tersedia.
- Melihat detail informasi kamar.
- Melihat fasilitas dan informasi kos.
- Melakukan registrasi akun.
- Melakukan login untuk mengakses fitur penghuni.

### 2. Fitur Penghuni
- Mengakses dashboard penghuni.
- Mengelola profil akun.
- Melihat informasi kamar yang ditempati.
- Melakukan booking kamar.
- Melakukan pembayaran uang muka (DP) booking.
- Mengunggah bukti pembayaran.
- Memantau status booking dan pembayaran.
- Melihat informasi tagihan bulanan.
- Melakukan pembayaran tagihan kos.
- Melihat riwayat pembayaran.
- Mengajukan perpanjangan kontrak.
- Mengajukan pengakhiran kontrak.
- Melaporkan kondisi atau kerusakan kamar.
- Melihat informasi fasilitas dan pengumuman.
- Menerima notifikasi terkait aktivitas dan informasi kos.

### 3. Fitur Petugas
- Mengakses dashboard petugas.
- Mengelola data kamar.
- Mengelola informasi dan fasilitas kamar.
- Melihat dan mengelola data penghuni.
- Memeriksa serta memproses pengajuan booking.
- Memeriksa bukti pembayaran penghuni.
- Mengelola tagihan pembayaran kos.
- Memantau riwayat pembayaran.
- Mengelola laporan kerusakan kamar.
- Mengelola jadwal kebersihan.
- Melihat aktivitas operasional kos.
- Mengelola profil akun.

### 4. Fitur Owner
- Mengakses dashboard administrasi.
- Mengelola data kamar dan fasilitas kos.
- Mengelola data pengguna dan hak akses.
- Mengelola data petugas dan penghuni.
- Memantau serta mengelola pengajuan booking.
- Memverifikasi pembayaran uang muka (DP).
- Mengelola tagihan bulanan penghuni.
- Memverifikasi pembayaran kos.
- Mengelola kontrak penghuni.
- Memantau pengajuan perpanjangan dan pengakhiran kontrak.
- Mengelola laporan kerusakan kamar.
- Mengelola jadwal kebersihan.
- Mengelola pengumuman kos.
- Melihat laporan dan rekapitulasi pembayaran.
- Memantau aktivitas sistem.
- Mengelola profil akun.

## 🔄 Alur Aplikasi

### 1. Registrasi dan Login
Pengunjung dapat melihat informasi kos dan daftar kamar yang tersedia. Untuk melakukan pemesanan dan menggunakan fitur penghuni, pengguna perlu melakukan registrasi akun terlebih dahulu. Setelah berhasil mendaftar, pengguna dapat login dan mengakses fitur sesuai hak akses yang dimiliki.

### 2. Pemilihan dan Booking Kamar
Pengguna melihat daftar kamar yang tersedia, kemudian memilih kamar sesuai kebutuhan. Setelah menentukan kamar, pengguna mengisi formulir booking dan melengkapi informasi yang diperlukan, termasuk data pemesanan dan pembayaran uang muka (DP).

### 3. Pembayaran dan Verifikasi DP
Pengguna melakukan pembayaran DP sesuai ketentuan booking, kemudian mengunggah bukti pembayaran melalui sistem. Owner melakukan pemeriksaan terhadap bukti pembayaran tersebut.

Hasil pemeriksaan dapat berupa:
- **Disetujui:** Pembayaran DP dikonfirmasi dan proses booking dapat dilanjutkan.
- **Ditolak:** Pembayaran tidak dapat diterima dan perlu ditindaklanjuti sesuai hasil pemeriksaan.

### 4. Persetujuan Booking
Owner atau petugas memeriksa informasi pengajuan booking dan status pembayaran DP. Setelah pengajuan disetujui, data booking diproses untuk melanjutkan tahapan penyewaan kamar.

### 5. Pengelolaan Penghuni dan Kontrak
Setelah proses booking selesai, pengguna menjadi penghuni kos. Sistem menyimpan informasi kamar dan data kontrak penghuni sebagai dasar pengelolaan masa sewa.

### 6. Pengelolaan Tagihan Bulanan
Sistem menyediakan informasi tagihan pembayaran kos berdasarkan periode sewa penghuni. Penghuni dapat melihat rincian tagihan dan melakukan pembayaran melalui sistem.

### 7. Pembayaran dan Verifikasi Tagihan
Penghuni melakukan pembayaran tagihan dan mengunggah bukti pembayaran. Owner atau petugas memeriksa bukti tersebut untuk menentukan status pembayaran. Penghuni dapat memantau status dan riwayat pembayaran melalui akun masing-masing.

### 8. Perpanjangan dan Pengakhiran Kontrak
Penghuni dapat mengajukan perpanjangan masa sewa atau pengakhiran kontrak melalui sistem. Pengajuan tersebut selanjutnya diperiksa oleh pihak pengelola sesuai ketentuan kos.

### 9. Pelaporan dan Pemantauan Operasional
Penghuni dapat melaporkan kondisi atau kerusakan kamar. Petugas dan Owner dapat memantau laporan tersebut serta mengelola tindak lanjutnya. Sistem juga menyediakan pengelolaan jadwal kebersihan, pengumuman, dan aktivitas operasional kos.

## 🛠️ Teknologi yang Digunakan

- **PHP:** Bahasa pemrograman sisi server untuk menjalankan logika aplikasi.
- **Laravel:** Framework PHP untuk membangun aplikasi web dengan pola arsitektur MVC.
- **Blade:** Template engine Laravel untuk membangun tampilan halaman aplikasi.
- **Eloquent ORM:** Pengelolaan basis data dan relasi antartabel menggunakan model Laravel.
- **MySQL:** Sistem manajemen basis data untuk menyimpan data aplikasi.
- **HTML:** Bahasa markup untuk menyusun struktur halaman web.
- **CSS:** Pengaturan tampilan dan desain antarmuka aplikasi.
- **JavaScript:** Menambahkan interaksi dan proses dinamis pada halaman.
- **Vite:** Pengelolaan dan proses build aset frontend.
- **Composer:** Pengelolaan dependency PHP dan Laravel.
- **Node.js dan npm:** Pengelolaan dependency serta kebutuhan proses frontend.
- **Git dan GitHub:** Pengelolaan versi kode dan kolaborasi pengembangan.

## 📚 Implementasi Materi Modul 1–7

Proyek KosHaven dikembangkan dengan menerapkan materi Praktikum Pemrograman Berbasis Web Lanjut sebagai berikut:

| Modul | Materi | Penerapan |
|---|---|---|
| Modul 1 | Pengenalan Laravel, MVC, dan Blade | Penggunaan framework Laravel dengan pemisahan Model, View, dan Controller serta template Blade untuk membangun halaman aplikasi. |
| Modul 2 | Database dan Eloquent ORM | Pengelolaan basis data menggunakan MySQL, model Eloquent, migrasi, serta relasi antartabel untuk data kamar, pengguna, booking, tagihan, dan pembayaran. |
| Modul 3 | CRUD dan Validasi Data | Pengelolaan data kamar, penghuni, petugas, fasilitas, booking, tagihan, dan pembayaran melalui proses tambah, tampil, ubah, hapus, serta validasi data. |
| Modul 4 | RESTful API dan Konsumsi API | Penerapan konsep pengelolaan data melalui route dan controller serta pemrosesan permintaan dan respons aplikasi sesuai kebutuhan sistem. |
| Modul 5 | Authentication dan Role-Based Access Control | Penerapan autentikasi pengguna dan pembatasan hak akses berdasarkan peran Guest, Penghuni, Petugas, dan Owner. |
| Modul 6 | Web Security dan Authorization | Penerapan middleware, validasi input, proteksi CSRF, autentikasi, otorisasi, serta pembatasan akses terhadap fitur dan data sesuai hak pengguna. |
| Modul 7 | SPA, CI/CD, dan Deployment | Pengelolaan aset frontend menggunakan Vite, pengelolaan kode menggunakan Git dan GitHub, serta persiapan proses build dan deployment aplikasi. |

## ⚙️ Petunjuk Instalasi

### Persyaratan Sistem

Pastikan perangkat telah memiliki:
- PHP 8.4 atau versi yang kompatibel dengan proyek.
- Composer.
- Node.js dan npm.
- MySQL,PostgreSQL, Supabase.
- Git.
- Web browser.

Untuk pengguna Windows, Laragon dapat digunakan sebagai lingkungan pengembangan lokal.

### 1. Clone Repository

```bash
git clone [https://github.com/intannuraini040806-collab/PROJECTAKHIR-Sistem-Menejemen-Kos-dan-Pembayaran-Bulanan-Kelompok3.git]
```

Masuk ke direktori proyek:

```bash
cd Sistem-Menejemen-Kos
```

### 2. Instalasi Dependency Backend

```bash
composer install
```

### 3. Instalasi Dependency Frontend

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Windows:

```bash
copy .env.example .env
```

Linux / macOS:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi aplikasi dan basis data pada file `.env`. Contoh konfigurasi untuk MySQL lokal:

```env
APP_NAME=KosHaven
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_menejemen_kos
DB_USERNAME=root
DB_PASSWORD=
```

Buat basis data dengan nama `sistem_menejemen_kos` melalui phpMyAdmin atau pengelola basis data yang digunakan.

Sesuaikan konfigurasi dengan lingkungan masing-masing. Jangan mengunggah file `.env` atau kredensial rahasia ke repository publik.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Migrasi Database

Jalankan perintah berikut untuk membuat struktur tabel berdasarkan migration yang tersedia:

```bash
php artisan migrate
```

Jika proyek memerlukan data awal dari seeder, jalankan seeder yang sesuai dengan konfigurasi proyek.

### 7. Build Aset Frontend

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

Untuk pengembangan frontend, jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

## 🚀 Deployment

KosHaven dikembangkan menggunakan Laravel dan dapat dijalankan pada lingkungan server yang mendukung PHP, Composer, serta MySQL.

Proses deployment perlu menyesuaikan konfigurasi server, basis data, environment, dan kebutuhan penyimpanan aplikasi.

**Website:** [https://sistem-menejemen-kos.vercel.app/]

**Repository:** [https://github.com/intannuraini040806-collab/PROJECTAKHIR-Sistem-Menejemen-Kos-dan-Pembayaran-Bulanan-Kelompok3.git]

## 👥 Anggota Kelompok

Proyek ini dikembangkan oleh Kelompok 3.

| NIM | Nama |
|---|---|
| [250441100006] | [MOHAMMAD IRFAN HARIYONO] |
| [250441100041] | [NUR AISYAH RIZKY JUNITA] |
| [250441100125] | [INTAN NURAINI] |

## 📌 Ketentuan Proyek

Proyek KosHaven merupakan tugas akhir Praktikum Pemrograman Berbasis Web Lanjut (PBWL) yang dikembangkan dengan menerapkan materi pembelajaran Modul 1–7.

Sistem ini berfokus pada pengelolaan operasional kos yang meliputi pengelolaan kamar, pengguna, booking, kontrak, tagihan, pembayaran, serta aktivitas operasional kos.

Repository GitHub digunakan sebagai media penyimpanan dan pengelolaan kode sumber proyek serta mendukung proses kolaborasi selama pengembangan.

***

**KosHaven — Hunian Nyaman, Hidup Lebih Tenang.** 🏡