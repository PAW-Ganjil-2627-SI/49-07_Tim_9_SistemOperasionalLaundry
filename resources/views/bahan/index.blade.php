<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bahan Pembersih - Laundry-In</title>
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
        /* TOP NAVBAR */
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

        /* HEADER SECTION */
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

        /* FORM CARD */
        .outer-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0px 10px 40px rgba(29, 53, 87, 0.04);
            padding: 36px;
            border: 1px solid #eef2f6;
            max-width: 680px;
            margin: 0 auto 56px auto;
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
        .form-control::placeholder {
            color: #94a3b8;
        }
        .btn-tambah-pill {
            background-color: #2563eb;
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
            transition: all 0.2s ease;
        }
        .btn-tambah-pill:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.22);
        }

        /* TABEL PER KATEGORI */
        .category-eyebrow {
            font-size: 13px;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 4px;
        }
        .category-heading {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            margin-bottom: 18px;
        }
        .custom-table-box {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0px 8px 30px rgba(29, 53, 87, 0.04);
            border: 1px solid #eef2f6;
            margin-bottom: 48px;
        }
        .custom-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }
        .custom-table thead th {
            background-color: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            padding: 16px 22px;
            border: none;
            text-align: left;
        }
        .custom-table tbody tr {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
        }
        .custom-table tbody tr:nth-child(even) {
            background-color: #f8fafd;
        }
        .custom-table tbody tr:last-child {
            border-bottom: none;
        }
        .custom-table tbody td {
            padding: 16px 22px;
            font-size: 14px;
            color: #334155;
            vertical-align: middle;
        }
        .badge-tersedia {
            background-color: #dcfce7;
            color: #16a34a;
            font-weight: 700;
            font-size: 12.5px;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
        }
        .badge-habis {
            background-color: #fee2e2;
            color: #dc2626;
            font-weight: 700;
            font-size: 12.5px;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
        }
        .btn-edit-soft {
            background-color: #eff6ff;
            color: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .btn-edit-soft:hover {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        .btn-delete-soft {
            background-color: #fef2f2;
            color: #ef4444;
            border: none;
            border-radius: 12px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .btn-delete-soft:hover {
            background-color: #fee2e2;
            color: #dc2626;
        }
    </style>
</head>
<body>

    <!-- TOP NAVBAR ADAPTIF -->
    <nav class="top-navbar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3" style="max-width: 1180px;">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="brand-dot"></span>
                <span>Laundry-In</span>
            </a>

            @auth
                <div class="nav-menu">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('bahan.index') }}" class="active">Bahan Pembersih</a>
                    <a href="{{ route('layanan.index') }}">Layanan & Tarif</a>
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
                    <a href="{{ route('bahan.index') }}" class="active">Bahan Pembersih</a>
                    <a href="{{ route('layanan.index') }}">Layanan & Tarif</a>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('login') }}" style="text-decoration: none; font-size: 14px; font-weight: 600; color: #1a2530;">Login Admin & Petugas</a>
                    <a href="{{ route('pesanan.create') }}" class="btn-pill-primary">Pesan Sekarang</a>
                </div>
            @endauth
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container py-5" style="max-width: 1080px;">

        <!-- PAGE HEADER -->
        <div class="mb-5">
            <div class="eyebrow-text">BAHAN PEMBERSIH</div>
            <h1 class="page-title">Pengelolaan Bahan Pembersih</h1>
            <p class="page-desc">
                Halaman ini digunakan untuk melihat dan mengelola informasi stok serta merek bahan pembersih yang digunakan dalam operasional laundry.
            </p>
        </div>

        <!-- ALERT FEEDBACK -->
        @if(session('success'))
            <div class="alert alert-success border-0 mb-4 mx-auto" style="max-width: 680px; background-color: #dcfce7; color: #166534; border-radius: 14px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 mb-4 mx-auto" style="max-width: 680px; border-radius: 14px; font-size: 14px;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM TAMBAH DATA (HANYA UNTUK ADMIN & PETUGAS) -->
        @auth
        <div class="outer-card">
            <div class="eyebrow-text">TAMBAH DATA</div>
            <h4 class="fw-bold mb-0" style="color: #0f172a;">Tambah Bahan Pembersih</h4>

            <div class="inner-form-box">
                <form action="{{ route('bahan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" id="kategori" class="form-select" required>
                            <option value="" disabled selected>Pilih kategori</option>
                            <option value="Deterjen">Deterjen</option>
                            <option value="Pewangi">Pewangi</option>
                            <option value="Pelembut">Pelembut</option>
                            <option value="Penghilang Noda">Penghilang Noda</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="merek_bahan" class="form-label">Merek Bahan</label>
                        <input type="text" name="merek_bahan" id="merek_bahan" class="form-control" placeholder="Contoh: SoClean" required>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_stok" class="form-label">Jumlah Stok</label>
                        <input type="number" name="jumlah_stok" id="jumlah_stok" class="form-control" placeholder="Contoh: 10" min="0" required>
                    </div>

                    <div class="mb-4">
                        <label for="satuan" class="form-label">Satuan</label>
                        <select name="satuan" id="satuan" class="form-select" required>
                            <option value="" disabled selected>Pilih satuan</option>
                            <option value="Liter">Liter</option>
                            <option value="Kg">Kg</option>
                            <option value="Pcs">Pcs</option>
                            <option value="Botol">Botol</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-tambah-pill">Tambah Bahan</button>
                </form>
        <a href="{{ url('/') }}" style="display:block; width:100%; box-sizing:border-box; margin-top:12px; padding:12px; background-color:#f1f5f9; color:#475569; text-align:center; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;">Kembali ke Beranda</a>
            </div>
        </div>
        @endauth

        <!-- DAFTAR TABEL STOK TERPISAH PER KATEGORI -->
        @php
            $groupedBahans = $bahans->groupBy('kategori');
            // Pastikan kategori utama tampil urut jika ada datanya
            $urutanKategori = ['Deterjen', 'Pewangi', 'Pelembut', 'Penghilang Noda'];
            $semuaKategori = collect($urutanKategori)
                ->merge($groupedBahans->keys())
                ->unique()
                ->filter(fn($kat) => $groupedBahans->has($kat));
        @endphp

        @forelse($semuaKategori as $kategori)
            <div>
                <div class="category-eyebrow">{{ $kategori }}</div>
                <h2 class="category-heading">Stok {{ $kategori }}</h2>

                <div class="table-responsive custom-table-box">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">No</th>
                                <th>Merek</th>
                                <th>Stok</th>
                                <th>Satuan</th>
                                <th>Status</th>
                                @auth
                                    <th style="width: 210px;">Aksi</th>
                                @endauth
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($groupedBahans[$kategori] as $index => $b)
                            <tr>
                                <td class="fw-medium">{{ $index + 1 }}</td>
                                <td class="fw-medium">{{ $b->merek_bahan }}</td>
                                <td>{{ $b->jumlah_stok }}</td>
                                <td>{{ $b->satuan }}</td>
                                <td>
                                    @if($b->jumlah_stok > 0)
                                        <span class="badge-tersedia">Tersedia</span>
                                    @else
                                        <span class="badge-habis">Habis</span>
                                    @endif
                                </td>
                                @auth
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn-edit-soft" data-bs-toggle="modal" data-bs-target="#editModal{{ $b->id }}">
                                            Edit
                                        </button>

                                        @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('bahan.destroy', $b->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete-soft" onclick="return confirm('Yakin ingin menghapus {{ $b->merek_bahan }}?')">
                                                Hapus
                                            </button>
                                        </form>
        <a href="{{ url('/') }}" style="display:block; width:100%; box-sizing:border-box; margin-top:12px; padding:12px; background-color:#f1f5f9; color:#475569; text-align:center; text-decoration:none; border-radius:10px; font-size:14px; font-weight:600;">Kembali ke Beranda</a>
                                        @endif
                                    </div>
                                </td>
                                @endauth
                            </tr>

                            <!-- MODAL EDIT BAHAN -->
                            @auth
                            <div class="modal fade" id="editModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 20px; border: none; padding: 12px;">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title fw-bold">Edit Bahan Pembersih</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('bahan.update', $b->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Kategori</label>
                                                    <select name="kategori" class="form-select" required>
                                                        <option value="Deterjen" {{ $b->kategori == 'Deterjen' ? 'selected' : '' }}>Deterjen</option>
                                                        <option value="Pewangi" {{ $b->kategori == 'Pewangi' ? 'selected' : '' }}>Pewangi</option>
                                                        <option value="Pelembut" {{ $b->kategori == 'Pelembut' ? 'selected' : '' }}>Pelembut</option>
                                                        <option value="Penghilang Noda" {{ $b->kategori == 'Penghilang Noda' ? 'selected' : '' }}>Penghilang Noda</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Merek Bahan</label>
                                                    <input type="text" name="merek_bahan" class="form-control" value="{{ $b->merek_bahan }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Jumlah Stok</label>
                                                    <input type="number" name="jumlah_stok" class="form-control" value="{{ $b->jumlah_stok }}" min="0" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Satuan</label>
                                                    <select name="satuan" class="form-select" required>
                                                        <option value="Liter" {{ $b->satuan == 'Liter' ? 'selected' : '' }}>Liter</option>
                                                        <option value="Kg" {{ $b->satuan == 'Kg' ? 'selected' : '' }}>Kg</option>
                                                        <option value="Pcs" {{ $b->satuan == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                                        <option value="Botol" {{ $b->satuan == 'Botol' ? 'selected' : '' }}>Botol</option>
                                                    </select>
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white" style="border-radius: 20px; border: 1px solid #eef2f6;">
                <p class="text-muted mb-0">Belum ada data bahan pembersih yang ditambahkan.</p>
            </div>
        @endforelse

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>