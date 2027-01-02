<?php

namespace App\Http\Controllers;

use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinController extends Controller
{
    public function index()
    {
        $mesin = Mesin::all();

        return view('mesin.index', compact('mesin'));
    }

    public function create()
    {
        return view('mesin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_mesin' => 'required',
            'merek' => 'required',
            'kapasitas_kg' => 'required|numeric|min:1|max:1000',
            'status_operasional' => 'required',
        ]);

        Mesin::create($request->only([
            'jenis_mesin',
            'merek',
            'kapasitas_kg',
            'status_operasional',
        ]));

        return redirect('/mesin')
            ->with('success', 'Data mesin berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $mesin = Mesin::findOrFail($id);
        $mesin->delete();

        return redirect('/mesin')
            ->with('success', 'Data mesin berhasil dihapus!');
    }

    // Mengubah status operasional langsung dari halaman daftar mesin
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status_operasional' => 'required|in:Beroperasi,Tidak Beroperasi,Perbaikan',
    ]);

    $mesin = Mesin::findOrFail($id);

    $mesin->update([
        'status_operasional' => $request->status_operasional,
    ]);

    return redirect('/mesin')
        ->with('success', 'Status operasional berhasil diperbarui!');
}
    public funtion Bahan(){
        return this -> hasmany (Bahan:class, 'id_mesin', 'id_mesin')
    }

    public duntion index(){
        $totalBahan = Mesin::count();
        $totalBahan = Mesin::where(
            'Merek_Bahan'
        )->count();
    }
}