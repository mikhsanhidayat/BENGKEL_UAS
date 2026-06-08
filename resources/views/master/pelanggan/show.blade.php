@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>RIWAYAT TRANSAKSI & SERVIS PELANGGAN</h2>
        </div>

        <div class="row clearfix">
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header bg-blue-grey">
                        <h2>PROFIL PELANGGAN</h2>
                    </div>
                    <div class="body">
                        <table class="table table-condensed">
                            <tr>
                                <td><strong>Plat Nomor</strong></td>
                                <td><span class="label bg-blue" style="font-size: 14px;">{{ $pelanggan->plat_nomor }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Nama</strong></td>
                                <td>{{ $pelanggan->nama_pelanggan }}</td>
                            </tr>
                            <tr>
                                <td><strong>No. HP</strong></td>
                                <td>{{ $pelanggan->no_hp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Merk Motor</strong></td>
                                <td>{{ $pelanggan->merk_motor ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tipe Motor</strong></td>
                                <td>{{ $pelanggan->kategori_motor ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Terdaftar Sejak</strong></td>
                                <td>{{ $pelanggan->created_at->format('d F Y') }}</td>
                            </tr>
                        </table>
                        
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-default btn-block waves-effect">
                            <i class="material-icons" style="vertical-align: middle;">arrow_back</i>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>RIWAYAT TRANSAKSI</h2>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No. Invoice</th>
                                        <th>Tanggal</th>
                                        <th>Tipe</th>
                                        <th>Status</th>
                                        <th class="text-right">Total Belanja</th>
                                        <th class="text-center">Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksis as $index => $t)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $t->no_invoice }}</strong></td>
                                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($t->tipe_transaksi == 'servis')
                                                <span class="label bg-blue">Servis</span>
                                            @else
                                                <span class="label bg-teal">Penjualan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($t->status_transaksi == 'completed')
                                                <span class="label bg-green">Selesai</span>
                                            @elseif($t->status_transaksi == 'in_progress')
                                                <span class="label bg-amber">Dikerjakan</span>
                                            @else
                                                <span class="label bg-orange">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-right">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-info btn-xs waves-effect" title="Lihat Detail Transaksi">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            <br>Belum ada riwayat transaksi untuk pelanggan ini.<br><br>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @if($transaksis->count() > 0)
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-right"><strong>TOTAL KESELURUHAN BELANJA :</strong></td>
                                        <td class="text-right">
                                            <strong style="color: #E53935; font-size: 15px;">
                                                Rp {{ number_format($transaksis->sum('total_bayar'), 0, ',', '.') }}
                                            </strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
