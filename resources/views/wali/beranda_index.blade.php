@extends('layouts.app_sneat_wali')

@section('title', 'Dashboard Wali Murid')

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
                            Portal wali murid untuk memantau perkembangan putra/putri Anda.<br>
                            <small class="text-muted">Pantau nilai, absensi, dan komunikasi dengan guru secara real-time</small>
                        </p>
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-comments"></i> Hubungi Guru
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
                                <i class="fas fa-user-graduate"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Siswa</span>
                        <h3 class="card-title mb-0">{{ $siswa_count ?? 0 }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="avatar mx-auto mb-2">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="fas fa-bell"></i>
                            </span>
                        </div>
                        <span class="fw-semibold d-block mb-1">Notifikasi</span>
                        <h3 class="card-title mb-0">{{ $notifications_count ?? 0 }}</h3>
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
                        <i class="fas fa-calendar-check rounded bg-label-info p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Kehadiran</span>
                <h3 class="card-title mb-2">{{ $kehadiran_rata_rata ?? '85' }}%</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Rata-rata kehadiran
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card secondary card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-star rounded bg-label-secondary p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Nilai Rata-rata</span>
                <h3 class="card-title mb-2">{{ $nilai_rata_rata ?? '82' }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-arrow-up"></i> 
                    Performa bagus
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card warning card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-tasks rounded bg-label-warning p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Tugas</span>
                <h3 class="card-title mb-2">{{ $tugas_pending ?? '3' }}</h3>
                <small class="text-warning fw-semibold">
                    <i class="fas fa-clock"></i> 
                    Menunggu dikerjakan
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
        <div class="card stats-card danger card-hover">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <i class="fas fa-money-bill-wave rounded bg-label-danger p-2"></i>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">SPP</span>
                <h3 class="card-title mb-2">{{ $spp_status ?? 'Lunas' }}</h3>
                <small class="text-success fw-semibold">
                    <i class="fas fa-check"></i> 
                    Status pembayaran
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Information -->
<div class="row mb-4">
    <!-- Data Siswa -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Data Siswa</h5>
                </div>
            </div>
            <div class="card-body">
                @if(!empty($siswa_data))
                    @foreach($siswa_data as $siswa)
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar me-3">
                            <span class="avatar-initial rounded-circle bg-label-primary">
                                {{ substr($siswa->nama ?? 'N', 0, 1) }}
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">{{ $siswa->nama }}</h6>
                                    <small class="text-muted">{{ $siswa->kelasRelation->nama ?? 'Kelas tidak diset' }}</small>
                                </div>
                                <span class="badge bg-label-success">Aktif</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-user-graduate text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">Belum ada data siswa</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Jadwal Hari Ini -->
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Jadwal Hari Ini</h5>
                </div>
            </div>
            <div class="card-body">
                @if(!empty($jadwal_hari_ini))
                    @foreach($jadwal_hari_ini as $jadwal)
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-{{ $loop->iteration % 3 == 0 ? 'primary' : ($loop->iteration % 2 == 0 ? 'success' : 'warning') }}">
                                <i class="fas fa-book"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">{{ $jadwal->mata_pelajaran }}</h6>
                            <small class="text-muted">{{ $jadwal->waktu }}</small>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">Tidak ada jadwal hari ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pengumuman -->
    <div class="col-md-12 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">Pengumuman</h5>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="pengumumanList" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="pengumumanList">
                        <a class="dropdown-item" href="#">Lihat Semua</a>
                        <a class="dropdown-item" href="#">Tandai Dibaca</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <h6 class="alert-heading">Selamat Datang!</h6>
                    <p class="mb-0">Gunakan dashboard ini untuk memantau perkembangan akademik putra/putri Anda.</p>
                </div>
                
                <div class="alert alert-warning mb-3">
                    <h6 class="alert-heading">Reminder SPP</h6>
                    <p class="mb-0">Jangan lupa untuk melakukan pembayaran SPP bulan ini sebelum tanggal 10.</p>
                </div>

                @if(!empty($pengumuman))
                    @foreach($pengumuman as $announcement)
                    <div class="alert alert-secondary mb-2">
                        <h6 class="alert-heading">{{ $announcement->judul }}</h6>
                        <p class="mb-0">{{ Str::limit($announcement->isi, 100) }}</p>
                        <small class="text-muted">{{ $announcement->tanggal }}</small>
                    </div>
                    @endforeach
                @endif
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
                    Menu Wali Murid
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="{{ route('wali.siswa.index') }}" class="btn btn-outline-primary w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-user-graduate mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Data Siswa</span>
                            <small class="text-muted">Lihat profil siswa</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-success w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-chart-line mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Nilai & Rapor</span>
                            <small class="text-muted">Monitoring akademik</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-info w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-calendar-check mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Absensi</span>
                            <small class="text-muted">Riwayat kehadiran</small>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-warning w-100 quick-action-btn d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-money-bill-wave mb-2" style="font-size: 2rem;"></i>
                            <span class="fw-semibold">Keuangan</span>
                            <small class="text-muted">SPP & pembayaran</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Communication Row -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-comments me-2"></i>
                    Komunikasi & Informasi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-envelope mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Pesan Guru</span>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-bullhorn mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Pengumuman</span>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-calendar-alt mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Jadwal Pelajaran</span>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-secondary w-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-user-circle mb-2" style="font-size: 1.5rem;"></i>
                            <span class="fw-semibold small">Profil</span>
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
    
    console.log('Wali Murid Dashboard loaded with enhanced animations');
});
</script>
@endpush
