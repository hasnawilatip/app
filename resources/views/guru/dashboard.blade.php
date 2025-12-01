@extends('layouts.app_sneat_guru')

@section('title', 'Dashboard Guru')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-chalkboard me-2"></i>Dashboard Guru
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bx bx-refresh"></i> Aksi
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="refreshDashboard()">
                                <i class="bx bx-refresh me-2"></i>Refresh Data</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('guru.nilai.index') }}">
                                <i class="bx bx-star me-2"></i>Input Nilai</a></li>
                            <li><a class="dropdown-item" href="{{ route('guru.absensi.index') }}">
                                <i class="bx bx-user-check me-2"></i>Input Absensi</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="text-muted">Selamat datang, {{ $guru->nama ?? auth()->user()->name }}</h6>
                            <p class="mb-0">Kelola pembelajaran dan pantau perkembangan siswa Anda</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-label-success">Status: Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial bg-primary rounded">
                                <i class="bx bx-chalkboard"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('guru.jadwal.index') }}">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Kelas</span>
                    <h3 class="card-title mb-2">{{ $dashboardData['statistics']['total_kelas'] ?? 0 }}</h3>
                    <small class="text-success fw-semibold">
                        <i class="bx bx-up-arrow-alt"></i> Kelas yang diajar
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial bg-success rounded">
                                <i class="bx bx-group"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('guru.absensi.index') }}">Input Absensi</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Siswa</span>
                    <h3 class="card-title mb-2">{{ $dashboardData['statistics']['total_siswa'] ?? 0 }}</h3>
                    <small class="text-success fw-semibold">
                        <i class="bx bx-up-arrow-alt"></i> Siswa yang diajar
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial bg-info rounded">
                                <i class="bx bx-book"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('guru.nilai.index') }}">Input Nilai</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Mata Pelajaran</span>
                    <h3 class="card-title mb-2">{{ $dashboardData['statistics']['total_mata_pelajaran'] ?? 0 }}</h3>
                    <small class="text-info fw-semibold">
                        <i class="bx bx-book-alt"></i> Mapel yang diajar
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial bg-warning rounded">
                                <i class="bx bx-calendar"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('guru.jadwal.index') }}">Lihat Jadwal</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Jadwal Minggu Ini</span>
                    <h3 class="card-title mb-2">{{ $dashboardData['statistics']['total_jadwal_minggu_ini'] ?? 0 }}</h3>
                    <small class="text-warning fw-semibold">
                        <i class="bx bx-calendar-week"></i> Pertemuan
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="row">
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Tingkat Kehadiran</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('guru.absensi.report') }}">Lihat Laporan</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-column align-items-center gap-1">
                            <h3 class="mb-2">{{ $dashboardData['statistics']['absensi_rate'] ?? 0 }}%</h3>
                            <span class="badge bg-label-success">Bulan Ini</span>
                        </div>
                        <div id="absensiChart"></div>
                    </div>
                    <small class="text-muted mt-3">
                        Hadir: {{ $dashboardData['absensi_summary']['total_siswa_hadir'] ?? 0 }} | 
                        Tidak Hadir: {{ $dashboardData['absensi_summary']['total_siswa_tidak_hadir'] ?? 0 }}
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Penyelesaian Nilai</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('guru.nilai.index') }}">Input Nilai</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-column align-items-center gap-1">
                            <h3 class="mb-2">{{ $dashboardData['statistics']['nilai_completion_rate'] ?? 0 }}%</h3>
                            <span class="badge bg-label-info">Semester Ini</span>
                        </div>
                        <div id="nilaiChart"></div>
                    </div>
                    <small class="text-muted mt-3">
                        Nilai yang sudah diinput dari total yang diharapkan
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('guru.nilai.index') }}" class="btn btn-primary">
                                    <i class="bx bx-star me-2"></i>Input Nilai
                                </a>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('guru.absensi.index') }}" class="btn btn-success">
                                    <i class="bx bx-user-check me-2"></i>Absensi
                                </a>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('guru.jadwal.index') }}" class="btn btn-info">
                                    <i class="bx bx-calendar me-2"></i>Jadwal
                                </a>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="d-grid">
                                <a href="{{ route('guru.komunikasi.create') }}" class="btn btn-warning">
                                    <i class="bx bx-message me-2"></i>Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Schedule and Recent Activities -->
    <div class="row">
        <div class="col-12 col-lg-8 mb-4">
            <div class="card">
                <h5 class="card-header">
                    <i class="bx bx-calendar-check me-2"></i>Jadwal Hari Ini
                </h5>
                <div class="card-body">
                    @if(isset($dashboardData['jadwal_hari_ini']) && count($dashboardData['jadwal_hari_ini']) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Ruang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dashboardData['jadwal_hari_ini'] as $jadwal)
                                    <tr>
                                        <td>
                                            <span class="badge bg-label-primary">
                                                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $jadwal->nama_pelajaran }}</strong>
                                        </td>
                                        <td>{{ $jadwal->nama_kelas }}</td>
                                        <td>{{ $jadwal->ruang_kelas ?? '-' }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('guru.jadwal.show', $jadwal->id) }}">
                                                        <i class="bx bx-show me-2"></i>Detail</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('guru.absensi.index', ['kelas_id' => $jadwal->kelas_id]) }}">
                                                        <i class="bx bx-user-check me-2"></i>Absensi</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-calendar-x text-muted" style="font-size: 48px;"></i>
                            <h6 class="text-muted mt-2">Tidak ada jadwal mengajar hari ini</h6>
                            <p class="text-muted">Nikmati waktu istirahat Anda!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-12 col-lg-4 mb-4">
            <div class="card">
                <h5 class="card-header">
                    <i class="bx bx-bell me-2"></i>Aktivitas Terkini
                </h5>
                <div class="card-body">
                    @if(isset($dashboardData['recent_activities']) && count($dashboardData['recent_activities']) > 0)
                        <ul class="list-unstyled">
                            @foreach(array_slice($dashboardData['recent_activities'], 0, 5) as $activity)
                            <li class="d-flex mb-3">
                                <div class="avatar avatar-xs me-3">
                                    <span class="avatar-initial rounded-circle 
                                        {{ $activity->activity_type === 'nilai_entry' ? 'bg-primary' : 'bg-success' }}">
                                        <i class="bx {{ $activity->activity_type === 'nilai_entry' ? 'bx-star' : 'bx-user-check' }}"></i>
                                    </span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <small class="text-muted d-block">
                                            {{ $activity->activity_type === 'nilai_entry' ? 'Input Nilai' : 'Input Absensi' }}
                                        </small>
                                        <h6 class="mb-0">{{ $activity->siswa_nama ?? $activity->nama_siswa }}</h6>
                                        @if($activity->activity_type === 'nilai_entry')
                                            <small class="text-muted">{{ $activity->nama_pelajaran ?? $activity->mata_pelajaran }} - Nilai: {{ $activity->nilai }}</small>
                                        @else
                                            <small class="text-muted">{{ $activity->nama_kelas ?? $activity->kelas }} - {{ ucfirst($activity->status) }}</small>
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</small>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center py-3">
                            <i class="bx bx-history text-muted" style="font-size: 32px;"></i>
                            <p class="text-muted mt-2">Belum ada aktivitas terkini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Class Performance Summary -->
    @if(isset($dashboardData['siswa_performance']) && count($dashboardData['siswa_performance']) > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">
                    <i class="bx bx-trending-up me-2"></i>Performa Siswa per Kelas
                </h5>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kelas</th>
                                    <th>Total Nilai</th>
                                    <th>Rata-rata</th>
                                    <th>Tertinggi</th>
                                    <th>Terendah</th>
                                    <th>Tuntas</th>
                                    <th>Tidak Tuntas</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dashboardData['siswa_performance'] as $performance)
                                <tr>
                                    <td><strong>{{ $performance->nama_kelas }}</strong></td>
                                    <td><span class="badge bg-label-info">{{ $performance->total_nilai }}</span></td>
                                    <td><strong>{{ number_format($performance->rata_rata, 1) }}</strong></td>
                                    <td><span class="badge bg-label-success">{{ $performance->nilai_tertinggi }}</span></td>
                                    <td><span class="badge bg-label-warning">{{ $performance->nilai_terendah }}</span></td>
                                    <td><span class="badge bg-success">{{ $performance->siswa_tuntas }}</span></td>
                                    <td><span class="badge bg-danger">{{ $performance->siswa_tidak_tuntas }}</span></td>
                                    <td>
                                        @php
                                            $total = $performance->siswa_tuntas + $performance->siswa_tidak_tuntas;
                                            $percentage = $total > 0 ? ($performance->siswa_tuntas / $total) * 100 : 0;
                                        @endphp
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: {{ $percentage }}%" 
                                                 title="{{ number_format($percentage, 1) }}% Tuntas">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ number_format($percentage, 1) }}% Tuntas</small>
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
    @endif

</div>

<script>
function refreshDashboard() {
    // Show loading
    Swal.fire({
        title: 'Memuat ulang data...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Clear cache and reload
    fetch('{{ route('guru.dashboard.clear-cache') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
    }).then(response => {
        if (response.ok) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data dashboard telah diperbarui',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            throw new Error('Network response was not ok');
        }
    }).catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan saat memperbarui data',
        });
    });
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection
