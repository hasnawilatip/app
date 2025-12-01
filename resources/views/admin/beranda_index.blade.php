@extends('layouts.app_sneat_superadmin')

@section('title', 'Dashboard Super Admin')

@section('content')
<!-- Welcome Header -->
<div class="row">
    <div class="col-12 col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selamat datang Super Admin! 🎉</h5>
                        <p class="mb-4">
                            Kelola seluruh sistem madrasah dari dashboard ini. 
                            Anda memiliki akses penuh ke sistem manajemen madrasah.
                        </p>
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="bx bx-building"></i> Kelola Sistem
                        </a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img
                            src="{{ asset('sneat') }}/assets/img/illustrations/man-with-laptop-light.png"
                            height="140"
                            alt="Super Admin Dashboard"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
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
                        <span class="fw-semibold d-block mb-1">Lembaga</span>
                        <h3 class="card-title mb-2">{{ \App\Models\Lembaga::count() }}</h3>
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
                        <h3 class="card-title mb-2">{{ \App\Models\Siswa::count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Sistem Status</h5>
                </div>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success"><i class='bx bx-check'></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Database</h6>
                                <small class="text-muted">Terhubung</small>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success"><i class='bx bx-check'></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Authentication</h6>
                                <small class="text-muted">Aktif</small>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success"><i class='bx bx-check'></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Cache</h6>
                                <small class="text-muted">Optimal</small>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-8 order-1 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-primary rounded"><i class="bx bx-building"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">Kelola Lembaga</h6>
                                <small class="text-muted">Tambah & edit lembaga</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-info rounded"><i class="bx bx-user"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">Kelola User</h6>
                                <small class="text-muted">Manajemen pengguna</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-warning rounded"><i class="bx bx-cog"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">Pengaturan</h6>
                                <small class="text-muted">Konfigurasi sistem</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3">
                                <span class="avatar-initial bg-label-success rounded"><i class="bx bx-bar-chart"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0">Laporan</h6>
                                <small class="text-muted">Statistik & analisis</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
