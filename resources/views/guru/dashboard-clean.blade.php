@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')
<div class="row">
    <!-- Welcome Card -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selamat Datang {{ Auth::user()->name ?? 'Guru' }}! 🎉</h5>
                        <p class="mb-4">
                            Hari ini adalah <strong>{{ \Carbon\Carbon::now()->format('l, d F Y') }}</strong>.
                            Anda memiliki <span class="fw-bold text-primary">{{ count($jadwal_hari_ini) }} jadwal</span> mengajar hari ini.
                        </p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Lihat Jadwal</a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img src="{{ asset('sneat') }}/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png" />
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
                        <i class="bx bx-group" style="font-size: 2rem; color: #696cff;"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Kelas</span>
                <h3 class="card-title mb-2">{{ $statistics['total_kelas'] }}</h3>
                <small class="text-success fw-semibold">
                    <i class="bx bx-up-arrow-alt"></i> Kelas Aktif
                </small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="bx bx-user" style="font-size: 2rem; color: #03c3ec;"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Siswa</span>
                <h3 class="card-title mb-2">{{ $statistics['total_siswa'] }}</h3>
                <small class="text-success fw-semibold">
                    <i class="bx bx-up-arrow-alt"></i> Siswa Aktif
                </small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="bx bx-book" style="font-size: 2rem; color: #ff3e1d;"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Mata Pelajaran</span>
                <h3 class="card-title mb-2">{{ $statistics['total_mapel'] }}</h3>
                <small class="text-success fw-semibold">
                    <i class="bx bx-up-arrow-alt"></i> Mapel Diampu
                </small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="bx bx-time" style="font-size: 2rem; color: #ffab00;"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Jadwal Hari Ini</span>
                <h3 class="card-title mb-2">{{ count($jadwal_hari_ini) }}</h3>
                <small class="text-success fw-semibold">
                    <i class="bx bx-up-arrow-alt"></i> Jadwal Aktif
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row">
    <!-- Jadwal Hari Ini -->
    <div class="col-md-6 col-lg-4 order-1 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Jadwal Hari Ini</h5>
                    <small class="text-muted">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</small>
                </div>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="orederStatistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
                        <a class="dropdown-item" href="#">Lihat Semua</a>
                        <a class="dropdown-item" href="#">Refresh</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2">{{ count($jadwal_hari_ini) }}</h2>
                        <span>Jadwal</span>
                    </div>
                </div>
                <ul class="p-0 m-0">
                    @foreach($jadwal_hari_ini as $jadwal)
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-time"></i>
                            </span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $jadwal['waktu'] }}</h6>
                                <small class="text-muted d-block mb-1">{{ $jadwal['mata_pelajaran'] }}</small>
                                <small class="text-muted">{{ $jadwal['kelas'] }} • {{ $jadwal['ruangan'] }}</small>
                            </div>
                            <div class="user-progress">
                                <small class="fw-semibold">Aktif</small>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Tugas Terbaru -->
    <div class="col-md-6 col-lg-4 order-2 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">Tugas Terbaru</h5>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
                        <a class="dropdown-item" href="#">Tambah Tugas</a>
                        <a class="dropdown-item" href="#">Lihat Semua</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @foreach($tugas_terbaru as $tugas)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column">
                        <h6 class="mb-1">{{ $tugas['judul'] }}</h6>
                        <small class="text-muted">{{ $tugas['kelas'] }}</small>
                        <small class="text-muted">Deadline: {{ $tugas['deadline'] }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-label-{{ $tugas['status'] == 'Aktif' ? 'success' : 'warning' }}">{{ $tugas['status'] }}</span>
                    </div>
                </div>
                @if(!$loop->last)
                <hr class="my-3">
                @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-6 col-lg-4 order-3 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title m-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row gy-3">
                    <div class="col-6">
                        <a href="#" class="btn btn-outline-primary w-100">
                            <i class="bx bx-task me-1"></i>
                            <span>Buat Tugas</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-outline-info w-100">
                            <i class="bx bx-user-check me-1"></i>
                            <span>Absensi</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-outline-success w-100">
                            <i class="bx bx-check-circle me-1"></i>
                            <span>Input Nilai</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-outline-warning w-100">
                            <i class="bx bx-calendar me-1"></i>
                            <span>Jadwal</span>
                        </a>
                    </div>
                    <div class="col-12">
                        <a href="#" class="btn btn-primary w-100">
                            <i class="bx bx-book me-1"></i>
                            <span>Kelola Mata Pelajaran</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Activity Timeline -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card">
            <h5 class="card-header">Aktivitas Terbaru</h5>
            <div class="card-body">
                <ul class="timeline">
                    <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point timeline-point-primary"></span>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Tugas Matematika Bab 1 telah dibuat</h6>
                                <small class="text-muted">2 jam yang lalu</small>
                            </div>
                            <p class="mb-2">Tugas untuk kelas X IPA 1 dengan deadline 15 Agustus 2025</p>
                        </div>
                    </li>
                    <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point timeline-point-info"></span>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Absensi kelas X IPA 2 telah diinput</h6>
                                <small class="text-muted">4 jam yang lalu</small>
                            </div>
                            <p class="mb-2">25 siswa hadir, 2 siswa izin untuk mata pelajaran Bahasa Indonesia</p>
                        </div>
                    </li>
                    <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point timeline-point-success"></span>
                        <div class="timeline-event">
                            <div class="timeline-header mb-1">
                                <h6 class="mb-0">Nilai UTS telah diinput</h6>
                                <small class="text-muted">1 hari yang lalu</small>
                            </div>
                            <p class="mb-0">Nilai UTS untuk 3 kelas telah berhasil diinput ke sistem</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-js')
<script>
    // Add any custom JavaScript here
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize any interactive components
    });
</script>
@endsection
