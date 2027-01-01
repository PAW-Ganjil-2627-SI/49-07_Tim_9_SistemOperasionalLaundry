<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded shadow" style="max-width: 600px;">
        <h2 class="mb-3">Edit Data Pesanan</h2>

        {{-- 1. Tampilkan pesan error validasi kalau ada --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- 2. Pakai old('field', $pesanan->field) di semua input --}}
            <div class="mb-3">
                <label for="nama_pelanggan" class="form-label">Nama</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                       value="{{ old('nama_pelanggan', $pesanan->nama_pelanggan) }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nomor_hp" class="form-label">No HP</label>
                <input type="text" id="nomor_hp" name="nomor_hp"
                       value="{{ old('nomor_hp', $pesanan->nomor_hp) }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="alamat_lengkap" class="form-label">Alamat</label>
                <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3"
                          class="form-control" required>{{ old('alamat_lengkap', $pesanan->alamat_lengkap) }}</textarea>
            </div>

            @php
                $paketTerpilih = old('jenis_paket', $pesanan->jenis_paket);
            @endphp

            <div class="mb-3">
                <label for="jenis_paket" class="form-label">Paket</label>
                <select id="jenis_paket" name="jenis_paket" class="form-control" required>
                    @if($pesanan->jenis_paket && $layanans->where('nama_layanan', $pesanan->jenis_paket)->isEmpty())
                        <option value="{{ $pesanan->jenis_paket }}" {{ $paketTerpilih == $pesanan->jenis_paket ? 'selected' : '' }}>
                            {{ $pesanan->jenis_paket }}
                        </option>
                    @endif

                    @forelse($layanans as $l)
                        <option value="{{ $l->nama_layanan }}" {{ $paketTerpilih == $l->nama_layanan ? 'selected' : '' }}>
                            {{ $l->nama_layanan }} (Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan ?? 'kg' }})
                        </option>
                    @empty
                        <option value="Kiloan" {{ $paketTerpilih == 'Kiloan' ? 'selected' : '' }}>Kiloan</option>
                        <option value="Satuan" {{ $paketTerpilih == 'Satuan' ? 'selected' : '' }}>Satuan</option>
                        <option value="Express" {{ $paketTerpilih == 'Express' ? 'selected' : '' }}>Express</option>
                    @endforelse
                </select>
            </div>

            {{-- 3. Kuantitas pakai type="number" dan min="1" --}}
            <div class="mb-3">
                <label for="kuantitas" class="form-label">Kuantitas</label>
                <input type="number" id="kuantitas" name="kuantitas" min="1"
                       value="{{ old('kuantitas', $pesanan->kuantitas) }}"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>