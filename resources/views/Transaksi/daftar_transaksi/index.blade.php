@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>DAFTAR ANTREAN & TRANSAKSI</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ session('success') }}
            </div>
        @endif

        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            MONITORING SERVIS & PENJUALAN
                        </h2>
                        <ul class="header-dropdown m-r--5">
                            <li>
                                <a href="{{ route('transaksi.create') }}" class="btn bg-pink waves-effect">
                                    <i class="material-icons">add_shopping_cart</i>
                                    <span>BUAT TRANSAKSI BARU (KASIR)</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No. Invoice</th>
                                        <th>Tipe Transaksi</th>
                                        <th>Status</th>
                                        <th>Mekanik & Paddock</th>
                                        <th>Total Bayar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksis as $t)
                                    <tr>
                                        <td><strong>{{ $t->no_invoice }}</strong></td>
                                        <td>
                                            @if($t->tipe_transaksi == 'penjualan_langsung')
                                                <span class="label bg-teal">Jalur Cepat (Sparepart)</span>
                                            @else
                                                <span class="label bg-blue">Servis (Antrean)</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($t->status_transaksi == 'pending')
                                                <span class="label bg-orange">Menunggu (Pending)</span>
                                            @elseif($t->status_transaksi == 'in_progress')
                                                <span class="label bg-amber">Sedang Dikerjakan</span>
                                            @else
                                                <span class="label bg-green">Selesai (Completed)</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($t->tipe_transaksi == 'servis')
                                                <small>
                                                    <b>Mekanik:</b> {{ $t->mekanik ? $t->mekanik->nama_mekanik : '-' }}<br>
                                                    <b>Paddock:</b> {{ $t->paddock ? $t->paddock->nomor_paddock : '-' }}
                                                </small>
                                            @else
                                                <span class="text-muted"><i>Tidak Butuh Paddock/Mekanik</i></span>
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-info btn-xs waves-effect" title="Lihat Detail Nota">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data transaksi.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
