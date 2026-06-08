@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>MASTER DATA MEKANIK</h2>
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
                Terdapat kesalahan dalam input data.
            </div>
        @endif

        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            DAFTAR MEKANIK
                        </h2>
                        <ul class="header-dropdown m-r--5">
                            <li>
                                <button type="button" class="btn bg-pink waves-effect" data-toggle="modal" data-target="#addMekanikModal">
                                    <i class="material-icons">add</i>
                                    <span>TAMBAH MEKANIK</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="body">
                        <form method="GET" action="{{ route('mekanik.index') }}" class="row" style="margin-bottom: 15px;">
                            <div class="col-md-6 col-sm-8 col-xs-12">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari nama mekanik..." value="{{ $search ?? '' }}">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default waves-effect" type="submit"><i class="material-icons" style="line-height:1.5">search</i></button>
                                        @if($search)
                                            <a href="{{ route('mekanik.index') }}" class="btn btn-danger waves-effect" title="Reset"><i class="material-icons" style="line-height:1.5">close</i></a>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @if($search)
                                <div class="col-md-6 col-sm-4 col-xs-12" style="padding-top:8px;">
                                    <small class="text-muted">Menampilkan hasil untuk: <strong>"{{ $search }}"</strong> ({{ $mekaniks->count() }} data)</small>
                                </div>
                            @endif
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Mekanik</th>
                                        <th>Status Kehadiran</th>
                                        <th>Status Kerja</th>
                                        <th>Total Komisi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mekaniks as $index => $m)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $m->nama_mekanik }}</td>
                                        <td>
                                            @if($m->status_hadir == 'hadir')
                                                <span class="label bg-green">Hadir</span>
                                            @else
                                                <span class="label bg-red">Absen</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($m->status_kerja == 'idle')
                                                <span class="label bg-blue">Nganggur (Idle)</span>
                                            @else
                                                <span class="label bg-orange">Sibuk (Busy)</span>
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($m->total_komisi, 0, ',', '.') }}</td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-xs waves-effect" data-toggle="modal" data-target="#editMekanikModal{{ $m->id }}">
                                                <i class="material-icons">edit</i>
                                            </button>
                                            <form action="{{ route('mekanik.destroy', $m->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus mekanik ini?');">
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
    @foreach($mekaniks as $m)
    <div class="modal fade" id="editMekanikModal{{ $m->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Data Mekanik</h4>
                </div>
                <form action="{{ route('mekanik.update', $m->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <label for="nama_mekanik">Nama Mekanik</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_mekanik" class="form-control" value="{{ $m->nama_mekanik }}" required>
                            </div>
                        </div>

                        <label for="status_hadir">Status Kehadiran</label>
                        <div class="form-group">
                            <select name="status_hadir" required style="width: 100%; padding: 6px 12px; border: 1px solid #ccc; height: 34px; background-color: white; border-bottom: 1px solid #ddd; outline: none; box-shadow: none; border-radius: 0;">
                                <option value="hadir" {{ $m->status_hadir == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="absen" {{ $m->status_hadir == 'absen' ? 'selected' : '' }}>Absen</option>
                            </select>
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
    <div class="modal fade" id="addMekanikModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Mekanik Baru</h4>
                </div>
                <form action="{{ route('mekanik.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label for="nama_mekanik">Nama Mekanik</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama_mekanik" class="form-control" placeholder="Masukkan nama lengkap mekanik" required>
                            </div>
                        </div>

                        <label for="status_hadir">Status Kehadiran</label>
                        <div class="form-group">
                            <select name="status_hadir" required style="width: 100%; padding: 6px 12px; border: 1px solid #ccc; height: 34px; background-color: white; border-bottom: 1px solid #ddd; outline: none; box-shadow: none; border-radius: 0;">
                                <option value="hadir">Hadir</option>
                                <option value="absen">Absen</option>
                            </select>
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
                // Sembunyikan alert otomatis
                var alerts = document.querySelectorAll('.alert-dismissible');
                alerts.forEach(function(alert) {
                    if (typeof $ !== 'undefined') {
                        $(alert).fadeOut('slow');
                    }
                });

                // Hancurkan selectpicker bawaan AdminBSB agar tidak dobel
                if (typeof $ !== 'undefined' && $.fn.selectpicker) {
                    $('select[name="status_hadir"]').selectpicker('destroy');
                    $('select[name="status_hadir"]').css('display', 'block');
                }
            }, 500); // Setengah detik setelah modal dan script lain ter-load
        });
    </script>
</section>
@endsection
