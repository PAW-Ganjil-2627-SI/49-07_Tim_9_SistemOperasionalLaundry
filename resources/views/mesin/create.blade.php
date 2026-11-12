<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mesin Laundry</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: Arial, sans-serif;
            background: #ffffff;
            color: #26364d;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            min-height: 90px;
            padding: 20px 5.3%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #111827;
            text-decoration: none;
            font-size: 28px;
            font-weight: 800;
            white-space: nowrap;
        }

        .logo-icon {
            width: 26px;
            height: 26px;
            display: inline-block;
            background: #2d7ff9;
            border-radius: 50%;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .nav-menu a {
            color: #9299a5;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #111827;
        }

        .nav-menu a.disabled-link {
            color: #9299a5;
            cursor: not-allowed;
            pointer-events: none;
            text-decoration: none;
        }

        /* FORM TAMBAH MESIN */
        .container {
            width: calc(100% - 40px);
            max-width: 750px;
            margin: 45px auto;
            padding: 32px;
            border: 1px solid #e2e8f0;
            border-radius: 25px;
            box-shadow: 0 8px 30px rgba(70, 90, 120, 0.08);
            flex: 1;
        }

        h1 {
            margin: 0 0 10px;
            font-size: 28px;
            color: #172b4d;
        }

        .description {
            color: #64748b;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dbe3ef;
            border-radius: 10px;
            background: #ffffff;
            color: #26364d;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus,
        select:focus {
            border-color: #2d7ff9;
            box-shadow: 0 0 0 3px rgba(45, 127, 249, 0.12);
        }

        .error-list {
            padding: 12px 15px 12px 35px;
            margin-bottom: 22px;
            background: #fee2e2;
            color: #dc2626;
            border-radius: 10px;
        }

        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 13px 20px;
            border: none;
            border-radius: 11px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
        }

        .btn-simpan {
            background: #2d7ff9;
            color: white;
        }

        .btn-simpan:hover {
            background: #1d65d8;
        }

        .btn-kembali {
            background: #f1f5f9;
            color: #334155;
        }

        .btn-kembali:hover {
            background: #e2e8f0;
        }

        /* FOOTER */
        footer {
            margin-top: auto;
            padding: 25px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
        }

        footer strong {
            color: #172b4d;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .navbar {
                justify-content: center;
            }

            .nav-menu {
                gap: 18px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 20px;
            }

            .logo {
                font-size: 24px;
            }

            .nav-menu {
                gap: 14px;
            }

            .nav-menu a {
                font-size: 13px;
            }

            .container {
                margin: 25px auto;
                padding: 22px;
            }

            h1 {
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
        <a href="#" class="logo disabled-link" aria-disabled="true" tabindex="-1">
            <span class="logo-icon"></span>
            <span>Laundry-In</span>
        </a>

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
    </header>

    <!-- FORM TAMBAH MESIN -->
    <main class="container">
        <h1>Tambah Mesin Laundry</h1>

        <p class="description">
            Silakan isi formulir berikut untuk menambahkan data inventaris mesin laundry.
        </p>

        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ url('/mesin') }}" method="POST">
            @csrf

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

            <div class="button-group">
                <button type="submit" class="btn btn-simpan">
                    + Simpan Mesin
                </button>

                <a href="{{ url('/mesin') }}" class="btn btn-kembali">
                    Kembali ke Data Mesin
                </a>
            </div>
        </form>
    </main>

    <!-- FOOTER -->
    <footer>
        <strong>Arafah Putri Cardenalia Shifa</strong><br>
        NIM: 102022500226<br>
        Kelas: SI4907
    </footer>

</body>
</html>