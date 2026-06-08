<?php

namespace App\Http\Controllers;

use App\Models\Paddock;
use Illuminate\Http\Request;

class PaddockController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Paddock::query();

        if ($search) {
            $query->where('nomor_paddock', 'LIKE', "%{$search}%");
        }

        $paddocks = $query->get();
        return view('master.paddock.index', compact('paddocks', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_paddock' => 'required|string|max:255|unique:paddocks,nomor_paddock',
        ]);

        Paddock::create([
            'nomor_paddock' => $request->nomor_paddock,
            'status' => 'idle', // Paddock baru otomatis statusnya idle
        ]);

        return redirect()->route('paddock.index')->with('success', 'Paddock berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_paddock' => 'required|string|max:255|unique:paddocks,nomor_paddock,' . $id,
        ]);

        $paddock = Paddock::findOrFail($id);
        $paddock->update([
            'nomor_paddock' => $request->nomor_paddock,
            // Status tidak diupdate secara manual di sini karena status berubah dinamis saat transaksi
        ]);

        return redirect()->route('paddock.index')->with('success', 'Paddock berhasil diupdate.');
    }

    public function destroy($id)
    {
        $paddock = Paddock::findOrFail($id);
        $paddock->delete();

        return redirect()->route('paddock.index')->with('success', 'Paddock berhasil dihapus.');
    }
}
