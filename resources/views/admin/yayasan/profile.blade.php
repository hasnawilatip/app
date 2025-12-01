@extends('layouts.app_sneat_superadmin')

@section('title', 'Profil Yayasan')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">Admin /</span> Profil Yayasan
                    </h4>
                    <p class="text-muted">Informasi profil yayasan dalam sistem madrasah</p>
                </div>
                <div>
                    @if($yayasan && $yayasan->id)
                    <a href="{{ route('admin.yayasan.edit', $yayasan->id) }}" class="btn btn-primary">
                        <i class="bx bx-edit-alt me-2"></i> Edit Profil
                    </a>
                    @else
                    <button class="btn btn-secondary" disabled>
                        <i class="bx bx-edit-alt me-2"></i> Data Belum Tersedia
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Profil Yayasan</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    @if($yayasan->logo)
                        <img src="{{ asset('storage/' . $yayasan->logo) }}" alt="Logo Yayasan" class="img-fluid rounded mb-3" style="max-height: 120px;">
                    @else
                        <div class="avatar avatar-xl mx-auto mb-3">
                            <div class="avatar-initial bg-secondary rounded">
                                <i class="bx bx-buildings" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <p class="text-muted">Belum ada logo</p>
                    @endif
                </div>
                <div class="col-md-9">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th class="text-muted" style="width: 180px;">Nama Yayasan</th>
                            <td>{{ $yayasan->nama }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Kode Yayasan</th>
                            <td>{{ $yayasan->kode ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Alamat</th>
                            <td>{{ $yayasan->alamat }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Kota</th>
                            <td>{{ $yayasan->kota ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Provinsi</th>
                            <td>{{ $yayasan->provinsi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Telepon</th>
                            <td>{{ $yayasan->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Email</th>
                            <td>{{ $yayasan->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Website</th>
                            <td>
                                @if($yayasan->website)
                                    <a href="{{ $yayasan->website }}" target="_blank">{{ $yayasan->website }}</a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Deskripsi</th>
                            <td>{{ $yayasan->deskripsi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Status</th>
                            <td>
                                @if($yayasan->status == 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistik Lembaga -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Statistik Lembaga</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card h-100 bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-white text-primary rounded">
                                                <i class="bx bx-school"></i>
                                            </div>
                                        </div>
                                        <h6 class="mb-0 text-white">Total Lembaga</h6>
                                    </div>
                                    <h2 class="mb-1 text-white">{{ $totalLembaga ?? 0 }}</h2>
                                    <small>Lembaga terdaftar dalam sistem</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card h-100 bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-white text-success rounded">
                                                <i class="bx bx-user-circle"></i>
                                            </div>
                                        </div>
                                        <h6 class="mb-0 text-white">Admin Lembaga</h6>
                                    </div>
                                    <h2 class="mb-1 text-white">{{ $totalAdminLembaga ?? 0 }}</h2>
                                    <small>Pengelola lembaga aktif</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card h-100 bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-white text-info rounded">
                                                <i class="bx bx-chalkboard"></i>
                                            </div>
                                        </div>
                                        <h6 class="mb-0 text-white">Guru</h6>
                                    </div>
                                    <h2 class="mb-1 text-white">{{ $totalGuru ?? 0 }}</h2>
                                    <small>Guru aktif mengajar</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="card h-100 bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="avatar avatar-sm me-2">
                                            <div class="avatar-initial bg-white text-warning rounded">
                                                <i class="bx bx-group"></i>
                                            </div>
                                        </div>
                                        <h6 class="mb-0 text-white">Siswa</h6>
                                    </div>
                                    <h2 class="mb-1 text-white">{{ $totalSiswa ?? 0 }}</h2>
                                    <small>Siswa terdaftar aktif</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
