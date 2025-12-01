@extends('layouts.app_sneat_lembaga')

@section('title', 'SPP')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-credit-card me-2"></i>
                        Manajemen SPP (Sumbangan Pembinaan Pendidikan)
                    </h5>
                    <a href="{{ route('lembaga.financial.spp.create', $lembaga->id) }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>Atur SPP
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Coming Soon Notice -->
    <div class="row">
        <div class="col-12">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="bx bx-credit-card display-1 text-primary"></i>
                    </div>
                    <h4 class="text-primary mb-3">Manajemen SPP</h4>
                    <p class="text-muted mb-4">
                        Fitur ini akan memungkinkan Anda untuk:<br>
                        • Mengatur nominal SPP per kelas dan tingkat<br>
                        • Membuat tagihan SPP otomatis bulanan<br>
                        • Monitoring pembayaran dan tunggakan<br>
                        • Laporan keuangan SPP lengkap
                    </p>
                    <div class="alert alert-info d-inline-block">
                        <i class="bx bx-info-circle me-2"></i>
                        Segera hadir! Sistem SPP terintegrasi dengan pembayaran digital
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('lembaga.dashboard', $lembaga->id) }}" class="btn btn-outline-primary me-2">
                            <i class="bx bx-arrow-back me-1"></i>Kembali ke Dashboard
                        </a>
                        <a href="{{ route('lembaga.financial.jenis-biaya.index', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-money-withdraw me-1"></i>Kelola Jenis Biaya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Preview -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <i class="bx bx-cog text-primary fs-1 mb-3"></i>
                    <h6 class="text-primary">Pengaturan Fleksibel</h6>
                    <p class="text-muted small mb-0">
                        Atur nominal SPP berbeda untuk setiap kelas dan tingkat pendidikan
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body text-center">
                    <i class="bx bx-calendar text-success fs-1 mb-3"></i>
                    <h6 class="text-success">Tagihan Otomatis</h6>
                    <p class="text-muted small mb-0">
                        Sistem akan membuat tagihan SPP secara otomatis setiap bulan
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-body text-center">
                    <i class="bx bx-bar-chart text-info fs-1 mb-3"></i>
                    <h6 class="text-info">Laporan Lengkap</h6>
                    <p class="text-muted small mb-0">
                        Monitor pembayaran, tunggakan, dan analisis keuangan secara real-time
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .display-1 {
        font-size: 6rem;
        opacity: 0.7;
    }
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-2px);
    }
</style>
@endpush
