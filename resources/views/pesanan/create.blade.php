<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan - Laundry-In</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafd;
            color: #1a2530;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }
        .form-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0px 10px 40px rgba(29, 53, 87, 0.05);
            padding: 40px;
            width: 100%;
            max-width: 560px;
            border: 1px solid rgba(0, 0, 0, 0.02);
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 16px;
            color: #1a2530;
            margin-bottom: 8px;
        }
        .brand-dot {
            width: 10px;
            height: 10px;
            background-color: #2563eb;
            border-radius: 50%;
            display: inline-block;
        }
        .page-title {
            font-size: 26px;
            font-weight: 800;
            color: #1a2530;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }
        .page-subtitle {
            font-size: 14px;
            color: #6c7a89;
            margin-bottom: 28px;
        }
        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #1a2530;
            margin-bottom: 7px;
        }
        .form-control, .form-select {
            border: 1.5px solid #dcdcdc;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: #1a2530;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .price-box {
            background-color: #eff6ff;
            border: 1.5px dashed #93c5fd;
            border-radius: 16px;
            padding: 18px 20px;
            margin-top: 22px;
            margin-bottom: 26px;
        }
        .price-label {
            font-size: 13px;
            font-weight: 600;
            color: #1e40af;
            margin-bottom: 2px;
        }
        .price-detail {
            font-size: 12px;
            color: #64748b;
        }
        .price-value {
            font-size: 24px;
            font-weight: 800;
            color: #2563eb;
            letter-spacing: -0.5px;
        }
        .btn-submit {
            background-color: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 13px 24px;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            transition: all 0.2s ease;
        }
        .btn-submit:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.22);
        }
        .btn-cancel {
            background-color: #f1f5f9;
            border: none;
            border-radius: 12px;
            padding: 13px 22px;
            font-size: 15px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
        }
        .btn-cancel:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }
    </style>
</head>
<body>

