<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Laundry-In</title>
    <!-- Kita pakai font yang mirip dan Bootstrap terbaru biar rapi -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafd; /* Latar belakang abu-abu sangat muda/biru samar */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #ffffff;
            border-radius: 24px; /* Sudut melengkung halus */
            box-shadow: 0px 10px 40px rgba(29, 53, 87, 0.05); /* Bayangan soft */
            padding: 40px;
            width: 100%;
            max-width: 440px;
            border: 1px solid rgba(0, 0, 0, 0.02);
        }
        .brand-title {
            font-size: 28px;
            font-weight: 800;
            color: #1a2530; /* Biru gelap pekat */
            margin-bottom: 6px;
        }
        .sub-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a2530;
            margin-bottom: 12px;
        }
        .description {
            font-size: 13.5px;
            color: #6c7a89; /* Warna abu-abu redup */
            line-height: 1.5;
            margin-bottom: 24px;
        }
        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #1a2530;
            margin-bottom: 6px;
        }
        .form-control {
            border: 1.5px solid #dcdcdc;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            color: #1a2530;
        }
        .form-control::placeholder {
            color: #a0aec0;
        }
        .btn-login {
            background-color: #2563eb; /* Biru khas Laundry-In */
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            width: 100%;
            margin-top: 10px;
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
        }
        .btn-login:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

<div class="login-card">
    <!-- Header -->
    <div class="text-center">
        <h1 class="brand-title">Laundry-In</h1>
        <h2 class="sub-title">Login Admin & Petugas</h2>
        <p class="description">Silakan masuk untuk mengakses sistem inventaris mesin laundry.</p>
    </div>

    <!-- Feedback Error kalo Login Gagal -->
    @if(session('error'))
        <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 13px; border-radius: 10px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form Login -->
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan email" required autofocus>
        </div>
        
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-login">Login</button>
    </form>
        <a href="{{ url('/') }}" style="display:block; width:100%; box-sizing:border-box; margin-top:12px; padding:12px; background-color:#f1f5f9; color:#475569; text-align:center; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;">Kembali ke Beranda</a>
</div>

</body>
</html>