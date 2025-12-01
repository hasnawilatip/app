@extends('layouts.lembaga')

@section('title', 'Preview QR Codes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Preview QR Codes - {{ ucfirst($type) }}</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Print All
                        </button>
                        <a href="{{ route('lembaga.gate-attendance.qr-codes.bulk-download', $lembaga) }}?type={{ $type }}&count={{ $count }}" 
                           class="btn btn-success">
                            <i class="fas fa-download"></i> Download ZIP
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($qrCodes as $item)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card border">
                                <div class="card-header text-center">
                                    <h6>{{ $item['user']['name'] }}</h6>
                                    <small class="text-muted">{{ $item['user']['role'] }}</small>
                                </div>
                                <div class="card-body text-center">
                                    <img src="{{ $item['qr_code'] }}" alt="QR Code" class="img-fluid mb-2" style="max-width: 200px;">
                                    <p class="small text-muted">ID: {{ $item['user']['id'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    
    .card-body, .card-body * {
        visibility: visible;
    }
    
    .card {
        box-shadow: none !important;
        border: none !important;
    }
    
    .card-header {
        display: none;
    }
    
    .col-md-4 {
        width: 33.333% !important;
        float: left;
        page-break-inside: avoid;
    }
}
</style>
@endsection
