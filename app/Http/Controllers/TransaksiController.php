<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        // Menampilkan antrean / daftar transaksi terbaru
        $transaksis = Transaksi::with(['pelanggan', 'paddock', 'mekanik'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('transaksi.daftar_transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        // Ambil data untuk dropdown di form kasir
        $pelanggans = \App\Models\Pelanggan::all();
        $paddocks = \App\Models\Paddock::where('status', 'idle')->get();
        $mekaniks = \App\Models\Mekanik::where('status_hadir', 'hadir')->where('status_kerja', 'idle')->get();
        $jasas = \App\Models\Jasa::all();
        $spareparts = \App\Models\Sparepart::where('stok', '>', 0)->get();

        return view('transaksi.create', compact('pelanggans', 'paddocks', 'mekaniks', 'jasas', 'spareparts'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'tipe_transaksi' => 'required|in:servis,penjualan_langsung',
            'items' => 'required|array',
            'items.*.jenis' => 'required|in:jasa,sparepart',
            'items.*.id_item' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        // Gunakan DB Transaction untuk keamanan. Jika satu gagal, semua gagal (rollback).
        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            // 2. Buat Nomor Invoice Otomatis
            $hariIni = now()->format('Ymd');
            $countHariIni = Transaksi::whereDate('created_at', now()->toDateString())->count();
            $no_invoice = 'INV-' . $hariIni . '-' . str_pad($countHariIni + 1, 4, '0', STR_PAD_LEFT);

            // 3. Penanganan Data Pelanggan (Hanya jika servis)
            $pelanggan_id = null;
            if ($request->tipe_transaksi === 'servis') {
                if ($request->filled('pelanggan_id')) {
                    // Pakai pelanggan lama
                    $pelanggan_id = $request->pelanggan_id;
                } elseif ($request->filled('plat_nomor') && $request->filled('nama_pelanggan')) {
                    // Buat pelanggan baru
                    $pelangganBaru = \App\Models\Pelanggan::create([
                        'plat_nomor' => strtoupper(trim($request->plat_nomor)),
                        'nama_pelanggan' => $request->nama_pelanggan,
                    ]);
                    $pelanggan_id = $pelangganBaru->id;
                }
            }

            // 4. Status Transaksi Awal
            $status_awal = ($request->tipe_transaksi === 'servis') ? 'in_progress' : 'completed';

            // 5. Buat Induk Transaksi (Total harga masih 0 sementara)
            $transaksi = Transaksi::create([
                'no_invoice' => $no_invoice,
                'tipe_transaksi' => $request->tipe_transaksi,
                'pelanggan_id' => $pelanggan_id,
                'keluhan' => $request->keluhan,
                'paddock_id' => $request->tipe_transaksi === 'servis' ? $request->paddock_id : null,
                'mekanik_id' => $request->tipe_transaksi === 'servis' ? $request->mekanik_id : null,
                'status_transaksi' => $status_awal,
                'total_bayar' => 0,
                'total_komisi_mekanik' => 0,
            ]);

            // 6. Proses Detail Item & Perhitungan
            $total_keseluruhan = 0;
            $total_komisi = 0;

            foreach ($request->items as $item) {
                $subtotal = $item['qty'] * $item['harga'];
                $total_keseluruhan += $subtotal;

                $jasa_id = null;
                $sparepart_id = null;

                if ($item['jenis'] === 'sparepart') {
                    $sparepart_id = $item['id_item'];
                    // Kurangi Stok Sparepart
                    $sparepart = \App\Models\Sparepart::findOrFail($sparepart_id);
                    if ($sparepart->stok < $item['qty']) {
                        throw new \Exception('Stok sparepart ' . $sparepart->nama_part . ' tidak mencukupi!');
                    }
                    $sparepart->decrement('stok', $item['qty']);
                } else if ($item['jenis'] === 'jasa') {
                    $jasa_id = $item['id_item'];
                    // Hitung Komisi Mekanik jika Servis
                    if ($request->tipe_transaksi === 'servis') {
                        $jasa = \App\Models\Jasa::findOrFail($jasa_id);
                        $persenKomisi = $jasa->persentase_komisi;
                        $komisiItem = ($persenKomisi / 100) * $subtotal;
                        $total_komisi += $komisiItem;
                    }
                }

                \App\Models\DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'item_type' => $item['jenis'],
                    'jasa_id' => $jasa_id,
                    'sparepart_id' => $sparepart_id,
                    'harga_satuan' => $item['harga'],
                    'kuantitas' => $item['qty'],
                    'subtotal' => $subtotal,
                ]);
            }

            // 7. Update Total Harga & Komisi di Induk Transaksi
            $transaksi->update([
                'total_bayar' => $total_keseluruhan,
                'total_komisi_mekanik' => $total_komisi,
            ]);

            // 8. Kunci Paddock & Mekanik (Hanya jika servis)
            if ($request->tipe_transaksi === 'servis') {
                \App\Models\Paddock::where('id', $request->paddock_id)->update(['status' => 'busy']);
                \App\Models\Mekanik::where('id', $request->mekanik_id)->update(['status_kerja' => 'busy']);
            }

            // Komit Database (Simpan permanen)
            \Illuminate\Support\Facades\DB::commit();

            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan! Nomor Tagihan: ' . $no_invoice);

        } catch (\Exception $e) {
            // Rollback (Batalkan semua) jika terjadi error (misal stok kurang)
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'paddock', 'mekanik', 'detail.jasa', 'detail.sparepart'])->findOrFail($id);
        $spareparts = \App\Models\Sparepart::where('stok', '>', 0)->get();
        
        return view('transaksi.show', compact('transaksi', 'spareparts'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::with(['detail.jasa', 'detail.sparepart'])->findOrFail($id);

        if ($request->has('status_transaksi') && $request->status_transaksi === 'completed') {

            \Illuminate\Support\Facades\DB::beginTransaction();
            try {

                // === FASE 2A: Update Harga Final Jasa Custom ===
                $total_komisi_tambahan = 0;
                if ($request->filled('custom_harga')) {
                    foreach ($request->custom_harga as $detailData) {
                        $detail = \App\Models\DetailTransaksi::findOrFail($detailData['detail_id']);
                        $hargaFinal = $detailData['harga'];
                        $subtotalFinal = $hargaFinal * $detail->kuantitas;

                        $detail->update([
                            'harga_satuan' => $hargaFinal,
                            'subtotal' => $subtotalFinal,
                        ]);

                        // Hitung tambahan komisi dari harga custom
                        if ($detail->jasa) {
                            $komisi = ($detail->jasa->persentase_komisi / 100) * $subtotalFinal;
                            $total_komisi_tambahan += $komisi;
                        }
                    }
                }

                // === FASE 2B: Tambah Sparepart Baru (Opsional) ===
                if ($request->filled('tambah_sparepart')) {
                    foreach ($request->tambah_sparepart as $spart) {
                        if (empty($spart['id'])) continue;

                        $sparepart = \App\Models\Sparepart::findOrFail($spart['id']);
                        $qty = (int)$spart['qty'];

                        if ($sparepart->stok < $qty) {
                            throw new \Exception('Stok sparepart "' . $sparepart->nama_part . '" tidak mencukupi! Tersisa: ' . $sparepart->stok);
                        }

                        $subtotalSpart = $sparepart->harga_jual * $qty;

                        \App\Models\DetailTransaksi::create([
                            'transaksi_id' => $transaksi->id,
                            'item_type' => 'sparepart',
                            'jasa_id' => null,
                            'sparepart_id' => $sparepart->id,
                            'harga_satuan' => $sparepart->harga_jual,
                            'kuantitas' => $qty,
                            'subtotal' => $subtotalSpart,
                        ]);

                        // Kurangi stok
                        $sparepart->decrement('stok', $qty);
                    }
                }

                // === Hitung Ulang Total Keseluruhan ===
                $transaksi->load('detail'); // Reload relasi setelah update
                $totalBaru = $transaksi->detail->sum('subtotal');
                $komisiLama = $transaksi->total_komisi_mekanik;

                // Update status, total, dan komisi
                $transaksi->update([
                    'status_transaksi' => 'completed',
                    'total_bayar' => $totalBaru,
                    'total_komisi_mekanik' => $komisiLama + $total_komisi_tambahan,
                ]);

                // Bebaskan Paddock
                if ($transaksi->paddock_id) {
                    \App\Models\Paddock::where('id', $transaksi->paddock_id)->update(['status' => 'idle']);
                }

                // Bebaskan Mekanik
                if ($transaksi->mekanik_id) {
                    \App\Models\Mekanik::where('id', $transaksi->mekanik_id)->update(['status_kerja' => 'idle']);
                }

                \Illuminate\Support\Facades\DB::commit();

                return redirect()->route('transaksi.show', $id)
                    ->with('success', '✅ Servis selesai! Total tagihan: Rp ' . number_format($totalBaru, 0, ',', '.') . '. Mekanik & Paddock telah dibebaskan.');

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\DB::rollBack();
                return back()->withErrors(['error' => $e->getMessage()]);
            }
        }

        return back();
    }
}
