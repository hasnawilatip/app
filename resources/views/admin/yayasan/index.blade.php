@extends('layouts.app_sneat_superadmin')

@section('title', 'Daftar Yayasan')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">Admin /</span> Daftar Yayasan
                    </h4>
                    <p class="text-muted">Kelola data yayasan dalam sistem madrasah</p>
                </div>
                <div>
                    <a href="{{ route('admin.yayasan.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-2"></i> Tambah Yayasan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bx bx-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bx bx-x-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Yayasan</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $yayasans->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bx bx-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Lembaga</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalLembaga }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bx bx-school fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Guru</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalGuru }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bx bx-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Total Siswa</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalSiswa }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bx bx-group fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Yayasan Cards -->
    <div class="row">
        @forelse($yayasans as $yayasan)
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">{{ $yayasan->nama }}</h5>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                    type="button" 
                                    id="dropdownYayasan{{ $yayasan->id }}"
                                    data-bs-toggle="dropdown" 
                                    aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownYayasan{{ $yayasan->id }}">
                                <li><a class="dropdown-item" href="{{ route('admin.yayasan.show', $yayasan->id) }}">
                                    <i class="bx bx-show me-2"></i>Lihat Detail
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.yayasan.edit', $yayasan->id) }}">
                                    <i class="bx bx-edit me-2"></i>Edit
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('admin.yayasan.destroy', $yayasan->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus yayasan {{ $yayasan->nama }}?')"
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" style="border: none; background: none; width: 100%; text-align: left;">
                                            <i class="bx bx-trash me-2"></i>Hapus
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted">Kode:</small>
                            <div class="fw-semibold">{{ $yayasan->kode ?? '-' }}</div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">Alamat:</small>
                            <div>{{ $yayasan->alamat ?? 'Belum diisi' }}</div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">Kota/Provinsi:</small>
                            <div>{{ $yayasan->kota ?? '-' }}, {{ $yayasan->provinsi ?? '-' }}</div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">Kontak:</small>
                            <div>
                                @if($yayasan->telepon)
                                    <i class="bx bx-phone me-1"></i> {{ $yayasan->telepon }}<br>
                                @endif
                                @if($yayasan->email)
                                    <i class="bx bx-envelope me-1"></i> {{ $yayasan->email }}<br>
                                @endif
                                @if($yayasan->website)
                                    <i class="bx bx-world me-1"></i> 
                                    <a href="{{ $yayasan->website }}" target="_blank">{{ $yayasan->website }}</a>
                                @endif
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">Lembaga:</small>
                            <div>
                                @if($yayasan->lembagas->count() > 0)
                                    @foreach($yayasan->lembagas as $lembaga)
                                        <span class="badge bg-primary me-1 mb-1">{{ $lembaga->jenis }} - {{ $lembaga->nama }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">Belum ada lembaga</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge {{ $yayasan->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $yayasan->status ? 'Aktif' : 'Non-aktif' }}
                                </span>
                            </div>
                            <small class="text-muted">
                                {{ $yayasan->lembagas->count() }} lembaga
                            </small>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.yayasan.show', $yayasan->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bx bx-show me-1"></i>Detail
                            </a>
                            <a href="{{ route('admin.yayasan.edit', $yayasan->id) }}" class="btn btn-primary btn-sm">
                                <i class="bx bx-edit me-1"></i>Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bx bx-building display-1 text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data yayasan</h5>
                        <p class="text-muted">Silakan tambah yayasan pertama untuk memulai.</p>
                        <a href="{{ route('admin.yayasan.create') }}" class="btn btn-primary">
                            <i class="bx bx-plus me-2"></i>Tambah Yayasan
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>

@endsection

@push('styles')
<style>
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing components...');
    
    // Initialize Bootstrap alerts
    if (typeof bootstrap !== 'undefined') {
        console.log('Bootstrap is available');
        
        // Initialize all dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
        console.log('Dropdowns initialized:', dropdownList.length);
        
        // Initialize all alerts (for close functionality)
        var alertElementList = [].slice.call(document.querySelectorAll('.alert'));
        var alertList = alertElementList.map(function (alertEl) {
            return new bootstrap.Alert(alertEl);
        });
        console.log('Alerts initialized:', alertList.length);
        
        // Auto-hide success alerts after 5 seconds
        document.querySelectorAll('.alert-success').forEach(function(alert) {
            setTimeout(function() {
                var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 5000);
        });
        
    } else {
        console.log('Bootstrap not available, using fallback');
        // Fallback: add click event manually for dropdowns
        document.querySelectorAll('.dropdown-toggle').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var dropdown = this.nextElementSibling;
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                } else {
                    // Close other dropdowns
                    document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                        menu.classList.remove('show');
                    });
                    dropdown.classList.add('show');
                }
            });
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });
        
        // Fallback for alert close buttons
        document.querySelectorAll('.btn-close').forEach(function(button) {
            button.addEventListener('click', function() {
                var alert = this.closest('.alert');
                if (alert) {
                    alert.remove();
                }
            });
        });
    }
});
</script>
@endpush