<div class="form-card">
    <div class="brand-badge">
        <span class="brand-dot"></span>
        <span>Laundry-In</span>
    </div>
    <h1 class="page-title">Tambah Pesanan Baru</h1>
    <p class="page-subtitle">Lengkapi data di bawah ini untuk memesan layanan laundry.</p>

    @if ($errors->any())
        <div class="alert alert-danger border-0 mb-4" style="border-radius: 12px; font-size: 13.5px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf

        <!-- Nama Pelanggan -->
        <div class="mb-3">
            <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" 
                   placeholder="Masukkan nama lengkap" value="{{ old('nama_pelanggan') }}" required>
        </div>

        <!-- Nomor HP -->
        <div class="mb-3">
            <label for="nomor_hp" class="form-label">No HP / WhatsApp</label>
            <input type="tel" name="nomor_hp" id="nomor_hp" class="form-control" 
                   placeholder="Contoh: 082123456789" inputmode="numeric" pattern="[0-9]+"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                   value="{{ old('nomor_hp') }}" required>
        </div>

        <!-- Alamat Lengkap -->
        <div class="mb-3">
            <label for="alamat_lengkap" class="form-label">Alamat Penjemputan</label>
            <textarea name="alamat_lengkap" id="alamat_lengkap" rows="3" class="form-control" 
                      placeholder="Masukkan alamat lengkap penjemputan/pengantaran" required>{{ old('alamat_lengkap') }}</textarea>
        </div>

        <!-- Pilihan Paket -->
        <div class="mb-3">
            <label for="jenis_paket" class="form-label">Pilih Paket Laundry</label>
            <select name="jenis_paket" id="jenis_paket" class="form-select" required>
                @forelse($layanans as $l)
                    <option value="{{ $l->nama_layanan }}" data-harga="{{ (int) $l->harga }}" data-satuan="{{ $l->satuan ?? 'kg' }}" {{ old('jenis_paket') == $l->nama_layanan ? 'selected' : '' }}>
                        {{ $l->nama_layanan }} (Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan ?? 'kg' }})
                    </option>
                @empty
                    <option value="Kiloan" data-harga="7000" data-satuan="kg">Kiloan (Rp 7.000 / kg)</option>
                    <option value="Cuci Setrika" data-harga="9000" data-satuan="kg">Cuci Setrika (Rp 9.000 / kg)</option>
                    <option value="Express" data-harga="14000" data-satuan="kg">Express 6 Jam (Rp 14.000 / kg)</option>
                    <option value="Satuan" data-harga="20000" data-satuan="pcs">Satuan / Bedcover (Rp 20.000 / pcs)</option>
                @endforelse
            </select>
        </div>

        <!-- PILIHAN BAHAN PEMBERSIH (OTOMATIS DARI TABEL BAHANS) -->
        @php
            $listDeterjen = $bahans->where('kategori', 'Deterjen');
            $listPewangi = $bahans->where('kategori', 'Pewangi');
            $listLainnya = $bahans->whereNotIn('kategori', ['Deterjen', 'Pewangi']);
        @endphp

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="deterjen" class="form-label">Pilih Deterjen</label>
                <select name="deterjen" id="deterjen" class="form-select">
                    <option value="Standar">Standar (Rekomendasi)</option>
                    @foreach($listDeterjen as $d)
                        <option value="{{ $d->merek_bahan }}">{{ $d->merek_bahan }}</option>
                    @endforeach
                    @foreach($listLainnya as $l)
                        <option value="{{ $l->merek_bahan }} ({{ $l->kategori }})">{{ $l->merek_bahan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="pewangi" class="form-label">Pilih Pewangi</label>
                <select name="pewangi" id="pewangi" class="form-select">
                    <option value="Standar">Standar (Rekomendasi)</option>
                    @foreach($listPewangi as $p)
                        <option value="{{ $p->merek_bahan }}">{{ $p->merek_bahan }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Kuantitas -->
        <div class="mb-2">
            <label for="kuantitas" class="form-label">Kuantitas (<span id="label_satuan">kg</span>)</label>
            <input type="number" name="kuantitas" id="kuantitas" class="form-control" 
                   placeholder="Contoh: 3" min="1" value="{{ old('kuantitas') }}" required>
        </div>

        <!-- KOTAK ESTIMASI HARGA REAL-TIME -->
        <div class="price-box d-flex justify-content-between align-items-center">
            <div>
                <div class="price-label">Estimasi Total Harga</div>
                <div class="price-detail" id="rincian_harga">Pilih paket & masukkan kuantitas</div>
            </div>
            <div class="price-value" id="total_harga">Rp 0</div>
        </div>

        <!-- Tombol Simpan & Batal -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn-submit flex-grow-1">Simpan Pesanan</button>
            <a href="{{ auth()->check() ? route('pesanan.index') : route('home') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

<script>
    const selectPaket = document.getElementById('jenis_paket');
    const inputKuantitas = document.getElementById('kuantitas');
    const totalHargaEl = document.getElementById('total_harga');
    const rincianHargaEl = document.getElementById('rincian_harga');
    const labelSatuanEl = document.getElementById('label_satuan');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungEstimasi() {
        const selectedOption = selectPaket.options[selectPaket.selectedIndex];
        const hargaSatuan = parseInt(selectedOption.getAttribute('data-harga')) || 0;
        const satuan = selectedOption.getAttribute('data-satuan') || 'kg';
        const qty = parseInt(inputKuantitas.value) || 0;

        labelSatuanEl.textContent = satuan;

        if (qty > 0) {
            const total = hargaSatuan * qty;
            totalHargaEl.textContent = formatRupiah(total);
            rincianHargaEl.textContent = `${qty} ${satuan} × ${formatRupiah(hargaSatuan)}`;
        } else {
            totalHargaEl.textContent = 'Rp 0';
            rincianHargaEl.textContent = `Tarif paket: ${formatRupiah(hargaSatuan)} / ${satuan}`;
        }
    }

    selectPaket.addEventListener('change', hitungEstimasi);
    inputKuantitas.addEventListener('input', hitungEstimasi);
    hitungEstimasi();
</script>

</body>
</html>