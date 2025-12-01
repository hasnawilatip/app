@extends('layouts.app_sneat_lembaga')

@section('title', 'Laporan Kehadiran - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bx bx-calendar-check me-2"></i>Laporan Kehadiran</h5>
                            <p class="mb-4">Laporan komprehensif data kehadiran siswa {{ $lembaga->nama }}</p>
                            <small class="text-muted">Periode: {{ date('Y') }} | Tanggal Cetak: {{ date('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" 
                                 height="140" alt="Attendance Report" 
                                 data-app-dark-img="illustrations/man-with-laptop-dark.png" 
                                 data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Statistics -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-user"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Siswa</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['total_siswa'] ?? 0) }}</h3>
                    <small class="text-primary fw-semibold"><i class="bx bx-user"></i> Siswa Aktif</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle"></i></span>
                        </div>
                    </div>
                    <span>Hadir Hari Ini</span>
                    <h3 class="card-title text-nowrap mb-1">{{ number_format($stats['hadir_hari_ini'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-check"></i> Present</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-x-circle"></i></span>
                        </div>
                    </div>
                    <span>Tidak Hadir Hari Ini</span>
                    <h3 class="card-title text-nowrap mb-1">{{ number_format($stats['tidak_hadir_hari_ini'] ?? 0) }}</h3>
                    <small class="text-warning fw-semibold"><i class="bx bx-x"></i> Absent</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-home"></i></span>
                        </div>
                    </div>
                    <span>Total Kelas</span>
                    <h3 class="card-title text-nowrap mb-2">{{ number_format($stats['total_kelas'] ?? 0) }}</h3>
                    <small class="text-info fw-semibold"><i class="bx bx-home"></i> Kelas Aktif</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Analysis -->
    <div class="row">
        <!-- Monthly Attendance Chart -->
        <div class="col-md-8 col-lg-8 col-xl-8 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2"><i class="bx bx-calendar me-2"></i>Kehadiran Per Kelas (Bulan Ini)</h5>
                        <small class="text-muted">Distribusi kehadiran siswa per kelas</small>
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($attendanceByClass) && count($attendanceByClass) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kelas</th>
                                        <th class="text-center">Total Siswa</th>
                                        <th class="text-center">Hadir</th>
                                        <th class="text-center">Tidak Hadir</th>
                                        <th class="text-center">Sakit</th>
                                        <th class="text-center">Izin</th>
                                        <th class="text-center">% Kehadiran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendanceByClass as $kelas)
                                    @php
                                        $totalAbsensi = $kelas->total_hadir + $kelas->total_tidak_hadir + $kelas->total_sakit + $kelas->total_izin;
                                        $persentaseHadir = $totalAbsensi > 0 ? round(($kelas->total_hadir / $totalAbsensi) * 100, 1) : 0;
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $kelas->nama }}</strong></td>
                                        <td class="text-center">{{ $kelas->total_siswa }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success">{{ $kelas->total_hadir }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger">{{ $kelas->total_tidak_hadir }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-warning">{{ $kelas->total_sakit }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $kelas->total_izin }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ $persentaseHadir >= 80 ? 'success' : ($persentaseHadir >= 60 ? 'warning' : 'danger') }}">
                                                {{ $persentaseHadir }}%
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="avatar avatar-xl mx-auto mb-3">
                                <span class="avatar-initial rounded bg-label-secondary">
                                    <i class="bx bx-calendar-x" style="font-size: 2rem;"></i>
                                </span>
                            </div>
                            <h5 class="mb-2">Belum Ada Data Kehadiran</h5>
                            <p class="text-muted mb-4">Data kehadiran per kelas belum tersedia</p>
                            <small class="text-muted">Silakan input data kehadiran siswa terlebih dahulu</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Attendance Summary -->
        <div class="col-md-4 col-lg-4 order-1 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2"><i class="bx bx-pie-chart-alt-2 me-2"></i>Ringkasan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="card border border-success">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-check-circle text-success mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Tingkat Kehadiran</h6>
                                    <small class="text-muted">Hari ini</small>
                                    <div class="mt-2">
                                        @php
                                            $totalSiswaHariIni = ($stats['hadir_hari_ini'] ?? 0) + ($stats['tidak_hadir_hari_ini'] ?? 0);
                                            $persentaseKehadiran = $totalSiswaHariIni > 0 ? round((($stats['hadir_hari_ini'] ?? 0) / $totalSiswaHariIni) * 100, 1) : 0;
                                        @endphp
                                        <h4 class="mb-0">{{ $persentaseKehadiran }}%</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-primary">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-user-check text-primary mb-2" style="font-size: 1.5rem;"></i>
                                    <h6 class="mb-0">Hadir</h6>
                                    <div class="mt-1">
                                        <h5 class="mb-0">{{ $stats['hadir_hari_ini'] ?? 0 }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-warning">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-user-x text-warning mb-2" style="font-size: 1.5rem;"></i>
                                    <h6 class="mb-0">Absen</h6>
                                    <div class="mt-1">
                                        <h5 class="mb-0">{{ $stats['tidak_hadir_hari_ini'] ?? 0 }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance Records -->
    @if(isset($recentAttendance) && count($recentAttendance) > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><i class="bx bx-history me-2"></i>Riwayat Kehadiran Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAttendance->take(20) as $attendance)
                                <tr>
                                    <td>{{ date('d/m/Y', strtotime($attendance->tanggal)) }}</td>
                                    <td><strong>{{ $attendance->siswa_nama }}</strong></td>
                                    <td>{{ $attendance->kelas }}</td>
                                    <td>
                                        @if($attendance->status == 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($attendance->status == 'sakit')
                                            <span class="badge bg-warning">Sakit</span>
                                        @elseif($attendance->status == 'izin')
                                            <span class="badge bg-info">Izin</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Hadir</span>
                                        @endif
                                    </td>
                                    <td>{{ $attendance->jam_masuk ?? '-' }}</td>
                                    <td>{{ $attendance->jam_keluar ?? '-' }}</td>
                                    <td>{{ $attendance->keterangan ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Export Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><i class="bx bx-export me-2"></i>Export & Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-primary w-100" onclick="window.print()">
                                <i class="bx bx-printer me-2"></i>
                                Print Laporan
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-success w-100" onclick="exportToExcel()">
                                <i class="bx bx-file me-2"></i>
                                Export Excel
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-danger w-100" onclick="exportToPDF()">
                                <i class="bx bx-file-blank me-2"></i>
                                Export PDF
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('lembaga.reports.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary w-100">
                                <i class="bx bx-arrow-back me-2"></i>
                                Kembali ke Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function exportToExcel() {
    alert('🚧 Fitur Export Excel sedang dalam pengembangan');
    // TODO: Implement Excel export functionality
}

function exportToPDF() {
    alert('🚧 Fitur Export PDF sedang dalam pengembangan');
    // TODO: Implement PDF export functionality
}

// Print styles
window.addEventListener('beforeprint', function() {
    document.title = 'Laporan Kehadiran - {{ $lembaga->nama }} - {{ date("d-m-Y") }}';
});
</script>

<style>
@media print {
    .btn, .dropdown, .card-header .dropdown {
        display: none !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    body {
        font-size: 12px;
    }
    
    .container-xxl {
        max-width: 100% !important;
        padding: 0 !important;
    }
}
</style>
@endsection
