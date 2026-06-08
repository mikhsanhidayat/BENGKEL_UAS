@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>LAPORAN PENDAPATAN BENGKEL</h2>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header bg-blue-grey">
                        <h2 style="color:white;"><i class="material-icons" style="vertical-align:middle;">filter_list</i> FILTER PERIODE LAPORAN</h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('laporan.pendapatan') }}" method="GET">
                            <div class="row clearfix">
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <label for="start_date">Tanggal Mulai</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="date" id="start_date" name="start_date" class="form-control"
                                                value="{{ $startDate->format('Y-m-d') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <label for="end_date">Tanggal Akhir</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="date" id="end_date" name="end_date" class="form-control"
                                                value="{{ $endDate->format('Y-m-d') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12 col-xs-12" style="margin-top: 25px;">
                                    <button type="submit" class="btn btn-primary waves-effect">
                                        <i class="material-icons" style="vertical-align:middle; font-size:18px;">search</i> TAMPILKAN
                                    </button>
                                    <a href="{{ route('laporan.pendapatan') }}" class="btn btn-default waves-effect">
                                        <i class="material-icons" style="vertical-align:middle; font-size:18px;">refresh</i> RESET
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="info-box bg-green hover-expand-effect">
                    <div class="icon"><i class="material-icons">attach_money</i></div>
                    <div class="content">
                        <div class="text">TOTAL PENDAPATAN</div>
                        <div class="number" style="font-size:15px;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="info-box bg-blue hover-expand-effect">
                    <div class="icon"><i class="material-icons">receipt</i></div>
                    <div class="content">
                        <div class="text">TOTAL TRANSAKSI</div>
                        <div class="number">{{ $totalTransaksi }} Nota</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="info-box bg-orange hover-expand-effect">
                    <div class="icon"><i class="material-icons">build</i></div>
                    <div class="content">
                        <div class="text">TRANSAKSI SERVIS</div>
                        <div class="number">{{ $totalServis }} Kali</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="info-box bg-cyan hover-expand-effect">
                    <div class="icon"><i class="material-icons">shopping_cart</i></div>
                    <div class="content">
                        <div class="text">PENJUALAN LANGSUNG</div>
                        <div class="number">{{ $totalPenjualan }} Kali</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header bg-green">
                        <h2 style="color:white;">
                            <i class="material-icons" style="vertical-align:middle;">show_chart</i>
                            GRAFIK PENDAPATAN PER HARI
                            <small style="color:#ddd;">Periode: {{ $startDate->format('d/m/Y') }} s/d {{ $endDate->format('d/m/Y') }}</small>
                        </h2>
                    </div>
                    <div class="body">
                        @if(count($labelHarian) > 0)
                            <canvas id="chartHarian" height="80"></canvas>
                        @else
                            <div class="text-center text-muted" style="padding: 40px 0;">
                                <i class="material-icons" style="font-size:48px; color:#ccc;">bar_chart</i>
                                <p>Tidak ada data transaksi pada periode ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header bg-blue">
                        <h2 style="color:white;">
                            <i class="material-icons" style="vertical-align:middle;">date_range</i>
                            PENDAPATAN PER MINGGU <small style="color:#ddd;">(90 hari terakhir)</small>
                        </h2>
                    </div>
                    <div class="body">
                        @if(count($labelMingguan) > 0)
                            <canvas id="chartMingguan" height="180"></canvas>
                        @else
                            <div class="text-center text-muted" style="padding: 30px 0;">
                                <p>Belum ada data mingguan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header bg-orange">
                        <h2 style="color:white;">
                            <i class="material-icons" style="vertical-align:middle;">insert_chart</i>
                            PENDAPATAN PER BULAN <small style="color:#ddd;">(12 bulan terakhir)</small>
                        </h2>
                    </div>
                    <div class="body">
                        @if(count($labelBulanan) > 0)
                            <canvas id="chartBulanan" height="180"></canvas>
                        @else
                            <div class="text-center text-muted" style="padding: 30px 0;">
                                <p>Belum ada data bulanan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            RINCIAN TRANSAKSI SELESAI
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
                                        <th>Tipe</th>
                                        <th>Pelanggan</th>
                                        <th>Mekanik</th>
                                        <th class="text-right">Total Bayar (Rp)</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksis as $index => $t)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $t->updated_at->format('d/m/Y H:i') }}</td>
                                        <td><strong>{{ $t->no_invoice }}</strong></td>
                                        <td>
                                            @if($t->tipe_transaksi == 'servis')
                                                <span class="label bg-orange">Servis</span>
                                            @else
                                                <span class="label bg-cyan">Penjualan</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $t->pelanggan ? $t->pelanggan->nama_pelanggan : '<em class="text-muted">-</em>' }}
                                            @if($t->pelanggan)
                                                <br><small class="text-muted">{{ $t->pelanggan->plat_nomor }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $t->mekanik ? $t->mekanik->nama_mekanik : '-' }}</td>
                                        <td class="text-right"><strong class="col-green">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</strong></td>
                                        <td class="text-center">
                                            <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-xs btn-default waves-effect" title="Lihat Nota">
                                                <i class="material-icons">receipt</i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            <br>Tidak ada transaksi selesai pada periode ini.<br><br>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @if($transaksis->count() > 0)
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right"><strong>TOTAL PENDAPATAN:</strong></th>
                                        <th class="text-right"><strong class="col-green">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></th>
                                        <th></th>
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
    <script src="{{ asset('plugins/chartjs/Chart.bundle.js') }}"></script>
    <script>
        // Warna gradient helper
        function makeGradient(ctx, color1, color2) {
            var gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, color1);
            gradient.addColorStop(1, color2);
            return gradient;
        }

        // ===== CHART HARIAN =====
        @if(count($labelHarian) > 0)
        (function() {
            var ctx = document.getElementById('chartHarian').getContext('2d');
            var grad = makeGradient(ctx, 'rgba(76,175,80,0.6)', 'rgba(76,175,80,0.05)');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($labelHarian) !!},
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: {!! json_encode($dataHarian) !!},
                        backgroundColor: grad,
                        borderColor: '#4CAF50',
                        borderWidth: 2,
                        pointBackgroundColor: '#4CAF50',
                        pointRadius: 4,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        })();
        @endif

        // ===== CHART MINGGUAN =====
        @if(count($labelMingguan) > 0)
        (function() {
            var ctx = document.getElementById('chartMingguan').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labelMingguan) !!},
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: {!! json_encode($dataMingguan) !!},
                        backgroundColor: 'rgba(33,150,243,0.7)',
                        borderColor: '#2196F3',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(v) { return 'Rp ' + v.toLocaleString('id-ID'); }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(ctx) { return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'); }
                            }
                        }
                    }
                }
            });
        })();
        @endif

        // ===== CHART BULANAN =====
        @if(count($labelBulanan) > 0)
        (function() {
            var ctx = document.getElementById('chartBulanan').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labelBulanan) !!},
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: {!! json_encode($dataBulanan) !!},
                        backgroundColor: 'rgba(255,152,0,0.7)',
                        borderColor: '#FF9800',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(v) { return 'Rp ' + v.toLocaleString('id-ID'); }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(ctx) { return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'); }
                            }
                        }
                    }
                }
            });
        })();
        @endif
    </script>
</section>
@endsection
