<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Bahan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::orderBy('id', 'desc')->get();
        return view('pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        $bahans = Bahan::where('jumlah_stok', '>', 0)->orderBy('kategori', 'asc')->get();
        $layanans = Layanan::orderBy('id', 'asc')->get();
        $bahans = Bahan::orderBy('merek_bahan', 'asc')->get();
        return view('pesanan.create', compact('bahans', 'layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_hp' => 'required|digits_between:10,15', 
            'alamat_lengkap' => 'required|string',
            'jenis_paket' => 'required|string',
            'bahan_pembersih' => 'nullable|string|max:255',
            'kuantitas' => 'required|integer|min:1',
            'bahan_id' => 'nullable|exists:bahans,id'
        ], [
            'nomor_hp.digits_between' => 'Nomor HP harus berupa angka dengan panjang 10 sampai 15 digit.',
        ]);

        $pilihanBahan = [];
        if ($request->filled('deterjen')) {
            $pilihanBahan[] = 'Deterjen: ' . $request->deterjen;
        }
        if ($request->filled('pewangi')) {
            $pilihanBahan[] = 'Pewangi: ' . $request->pewangi;
        }

        $pesanan = Pesanan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nomor_hp' => $request->nomor_hp,
            'alamat_lengkap' => $request->alamat_lengkap,
            'jenis_paket' => $request->jenis_paket,
            'bahan_pembersih' => count($pilihanBahan) > 0 ? implode(' | ', $pilihanBahan) : 'Standar Laundry',
            'kuantitas' => $request->kuantitas,
            'bahan_id' => $request->bahan_id,
        ]);

        return redirect()->route('pesanan.resi', $pesanan->id);
    }

    public function resi($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        return view('pesanan.resi', compact('pesanan'));
    }

    public function edit($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $layanans = Layanan::orderBy('id', 'asc')->get();
        $bahans = Bahan::orderBy('merek_bahan')->get();
        return view('pesanan.edit', compact('pesanan', 'layanans', 'bahans'));

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_hp' => 'required|digits_between:10,15', // <-- DIUBAH: wajib angka 10-15 digit
            'alamat_lengkap' => 'required|string',
            'jenis_paket' => 'required|string',
            'kuantitas' => 'required|integer|min:1',
            'bahan_id' => 'nullable|exists:bahans,id',
        ], [
            'nomor_hp.digits_between' => 'Nomor HP harus berupa angka dengan panjang 10 sampai 15 digit.',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update($request->only([
            'nama_pelanggan',
            'nomor_hp',
            'alamat_lengkap',
            'jenis_paket',
            'kuantitas',
            'bahan_id',
        ]));

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil dihapus!');
    }
}