<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Resi Pesanan #{{ $pesanan->id }} - Laundry-In</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafd;
            color: #1a2530;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
        }
        .resi-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0px 10px 40px rgba(29, 53, 87, 0.06);
            padding: 36px 32px;
            width: 100%;
            max-width: 480px;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        .success-icon {
            width: 60px;
            height: 60px;
            background-color: #dcfce7;
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px auto;
            font-size: 28px;
            font-weight: 800;
        }
        .resi-title {
            font-size: 24px;
            font-weight: 800;
            color: #1a2530;
            margin-bottom: 6px;
        }
        .resi-subtitle {
            font-size: 13.5px;
            color: #6c7a89;
            margin-bottom: 16px;
        }
        .warning-banner {
            background-color: #fef3c7;
            border: 1.5px solid #f59e0b;
            color: #92400e;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 18px;
            line-height: 1.45;
        }
        .resi-box {
            background-color: #f8fafd;
            border: 1.5px dashed #cbd5e1;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 22px;
        }
        .resi-number {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 800;
            font-size: 14px;
            padding: 6px 14px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }
        .resi-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 9px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13.5px;
            gap: 12px;
        }
        .resi-row:last-child {
            border-bottom: none;
        }
        .resi-label {
            color: #64748b;
            font-weight: 500;
            flex-shrink: 0;
        }
        .resi-val {
            color: #1a2530;
            font-weight: 700;
            text-align: right;
        }
        .total-row {
            background-color: #eff6ff;
            border-radius: 12px;
            padding: 14px 16px;
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-primary-custom {
            background-color: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 14.5px;
            font-weight: 600;
            color: #ffffff;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
        }
        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            color: #ffffff;
        }
        .btn-outline-custom {
            background-color: #f1f5f9;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 14.5px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-outline-custom:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .resi-card { box-shadow: none; border: 1px solid #ddd; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

@php
    $layananDb = \App\Models\Layanan::where('nama_layanan', $pesanan->jenis_paket)->first();
    $daftarHarga = [
        'Kiloan' => ['harga' => 7000, 'satuan' => 'kg'],
        'Cuci Setrika' => ['harga' => 9000, 'satuan' => 'kg'],
        'Express' => ['harga' => 14000, 'satuan' => 'kg'],
        'Satuan' => ['harga' => 20000, 'satuan' => 'pcs'],
    ];
    $infoPaket = $layananDb
        ? ['harga' => (int) $layananDb->harga, 'satuan' => $layananDb->satuan ?? 'kg']
        : ($daftarHarga[$pesanan->jenis_paket] ?? ['harga' => 7000, 'satuan' => 'kg']);
    $totalEstimasi = $infoPaket['harga'] * $pesanan->kuantitas;
    $kodeResi = 'FL-' . str_pad($pesanan->id, 4, '0', STR_PAD_LEFT);
@endphp

<div class="resi-card">
    <div id="resi-pdf-area" style="background: #ffffff; padding: 4px;">
        <div class="text-center">
            <div class="success-icon">✓</div>
            <h1 class="resi-title">Terima Kasih!</h1>
            <p class="resi-subtitle">Pesanan laundry Anda di <strong>Laundry-In</strong> telah kami terima.</p>
        </div>

        <div class="warning-banner">
            ⚠️ WAJIB SIMPAN BUKTI INI!<br>
            <span style="font-weight: 500; font-size: 12px;">Tunjukkan bukti resi PDF ini kepada kurir saat penjemputan dan pengambilan laundry.</span>
        </div>

        <div class="resi-box">
            <div class="text-center">
                <span class="resi-number">NO. RESI: {{ $kodeResi }}</span>
            </div>

            <div class="resi-row">
                <span class="resi-label">Tanggal Pesan</span>
                <span class="resi-val">{{ date('d M Y') }}</span>
            </div>
            <div class="resi-row">
                <span class="resi-label">Nama Pelanggan</span>
                <span class="resi-val">{{ $pesanan->nama_pelanggan }}</span>
            </div>
            <div class="resi-row">
                <span class="resi-label">No HP / WA</span>
                <span class="resi-val">{{ $pesanan->nomor_hp }}</span>
            </div>
            <div class="resi-row">
                <span class="resi-label">Alamat Jemput</span>
                <span class="resi-val">{{ $pesanan->alamat_lengkap }}</span>
            </div>
            <div class="resi-row">
                <span class="resi-label">Jenis Paket</span>
                <span class="resi-val">{{ $pesanan->jenis_paket }}</span>
            </div>
            <div class="resi-row">
                <span class="resi-label">Bahan Pembersih</span>
                <span class="resi-val">{{ $pesanan->bahan_pembersih ?? 'Standar Laundry' }}</span>
            </div>
            <div class="resi-row">
                <span class="resi-label">Kuantitas</span>
                <span class="resi-val">{{ $pesanan->kuantitas }} {{ $infoPaket['satuan'] }}</span>
            </div>

            <div class="total-row">
                <span style="font-size: 13.5px; font-weight: 700; color: #1e40af;">Estimasi Biaya</span>
                <span style="font-size: 18px; font-weight: 800; color: #2563eb;">Rp {{ number_format($totalEstimasi, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="d-grid gap-2 no-print">
        @php
            $pesanWa = "Halo Admin Laundry-In, saya ingin konfirmasi pesanan:\n\n"
                . "• *No. Resi:* " . $kodeResi . "\n"
                . "• *Tanggal Pesan:* " . date('d M Y') . "\n"
                . "• *Nama Pelanggan:* " . $pesanan->nama_pelanggan . "\n"
                . "• *No HP / WA:* " . $pesanan->nomor_hp . "\n"
                . "• *Alamat Jemput:* " . $pesanan->alamat_lengkap . "\n"
                . "• *Jenis Paket:* " . $pesanan->jenis_paket . "\n"
                . "• *Bahan Pembersih:* " . ($pesanan->bahan_pembersih ?? 'Standar Laundry') . "\n"
                . "• *Kuantitas:* " . $pesanan->kuantitas . " " . $infoPaket['satuan'] . "\n"
                . "• *Estimasi Biaya:* Rp " . number_format($totalEstimasi, 0, ',', '.') . "\n\n"
                . "_(File Bukti-Resi-LaundryIn-" . $kodeResi . ".pdf terlampir)_";
            $linkWa = "https://wa.me/628985914907?text=" . urlencode($pesanWa);
        @endphp
        <a href="{{ $linkWa }}" target="_blank" rel="noopener noreferrer"
           style="background-color: #16a34a; color: #ffffff; border: none; border-radius: 12px; padding: 12px 20px; font-size: 14.5px; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.2s ease;">
            💬 Hubungi Admin via WhatsApp (+62 898-5914-907)
        </a>
        <div style="font-size: 11.5px; color: #64748b; text-align: center; margin-top: -4px; margin-bottom: 4px;">
            *Tarik/lampirkan file <strong>Bukti-Resi-LaundryIn-{{ $kodeResi }}.pdf</strong> yang barusan ter-download ke chat WA.
        </div>
        <button type="button" onclick="shareResiPDF()" class="btn-outline-custom">📤 Bagikan Langsung File PDF (HP / Share)</button>
        <button type="button" onclick="downloadResiPDF()" class="btn-outline-custom">⬇️ Download Ulang Bukti Resi (PDF)</button>
        <a href="{{ auth()->check() ? route('pesanan.index') : route('home') }}" class="btn-primary-custom">
            {{ auth()->check() ? 'Kembali ke Dashboard' : 'Kembali ke Beranda' }}
        </a>
    </div>
</div>

<script>
    async function shareResiPDF() {
        const element = document.getElementById('resi-pdf-area');
        if (typeof html2pdf === 'undefined' || !navigator.share) {
            alert('Browser PC tidak mendukung kirim file otomatis ke WA. Silakan klik tombol hijau WhatsApp lalu tarik file PDF dari folder Downloads ke chat.');
            return;
        }
        try {
            const opt = {
                margin: 10,
                filename: 'Bukti-Resi-LaundryIn-{{ $kodeResi }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a5', orientation: 'portrait' }
            };
            const pdfBlob = await html2pdf().set(opt).from(element).outputPdf('blob');
            const file = new File([pdfBlob], 'Bukti-Resi-LaundryIn-{{ $kodeResi }}.pdf', { type: 'application/pdf' });
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                await navigator.share({
                    title: 'Bukti Resi {{ $kodeResi }}',
                    files: [file]
                });
            } else {
                alert('Perangkat ini belum mendukung kirim file langsung. Silakan lampirkan manual file PDF yang sudah ter-download ke chat WA Admin.');
            }
        } catch (e) {}
    }
    function downloadResiPDF() {
        const element = document.getElementById('resi-pdf-area');
        if (typeof html2pdf !== 'undefined') {
            const opt = {
                margin: 10,
                filename: 'Bukti-Resi-LaundryIn-{{ $kodeResi }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a5', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        } else {
            window.print();
        }
    }

    window.addEventListener('load', function () {
        setTimeout(downloadResiPDF, 600);
    });
</script>

</body>
</html>