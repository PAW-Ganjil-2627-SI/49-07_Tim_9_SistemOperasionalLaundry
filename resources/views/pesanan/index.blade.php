<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Laundry-In</title>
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
        .main-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0px 10px 40px rgba(29, 53, 87, 0.04);
            padding: 32px;
            border: 1px solid #eef2f6;
        }
        .btn-primary-custom {
            background-color: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-block;
        }
        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            color: #ffffff;
        }
        .table-wrapper {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }
        .table thead th {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 700;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
        }
        .table tbody td {
            padding: 14px 16px;
            font-size: 13.5px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }
        .badge-paket {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            display: inline-block;
        }
        .badge-bahan {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            display: inline-block;
        }
        .btn-action-edit {
            background-color: #fef3c7;
            color: #d97706;
            font-weight: 600;
            font-size: 13px;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-action-delete {
            background-color: #fee2e2;
            color: #dc2626;
            font-weight: 600;
            font-size: 13px;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
        }
    </style>
</head>
<body>

    <!-- TOP NAVBAR -->
    <nav class="top-navbar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3" style="max-width: 1180px;">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="brand-dot"></span>
                <span>Laundry-In</span>
            </a>

            <div class="nav-menu">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('bahan.index') }}">Bahan Pembersih</a>
                <a href="{{ route('layanan.index') }}">Layanan & Tarif</a>
                <a href="{{ route('mesin.index') }}">Peralatan</a>
                    <a href="{{ route('pesanan.index') }}" class="active">Data Pelanggan</a>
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
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container py-5" style="max-width: 1180px;">

        <div class="mb-5">
            <div class="eyebrow-text">DATA PELANGGAN</div>
            <h1 class="page-title">Daftar Pesanan & Pelanggan</h1>
            <p class="page-desc">
                Halaman ini digunakan untuk memantau dan mengelola seluruh data pesanan laundry pelanggan yang masuk.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 mb-4" style="background-color: #dcfce7; color: #166534; border-radius: 14px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="main-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <div class="eyebrow-text">DAFTAR PESANAN</div>
                    <h5 class="fw-bold mb-0" style="color: #1a2530;">Pesanan Masuk</h5>
                </div>
                <a href="{{ route('pesanan.create') }}" class="btn-primary-custom">+ Tambah Pesanan</a>
            </div>

            <div class="table-responsive table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pelanggan</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Paket</th>
                            <th>Bahan Pembersih</th>
                            <th>Kuantitas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan as $p)
                        <tr>
                            <td class="fw-bold text-muted">#{{ $p->id }}</td>
                            <td class="fw-semibold" style="color: #1a2530;">{{ $p->nama_pelanggan }}</td>
                            <td>{{ $p->nomor_hp }}</td>
                            <td>{{ $p->alamat_lengkap }}</td>
                            <td><span class="badge-paket">{{ $p->jenis_paket }}</span></td>
                            <td><span class="badge-bahan">{{ $p->bahan_pembersih ?? 'Standar Laundry' }}</span></td>
                            <td class="fw-semibold">{{ $p->kuantitas }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('pesanan.edit', $p->id) }}" class="btn-action-edit">Edit</a>
                                    
                                    @if (auth()->user()->role === 'admin')
                                    <form action="{{ route('pesanan.destroy', $p->id) }}" method="POST" class="m-0">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-delete" onclick="return confirm('Hapus data pesanan ini?')">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>