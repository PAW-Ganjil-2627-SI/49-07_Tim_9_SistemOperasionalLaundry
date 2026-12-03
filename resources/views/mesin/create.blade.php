<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mesin Laundry - Laundry-In</title>

    <!-- Font Outfit -->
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
            background: var(--primary);
            flex-shrink: 0;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            color: var(--muted);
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
            color: var(--text);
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
            max-width: 900px;
            margin: 55px auto;
        }

        /* FORM CARD */
        .form-card {
            padding: 35px 38px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(30, 60, 100, 0.035);
        }

        .form-heading h1 {
            margin: 0 0 10px;
            color: #172b4d;
            font-size: 30px;
            font-weight: 700;
        }

        .description {
            margin: 0 0 32px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
        }

        /* FORM INPUT */
        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dbe3ef;
            border-radius: 11px;
            background: #ffffff;
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input::placeholder {
            color: #8290a5;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(42, 129, 246, 0.12);
        }

        /* VALIDATION ERROR */
        .error-list {
            margin: 0 0 22px;
            padding: 13px 16px 13px 35px;
            border-radius: 9px;
            background: #fff0f0;
            color: #dc4545;
            font-size: 13px;
        }

        /* BUTTON */
        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 19px;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-simpan {
            background: var(--primary);
            color: white;
        }

        .btn-simpan:hover {
            background: var(--primary-dark);
        }

        .btn-kembali {
            background: #f1f5f9;
            color: #334155;
        }

        .btn-kembali:hover {
            background: #e2e8f0;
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

            .form-card {
                padding: 22px 18px;
            }

            .form-heading h1 {
                font-size: 24px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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

        <!-- INFORMASI ADMIN -->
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

        <section class="form-card">

            <div class="form-heading">

                <h1>Tambah Mesin Laundry</h1>

                <p class="description">
                    Silakan isi formulir berikut untuk menambahkan data inventaris mesin laundry.
                </p>

            </div>

            <!-- PESAN ERROR VALIDASI -->
            @if ($errors->any())

                <ul class="error-list">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            @endif

            <!-- FORM TAMBAH MESIN -->
            <form action="{{ url('/mesin') }}" method="POST">

                @csrf

                <!-- JENIS MESIN -->
                <div class="form-group">

                    <label for="jenis_mesin">Jenis Mesin</label>

                    <select id="jenis_mesin" name="jenis_mesin" required>

                        <option value="">-- Pilih Jenis Mesin --</option>

                        <option value="Mesin Cuci"
                            {{ old('jenis_mesin') == 'Mesin Cuci' ? 'selected' : '' }}>
                            Mesin Cuci
                        </option>

                        <option value="Mesin Pengering"
                            {{ old('jenis_mesin') == 'Mesin Pengering' ? 'selected' : '' }}>
                            Mesin Pengering
                        </option>

                    </select>

                </div>

                <!-- MEREK -->
                <div class="form-group">

                    <label for="merek">Merek</label>

                    <input
                        type="text"
                        id="merek"
                        name="merek"
                        value="{{ old('merek') }}"
                        placeholder="Masukkan merek mesin"
                        required
                    >

                </div>

                <!-- KAPASITAS -->
                <div class="form-group">

                    <label for="kapasitas_kg">Kapasitas (Kg)</label>

                    <input
                        type="number"
                        id="kapasitas_kg"
                        name="kapasitas_kg"
                        value="{{ old('kapasitas_kg') }}"
                        min="1"
                        step="1"
                        placeholder="Masukkan kapasitas mesin"
                        required
                    >

                </div>

                <!-- STATUS OPERASIONAL -->
                <div class="form-group">

                    <label for="status_operasional">Status Operasional</label>

                    <select
                        id="status_operasional"
                        name="status_operasional"
                        required
                    >

                        <option value="">-- Pilih Status Operasional --</option>

                        <option value="Beroperasi"
                            {{ old('status_operasional') == 'Beroperasi' ? 'selected' : '' }}>
                            Beroperasi
                        </option>

                        <option value="Tidak Beroperasi"
                            {{ old('status_operasional') == 'Tidak Beroperasi' ? 'selected' : '' }}>
                            Tidak Beroperasi
                        </option>

                        <option value="Perbaikan"
                            {{ old('status_operasional') == 'Perbaikan' ? 'selected' : '' }}>
                            Perbaikan
                        </option>

                    </select>

                </div>

                <!-- TOMBOL -->
                <div class="button-group">

                    <button type="submit" class="btn btn-simpan">
                        + Simpan Mesin
                    </button>

                    <a href="{{ url('/mesin') }}" class="btn btn-kembali">
                        Kembali ke Data Mesin
                    </a>

                </div>

            </form>

        </section>

    </main>

</body>
</html>