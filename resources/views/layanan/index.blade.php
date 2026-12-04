<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan & Tarif - Laundry-In</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafd;
            color: #1a2530;
            margin: 0;
            padding: 0;
        }
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #eef2f6;
            padding: 16px 0;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #1a2530;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.5px;
        }
        .brand-dot {
            width: 24px;
            height: 24px;
            background-color: #2563eb;
            border-radius: 50%;
            display: inline-block;
        }
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }
        .nav-menu a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            transition: color 0.2s ease;
        }
        .nav-menu a:hover,
        .nav-menu a.active {
            color: #2563eb;
        }
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
        }
        .btn-logout {
            background-color: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 10px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-logout:hover {
            background-color: #fecaca;
            color: #b91c1c;
        }
        .btn-pill-primary {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 9px 22px;
            border-radius: 50px;
            text-decoration: none;
            border: none;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .btn-pill-primary:hover {
            background-color: #1d4ed8;
            color: #ffffff;
        }
        .eyebrow-text {
            font-size: 12px;
            font-weight: 800;
            color: #2563eb;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .page-title {
            font-size: 32px;
            font-weight: 800;
            color: #1a2530;
            letter-spacing: -0.6px;
            margin-bottom: 10px;
        }
        .page-desc {
            font-size: 14.5px;
            color: #64748b;
            max-width: 650px;
            line-height: 1.6;
        }
        .service-card {
            background: #ffffff;
            border-radius: 22px;
            border: 1px solid #eef2f6;
            box-shadow: 0px 10px 35px rgba(29, 53, 87, 0.04);
            padding: 28px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0px 14px 40px rgba(37, 99, 235, 0.08);
        }
        .badge-estimasi {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 700;
            font-size: 12px;
            padding: 5px 12px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 14px;
        }
        .service-name {
            font-size: 20px;
            font-weight: 800;
            color: #1a2530;
            margin-bottom: 8px;
        }
        .service-desc {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.55;
            margin-bottom: 20px;
        }
        .service-price {
            font-size: 24px;
            font-weight: 800;
            color: #2563eb;
            letter-spacing: -0.5px;
        }
        .service-unit {
            font-size: 13.5px;
            font-weight: 600;
            color: #64748b;
        }
        .outer-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0px 10px 40px rgba(29, 53, 87, 0.04);
            padding: 36px;
            border: 1px solid #eef2f6;
            max-width: 680px;
            margin: 0 auto;
        }
        .inner-form-box {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #f1f5f9;
            box-shadow: 0px 4px 20px rgba(15, 23, 42, 0.03);
            padding: 28px;
            margin-top: 20px;
        }
        .form-label {
            font-size: 13.5px;
            font-weight: 700;
            color: #1a2530;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            color: #1a2530;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .btn-primary-custom {
            background-color: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-size: 14.5px;
            font-weight: 600;
            color: #ffffff;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.2s ease;
        }
        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            color: #ffffff;
        }
        .btn-edit {
            background-color: #fef3c7;
            color: #d97706;
            border: none;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-delete {
            background-color: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <nav class="top-navbar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3" style="max-width: 1180px;">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="brand-dot"></span>
                <span>Laundry-In</span>
            </a>

            @auth
                <div class="nav-menu">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('bahan.index') }}">Bahan Pembersih</a>
                    <a href="{{ route('layanan.index') }}" class="active">Layanan & Tarif</a>
                    <a href="{{ route('mesin.index') }}">Peralatan</a>
                    <a href="{{ route('pesanan.index') }}">Data Pelanggan</a>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div style="line-height: 1.2;">
                            <div style="font-size: 13.5px; font-weight: 700; color: #1a2530;">{{ auth()->user()->name }}</div>
                            <div style="font-size: 11.5px; color: #64748b; text-transform: capitalize;">{{ auth()->user()->role }}</div>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
        <a href="{{ url('/') }}" style="display:block; width:100%; box-sizing:border-box; margin-top:12px; padding:12px; background-color:#f1f5f9; color:#475569; text-align:center; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;">Kembali ke Beranda</a>
                </div>
            @else
                <div class="nav-menu">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('layanan.index') }}" class="active">Layanan & Tarif</a>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('login') }}" style="text-decoration: none; font-size: 14px; font-weight: 600; color: #1a2530;">Login Admin & Petugas</a>
                    <a href="{{ route('pesanan.create') }}" class="btn-pill-primary">Pesan Sekarang</a>
                </div>
            @endauth
        </div>
    </nav>

    <div class="container py-5" style="max-width: 1120px;">

        <div class="mb-5">
            <div class="eyebrow-text">LAYANAN & TARIF</div>
            <h1 class="page-title">Daftar Layanan & Tarif Laundry</h1>
            <p class="page-desc">
                Pilih paket layanan laundry terbaik sesuai kebutuhan Anda dengan harga transparan dan pengerjaan cepat.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 mb-4" style="background-color: #dcfce7; color: #166534; border-radius: 14px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 mb-4" style="border-radius: 14px; font-size: 14px;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4 mb-5">
            @forelse($layanans as $l)
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <div>
                        <span class="badge-estimasi">⏱️ {{ $l->estimasi_waktu }}</span>
                        <h3 class="service-name">{{ $l->nama_layanan }}</h3>
                        <p class="service-desc">{{ $l->deskripsi ?? 'Layanan cuci bersih, wangi, dan rapi siap pakai.' }}</p>
                    </div>

                    <div>
                        <div class="mb-3">
                            <span class="service-price">Rp {{ number_format($l->harga, 0, ',', '.') }}</span>
                            <span class="service-unit">/ {{ $l->satuan }}</span>
                        </div>

                        @auth
                            <div class="d-flex gap-2">
                                <button type="button" class="btn-edit flex-grow-1" data-bs-toggle="modal" data-bs-target="#editLayananModal{{ $l->id }}">
                                    Edit
                                </button>
                                @if(auth()->user()->role === 'admin')
                                <form action="{{ route('layanan.destroy', $l->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Hapus layanan ini?')">Hapus</button>
                                </form>
        <a href="{{ url('/') }}" style="display:block; width:100%; box-sizing:border-box; margin-top:12px; padding:12px; background-color:#f1f5f9; color:#475569; text-align:center; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;">Kembali ke Beranda</a>
                                @endif
                            </div>
                        @else
                            <a href="{{ route('pesanan.create') }}" class="btn-primary-custom">Pesan Paket Ini</a>
                        @endauth
                    </div>
                </div>
            </div>

            @auth
            <div class="modal fade" id="editLayananModal{{ $l->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 20px; border: none; padding: 12px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold">Edit Layanan & Tarif</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('layanan.update', $l->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama Layanan</label>
                                    <input type="text" name="nama_layanan" class="form-control" value="{{ $l->nama_layanan }}" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-7">
                                        <label class="form-label">Harga (Rp)</label>
                                        <input type="number" name="harga" class="form-control" value="{{ $l->harga }}" min="0" required>
                                    </div>
                                    <div class="col-5">
                                        <label class="form-label">Satuan</label>
                                        <select name="satuan" class="form-select" required>
                                            <option value="kg" {{ $l->satuan == 'kg' ? 'selected' : '' }}>kg</option>
                                            <option value="pcs" {{ $l->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                                            <option value="pasang" {{ $l->satuan == 'pasang' ? 'selected' : '' }}>pasang</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Estimasi Waktu</label>
                                    <input type="text" name="estimasi_waktu" class="form-control" value="{{ $l->estimasi_waktu }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Deskripsi Singkat</label>
                                    <textarea name="deskripsi" rows="2" class="form-control">{{ $l->deskripsi }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light" style="border-radius: 10px;" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary" style="background-color: #2563eb; border-radius: 10px;">Simpan Perubahan</button>
                            </div>
                        </form>
        <a href="{{ url('/') }}" style="display:block; width:100%; box-sizing:border-box; margin-top:12px; padding:12px; background-color:#f1f5f9; color:#475569; text-align:center; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
            @endauth
            @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white" style="border-radius: 20px; border: 1px solid #eef2f6;">
                    <p class="text-muted mb-0">Belum ada data layanan & tarif yang ditambahkan.</p>
                </div>
            </div>
            @endforelse
        </div>

        @auth
        <div class="outer-card mt-4">
            <div class="eyebrow-text">TAMBAH DATA</div>
            <h4 class="fw-bold mb-0" style="color: #1a2530;">Tambah Layanan & Tarif Baru</h4>

            <div class="inner-form-box">
                <form action="{{ route('layanan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama_layanan" class="form-label">Nama Layanan</label>
                        <input type="text" name="nama_layanan" id="nama_layanan" class="form-control" placeholder="Contoh: Cuci Setrika Reguler" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="harga" class="form-label">Tarif Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" class="form-control" placeholder="Contoh: 8000" min="0" required>
                        </div>
                        <div class="col-md-5">
                            <label for="satuan" class="form-label">Satuan</label>
                            <select name="satuan" id="satuan" class="form-select" required>
                                <option value="kg">per kg</option>
                                <option value="pcs">per pcs</option>
                                <option value="pasang">per pasang</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="estimasi_waktu" class="form-label">Estimasi Pengerjaan</label>
                        <input type="text" name="estimasi_waktu" id="estimasi_waktu" class="form-control" placeholder="Contoh: 2 Hari / 6 Jam" required>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">Deskripsi Layanan</label>
                        <textarea name="deskripsi" id="deskripsi" rows="2" class="form-control" placeholder="Contoh: Cuci bersih, parfum premium, dan setrika uap rapi."></textarea>
                    </div>

                    <button type="submit" class="btn-primary-custom">Simpan Layanan & Tarif</button>
                </form>
        <a href="{{ url('/') }}" style="display:block; width:100%; box-sizing:border-box; margin-top:12px; padding:12px; background-color:#f1f5f9; color:#475569; text-align:center; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;">Kembali ke Beranda</a>
            </div>
        </div>
        @endauth

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>