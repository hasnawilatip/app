<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Sneat Style</title>
    
    <!-- Favicon -->
    @if(file_exists(public_path('storage/logo.png')))
      <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}" />
    @else
      <link rel="icon" type="image/x-icon" href="{{ asset('sneat') }}/assets/img/favicon/favicon.ico" />
    @endif

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/css/demo.css" />
    
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/apex-charts/apex-charts.css" />
    
    <!-- BoxIcons -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/fonts/boxicons.css" />

    <style>
    .guru-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem 0;
    }
    
    .stats-card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-radius: 0.375rem;
        transition: all 0.15s ease-in-out;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="bx bx-chalkboard me-2"></i>Dashboard Guru
            </a>
            
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="avatar-wrapper">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded-circle bg-label-primary">{{ substr($user->name ?? 'N', 0, 1) }}</span>
                            </div>
                        </div>
                        <span class="fw-medium">{{ $user->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bx bx-user me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bx bx-cog me-2"></i>Pengaturan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger" style="border: none; background: none; width: 100%; text-align: left;">
                                    <i class="bx bx-log-out me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="guru-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="h3 mb-1">Selamat datang, {{ $user->name }}! 👋</h2>
                    <p class="mb-0 opacity-75">Kelola pembelajaran dan pantau perkembangan siswa Anda</p>
                    <small class="opacity-75">Email: {{ $user->email }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="avatar avatar-md mx-auto mb-2">
                            <span class="avatar-initial rounded-circle bg-label-primary">
                                <i class="bx bx-chalkboard bx-sm"></i>
                            </span>
                        </div>
                        <h4 class="card-title mb-1">{{ $statistics['total_kelas'] }}</h4>
                        <p class="mb-0">Total Kelas</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="avatar avatar-md mx-auto mb-2">
                            <span class="avatar-initial rounded-circle bg-label-success">
                                <i class="bx bx-group bx-sm"></i>
                            </span>
                        </div>
                        <h4 class="card-title mb-1">{{ $statistics['total_siswa'] }}</h4>
                        <p class="mb-0">Total Siswa</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="avatar avatar-md mx-auto mb-2">
                            <span class="avatar-initial rounded-circle bg-label-info">
                                <i class="bx bx-book bx-sm"></i>
                            </span>
                        </div>
                        <h4 class="card-title mb-1">{{ $statistics['total_mapel'] }}</h4>
                        <p class="mb-0">Mata Pelajaran</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="avatar avatar-md mx-auto mb-2">
                            <span class="avatar-initial rounded-circle bg-label-warning">
                                <i class="bx bx-time bx-sm"></i>
                            </span>
                        </div>
                        <h4 class="card-title mb-1">{{ $statistics['jadwal_hari_ini'] }}</h4>
                        <p class="mb-0">Jadwal Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="row">
            <!-- Jadwal Hari Ini -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-calendar me-2"></i>Jadwal Mengajar Hari Ini
                        </h5>
                        <span class="badge bg-label-primary">{{ count($jadwal_hari_ini) }} Jadwal</span>
                    </div>
                    <div class="card-body">
                        @foreach($jadwal_hari_ini as $jadwal)
                        <div class="d-flex align-items-center mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="bx bx-time"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ $jadwal['waktu'] }}</h6>
                                <p class="mb-0">{{ $jadwal['mata_pelajaran'] }}</p>
                                <small class="text-muted">{{ $jadwal['kelas'] }} • {{ $jadwal['ruangan'] }}</small>
                            </div>
                            <span class="badge bg-label-primary">Aktif</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Tugas Terbaru -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-task me-2"></i>Tugas Terbaru
                        </h5>
                        <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        @foreach($tugas_terbaru as $tugas)
                        <div class="d-flex align-items-start mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-task"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $tugas['judul'] }}</h6>
                                <small class="text-muted d-block">{{ $tugas['kelas'] }}</small>
                                <small class="text-muted d-block">Deadline: {{ $tugas['deadline'] }}</small>
                                <span class="badge bg-label-{{ $tugas['status'] == 'Aktif' ? 'success' : 'warning' }} mt-1">{{ $tugas['status'] }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-flash me-2"></i>Aksi Cepat
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary">
                                <i class="bx bx-plus me-2"></i>Buat Tugas Baru
                            </button>
                            <button class="btn btn-outline-success">
                                <i class="bx bx-check-circle me-2"></i>Nilai Tugas
                            </button>
                            <button class="btn btn-outline-info">
                                <i class="bx bx-calendar-plus me-2"></i>Buat Jadwal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/js/bootstrap.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/js/menu.js"></script>
    
    <!-- Main JS -->
    <script src="{{ asset('sneat') }}/assets/js/main.js"></script>
</body>
</html>
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang, {{ auth()->user()->name }}! 🎉</h5>
                            <p class="mb-4">
                                Anda login sebagai <span class="fw-bold">Guru</span>. 
                                Dashboard ini menyediakan akses ke semua fitur guru.
                            </p>
                            <a href="{{ route('guru.jadwal.index') }}" class="btn btn-sm btn-outline-primary">Lihat Jadwal</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img
                                src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}"
                                height="140"
                                alt="View Badge User"
                                data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row -->
        <div class="row">
            <!-- Quick Stats -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2">Quick Stats</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 col-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar flex-shrink-0 me-3">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="bx bx-book-reader"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Total Kelas</small>
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">-</h6>
                                            <small class="text-muted">Kelas</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar flex-shrink-0 me-3">
                                        <span class="avatar-initial rounded bg-label-info">
                                            <i class="bx bx-group"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Total Siswa</small>
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">-</h6>
                                            <small class="text-muted">Siswa</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar flex-shrink-0 me-3">
                                        <span class="avatar-initial rounded bg-label-warning">
                                            <i class="bx bx-calendar"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Jadwal Hari Ini</small>
                                        <div class="d-flex align-items-center">
                                            <h6 class="mb-0 me-1">-</h6>
                                            <small class="text-muted">Mata Pelajaran</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title m-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('guru.jadwal.index') }}" class="btn btn-outline-primary">
                                <i class="bx bx-calendar me-1"></i> Lihat Jadwal
                            </a>
                            <a href="{{ route('guru.absensi.index') }}" class="btn btn-outline-info">
                                <i class="bx bx-check-circle me-1"></i> Input Absensi
                            </a>
                            <a href="{{ route('guru.nilai.index') }}" class="btn btn-outline-success">
                                <i class="bx bx-edit me-1"></i> Input Nilai
                            </a>
                            <a href="{{ route('guru.komunikasi.index') }}" class="btn btn-outline-warning">
                                <i class="bx bx-message-dots me-1"></i> Komunikasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2">Aktivitas Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center py-4">
                            <div class="avatar mx-auto mb-3">
                                <span class="avatar-initial rounded-circle bg-label-secondary">
                                    <i class="bx bx-info-circle"></i>
                                </span>
                            </div>
                            <h6 class="mb-1">Selamat Datang!</h6>
                            <p class="text-muted">
                                Ini adalah dashboard guru demo. Fitur lengkap tersedia setelah data siswa dan jadwal dikonfigurasi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
