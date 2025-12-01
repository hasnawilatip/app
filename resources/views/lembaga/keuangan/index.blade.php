@extends('layouts.app_sneat_lembaga')

@section('title', 'Keuangan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Manajemen Keuangan</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('lembaga.dashboard', ['lembaga' => $lembaga->id]) }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Keuangan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- SPP Management -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-money-check-alt text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">SPP</h5>
                    <p class="card-text text-muted">
                        Kelola data SPP dan tarifnya.
                    </p>
                    <a href="{{ route('lembaga.financial.spp.index', ['lembaga' => $lembaga->id]) }}" 
                       class="btn btn-primary">
                        <i class="fas fa-cog me-2"></i>Kelola SPP
                    </a>
                </div>
            </div>
        </div>

        <!-- Tagihan Management -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-warning">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-file-invoice text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Tagihan</h5>
                    <p class="card-text text-muted">
                        Kelola tagihan siswa dan monitoring pembayaran.
                    </p>
                    <a href="{{ route('lembaga.financial.tagihan.index', ['lembaga' => $lembaga->id]) }}" 
                       class="btn btn-warning">
                        <i class="fas fa-list me-2"></i>Kelola Tagihan
                    </a>
                </div>
            </div>
        </div>

        <!-- Pembayaran Management -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-success">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-receipt text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Pembayaran</h5>
                    <p class="card-text text-muted">
                        Kelola data pembayaran dan kwitansi.
                    </p>
                    <a href="{{ route('lembaga.financial.pembayaran.index', ['lembaga' => $lembaga->id]) }}" 
                       class="btn btn-success">
                        <i class="fas fa-cash-register me-2"></i>Kelola Pembayaran
                    </a>
                </div>
            </div>
        </div>

        <!-- Jenis Biaya Management -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-info">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-tags text-info" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Jenis Biaya</h5>
                    <p class="card-text text-muted">
                        Kelola jenis-jenis biaya sekolah.
                    </p>
                    <a href="{{ route('lembaga.financial.jenis-biaya.index', ['lembaga' => $lembaga->id]) }}" 
                       class="btn btn-info">
                        <i class="fas fa-plus-circle me-2"></i>Kelola Biaya
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Keuangan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-secondary">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-chart-pie text-secondary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="card-title">Laporan Keuangan</h5>
                    <p class="card-text text-muted">
                        Lihat laporan dan analisis keuangan.
                    </p>
                    <a href="{{ route('lembaga.reports.keuangan', ['lembaga' => $lembaga->id]) }}" 
                       class="btn btn-secondary">
                        <i class="fas fa-chart-line me-2"></i>Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-area me-2"></i>
                        Ringkasan Keuangan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h4 class="text-primary mb-1">Rp {{ number_format(\DB::table('spp')->sum('nominal'), 0, ',', '.') }}</h4>
                                <small class="text-muted">Total SPP Terdaftar</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h4 class="text-warning mb-1">Rp {{ number_format(\DB::table('tagihans')->sum('total_tagihan'), 0, ',', '.') }}</h4>
                                <small class="text-muted">Total Tagihan</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h4 class="text-success mb-1">Rp {{ number_format(\DB::table('pembayarans')->sum('jumlah_bayar'), 0, ',', '.') }}</h4>
                                <small class="text-muted">Total Pembayaran</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 bg-light">
                                <h4 class="text-info mb-1">{{ \DB::table('biayas')->count() }}</h4>
                                <small class="text-muted">Jenis Biaya</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.border-primary {
    border-color: #0d6efd !important;
}

.border-warning {
    border-color: #ffc107 !important;
}

.border-success {
    border-color: #198754 !important;
}

.border-info {
    border-color: #0dcaf0 !important;
}

.border-secondary {
    border-color: #6c757d !important;
}

.btn {
    border-radius: 0.375rem;
    padding: 0.5rem 1rem;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1);
}
</style>
@endpush
