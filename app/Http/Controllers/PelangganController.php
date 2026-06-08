<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        // Ambil data pelanggan dengan jumlah transaksi dan total biaya transaksi yang telah dilakukan
        $query = Pelanggan::with(['transaksis' => function($q) {
            $q->where('status_transaksi', 'completed');
        }])
        ->withCount(['transaksis' => function($q) {
            $q->where('status_transaksi', 'completed');
        }]);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_pelanggan', 'LIKE', "%{$search}%")
                  ->orWhere('plat_nomor', 'LIKE', "%{$search}%");
            });
        }

        $pelanggans = $query->get();

        // Hitung total belanja untuk masing-masing pelanggan secara dinamis
        foreach ($pelanggans as $pelanggan) {
            $pelanggan->total_belanja = $pelanggan->transaksis->sum('total_bayar');
        }

        return view('master.pelanggan.index', compact('pelanggans', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|unique:pelanggans,plat_nomor',
            'nama_pelanggan' => 'required|string',
            'no_hp' => 'nullable|string',
            'merk_motor' => 'nullable|string',
            'kategori_motor' => 'nullable|string',
        ]);

        Pelanggan::create([
            'plat_nomor' => strtoupper(trim($request->plat_nomor)),
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'merk_motor' => $request->merk_motor,
            'kategori_motor' => $request->kategori_motor,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        
        // Riwayat transaksi
        $transaksis = $pelanggan->transaksis()->orderBy('created_at', 'desc')->get();

        return view('master.pelanggan.show', compact('pelanggan', 'transaksis'));
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $request->validate([
            'plat_nomor' => 'required|string|unique:pelanggans,plat_nomor,' . $id,
            'nama_pelanggan' => 'required|string',
            'no_hp' => 'nullable|string',
            'merk_motor' => 'nullable|string',
            'kategori_motor' => 'nullable|string',
        ]);

        $pelanggan->update([
            'plat_nomor' => strtoupper(trim($request->plat_nomor)),
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'merk_motor' => $request->merk_motor,
            'kategori_motor' => $request->kategori_motor,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diubah!');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // Jika pelanggan memiliki transaksi, cegah penghapusan demi integritas data
        if ($pelanggan->transaksis()->count() > 0) {
            return redirect()->route('pelanggan.index')->with('error', 'Pelanggan tidak bisa dihapus karena memiliki riwayat transaksi!');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}
