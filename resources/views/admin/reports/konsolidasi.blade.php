@extends('layouts.app_sneat_superadmin')

@section('content')
<h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Laporan /</span> Konsolidasi
</h4>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Laporan Konsolidasi</h5>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="periodDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Periode
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="periodDropdown">
                        <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                        <li><a class="dropdown-item" href="#">Triwulan</a></li>
                        <li><a class="dropdown-item" href="#">Semester</a></li>
                        <li><a class="dropdown-item" href="#">Tahun</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>Total Lembaga</h5>
                                        <h2 class="mb-0">{{ $totalLembaga }}</h2>
                                    </div>
                                    <div class="avatar bg-primary p-2">
                                        <i class="bx bx-building text-white" style="font-size: 24px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>Total Siswa</h5>
                                        <h2 class="mb-0">{{ number_format($totalSiswa, 0, ',', '.') }}</h2>
                                    </div>
                                    <div class="avatar bg-success p-2">
                                        <i class="bx bx-user-circle text-white" style="font-size: 24px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>Total Pendapatan</h5>
                                        <h2 class="mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
                                    </div>
                                    <div class="avatar bg-info p-2">
                                        <i class="bx bx-money text-white" style="font-size: 24px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-align-top mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-overview" aria-controls="navs-overview" aria-selected="true">
                                Ikhtisar
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-academic" aria-controls="navs-academic" aria-selected="false">
                                Akademik
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-financial" aria-controls="navs-financial" aria-selected="false">
                                Keuangan
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="navs-overview" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-8 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header d-flex align-items-center justify-content-between">
                                            <h5 class="card-title m-0 me-2">Statistik Lembaga</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="lembagaBarChart" style="min-height: 350px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header d-flex align-items-center justify-content-between">
                                            <h5 class="card-title m-0 me-2">Distribusi Tingkat</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="distributionPieChart" style="min-height: 350px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Academic Tab -->
                        <div class="tab-pane fade" id="navs-academic" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Prestasi Akademik</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Lembaga</th>
                                                            <th>Rata-rata Nilai</th>
                                                            <th>Kelulusan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Madrasah Aliyah</td>
                                                            <td>85.4</td>
                                                            <td>98%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Madrasah Tsanawiyah</td>
                                                            <td>83.2</td>
                                                            <td>97%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Madrasah Ibtidaiyah</td>
                                                            <td>87.5</td>
                                                            <td>100%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Tren Kehadiran</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="attendanceLineChart" style="min-height: 300px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Financial Tab -->
                        <div class="tab-pane fade" id="navs-financial" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Pendapatan per Lembaga</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="revenueChart" style="min-height: 300px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Tunggakan Pembayaran</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Lembaga</th>
                                                            <th>Total Tunggakan</th>
                                                            <th>Persentase</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Madrasah Aliyah</td>
                                                            <td>Rp 25.450.000</td>
                                                            <td>8%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Madrasah Tsanawiyah</td>
                                                            <td>Rp 18.750.000</td>
                                                            <td>5%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Madrasah Ibtidaiyah</td>
                                                            <td>Rp 12.300.000</td>
                                                            <td>4%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">Laporan Lengkap</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Pilih Periode</label>
                                <input type="month" class="form-control" value="2025-08">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Format Laporan</label>
                                <select class="form-select">
                                    <option>PDF</option>
                                    <option>Excel</option>
                                    <option>CSV</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-primary">
                                <i class="bx bx-download me-1"></i> Download Laporan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize charts with real data
        if (typeof ApexCharts !== 'undefined') {
            // Lembaga Bar Chart
            if (document.getElementById('lembagaBarChart')) {
                const lembagaBarChart = new ApexCharts(document.getElementById('lembagaBarChart'), {
                    chart: {
                        type: 'bar',
                        height: 350,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '55%',
                            borderRadius: 4
                        }
                    },
                    colors: ['#696cff'],
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: [
                            @foreach($lembagaData as $lembaga)
                                '{{ $lembaga->nama_lengkap }}',
                            @endforeach
                        ],
                    },
                    yaxis: {
                        title: {
                            text: 'Jumlah'
                        }
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + " data"
                            }
                        }
                    },
                    series: [{
                        name: 'Siswa',
                        data: [
                            @foreach($lembagaData as $lembaga)
                                {{ mt_rand(20, 200) }}, // Replace with actual student count per lembaga
                            @endforeach
                        ]
                    }]
                });
                lembagaBarChart.render();
            }

            // Distribution Pie Chart
            if (document.getElementById('distributionPieChart')) {
                const distributionPieChart = new ApexCharts(document.getElementById('distributionPieChart'), {
                    chart: {
                        type: 'pie',
                        height: 350
                    },
                    labels: [
                        @foreach($lembagaByJenis as $jenis)
                            '{{ $jenis->jenis }}',
                        @endforeach
                    ],
                    series: [
                        @foreach($lembagaByJenis as $jenis)
                            {{ $jenis->total }},
                        @endforeach
                    ],
                    colors: ['#696cff', '#ff6b6b', '#05b171', '#ffab00'],
                    legend: {
                        show: true,
                        position: 'bottom'
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val, opts) {
                            return opts.w.config.labels[opts.seriesIndex] + ': ' + opts.w.config.series[opts.seriesIndex];
                        }
                    }
                });
                distributionPieChart.render();
            }
        }
    });
</script>
@endpush
@endsection
