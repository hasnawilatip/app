@extends('layouts.app_sneat_lembaga')

@section('title', 'Laporan Keuangan - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bx bx-money me-2"></i>Laporan Keuangan</h5>
                            <p class="mb-4">Laporan komprehensif data keuangan {{ $lembaga->nama }}</p>
                            <small class="text-muted">Periode: {{ date('Y') }} | Tanggal Cetak: {{ date('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" 
                                 height="140" alt="Financial Report" 
                                 data-app-dark-img="illustrations/man-with-laptop-dark.png" 
                                 data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Statistics -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-wallet"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total SPP</span>
                    <h3 class="card-title mb-2">Rp {{ number_format($stats['total_spp'] ?? 0, 0, ',', '.') }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> Sumbangan Pembinaan Pendidikan</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-time"></i></span>
                        </div>
                    </div>
                    <span>Total Tagihan</span>
                    <h3 class="card-title text-nowrap mb-1">Rp {{ number_format($stats['total_tagihan'] ?? 0, 0, ',', '.') }}</h3>
                    <small class="text-warning fw-semibold"><i class="bx bx-time"></i> Outstanding</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle"></i></span>
                        </div>
                    </div>
                    <span>Total Pembayaran</span>
                    <h3 class="card-title text-nowrap mb-1">Rp {{ number_format($stats['total_pembayaran'] ?? 0, 0, ',', '.') }}</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-check"></i> Terbayar</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-receipt"></i></span>
                        </div>
                    </div>
                    <span>Total Biaya Lain</span>
                    <h3 class="card-title text-nowrap mb-2">Rp {{ number_format($stats['total_biaya'] ?? 0, 0, ',', '.') }}</h3>
                    <small class="text-info fw-semibold"><i class="bx bx-receipt"></i> Operasional</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Analysis -->
    <div class="row">
        <!-- Cash Flow -->
        <div class="col-md-6 col-lg-8 col-xl-8 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2"><i class="bx bx-line-chart me-2"></i>Analisis Arus Kas</h5>
                        <small class="text-muted">Perbandingan Pemasukan vs Pengeluaran</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-column align-items-center gap-1">
                            <h2 class="mb-2 text-success">{{ number_format((($stats['total_pembayaran'] ?? 0) / max(($stats['total_tagihan'] ?? 1), 1)) * 100, 1) }}%</h2>
                            <span>Tingkat Pembayaran</span>
                        </div>
                    </div>
                    <ul class="p-0 m-0">
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-trending-up"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Pemasukan (Pembayaran)</h6>
                                    <small class="text-muted">Total dana masuk</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">Rp {{ number_format($stats['total_pembayaran'] ?? 0, 0, ',', '.') }}</small>
                                </div>
                            </div>
                        </li>
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-time-five"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Tagihan Outstanding</h6>
                                    <small class="text-muted">Belum terbayar</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">Rp {{ number_format(($stats['total_tagihan'] ?? 0) - ($stats['total_pembayaran'] ?? 0), 0, ',', '.') }}</small>
                                </div>
                            </div>
                        </li>
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-receipt"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Biaya Operasional</h6>
                                    <small class="text-muted">Pengeluaran lain</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">Rp {{ number_format($stats['total_biaya'] ?? 0, 0, ',', '.') }}</small>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="col-md-6 col-lg-4 order-1 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2"><i class="bx bx-bar-chart-alt-2 me-2"></i>Ringkasan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="card border border-success">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-check-circle text-success mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Dana Terkumpul</h6>
                                    <small class="text-muted">Total pembayaran</small>
                                    <div class="mt-2">
                                        <h5 class="mb-0">Rp {{ number_format($stats['total_pembayaran'] ?? 0, 0, ',', '.') }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="card border border-warning">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-time text-warning mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Sisa Tagihan</h6>
                                    <small class="text-muted">Belum terbayar</small>
                                    <div class="mt-2">
                                        <h5 class="mb-0">Rp {{ number_format(($stats['total_tagihan'] ?? 0) - ($stats['total_pembayaran'] ?? 0), 0, ',', '.') }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="card border border-info">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-trending-up text-info mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Tingkat Koleksi</h6>
                                    <small class="text-muted">Payment rate</small>
                                    <div class="mt-2">
                                        <h5 class="mb-0">{{ number_format((($stats['total_pembayaran'] ?? 0) / max(($stats['total_tagihan'] ?? 1), 1)) * 100, 1) }}%</h5>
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
    document.title = 'Laporan Keuangan - {{ $lembaga->nama }} - {{ date("d-m-Y") }}';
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
