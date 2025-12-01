@extends('admin.layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="container-xxl container-p-y">
    <div class="misc-wrapper">
        <h1 class="mb-2 mx-2" style="font-size: 6rem;">403</h1>
        <h4 class="mb-2">Akses Ditolak! 🚫</h4>
        <p class="mb-4 mx-2">
            {{ $message ?? 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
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
        </div>

        <div class="mt-4">
            <img src="{{ asset('assets/img/illustrations/page-misc-under-maintenance.png') }}" 
                 alt="page-misc-under-maintenance" 
                 width="500" 
                 class="img-fluid"
                 data-app-dark-img="illustrations/page-misc-under-maintenance-dark.png"
                 data-app-light-img="illustrations/page-misc-under-maintenance.png">
        </div>

        @auth
            <div class="mt-4">
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    <strong>Tips:</strong> Jika Anda merasa seharusnya memiliki akses ke halaman ini, 
                    silakan hubungi administrator atau cek kembali role/permission Anda.
                </div>
            </div>
        @endauth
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
