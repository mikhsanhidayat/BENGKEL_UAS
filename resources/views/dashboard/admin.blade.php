@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12 col-xs-12">
                    <h2>Dashboard Bengkel 🔧</h2>
                    <small>Selamat datang, <strong>{{ Auth::user()->name }}</strong>! Berikut ringkasan operasional hari ini.</small>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12 col-xs-12">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary waves-effect float-right">
                        <i class="material-icons">add_shopping_cart</i>
                        <span>BUAT TRANSAKSI BARU</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <a href="{{ route('transaksi.index') }}" style="text-decoration:none;">
                    <div class="info-box bg-pink hover-expand-effect">
                        <div class="icon"><i class="material-icons">build</i></div>
                        <div class="content">
                            <div class="text">ANTREAN AKTIF</div>
                            <div class="number">{{ $antreanAktif }}</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <a href="{{ route('transaksi.index') }}" style="text-decoration:none;">
                    <div class="info-box bg-cyan hover-expand-effect">
                        <div class="icon"><i class="material-icons">check_circle</i></div>
                        <div class="content">
                            <div class="text">SELESAI HARI INI</div>
                            <div class="number">{{ $selesaiHariIni }}</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-light-green hover-expand-effect">
                    <div class="icon"><i class="material-icons">people</i></div>
                    <div class="content">
                        <div class="text">PELANGGAN BARU</div>
                        <div class="number">{{ $pelangganBaru }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="info-box bg-orange hover-expand-effect">
                    <div class="icon"><i class="material-icons">attach_money</i></div>
                    <div class="content">
                        <div class="text">PENDAPATAN HARI INI</div>
                        <div class="number" style="font-size: 18px;">
                            Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                <div class="card">
                    <div class="header">
                        <h2>ANTREAN SERVIS AKTIF <small>(Urutan FIFO - Yang Pertama Masuk)</small></h2>
                        <ul class="header-dropdown m-r--5">
                            <li>
                                <a href="{{ route('transaksi.index') }}" class="btn btn-xs btn-default waves-effect">
                                    Lihat Semua
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Invoice</th>
                                        <th>Pelanggan</th>
                                        <th>Mekanik</th>
                                        <th>Paddock</th>
                                        <th>Waktu Masuk</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($antreanList as $t)
                                    <tr>
                                        <td><strong>{{ $t->no_invoice }}</strong></td>
                                        <td>
                                            {{ $t->pelanggan ? $t->pelanggan->nama_pelanggan : '-' }}<br>
                                            <small class="text-muted">{{ $t->pelanggan ? $t->pelanggan->plat_nomor : '' }}</small>
                                        </td>
                                        <td>{{ $t->mekanik ? $t->mekanik->nama_mekanik : '-' }}</td>
                                        <td>{{ $t->paddock ? $t->paddock->nomor_paddock : '-' }}</td>
                                        <td>
                                            <small>{{ $t->created_at->format('H:i') }}</small><br>
                                            <small class="text-muted">{{ $t->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-xs btn-info waves-effect">
                                                <i class="material-icons">remove_red_eye</i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            <br>✅ Tidak ada antrean aktif saat ini.<br><br>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">

                <div class="card">
                    <div class="header bg-light-green">
                        <h2>MEKANIK SIAP (IDLE)</h2>
                    </div>
                    <div class="body">
                        @forelse($mekanikIdle as $mek)
                            <div style="padding: 6px 0; border-bottom: 1px solid #eee;">
                                <i class="material-icons" style="vertical-align:middle; color:#4CAF50; font-size:18px;">person</i>
                                {{ $mek->nama_mekanik }}
                                <span class="label bg-green pull-right">Siap</span>
                            </div>
                        @empty
                            <p class="text-muted text-center"><br>Semua mekanik sedang sibuk.<br><br></p>
                        @endforelse
                    </div>
                </div>

                @if($stokMenipis->count() > 0)
                <div class="card">
                    <div class="header bg-red">
                        <h2>⚠️ STOK MENIPIS</h2>
                    </div>
                    <div class="body">
                        @foreach($stokMenipis as $s)
                            <div style="padding: 6px 0; border-bottom: 1px solid #eee;">
                                <i class="material-icons" style="vertical-align:middle; color:#F44336; font-size:18px;">warning</i>
                                {{ $s->nama_part }}
                                <span class="label bg-red pull-right">Sisa: {{ $s->stok }}</span>
                            </div>
                        @endforeach
                        <br>
                        <a href="{{ route('sparepart.index') }}" class="btn btn-block btn-sm btn-danger waves-effect">
                            Kelola Stok Sparepart
                        </a>
                    </div>
                </div>
                @endif

                <div class="card">
                    <div class="header">
                        <h2>AKSI CEPAT</h2>
                    </div>
                    <div class="body">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-block waves-effect" style="margin-bottom:8px;">
                            <i class="material-icons" style="vertical-align:middle; font-size:18px;">add</i> Buat Transaksi Baru
                        </a>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-warning btn-block waves-effect" style="margin-bottom:8px;">
                            <i class="material-icons" style="vertical-align:middle; font-size:18px;">list</i> Daftar Semua Transaksi
                        </a>
                        <a href="{{ route('sparepart.index') }}" class="btn btn-info btn-block waves-effect">
                            <i class="material-icons" style="vertical-align:middle; font-size:18px;">inventory</i> Kelola Sparepart
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection