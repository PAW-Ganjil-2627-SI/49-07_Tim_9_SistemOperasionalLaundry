<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Mesin - Laundry-In</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #2a81f6;
            --primary-dark: #1b62c4;
            --background: #f5f8fd;
            --text: #26364d;
            --muted: #8290a5;
            --border: #e8edf5;
        }

        body {
            margin: 0;
            font-family: 'Outfit', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        /* NAVBAR */
        .navbar {
            min-height: 82px;
            padding: 0 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #172b4d;
            font-size: 25px;
            font-weight: 800;
            white-space: nowrap;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            display: inline-block;
            border-radius: 50%;
            background: #2a81f6;
            flex-shrink: 0;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            color: #8290a5;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
            white-space: nowrap;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--primary);
        }

        .nav-menu a.active {
            font-weight: 700;
        }

        .nav-menu a.disabled-link {
            cursor: not-allowed;
            pointer-events: none;
        }

        /* USER INFO */
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 20px;
            border-left: 1px solid var(--border);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #eaf2ff;
            color: var(--primary);
            font-weight: 700;
            font-size: 16px;
        }

        .user-detail {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
            color: #26364d;
        }

        .user-role {
            font-size: 11px;
            color: var(--muted);
        }

        .btn-logout {
            padding: 9px 14px;
            border: 1px solid #fee2e2;
            border-radius: 9px;
            background: #fff5f5;
            color: #dc4545;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-logout:hover {
            background: #fee2e2;
        }

        /* MAIN CONTENT */
        .main-container {
            width: 88%;
            max-width: 1250px;
            margin: 45px auto;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .breadcrumb {
            margin-bottom: 12px;
            color: var(--muted);
            font-size: 13px;
        }

        .breadcrumb span {
            color: var(--primary);
            font-weight: 600;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            color: #172b4d;
            font-size: 30px;
            font-weight: 700;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        /* INVENTORY CARD */
        .inventory-card {
            padding: 30px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(30, 60, 100, 0.035);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .card-title h2 {
            margin: 0 0 6px;
            font-size: 19px;
            color: #26364d;
        }

        .card-title p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        /* BUTTON */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-tambah {
            padding: 12px 18px;
            background: var(--primary);
            color: white;
        }

        .btn-tambah:hover {
            background: var(--primary-dark);
        }

        .btn-ubah {
            background: #eaf2ff;
            color: var(--primary);
        }

        .btn-ubah:hover {
            background: #d8e8ff;
        }

        .btn-hapus {
            background: #fff0f0;
            color: #dc4545;
        }

        .btn-hapus:hover {
            background: #fee2e2;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        thead {
            background: #f7f9fc;
        }

        th {
            padding: 16px 18px;
            color: #64748b;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        td {
            padding: 17px 18px;
            border-top: 1px solid #edf1f6;
            color: #46566d;
            font-size: 13px;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .nomor {
            color: #94a3b8;
            font-weight: 600;
        }

        .merek {
            color: #26364d;
            font-weight: 600;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .beroperasi {
            background: #e7f8ee;
            color: #16834a;
        }

        .tidak-beroperasi {
            background: #fff0f0;
            color: #dc4545;
        }

        .perbaikan {
            background: #fff6df;
            color: #b7791f;
        }

        /* ACTION */
        .aksi {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .form-status {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        select {
            padding: 9px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--text);
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        select:focus {
            border-color: var(--primary);
        }

        /* EMPTY DATA */
        .empty-data {
            padding: 40px 15px !important;
            text-align: center;
            color: var(--muted);
        }

        /* ALERT */
        .pesan,
        .error {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 13px;
        }

        .pesan {
            background: #e7f8ee;
            color: #16834a;
        }

        .error {
            background: #fff0f0;
            color: #dc4545;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        /* FOOTER */
        .footer {
            margin-top: 22px;
            color: #94a3b8;
            font-size: 12px;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .navbar {
                padding: 20px 4%;
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 20px;
            }

            .user-info {
                margin-left: auto;
            }

            .main-container {
                width: 92%;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                gap: 18px;
            }

            .logo {
                font-size: 21px;
            }

            .user-info {
                gap: 8px;
                padding-left: 10px;
            }

            .nav-menu {
                justify-content: flex-start;
                gap: 15px;
            }

            .nav-menu a {
                font-size: 12px;
            }

            .main-container {
                width: 94%;
                margin: 28px auto;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .inventory-card {
                padding: 18px;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-tambah {
                width: 100%;
            }

            .aksi,
            .form-status {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo">
            <span class="logo-icon"></span>
            <span>Laundry-In</span>
        </div>

        <nav class="nav-menu">
            <a href="#" class="disabled-link" aria-disabled="true" tabindex="-1">
                Beranda
            </a>

            <a href="#" class="disabled-link" aria-disabled="true" tabindex="-1">
                Bahan Pembersih
            </a>

            <a href="#" class="disabled-link" aria-disabled="true" tabindex="-1">
                Layanan &amp; Tarif
            </a>

            <a href="{{ url('/mesin') }}" class="active">
                Peralatan
            </a>

            <a href="#" class="disabled-link" aria-disabled="true" tabindex="-1">
                Data Pelanggan
            </a>
        </nav>

        <div class="user-info">

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->username ?? auth()->user()->name ?? 'U', 0, 1)) }}
            </div>

            <div class="user-detail">
                <span class="user-name">
                    {{ auth()->user()->username ?? auth()->user()->name ?? 'Pengguna' }}
                </span>

                <span class="user-role">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>

        </div>

    </header>

    <!-- MAIN CONTENT -->
    <main class="main-container">

        <div class="page-heading">
            <div class="breadcrumb">
                Dashboard / <span>Peralatan</span>
            </div>

            <h1>Inventaris Mesin</h1>

            <p>
                Kelola dan pantau seluruh mesin operasional laundry kamu.
            </p>
        </div>

        <section class="inventory-card">

            <div class="card-header">

                <div class="card-title">
                    <h2>Daftar Mesin Laundry</h2>
                    <p>Informasi mesin yang terdaftar dalam sistem.</p>
                </div>

                <a href="{{ url('/mesin/create') }}" class="btn btn-tambah">
                    + Tambah Mesin
                </a>

            </div>

            <!-- PESAN BERHASIL -->
            @if (session('success'))
                <div class="pesan">
                    {{ session('success') }}
                </div>
            @endif

            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TABEL INVENTARIS -->
            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Merek</th>
                            <th>Jenis Mesin</th>
                            <th>Kapasitas (Kg)</th>
                            <th>Status Operasional</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($mesin as $item)

                            <tr>

                                <td class="nomor">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="merek">
                                    {{ $item->merek }}
                                </td>

                                <td>
                                    {{ $item->jenis_mesin }}
                                </td>

                                <td>
                                    {{ $item->kapasitas_kg }} Kg
                                </td>

                                <td>

                                    @if ($item->status_operasional == 'Beroperasi')

                                        <span class="status beroperasi">
                                            Beroperasi
                                        </span>

                                    @elseif ($item->status_operasional == 'Tidak Beroperasi')

                                        <span class="status tidak-beroperasi">
                                            Tidak Beroperasi
                                        </span>

                                    @else

                                        <span class="status perbaikan">
                                            {{ $item->status_operasional }}
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="aksi">

                                        <!-- FORM UBAH STATUS -->
                                        <form
                                            action="{{ url('/mesin/' . $item->id_mesin . '/status') }}"
                                            method="POST"
                                            class="form-status"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <select
                                                name="status_operasional"
                                                required
                                            >

                                                <option
                                                    value="Beroperasi"
                                                    {{ $item->status_operasional == 'Beroperasi' ? 'selected' : '' }}
                                                >
                                                    Beroperasi
                                                </option>

                                                <option
                                                    value="Tidak Beroperasi"
                                                    {{ $item->status_operasional == 'Tidak Beroperasi' ? 'selected' : '' }}
                                                >
                                                    Tidak Beroperasi
                                                </option>

                                                <option
                                                    value="Perbaikan"
                                                    {{ $item->status_operasional == 'Perbaikan' ? 'selected' : '' }}
                                                >
                                                    Perbaikan
                                                </option>

                                            </select>

                                            <button
                                                type="submit"
                                                class="btn btn-ubah"
                                            >
                                                Ubah Status
                                            </button>

                                        </form>

                                        <!-- TOMBOL HAPUS KHUSUS ADMIN -->
                                        @if (auth()->user()->role == 'admin')

                                            <form
                                                action="{{ url('/mesin/' . $item->id_mesin) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data mesin ini?')"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-hapus"
                                                >
                                                    Hapus
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada data mesin.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="footer">
                Data inventaris mesin Laundry-In.
            </div>

        </section>

    </main>

</body>
</html>