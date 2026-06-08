@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>MASTER DATA JASA SERVIS</h2>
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
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            DAFTAR PAKET JASA
                        </h2>
                        <ul class="header-dropdown m-r--5">
                            <li>
                                <button type="button" class="btn bg-pink waves-effect" data-toggle="modal" data-target="#addJasaModal">
                                    <i class="material-icons">add</i>
                                    <span>TAMBAH JASA</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <form method="GET" action="{{ route('jasa.index') }}" class="row" style="margin-bottom: 15px;">
                            <div class="col-md-6 col-sm-8 col-xs-12">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari nama jasa / paket..." value="{{ $search ?? '' }}">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default waves-effect" type="submit"><i class="material-icons" style="line-height:1.5">search</i></button>
                                        @if($search)
                                            <a href="{{ route('jasa.index') }}" class="btn btn-danger waves-effect" title="Reset"><i class="material-icons" style="line-height:1.5">close</i></a>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @if($search)
                                <div class="col-md-6 col-sm-4 col-xs-12" style="padding-top:8px;">
                                    <small class="text-muted">Menampilkan hasil untuk: <strong>"{{ $search }}"</strong> ({{ $jasas->count() }} data)</small>
                                </div>
                            @endif
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Jasa / Paket</th>
                                        <th>Harga (Rp)</th>
                                        <th>Komisi Mekanik (%)</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jasas as $index => $j)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $j->nama_jasa }}</td>
                                        <td>
                                            @if($j->harga == 0)
                                                <span class="label bg-blue">Harga Kustom (Dinamis)</span>
                                            @else
                                                Rp {{ number_format($j->harga, 0, ',', '.') }}
                                            @endif
                                        </td>
                                        <td>{{ $j->persentase_komisi }} %</td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-xs waves-effect" data-toggle="modal" data-target="#editJasaModal{{ $j->id }}">
                                                <i class="material-icons">edit</i>
                                            </button>
                                            <form action="{{ route('jasa.destroy', $j->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus jasa ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-xs waves-effect">
                                                    <i class="material-icons">delete</i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @foreach($jasas as $j)
    <div class="modal fade" id="editJasaModal{{ $j->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Data Jasa</h4>
                </div>
                <form action="{{ route('jasa.update', $j->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <label for="nama_jasa">Nama Jasa / Paket</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_jasa" class="form-control" value="{{ $j->nama_jasa }}" required>
                            </div>
                        </div>

                        <label for="harga">Harga Paket (Rp)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="harga" class="form-control" value="{{ $j->harga }}" min="0" required>
                            </div>
                            <small class="text-muted">*Isi dengan 0 jika ini adalah Jasa Kustom (harga bisa diinput saat bayar).</small>
                        </div>

                        <label for="persentase_komisi">Persentase Komisi Mekanik (%)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="persentase_komisi" class="form-control" value="{{ $j->persentase_komisi }}" min="0" max="100" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-link waves-effect">SIMPAN PERUBAHAN</button>
                        <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
    <div class="modal fade" id="addJasaModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Paket Jasa Baru</h4>
                </div>
                <form action="{{ route('jasa.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label for="nama_jasa">Nama Jasa / Paket</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_jasa" class="form-control" placeholder="Contoh: Servis Ringan Matic" required>
                            </div>
                        </div>

                        <label for="harga">Harga Paket (Rp)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="harga" class="form-control" placeholder="Contoh: 45000" min="0" required>
                            </div>
                            <small class="text-muted">*Isi dengan 0 jika ini adalah Jasa Kustom (harga dinamis).</small>
                        </div>

                        <label for="persentase_komisi">Persentase Komisi Mekanik (%)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="persentase_komisi" class="form-control" placeholder="Contoh: 20" min="0" max="100" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-link waves-effect">SIMPAN DATA</button>
                        <button type="button" class="btn btn-link waves-effect" data-dismiss="modal">TUTUP</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert-dismissible');
                alerts.forEach(function(alert) {
                    if (typeof $ !== 'undefined') {
                        $(alert).fadeOut('slow');
                    }
                });
            }, 3000);
        });
    </script>
</section>
@endsection
