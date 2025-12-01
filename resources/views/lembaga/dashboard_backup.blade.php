@extends('layouts.app_sneat_lembaga')

@section('content')
    <!-- Welcome Card -->
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang {{ Auth::user()->name }}! 🎉</h5>
                            <p class="mb-4">
                                Anda masuk sebagai admin <span class="fw-bold">{{ $lembaga->nama }}</span><br>
                                <small class="text-muted">{{ $lembaga->jenis }} - {{ $lembaga->yayasan->nama ?? 'Yayasan' }}</small>
                            </p>
                            <a href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-sm btn-outline-primary">Tambah Siswa Baru</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('sneat/assets/img/illustrations/man-with-laptop-light.png') }}"
                                height="140" alt="View Badge User"
                                data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png">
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
                                <i class="bx bx-user"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt1">
                                <a class="dropdown-item" href="{{ route('lembaga.users.siswa.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                                <a class="dropdown-item" href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}">Tambah Siswa</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Siswa</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['total_siswa'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Siswa Aktif</small>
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
                            <button class="btn p-0" type="button" id="cardOpt2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt2">
                                <a class="dropdown-item" href="{{ route('lembaga.users.guru.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                                <a class="dropdown-item" href="{{ route('lembaga.users.guru.create', ['lembaga' => $lembaga->id]) }}">Tambah Guru</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Guru</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['total_guru'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Guru Aktif</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial bg-warning rounded">
                                <i class="bx bx-home"></i>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                <a class="dropdown-item" href="{{ route('lembaga.academic.kelas.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                                <a class="dropdown-item" href="{{ route('lembaga.academic.kelas.create', ['lembaga' => $lembaga->id]) }}">Tambah Kelas</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Kelas</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['total_kelas'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Kelas Aktif</small>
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
                            <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                <a class="dropdown-item" href="{{ route('lembaga.academic.mata-pelajaran.index', ['lembaga' => $lembaga->id]) }}">Lihat Detail</a>
                                <a class="dropdown-item" href="{{ route('lembaga.academic.mata-pelajaran.create', ['lembaga' => $lembaga->id]) }}">Tambah Mata Pelajaran</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Mata Pelajaran</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['total_mata_pelajaran'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Mapel Aktif</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Data -->
    <div class="row">
        <!-- Students per Class Chart -->
        <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Siswa per Kelas</h5>
                        <small class="text-muted">Distribusi siswa</small>
                    </div>
                </div>
                <div class="card-body">
                    <div id="kelasChart"></div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-md-6 col-lg-8 order-1 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Aktivitas Terbaru</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="recentActivity" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="recentActivity">
                            <a class="dropdown-item" href="#">Lihat Semua</a>
                            <a class="dropdown-item" href="#">Refresh</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                        @forelse($recentGuru as $guru)
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <div class="avatar-initial bg-success rounded">
                                    <i class="bx bx-user"></i>
                                </div>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">{{ $guru->nama }}</h6>
                                    <small class="text-muted d-block mb-1">Guru baru ditambahkan</small>
                                </div>
                                <div class="user-progress d-flex align-items-center gap-1">
                                    <small class="fw-semibold">{{ $guru->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="text-center text-muted py-3">
                            <i class="bx bx-info-circle"></i> Belum ada aktivitas terbaru
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Classes -->
    <div class="row">
        <!-- Quick Actions -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                            <i class="bx bx-user-plus me-2"></i>Tambah Siswa Baru
                        </a>
                        <a href="{{ route('lembaga.users.guru.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-success">
                            <i class="bx bx-group me-2"></i>Tambah Guru Baru
                        </a>
                        <a href="{{ route('lembaga.academic.kelas.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-warning">
                            <i class="bx bx-home me-2"></i>Buat Kelas Baru
                        </a>
                        <a href="{{ route('lembaga.users.buku-induk.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-info">
                            <i class="bx bx-book me-2"></i>Kelola Buku Induk
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Classes -->
        <div class="col-md-6 col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0">Kelas Terbaru</h5>
                    <a href="{{ route('lembaga.academic.kelas.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>Kelas</th>
                                    <th>Wali Kelas</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Jumlah Siswa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentKelas as $kelas)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <div class="avatar-initial bg-label-primary rounded">
                                                    {{ $kelas->tingkat }}
                                                </div>
                                            </div>
                                            {{ $kelas->nama }}
                                        </div>
                                    </td>
                                    <td>{{ $kelas->waliKelas->nama ?? 'Belum ditentukan' }}</td>
                                    <td>{{ $kelas->tahunAjaran->nama ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-label-info">{{ $kelas->siswa_count ?? 0 }} siswa</span>
                                    </td>
                                    <td>
                                        @if($kelas->status)
                                            <span class="badge bg-label-success">Aktif</span>
                                        @else
                                            <span class="badge bg-label-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        <i class="bx bx-info-circle"></i> Belum ada kelas yang dibuat
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Cards -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">Informasi Lembaga</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="mb-2"><strong>Nama:</strong> {{ $lembaga->nama }}</p>
                            <p class="mb-2"><strong>Jenis:</strong> {{ $lembaga->jenis }}</p>
                            <p class="mb-2"><strong>Kepala Sekolah:</strong> {{ $lembaga->kepala_sekolah ?? '-' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-2"><strong>Telepon:</strong> {{ $lembaga->phone ?? '-' }}</p>
                            <p class="mb-2"><strong>Email:</strong> {{ $lembaga->email ?? '-' }}</p>
                            <p class="mb-2"><strong>Status:</strong> 
                                @if($lembaga->status)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <p class="mb-0"><strong>Alamat:</strong> {{ $lembaga->alamat }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0">Pengumuman</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading">Selamat datang di Sistem Manajemen Madrasah!</h6>
                        <p class="mb-0">Gunakan menu di sebelah kiri untuk mengelola data akademik, siswa, guru, dan keuangan lembaga Anda.</p>
                    </div>
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">Tips</h6>
                        <p class="mb-0">Pastikan untuk selalu memperbarui data siswa dan mengisi buku induk untuk setiap siswa baru.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
});
</script>
@endpush
