<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Mekanik;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanKomisiController extends Controller
{
    public function index(Request $request)
    {
        // Default range: awal bulan ini sampai hari ini
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date)->startOfDay() 
            : Carbon::now()->startOfMonth()->startOfDay();

        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date)->endOfDay() 
            : Carbon::now()->endOfDay();

        $mekanikId = $request->input('mekanik_id');

        // Query transaksi bertipe servis yang sudah selesai
        $query = Transaksi::with(['mekanik', 'detail.jasa', 'pelanggan'])
            ->where('tipe_transaksi', 'servis')
            ->where('status_transaksi', 'completed')
            ->whereBetween('updated_at', [$startDate, $endDate]);

        if ($request->filled('mekanik_id')) {
            $query->where('mekanik_id', $mekanikId);
        }

        $transaksis = $query->orderBy('updated_at', 'desc')->get();

        // Ambil semua daftar mekanik untuk filter dropdown
        $mekaniks = Mekanik::all();

        // Hitung akumulasi
        $totalJasa = 0;
        $totalKomisi = 0;

        foreach ($transaksis as $t) {
            // Jumlahkan subtotal hanya untuk item bertipe jasa
            $subtotalJasaTrans = $t->detail->where('item_type', 'jasa')->sum('subtotal');
            $t->total_jasa = $subtotalJasaTrans;
            
            $totalJasa += $subtotalJasaTrans;
            $totalKomisi += $t->total_komisi_mekanik;
        }

        return view('laporan.komisi', compact(
            'transaksis', 
            'mekaniks', 
            'startDate', 
            'endDate', 
            'mekanikId',
            'totalJasa',
            'totalKomisi'
        ));
    }
}
