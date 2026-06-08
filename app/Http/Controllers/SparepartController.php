<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Sparepart::query();

        if ($search) {
            $query->where('nama_part', 'LIKE', "%{$search}%")
                  ->orWhere('kode_part', 'LIKE', "%{$search}%");
        }

        $spareparts = $query->get();
        return view('master.sparepart.index', compact('spareparts', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_part' => 'required|string|max:255|unique:spareparts,kode_part',
            'nama_part' => 'required|string|max:255',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Sparepart::create([
            'kode_part' => $request->kode_part,
            'nama_part' => $request->nama_part,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
        ]);

        return redirect()->route('sparepart.index')->with('success', 'Data Sparepart berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_part' => 'required|string|max:255|unique:spareparts,kode_part,' . $id,
            'nama_part' => 'required|string|max:255',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $sparepart = Sparepart::findOrFail($id);
        $sparepart->update([
            'kode_part' => $request->kode_part,
            'nama_part' => $request->nama_part,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
        ]);

        return redirect()->route('sparepart.index')->with('success', 'Data Sparepart berhasil diupdate.');
    }

    public function destroy($id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $sparepart->delete();

        return redirect()->route('sparepart.index')->with('success', 'Data Sparepart berhasil dihapus.');
    }
}
