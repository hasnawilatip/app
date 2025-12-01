@extends('admin.layouts.app')

@section('title', 'Terjadi Kesalahan')

@section('content')
<div class="container-xxl container-p-y">
    <div class="misc-wrapper">
        <h1 class="mb-2 mx-2" style="font-size: 6rem;">
            {{ $status_code ?? '???' }}
        </h1>
        <h4 class="mb-2">Terjadi Kesalahan! ⚠️</h4>
        <p class="mb-4 mx-2">
            {{ $message ?? 'Terjadi kesalahan yang tidak terduga. Silakan coba lagi.' }}
        </p>
        
        @if(isset($error_code))
            <div class="alert alert-warning" role="alert">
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

        @if(config('app.debug') && isset($exception))
            <div class="mt-4 w-100">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title text-danger">Debug Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-secondary">
                            <strong>Exception:</strong> {{ get_class($exception) }}<br>
                            <strong>Message:</strong> {{ $exception->getMessage() }}<br>
                            <strong>File:</strong> {{ $exception->getFile() }}:{{ $exception->getLine() }}
                        </div>
                        <details>
                            <summary class="btn btn-sm btn-outline-secondary">Stack Trace</summary>
                            <pre class="mt-3 p-3 bg-light border rounded">{{ $exception->getTraceAsString() }}</pre>
                        </details>
                    </div>
                </div>
            </div>
        @endif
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
