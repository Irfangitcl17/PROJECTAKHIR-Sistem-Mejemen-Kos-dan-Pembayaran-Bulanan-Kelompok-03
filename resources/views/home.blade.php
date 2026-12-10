<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFFFF">
    <title>KosHaven - Tempat Tinggal Nyaman di Dermo</title>

    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 95px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: var(--white);
            overflow-x: hidden;
        }

        body.menu-open {
            overflow: hidden;
        }

        button, input, select {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .container {
            width: min(1160px, calc(100% - 44px));
            margin: 0 auto;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--green-soft);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .section-heading {
            max-width: 660px;
            margin-bottom: 34px;
        }

        .section-heading h2 {
            margin-top: 12px;
            color: var(--green-dark);
            font-family: Manrope, sans-serif;
            font-size: clamp(29px, 4vw, 43px);
            line-height: 1.18;
            letter-spacing: -1.5px;
        }

        .section-heading h2 span {
            color: var(--green-soft);
        }

        .section-heading p {
            margin-top: 13px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.85;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #FFFFFF;
            border-bottom: 1px solid #E5E9E3;
            box-shadow: 0 4px 18px rgba(24,55,44,.07);
        }

        .nav-inner {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--green-dark);
            font-family: Manrope, sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.8px;
            white-space: nowrap;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: white;
            background: var(--green);
            font-size: 20px;
        }

        .brand-name span {
            color: var(--green-soft);
        }

        .nav-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
            gap: 24px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 0 auto;
        }

        .nav-links a {
            position: relative;
            display: inline-flex;
            align-items: center;
            min-height: 42px;
            padding: 0 12px;
            border-radius: 10px;
            color: #43574C;
            font-size: 13px;
            font-weight: 700;
            transition: color .2s ease, background .2s ease;
        }

        .nav-links a::after {
            content: "";
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 5px;
            height: 2px;
            border-radius: 10px;
            background: var(--green);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .2s ease;
        }

        .nav-links a:hover {
            color: var(--green-dark);
            background: var(--green-pale);
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            transform: scaleX(1);
        }

        .nav-links a.active {
            color: var(--green-dark);
            background: #EDF3EE;
            font-weight: 800;
        }

        .nav-links a:focus-visible,
        .btn-login:focus-visible,
        .btn-register:focus-visible,
        .menu-toggle:focus-visible {
            outline: 3px solid rgba(82,118,101,.35);
            outline-offset: 3px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-login,
        .btn-register {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 19px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            transition: .2s ease;
        }

        .btn-login {
            color: var(--green);
            border: 1px solid #D9E2DA;
            background: white;
        }

        .btn-register {
            color: white;
            background: var(--green);
            border: 1px solid var(--green);
        }

        .btn-login:hover {
            background: var(--green-pale);
            border-color: var(--green-soft);
        }

        .btn-register:hover,
        .btn-primary:hover {
            background: var(--green-dark);
            border-color: var(--green-dark);
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 12px;
            background: var(--green-pale);
            color: var(--green);
            font-size: 23px;
            cursor: pointer;
        }

        .nav-overlay {
            display: none;
        }

        /* =========================
           HERO
        ========================= */

        .hero {
            position: relative;
            min-height: 610px;
            display: flex;
            align-items: center;
            overflow: hidden;
            isolation: isolate;
            background: #294D40;
        }

        .hero-image {
            position: absolute;
            inset: 0;
            z-index: -2;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 54%;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(
                90deg,
                rgba(17,45,35,.91) 0%,
                rgba(24,55,44,.76) 44%,
                rgba(24,55,44,.22) 100%
            );
        }

        .hero-content {
            padding-top: 78px;
            padding-bottom: 130px;
            color: white;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 999px;
            background: rgba(255,255,255,.10);
            color: #F4EBD9;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .hero h1 {
            max-width: 690px;
            margin-top: 24px;
            font-family: Manrope, sans-serif;
            font-size: clamp(39px, 6vw, 66px);
            line-height: 1.08;
            letter-spacing: -2.5px;
            font-weight: 800;
        }

        .hero h1 span {
            color: #D9C49F;
        }

        .hero-copy {
            max-width: 535px;
            margin-top: 20px;
            color: rgba(255,255,255,.82);
            font-size: 15px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-primary,
        .btn-ghost {
            min-height: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            padding: 0 23px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            transition: .2s ease;
        }

        .btn-primary {
            color: white;
            background: var(--green-soft);
            border: 1px solid var(--green-soft);
        }

        .btn-ghost {
            color: white;
            border: 1px solid rgba(255,255,255,.45);
            background: rgba(255,255,255,.08);
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,.17);
        }

        .hero-points {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            margin-top: 37px;
            color: rgba(255,255,255,.88);
            font-size: 12px;
            font-weight: 600;
        }

        .hero-points span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .hero-points i {
            color: #D9C49F;
            font-size: 16px;
        }

        /* =========================
           RENCANA TINGGAL
        ========================= */

        .stay-wrap {
            position: relative;
            z-index: 5;
            margin-top: -55px;
        }

        .stay-card {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
            align-items: center;
            gap: 0;
            padding: 20px 22px;
            border: 1px solid rgba(36,72,61,.08);
            border-radius: 20px;
            background: white;
            box-shadow: var(--shadow);
        }

        .stay-field {
            min-width: 0;
            padding: 5px 16px;
            border-right: 1px solid var(--line);
        }

        .stay-field:first-child {
            padding-left: 4px;
        }

        .stay-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .stay-field select,
        .stay-field input {
            width: 100%;
            min-width: 0;
            min-height: 25px;
            border: 0;
            outline: 0;
            color: var(--green-dark);
            background: transparent;
            font-size: 13px;
            font-weight: 800;
        }

        .stay-field input[readonly] {
            color: var(--green-soft);
            cursor: default;
        }

        .stay-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: 18px;
        }

        .stay-submit,
        .stay-booking {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 18px;
            border: 1px solid var(--green);
            border-radius: 13px;
            color: white;
            background: var(--green);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s ease;
        }

        .stay-submit:hover,
        .stay-booking:hover {
            color: white;
            background: var(--green-dark);
            border-color: var(--green-dark);
            transform: translateY(-2px);
        }

        .stay-booking {
            color: var(--green);
            background: white;
        }

        .stay-booking:hover {
            color: white;
        }

        .stay-price {
            margin-top: 15px;
            padding: 23px;
            border: 1px solid var(--line);
            border-radius: 19px;
            background: #FFFFFF;
            box-shadow: 0 10px 30px rgba(28,55,44,.06);
        }

        .stay-price-heading h3 {
            margin-top: 8px;
            color: var(--green-dark);
            font-family: Manrope, sans-serif;
            font-size: 21px;
            font-weight: 800;
        }

        .stay-price-heading p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
        }

        .stay-price-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .stay-price-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 17px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--cream);
        }

        .stay-price-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--green-pale);
            color: var(--green);
            font-size: 19px;
        }

        .stay-price-item span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .stay-price-item strong {
            display: block;
            margin-top: 5px;
            color: var(--green-dark);
            font-size: 19px;
            font-weight: 800;
        }

        .stay-price-item strong small {
            color: var(--muted);
            font-size: 10px;
            font-weight: 500;
        }

        .stay-price-note {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 17px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .stay-price-note i {
            color: var(--green-soft);
            font-size: 14px;
        }

        /* =========================
           KEUNGGULAN
        ========================= */

        .intro-section {
            padding: 76px 0 54px;
            background: var(--cream);
        }

        .intro-grid {
            display: grid;
            grid-template-columns: 1.1fr repeat(3, 1fr);
            gap: 18px;
            align-items: stretch;
        }

        .intro-lead {
            padding: 10px 20px 10px 0;
        }

        .intro-lead h2 {
            margin-top: 12px;
            color: var(--green-dark);
            font-family: Manrope, sans-serif;
            font-size: 27px;
            line-height: 1.25;
            letter-spacing: -.8px;
        }

        .intro-lead p {
            margin-top: 11px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .benefit-card {
            padding: 22px 19px;
            border: 1px solid rgba(36,72,61,.07);
            border-radius: 18px;
            background: white;
        }

        .benefit-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: var(--green);
            background: var(--green-pale);
            font-size: 19px;
        }

        .benefit-card h3 {
            margin-top: 16px;
            color: var(--green-dark);
            font-size: 14px;
        }

        .benefit-card p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* =========================
           PILIHAN KAMAR
        ========================= */

        .rooms-section {
            padding: 92px 0;
            background: white;
        }

        .rooms-top {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 24px;
        }

        .rooms-note {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            color: var(--green);
            background: var(--green-pale);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .room-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
        }

        .room-card {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: white;
            box-shadow: 0 10px 35px rgba(28,55,44,.06);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .room-card[hidden] {
            display: none !important;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .room-photo {
            position: relative;
            height: 275px;
            overflow: hidden;
            background: var(--cream);
        }

        .room-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .room-card:hover .room-photo img {
            transform: scale(1.04);
        }

        .room-type-pill {
            position: absolute;
            top: 17px;
            left: 17px;
            padding: 9px 13px;
            border-radius: 999px;
            color: var(--green-dark);
            background: rgba(255,255,255,.94);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .8px;
        }

        .room-body {
            padding: 24px;
        }

        .room-availability {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--green-soft);
            font-size: 12px;
            font-weight: 800;
        }

        .availability-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #5C9B71;
        }

        .room-body h3 {
            margin-top: 12px;
            color: var(--green-dark);
            font-family: Manrope, sans-serif;
            font-size: 25px;
            letter-spacing: -.7px;
        }

        .room-body p {
            margin-top: 9px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .room-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 17px;
            margin-top: 18px;
            padding-top: 17px;
            border-top: 1px solid var(--line);
            color: #68766E;
            font-size: 11px;
            font-weight: 700;
        }

        .room-meta span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .room-meta i {
            color: var(--green-soft);
            font-size: 15px;
        }

        .room-card-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 21px;
        }

        .room-card-action small {
            color: var(--muted);
            font-size: 11px;
        }

        .room-price {
            color: var(--green-dark) !important;
            font-size: 16px !important;
            font-weight: 800;
        }

        .room-price span {
            color: var(--muted);
            font-size: 11px;
            font-weight: 500;
        }

        .room-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            font-size: 12px;
            font-weight: 900;
        }

        .room-link:hover {
            color: var(--green-dark);
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 45px 20px;
            text-align: center;
            border: 1px dashed #CBD8CE;
            border-radius: 18px;
            color: var(--muted);
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: var(--green-soft);
            font-size: 35px;
        }

        .empty-state strong {
            display: block;
            color: var(--green-dark);
            font-size: 17px;
        }

        .empty-state p {
            margin-top: 8px;
            font-size: 13px;
        }

        /* =========================
           TENTANG KOSHAVEN
        ========================= */

        .about-section {
            padding: 85px 0;
            background: var(--cream);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
        }

        .about-visual {
            position: relative;
            min-height: 390px;
            overflow: hidden;
            border-radius: 26px;
            background: #DCE6DC;
        }

        .about-visual img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-badge {
            position: absolute;
            right: 18px;
            bottom: 18px;
            max-width: 210px;
            padding: 17px;
            border-radius: 16px;
            background: white;
            box-shadow: var(--shadow);
        }

        .about-badge strong {
            display: block;
            color: var(--green-dark);
            font-size: 14px;
        }

        .about-badge span {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .about-copy h2 {
            margin-top: 13px;
            color: var(--green-dark);
            font-family: Manrope, sans-serif;
            font-size: clamp(30px, 4vw, 42px);
            line-height: 1.2;
            letter-spacing: -1.5px;
        }

        .about-copy h2 span {
            color: var(--green-soft);
        }

        .about-copy > p {
            margin-top: 16px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        .about-checks {
            display: grid;
            gap: 12px;
            margin-top: 22px;
        }

        .about-checks span {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #53645A;
            font-size: 13px;
            font-weight: 700;
        }

        .about-checks i {
            color: #5A9670;
            font-size: 17px;
        }

        /* =========================
           LOKASI
        ========================= */

        .location-section {
            padding: 88px 0;
            background: white;
        }

        .location-grid {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: 35px;
            align-items: stretch;
        }

        .location-copy {
            padding: 18px 0;
        }

        .location-copy h2 {
            margin-top: 13px;
            color: var(--green-dark);
            font-family: Manrope, sans-serif;
            font-size: clamp(29px, 4vw, 40px);
            line-height: 1.2;
            letter-spacing: -1.3px;
        }

        .location-copy p {
            margin-top: 15px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        .location-address {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 23px;
            padding: 16px;
            border-radius: 15px;
            background: var(--cream);
            color: var(--green-dark);
        }

        .location-address i {
            color: var(--green-soft);
            font-size: 20px;
        }

        .location-address strong {
            display: block;
            font-size: 12px;
        }

        .location-address span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .map-frame {
            min-height: 350px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: var(--cream);
        }

        .map-frame iframe {
            display: block;
            width: 100%;
            min-height: 350px;
            border: 0;
            border-radius: 20px;
        }

        .map-placeholder {
            min-height: 350px;
            display: grid;
            place-items: center;
            padding: 25px;
            text-align: center;
            color: var(--muted);
        }

        .map-placeholder i {
            display: block;
            margin-bottom: 12px;
            color: var(--green-soft);
            font-size: 38px;
        }

        .map-placeholder strong {
            display: block;
            color: var(--green-dark);
            font-size: 16px;
        }

        .map-placeholder p {
            max-width: 360px;
            margin-top: 8px;
            font-size: 12px;
            line-height: 1.7;
        }

        /* =========================
           CTA DAN FOOTER
        ========================= */

        .cta-section {
            padding: 70px 0;
            background: var(--green-dark);
        }

        .cta-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .cta-inner h2 {
            color: white;
            font-family: Manrope, sans-serif;
            font-size: clamp(25px, 4vw, 36px);
            letter-spacing: -1px;
        }

        .cta-inner p {
            margin-top: 9px;
            color: rgba(255,255,255,.72);
            font-size: 13px;
            line-height: 1.7;
        }

        .cta-inner .btn-primary {
            flex-shrink: 0;
            background: #6C927C;
            border-color: #6C927C;
        }

        .footer {
            padding: 48px 0 25px;
            background: #122A22;
            color: rgba(255,255,255,.75);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1.3fr;
            gap: 35px;
        }

        .footer .brand {
            color: white;
        }

        .footer-description {
            max-width: 330px;
            margin-top: 15px;
            color: rgba(255,255,255,.58);
            font-size: 12px;
            line-height: 1.8;
        }

        .footer h4 {
            margin-bottom: 17px;
            color: white;
            font-size: 13px;
        }

        .footer-links {
            display: grid;
            gap: 12px;
        }

        .footer-links a,
        .footer-links span {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,.65);
            font-size: 12px;
            line-height: 1.6;
            transition: color .2s ease, transform .2s ease;
        }

        .footer-links a:hover {
            color: white;
            transform: translateX(4px);
        }

        .footer-links a i {
            width: 17px;
            color: #B9D2C0;
            font-size: 15px;
            text-align: center;
        }

        .footer-links .contact-whatsapp i {
            color: #4DCE79;
            font-size: 18px;
        }

        .footer-links .contact-email i {
            color: #D9C49F;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.12);
            color: rgba(255,255,255,.45);
            font-size: 11px;
        }

        /* =========================
           TOMBOL KEMBALI KE ATAS
        ========================= */

        .back-to-top {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 999;
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 15px;
            background: var(--green);
            color: white;
            font-size: 21px;
            box-shadow: 0 8px 25px rgba(24,55,44,.23);
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(12px);
            transition: .25s ease;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: var(--green-dark);
            transform: translateY(-4px);
        }

        /* =========================
           RESPONSIVE TABLET
        ========================= */

        @media (max-width: 980px) {
            .nav-links {
                gap: 5px;
            }

            .nav-links a {
                padding: 0 9px;
                font-size: 12px;
            }

            .stay-card {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 17px;
            }

            .stay-field {
                padding: 5px 12px;
                border-right: 0;
            }

            .stay-field:first-child {
                padding-left: 12px;
            }

            .stay-actions {
                grid-column: 1 / -1;
                margin: 0;
            }

            .stay-submit,
            .stay-booking {
                flex: 1;
            }

            .intro-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .intro-lead {
                grid-column: 1 / -1;
            }

            .about-grid {
                gap: 32px;
            }

            .footer-grid {
                grid-template-columns: 1.3fr 1fr 1fr;
                gap: 28px;
            }

            .footer-grid > div:first-child {
                grid-column: 1 / -1;
            }
        }

        /* =========================
           RESPONSIVE MOBILE
        ========================= */

        @media (max-width: 760px) {
            .container {
                width: min(100% - 32px, 560px);
            }

            .nav-inner {
                min-height: 68px;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .nav-panel {
                position: fixed;
                top: 68px;
                right: -100%;
                bottom: 0;
                z-index: 1002;
                width: min(330px, 86vw);
                display: flex;
                flex-direction: column;
                align-items: stretch;
                justify-content: flex-start;
                gap: 25px;
                padding: 28px 23px;
                background: white;
                box-shadow: -15px 20px 35px rgba(20,45,35,.13);
                transition: right .28s ease;
                overflow-y: auto;
            }

            .nav-panel.show {
                right: 0;
            }

            .nav-links {
                width: 100%;
                display: grid;
                gap: 5px;
                margin: 0;
            }

            .nav-links a {
                min-height: 46px;
                padding: 0 12px;
                border-radius: 10px;
                border-bottom: 1px solid var(--line);
            }

            .nav-links a::after {
                left: 12px;
                right: auto;
                bottom: 9px;
                width: 25px;
            }

            .nav-links a.active {
                background: var(--green-pale);
            }

            .nav-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .nav-overlay.show {
                position: fixed;
                inset: 68px 0 0;
                z-index: 999;
                display: block;
                background: rgba(15,35,27,.48);
            }

            .hero {
                min-height: 610px;
            }

            .hero::after {
                background: linear-gradient(
                    90deg,
                    rgba(17,45,35,.91),
                    rgba(24,55,44,.58)
                );
            }

            .hero-content {
                padding-top: 65px;
                padding-bottom: 105px;
            }

            .hero h1 {
                letter-spacing: -1.6px;
            }

            .hero-copy {
                font-size: 13px;
            }

            .hero-points {
                gap: 13px 18px;
            }

            .stay-wrap {
                margin-top: -45px;
            }

            .stay-card {
                grid-template-columns: 1fr 1fr;
                padding: 16px;
            }

            .stay-field {
                padding: 5px 3px;
            }

            .stay-field:first-child {
                padding-left: 3px;
            }

            .stay-actions {
                grid-column: 1 / -1;
                width: 100%;
            }

            .stay-submit,
            .stay-booking {
                flex: 1;
                min-width: 0;
                padding: 0 12px;
            }

            .stay-price {
                padding: 18px;
            }

            .stay-price-grid {
                grid-template-columns: 1fr;
            }

            .intro-section {
                padding: 58px 0 45px;
            }

            .intro-grid {
                grid-template-columns: 1fr 1fr;
            }

            .intro-lead {
                grid-column: 1 / -1;
            }

            .benefit-card {
                padding: 18px 15px;
            }

            .rooms-section,
            .location-section {
                padding: 68px 0;
            }

            .rooms-top {
                display: block;
            }

            .rooms-note {
                margin: -10px 0 24px;
            }

            .room-grid {
                grid-template-columns: 1fr;
            }

            .room-photo {
                height: 245px;
            }

            .room-body {
                padding: 21px;
            }

            .about-section {
                padding: 65px 0;
            }

            .about-grid,
            .location-grid {
                grid-template-columns: 1fr;
                gap: 27px;
            }

            .about-visual {
                min-height: 300px;
            }

            .map-frame,
            .map-frame iframe,
            .map-placeholder {
                min-height: 300px;
            }

            .cta-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 30px 22px;
            }

            .footer-grid > div:first-child {
                grid-column: 1 / -1;
            }

            .back-to-top {
                right: 17px;
                bottom: 17px;
                width: 44px;
                height: 44px;
            }
        }

        @media (max-width: 420px) {
            .brand {
                font-size: 20px;
            }

            .brand-icon {
                width: 39px;
                height: 39px;
            }

            .hero {
                min-height: 650px;
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero-actions {
                display: grid;
                grid-template-columns: 1fr;
            }

            .btn-primary,
            .btn-ghost {
                width: 100%;
            }

            .stay-card {
                grid-template-columns: 1fr;
            }

            .stay-field {
                padding: 7px 3px;
                border-bottom: 1px solid var(--line);
            }

            .stay-actions {
                grid-column: auto;
                flex-direction: column;
                align-items: stretch;
            }

            .stay-submit,
            .stay-booking {
                width: 100%;
                min-height: 46px;
            }

            .intro-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid > div:first-child {
                grid-column: auto;
            }

            .footer-bottom {
                flex-direction: column;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-inner">

            <a href="{{ route('home') }}" class="brand" aria-label="KosHaven Beranda">
                <span class="brand-icon">
                    <i class="bi bi-house-heart-fill"></i>
                </span>
                <span class="brand-name">Kos<span>Haven</span></span>
            </a>

            <div class="nav-panel" id="navPanel">

                <nav class="nav-links" aria-label="Navigasi utama">
                    <a href="#home" class="active">Beranda</a>
                    <a href="#kamar">Pilihan Kamar</a>
                    <a href="#fasilitas">Fasilitas</a>
                    <a href="#lokasi">Lokasi</a>
                    <a href="#tentang">Tentang Kami</a>
                </nav>

                <div class="nav-actions">
                    <a href="{{ route('login') }}" class="btn-login">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-register">Daftar</a>
                </div>

            </div>

            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu"
                aria-expanded="false"
            >
                <i class="bi bi-list"></i>
            </button>

        </div>
    </header>

    <div class="nav-overlay" id="navOverlay"></div>

    <!-- HERO -->
    <main>

        <section class="hero" id="home">

            <img
                class="hero-image"
                src="{{ asset('image/gambar utama navbar.jpeg') }}"
                alt="Area hunian KosHaven"
                fetchpriority="high"
            >

            <div class="container hero-content">

                <span class="hero-tag">
                    <i class="bi bi-stars"></i>
                    TEMPAT TINGGAL NYAMAN DI DERMO
                </span>

                <h1>
                    Temukan Kos Nyaman,<br>
                    <span>Mulai Cerita Barumu.</span>
                </h1>

                <p class="hero-copy">
                    Temukan tempat tinggal yang terasa seperti rumah.
                    KosHaven hadir dengan pilihan kamar Single dan Double
                    untuk menemani aktivitas dan keseharianmu.
                </p>

                <div class="hero-actions">
                    <a href="#kamar" class="btn-primary">
                        Jelajahi Kamar
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="#lokasi" class="btn-ghost">
                        Lihat Lokasi
                        <i class="bi bi-geo-alt"></i>
                    </a>
                </div>

                <div class="hero-points">
                    <span>
                        <i class="bi bi-shield-check"></i>
                        Lingkungan nyaman
                    </span>

                    <span>
                        <i class="bi bi-house-heart"></i>
                        Pilihan kamar fleksibel
                    </span>

                    <span>
                        <i class="bi bi-calendar-check"></i>
                        Durasi tinggal pilihanmu
                    </span>
                </div>

            </div>
        </section>

        <!-- RENCANA TINGGAL -->
        <section class="stay-wrap" aria-label="Pilihan waktu tinggal">
            <div class="container">

                <form class="stay-card" id="stayForm">

                    <div class="stay-field">
                        <label for="stayDuration">Durasi tinggal</label>
                        <select id="stayDuration" name="durasi">
                            <option value="1">1 Bulan</option>
                            <option value="3">3 Bulan</option>
                            <option value="6">6 Bulan</option>
                        </select>
                    </div>

                    <div class="stay-field">
                        <label for="stayType">Tipe kamar</label>
                        <select id="stayType" name="tipe">
                            <option value="">Semua tipe kamar</option>
                            <option value="single">Kamar Single</option>
                            <option value="double">Kamar Double</option>
                        </select>
                    </div>

                    <div class="stay-field">
                        <label for="stayDate">Rencana Check-in</label>
                        <input
                            type="date"
                            id="stayDate"
                            name="tanggal_mulai"
                            required
                        >
                    </div>

                    <div class="stay-field">
                        <label for="stayCheckout">Rencana Check-out</label>
                        <input
                            type="date"
                            id="stayCheckout"
                            name="tanggal_keluar"
                            readonly
                            placeholder="Otomatis dihitung"
                        >
                    </div>

                    <div class="stay-actions">
                        <button class="stay-submit" type="submit">
                            <i class="bi bi-search"></i>
                            Cari Kamar
                        </button>

                        <a
                            href="{{ route('login') }}"
                            class="stay-booking"
                            aria-label="Login terlebih dahulu untuk booking kamar"
                        >
                            <i class="bi bi-calendar-check"></i>
                            Booking Sekarang
                        </a>
                    </div>

                </form>

                <!-- INFORMASI HARGA -->
                <div class="stay-price">

                    <div class="stay-price-heading">
                        <span class="eyebrow">INFORMASI HARGA</span>
                        <h3>Kisaran Harga Kamar</h3>
                        <p>Pilih kamar sesuai kebutuhan dan anggaranmu.</p>
                    </div>

                    <div class="stay-price-grid">

                        <div class="stay-price-item">
                            <div class="stay-price-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div>
                                <span>Kamar Single</span>
                                <strong>
                                    Rp{{ number_format($hargaSingle ?? 1500000, 0, ',', '.') }} <small>/ bulan</small>
                                </strong>
                            </div>
                        </div>

                        <div class="stay-price-item">
                            <div class="stay-price-icon">
                                <i class="bi bi-people"></i>
                            </div>

                            <div>
                                <span>Kamar Double</span>
                                <strong>
                                    Rp{{ number_format($hargaDouble ?? 2000000, 0, ',', '.') }} <small>/ bulan</small>
                                </strong>
                            </div>
                        </div>

                    </div>

                    <p class="stay-price-note">
                        <i class="bi bi-info-circle"></i>
                        Harga dapat dilihat tanpa login. Untuk melakukan
                        booking, silakan masuk atau daftar terlebih dahulu.
                    </p>

                </div>

            </div>
        </section>

        <!-- KEUNGGULAN KOSHAVEN -->
        <section class="intro-section" id="fasilitas">
            <div class="container intro-grid">

                <div class="intro-lead">
                    <span class="eyebrow">KENYAMANAN SETIAP HARI</span>

                    <h2>
                        Lebih dari sekadar tempat untuk beristirahat.
                    </h2>

                    <p>
                        Ruang yang nyaman untuk beraktivitas, beristirahat,
                        dan menjalani rutinitas sehari-hari.
                    </p>
                </div>

                <article class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h3>Lingkungan Nyaman</h3>
                    <p>
                        Suasana tempat tinggal yang mendukung waktu istirahat
                        dan aktivitasmu.
                    </p>
                </article>

                <article class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-house-check"></i>
                    </div>
                    <h3>Kamar Terawat</h3>
                    <p>
                        Pilihan ruang tinggal yang disiapkan agar terasa
                        nyaman setiap hari.
                    </p>
                </article>

                <article class="benefit-card">
                    <div class="benefit-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h3>Pembayaran Praktis</h3>
                    <p>
                        Informasi dan pembayaran kos dikelola melalui
                        sistem KosHaven.
                    </p>
                </article>

            </div>
        </section>

        <!-- PILIHAN KAMAR -->
        <section class="rooms-section" id="kamar">
            <div class="container">

                <div class="rooms-top">
                    <div class="section-heading">
                        <span class="eyebrow">PILIHAN KAMAR KOS</span>

                        <h2>
                            Temukan ruang yang
                            <span>pas untukmu.</span>
                        </h2>

                        <p>
                            Pilih tipe kamar sesuai kebutuhan.
                            Tersedia pilihan kamar Single dan Double
                            dengan informasi jumlah unit yang diperbarui
                            berdasarkan data KosHaven.
                        </p>
                    </div>

                    <span class="rooms-note">
                        <i class="bi bi-check-circle-fill"></i>
                        Pilihan Single &amp; Double
                    </span>
                </div>

                <div class="room-grid" id="roomGrid">

                    <!-- KAMAR SINGLE -->
                    <article class="room-card" data-room-type="single">

                        <div class="room-photo">
                            <img
                                src="{{ asset('image/kamar single 1.jpeg') }}"
                                alt="Kamar Single KosHaven"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('image/gambar 1.jpeg') }}';"
                            >

                            <span class="room-type-pill">
                                KAMAR SINGLE
                            </span>
                        </div>

                        <div class="room-body">

                            <span class="room-availability">
                                <span class="availability-dot"></span>
                                {{ $totalSingle }} Unit Tersedia
                            </span>

                            <h3>Kamar Single</h3>

                            <p>
                                Pilihan kamar untuk kamu yang menginginkan
                                ruang pribadi yang nyaman untuk beristirahat
                                dan menjalani aktivitas sehari-hari.
                            </p>

                            <div class="room-meta">
                                <span>
                                    <i class="bi bi-person"></i>
                                    1 Penghuni
                                </span>

                                <span>
                                    <i class="bi bi-house"></i>
                                    Ruang pribadi
                                </span>
                            </div>

                            <div class="room-card-action">
                                <small class="room-price">
                                    Rp{{ number_format($hargaSingle ?? 1500000, 0, ',', '.') }} <span>/ bulan</span>
                                </small>

                                <a
                                    href="{{ route('login') }}"
                                    class="room-link"
                                >
                                    Booking Kamar
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>

                        </div>
                    </article>

                    <!-- KAMAR DOUBLE -->
                    <article class="room-card" data-room-type="double">

                        <div class="room-photo">
                            <img
                                src="{{ asset('image/kamar double 1.jpeg') }}"
                                alt="Kamar Double KosHaven"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('image/gambar 2.jpeg') }}';"
                            >

                            <span class="room-type-pill">
                                KAMAR DOUBLE
                            </span>
                        </div>

                        <div class="room-body">

                            <span class="room-availability">
                                <span class="availability-dot"></span>
                                {{ $totalDouble }} Unit Tersedia
                            </span>

                            <h3>Kamar Double</h3>

                            <p>
                                Pilihan kamar dengan kapasitas lebih banyak
                                dan ruang yang nyaman untuk kebutuhan tinggal
                                bersama.
                            </p>

                            <div class="room-meta">
                                <span>
                                    <i class="bi bi-people"></i>
                                    2 Penghuni
                                </span>

                                <span>
                                    <i class="bi bi-house"></i>
                                    Ruang lebih lega
                                </span>
                            </div>

                            <div class="room-card-action">
                                <small class="room-price">
                                    Rp{{ number_format($hargaDouble ?? 2000000, 0, ',', '.') }} <span>/ bulan</span>
                                </small>

                                <a
                                    href="{{ route('login') }}"
                                    class="room-link"
                                >
                                    Booking Kamar
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>

                        </div>
                    </article>

                </div>

                <div class="empty-state" id="roomEmpty" hidden>
                    <i class="bi bi-house-exclamation"></i>
                    <strong>Tipe kamar tidak ditemukan</strong>
                    <p>
                        Silakan pilih tipe kamar lainnya.
                    </p>
                </div>

            </div>
        </section>

        <!-- TENTANG KOSHAVEN -->
        <section class="about-section" id="tentang">
            <div class="container about-grid">

                <div class="about-visual">
                    <img
                        src="{{ asset('image/gambar urutan pintu.jpeg') }}"
                        alt="Area hunian KosHaven"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ asset('image/gambar 2.jpeg') }}';"
                    >

                    <div class="about-badge">
                        <strong>Tempat untuk merasa nyaman</strong>
                        <span>
                            Hunian yang mendukung keseharianmu di Dermo.
                        </span>
                    </div>
                </div>

                <div class="about-copy">

                    <span class="eyebrow">TENTANG KOSHAVEN</span>

                    <h2>
                        Tempat tinggal yang terasa
                        <span>lebih dekat dengan rumah.</span>
                    </h2>

                    <p>
                        KosHaven membantu calon penghuni menemukan pilihan
                        tempat tinggal dengan informasi kamar yang lebih
                        mudah dipahami.
                    </p>

                    <p>
                        Mulai dari memilih tipe kamar hingga menentukan
                        rencana waktu tinggal, semuanya dirancang agar
                        pengalaman mencari kos menjadi lebih praktis.
                    </p>

                    <div class="about-checks">
                        <span>
                            <i class="bi bi-check-circle-fill"></i>
                            Pilihan kamar Single dan Double
                        </span>

                        <span>
                            <i class="bi bi-check-circle-fill"></i>
                            Pilihan durasi tinggal 1, 3, dan 6 bulan
                        </span>

                        <span>
                            <i class="bi bi-check-circle-fill"></i>
                            Informasi kamar terhubung dengan data KosHaven
                        </span>
                    </div>

                </div>

            </div>
        </section>

        <!-- LOKASI KOSHAVEN -->
        <section class="location-section" id="lokasi">
            <div class="container location-grid">

                <div class="location-copy">

                    <span class="eyebrow">
                        <i class="bi bi-geo-alt"></i>
                        TEMUKAN LOKASI KAMI
                    </span>

                    <h2>
                        Lokasi yang mudah kamu temukan.
                    </h2>

                    <p>
                        KosHaven berada di kawasan Dermo.
                        Kamu bisa melihat lokasi dan area sekitar
                        sebelum menentukan pilihan tempat tinggal.
                    </p>

                    <div class="location-address">
                        <i class="bi bi-geo-alt-fill"></i>

                        <div>
                            <strong>Lokasi KosHaven</strong>
                            <span>
                                Dermo — detail alamat dan titik peta
                                akan disesuaikan dengan lokasi yang
                                diberikan.
                            </span>
                        </div>
                    </div>

                </div>

                <div class="map-frame">

                    <iframe
                        src="https://www.google.com/maps?q=-7.1556446,112.7808196&output=embed"
                        width="100%"
                        height="400"
                        style="border:0; border-radius:20px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                </div>

            </div>
        </section>

        <!-- AJAKAN MENDAFTAR -->
        <section class="cta-section">
            <div class="container cta-inner">

                <div>
                    <h2>
                        Siap menemukan tempat tinggalmu?
                    </h2>

                    <p>
                        Jelajahi pilihan kamar KosHaven dan tentukan
                        rencana tinggal yang sesuai kebutuhanmu.
                    </p>
                </div>

                <a
                    href="{{ route('register') }}"
                    class="btn-primary"
                >
                    Mulai Daftar
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">

            <div class="footer-grid">

                <!-- IDENTITAS KOSHAVEN -->
                <div>
                    <a
                        href="{{ route('home') }}"
                        class="brand"
                    >
                        <span class="brand-icon">
                            <i class="bi bi-house-heart-fill"></i>
                        </span>

                        <span class="brand-name">
                            Kos<span>Haven</span>
                        </span>
                    </a>

                    <p class="footer-description">
                        KosHaven — tempat tinggal nyaman untuk
                        mendukung keseharianmu.
                    </p>
                </div>

                <!-- NAVIGASI FOOTER -->
                <div>
                    <h4>Jelajahi</h4>

                    <div class="footer-links">
                        <a href="#home">Beranda</a>
                        <a href="#kamar">Pilihan Kamar</a>
                        <a href="#fasilitas">Fasilitas</a>
                        <a href="#lokasi">Lokasi</a>
                        <a href="#tentang">Tentang Kami</a>
                    </div>
                </div>

                <!-- AKUN -->
                <div>
                    <h4>Akun</h4>

                    <div class="footer-links">
                        <a href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Masuk
                        </a>

                        <a href="{{ route('register') }}">
                            <i class="bi bi-person-plus"></i>
                            Daftar Penghuni
                        </a>
                    </div>
                </div>

                <!-- HUBUNGI KAMI -->
                <div>
                    <h4>Hubungi Kami</h4>

                    <div class="footer-links">

                        <a
                            href="https://wa.me/628815693992?text=Halo%2C%20saya%20ingin%20bertanya%20mengenai%20KosHaven."
                            class="contact-whatsapp"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Hubungi KosHaven melalui WhatsApp"
                        >
                            <i class="bi bi-whatsapp"></i>
                            <span>0881-5693-992</span>
                        </a>

                        <a
                            href="mailto:info@koshaven.com"
                            class="contact-email"
                            aria-label="Kirim email ke KosHaven"
                        >
                            <i class="bi bi-envelope-fill"></i>
                            <span>info@koshaven.com</span>
                        </a>

                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                <span>
                    © {{ date('Y') }} KosHaven. Hak cipta dilindungi.
                </span>

                <span>
                    Dibuat untuk hunian yang lebih nyaman.
                </span>
            </div>

        </div>
    </footer>

    <!-- TOMBOL KEMBALI KE ATAS -->
    <button
        type="button"
        class="back-to-top"
        id="backToTop"
        aria-label="Kembali ke atas"
        title="Kembali ke atas"
    >
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* =====================================
               MOBILE NAVIGATION
            ===================================== */

            const toggle = document.getElementById('menuToggle');
            const panel = document.getElementById('navPanel');
            const overlay = document.getElementById('navOverlay');

            function closeMenu() {
                panel.classList.remove('show');
                overlay.classList.remove('show');

                document.body.classList.remove('menu-open');

                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Buka menu');

                toggle.innerHTML = '<i class="bi bi-list"></i>';
            }

            toggle.addEventListener('click', function () {

                const isOpen = panel.classList.toggle('show');

                overlay.classList.toggle('show', isOpen);
                document.body.classList.toggle('menu-open', isOpen);

                toggle.setAttribute(
                    'aria-expanded',
                    String(isOpen)
                );

                toggle.setAttribute(
                    'aria-label',
                    isOpen ? 'Tutup menu' : 'Buka menu'
                );

                toggle.innerHTML = isOpen
                    ? '<i class="bi bi-x-lg"></i>'
                    : '<i class="bi bi-list"></i>';
            });

            overlay.addEventListener('click', closeMenu);

            panel.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeMenu);
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 760) {
                    closeMenu();
                }
            });


            /* =====================================
               NAVIGASI AKTIF BERDASARKAN SECTION
            ===================================== */

            const navLinks = document.querySelectorAll(
                '.nav-links a[href^="#"]'
            );

            const pageSections = document.querySelectorAll(
                'main section[id]'
            );

            function setActiveNavigation(sectionId) {
                navLinks.forEach(function (link) {

                    const isActive =
                        link.getAttribute('href') === '#' + sectionId;

                    link.classList.toggle('active', isActive);

                    if (isActive) {
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            }

            
            navLinks.forEach(function (link) {
                link.addEventListener('click', function (event) {

                    event.preventDefault();

                    const targetId = this.getAttribute('href').substring(1);
                    const targetSection = document.getElementById(targetId);

                    if (targetSection) {

                        // Mengubah navigasi yang aktif
                        setActiveNavigation(targetId);

                        // Menutup menu jika dibuka dari HP
                        closeMenu();

                        // Scroll menuju section dengan halus
                        targetSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });

                    }
                });
            });


            if ('IntersectionObserver' in window) {

                const sectionObserver = new IntersectionObserver(
                    function (entries) {

                        const visibleSections = entries
                            .filter(function (entry) {
                                return entry.isIntersecting;
                            })
                            .sort(function (a, b) {
                                return b.intersectionRatio - a.intersectionRatio;
                            });

                        if (visibleSections.length > 0) {
                            setActiveNavigation(
                                visibleSections[0].target.id
                            );
                        }
                    },
                    {
                        rootMargin: '-110px 0px -55% 0px',
                        threshold: [0, 0.1, 0.25, 0.5]
                    }
                );

                pageSections.forEach(function (section) {
                    sectionObserver.observe(section);
                });
            }


            /* =====================================
               RENCANA TINGGAL DAN TANGGAL
            ===================================== */

            const stayForm = document.getElementById('stayForm');
            const stayDuration = document.getElementById('stayDuration');
            const stayType = document.getElementById('stayType');
            const stayDate = document.getElementById('stayDate');
            const stayCheckout = document.getElementById('stayCheckout');

            const roomCards = document.querySelectorAll('.room-card');
            const roomEmpty = document.getElementById('roomEmpty');

            function formatLocalDate(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');

                return `${year}-${month}-${day}`;
            }

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const localToday = formatLocalDate(today);

            stayDate.min = localToday;

            /*
             * Perhitungan check-out:
             * Contoh 1 Desember + 1 bulan = 30 Desember.
             * Check-out dihitung dua hari sebelum tanggal
             * yang sama pada bulan tujuan.
             */

            function calculateCheckout() {

                if (!stayDate.value) {
                    stayCheckout.value = '';
                    return;
                }

                const [year, month, day] = stayDate.value
                    .split('-')
                    .map(Number);

                const duration = Number(stayDuration.value);

                const targetMonth = month - 1 + duration;

                const lastDay = new Date(
                    year,
                    targetMonth + 1,
                    0
                ).getDate();

                const adjustedDay = Math.min(day, lastDay);

                const result = new Date(
                    year,
                    targetMonth,
                    adjustedDay
                );

                result.setDate(result.getDate() - 2);

                stayCheckout.value = formatLocalDate(result);
            }

            stayDate.addEventListener('change', function () {

                stayDate.setCustomValidity('');

                if (stayDate.value && stayDate.value < localToday) {

                    stayDate.setCustomValidity(
                        'Tanggal check-in tidak boleh sebelum hari ini.'
                    );

                    stayDate.reportValidity();
                    stayCheckout.value = '';

                    return;
                }

                calculateCheckout();
            });

            stayDuration.addEventListener('change', calculateCheckout);


            /* =====================================
               FILTER TIPE KAMAR
            ===================================== */

            stayForm.addEventListener('submit', function (event) {

                event.preventDefault();

                if (!stayDate.value) {

                    stayDate.setCustomValidity(
                        'Silakan isi tanggal check-in.'
                    );

                    stayDate.reportValidity();
                    stayDate.focus();

                    return;
                }

                if (stayDate.value < localToday) {

                    stayDate.setCustomValidity(
                        'Tanggal check-in tidak boleh sebelum hari ini.'
                    );

                    stayDate.reportValidity();

                    return;
                }

                stayDate.setCustomValidity('');

                calculateCheckout();

                const selectedType = stayType.value;
                let visibleCount = 0;

                roomCards.forEach(function (card) {

                    const matchesType =
                        selectedType === '' ||
                        card.dataset.roomType === selectedType;

                    card.hidden = !matchesType;

                    if (matchesType) {
                        visibleCount++;
                    }
                });

                roomEmpty.hidden = visibleCount !== 0;

                document.getElementById('kamar').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

            });

            stayDate.addEventListener('change', function () {
                stayDate.setCustomValidity('');
            });


            /* =====================================
               RESET FILTER SAAT HALAMAN DIMUAT
            ===================================== */

            roomCards.forEach(function (card) {
                card.hidden = false;
            });

            roomEmpty.hidden = true;


            /* =====================================
               TOMBOL KEMBALI KE ATAS
            ===================================== */

            const backToTop = document.getElementById('backToTop');

            window.addEventListener('scroll', function () {

                if (window.scrollY > 350) {
                    backToTop.classList.add('show');
                } else {
                    backToTop.classList.remove('show');
                }

            });

            backToTop.addEventListener('click', function () {

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

            });

        });
    </script>

</body>
</html>
