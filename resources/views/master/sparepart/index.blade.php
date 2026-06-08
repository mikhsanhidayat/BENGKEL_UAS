@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>MASTER DATA SPAREPART</h2>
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
                            DAFTAR SPAREPART
                        </h2>
                        <ul class="header-dropdown m-r--5">
                            <li>
                                <button type="button" class="btn bg-pink waves-effect" data-toggle="modal" data-target="#addSparepartModal">
                                    <i class="material-icons">add</i>
                                    <span>TAMBAH SPAREPART</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <form method="GET" action="{{ route('sparepart.index') }}" class="row" style="margin-bottom: 15px;">
                            <div class="col-md-6 col-sm-8 col-xs-12">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari nama / kode part..." value="{{ $search ?? '' }}">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default waves-effect" type="submit"><i class="material-icons" style="line-height:1.5">search</i></button>
                                        @if($search)
                                            <a href="{{ route('sparepart.index') }}" class="btn btn-danger waves-effect" title="Reset"><i class="material-icons" style="line-height:1.5">close</i></a>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @if($search)
                                <div class="col-md-6 col-sm-4 col-xs-12" style="padding-top:8px;">
                                    <small class="text-muted">Menampilkan hasil untuk: <strong>"{{ $search }}"</strong> ({{ $spareparts->count() }} data)</small>
                                </div>
                            @endif
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Part</th>
                                        <th>Nama Sparepart</th>
                                        <th>Harga Jual (Rp)</th>
                                        <th>Stok Tersedia</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($spareparts as $index => $s)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><span class="label bg-blue-grey">{{ $s->kode_part }}</span></td>
                                        <td>{{ $s->nama_part }}</td>
                                        <td>Rp {{ number_format($s->harga_jual, 0, ',', '.') }}</td>
                                        <td>
                                            @if($s->stok <= 5)
                                                <span class="label bg-red">{{ $s->stok }} (Menipis)</span>
                                            @else
                                                <span class="label bg-green">{{ $s->stok }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-xs waves-effect" data-toggle="modal" data-target="#editSparepartModal{{ $s->id }}">
                                                <i class="material-icons">edit</i>
                                            </button>
                                            <form action="{{ route('sparepart.destroy', $s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus sparepart ini?');">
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
    @foreach($spareparts as $s)
    <div class="modal fade" id="editSparepartModal{{ $s->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Data Sparepart</h4>
                </div>
                <form action="{{ route('sparepart.update', $s->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <label for="kode_part">Kode Part</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kode_part" class="form-control" value="{{ $s->kode_part }}" required>
                            </div>
                        </div>

                        <label for="nama_part">Nama Sparepart</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_part" class="form-control" value="{{ $s->nama_part }}" required>
                            </div>
                        </div>

                        <label for="harga_jual">Harga Jual (Rp)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="harga_jual" class="form-control" value="{{ $s->harga_jual }}" min="0" required>
                            </div>
                        </div>

                        <label for="stok">Stok Tersedia</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="stok" class="form-control" value="{{ $s->stok }}" min="0" required>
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
    <div class="modal fade" id="addSparepartModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Sparepart Baru</h4>
                </div>
                <form action="{{ route('sparepart.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label for="kode_part">Kode Part</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kode_part" class="form-control" placeholder="Contoh: OLI-MPX2" required>
                            </div>
                        </div>

                        <label for="nama_part">Nama Sparepart</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_part" class="form-control" placeholder="Contoh: Oli Mesin MPX 2 800ml" required>
                            </div>
                        </div>

                        <label for="harga_jual">Harga Jual (Rp)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="harga_jual" class="form-control" placeholder="Contoh: 45000" min="0" required>
                            </div>
                        </div>

                        <label for="stok">Stok Awal</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="number" name="stok" class="form-control" placeholder="Contoh: 10" min="0" required>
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
