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
                    <span class="badge bg-label-success">Status: Aktif</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="text-muted">Selamat datang, {{ $user->name }}</h6>
                            <p class="mb-0">Kelola pembelajaran dan pantau perkembangan siswa Anda</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <small class="text-muted">Email: {{ $user->email }}</small>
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
                        <div class="card-info">
                            <small class="text-muted d-block">Total Kelas</small>
                            <h5 class="card-title text-nowrap mb-2">{{ $statistics['total_kelas'] }}</h5>
                        </div>
                        <div class="dropdown">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-chalkboard"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="card-info">
                            <small class="text-muted d-block">Total Siswa</small>
                            <h5 class="card-title text-nowrap mb-2">{{ $statistics['total_siswa'] }}</h5>
                        </div>
                        <div class="dropdown">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="bx bx-group"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="card-info">
                            <small class="text-muted d-block">Mata Pelajaran</small>
                            <h5 class="card-title text-nowrap mb-2">{{ $statistics['total_mapel'] }}</h5>
                        </div>
                        <div class="dropdown">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="bx bx-book"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="card-info">
                            <small class="text-muted d-block">Jadwal Hari Ini</small>
                            <h5 class="card-title text-nowrap mb-2">{{ $statistics['jadwal_hari_ini'] }}</h5>
                        </div>
                        <div class="dropdown">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="bx bx-time"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="card-info">
                            <small class="text-muted d-block">Total Siswa</small>
                            <h5 class="card-title text-nowrap mb-2">{{ $statistics['total_siswa'] }}</h5>
                        </div>
                        <div class="dropdown">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="bx bx-user"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="card-info">
                            <small class="text-muted d-block">Mata Pelajaran</small>
                            <h5 class="card-title text-nowrap mb-2">{{ $statistics['mata_pelajaran'] }}</h5>
                        </div>
                        <div class="dropdown">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="bx bx-book"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="card-info">
                            <small class="text-muted d-block">Absensi Hari Ini</small>
                            <h5 class="card-title text-nowrap mb-2">{{ $statistics['absensi_hari_ini'] }}</h5>
                        </div>
                        <div class="dropdown">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="bx bx-user-check"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kelas Mengajar & Jadwal -->
    <div class="row">
        <!-- Kelas Mengajar -->
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Kelas Mengajar</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="kelasDropdown" data-bs-toggle="dropdown">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">Lihat Semua</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @foreach($kelas_mengajar as $kelas)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-chalkboard"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $kelas['nama'] }}</h6>
                                <small class="text-muted">{{ $kelas['mata_pelajaran'] }}</small>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-label-info">{{ $kelas['jumlah_siswa'] }} siswa</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Jadwal Hari Ini -->
        <div class="col-md-6 col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Jadwal Hari Ini</h5>
                    <small class="text-muted">{{ date('d M Y') }}</small>
                </div>
                <div class="card-body">
                    @foreach($jadwal_hari_ini as $jadwal)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="bx bx-time"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $jadwal['waktu'] }}</h6>
                                <small class="text-muted">{{ $jadwal['kelas'] }} - {{ $jadwal['mata_pelajaran'] }}</small>
                                <br><small class="text-muted">Ruang: {{ $jadwal['ruangan'] }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Tugas Terbaru -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Tugas Terbaru</h5>
                    <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @foreach($tugas_terbaru as $tugas)
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-task"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $tugas['judul'] }}</h6>
                            <small class="text-muted">{{ $tugas['kelas'] }} • Deadline: {{ $tugas['deadline'] }}</small>
                            <br><span class="badge bg-label-{{ $tugas['status'] == 'Aktif' ? 'success' : 'warning' }} mt-1">{{ $tugas['status'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-primary w-100">
                                <i class="bx bx-star me-2"></i>Input Nilai
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-success w-100">
                                <i class="bx bx-user-check me-2"></i>Input Absensi
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-info w-100">
                                <i class="bx bx-calendar me-2"></i>Lihat Jadwal
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-warning w-100">
                                <i class="bx bx-message me-2"></i>Komunikasi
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
function refreshDashboard() {
    location.reload();
}
</script>
@endsection
