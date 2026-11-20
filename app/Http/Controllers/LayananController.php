<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::orderBy('id', 'asc')->get();
        return view('layanan.index', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'estimasi_waktu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        Layanan::create($request->only([
            'nama_layanan',
            'harga',
            'satuan',
            'estimasi_waktu',
            'deskripsi',
        ]));

        return redirect()->route('layanan.index')->with('success', 'Layanan & tarif baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'estimasi_waktu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update($request->only([
            'nama_layanan',
            'harga',
            'satuan',
            'estimasi_waktu',
            'deskripsi',
        ]));

        return redirect()->route('layanan.index')->with('success', 'Layanan & tarif berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('layanan.index')->with('success', 'Layanan & tarif berhasil dihapus!');
    }
}