<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Mekanik;
use App\Models\Sparepart;
use App\Models\Pelanggan;

class DashboardController extends Controller
{
    public function index()
    {
        // === WIDGET ANGKA ===
        // Antrean Aktif (in_progress) hari ini
        $antreanAktif = Transaksi::where('status_transaksi', 'in_progress')->count();

        // Servis selesai hari ini
        $selesaiHariIni = Transaksi::where('status_transaksi', 'completed')
            ->whereDate('updated_at', today())
            ->count();

        // Pelanggan baru hari ini (dari transaksi baru hari ini yang ada pelanggan barunya)
        $pelangganBaru = Pelanggan::whereDate('created_at', today())->count();

        // Total pendapatan hari ini (hanya yang completed)
        $pendapatanHariIni = Transaksi::where('status_transaksi', 'completed')
            ->whereDate('updated_at', today())
            ->sum('total_bayar');

        // === TABEL ANTREAN AKTIF ===
        $antreanList = Transaksi::with(['pelanggan', 'mekanik', 'paddock'])
            ->where('status_transaksi', 'in_progress')
            ->orderBy('created_at', 'asc') // FIFO: yang pertama masuk, tampil paling atas
            ->get();

        // === PERINGATAN STOK MENIPIS ===
        $stokMenipis = Sparepart::where('stok', '<=', 5)->get();

        // === MEKANIK YANG IDLE (Siap Terima Servis) ===
        $mekanikIdle = Mekanik::where('status_hadir', 'hadir')
            ->where('status_kerja', 'idle')
            ->get();

        return view('dashboard.admin', compact(
            'antreanAktif',
            'selesaiHariIni',
            'pelangganBaru',
            'pendapatanHariIni',
            'antreanList',
            'stokMenipis',
            'mekanikIdle'
        ));
    }
}
