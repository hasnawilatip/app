@extends('layouts.app_sneat_superadmin')

@section('content')
<h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Laporan /</span> Keuangan
</h4>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Laporan Keuangan</h5>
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
                                        <h5>Total Pendapatan</h5>
                                        <h2 class="mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
                                    </div>
                                    <div class="avatar bg-primary p-2">
                                        <i class="bx bx-money text-white" style="font-size: 24px;"></i>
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
                                        <h5>Total Pengeluaran</h5>
                                        <h2 class="mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
                                    </div>
                                    <div class="avatar bg-danger p-2">
                                        <i class="bx bx-trending-down text-white" style="font-size: 24px;"></i>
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
                                        <h5>Saldo</h5>
                                        <h2 class="mb-0">Rp {{ number_format($saldo, 0, ',', '.') }}</h2>
                                    </div>
                                    <div class="avatar bg-success p-2">
                                        <i class="bx bx-wallet text-white" style="font-size: 24px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-align-top mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-ringkasan" aria-controls="navs-ringkasan" aria-selected="true">
                                Ringkasan
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pendapatan" aria-controls="navs-pendapatan" aria-selected="false">
                                Pendapatan
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pengeluaran" aria-controls="navs-pengeluaran" aria-selected="false">
                                Pengeluaran
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tunggakan" aria-controls="navs-tunggakan" aria-selected="false">
                                Tunggakan
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <!-- Ringkasan Tab -->
                        <div class="tab-pane fade show active" id="navs-ringkasan" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-7 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Arus Kas</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="arusKasChart" style="min-height: 350px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Perbandingan Pendapatan & Pengeluaran</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="perbandinganPieChart" style="min-height: 350px;"></div>
                                            <div class="mt-3">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Pendapatan</span>
                                                    <span>63%</span>
                                                </div>
                                                <div class="progress mb-3" style="height: 8px;">
                                                    <div class="progress-bar bg-primary" style="width: 63%"></div>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Pengeluaran</span>
                                                    <span>37%</span>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-danger" style="width: 37%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pendapatan Tab -->
                        <div class="tab-pane fade" id="navs-pendapatan" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Pendapatan per Kategori</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="pendapatanDonutChart" style="min-height: 350px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Pendapatan per Lembaga</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Lembaga</th>
                                                            <th>Total</th>
                                                            <th>Persentase</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Madrasah Aliyah</td>
                                                            <td>Rp 320.450.000</td>
                                                            <td>36.6%</td>
                                                            <td><span class="badge bg-success">Sesuai Target</span></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Madrasah Tsanawiyah</td>
                                                            <td>Rp 285.750.000</td>
                                                            <td>32.6%</td>
                                                            <td><span class="badge bg-success">Sesuai Target</span></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Madrasah Ibtidaiyah</td>
                                                            <td>Rp 269.250.000</td>
                                                            <td>30.8%</td>
                                                            <td><span class="badge bg-warning">Di Bawah Target</span></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pengeluaran Tab -->
                        <div class="tab-pane fade" id="navs-pengeluaran" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Pengeluaran per Kategori</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="pengeluaranDonutChart" style="min-height: 350px;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h5 class="card-title">Pengeluaran Terbesar</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Kategori</th>
                                                            <th>Total</th>
                                                            <th>Persentase</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Gaji & Tunjangan</td>
                                                            <td>Rp 285.450.000</td>
                                                            <td>54.9%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Operasional</td>
                                                            <td>Rp 125.750.000</td>
                                                            <td>24.2%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Pemeliharaan</td>
                                                            <td>Rp 65.250.000</td>
                                                            <td>12.5%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Kegiatan Siswa</td>
                                                            <td>Rp 43.875.000</td>
                                                            <td>8.4%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tunggakan Tab -->
                        <div class="tab-pane fade" id="navs-tunggakan" role="tabpanel">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title">Ringkasan Tunggakan</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <div class="card bg-primary text-white">
                                                <div class="card-body">
                                                    <h5 class="text-white">Total Tunggakan</h5>
                                                    <h3 class="text-white mb-0">Rp 56.500.000</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-warning text-white">
                                                <div class="card-body">
                                                    <h5 class="text-white">Siswa dengan Tunggakan</h5>
                                                    <h3 class="text-white mb-0">156 Siswa</h3>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-success text-white">
                                                <div class="card-body">
                                                    <h5 class="text-white">Rasio Tunggakan</h5>
                                                    <h3 class="text-white mb-0">12.5%</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Lembaga</th>
                                                    <th>Total Tunggakan</th>
                                                    <th>Jumlah Siswa</th>
                                                    <th>Rata-rata</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Madrasah Aliyah</td>
                                                    <td>Rp 25.450.000</td>
                                                    <td>52 Siswa</td>
                                                    <td>Rp 489.423</td>
                                                    <td><span class="badge bg-warning">Perlu Perhatian</span></td>
                                                </tr>
                                                <tr>
                                                    <td>Madrasah Tsanawiyah</td>
                                                    <td>Rp 18.750.000</td>
                                                    <td>63 Siswa</td>
                                                    <td>Rp 297.619</td>
                                                    <td><span class="badge bg-warning">Perlu Perhatian</span></td>
                                                </tr>
                                                <tr>
                                                    <td>Madrasah Ibtidaiyah</td>
                                                    <td>Rp 12.300.000</td>
                                                    <td>41 Siswa</td>
                                                    <td>Rp 300.000</td>
                                                    <td><span class="badge bg-success">Terkendali</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">Unduh Laporan Keuangan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Jenis Laporan</label>
                                <select class="form-select">
                                    <option>Laporan Arus Kas</option>
                                    <option>Laporan Pendapatan</option>
                                    <option>Laporan Pengeluaran</option>
                                    <option>Laporan Tunggakan</option>
                                    <option>Laporan Lengkap</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pilih Periode</label>
                                <input type="month" class="form-control" value="2025-08">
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
    // Dummy charts would be initialized here with ApexCharts
    document.addEventListener("DOMContentLoaded", function() {
        // Example chart initializations would go here
        // These are just placeholders - in a real app you'd use actual data
    });
</script>
@endpush
@endsection
