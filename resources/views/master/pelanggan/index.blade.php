@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>MASTER DATA PELANGGAN</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            DAFTAR PELANGGAN
                        </h2>
                        <ul class="header-dropdown m-r--5">
                            <li>
                                <button type="button" class="btn bg-pink waves-effect" data-toggle="modal" data-target="#addPelangganModal">
                                    <i class="material-icons">add</i>
                                    <span>TAMBAH PELANGGAN</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <form method="GET" action="{{ route('pelanggan.index') }}" class="row" style="margin-bottom: 15px;">
                            <div class="col-md-6 col-sm-8 col-xs-12">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari nama pelanggan atau plat nomor..." value="{{ $search ?? '' }}">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default waves-effect" type="submit"><i class="material-icons" style="line-height:1.5">search</i></button>
                                        @if($search)
                                            <a href="{{ route('pelanggan.index') }}" class="btn btn-danger waves-effect" title="Reset"><i class="material-icons" style="line-height:1.5">close</i></a>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @if($search)
                                <div class="col-md-6 col-sm-4 col-xs-12" style="padding-top:8px;">
                                    <small class="text-muted">Menampilkan hasil untuk: <strong>"{{ $search }}"</strong> ({{ $pelanggans->count() }} data)</small>
                                </div>
                            @endif
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Plat Nomor</th>
                                        <th>Nama Pelanggan</th>
                                        <th>No. HP</th>
                                        <th>Merk Motor</th>
                                        <th>Tipe Motor</th>
                                        <th class="text-center">Jumlah Servis</th>
                                        <th class="text-right">Total Belanja</th>
                                        <th class="text-center" style="width: 150px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pelanggans as $index => $p)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $p->plat_nomor }}</strong></td>
                                        <td>{{ $p->nama_pelanggan }}</td>
                                        <td>{{ $p->no_hp ?? '-' }}</td>
                                        <td>{{ $p->merk_motor ?? '-' }}</td>
                                        <td>{{ $p->kategori_motor ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="label bg-blue">{{ $p->transaksis_count }}x</span>
                                        </td>
                                        <td class="text-right">Rp {{ number_format($p->total_belanja, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('pelanggan.show', $p->id) }}" class="btn btn-info btn-xs waves-effect" title="Lihat Riwayat Servis">
                                                <i class="material-icons">history</i>
                                            </a>
                                            <button type="button" class="btn btn-warning btn-xs waves-effect" data-toggle="modal" data-target="#editPelangganModal{{ $p->id }}" title="Edit">
                                                <i class="material-icons">edit</i>
                                            </button>
                                            <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-xs waves-effect" title="Hapus" {{ $p->transaksis_count > 0 ? 'disabled' : '' }}>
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
    <div class="modal fade" id="addPelangganModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-pink">
                    <h4 class="modal-title" style="color: white;">Tambah Pelanggan Baru</h4>
                </div>
                <form action="{{ route('pelanggan.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label for="plat_nomor">Plat Nomor Kendaraan</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: B 1234 ABC" required style="text-transform: uppercase;">
                            </div>
                        </div>

                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>

                        <label for="no_hp">No. HP (Opsional)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789">
                            </div>
                        </div>

                        <label for="merk_motor">Merk Motor (Opsional)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="merk_motor" class="form-control" placeholder="Contoh: Honda / Yamaha">
                            </div>
                        </div>

                        <label for="kategori_motor">Tipe/Kategori Motor (Opsional)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kategori_motor" class="form-control" placeholder="Contoh: Vario 150 / NMAX">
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
    @foreach($pelanggans as $p)
    <div class="modal fade" id="editPelangganModal{{ $p->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-orange">
                    <h4 class="modal-title" style="color: white;">Edit Data Pelanggan</h4>
                </div>
                <form action="{{ route('pelanggan.update', $p->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <label for="plat_nomor">Plat Nomor Kendaraan</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="plat_nomor" class="form-control" value="{{ $p->plat_nomor }}" required style="text-transform: uppercase;">
                            </div>
                        </div>

                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_pelanggan" class="form-control" value="{{ $p->nama_pelanggan }}" required>
                            </div>
                        </div>

                        <label for="no_hp">No. HP (Opsional)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="no_hp" class="form-control" value="{{ $p->no_hp }}">
                            </div>
                        </div>

                        <label for="merk_motor">Merk Motor (Opsional)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="merk_motor" class="form-control" value="{{ $p->merk_motor }}">
                            </div>
                        </div>

                        <label for="kategori_motor">Tipe/Kategori Motor (Opsional)</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="kategori_motor" class="form-control" value="{{ $p->kategori_motor }}">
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
