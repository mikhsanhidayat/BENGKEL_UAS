@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>MASTER DATA PADDOCK</h2>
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
                            DAFTAR PADDOCK
                        </h2>
                        <ul class="header-dropdown m-r--5">
                            <li>
                                <button type="button" class="btn bg-pink waves-effect" data-toggle="modal" data-target="#addPaddockModal">
                                    <i class="material-icons">add</i>
                                    <span>TAMBAH PADDOCK</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <form method="GET" action="{{ route('paddock.index') }}" class="row" style="margin-bottom: 15px;">
                            <div class="col-md-6 col-sm-8 col-xs-12">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari nama / nomor paddock..." value="{{ $search ?? '' }}">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default waves-effect" type="submit"><i class="material-icons" style="line-height:1.5">search</i></button>
                                        @if($search)
                                            <a href="{{ route('paddock.index') }}" class="btn btn-danger waves-effect" title="Reset"><i class="material-icons" style="line-height:1.5">close</i></a>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @if($search)
                                <div class="col-md-6 col-sm-4 col-xs-12" style="padding-top:8px;">
                                    <small class="text-muted">Menampilkan hasil untuk: <strong>"{{ $search }}"</strong> ({{ $paddocks->count() }} data)</small>
                                </div>
                            @endif
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama / Nomor Paddock</th>
                                        <th>Status Paddock</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paddocks as $index => $p)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $p->nomor_paddock }}</td>
                                        <td>
                                            @if($p->status == 'idle')
                                                <span class="label bg-blue">Tersedia (Idle)</span>
                                            @else
                                                <span class="label bg-orange">Sedang Digunakan (Busy)</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-xs waves-effect" data-toggle="modal" data-target="#editPaddockModal{{ $p->id }}">
                                                <i class="material-icons">edit</i>
                                            </button>
                                            <form action="{{ route('paddock.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus paddock ini?');">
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
    @foreach($paddocks as $p)
    <div class="modal fade" id="editPaddockModal{{ $p->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Data Paddock</h4>
                </div>
                <form action="{{ route('paddock.update', $p->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <label for="nomor_paddock">Nama / Nomor Paddock</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nomor_paddock" class="form-control" value="{{ $p->nomor_paddock }}" required>
                            </div>
                        </div>
                        <small class="text-muted">*Status paddock tidak bisa diedit manual karena diatur otomatis oleh sistem saat ada transaksi masuk/selesai.</small>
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
    <div class="modal fade" id="addPaddockModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Paddock Baru</h4>
                </div>
                <form action="{{ route('paddock.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label for="nomor_paddock">Nama / Nomor Paddock</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nomor_paddock" class="form-control" placeholder="Contoh: Paddock 01" required>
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
