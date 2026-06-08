@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>LAPORAN KOMISI MEKANIK</h2>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>FILTER LAPORAN</h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('laporan.komisi') }}" method="GET">
                            <div class="row clearfix">
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <label for="start_date">Tanggal Mulai</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <label for="end_date">Tanggal Akhir</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12">
                                    <label for="mekanik_id">Pilih Mekanik</label>
                                    <div class="form-group">
                                        <select name="mekanik_id" id="mekanik_id" style="width: 100%; padding: 6px 12px; border: 1px solid #ccc; height: 34px; background-color: white; border-bottom: 1px solid #ddd; outline: none; box-shadow: none; border-radius: 0;">
                                            <option value="">-- Semua Mekanik --</option>
                                            @foreach($mekaniks as $mek)
                                                <option value="{{ $mek->id }}" {{ $mekanikId == $mek->id ? 'selected' : '' }}>
                                                    {{ $mek->nama_mekanik }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-top: 25px;">
                                    <button type="submit" class="btn btn-primary waves-effect">
                                        <i class="material-icons" style="vertical-align:middle; font-size:18px;">filter_list</i> FILTER
                                    </button>
                                    <a href="{{ route('laporan.komisi') }}" class="btn btn-default waves-effect">
                                        RESET
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="info-box bg-blue hover-expand-effect">
                    <div class="icon"><i class="material-icons">build</i></div>
                    <div class="content">
                        <div class="text">TOTAL SERVIS</div>
                        <div class="number">{{ $transaksis->count() }} Kali</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="info-box bg-cyan hover-expand-effect">
                    <div class="icon"><i class="material-icons">monetization_on</i></div>
                    <div class="content">
                        <div class="text">TOTAL BIAYA JASA</div>
                        <div class="number" style="font-size: 16px;">Rp {{ number_format($totalJasa, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="info-box bg-green hover-expand-effect">
                    <div class="icon"><i class="material-icons">payment</i></div>
                    <div class="content">
                        <div class="text">TOTAL KOMISI MEKANIK</div>
                        <div class="number" style="font-size: 16px;">Rp {{ number_format($totalKomisi, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            RINCIAN KOMISI MEKANIK
                            <small>Periode: {{ $startDate->format('d/m/Y') }} s/d {{ $endDate->format('d/m/Y') }}</small>
                        </h2>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal Selesai</th>
                                        <th>No. Invoice</th>
                                        <th>Mekanik</th>
                                        <th>Pelanggan (Plat)</th>
                                        <th>Rincian Jasa</th>
                                        <th class="text-right">Total Jasa (Rp)</th>
                                        <th class="text-right">Komisi Diterima (Rp)</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksis as $index => $t)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $t->updated_at->format('d/m/Y H:i') }}</td>
                                        <td><strong>{{ $t->no_invoice }}</strong></td>
                                        <td><span class="label bg-blue-grey">{{ $t->mekanik ? $t->mekanik->nama_mekanik : '-' }}</span></td>
                                        <td>
                                            {{ $t->pelanggan ? $t->pelanggan->nama_pelanggan : '-' }}<br>
                                            <small class="text-muted">{{ $t->pelanggan ? $t->pelanggan->plat_nomor : '' }}</small>
                                        </td>
                                        <td>
                                            <ul style="padding-left: 15px; margin: 0;">
                                                @foreach($t->detail->where('item_type', 'jasa') as $d)
                                                    <li>
                                                        {{ $d->jasa ? $d->jasa->nama_jasa : 'Jasa' }} 
                                                        (Rp {{ number_format($d->harga_satuan, 0, ',', '.') }})
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="text-right">Rp {{ number_format($t->total_jasa, 0, ',', '.') }}</td>
                                        <td class="text-right"><strong class="col-green">Rp {{ number_format($t->total_komisi_mekanik, 0, ',', '.') }}</strong></td>
                                        <td class="text-center">
                                            <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-xs btn-default waves-effect" title="Lihat Nota">
                                                <i class="material-icons">receipt</i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">
                                            <br>Tidak ada transaksi servis selesai pada periode ini.<br><br>
                                        </td>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mematikan paksa plugin selectpicker bawaan AdminBSB yang membandel
            setTimeout(function() {
                if (typeof $ !== 'undefined' && $.fn.selectpicker) {
                    $('#mekanik_id').selectpicker('destroy');
                    $('#mekanik_id').css('display', 'block');
                }
            }, 500);
        });
    </script>
</section>
@endsection
