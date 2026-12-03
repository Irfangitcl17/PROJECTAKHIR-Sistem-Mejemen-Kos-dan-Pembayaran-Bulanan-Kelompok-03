
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - KosHaven</title>

    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --green: #24483D;
            --green-dark: #18372E;
            --green-soft: #527665;
            --green-pale: #EAF1EB;
            --cream: #F5F3EB;
            --white: #FFFFFF;
            --ink: #24332D;
            --muted: #75817A;
            --line: #E5E9E3;
            --gold: #C69B62;
            --shadow: 0 18px 50px rgba(28,55,44,.10);
            --radius: 22px;
            --danger: #B84D45;
            --danger-bg: #FBEFED;
            --success: #34734B;
            --success-bg: #EAF5ED;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
        }

        button, input {
            font-family: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
            -webkit-tap-highlight-color: transparent;
        }

        /* MAIN LAYOUT */

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.04fr) minmax(420px, .96fr);
            background: var(--cream);
            overflow: hidden;
        }

        /* PANEL VISUAL */

        .login-visual {
            position: relative;
            min-height: 100vh;
            overflow: visible;
            isolation: isolate;
            background: var(--green-dark);
            z-index: 2;
        }

        .login-visual::after {
            content: "";
            position: absolute;
            z-index: 1;
            inset: 0;
            background:
                linear-gradient(
                    180deg,
                    rgba(24, 55, 46, .10) 0%,
                    rgba(24, 55, 46, .40) 42%,
                    rgba(24, 55, 46, .96) 100%
                ),
                linear-gradient(
                    90deg,
                    rgba(24, 55, 46, .30),
                    transparent 75%
                );
            pointer-events: none;
        }

        .login-visual img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: saturate(.85);
        }

        .wave-divider {
            position: absolute;
            z-index: 5;
            top: 0;
            right: -1px;
            width: clamp(65px, 7vw, 105px);
            height: 100%;
            pointer-events: none;
            overflow: visible;
        }

        .wave-divider svg {
            display: block;
            width: 100%;
            height: 100%;
        }

        .wave-divider path {
            fill: var(--cream);
        }

        .visual-content {
            position: absolute;
            z-index: 2;
            left: clamp(34px, 8%, 100px);
            right: clamp(55px, 12%, 120px);
            bottom: clamp(48px, 9%, 100px);
            max-width: 590px;
            color: var(--white);
            animation: visualReveal .9s ease both;
        }

        .visual-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: #E9D4B5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.4px;
            text-transform: uppercase;
        }

        .visual-line {
            width: 43px;
            height: 2px;
            background: var(--gold);
            border-radius: 10px;
        }

        .visual-content h1 {
            margin: 22px 0 15px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 4vw, 58px);
            line-height: 1.15;
            font-weight: 600;
            letter-spacing: -.7px;
        }

        .visual-content p {
            max-width: 440px;
            color: rgba(255, 255, 255, .82);
            font-size: 13px;
            line-height: 1.9;
        }

        .visual-caption {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 29px;
            color: rgba(255, 255, 255, .78);
            font-size: 10px;
            letter-spacing: .5px;
        }

        .visual-caption i {
            color: #E9D4B5;
            font-size: 14px;
        }

        /* PANEL FORM */

        .login-content {
            position: relative;
            z-index: 1;
            min-width: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 54px clamp(30px, 7.5%, 90px);
            background:
                radial-gradient(
                    circle at 100% 0%,
                    rgba(198, 155, 98, .10),
                    transparent 35%
                ),
                var(--cream);
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 430px;
            min-width: 0;
            animation: formReveal .8s cubic-bezier(.2, .7, .2, 1) both;
        }

        /* LOGO */

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
            color: var(--green);
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border: 1px solid rgba(198, 155, 98, .42);
            border-radius: 11px;
            background: var(--green);
            color: #E9D4B5;
            font-size: 20px;
            box-shadow: 0 8px 22px rgba(28, 55, 44, .14);
        }

        .logo-gold {
            color: var(--gold);
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading > span {
            display: inline-block;
            margin-bottom: 12px;
            color: var(--green-soft);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2.3px;
        }

        .form-heading h2 {
            margin-bottom: 11px;
            color: var(--green-dark);
            font-family: 'Playfair Display', serif;
            font-size: clamp(31px, 3vw, 39px);
            line-height: 1.2;
            font-weight: 600;
        }

        .form-heading p {
            max-width: 370px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.85;
        }

        /* ALERT */

        .alert-message {
            margin-bottom: 20px;
            padding: 13px 15px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            animation: alertReveal .4s ease both;
        }

        .error-message {
            color: var(--danger);
            background: var(--danger-bg);
            border-color: rgba(184, 77, 69, .20);
        }

        .success-message {
            color: var(--success);
            background: var(--success-bg);
            border-color: rgba(52, 115, 75, .20);
        }

        .alert-message ul {
            margin: 7px 0 0;
            padding-left: 19px;
        }

        .alert-message li + li {
            margin-top: 3px;
        }

        /* INPUT */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: var(--ink);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .2px;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
            border-radius: 9px;
        }

        .input-wrapper.shake {
            animation: inputShake .55s ease-in-out both;
        }

        @keyframes inputShake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-3px); }
            40% { transform: translateX(3px); }
            60% { transform: translateX(-2px); }
            80% { transform: translateX(2px); }
        }

        .input-wrapper > i {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: var(--green-soft);
            font-size: 15px;
            pointer-events: none;
            transition: color .2s ease;
        }

        .input-wrapper input {
            display: block;
            width: 100%;
            height: 51px;
            padding: 0 48px;
            border: 1px solid var(--line);
            border-radius: 9px;
            outline: none;
            background: var(--white);
            color: var(--ink);
            font-size: 12px;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .input-wrapper input::placeholder {
            color: #9AA49D;
            opacity: 1;
        }

        .input-wrapper input:hover {
            border-color: rgba(82, 118, 101, .55);
        }

        .input-wrapper input:focus {
            border-color: var(--green-soft);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(82, 118, 101, .12);
        }

        .input-wrapper:focus-within > i {
            color: var(--green);
        }

        .input-wrapper input.is-invalid {
            border-color: #C97870;
            background: #FFF9F8;
        }

        .input-wrapper input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(201, 120, 112, .12);
        }

        .field-error {
            display: block;
            margin-top: 7px;
            color: var(--danger);
            font-size: 10px;
            line-height: 1.6;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 9px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: var(--green-soft);
            cursor: pointer;
            font-size: 15px;
            transition: background .2s ease, color .2s ease;
        }

        .toggle-password:hover {
            background: var(--green-pale);
            color: var(--green);
        }

        /* FORM OPTIONS */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin: 4px 0 25px;
            font-size: 10px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        .remember input {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--green);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--green);
            font-weight: 700;
            transition: color .2s ease;
        }

        .forgot-link:hover {
            color: var(--gold);
        }

        /* LOGIN BUTTON */

        .login-button {
            position: relative;
            width: 100%;
            min-height: 51px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            padding: 13px 18px;
            border: 1px solid var(--green);
            border-radius: 9px;
            background: var(--green);
            color: var(--white);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .25px;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(28, 55, 44, .14);
            transition:
                background .35s ease,
                border-color .35s ease,
                box-shadow .35s ease,
                transform .2s ease;
        }

        .login-button:hover:not(:disabled) {
            background: var(--green-dark);
            border-color: var(--green-dark);
            transform: translateY(-2px);
            box-shadow: 0 11px 25px rgba(28, 55, 44, .20);
        }

        .login-button:active:not(:disabled) {
            transform: translateY(0);
        }

        .login-button:disabled {
            cursor: wait;
            opacity: .9;
        }

        .button-label {
            display: inline-block;
        }

        .button-arrow {
            font-size: 15px;
        }

        /* LOADING */

        .loading-dots {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .loading-dots span {
            width: 9px;
            height: 9px;
            display: block;
            border-radius: 50%;
            background: var(--white);
            animation: loadingDot .7s ease-in-out infinite;
        }

        .loading-dots span:nth-child(2) {
            animation-delay: .18s;
        }

        @keyframes loadingDot {
            0%, 100% {
                transform: scale(.75);
                opacity: .45;
            }

            50% {
                transform: scale(1.1);
                opacity: 1;
            }
        }

        .login-button.is-loading {
            background: var(--green-dark);
            color: var(--white);
            border-color: var(--green-dark);
            box-shadow: 0 5px 18px rgba(28, 55, 44, .16);
        }

        .login-button.is-loading .button-label,
        .login-button.is-loading .button-arrow {
            display: none;
        }

        .login-button.is-loading .loading-dots {
            display: flex;
        }

        /* FOOTER */

        .register-text {
            margin-top: 25px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            text-align: center;
        }

        .register-text a {
            color: var(--green);
            font-weight: 700;
        }

        .register-text a:hover {
            color: var(--gold);
            text-decoration: underline;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin: 31px auto 0;
            width: 100%;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
            transition: color .2s ease;
        }

        .back-home:hover {
            color: var(--green);
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 3px;
        }

        /* ANIMATIONS */

        @keyframes formReveal {
            from {
                opacity: 0;
                transform: translateX(25px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes visualReveal {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes alertReveal {
            from {
                opacity: 0;
                transform: translateY(-7px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* TABLET */

        @media (max-width: 1024px) {
            .login-page {
                grid-template-columns: minmax(0, .9fr) minmax(390px, 1.1fr);
            }

            .login-content {
                padding: 45px 6%;
            }

            .visual-content {
                left: 7%;
                right: 12%;
            }

            .visual-content h1 {
                font-size: clamp(34px, 4vw, 46px);
            }

            .wave-divider {
                width: 65px;
            }
        }

        /* MOBILE */

        @media (max-width: 850px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .login-visual {
                display: none;
            }

            .login-content {
                min-height: 100vh;
                padding: 55px 7%;
                background:
                    radial-gradient(
                        ellipse at 50% 0%,
                        rgba(82, 118, 101, .10),
                        transparent 48%
                    ),
                    var(--cream);
            }

            .login-form-wrapper {
                max-width: 440px;
            }

            .logo {
                margin-bottom: 42px;
            }
        }

        @media (max-width: 600px) {
            .login-content {
                padding: 38px 24px;
            }

            .logo {
                margin-bottom: 34px;
                font-size: 25px;
            }

            .logo-icon {
                width: 41px;
                height: 41px;
            }

            .form-heading {
                margin-bottom: 26px;
            }

            .form-heading h2 {
                font-size: 32px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .input-wrapper input {
                height: 50px;
            }

            .form-options {
                margin-bottom: 22px;
            }

            .login-button {
                min-height: 50px;
            }

            .back-home {
                margin-top: 27px;
            }
        }

        @media (max-width: 380px) {
            .login-content {
                padding: 31px 19px;
            }

            .logo {
                margin-bottom: 29px;
                font-size: 23px;
            }

            .logo-icon {
                width: 39px;
                height: 39px;
            }

            .form-heading h2 {
                font-size: 29px;
            }

            .form-heading p {
                font-size: 11px;
            }

            .form-options {
                gap: 9px;
                font-size: 9px;
            }

            .register-text {
                font-size: 10px;
            }
        }

        /* REDUCED MOTION */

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
    <link rel="stylesheet" href="{{ asset('css/koshaven-public.css') }}">
</head>

<body>

<div class="login-page">

    <!-- PANEL VISUAL -->
    <section class="login-visual" aria-label="Informasi KosHaven">

        <img
            src="{{ asset('image/gambar utama navbar.jpeg') }}"
            alt="Hunian nyaman KosHaven"
            fetchpriority="high"
        >

        <div class="visual-content">

            <div class="visual-eyebrow">
                <span class="visual-line"></span>
                <span>Selamat datang di KosHaven</span>
            </div>

            <h1>Hunian Nyaman,<br>Hidup Lebih Tenang.</h1>

            <p>
                Masuk ke akunmu dan nikmati kemudahan dalam mengelola
                informasi kamar, tagihan, serta pembayaran kos dalam satu tempat.
            </p>

            <div class="visual-caption">
                <i class="bi bi-shield-check"></i>
                <span>Pengelolaan hunian yang lebih praktis dan terorganisir</span>
            </div>

        </div>

        <div class="wave-divider" aria-hidden="true">
            <svg
                viewBox="0 0 100 1000"
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path d="
                    M 42 0
                    C 15 90, 78 160, 53 250
                    C 28 340, 15 405, 48 500
                    C 82 590, 82 660, 47 750
                    C 12 840, 20 920, 55 1000
                    L 100 1000
                    L 100 0
                    Z
                "/>
            </svg>
        </div>

    </section>

    <!-- PANEL FORM -->
    <main class="login-content">

        <div class="login-form-wrapper">

            <a
                href="{{ url('/') }}"
                class="logo"
                aria-label="KosHaven - halaman utama"
            >
                <span class="logo-icon">
                    <i class="bi bi-house-heart-fill"></i>
                </span>

                <span>
                    Kos<span class="logo-gold">Haven</span>
                </span>
            </a>

            <div class="form-heading">
                <span>AKSES AKUN</span>
                <h2>Selamat Datang!</h2>
                <p>
<<<<<<< HEAD
                    Silakan masuk menggunakan email atau nomor telepon
                    dan kata sandi yang sudah terdaftar.
=======
                    Silakan masuk menggunakan alamat email dan kata sandi
                    yang sudah terdaftar.
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                </p>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if (session('status'))
                <div
                    class="alert-message success-message"
                    role="status"
                    aria-live="polite"
                >
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('status') }}
                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if ($errors->any())
                <div
                    class="alert-message error-message"
                    role="alert"
                    aria-live="assertive"
                >
                    <strong>
                        <i class="bi bi-exclamation-circle-fill"></i>
                        Login belum berhasil.
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form
                id="loginForm"
                method="POST"
                action="{{ route('login.authenticate') }}"
            >
                @csrf

                <!-- EMAIL ATAU NOMOR TELEPON -->
                <div class="form-group">

                    <label for="login">Email atau Nomor Telepon</label>

                    <div class="input-wrapper {{ ($errors->has('login') || $errors->has('email')) ? 'shake' : '' }}">

                        <i class="bi bi-person-badge"></i>

                        <input
                            type="text"
                            id="login"
                            name="login"
                            placeholder="Contoh: nama@gmail.com atau 081234567890"
                            autocomplete="username"
                            value="{{ old('login', old('email')) }}"
                            maxlength="255"
                            required
                            autofocus
                            aria-invalid="{{ ($errors->has('login') || $errors->has('email')) ? 'true' : 'false' }}"
                            aria-describedby="{{ ($errors->has('login') || $errors->has('email')) ? 'loginError' : '' }}"
                            class="{{ ($errors->has('login') || $errors->has('email')) ? 'is-invalid' : '' }}"
                        >

                    </div>

                    @if ($errors->has('login') || $errors->has('email'))
                        <span class="field-error" id="loginError" role="alert">
                            {{ $errors->first('login') ?: $errors->first('email') }}
                        </span>
                    @endif

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">Kata Sandi</label>

                    <div class="input-wrapper {{ $errors->has('password') ? 'shake' : '' }}">

                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            aria-describedby="@error('password') passwordError @enderror"
                            class="@error('password') is-invalid @enderror"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan kata sandi"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye"></i>
                        </button>

                    </div>

                    @error('password')
                        <span class="field-error" id="passwordError" role="alert">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- FORM OPTIONS -->
                <div class="form-options">

                    <label class="remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <span>Ingat saya</span>
                    </label>

                    <a
                        href="#"
                        class="forgot-link"
                        id="forgotLink"
                    >
                        Lupa kata sandi?
                    </a>

                </div>

                <!-- LOGIN BUTTON -->
                <button
                    type="submit"
                    class="login-button"
                    id="loginButton"
                    aria-busy="false"
                >

                    <span class="button-label" id="buttonLabel">
                        Masuk ke Akun
                    </span>

                    <span class="loading-dots" aria-hidden="true">
                        <span></span>
                        <span></span>
                    </span>

                    <i class="bi bi-arrow-right button-arrow"></i>

                </button>

            </form>

            <!-- REGISTER LINK -->
            <p class="register-text">
                Belum memiliki akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>

            <!-- BACK HOME -->
            <a href="{{ url('/') }}" class="back-home">
                <i class="bi bi-arrow-left"></i>
                Kembali ke halaman utama
            </a>

        </div>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');

<<<<<<< HEAD
    const loginInput = document.getElementById('login');

=======
    const emailInput = document.getElementById('email');
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
    const forgotLink = document.getElementById('forgotLink');

    let isSubmitting = false;

    /* SHAKE INPUT */

    function triggerFieldShake(input) {

        if (!input) return;

        const inputWrapper = input.closest('.input-wrapper');

        if (!inputWrapper) return;

        inputWrapper.classList.remove('shake');

        void inputWrapper.offsetWidth;

        inputWrapper.classList.add('shake');
    }

    document.querySelectorAll('.input-wrapper').forEach(function (wrapper) {

        wrapper.addEventListener('animationend', function (event) {

            if (event.animationName === 'inputShake') {
                wrapper.classList.remove('shake');
            }

        });

    });

    /* TOGGLE PASSWORD */

    if (passwordInput && togglePassword) {

        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            togglePassword.innerHTML = isPassword
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

            togglePassword.setAttribute(
                'aria-label',
                isPassword
                    ? 'Sembunyikan kata sandi'
                    : 'Tampilkan kata sandi'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                isPassword ? 'true' : 'false'
            );

        });

    }

    /* FORGOT PASSWORD */

    if (forgotLink) {

        forgotLink.addEventListener('click', function (event) {

            event.preventDefault();

            alert(
                'Fitur lupa kata sandi belum tersedia. ' +
                'Silakan hubungi Owner KosHaven untuk bantuan.'
            );

        });

    }

    /* VALIDASI EMAIL / NOMOR TELEPON */

    if (loginInput) {

        loginInput.addEventListener('input', function () {
            this.setCustomValidity('');
        });

        loginInput.addEventListener('invalid', function () {

            if (this.validity.valueMissing) {

                this.setCustomValidity('Email atau nomor telepon wajib diisi.');

            } else {

                this.setCustomValidity('');

            }

        });

    }

    /* VALIDASI PASSWORD */

    if (passwordInput) {

        passwordInput.addEventListener('input', function () {
            this.setCustomValidity('');
        });

        passwordInput.addEventListener('invalid', function () {

            if (this.validity.valueMissing) {

                this.setCustomValidity('Kata sandi wajib diisi.');

            } else {

                this.setCustomValidity('');

            }

        });

    }

    /* SHAKE SAAT INVALID */

    if (loginForm) {

        loginForm.addEventListener('invalid', function (event) {

            triggerFieldShake(event.target);

        }, true);

    }

    /* PROSES LOGIN */

    if (loginForm && loginButton) {

        loginForm.addEventListener('submit', function (event) {

            if (isSubmitting) {

                event.preventDefault();

                return;

            }

            if (loginInput) {
                loginInput.value = loginInput.value.trim();
            }

            if (!loginForm.checkValidity()) {

                event.preventDefault();

                loginForm.reportValidity();

                return;

            }

            // Aktifkan loading tanpa menunda pengiriman form.
            isSubmitting = true;

            loginButton.disabled = true;

            loginButton.classList.add('is-loading');

            loginButton.setAttribute('aria-busy', 'true');

            // Browser langsung mengirim form ke Laravel.
            // Tidak ada setTimeout atau penundaan animasi.
        });

    }

});
</script>

</body>
</html>
