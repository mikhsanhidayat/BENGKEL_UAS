<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanPendapatanController extends Controller
{
    public function index(Request $request)
    {
        // === Filter Tanggal (default: bulan ini) ===
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfDay();

        // === Data Transaksi Selesai dalam Rentang Filter ===
        $transaksis = Transaksi::where('status_transaksi', 'completed')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->orderBy('updated_at', 'desc')
            ->get();

        // === KPI Summary ===
        $totalPendapatan   = $transaksis->sum('total_bayar');
        $totalTransaksi    = $transaksis->count();
        $totalServis       = $transaksis->where('tipe_transaksi', 'servis')->count();
        $totalPenjualan    = $transaksis->where('tipe_transaksi', 'penjualan_langsung')->count();

        // ============================================================
        // CHART 1: Pendapatan Per Hari (dalam rentang filter)
        // ============================================================
        $chartHarian = Transaksi::selectRaw("DATE(updated_at) as tanggal, SUM(total_bayar) as total")
            ->where('status_transaksi', 'completed')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->groupByRaw("DATE(updated_at)")
            ->orderBy('tanggal', 'asc')
            ->get();

        $labelHarian = $chartHarian->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->format('d/m'))->toArray();
        $dataHarian  = $chartHarian->pluck('total')->map(fn($v) => (int) $v)->toArray();

        // ============================================================
        // CHART 2: Pendapatan Per Minggu (30 hari terakhir)
        // ============================================================
        $chartMingguan = Transaksi::selectRaw("YEARWEEK(updated_at, 1) as minggu, MIN(DATE(updated_at)) as tgl_mulai, SUM(total_bayar) as total")
            ->where('status_transaksi', 'completed')
            ->where('updated_at', '>=', Carbon::now()->subDays(90))
            ->groupByRaw("YEARWEEK(updated_at, 1)")
            ->orderBy('minggu', 'asc')
            ->get();

        $labelMingguan = $chartMingguan->pluck('tgl_mulai')->map(fn($d) => 'Minggu ' . Carbon::parse($d)->format('d/m'))->toArray();
        $dataMingguan  = $chartMingguan->pluck('total')->map(fn($v) => (int) $v)->toArray();

        // ============================================================
        // CHART 3: Pendapatan Per Bulan (12 bulan terakhir)
        // ============================================================
        $chartBulanan = Transaksi::selectRaw("DATE_FORMAT(updated_at, '%Y-%m') as bulan, SUM(total_bayar) as total")
            ->where('status_transaksi', 'completed')
            ->where('updated_at', '>=', Carbon::now()->subMonths(12))
            ->groupByRaw("DATE_FORMAT(updated_at, '%Y-%m')")
            ->orderBy('bulan', 'asc')
            ->get();

        $labelBulanan = $chartBulanan->pluck('bulan')->map(fn($d) => Carbon::parse($d . '-01')->format('M Y'))->toArray();
        $dataBulanan  = $chartBulanan->pluck('total')->map(fn($v) => (int) $v)->toArray();

        return view('laporan.pendapatan', compact(
            'startDate', 'endDate',
            'transaksis',
            'totalPendapatan', 'totalTransaksi', 'totalServis', 'totalPenjualan',
            'labelHarian', 'dataHarian',
            'labelMingguan', 'dataMingguan',
            'labelBulanan', 'dataBulanan'
        ));
    }
}
