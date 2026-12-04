<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry-In - Laundry Bersih, Wangi, & Cepat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #1a2530;
            margin: 0;
            padding: 0;
        }
        .navbar-custom {
            padding: 22px 0;
            background-color: #ffffff;
        }
        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #1a2530;
            font-weight: 800;
            font-size: 21px;
            letter-spacing: -0.5px;
        }
        .brand-dot {
            width: 14px;
            height: 14px;
            background-color: #2563eb;
            border-radius: 50%;
            display: inline-block;
        }
        .nav-link-custom {
            color: #1a2530;
            font-weight: 600;
            font-size: 14.5px;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .nav-link-custom:hover {
            color: #2563eb;
        }
        .btn-pill-primary {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            padding: 11px 26px;
            border-radius: 50px;
            text-decoration: none;
            border: none;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .btn-pill-primary:hover {
            background-color: #1d4ed8;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.25);
        }
        .btn-pill-outline {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 22px;
            border-radius: 50px;
            text-decoration: none;
            border: 1px solid #bfdbfe;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .btn-pill-outline:hover {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        .hero-section {
            min-height: calc(100vh - 95px);
            display: flex;
            align-items: center;
            padding: 30px 0 60px 0;
        }
        .hero-title {
            font-size: 48px;
            font-weight: 800;
            color: #1a2530;
            line-height: 1.18;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }
        .hero-subtitle {
            font-size: 16px;
            color: #6c7a89;
            line-height: 1.65;
            margin-bottom: 32px;
            max-width: 440px;
        }
        .hero-illustration {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar-custom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3" style="max-width: 1140px;">
            <a href="{{ url('/') }}" class="brand-wrapper">
                <span class="brand-dot"></span>
                <span>Laundry-In</span>
            </a>

            <div class="d-flex flex-wrap align-items-center gap-4">
                @auth
                    <a href="{{ route('bahan.index') }}" class="nav-link-custom">Bahan Pembersih</a>
                    <a href="{{ route('layanan.index') }}" class="nav-link-custom">Layanan & Tarif</a>
                    <a href="{{ route('pesanan.index') }}" class="btn-pill-outline">Dashboard ({{ auth()->user()->role }})</a>
                    <a href="{{ route('pesanan.create') }}" class="btn-pill-primary">Pesan Sekarang</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link-custom">Login Admin & Petugas</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- ALERT FEEDBACK -->
    @if(session('success'))
        <div class="container mt-2" style="max-width: 1140px;">
            <div class="alert alert-success border-0 shadow-sm" style="background-color: #dcfce7; color: #166534; border-radius: 14px;">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container" style="max-width: 1140px;">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <h1 class="hero-title">Laundry Bersih,<br>Wangi, & Cepat</h1>
                    <p class="hero-subtitle">
                        Solusi terbaik untuk pakaian kotormu. Tinggal pesan, kurir kami yang jemput dan antar kembali.
                    </p>
                    <a href="{{ route('layanan.index') }}" class="btn-pill-primary px-4 py-3">Pesan Sekarang</a>
                </div>

                <div class="col-lg-6 text-center">
                    <svg class="hero-illustration" viewBox="0 0 520 420" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="520" height="420" rx="24" fill="#F8FAFD"/>
                        <text x="260" y="45" text-anchor="middle" fill="#1A2530" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="22" letter-spacing="6">WASH &amp; DRY</text>
                        <line x1="150" y1="62" x2="235" y2="62" stroke="#1A2530" stroke-width="2"/>
                        <text x="260" y="67" text-anchor="middle" fill="#1A2530" font-family="Plus Jakarta Sans, sans-serif" font-weight="700" font-size="14">1 - 4</text>
                        <line x1="285" y1="62" x2="370" y2="62" stroke="#1A2530" stroke-width="2"/>

                        <rect x="65" y="90" width="115" height="165" rx="10" fill="#FFFFFF" stroke="#1A2530" stroke-width="3"/>
                        <circle cx="122" cy="160" r="38" fill="#EFF6FF" stroke="#1A2530" stroke-width="3"/>
                        <circle cx="122" cy="160" r="27" fill="#2563EB" fill-opacity="0.15" stroke="#2563EB" stroke-width="2"/>
                        <path d="M98 164C108 154 134 172 146 158" stroke="#2563EB" stroke-width="3" stroke-linecap="round"/>
                        <rect x="80" y="102" width="24" height="8" rx="3" fill="#CBD5E1"/>
                        <circle cx="155" cy="106" r="4" fill="#2563EB"/>
                        <circle cx="166" cy="106" r="4" fill="#94A3B8"/>

                        <rect x="202" y="90" width="115" height="165" rx="10" fill="#FFFFFF" stroke="#1A2530" stroke-width="3"/>
                        <circle cx="259" cy="160" r="38" fill="#EFF6FF" stroke="#1A2530" stroke-width="3"/>
                        <circle cx="259" cy="160" r="27" fill="#2563EB" fill-opacity="0.15" stroke="#2563EB" stroke-width="2"/>
                        <path d="M235 158C247 170 270 150 283 162" stroke="#2563EB" stroke-width="3" stroke-linecap="round"/>
                        <rect x="217" y="102" width="24" height="8" rx="3" fill="#CBD5E1"/>
                        <circle cx="292" cy="106" r="4" fill="#2563EB"/>
                        <circle cx="303" cy="106" r="4" fill="#94A3B8"/>

                        <rect x="339" y="90" width="115" height="165" rx="10" fill="#FFFFFF" stroke="#1A2530" stroke-width="3"/>
                        <circle cx="396" cy="160" r="38" fill="#EFF6FF" stroke="#1A2530" stroke-width="3"/>
                        <circle cx="396" cy="160" r="27" fill="#2563EB" fill-opacity="0.15" stroke="#2563EB" stroke-width="2"/>
                        <path d="M372 162C385 152 408 170 420 156" stroke="#2563EB" stroke-width="3" stroke-linecap="round"/>
                        <rect x="354" y="102" width="24" height="8" rx="3" fill="#CBD5E1"/>
                        <circle cx="429" cy="106" r="4" fill="#2563EB"/>
                        <circle cx="440" cy="106" r="4" fill="#94A3B8"/>

                        <rect x="85" y="295" width="75" height="60" rx="14" fill="#FDE68A" stroke="#1A2530" stroke-width="3"/>
                        <rect x="175" y="295" width="75" height="60" rx="14" fill="#DDD6FE" stroke="#1A2530" stroke-width="3"/>
                        <rect x="265" y="295" width="75" height="60" rx="14" fill="#BFDBFE" stroke="#1A2530" stroke-width="3"/>
                        <rect x="355" y="295" width="75" height="60" rx="14" fill="#BBF7D0" stroke="#1A2530" stroke-width="3"/>
                        <line x1="105" y1="355" x2="105" y2="380" stroke="#1A2530" stroke-width="3"/>
                        <line x1="212" y1="355" x2="212" y2="380" stroke="#1A2530" stroke-width="3"/>
                        <line x1="30