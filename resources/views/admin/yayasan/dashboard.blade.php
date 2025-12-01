@extends('layouts.app_sneat_superadmin')

@section('title', 'Dashboard Yayasan')

@section('content')
<!-- Welcome Header -->
<div class="row">
    <div class="col-12 col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Dashboard {{ $yayasan->nama ?? 'Yayasan' }}</h5>
                        <p class="mb-4">
                            Kelola seluruh lembaga di bawah yayasan {{ $yayasan->nama ?? 'ini' }}. 
                            Terdapat <span class="fw-bold">{{ $stats['total_lembaga'] }} Lembaga</span> dengan total 
                            <span class="fw-bold">{{ number_format($stats['total_siswa']) }} Siswa</span>.
                        </p>
                        <a href="{{ route('admin.yayasan.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bx bx-edit"></i> Edit Profil Yayasan
                        </a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img
                            src="{{ asset('sneat') }}/assets/img/illustrations/man-with-laptop-light.png"
                            height="140"
                            alt="Yayasan Dashboard"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="col-lg-4 col-md-4 order-1">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-building fs-2 text-primary"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Lembaga</span>
                        <h3 class="card-title mb-2">{{ $stats['total_lembaga'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <i class="bx bx-user fs-2 text-success"></i>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Siswa</span>
                        <h3 class="card-title mb-2">{{ number_format($stats['total_siswa']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Yayasan Information -->
<div class="row">
    <div class="col-md-6 col-xl-4 order-0 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Informasi Yayasan</h5>
                </div>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary"><i class='bx bx-buildings'></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $yayasan->nama ?? 'Belum Diatur' }}</h6>
                                <small class="text-muted">Nama Yayasan</small>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info"><i class='bx bx-map'></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ $yayasan->alamat ?? 'Belum Diatur' }}</h6>
                                <small class="text-muted">Alamat</small>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success"><i class='bx bx-check-circle'></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">{{ ucfirst($yayasan->status ?? 'aktif') }}</h6>
                                <small class="text-muted">Status</small>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Lembaga List -->
    <div class="col-md-6 col-xl-8 order-1 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">Daftar Lembaga</h5>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="lembagaDropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="lembagaDropdown">
                        <a class="dropdown-item" href="#">Kelola Lembaga</a>
                        <a class="dropdown-item" href="#">Tambah Lembaga</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($yayasan->lembagas && $yayasan->lembagas->count() > 0)
                    <div class="row">
                        @foreach($yayasan->lembagas as $lembaga)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar me-3">
                                    <span class="avatar-initial bg-label-primary rounded">
                                        {{ strtoupper(substr($lembaga->nama ?? 'N', 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $lembaga->nama }}</h6>
                                    <small class="text-muted">
                                        {{ $lembaga->jenis ?? 'Lembaga' }} • {{ $lembaga->siswa_count }} siswa
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-building display-6 text-muted"></i>
                        <h6 class="mt-2">Belum ada lembaga</h6>
                        <small class="text-muted">Tambahkan lembaga untuk mulai mengelola sistem</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistics Overview -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Ringkasan Statistik</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-primary rounded"><i class="bx bx-building"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $stats['total_lembaga'] }}</h6>
                                <small class="text-muted">Total Lembaga</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-success rounded"><i class="bx bx-check"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $stats['lembaga_aktif'] }}</h6>
                                <small class="text-muted">Lembaga Aktif</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-info rounded"><i class="bx bx-user"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ number_format($stats['total_siswa']) }}</h6>
                                <small class="text-muted">Total Siswa</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-warning rounded"><i class="bx bx-user-circle"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $stats['total_users'] }}</h6>
                                <small class="text-muted">Total Users</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
