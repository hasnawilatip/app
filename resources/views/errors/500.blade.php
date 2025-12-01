@extends('admin.layouts.app')

@section('title', 'Kesalahan Server')

@section('content')
<div class="container-xxl container-p-y">
    <div class="misc-wrapper">
        <h1 class="mb-2 mx-2" style="font-size: 6rem;">500</h1>
        <h4 class="mb-2">Kesalahan Server! ⚠️</h4>
        <p class="mb-4 mx-2">
            {{ $message ?? 'Terjadi kesalahan pada server. Tim kami sedang memperbaikinya.' }}
        </p>
        
        @if(isset($error_code))
            <div class="alert alert-danger" role="alert">
                <strong>Kode Error:</strong> {{ $error_code }}
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-primary me-2">
                <i class="bx bx-home-alt me-2"></i>
                Kembali ke Dashboard
            </a>
            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-2"></i>
                Kembali
            </a>
            <button onclick="location.reload()" class="btn btn-outline-primary">
                <i class="bx bx-refresh me-2"></i>
                Muat Ulang
            </button>
        </div>

        <div class="mt-4">
            <img src="{{ asset('assets/img/illustrations/page-misc-error-light.png') }}" 
                 alt="page-misc-error-light" 
                 width="500" 
                 class="img-fluid"
                 data-app-dark-img="illustrations/page-misc-error-dark.png"
                 data-app-light-img="illustrations/page-misc-error-light.png">
        </div>

        <div class="mt-4">
            <div class="alert alert-warning">
                <i class="bx bx-error-circle me-2"></i>
                <strong>Langkah Selanjutnya:</strong>
                <ul class="mt-2 mb-0 text-start">
                    <li>Coba muat ulang halaman</li>
                    <li>Cek koneksi internet Anda</li>
                    <li>Jika masalah berlanjut, hubungi tim support</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.misc-wrapper {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    min-height: 70vh;
    text-align: center;
}
</style>
@endsection
