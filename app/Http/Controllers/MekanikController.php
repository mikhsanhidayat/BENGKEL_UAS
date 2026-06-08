<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use Illuminate\Http\Request;

class MekanikController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Mekanik::query();

        if ($search) {
            $query->where('nama_mekanik', 'LIKE', "%{$search}%");
        }

        $mekaniks = $query->get();
        return view('master.mekanik.index', compact('mekaniks', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mekanik' => 'required|string|max:255',
            'status_hadir' => 'required|in:hadir,absen',
        ]);

        Mekanik::create([
            'nama_mekanik' => $request->nama_mekanik,
            'status_hadir' => $request->status_hadir,
            'status_kerja' => 'idle', // Default baru ditambah pasti idle
            'total_komisi' => 0, // Default komisi 0
        ]);

        return redirect()->route('mekanik.index')->with('success', 'Mekanik berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_mekanik' => 'required|string|max:255',
            'status_hadir' => 'required|in:hadir,absen',
        ]);

        $mekanik = Mekanik::findOrFail($id);
        $mekanik->update([
            'nama_mekanik' => $request->nama_mekanik,
            'status_hadir' => $request->status_hadir,
        ]);

        return redirect()->route('mekanik.index')->with('success', 'Mekanik berhasil diupdate.');
    }

    public function destroy($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        $mekanik->delete();

        return redirect()->route('mekanik.index')->with('success', 'Mekanik berhasil dihapus.');
    }
}
