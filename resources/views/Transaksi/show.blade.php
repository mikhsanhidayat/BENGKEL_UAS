@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>DETAIL TRANSAKSI</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <div class="row clearfix">
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header {{ $transaksi->status_transaksi == 'completed' ? 'bg-green' : 'bg-amber' }}">
                        <h2>Status Transaksi</h2>
                    </div>
                    <div class="body text-center">
                        <br>
                        @if($transaksi->status_transaksi == 'in_progress')
                            <span class="label bg-amber" style="font-size: 16px; padding: 10px 20px;">🔧 SEDANG DIKERJAKAN</span>
                        @elseif($transaksi->status_transaksi == 'completed')
                            <span class="label bg-green" style="font-size: 16px; padding: 10px 20px;">✅ SELESAI</span>
                        @else
                            <span class="label bg-orange" style="font-size: 16px; padding: 10px 20px;">⏳ MENUNGGU</span>
                        @endif
                        <br><br>

                        @if($transaksi->status_transaksi !== 'completed')
                            <button type="button" class="btn btn-block bg-green waves-effect" data-toggle="modal" data-target="#modalSelesai">
                                <i class="material-icons" style="vertical-align: middle;">check_circle</i>
                                TANDAI SERVIS SELESAI
                            </button>
                            <br>
                        @endif

                        <a href="{{ route('transaksi.index') }}" class="btn btn-block btn-default waves-effect">
                            <i class="material-icons" style="vertical-align: middle;">arrow_back</i>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
                @if($transaksi->tipe_transaksi === 'servis')
                <div class="card">
                    <div class="header bg-orange">
                        <h2>Mekanik & Paddock</h2>
                    </div>
                    <div class="body">
                        <table class="table table-condensed">
                            <tr>
                                <td><strong>Mekanik</strong></td>
                                <td>{{ $transaksi->mekanik ? $transaksi->mekanik->nama_mekanik : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Paddock</strong></td>
                                <td>{{ $transaksi->paddock ? $transaksi->paddock->nomor_paddock : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Keluhan</strong></td>
                                <td>{{ $transaksi->keluhan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Komisi Mekanik</strong></td>
                                <td><strong class="col-green">Rp {{ number_format($transaksi->total_komisi_mekanik, 0, ',', '.') }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
                @endif

            </div>
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>NOTA TAGIHAN <small>{{ $transaksi->no_invoice }}</small></h2>
                    </div>
                    <div class="body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-condensed">
                                    <tr>
                                        <td><strong>No. Invoice</strong></td>
                                        <td>{{ $transaksi->no_invoice }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal</strong></td>
                                        <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tipe</strong></td>
                                        <td>
                                            @if($transaksi->tipe_transaksi == 'servis')
                                                <span class="label bg-blue">Servis Bengkel</span>
                                            @else
                                                <span class="label bg-teal">Penjualan Langsung</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-condensed">
                                    <tr>
                                        <td><strong>Pelanggan</strong></td>
                                        <td>{{ $transaksi->pelanggan ? $transaksi->pelanggan->nama_pelanggan : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Plat Nomor</strong></td>
                                        <td>{{ $transaksi->pelanggan ? $transaksi->pelanggan->plat_nomor : '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <h4><strong>Rincian Item</strong></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis</th>
                                        <th>Nama Item</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-right">Harga Satuan</th>
                                        <th class="text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksi->detail as $index => $d)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($d->item_type == 'jasa')
                                                <span class="label bg-blue-grey">Jasa</span>
                                            @else
                                                <span class="label bg-teal">Sparepart</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($d->item_type == 'jasa')
                                                {{ $d->jasa ? $d->jasa->nama_jasa : '(Jasa Dihapus)' }}
                                                @if($d->harga_satuan == 0)
                                                    <small class="text-warning"> *(Harga Belum Ditentukan)</small>
                                                @endif
                                            @else
                                                {{ $d->sparepart ? $d->sparepart->nama_part : '(Part Dihapus)' }}
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $d->kuantitas }}</td>
                                        <td class="text-right">
                                            @if($d->harga_satuan == 0 && $d->item_type == 'jasa')
                                                <span class="text-warning">-</span>
                                            @else
                                                Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if($d->subtotal == 0 && $d->item_type == 'jasa')
                                                <span class="text-warning">-</span>
                                            @else
                                                Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-right"><strong>TOTAL BAYAR :</strong></td>
                                        <td class="text-right">
                                            <strong style="font-size: 18px; color: #E53935;">
                                                @if($transaksi->total_bayar == 0 && $transaksi->status_transaksi !== 'completed')
                                                    <span class="text-warning">Menunggu Penyelesaian...</span>
                                                @else
                                                    Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                                                @endif
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($transaksi->status_transaksi !== 'completed')
    <div class="modal fade" id="modalSelesai" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-green">
                    <h4 class="modal-title" style="color:white;">
                        <i class="material-icons" style="vertical-align:middle;">check_circle</i>
                        Finalisasi & Selesaikan Servis
                    </h4>
                </div>
                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status_transaksi" value="completed">

                    <div class="modal-body">
                        @php
                            $adaCustom = $transaksi->detail->where('item_type', 'jasa')->where('harga_satuan', 0)->count() > 0;
                        @endphp

                        @if($adaCustom)
                        <h5><strong>1. Harga Final Jasa Custom</strong></h5>
                        <p class="text-muted"><small>Isi harga final sesuai tingkat kerusakan yang dikerjakan mekanik.</small></p>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama Jasa</th>
                                    <th>Harga Final (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi->detail as $d)
                                    @if($d->item_type === 'jasa' && $d->harga_satuan == 0)
                                    <tr>
                                        <td>{{ $d->jasa ? $d->jasa->nama_jasa : '-' }}</td>
                                        <td>
                                            <input type="hidden" name="custom_harga[{{ $d->id }}][detail_id]" value="{{ $d->id }}">
                                            <input type="number" name="custom_harga[{{ $d->id }}][harga]" class="form-control" placeholder="Masukkan harga (Rp)" min="0" required>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                        <hr>
                        @endif
                        <h5><strong>{{ $adaCustom ? '2' : '1' }}. Tambah Sparepart (Opsional)</strong></h5>
                        <p class="text-muted"><small>Jika ada sparepart yang terpakai saat servis, tambahkan di sini. Kosongkan jika tidak ada.</small></p>

                        <div id="sparepartRows"></div>

                        <button type="button" class="btn btn-sm bg-teal waves-effect" id="btnTambahSpart">
                            <i class="material-icons" style="vertical-align:middle; font-size:16px;">add</i> Tambah Sparepart
                        </button>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn bg-green waves-effect">
                            <i class="material-icons" style="vertical-align:middle;">check</i> KONFIRMASI & SELESAIKAN
                        </button>
                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        const allSpareparts = @json($spareparts);
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let sIdx = 0;
            document.getElementById('btnTambahSpart').addEventListener('click', function() {
                sIdx++;
                let opts = '<option value="">-- Pilih Sparepart --</option>';
                allSpareparts.forEach(s => {
                    opts += `<option value="${s.id}" data-harga="${s.harga_jual}">[${s.kode_part}] ${s.nama_part} (Stok: ${s.stok})</option>`;
                });
                const row = document.createElement('div');
                row.className = 'row clearfix';
                row.style.marginBottom = '8px';
                row.innerHTML = `
                    <div class="col-md-7">
                        <select class="spart-select" name="tambah_sparepart[${sIdx}][id]" style="width:100%; padding:5px; border:1px solid #ccc; height:34px; background:white; border-radius:0;">${opts}</select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="tambah_sparepart[${sIdx}][qty]" class="form-control" placeholder="Qty" value="1" min="1">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-xs waves-effect hapus-spart" style="margin-top:5px;"><i class="material-icons">delete</i></button>
                    </div>
                `;
                document.getElementById('sparepartRows').appendChild(row);

                row.querySelector('.hapus-spart').addEventListener('click', function() {
                    row.remove();
                });
            });
        });
    </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
                    if (typeof $ !== 'undefined') $(alert).fadeOut('slow');
                });
            }, 4000);
        });
    </script>
</section>
@endsection
