@extends('layouts.app_sneat_superadmin')

@section('title', 'Detail Yayasan - ' . $yayasan->nama)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">Admin / Yayasan /</span> Detail Yayasan
                    </h4>
                    <p class="text-muted">Informasi lengkap yayasan {{ $yayasan->nama }}</p>
                </div>
                <div class="d-flex gap-2">
                    @if($yayasan && $yayasan->id)
                    <a href="{{ route('admin.yayasan.edit', $yayasan->id) }}" class="btn btn-primary">
                        <i class="bx bx-edit me-2"></i>Edit Yayasan
                    </a>
                    @else
                    <button class="btn btn-secondary" disabled>
                        <i class="bx bx-edit me-2"></i>Data Belum Tersedia
                    </button>
                    @endif
                    <a href="{{ route('admin.yayasan.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Yayasan Info -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Informasi Yayasan</h5>
                    <span class="badge bg-{{ $yayasan->status == 'aktif' ? 'success' : 'danger' }}">
                        {{ ucfirst($yayasan->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Nama Yayasan</label>
                            <p class="fw-semibold">{{ $yayasan->nama }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Kode Yayasan</label>
                            <p class="fw-semibold">{{ $yayasan->kode ?? '-' }}</p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted">Alamat</label>
                        <p class="fw-semibold">{{ $yayasan->alamat }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Kota</label>
                            <p class="fw-semibold">{{ $yayasan->kota ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Provinsi</label>
                            <p class="fw-semibold">{{ $yayasan->provinsi ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Telepon</label>
                            <p class="fw-semibold">{{ $yayasan->telepon ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Email</label>
                            <p class="fw-semibold">{{ $yayasan->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Website</label>
                        <p class="fw-semibold">
                            @if($yayasan->website)
                                <a href="{{ $yayasan->website }}" target="_blank" class="text-primary">
                                    {{ $yayasan->website }} <i class="bx bx-link-external"></i>
                                </a>
                            @else
                                -
                            @endif
                        </p>
                    </div>

                    @if($yayasan->deskripsi)
                    <div class="mb-3">
                        <label class="form-label text-muted">Deskripsi</label>
                        <p class="fw-semibold">{{ $yayasan->deskripsi }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Lembaga List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Daftar Lembaga</h5>
                    <a href="{{ route('admin.lembaga.create', ['yayasan_id' => $yayasan->id]) }}" class="btn btn-sm btn-primary">
                        <i class="bx bx-plus me-1"></i>Tambah Lembaga
                    </a>
                </div>
                <div class="card-body">
                    @if($yayasan->lembagas->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Lembaga</th>
                                        <th>Jenis</th>
                                        <th>Status</th>
                                        <th>Jumlah Siswa</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($yayasan->lembagas as $index => $lembaga)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0">{{ $lembaga->nama }}</h6>
                                                <small class="text-muted">{{ $lembaga->kode ?? 'Kode belum diset' }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $lembaga->jenis == 'MI' ? 'primary' : ($lembaga->jenis == 'MTs' ? 'success' : 'warning') }}">
                                                {{ $lembaga->jenis }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $lembaga->status == 'aktif' ? 'success' : 'danger' }}">
                                                {{ ucfirst($lembaga->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold">{{ $lembaga->siswa_count ?? 0 }}</span>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('admin.lembaga.show', $lembaga->id) }}">
                                                        <i class="bx bx-show me-2"></i> Detail
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('admin.lembaga.edit', $lembaga->id) }}">
                                                        <i class="bx bx-edit-alt me-2"></i> Edit
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="avatar avatar-xl mx-auto mb-3">
                                <div class="avatar-initial bg-light rounded">
                                    <i class="bx bx-school text-muted" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                            <h6 class="mb-2">Belum ada lembaga</h6>
                            <p class="text-muted mb-3">Tambahkan lembaga pertama untuk yayasan ini</p>
                            <a href="{{ route('admin.lembaga.create', ['yayasan_id' => $yayasan->id]) }}" class="btn btn-primary">
                                <i class="bx bx-plus me-2"></i>Tambah Lembaga
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Logo -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($yayasan->logo)
                        <img src="{{ asset('storage/' . $yayasan->logo) }}" 
                             alt="Logo {{ $yayasan->nama }}" 
                             class="img-fluid rounded mb-3" style="max-height: 200px;">
                    @else
                        <div class="avatar avatar-xl mx-auto mb-3">
                            <div class="avatar-initial bg-secondary rounded">
                                <i class="bx bx-buildings" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <p class="text-muted">Belum ada logo</p>
                    @endif
                </div>
            </div>

            <!-- Statistics -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistik</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Lembaga</span>
                        <span class="fw-bold">{{ $yayasan->lembagas->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Lembaga MI</span>
                        <span class="fw-bold">{{ $yayasan->lembagas->where('jenis', 'MI')->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Lembaga MTs</span>
                        <span class="fw-bold">{{ $yayasan->lembagas->where('jenis', 'MTs')->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Lembaga MA</span>
                        <span class="fw-bold">{{ $yayasan->lembagas->where('jenis', 'MA')->count() }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Siswa</span>
                        <span class="fw-bold">{{ $yayasan->lembagas->sum('siswa_count') ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Info -->
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Informasi Sistem</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bx bx-calendar text-primary me-2"></i>
                            <small>Dibuat: {{ $yayasan->created_at->format('d M Y') }}</small>
                        </li>
                        <li class="mb-2">
                            <i class="bx bx-edit text-success me-2"></i>
                            <small>Diperbarui: {{ $yayasan->updated_at->format('d M Y') }}</small>
                        </li>
                        <li class="mb-0">
                            <i class="bx bx-id-card text-info me-2"></i>
                            <small>ID: {{ $yayasan->id }}</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
