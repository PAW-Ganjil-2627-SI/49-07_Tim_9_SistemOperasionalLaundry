<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::orderBy('id', 'asc')->get();
        return view('bahan.index', compact('bahans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string|max:100',
            'merek_bahan' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        Bahan::create($request->only([
            'kategori',
            'merek_bahan',
            'jumlah_stok',
            'satuan',
        ]));

        return redirect()->route('bahan.index')->with('success', 'Data bahan pembersih berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required|string|max:100',
            'merek_bahan' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        $bahan = Bahan::findOrFail($id);
        $bahan->update($request->only([
            'kategori',
            'merek_bahan',
            'jumlah_stok',
            'satuan',
        ]));

        return redirect()->route('bahan.index')->with('success', 'Data bahan pembersih berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $bahan = Bahan::findOrFail($id);
        $bahan->delete();

        return redirect()->route('bahan.index')->with('success', 'Data bahan pembersih berhasil dihapus!');
    }

    public function mesin {
        return this -> belongto (Mesin:class, 'id_Bahan', 'id_Bahan')
    }

    public function index(){
        $totalMesin = Bahan::count();
        $totalMesin = Mesin::where(
            'Merek_Mesin'
        )->count();
    }
}