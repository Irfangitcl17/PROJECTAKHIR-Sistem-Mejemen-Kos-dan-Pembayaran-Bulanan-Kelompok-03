
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Kamar - KosHaven</title>

    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg: #F8F7F2;
            --bg-soft: #F3F1E9;
            --surface: #FFFFFF;
            --surface-soft: #F3F5F0;

            --green: #24483D;
            --green-dark: #18372E;
            --green-light: #315F50;

            --gold: #B99A5D;
            --gold-light: #D0B77F;

            --text: #263C34;
            --muted: #78877F;

            --border: rgba(36, 72, 61, .14);

            --success: #397B58;
            --success-bg: #EAF4EC;

            --danger: #B95F58;
            --danger-bg: #F8EAE8;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            -webkit-tap-highlight-color: transparent;
        }

        button,
        input {
            font-family: inherit;
        }

        /* ==============================
           NAVBAR
        ============================== */

        .detail-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid var(--border);
            padding: 17px 7%;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .detail-nav {
            max-width: 1250px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .detail-logo {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--green-dark);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .detail-logo i {
            color: var(--gold);
            font-size: 23px;
        }

        .detail-logo span {
            color: var(--gold);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            font-weight: 600;
            font-size: 13px;
            transition: color .2s ease, transform .2s ease;
        }

        .back-link:hover {
            color: var(--gold);
            transform: translateX(-3px);
        }

        /* ==============================
           CONTAINER UTAMA
        ============================== */

        .detail-container {
            max-width: 1120px;
            width: 90%;
            margin: 42px auto 70px;
            min-width: 0;
        }

        /* ==============================
           BREADCRUMB
        ============================== */

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 25px;
            line-height: 1.7;
        }

        .breadcrumb a {
            color: var(--green);
            transition: color .2s ease;
        }

        .breadcrumb a:hover {
            color: var(--gold);
            text-decoration: underline;
        }

        .breadcrumb i {
            color: #AAB5AE;
            font-size: 10px;
        }

        /* ==============================
           JUDUL DETAIL
        ============================== */

        .detail-heading {
            margin-bottom: 25px;
        }

        .detail-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .detail-label::before {
            content: "";
            width: 25px;
            height: 2px;
            border-radius: 5px;
            background: var(--gold);
        }

        .detail-heading h1 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: clamp(29px, 3.5vw, 39px);
            line-height: 1.25;
            margin: 11px 0;
            overflow-wrap: anywhere;
        }

        .detail-heading p {
            color: var(--muted);
            margin: 0;
            font-size: 13px;
            line-height: 1.7;
        }

        .detail-heading p i {
            color: var(--gold);
            margin-right: 5px;
        }

        /* ==============================
           LAYOUT DETAIL
        ============================== */

        .detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(280px, 1fr);
            gap: 28px;
            align-items: start;
        }

        .detail-main {
            min-width: 0;
        }

        /* ==============================
           FOTO KAMAR
        ============================== */

        .photo-wrapper {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 13px;
            background: #E8EDE7;
            box-shadow: 0 10px 28px rgba(36, 72, 61, .08);
        }

        .detail-photo {
            width: 100%;
            height: 390px;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform .5s ease;
        }

        .photo-wrapper:hover .detail-photo {
            transform: scale(1.025);
        }

        .photo-caption {
            position: absolute;
            left: 16px;
            bottom: 16px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 30px;
            background: rgba(24, 55, 46, .82);
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 600;
            backdrop-filter: blur(8px);
        }

        .photo-caption i {
            color: var(--gold-light);
        }

        /* ==============================
           KARTU INFORMASI
        ============================== */

        .detail-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 25px;
            margin-top: 21px;
            min-width: 0;
            box-shadow: 0 5px 18px rgba(36, 72, 61, .035);
        }

        .detail-card h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 22px;
            line-height: 1.3;
            margin: 0 0 15px;
        }

        .description {
            color: #68766E;
            line-height: 1.9;
            font-size: 13px;
            margin: 0;
            overflow-wrap: anywhere;
        }

        /* ==============================
           FASILITAS
        ============================== */

        .facility-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .facility-item {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #596A61;
            font-size: 13px;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .facility-icon {
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: var(--surface-soft);
            color: var(--green);
            font-size: 16px;
        }

        /* ==============================
           KARTU PENYEWAAN
        ============================== */

        .booking-card {
            position: sticky;
            top: 105px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 26px;
            min-width: 0;
            box-shadow: 0 8px 25px rgba(36, 72, 61, .055);
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .status i {
            font-size: 8px;
        }

        .status.available {
            color: var(--success);
            background: var(--success-bg);
        }

        .status.unavailable {
            color: var(--danger);
            background: var(--danger-bg);
        }

        .booking-card h2 {
            color: var(--green-dark);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            line-height: 1.35;
            margin: 0 0 10px;
        }

        .booking-card > p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        /* ==============================
           INFORMASI HARGA
        ============================== */

        .login-price {
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 19px 0;
            margin: 21px 0;
        }

        .login-price span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 8px;
        }

        .login-price strong {
            color: var(--green);
            font-size: 15px;
            line-height: 1.5;
            display: block;
        }

        /* ==============================
           TOMBOL LOGIN
        ============================== */

        .login-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 48px;
            background: linear-gradient(110deg, var(--green), var(--green-light));
            color: #FFFFFF;
            text-align: center;
            padding: 13px 15px;
            border: 1px solid rgba(36, 72, 61, .15);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.5;
            box-shadow: 0 7px 18px rgba(36, 72, 61, .13);
            transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .login-button:hover {
            background: linear-gradient(110deg, var(--green-dark), var(--green));
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(36, 72, 61, .19);
        }

        .login-button:active {
            transform: scale(.99);
        }

        .booking-note {
            font-size: 10px !important;
            text-align: center;
            margin-top: 14px !important;
        }

        /* ==============================
           HALAMAN KAMAR TIDAK DITEMUKAN
        ============================== */

        .not-found-card {
            max-width: 600px;
            margin: 50px auto;
            padding: 38px;
            text-align: center;
        }

        .not-found-icon {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #F3F1E9;
            color: var(--gold);
            font-size: 27px;
        }

        .not-found-card h2 {
            margin-bottom: 12px;
        }

        .not-found-card .login-button {
            max-width: 260px;
            margin: 23px auto 0;
        }

        /* ==============================
           FOOTER
        ============================== */

        .detail-footer {
            background: var(--green-dark);
            color: rgba(255, 255, 255, .78);
            padding: 24px 7%;
            text-align: center;
            font-size: 11px;
            line-height: 1.7;
        }

        .detail-footer span {
            color: var(--gold-light);
        }

        /* ==============================
           FOKUS AKSESIBILITAS
        ============================== */

        a:focus-visible {
            outline: 3px solid rgba(185, 154, 93, .65);
            outline-offset: 4px;
        }

        /* ==============================
           LAPTOP KECIL
        ============================== */

        @media (max-width: 1000px) {
            .detail-container {
                width: 92%;
            }

            .detail-layout {
                grid-template-columns: minmax(0, 1.4fr) minmax(260px, 1fr);
                gap: 22px;
            }

            .booking-card {
                padding: 22px;
            }

            .detail-photo {
                height: 340px;
            }
        }

        /* ==============================
           TABLET
        ============================== */

        @media (max-width: 768px) {
            .detail-navbar {
                padding: 16px 5%;
            }

            .detail-layout {
                grid-template-columns: 1fr;
                gap: 22px;
            }

            .booking-card {
                position: static;
            }

            .detail-container {
                width: 90%;
                margin-top: 30px;
                margin-bottom: 50px;
            }

            .detail-heading h1 {
                font-size: 30px;
            }

            .detail-photo {
                height: clamp(250px, 48vw, 360px);
            }

            .booking-card {
                padding: 25px;
            }

            .booking-card h2 {
                font-size: 23px;
            }

            .detail-card {
                padding: 23px;
            }
        }

        /* ==============================
           HP
        ============================== */

        @media (max-width: 520px) {
            .detail-navbar {
                padding: 14px 5%;
            }

            .detail-nav {
                gap: 12px;
            }

            .detail-logo {
                font-size: 21px;
            }

            .detail-logo i {
                font-size: 20px;
            }

            .back-link {
                font-size: 10px;
                gap: 5px;
                text-align: right;
            }

            .detail-container {
                width: 90%;
                margin-top: 25px;
                margin-bottom: 40px;
            }

            .breadcrumb {
                font-size: 10px;
                gap: 6px;
                margin-bottom: 20px;
            }

            .detail-heading {
                margin-bottom: 20px;
            }

            .detail-label {
                font-size: 9px;
            }

            .detail-heading h1 {
                font-size: 27px;
                margin: 8px 0;
            }

            .detail-heading p {
                font-size: 11px;
            }

            .detail-photo {
                height: 250px;
                border-radius: 9px;
            }

            .photo-caption {
                left: 11px;
                bottom: 11px;
                font-size: 9px;
                padding: 7px 10px;
            }

            .detail-card {
                padding: 20px;
                margin-top: 16px;
            }

            .detail-card h2 {
                font-size: 20px;
            }

            .description {
                font-size: 12px;
            }

            .facility-list {
                grid-template-columns: 1fr 1fr;
                gap: 14px 10px;
            }

            .facility-item {
                font-size: 11px;
                gap: 8px;
            }

            .facility-icon {
                width: 32px;
                height: 32px;
                flex-basis: 32px;
                font-size: 15px;
            }

            .booking-card {
                padding: 21px;
                border-radius: 9px;
            }

            .booking-card h2 {
                font-size: 21px;
            }

            .booking-card > p {
                font-size: 11px;
            }

            .login-price strong {
                font-size: 14px;
            }

            .login-button {
                font-size: 11px;
                padding: 12px;
            }

            .detail-footer {
                padding: 20px 5%;
                font-size: 10px;
            }
        }

        /* ==============================
           HP KECIL
        ============================== */

        @media (max-width: 360px) {
            .detail-nav {
                align-items: flex-start;
            }

            .detail-logo {
                font-size: 19px;
            }

            .back-link {
                max-width: 145px;
                line-height: 1.5;
            }

            .detail-heading h1 {
                font-size: 24px;
            }

            .detail-photo {
                height: 215px;
            }

            .detail-card {
                padding: 17px;
            }

            .facility-list {
                grid-template-columns: 1fr;
            }

            .booking-card {
                padding: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>
<body>

@php
    $rooms = [
        1 => [
            'name' => 'Kamar Minimalis Nyaman',
            'type' => 'KAMAR SINGLE',
            'status' => 'Tersedia',
            'image' => asset('image/kamar%20single%201.jpeg'),
            'description' => 'Kamar dengan konsep minimalis yang dirancang untuk memberikan suasana istirahat yang nyaman dan tenang. Cocok untuk kamu yang membutuhkan tempat tinggal praktis dengan fasilitas sehari-hari.',
            'facilities' => ['WiFi', 'AC', 'Kamar Mandi']
        ],

        2 => [
            'name' => 'Kamar Modern Deluxe',
            'type' => 'KAMAR DELUXE',
            'status' => 'Tersedia',
            'image' => asset('image/kamar%20single%202.jpeg'),
            'description' => 'Kamar dengan desain modern dan suasana yang lebih luas. Dilengkapi fasilitas untuk mendukung kenyamanan aktivitas dan waktu istirahat sehari-hari.',
            'facilities' => ['WiFi', 'AC', 'TV']
        ],

        3 => [
            'name' => 'Kamar Premium Eksklusif',
            'type' => 'KAMAR PREMIUM',
            'status' => 'Tersedia',
            'image' => asset('image/kamar%20double%201.jpeg'),
            'description' => 'Pilihan kamar dengan suasana yang lebih eksklusif dan fasilitas tambahan. Dirancang untuk memberikan pengalaman tinggal yang nyaman.',
            'facilities' => ['WiFi', 'AC', 'Pantry']
        ],

        4 => [
            'name' => 'Kamar Elegan dan Luas',
            'type' => 'KAMAR DELUXE',
            'status' => 'Penuh',
            'image' => asset('image/kamar%20double%202.jpeg'),
            'description' => 'Kamar dengan desain elegan dan ruang yang lebih luas. Pilihan ini memiliki fasilitas yang mendukung kebutuhan penghuni sehari-hari.',
            'facilities' => ['WiFi', 'AC', 'Lemari']
        ],
    ];

    $room = $rooms[$id] ?? null;
@endphp
<!-- ==============================
     NAVBAR
============================== -->

<header class="detail-navbar">

    <div class="detail-nav">

        <a href="{{ route('home') }}" class="detail-logo">
            <i class="bi bi-house-heart-fill"></i>
            Kos<span>Haven</span>
        </a>

        <a href="{{ route('home') }}#kamar" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke pilihan kamar
        </a>

    </div>

</header>


@if (!empty($room))

    <!-- ==============================
         DETAIL KAMAR
    ============================== -->

    <main class="detail-container">

        <!-- BREADCRUMB -->

        <nav class="breadcrumb" aria-label="Breadcrumb">

            <a href="{{ route('home') }}">Beranda</a>

            <i class="bi bi-chevron-right"></i>

            <a href="{{ route('home') }}#kamar">Pilihan Kamar</a>

            <i class="bi bi-chevron-right"></i>

            <span>Detail Kamar</span>

        </nav>


        <!-- JUDUL KAMAR -->

        <div class="detail-heading">

            <span class="detail-label">
                {{ $room['type'] }}
            </span>

            <h1>{{ $room['name'] }}</h1>

            <p>
                <i class="bi bi-geo-alt-fill"></i>
                Informasi lokasi tersedia setelah login
            </p>

        </div>


        <!-- LAYOUT DETAIL -->

        <div class="detail-layout">


            <!-- BAGIAN KIRI -->

            <div class="detail-main">

                <!-- FOTO KAMAR -->

                <div class="photo-wrapper">

                    <img
                        src="{{ $room['image'] }}"
                        alt="Foto {{ $room['name'] }}"
                        class="detail-photo"
                        loading="eager"
                    >

                    <div class="photo-caption">
                        <i class="bi bi-house-heart-fill"></i>
                        Hunian nyaman bersama KosHaven
                    </div>

                </div>


                <!-- DESKRIPSI KAMAR -->

                <section class="detail-card">

                    <h2>Tentang Kamar</h2>

                    <p class="description">
                        {{ $room['description'] }}
                    </p>

                </section>


                <!-- FASILITAS KAMAR -->

                <section class="detail-card">

                    <h2>Fasilitas Kamar</h2>

                    <div class="facility-list">

                        @forelse ($room['facilities'] as $facility)

                            @php
                                $facilityName = strtolower(trim($facility));
                            @endphp

                            <div class="facility-item">

                                <span class="facility-icon">

                                    @if (str_contains($facilityName, 'wi-fi') || str_contains($facilityName, 'wifi'))

                                        <i class="bi bi-wifi"></i>

                                    @elseif (str_contains($facilityName, 'ac') || str_contains($facilityName, 'pendingin'))

                                        <i class="bi bi-snow"></i>

                                    @elseif (str_contains($facilityName, 'tv') || str_contains($facilityName, 'televisi'))

                                        <i class="bi bi-tv"></i>

                                    @elseif (str_contains($facilityName, 'pantry') || str_contains($facilityName, 'dapur'))

                                        <i class="bi bi-cup-hot"></i>

                                    @elseif (str_contains($facilityName, 'lemari'))

                                        <i class="bi bi-door-closed"></i>

                                    @elseif (str_contains($facilityName, 'cctv') || str_contains($facilityName, 'keamanan'))

                                        <i class="bi bi-camera-video"></i>

                                    @elseif (str_contains($facilityName, 'laundry') || str_contains($facilityName, 'cuci'))

                                        <i class="bi bi-basket"></i>

                                    @elseif (str_contains($facilityName, 'meja'))

                                        <i class="bi bi-table"></i>

                                    @elseif (str_contains($facilityName, 'kamar mandi') || str_contains($facilityName, 'toilet'))

                                        <i class="bi bi-droplet"></i>

                                    @else

                                        <i class="bi bi-check-circle"></i>

                                    @endif

                                </span>

                                <span>{{ $facility }}</span>

                            </div>

                        @empty

                            <p class="description">
                                Informasi fasilitas kamar belum tersedia.
                            </p>

                        @endforelse

                    </div>

                </section>

            </div>


            <!-- BAGIAN KANAN: INFORMASI PENYEWAAN -->

            <aside class="booking-card">

                <!-- STATUS KAMAR -->

                <span class="status {{ $room['status'] === 'Tersedia' ? 'available' : 'unavailable' }}">

                    <i class="bi bi-circle-fill"></i>

                    {{ $room['status'] }}

                </span>


                <h2>Informasi Penyewaan</h2>

                <p>
                    Tertarik dengan kamar ini? Masuk ke akun KosHaven
                    untuk melihat informasi harga dan melanjutkan proses
                    pemesanan.
                </p>


                <!-- INFORMASI HARGA -->

                <div class="login-price">

                    <span>Harga sewa kamar</span>

                    <strong>
                        Login untuk melihat harga
                    </strong>

                </div>


                <!-- TOMBOL LOGIN -->

                @if ($room['status'] === 'Tersedia')

                    <a href="{{ route('login') }}" class="login-button">

                        Login untuk melihat harga

                        <i class="bi bi-arrow-right"></i>

                    </a>

                @else

                    <a href="{{ route('login') }}" class="login-button">

                        Login untuk informasi kamar

                        <i class="bi bi-arrow-right"></i>

                    </a>

                @endif


                <p class="booking-note">
                    Informasi harga dan pemesanan tersedia setelah login.
                </p>

            </aside>

        </div>

    </main>

@else

    <!-- ==============================
         KAMAR TIDAK DITEMUKAN
    ============================== -->

    <main class="detail-container">

        <section class="detail-card not-found-card">

            <div class="not-found-icon">
                <i class="bi bi-house-x"></i>
            </div>

            <h2>Kamar tidak ditemukan</h2>

            <p class="description">
                Maaf, informasi kamar yang kamu cari belum tersedia.
                Silakan kembali ke halaman pilihan kamar untuk melihat
                kamar lainnya.
            </p>

            <a href="{{ route('home') }}#kamar" class="login-button">

                Kembali ke pilihan kamar

                <i class="bi bi-arrow-right"></i>

            </a>

        </section>

    </main>

@endif


<!-- ==============================
     FOOTER
============================== -->

<footer class="detail-footer">

    © {{ date('Y') }} <span>KosHaven.</span> All Rights Reserved.

</footer>

</body>
</html>
