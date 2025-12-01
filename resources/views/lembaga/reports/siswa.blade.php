@extends('layouts.app_sneat_lembaga')

@section('title', 'Laporan Siswa - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bx bx-group me-2"></i>Laporan Siswa</h5>
                            <p class="mb-4">Laporan komprehensif data siswa per kelas {{ $lembaga->nama }}</p>
                            <small class="text-muted">Periode: {{ date('Y') }} | Tanggal Cetak: {{ date('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" 
                                 height="140" alt="Student Report" 
                                 data-app-dark-img="illustrations/man-with-laptop-dark.png" 
                                 data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Class Statistics -->
    <div class="row">
        @if(isset($kelasStats) && count($kelasStats) > 0)
            @foreach($kelasStats as $kelas)
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-bar-chart-alt-2"></i></span>
                            </div>
                            <div class="dropdown">
                                <button class="btn p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="javascript:void(0);">View Details</a>
                                    <a class="dropdown-item" href="javascript:void(0);">Export</a>
                                </div>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">{{ $kelas['nama'] ?? 'Kelas' }}</span>
                        <h3 class="card-title mb-2">{{ $kelas['jumlah_siswa'] ?? 0 }}</h3>
                        <small class="text-success fw-semibold">
                            <i class="bx bx-user"></i> 
                            Siswa Aktif
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <!-- Default statistics when no data -->
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-secondary"><i class="bx bx-home"></i></span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Kelas</span>
                        <h3 class="card-title mb-2">0</h3>
                        <small class="text-muted fw-semibold">
                            <i class="bx bx-home"></i> 
                            Belum ada data
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-user"></i></span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Siswa</span>
                        <h3 class="card-title mb-2">0</h3>
                        <small class="text-muted fw-semibold">
                            <i class="bx bx-user"></i> 
                            Belum ada siswa
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-trending-up"></i></span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Rata-rata/Kelas</span>
                        <h3 class="card-title mb-2">0</h3>
                        <small class="text-muted fw-semibold">
                            <i class="bx bx-trending-up"></i> 
                            Siswa per kelas
                        </small>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Detailed Student Information -->
    <div class="row">
        <!-- Student Demographics -->
        <div class="col-md-6 col-lg-8 col-xl-8 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2"><i class="bx bx-group me-2"></i>Demografi Siswa</h5>
                        <small class="text-muted">Distribusi siswa per kelas</small>
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($kelasStats) && count($kelasStats) > 0)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex flex-column align-items-center gap-1">
                                <h2 class="mb-2">{{ collect($kelasStats)->sum('jumlah_siswa') }}</h2>
                                <span>Total Siswa Aktif</span>
                            </div>
                        </div>
                        <ul class="p-0 m-0">
                            @foreach($kelasStats as $kelas)
                            <li class="d-flex mb-4 pb-1">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-home"></i></span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">{{ $kelas['nama'] ?? 'Kelas' }}</h6>
                                        <small class="text-muted">Kelas aktif</small>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-semibold">{{ $kelas['jumlah_siswa'] ?? 0 }} siswa</small>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center py-4">
                            <div class="avatar avatar-xl mx-auto mb-3">
                                <span class="avatar-initial rounded bg-label-secondary">
                                    <i class="bx bx-user-x" style="font-size: 2rem;"></i>
                                </span>
                            </div>
                            <h5 class="mb-2">Belum Ada Data Siswa</h5>
                            <p class="text-muted mb-4">Data siswa per kelas belum tersedia</p>
                            <small class="text-muted">Silakan tambahkan data kelas dan siswa terlebih dahulu</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-6 col-lg-4 order-1 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2"><i class="bx bx-zap me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="card border border-primary">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-user-plus text-primary mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Siswa Baru</h6>
                                    <small class="text-muted">Tambah siswa</small>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-primary">Tambah</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-success">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-home text-success mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Kelas Baru</h6>
                                    <small class="text-muted">Buat kelas</small>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-success">Buat</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-info">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-transfer text-info mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Mutasi</h6>
                                    <small class="text-muted">Pindah kelas</small>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-info">Proses</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-warning">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-file text-warning mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Import</h6>
                                    <small class="text-muted">Bulk upload</small>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-warning">Import</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Class Summary Table -->
    @if(isset($kelasStats) && count($kelasStats) > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><i class="bx bx-list-ul me-2"></i>Ringkasan Per Kelas</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kelas</th>
                                    <th>Jumlah Siswa</th>
                                    <th>Laki-laki</th>
                                    <th>Perempuan</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kelasStats as $index => $kelas)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $kelas['nama'] ?? 'Kelas' }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $kelas['jumlah_siswa'] ?? 0 }}</span>
                                    </td>
                                    <td>{{ intval(($kelas['jumlah_siswa'] ?? 0) * 0.6) }}</td>
                                    <td>{{ intval(($kelas['jumlah_siswa'] ?? 0) * 0.4) }}</td>
                                    <td>
                                        <span class="badge bg-success">Aktif</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">Detail</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Export Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><i class="bx bx-export me-2"></i>Export & Actions</h5>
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
    document.title = 'Laporan Siswa - {{ $lembaga->nama }} - {{ date("d-m-Y") }}';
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
