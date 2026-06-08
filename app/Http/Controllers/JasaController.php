<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use Illuminate\Http\Request;

class JasaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Jasa::query();

        if ($search) {
            $query->where('nama_jasa', 'LIKE', "%{$search}%");
        }

        $jasas = $query->get();
        return view('master.jasa.index', compact('jasas', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jasa' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'persentase_komisi' => 'required|numeric|min:0|max:100',
        ]);

        Jasa::create([
            'nama_jasa' => $request->nama_jasa,
            'harga' => $request->harga,
            'persentase_komisi' => $request->persentase_komisi,
        ]);

        return redirect()->route('jasa.index')->with('success', 'Paket Jasa berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jasa' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'persentase_komisi' => 'required|numeric|min:0|max:100',
        ]);

        $jasa = Jasa::findOrFail($id);
        $jasa->update([
            'nama_jasa' => $request->nama_jasa,
            'harga' => $request->harga,
            'persentase_komisi' => $request->persentase_komisi,
        ]);

        return redirect()->route('jasa.index')->with('success', 'Paket Jasa berhasil diupdate.');
    }

    public function destroy($id)
    {
        $jasa = Jasa::findOrFail($id);
        $jasa->delete();

        return redirect()->route('jasa.index')->with('success', 'Paket Jasa berhasil dihapus.');
    }
}
