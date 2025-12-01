@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Welcome Section -->
    <div class="row">
        <div class="col-12">
            <div class="card welcome-card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h4 class="card-title text-white mb-2">
                                <i class="bx bx-buildings me-2"></i>
                                Selamat datang di Dashboard {{ $lembaga->nama }}
                            </h4>
                            <p class="text-white-50 mb-3">
                                {{ $lembaga->jenis }} • NPSN: {{ $lembaga->npsn }} • NSM: {{ $lembaga->nsm }}
                            </p>
                            <div class="row text-white-50 small">
                                <div class="col-md-6">
                                    <i class="bx bx-map me-1"></i>{{ Str::limit($lembaga->alamat, 60) }}
                                </div>
                                <div class="col-md-3">
                                    <i class="bx bx-phone me-1"></i>{{ $lembaga->phone }}
                                </div>
                                <div class="col-md-3">
                                    <i class="bx bx-user me-1"></i>{{ $lembaga->kepala_sekolah }}
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 text-end d-none d-lg-block">
                            <div class="avatar-initial rounded bg-white bg-opacity-20" style="width: 80px; height: 80px; margin-left: auto;">
                                <i class="bx bx-graduation text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial rounded bg-primary">
                                <i class="bx bx-user-check text-white"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('lembaga.users.siswa.index', ['lembaga' => $lembaga->id]) }}">
                                    <i class="bx bx-detail me-1"></i>Detail Siswa
                                </a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Siswa</span>
                    <h3 class="card-title text-primary mb-2">{{ number_format($stats['total_siswa'] ?? 0) }}</h3>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-primary" style="width: {{ min(100, ($stats['total_siswa'] ?? 0) * 2) }}%"></div>
                    </div>
                    <small class="text-success fw-semibold">
                        <i class="bx bx-up-arrow-alt"></i> Siswa aktif
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial rounded bg-success">
                                <i class="bx bx-group text-white"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#" onclick="alert('Fitur ini akan segera tersedia')">
                                    <i class="bx bx-detail me-1"></i>Detail Guru
                                </a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Guru</span>
                    <h3 class="card-title text-success mb-2">{{ number_format($stats['total_guru'] ?? 0) }}</h3>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-success" style="width: {{ min(100, ($stats['total_guru'] ?? 0) * 10) }}%"></div>
                    </div>
                    <small class="text-info fw-semibold">
                        <i class="bx bx-up-arrow-alt"></i> Guru aktif
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial rounded bg-info">
                                <i class="bx bx-home-heart text-white"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('lembaga.academic.kelas.index', ['lembaga' => $lembaga->id]) }}">
                                    <i class="bx bx-detail me-1"></i>Detail Kelas
                                </a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Kelas</span>
                    <h3 class="card-title text-info mb-2">{{ number_format($stats['total_kelas'] ?? 0) }}</h3>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-info" style="width: {{ min(100, ($stats['total_kelas'] ?? 0) * 15) }}%"></div>
                    </div>
                    <small class="text-muted fw-semibold">
                        <i class="bx bx-minus"></i> Kelas aktif
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial rounded bg-warning">
                                <i class="bx bx-user-plus text-white"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('lembaga.users.wali-murid.index', ['lembaga' => $lembaga->id]) }}">
                                    <i class="bx bx-detail me-1"></i>Detail Wali Murid
                                </a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Wali Murid</span>
                    <h3 class="card-title text-warning mb-2">{{ number_format($stats['total_wali_murid'] ?? 0) }}</h3>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-warning" style="width: {{ min(100, ($stats['total_wali_murid'] ?? 0) * 3) }}%"></div>
                    </div>
                    <small class="text-success fw-semibold">
                        <i class="bx bx-up-arrow-alt"></i> Wali murid aktif
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-bolt me-2"></i>Aksi Cepat
                    </h5>
                    <small class="text-muted">Fitur yang sering digunakan</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                <i class="bx bx-user-plus mb-2" style="font-size: 2rem;"></i>
                                <span class="fw-semibold">Tambah Siswa</span>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('lembaga.users.guru.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                <i class="bx bx-group mb-2" style="font-size: 2rem;"></i>
                                <span class="fw-semibold">Tambah Guru</span>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('lembaga.academic.kelas.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                <i class="bx bx-home-heart mb-2" style="font-size: 2rem;"></i>
                                <span class="fw-semibold">Buat Kelas</span>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('lembaga.academic.jadwal-pelajaran.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                <i class="bx bx-calendar mb-2" style="font-size: 2rem;"></i>
                                <span class="fw-semibold">Jadwal</span>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('lembaga.records.nilai.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-danger w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                <i class="bx bx-book-content mb-2" style="font-size: 2rem;"></i>
                                <span class="fw-semibold">Input Nilai</span>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-3">
                            <a href="{{ route('lembaga.records.absensi.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 120px;">
                                <i class="bx bx-check-circle mb-2" style="font-size: 2rem;"></i>
                                <span class="fw-semibold">Absensi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Information -->
    <div class="row">
        <!-- Recent Activities -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-time-five me-2"></i>Aktivitas Terbaru
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Filter
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Hari ini</a></li>
                            <li><a class="dropdown-item" href="#">Minggu ini</a></li>
                            <li><a class="dropdown-item" href="#">Bulan ini</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title mb-1">Siswa baru terdaftar</h6>
                                <p class="timeline-text text-muted mb-1">Ahmad Fauzi berhasil terdaftar di kelas 1A</p>
                                <small class="text-muted">
                                    <i class="bx bx-time me-1"></i>2 jam yang lalu
                                </small>
                            </div>
                        </div>
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title mb-1">Nilai berhasil diinput</h6>
                                <p class="timeline-text text-muted mb-1">Guru Matematika menginput nilai ujian kelas 3B</p>
                                <small class="text-muted">
                                    <i class="bx bx-time me-1"></i>5 jam yang lalu
                                </small>
                            </div>
                        </div>
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title mb-1">Jadwal pelajaran diperbarui</h6>
                                <p class="timeline-text text-muted mb-1">Jadwal kelas 2A untuk hari Senin telah diperbarui</p>
                                <small class="text-muted">
                                    <i class="bx bx-time me-1"></i>1 hari yang lalu
                                </small>
                            </div>
                        </div>
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title mb-1">Absensi harian</h6>
                                <p class="timeline-text text-muted mb-1">Tingkat kehadiran hari ini: 95% (285 dari 300 siswa)</p>
                                <small class="text-muted">
                                    <i class="bx bx-time me-1"></i>1 hari yang lalu
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="bx bx-history me-1"></i>Lihat Semua Aktivitas
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi & Pengumuman -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100 mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-info-circle me-2"></i>Informasi Lembaga
                    </h5>
                </div>
                <div class="card-body">
                    <div class="info-item d-flex align-items-center mb-3">
                        <div class="avatar-initial rounded bg-primary bg-opacity-10 me-3" style="width: 40px; height: 40px;">
                            <i class="bx bx-calendar text-primary"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Tahun Ajaran</h6>
                            <small class="text-muted">2024/2025 - Semester Genap</small>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-center mb-3">
                        <div class="avatar-initial rounded bg-success bg-opacity-10 me-3" style="width: 40px; height: 40px;">
                            <i class="bx bx-award text-success"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Status Akreditasi</h6>
                            <small class="text-muted">A (Amat Baik)</small>
                        </div>
                    </div>
                    <div class="info-item d-flex align-items-center mb-3">
                        <div class="avatar-initial rounded bg-info bg-opacity-10 me-3" style="width: 40px; height: 40px;">
                            <i class="bx bx-time text-info"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Jam Operasional</h6>
                            <small class="text-muted">07:00 - 15:00 WIB</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-bell me-2"></i>Pengumuman
                    </h5>
                </div>
                <div class="card-body">
                    <div class="announcement-item border-start border-4 border-primary ps-3 mb-3">
                        <h6 class="announcement-title mb-1">Ujian Tengah Semester</h6>
                        <p class="text-muted mb-1 small">Pelaksanaan UTS dimulai tanggal 15 Februari 2025</p>
                        <small class="text-primary">
                            <i class="bx bx-time me-1"></i>3 hari lagi
                        </small>
                    </div>
                    <div class="announcement-item border-start border-4 border-warning ps-3 mb-3">
                        <h6 class="announcement-title mb-1">Rapat Koordinasi Guru</h6>
                        <p class="text-muted mb-1 small">Minggu depan Senin pukul 13:00 di ruang guru</p>
                        <small class="text-warning">
                            <i class="bx bx-time me-1"></i>5 hari lagi
                        </small>
                    </div>
                    <div class="announcement-item border-start border-4 border-success ps-3">
                        <h6 class="announcement-title mb-1">Libur Nasional</h6>
                        <p class="text-muted mb-1 small">Tanggal 17 Februari libur Isra Mi'raj</p>
                        <small class="text-success">
                            <i class="bx bx-time me-1"></i>1 minggu lagi
                        </small>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="bx bx-list-ul me-1"></i>Lihat Semua
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
