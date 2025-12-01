@extends('layouts.app_sneat_superadmin')

@section('title', 'Dashboard Super Admin')

@section('content')
<!-- Welcome Header -->
<div class="row">
    <div class="col-12 col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selamat datang Super Admin! 🎉</h5>
                        <p class="mb-4">
                            Kelola seluruh sistem madrasah dari dashboard ini. 
                            Anda memiliki akses penuh ke <span class="fw-bold">{{ $stats['total_yayasan'] }} Yayasan</span>, 
                            <span class="fw-bold">{{ $stats['total_lembaga'] }} Lembaga</span>, dan 
                            <span class="fw-bold">{{ number_format($stats['total_siswa']) }} Siswa</span>.
                        </p>
                        <a href="{{ route('admin.yayasan.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-building"></i> Kelola Yayasan
                        </a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img
                            src="{{ asset('sneat') }}/assets/img/illustrations/man-with-laptop-light.png"
                            height="140"
                            alt="View Badge User"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Overview Stats -->
    <div class="col-12 col-lg-4 mb-4 order-1">
        <div class="row">
            <div class="col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar mx-auto mb-2">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="fas fa-mosque"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Yayasan</span>
                        <h3 class="card-title mb-0">{{ $stats['total_yayasan'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar mx-auto mb-2">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="fas fa-school"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Lembaga</span>
                        <h3 class="card-title mb-0">{{ $stats['total_lembaga'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-users rounded bg-label-info p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Siswa</span>
                <h3 class="card-title mb-2">{{ number_format($stats['total_siswa']) }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Aktif di {{ $stats['total_lembaga'] }} lembaga
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-chalkboard-teacher rounded bg-label-secondary p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Guru</span>
                <h3 class="card-title mb-2">{{ number_format($stats['total_guru']) }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Mengajar di seluruh lembaga
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-calendar-check rounded bg-label-warning p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Kehadiran</span>
                <h3 class="card-title mb-2">{{ $stats['kehadiran_rata_rata'] }}%</h3>
                <small class="text-warning fw-semibold">
                    <i class="fas fa-minus"></i> 
                    Rata-rata sistem
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-chart-line rounded bg-label-danger p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Nilai Rata-rata</span>
                <h3 class="card-title mb-2">{{ $stats['nilai_rata_rata'] }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Performa bagus
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Analytics -->
<div class="row mb-4">
    <!-- Lembaga per Jenis -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Lembaga per Jenis</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2 text-primary">{{ $stats['total_mi'] }}</h2>
                        <span class="badge bg-label-primary">Madrasah Ibtidaiyah</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2 text-success">{{ $stats['total_mts'] }}</h2>
                        <span class="badge bg-label-success">Madrasah Tsanawiyah</span>
                    </div>
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2 text-warning">{{ $stats['total_ma'] }}</h2>
                        <span class="badge bg-label-warning">Madrasah Aliyah</span>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" 
                             style="width: {{ ($stats['total_mi'] / $stats['total_lembaga']) * 100 }}%" 
                             aria-valuenow="{{ $stats['total_mi'] }}" 
                             aria-valuemin="0" 
                             aria-valuemax="{{ $stats['total_lembaga'] }}"></div>
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ ($stats['total_mts'] / $stats['total_lembaga']) * 100 }}%" 
                             aria-valuenow="{{ $stats['total_mts'] }}" 
                             aria-valuemin="0" 
                             aria-valuemax="{{ $stats['total_lembaga'] }}"></div>
                        <div class="progress-bar bg-warning" role="progressbar" 
                             style="width: {{ ($stats['total_ma'] / $stats['total_lembaga']) * 100 }}%" 
                             aria-valuenow="{{ $stats['total_ma'] }}" 
                             aria-valuemin="0" 
                             aria-valuemax="{{ $stats['total_lembaga'] }}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Pengguna Sistem</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="d-flex flex-column align-items-center mb-3">
                            <div class="avatar mb-2">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="fas fa-user-tie"></i>
                                </span>
                            </div>
                            <h4 class="mb-1">{{ $stats['total_admin_lembaga'] }}</h4>
                            <span class="text-muted small">Admin Lembaga</span>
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
                            <span class="text-muted small">Wali Murid</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-users me-1"></i> Kelola Pengguna
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Lembaga -->
    <div class="col-md-12 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">Lembaga Terbaru</h5>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="lembagaList" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="lembagaList">
                        <a class="dropdown-item" href="{{ route('admin.lembaga.index') }}">Lihat Semua</a>
                        <a class="dropdown-item" href="{{ route('admin.lembaga.create') }}">Tambah Baru</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    @foreach($recentLembaga as $lembaga)
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-{{ $loop->iteration % 3 == 0 ? 'primary' : ($loop->iteration % 2 == 0 ? 'success' : 'warning') }}">
                                <i class="fas fa-school"></i>
                            </span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $lembaga->nama_singkat }}</h6>
                                <small class="text-muted">{{ $lembaga->yayasan->nama ?? 'No Yayasan' }}</small>
                            </div>
                            <div class="user-progress">
                                <span class="badge bg-label-{{ $lembaga->jenis == 'MI' ? 'primary' : ($lembaga->jenis == 'MTs' ? 'success' : 'warning') }}">
                                    {{ $lembaga->jenis }}
                                </span>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Management Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Aksi Cepat Super Admin
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.yayasan.index') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-building mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Kelola Yayasan</span>
                            <small class="text-muted">{{ $stats['total_yayasan'] }} yayasan terdaftar</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.lembaga.index') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-school mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Kelola Lembaga</span>
                            <small class="text-muted">{{ $stats['total_lembaga'] }} lembaga aktif</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-users mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Manajemen User</span>
                            <small class="text-muted">{{ $stats['total_guru'] + $stats['total_admin_lembaga'] + $stats['total_wali_murid'] }} pengguna</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('admin.reports.konsolidasi') }}" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-chart-bar mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Laporan Konsolidasi</span>
                            <small class="text-muted">Data terintegrasi</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add loading animation
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    console.log('Super Admin Dashboard loaded with enhanced animations');
});
</script>
@endpush
