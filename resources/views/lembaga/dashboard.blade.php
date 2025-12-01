@extends('layouts.app_sneat_lembaga')

@section('title', 'Dashboard {{ $lembaga->nama }}')

@section('content')
<!-- Welcome Header -->
<div class="row">
    <div class="col-12 col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selamat Datang {{ Auth::user()->name }}! 🎉</h5>
                        <p class="mb-4">
                            Kelola <span class="fw-bold">{{ $lembaga->nama }}</span> dari dashboard ini.<br>
                            <small class="text-muted">{{ $lembaga->jenis }} - {{ $lembaga->yayasan->nama ?? 'Yayasan' }}</small><br>
                            @if($lembaga->npsn || $lembaga->nsm)
                                <small class="text-muted">
                                    @if($lembaga->npsn)NPSN: {{ $lembaga->npsn }}@endif
                                    @if($lembaga->npsn && $lembaga->nsm) | @endif
                                    @if($lembaga->nsm)NSM: {{ $lembaga->nsm }}@endif
                                </small><br>
                            @endif
                            Total <span class="fw-bold">{{ number_format($stats['total_siswa'] ?? 0) }} Siswa</span> dan 
                            <span class="fw-bold">{{ number_format($stats['total_guru'] ?? 0) }} Guru</span> aktif.
                            @if(isset($stats['last_updated']))
                                <br><small class="text-muted">Update: {{ $stats['last_updated'] }}</small>
                                @if(isset($stats['refresh_requested']))
                                    <br><small class="text-info">Refresh: {{ $stats['refresh_requested'] }}</small>
                                @endif
                            @endif
                        </p>
                        @if(config('app.debug'))
                        <div class="mt-2">
                            <small class="text-muted">
                                <strong>Debug Info:</strong><br>
                                Cache Key: {{ $stats['cache_key'] ?? 'N/A' }}<br>
                                Timestamp: {{ now()->format('Y-m-d H:i:s') }}<br>
                                <a href="{{ request()->fullUrlWithQuery(['refresh' => '1']) }}" class="text-primary">Force Refresh</a>
                            </small>
                        </div>
                        @endif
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
                                <i class="fas fa-chalkboard"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Kelas</span>
                        <h3 class="card-title mb-0">{{ $stats['total_kelas'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar mx-auto mb-2">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="fas fa-book"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Mata Pelajaran</span>
                        <h3 class="card-title mb-0">{{ $stats['total_mata_pelajaran'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card info card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-users rounded bg-label-info p-2"></i>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt1">
                            <a class="dropdown-item" href="{{ route('lembaga.users.siswa.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                            <a class="dropdown-item" href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}">Tambah Siswa</a>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Siswa</span>
                <h3 class="card-title mb-2">{{ number_format($stats['total_siswa'] ?? 0) }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Siswa aktif
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card secondary card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-chalkboard-teacher rounded bg-label-secondary p-2"></i>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="cardOpt2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt2">
                            <a class="dropdown-item" href="{{ route('lembaga.users.guru.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                            <a class="dropdown-item" href="{{ route('lembaga.users.guru.create', ['lembaga' => $lembaga->id]) }}">Tambah Guru</a>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Guru</span>
                <h3 class="card-title mb-2">{{ number_format($stats['total_guru'] ?? 0) }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Guru aktif
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card warning card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-home rounded bg-label-warning p-2"></i>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                            <a class="dropdown-item" href="{{ route('lembaga.academic.kelas.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                            <a class="dropdown-item" href="{{ route('lembaga.academic.kelas.create', ['lembaga' => $lembaga->id]) }}">Tambah Kelas</a>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Kelas</span>
                <h3 class="card-title mb-2">{{ number_format($stats['total_kelas'] ?? 0) }}</h3>
                <small class="text-warning fw-semibold">
                    <i class="fas fa-minus"></i> 
                    Kelas aktif
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card danger card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-book rounded bg-label-danger p-2"></i>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                            <a class="dropdown-item" href="{{ route('lembaga.academic.mata-pelajaran.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                            <a class="dropdown-item" href="{{ route('lembaga.academic.mata-pelajaran.create', ['lembaga' => $lembaga->id]) }}">Tambah Mata Pelajaran</a>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Mata Pelajaran</span>
                <h3 class="card-title mb-2">{{ number_format($stats['total_mata_pelajaran'] ?? 0) }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Mapel aktif
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Additional Statistics Row -->
<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card success card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-user-friends rounded bg-label-success p-2"></i>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="cardOpt5" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt5">
                            <a class="dropdown-item" href="{{ route('lembaga.users.wali-murid.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                            <a class="dropdown-item" href="{{ route('lembaga.users.wali-murid.create', ['lembaga' => $lembaga->id]) }}">Tambah Wali Murid</a>
                        </div>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Wali Murid</span>
                <h3 class="card-title mb-2">{{ number_format($stats['total_wali_murid'] ?? 0) }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Wali aktif
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Analytics -->
<div class="row mb-4">
    <!-- Siswa per Kelas -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Siswa per Kelas</h5>
                </div>
            </div>
            <div class="card-body">
                @if(!empty($kelasStats))
                    <div id="kelasChart"></div>
                    <div class="mt-3">
                        @php $colors = ['primary', 'success', 'warning', 'info', 'danger'] @endphp
                        @foreach($kelasStats as $kelas => $jumlah)
                            <div class="d-flex justify-content-between align-items-center mb-2" style="margin-bottom: 8px;">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-label-{{ $colors[$loop->index % 5] }} me-2">{{ $kelas }}</span>
                                </div>
                                <span class="fw-semibold">{{ $jumlah }} siswa</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-chart-pie text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">Belum ada data siswa per kelas</p>
                        <a href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-sm btn-primary">
                            Tambah Siswa
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Guru per Mata Pelajaran -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Guru Terbaru</h5>
                </div>
            </div>
            <div class="card-body">
                @if(!empty($recentGuru) && $recentGuru->count() > 0)
                    <ul class="p-0 m-0">
                        @foreach($recentGuru as $guru)
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-{{ $loop->iteration % 3 == 0 ? 'primary' : ($loop->iteration % 2 == 0 ? 'success' : 'warning') }}">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">{{ $guru->user->name ?? $guru->nama }}</h6>
                                    <small class="text-muted">{{ $guru->nip ?? 'NIP tidak tersedia' }}</small>
                                </div>
                                <div class="user-progress">
                                    <span class="badge bg-label-success">Aktif</span>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-chalkboard-teacher text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">Belum ada data guru</p>
                        <a href="{{ route('lembaga.users.guru.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-sm btn-success">
                            Tambah Guru
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Info Lembaga -->
    <div class="col-md-12 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">Info Lembaga</h5>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="lembagaInfo" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="lembagaInfo">
                        <a class="dropdown-item" href="{{ route('lembaga.profile.edit', ['lembaga' => $lembaga->id]) }}">Edit Profile</a>
                        <a class="dropdown-item" href="{{ route('lembaga.settings.index', ['lembaga' => $lembaga->id]) }}">Pengaturan</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="mb-2">{{ $lembaga->nama }}</h6>
                    <p class="text-muted small mb-2">{{ $lembaga->jenis }} - {{ $lembaga->yayasan->nama ?? 'Yayasan' }}</p>
                </div>
                
                <div class="row text-center mb-3">
                    <div class="col-4">
                        <div class="border-end">
                            <h5 class="mb-1 text-primary">{{ $stats['total_siswa'] ?? 0 }}</h5>
                            <span class="text-muted small">Siswa</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border-end">
                            <h5 class="mb-1 text-success">{{ $stats['total_guru'] ?? 0 }}</h5>
                            <span class="text-muted small">Guru</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <h5 class="mb-1 text-warning">{{ $stats['total_kelas'] ?? 0 }}</h5>
                        <span class="text-muted small">Kelas</span>
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Kepala Sekolah:</small>
                    <span class="fw-semibold">{{ $lembaga->kepala_sekolah ?? 'Belum diset' }}</span>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Status:</small>
                    @if($lembaga->status)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    @endif
                </div>

                <div class="mb-2">
                    <small class="text-muted d-block mb-1">Kontak:</small>
                    <div class="d-flex align-items-center mb-1">
                        <i class="fas fa-phone text-muted me-2"></i>
                        <span class="small">{{ $lembaga->phone ?? 'Tidak ada' }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-envelope text-muted me-2"></i>
                        <span class="small">{{ $lembaga->email ?? 'Tidak ada' }}</span>
                    </div>
                </div>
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
                    Aksi Cepat Lembaga
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('lembaga.users.siswa.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-primary w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-users mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Kelola Siswa</span>
                            <small class="text-muted">{{ $stats['total_siswa'] ?? 0 }} siswa terdaftar</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('lembaga.users.guru.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-success w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-chalkboard-teacher mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Kelola Guru</span>
                            <small class="text-muted">{{ $stats['total_guru'] ?? 0 }} guru aktif</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('lembaga.academic.kelas.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-info w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-chalkboard mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Kelola Kelas</span>
                            <small class="text-muted">{{ $stats['total_kelas'] ?? 0 }} kelas tersedia</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('lembaga.academic.mata-pelajaran.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-warning w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-book mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Mata Pelajaran</span>
                            <small class="text-muted">{{ $stats['total_mata_pelajaran'] ?? 0 }} mapel aktif</small>
                        </a>
                    </div>
                    @if($lembaga->jenis === 'MA')
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('lembaga.jurusan.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-primary w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-graduation-cap mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Kelola Jurusan</span>
                            <small class="text-muted">{{ $stats['total_jurusan'] ?? 0 }} jurusan aktif</small>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Actions Row -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tasks me-2"></i>
                    Menu Akademik
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('lembaga.academic.jadwal-pelajaran.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-calendar-alt mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Jadwal Pelajaran</span>
                        </a>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('lembaga.records.nilai.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-clipboard-list mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Penilaian</span>
                        </a>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('lembaga.records.absensi.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-user-check mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Absensi</span>
                        </a>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('lembaga.reports.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-chart-bar mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Laporan</span>
                        </a>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('lembaga.keuangan.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-coins mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Keuangan</span>
                        </a>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('lembaga.settings.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-cog mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Pengaturan</span>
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
    
    // Kelas Chart
    @if(!empty($kelasStats))
    const kelasData = @json($kelasStats);
    const kelasOptions = {
        series: Object.values(kelasData),
        chart: {
            type: 'donut',
            height: 200
        },
        labels: Object.keys(kelasData),
        colors: ['#696cff', '#03c3ec', '#71dd37', '#ff3e1d', '#ffab00'],
        legend: {
            show: false
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '75%',
                    labels: {
                        show: true,
                        value: {
                            fontSize: '16px',
                            fontWeight: 600
                        },
                        total: {
                            show: true,
                            fontSize: '13px',
                            label: 'Total Siswa'
                        }
                    }
                }
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    height: 180
                }
            }
        }]
    };

    if (document.querySelector('#kelasChart')) {
        const kelasChart = new ApexCharts(document.querySelector('#kelasChart'), kelasOptions);
        kelasChart.render();
    }
    @endif
    
    console.log('Lembaga Dashboard loaded with enhanced animations');
});
</script>
@endpush
