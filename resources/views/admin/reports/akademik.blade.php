@extends('layouts.app_sneat_superadmin')

@section('content')
<h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Laporan /</span> Akademik
</h4>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Laporan Akademik</h5>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="periodDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Periode
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="periodDropdown">
                        <li><a class="dropdown-item" href="#">Semester Ganjil 2025/2026</a></li>
                        <li><a class="dropdown-item" href="#">Semester Genap 2024/2025</a></li>
                        <li><a class="dropdown-item" href="#">Tahun Ajaran 2024/2025</a></li>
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
                                        <h5>Total Siswa</h5>
                                        <h2 class="mb-0">{{ number_format($totalSiswa) }}</h2>
                                    </div>
                                    <div class="avatar bg-primary p-2">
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
                                        <h5>Kehadiran Rata-rata</h5>
                                        <h2 class="mb-0">{{ $kehadiranRataRata }}%</h2>
                                    </div>
                                    <div class="avatar bg-success p-2">
                                        <i class="bx bx-calendar-check text-white" style="font-size: 24px;"></i>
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
                                        <h5>Nilai Rata-rata</h5>
                                        <h2 class="mb-0">{{ $nilaiRataRata }}</h2>
                                    </div>
                                    <div class="avatar bg-info p-2">
                                        <i class="bx bx-bar-chart-alt-2 text-white" style="font-size: 24px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-align-top mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-nilai" aria-controls="navs-nilai" aria-selected="true">
                                Nilai Akademik
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-kehadiran" aria-controls="navs-kehadiran" aria-selected="false">
                                Kehadiran
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-prestasi" aria-controls="navs-prestasi" aria-selected="false">
                                Demografi Siswa
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <!-- Nilai Tab -->
                        <div class="tab-pane fade show active" id="navs-nilai" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-8 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Distribusi Nilai per Mata Pelajaran</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="nilaiBarChart" style="min-height: 350px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Jumlah Siswa per Lembaga</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Lembaga</th>
                                                            <th>Jumlah Siswa</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($siswaPerLembaga as $lembaga)
                                                        <tr>
                                                            <td>{{ $lembaga->nama }}</td>
                                                            <td>{{ number_format($lembaga->total) }}</td>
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
                        
                        <!-- Kehadiran Tab -->
                        <div class="tab-pane fade" id="navs-kehadiran" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-7 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Tren Kehadiran</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="kehadiranLineChart" style="min-height: 350px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Jenis Ketidakhadiran</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="ketidakhadiranPieChart" style="min-height: 350px;"></div>
                                            <div class="mt-3">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Sakit</span>
                                                    <span>65%</span>
                                                </div>
                                                <div class="progress mb-3" style="height: 8px;">
                                                    <div class="progress-bar bg-primary" style="width: 65%"></div>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Izin</span>
                                                    <span>25%</span>
                                                </div>
                                                <div class="progress mb-3" style="height: 8px;">
                                                    <div class="progress-bar bg-success" style="width: 25%"></div>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Tanpa Keterangan</span>
                                                    <span>10%</span>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-danger" style="width: 10%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Prestasi Tab -->
                        <div class="tab-pane fade" id="navs-prestasi" role="tabpanel">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title">Distribusi Siswa Berdasarkan Jenis Kelamin</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div id="genderPieChart" style="min-height: 350px;"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Jenis Kelamin</th>
                                                            <th>Jumlah</th>
                                                            <th>Persentase</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $totalSiswaByGender = $siswaByGender->sum('total');
                                                        @endphp
                                                        @foreach($siswaByGender as $gender)
                                                        <tr>
                                                            <td>{{ $gender->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                                            <td>{{ number_format($gender->total) }}</td>
                                                            <td>{{ number_format(($gender->total / $totalSiswaByGender) * 100, 1) }}%</td>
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
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">Unduh Laporan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Pilih Lembaga</label>
                                <select class="form-select">
                                    <option>Semua Lembaga</option>
                                    @foreach($siswaPerLembaga as $lembaga)
                                    <option>{{ $lembaga->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pilih Periode</label>
                                <select class="form-select">
                                    <option>Semester Ganjil 2025/2026</option>
                                    <option>Semester Genap 2024/2025</option>
                                    <option>Tahun Ajaran 2024/2025</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Format Laporan</label>
                                <select class="form-select">
                                    <option>PDF</option>
                                    <option>Excel</option>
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
        
        // Gender distribution data
        const genderData = @json($siswaByGender);
        const genderLabels = genderData.map(item => item.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan');
        const genderValues = genderData.map(item => parseInt(item.total));
        
        // Institution distribution data
        const lembagaData = @json($siswaPerLembaga);
        const lembagaLabels = lembagaData.map(item => item.nama);
        const lembagaValues = lembagaData.map(item => parseInt(item.total));
        
        // Initialize bar chart for nilai per matapelajaran (example data - would be replaced with real data)
        const nilaiBarChart = new ApexCharts(document.querySelector("#nilaiBarChart"), {
            series: [{
                name: 'Nilai Rata-rata',
                data: [78, 82, 85, 90, 75, 88]
            }],
            chart: {
                type: 'bar',
                height: 350
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded'
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS', 'Agama'],
            },
            yaxis: {
                title: {
                    text: 'Nilai'
                },
                min: 0,
                max: 100
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val
                    }
                }
            }
        });
        nilaiBarChart.render();
        
        // Initialize line chart for kehadiran
        const kehadiranLineChart = new ApexCharts(document.querySelector("#kehadiranLineChart"), {
            series: [{
                name: 'Tingkat Kehadiran',
                data: [96, 94, 97, 95, 93, 98]
            }],
            chart: {
                height: 350,
                type: 'line',
                zoom: {
                    enabled: false
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'straight'
            },
            grid: {
                row: {
                    colors: ['#f3f3f3', 'transparent'],
                    opacity: 0.5
                },
            },
            xaxis: {
                categories: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'],
            },
            yaxis: {
                title: {
                    text: 'Persentase Kehadiran'
                },
                min: 70,
                max: 100
            }
        });
        kehadiranLineChart.render();
        
        // Initialize pie chart for ketidakhadiran
        const ketidakhadiranPieChart = new ApexCharts(document.querySelector("#ketidakhadiranPieChart"), {
            series: [65, 25, 10],
            chart: {
                width: '100%',
                type: 'pie',
            },
            labels: ['Sakit', 'Izin', 'Tanpa Keterangan'],
            colors: ['#696cff', '#03c3ec', '#ff3e1d'],
            legend: {
                position: 'bottom'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        });
        ketidakhadiranPieChart.render();
        
        // Render additional chart for gender distribution
        const genderPieChart = new ApexCharts(document.querySelector("#genderPieChart"), {
            series: genderValues,
            chart: {
                width: '100%',
                type: 'pie',
            },
            labels: genderLabels,
            colors: ['#696cff', '#03c3ec'],
            legend: {
                position: 'bottom'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        });
        genderPieChart.render();
    });
</script>
@endpush
@endsection
