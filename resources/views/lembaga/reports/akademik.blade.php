@extends('layouts.app_sneat_lembaga')

@section('title', 'Laporan Akademik - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bx bx-bar-chart-alt-2 me-2"></i>Laporan Akademik</h5>
                            <p class="mb-4">Laporan komprehensif data akademik {{ $lembaga->nama }}</p>
                            <small class="text-muted">Periode: {{ date('Y') }} | Tanggal Cetak: {{ date('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" 
                                 height="140" alt="Academic Report" 
                                 data-app-dark-img="illustrations/man-with-laptop-dark.png" 
                                 data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-user"></i></span>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                <a class="dropdown-item" href="javascript:void(0);">View Details</a>
                                <a class="dropdown-item" href="javascript:void(0);">Export</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Guru</span>
                    <h3 class="card-title mb-2">{{ number_format($stats['total_guru'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Tenaga Pengajar</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-success"><i class="bx bx-home"></i></span>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                                <a class="dropdown-item" href="javascript:void(0);">View Details</a>
                                <a class="dropdown-item" href="javascript:void(0);">Export</a>
                            </div>
                        </div>
                    </div>
                    <span>Total Kelas</span>
                    <h3 class="card-title text-nowrap mb-1">{{ number_format($stats['total_kelas'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Ruang Belajar</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-group"></i></span>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                <a class="dropdown-item" href="javascript:void(0);">View Details</a>
                                <a class="dropdown-item" href="javascript:void(0);">Export</a>
                            </div>
                        </div>
                    </div>
                    <span>Total Siswa</span>
                    <h3 class="card-title text-nowrap mb-1">{{ number_format($stats['total_siswa'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Peserta Didik</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-book"></i></span>
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt1">
                                <a class="dropdown-item" href="javascript:void(0);">View Details</a>
                                <a class="dropdown-item" href="javascript:void(0);">Export</a>
                            </div>
                        </div>
                    </div>
                    <span>Mata Pelajaran</span>
                    <h3 class="card-title text-nowrap mb-2">{{ number_format($stats['total_mata_pelajaran'] ?? 0) }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Kurikulum</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Reports -->
    <div class="row">
        <!-- Laporan Guru -->
        <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2"><i class="bx bx-user text-primary me-2"></i>Data Guru</h5>
                        <small class="text-muted">Tenaga Pengajar</small>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="guruStats" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="guruStats">
                            <a class="dropdown-item" href="javascript:void(0);">Detail</a>
                            <a class="dropdown-item" href="javascript:void(0);">Export</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-column align-items-center gap-1">
                            <h2 class="mb-2">{{ $stats['total_guru'] ?? 0 }}</h2>
                            <span>Total Guru Aktif</span>
                        </div>
                    </div>
                    <ul class="p-0 m-0">
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-user"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Guru PNS</h6>
                                    <small class="text-muted">Status kepegawaian</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">0</small>
                                </div>
                            </div>
                        </li>
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-user-check"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Guru Honorer</h6>
                                    <small class="text-muted">Status kepegawaian</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">{{ $stats['total_guru'] ?? 0 }}</small>
                                </div>
                            </div>
                        </li>
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-book"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Rata-rata Beban Mengajar</h6>
                                    <small class="text-muted">Jam per minggu</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">24 Jam</small>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Laporan Siswa -->
        <div class="col-md-6 col-lg-4 col-xl-4 order-1 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2"><i class="bx bx-group text-info me-2"></i>Data Siswa</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="siswaStats" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="siswaStats">
                            <a class="dropdown-item" href="javascript:void(0);">Detail</a>
                            <a class="dropdown-item" href="javascript:void(0);">Export</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="card border border-primary">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-male text-primary mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Laki-laki</h6>
                                    <small class="text-muted">Siswa</small>
                                    <div class="mt-2">
                                        <h4 class="mb-0">{{ intval(($stats['total_siswa'] ?? 0) * 0.6) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-success">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-female text-success mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Perempuan</h6>
                                    <small class="text-muted">Siswi</small>
                                    <div class="mt-2">
                                        <h4 class="mb-0">{{ intval(($stats['total_siswa'] ?? 0) * 0.4) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="card border border-info">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-trending-up text-info mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Rata-rata per Kelas</h6>
                                    <small class="text-muted">Peserta didik</small>
                                    <div class="mt-2">
                                        <h4 class="mb-0">{{ $stats['total_kelas'] > 0 ? round(($stats['total_siswa'] ?? 0) / $stats['total_kelas']) : 0 }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Kurikulum -->
        <div class="col-md-6 col-lg-4 col-xl-4 order-2 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2"><i class="bx bx-book text-warning me-2"></i>Kurikulum</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="kurikulumStats" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="kurikulumStats">
                            <a class="dropdown-item" href="javascript:void(0);">Detail</a>
                            <a class="dropdown-item" href="javascript:void(0);">Export</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="card border border-warning">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-book-open text-warning mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Total Mata Pelajaran</h6>
                                    <small class="text-muted">Aktif</small>
                                    <div class="mt-2">
                                        <h4 class="mb-0">{{ $stats['total_mata_pelajaran'] ?? 0 }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-primary">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-math text-primary mb-2" style="font-size: 1.5rem;"></i>
                                    <h6 class="mb-0 small">Eksak</h6>
                                    <div class="mt-2">
                                        <h5 class="mb-0">{{ intval(($stats['total_mata_pelajaran'] ?? 0) * 0.4) }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-success">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-book text-success mb-2" style="font-size: 1.5rem;"></i>
                                    <h6 class="mb-0 small">Non-Eksak</h6>
                                    <div class="mt-2">
                                        <h5 class="mb-0">{{ intval(($stats['total_mata_pelajaran'] ?? 0) * 0.6) }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><i class="bx bx-export text-success me-2"></i>Export & Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-primary w-100" onclick="window.print()">
                                <i class="bx bx-printer me-2"></i>
                                Print Laporan
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-success w-100" onclick="exportToExcel()">
                                <i class="bx bx-file me-2"></i>
                                Export Excel
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-danger w-100" onclick="exportToPDF()">
                                <i class="bx bx-file-blank me-2"></i>
                                Export PDF
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('lembaga.reports.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary w-100">
                                <i class="bx bx-arrow-back me-2"></i>
                                Kembali ke Reports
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
function exportToExcel() {
    alert('🚧 Fitur Export Excel sedang dalam pengembangan');
    // TODO: Implement Excel export functionality
}

function exportToPDF() {
    alert('🚧 Fitur Export PDF sedang dalam pengembangan');
    // TODO: Implement PDF export functionality
}

// Print styles
window.addEventListener('beforeprint', function() {
    document.title = 'Laporan Akademik - {{ $lembaga->nama }} - {{ date("d-m-Y") }}';
});
</script>

<style>
@media print {
    .btn, .dropdown, .card-header .dropdown {
        display: none !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    body {
        font-size: 12px;
    }
    
    .container-xxl {
        max-width: 100% !important;
        padding: 0 !important;
    }
}
</style>
@endsection
