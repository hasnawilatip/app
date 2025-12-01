@extends('layouts.app_sneat_superadmin')

@section('title', 'Dashboard Super Admin - ' . config('app.name'))

@section('content')
<!-- Welcome Header with Enhanced Design -->
<div class="row">
    <div class="col-12 col-lg-8 mb-4 order-0">
        <div class="card bg-gradient">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary mb-3">
                            <i class="fas fa-crown me-2"></i>
                            Selamat datang Super Admin! 🎉
                        </h5>
                        <p class="mb-4 text-muted">
                            Kelola seluruh ekosistem madrasah dari satu dashboard terpusat. 
                            Anda memiliki kontrol penuh atas <span class="fw-bold text-primary">{{ $stats['total_yayasan'] }} Yayasan</span>, 
                            <span class="fw-bold text-success">{{ $stats['total_lembaga'] }} Lembaga</span>, dan 
                            <span class="fw-bold text-info">{{ number_format($stats['total_siswa']) }} Siswa</span>.
                        </p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('admin.yayasan.index') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-building me-1"></i> Kelola Yayasan
                            </a>
                            <a href="{{ route('admin.lembaga.index') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-school me-1"></i> Kelola Lembaga
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img
                            src="{{ asset('sneat') }}/assets/img/illustrations/man-with-laptop-light.png"
                            height="140"
                            alt="Super Admin Dashboard"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Overview Stats with Enhanced Animation -->
    <div class="col-12 col-lg-4 mb-4 order-1">
        <div class="row">
            <div class="col-6 mb-3">
                <div class="card text-center stats-hover">
                    <div class="card-body">
                        <div class="avatar mx-auto mb-2">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="fas fa-mosque"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Yayasan</span>
                        <h3 class="card-title mb-1">{{ $stats['total_yayasan'] }}</h3>
                        <small class="text-success">
                            <i class="fas fa-arrow-up"></i> Aktif
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-3">
                <div class="card text-center stats-hover">
                    <div class="card-body">
                        <div class="avatar mx-auto mb-2">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="fas fa-school"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Lembaga</span>
                        <h3 class="card-title mb-1">{{ $stats['total_lembaga'] }}</h3>
                        <small class="text-success">
                            <i class="fas fa-arrow-up"></i> Beroperasi
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card text-center stats-hover">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="fas fa-users"></i>
                                </span>
                            </div>
                            <div>
                                <span class="fw-semibold d-block">Total Users</span>
                                <h4 class="mb-0">{{ number_format($stats['total_users']) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Statistics with Better Organization -->
<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card info card-hover h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div class="flex-grow-1">
                        <span class="fw-semibold d-block mb-1">Total Siswa</span>
                        <h3 class="card-title mb-2">{{ number_format($stats['total_siswa']) }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="fas fa-arrow-up"></i> 
                            Aktif di {{ $stats['total_lembaga'] }} lembaga
                        </small>
                    </div>
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-users rounded bg-label-info p-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card secondary card-hover h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div class="flex-grow-1">
                        <span class="fw-semibold d-block mb-1">Total Guru</span>
                        <h3 class="card-title mb-2">{{ number_format($stats['total_guru']) }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="fas fa-arrow-up"></i> 
                            Mengajar aktif
                        </small>
                    </div>
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-chalkboard-teacher rounded bg-label-secondary p-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card warning card-hover h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div class="flex-grow-1">
                        <span class="fw-semibold d-block mb-1">Kehadiran</span>
                        <h3 class="card-title mb-2">{{ $stats['kehadiran_rata_rata'] }}%</h3>
                        <small class="text-success fw-semibold">
                            <i class="fas fa-calculator"></i> 
                            Berdasarkan {{ $stats['total_siswa'] }} siswa aktif
                        </small>
                    </div>
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-calendar-check rounded bg-label-warning p-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card success card-hover h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                    <div class="flex-grow-1">
                        <span class="fw-semibold d-block mb-1">Nilai Rata-rata</span>
                        <h3 class="card-title mb-2">{{ $stats['nilai_rata_rata'] }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="fas fa-users"></i> 
                            Rasio guru {{ $stats['total_guru'] }}:{{ $stats['total_siswa'] }} siswa
                        </small>
                    </div>
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-chart-line rounded bg-label-success p-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Analytics Section -->
<div class="row mb-4">
    <!-- Lembaga Distribution -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">
                        <i class="fas fa-chart-pie me-2 text-primary"></i>
                        Distribusi Lembaga
                    </h5>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                            type="button" id="lembagaChart" 
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="lembagaChart">
                        <a class="dropdown-item" href="{{ route('admin.lembaga.index') }}">
                            <i class="fas fa-list me-2"></i>Lihat Detail
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.lembaga.create') }}">
                            <i class="fas fa-plus me-2"></i>Tambah Lembaga
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column align-items-center gap-1 flex-fill">
                        <h2 class="mb-2 text-primary">{{ $stats['total_mi'] }}</h2>
                        <span class="badge bg-label-primary rounded-pill">MI</span>
                        <small class="text-muted">Ibtidaiyah</small>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-1 flex-fill">
                        <h2 class="mb-2 text-success">{{ $stats['total_mts'] }}</h2>
                        <span class="badge bg-label-success rounded-pill">MTs</span>
                        <small class="text-muted">Tsanawiyah</small>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-1 flex-fill">
                        <h2 class="mb-2 text-warning">{{ $stats['total_ma'] }}</h2>
                        <span class="badge bg-label-warning rounded-pill">MA</span>
                        <small class="text-muted">Aliyah</small>
                    </div>
                </div>
                
                <!-- Progress Bar with Animation -->
                <div class="mt-3">
                    <div class="progress progress-stacked" style="height: 12px;">
                        @if($stats['total_lembaga'] > 0)
                            <div class="progress-bar bg-primary" role="progressbar" 
                                 style="width: {{ ($stats['total_mi'] / $stats['total_lembaga']) * 100 }}%" 
                                 data-bs-toggle="tooltip" 
                                 title="MI: {{ $stats['total_mi'] }} lembaga">
                            </div>
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ ($stats['total_mts'] / $stats['total_lembaga']) * 100 }}%" 
                                 data-bs-toggle="tooltip" 
                                 title="MTs: {{ $stats['total_mts'] }} lembaga">
                            </div>
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: {{ ($stats['total_ma'] / $stats['total_lembaga']) * 100 }}%" 
                                 data-bs-toggle="tooltip" 
                                 title="MA: {{ $stats['total_ma'] }} lembaga">
                            </div>
                        @endif
                    </div>
                    <div class="mt-2 text-center">
                        <small class="text-muted">Total {{ $stats['total_lembaga'] }} Lembaga Aktif</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics Enhanced -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">
                        <i class="fas fa-users-cog me-2 text-success"></i>
                        Pengguna Sistem
                    </h5>
                </div>
                <span class="badge bg-success rounded-pill">{{ number_format($stats['total_users']) }} Total</span>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="d-flex flex-column align-items-center mb-3">
                            <div class="avatar mb-2">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="fas fa-user-shield"></i>
                                </span>
                            </div>
                            <h4 class="mb-1">{{ $stats['total_admin_lembaga'] }}</h4>
                            <span class="text-muted small">Admin</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex flex-column align-items-center mb-3">
                            <div class="avatar mb-2">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </span>
                            </div>
                            <h4 class="mb-1">{{ $stats['total_guru'] }}</h4>
                            <span class="text-muted small">Guru</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="d-flex flex-column align-items-center mb-3">
                            <div class="avatar mb-2">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="fas fa-user-friends"></i>
                                </span>
                            </div>
                            <h4 class="mb-1">{{ $stats['total_wali_murid'] }}</h4>
                            <span class="text-muted small">Wali</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-users me-1"></i> Kelola User
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-plus me-1"></i> Tambah
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- System Health & Status -->
    <div class="col-md-12 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">
                    <i class="fas fa-heartbeat me-2 text-danger"></i>
                    Status Sistem
                </h5>
                <span class="badge bg-success rounded-pill">
                    <i class="fas fa-check me-1"></i>Sehat
                </span>
            </div>
            <div class="card-body">
                <!-- System Metrics -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Storage Usage</span>
                        <span class="fw-semibold">{{ $systemHealth['storage_usage'] }}%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-info" role="progressbar" 
                             style="width: {{ $systemHealth['storage_usage'] }}%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Memory Usage</span>
                        <span class="fw-semibold">{{ $systemHealth['memory_usage'] }}%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-warning" role="progressbar" 
                             style="width: {{ $systemHealth['memory_usage'] }}%"></div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <i class="fas fa-clock text-success mb-1"></i>
                            <div class="small text-muted">Response Time</div>
                            <div class="fw-semibold">{{ $systemHealth['response_time'] }}ms</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <i class="fas fa-server text-primary mb-1"></i>
                            <div class="small text-muted">Uptime</div>
                            <div class="fw-semibold">{{ $systemHealth['uptime'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities & Quick Actions -->
<div class="row mb-4">
    <!-- Recent Activities -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">
                    <i class="fas fa-history me-2 text-info"></i>
                    Aktivitas Terbaru
                </h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary" type="button" id="activityDropdown" 
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="activityDropdown">
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-list me-2"></i>Semua Aktivitas
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-filter me-2"></i>Filter
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="activity-timeline">
                    @foreach($recentActivities as $activity)
                    <div class="d-flex mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-{{ $activity['color'] }}">
                                <i class="bx {{ $activity['icon'] }}"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $activity['action'] }}</h6>
                            <p class="mb-1 text-muted small">{{ $activity['description'] }}</p>
                            <small class="text-muted">{{ $activity['time'] }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center mt-3">
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye me-1"></i>Lihat Semua
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Lembaga Enhanced -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">
                    <i class="fas fa-school me-2 text-warning"></i>
                    Lembaga Terbaru
                </h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary" type="button" id="lembagaDropdown" 
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="lembagaDropdown">
                        <a class="dropdown-item" href="{{ route('admin.lembaga.index') }}">
                            <i class="fas fa-list me-2"></i>Lihat Semua
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.lembaga.create') }}">
                            <i class="fas fa-plus me-2"></i>Tambah Baru
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    @forelse($recentLembaga as $lembaga)
                    <li class="d-flex mb-3 pb-2 border-bottom">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-{{ 
                                $lembaga->jenis == 'MI' ? 'primary' : 
                                ($lembaga->jenis == 'MTs' ? 'success' : 'warning') 
                            }}">
                                <i class="fas fa-school"></i>
                            </span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2 flex-grow-1">
                                <h6 class="mb-0">{{ Str::limit($lembaga->nama, 25) }}</h6>
                                <small class="text-muted d-block">{{ $lembaga->yayasan->nama ?? 'No Yayasan' }}</small>
                                <small class="text-muted">{{ $lembaga->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="user-progress">
                                <span class="badge bg-label-{{ 
                                    $lembaga->jenis == 'MI' ? 'primary' : 
                                    ($lembaga->jenis == 'MTs' ? 'success' : 'warning') 
                                }} rounded-pill">
                                    {{ $lembaga->jenis }}
                                </span>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="text-center py-4">
                        <i class="fas fa-school fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada lembaga terdaftar</p>
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Students per Lembaga Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2 text-success"></i>
                    Jumlah Siswa per Lembaga
                </h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                            type="button" id="siswaPerLembagaDropdown" 
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="siswaPerLembagaDropdown">
                        <a class="dropdown-item" href="{{ route('admin.lembaga.index') }}">
                            <i class="fas fa-list me-2"></i>Lihat Semua Lembaga
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.siswa.index') }}">
                            <i class="fas fa-user-graduate me-2"></i>Kelola Siswa
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($siswaPerLembaga->count() > 0)
                    @php
                        $totalSiswaAll = $siswaPerLembaga->sum('jumlah_siswa');
                    @endphp
                    
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <span class="avatar-initial rounded bg-label-success">
                                        <i class="fas fa-users"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="small text-muted">Total Siswa Aktif</div>
                                    <h4 class="mb-0">{{ number_format($totalSiswaAll) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <span class="avatar-initial rounded bg-label-info">
                                        <i class="fas fa-school"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="small text-muted">Lembaga Aktif</div>
                                    <h4 class="mb-0">{{ $stats['total_lembaga'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <span class="avatar-initial rounded bg-label-warning">
                                        <i class="fas fa-calculator"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="small text-muted">Rata-rata per Lembaga</div>
                                    <h4 class="mb-0">{{ $stats['total_lembaga'] > 0 ? number_format($totalSiswaAll / $stats['total_lembaga'], 1) : '0' }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Lembaga</th>
                                    <th>Jenis</th>
                                    <th>Yayasan</th>
                                    <th class="text-center">Jumlah Siswa</th>
                                    <th>Persentase</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswaPerLembaga as $index => $lembaga)
                                    @php
                                        $persentase = $totalSiswaAll > 0 ? ($lembaga['jumlah_siswa'] / $totalSiswaAll) * 100 : 0;
                                        $statusColor = $lembaga['jumlah_siswa'] >= 30 ? 'success' : ($lembaga['jumlah_siswa'] >= 15 ? 'warning' : 'danger');
                                        $statusText = $lembaga['jumlah_siswa'] >= 30 ? 'Optimal' : ($lembaga['jumlah_siswa'] >= 15 ? 'Baik' : 'Perlu Perhatian');
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <span class="avatar-initial rounded-circle bg-label-{{ $lembaga['jenis'] == 'MI' ? 'primary' : ($lembaga['jenis'] == 'MTs' ? 'success' : 'warning') }}">
                                                        {{ substr($lembaga['nama'] ?? 'N', 0, 2) }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $lembaga['nama'] }}</h6>
                                                    <small class="text-muted">ID: {{ $lembaga['id'] }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-label-{{ $lembaga['jenis'] == 'MI' ? 'primary' : ($lembaga['jenis'] == 'MTs' ? 'success' : 'warning') }}">
                                                {{ $lembaga['jenis'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $lembaga['yayasan'] }}</small>
                                        </td>
                                        <td class="text-center">
                                            <h5 class="mb-0 text-{{ $statusColor }}">{{ number_format($lembaga['jumlah_siswa']) }}</h5>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                    <div class="progress-bar bg-{{ $statusColor }}" 
                                                         role="progressbar" 
                                                         style="width: {{ number_format($persentase, 1) }}%"
                                                         data-bs-toggle="tooltip" 
                                                         title="{{ number_format($persentase, 1) }}% dari total siswa">
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ number_format($persentase, 1) }}%</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $statusColor }}">{{ $statusText }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Additional Insights -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <h6 class="alert-heading mb-1">
                                    <i class="fas fa-info-circle me-2"></i>Insights
                                </h6>
                                <small>
                                    @php
                                        $optimalCount = $siswaPerLembaga->where('jumlah_siswa', '>=', 30)->count();
                                        $needAttentionCount = $siswaPerLembaga->where('jumlah_siswa', '<', 15)->count();
                                    @endphp
                                    {{ $optimalCount }} lembaga dengan jumlah siswa optimal (≥30), 
                                    {{ $needAttentionCount }} lembaga perlu perhatian (<15 siswa).
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-success">
                                <h6 class="alert-heading mb-1">
                                    <i class="fas fa-chart-line me-2"></i>Target
                                </h6>
                                <small>
                                    Target ideal: 25-40 siswa per lembaga untuk pembelajaran yang efektif.
                                </small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum Ada Data Siswa</h5>
                        <p class="text-muted">Data siswa akan tampil setelah ada lembaga dan siswa yang terdaftar.</p>
                        <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Tambah Siswa
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Management Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tachometer-alt me-2 text-primary"></i>
                    Aksi Cepat Super Admin
                </h5>
                <p class="text-muted small mb-0">Akses fitur utama dengan satu klik</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Yayasan Management -->
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.yayasan.index') }}" 
                           class="btn btn-outline-primary w-100 quick-action-btn position-relative overflow-hidden">
                            <div class="d-flex flex-column align-items-center justify-content-center py-3">
                                <div class="mb-3">
                                    <i class="fas fa-building" style="font-size: 2.5rem;"></i>
                                </div>
                                <span class="fw-bold">Kelola Yayasan</span>
                                <small class="text-muted mt-1">
                                    {{ $stats['total_yayasan'] }} yayasan terdaftar
                                </small>
                                <div class="mt-2">
                                    <span class="badge bg-primary rounded-pill">Primary</span>
                                </div>
                            </div>
                            <div class="quick-action-overlay"></div>
                        </a>
                    </div>
                    
                    <!-- Lembaga Management -->
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.lembaga.index') }}" 
                           class="btn btn-outline-success w-100 quick-action-btn position-relative overflow-hidden">
                            <div class="d-flex flex-column align-items-center justify-content-center py-3">
                                <div class="mb-3">
                                    <i class="fas fa-school" style="font-size: 2.5rem;"></i>
                                </div>
                                <span class="fw-bold">Kelola Lembaga</span>
                                <small class="text-muted mt-1">
                                    {{ $stats['total_lembaga'] }} lembaga aktif
                                </small>
                                <div class="mt-2 d-flex gap-1">
                                    <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                        MI: {{ $stats['total_mi'] }}
                                    </span>
                                    <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                        MTs: {{ $stats['total_mts'] }}
                                    </span>
                                    <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                        MA: {{ $stats['total_ma'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="quick-action-overlay"></div>
                        </a>
                    </div>
                    
                    <!-- User Management -->
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.users.index') }}" 
                           class="btn btn-outline-info w-100 quick-action-btn position-relative overflow-hidden">
                            <div class="d-flex flex-column align-items-center justify-content-center py-3">
                                <div class="mb-3">
                                    <i class="fas fa-users-cog" style="font-size: 2.5rem;"></i>
                                </div>
                                <span class="fw-bold">Manajemen User</span>
                                <small class="text-muted mt-1">
                                    {{ number_format($stats['total_users']) }} pengguna aktif
                                </small>
                                <div class="mt-2 d-flex flex-wrap gap-1 justify-content-center">
                                    <span class="badge bg-info rounded-pill">Admin: {{ $stats['total_admin_lembaga'] }}</span>
                                    <span class="badge bg-info rounded-pill">Guru: {{ $stats['total_guru'] }}</span>
                                    <span class="badge bg-info rounded-pill">Wali: {{ $stats['total_wali_murid'] }}</span>
                                </div>
                            </div>
                            <div class="quick-action-overlay"></div>
                        </a>
                    </div>
                    
                    <!-- Reports & Analytics -->
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.reports.konsolidasi') }}" 
                           class="btn btn-outline-warning w-100 quick-action-btn position-relative overflow-hidden">
                            <div class="d-flex flex-column align-items-center justify-content-center py-3">
                                <div class="mb-3">
                                    <i class="fas fa-chart-line" style="font-size: 2.5rem;"></i>
                                </div>
                                <span class="fw-bold">Laporan & Analytics</span>
                                <small class="text-muted mt-1">
                                    Data terintegrasi & insights
                                </small>
                                <div class="mt-2">
                                    <span class="badge bg-warning rounded-pill">Konsolidasi</span>
                                </div>
                            </div>
                            <div class="quick-action-overlay"></div>
                        </a>
                    </div>
                </div>
                
                <!-- Additional Quick Actions Row -->
                <div class="row mt-3">
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.settings') }}" 
                           class="btn btn-outline-secondary w-100 quick-action-btn-small">
                            <div class="d-flex align-items-center justify-content-center py-2">
                                <i class="fas fa-cog me-2"></i>
                                <span>Pengaturan Sistem</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.users.create') }}" 
                           class="btn btn-outline-secondary w-100 quick-action-btn-small">
                            <div class="d-flex align-items-center justify-content-center py-2">
                                <i class="fas fa-user-plus me-2"></i>
                                <span>Tambah User Baru</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.lembaga.create') }}" 
                           class="btn btn-outline-secondary w-100 quick-action-btn-small">
                            <div class="d-flex align-items-center justify-content-center py-2">
                                <i class="fas fa-plus-circle me-2"></i>
                                <span>Tambah Lembaga</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.yayasan.dashboard') }}" 
                           class="btn btn-outline-secondary w-100 quick-action-btn-small">
                            <div class="d-flex align-items-center justify-content-center py-2">
                                <i class="fas fa-chart-pie me-2"></i>
                                <span>Dashboard Yayasan</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Performance Metrics (Optional - can be expanded) -->
<div class="row mt-4" id="performance-section" style="display: none;">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-area me-2 text-success"></i>
                    Performa Sistem (6 Bulan Terakhir)
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <canvas id="siswaGrowthChart" height="200"></canvas>
                    </div>
                    <div class="col-md-6">
                        <canvas id="lembagaGrowthChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Enhanced Dashboard Styles */
.bg-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.bg-gradient .card-title,
.bg-gradient .text-primary {
    color: white !important;
}

.stats-hover {
    transition: all 0.3s ease;
    cursor: pointer;
}

.stats-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card-hover {
    transition: all 0.3s ease;
}

.card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.quick-action-btn {
    border: 2px solid;
    transition: all 0.3s ease;
    height: auto;
    min-height: 140px;
}

.quick-action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.quick-action-btn-small {
    transition: all 0.3s ease;
}

.quick-action-btn-small:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.quick-action-overlay {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.quick-action-btn:hover .quick-action-overlay {
    left: 100%;
}

.activity-timeline .d-flex:last-child {
    border-bottom: none !important;
}

.progress-stacked .progress-bar {
    border-radius: 0;
}

.progress-stacked .progress-bar:first-child {
    border-radius: 6px 0 0 6px;
}

.progress-stacked .progress-bar:last-child {
    border-radius: 0 6px 6px 0;
}

/* Loading Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.6s ease forwards;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .quick-action-btn {
        min-height: 120px;
    }
    
    .quick-action-btn i {
        font-size: 2rem !important;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Enhanced loading animation with stagger effect
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Add click effects to stats cards
    document.querySelectorAll('.stats-hover').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'translateY(-5px)';
            }, 100);
        });
    });
    
    // Performance section toggle
    let performanceVisible = false;
    window.togglePerformance = function() {
        const section = document.getElementById('performance-section');
        if (performanceVisible) {
            section.style.display = 'none';
            performanceVisible = false;
        } else {
            section.style.display = 'block';
            performanceVisible = true;
            initCharts();
        }
    };
    
    // Initialize charts (when performance section is shown)
    function initCharts() {
        const monthlyData = @json($monthlyGrowth);
        
        // Siswa Growth Chart
        const siswaCtx = document.getElementById('siswaGrowthChart');
        if (siswaCtx) {
            new Chart(siswaCtx, {
                type: 'line',
                data: {
                    labels: monthlyData.months,
                    datasets: [{
                        label: 'Pertumbuhan Siswa',
                        data: monthlyData.siswa,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Pertumbuhan Siswa (6 Bulan)'
                        }
                    }
                }
            });
        }
        
        // Lembaga Growth Chart
        const lembagaCtx = document.getElementById('lembagaGrowthChart');
        if (lembagaCtx) {
            new Chart(lembagaCtx, {
                type: 'bar',
                data: {
                    labels: monthlyData.months,
                    datasets: [{
                        label: 'Lembaga Baru',
                        data: monthlyData.lembaga,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Lembaga Baru (6 Bulan)'
                        }
                    }
                }
            });
        }
    }
    
    console.log('🎉 Enhanced Super Admin Dashboard loaded successfully!');
});
</script>
@endpush
