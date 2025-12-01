@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Siswa - ' . $siswa->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title m-0">Detail Siswa</h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <div class="btn-group">
                    <a href="{{ route('lembaga.users.siswa.edit', [$lembaga->id, $siswa->id]) }}" class="btn btn-primary">
                        <i class="bx bx-edit"></i> Edit
                    </a>
                    <a href="{{ route('lembaga.users.siswa.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <!-- Foto Siswa -->
                    <div class="col-md-3 text-center mb-4">
                        <div class="card">
                            <div class="card-body">
                                @if($siswa->foto)
                                    <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama }}" 
                                         class="img-fluid rounded" style="max-height: 200px;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="bx bx-user display-1 text-muted"></i>
                                    </div>
                                @endif
                                <h6 class="mt-3 mb-0">{{ $siswa->nama }}</h6>
                                <small class="text-muted">{{ $siswa->nis ?? 'NIS: Belum diset' }}</small>
                            </div>
                        </div>
                        
                        <!-- Status Badge -->
                        <div class="mt-3">
                            @if($siswa->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </div>
                    </div>

                    <!-- Detail Information -->
                    <div class="col-md-9">
                        <div class="row">
                            <!-- Data Pribadi -->
                            <div class="col-md-6">
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="bx bx-user me-2"></i>Data Pribadi
                                </h6>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Nama Lengkap:</div>
                                    <div class="col-8 fw-medium">{{ $siswa->nama }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">NIS:</div>
                                    <div class="col-8">{{ $siswa->nis ?? '-' }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">NISN:</div>
                                    <div class="col-8">{{ $siswa->nisn ?? '-' }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Jenis Kelamin:</div>
                                    <div class="col-8">{{ $siswa->jenis_kelamin }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Tempat Lahir:</div>
                                    <div class="col-8">{{ $siswa->tempat_lahir }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Tanggal Lahir:</div>
                                    <div class="col-8">{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d F Y') }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Agama:</div>
                                    <div class="col-8">{{ $siswa->agama }}</div>
                                </div>
                            </div>

                            <!-- Data Kontak & Akademik -->
                            <div class="col-md-6">
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="bx bx-phone me-2"></i>Kontak & Akademik
                                </h6>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">No. Telepon:</div>
                                    <div class="col-8">{{ $siswa->no_telp ?? '-' }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Email:</div>
                                    <div class="col-8">{{ $siswa->email ?? '-' }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Alamat:</div>
                                    <div class="col-8">{{ $siswa->alamat }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Kelas:</div>
                                    <div class="col-8">
                                        @if($siswa->kelasRelation)
                                            <span class="badge bg-primary">{{ $siswa->kelasRelation->nama }}</span>
                                        @else
                                            <span class="text-muted">Belum diset</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Jurusan:</div>
                                    <div class="col-8">{{ $siswa->jurusanRelation->nama_jurusan ?? $siswa->jurusan ?? '-' }}</div>
                                </div>
                                
                                <div class="row mb-2">
                                    <div class="col-4 text-muted">Tanggal Masuk:</div>
                                    <div class="col-8">{{ \Carbon\Carbon::parse($siswa->tanggal_masuk)->format('d F Y') }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Wali -->
                        @if($siswa->wali_id)
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="bx bx-group me-2"></i>Data Wali
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted">Status Wali:</div>
                                            <div class="col-8">{{ $siswa->wali_status ?? '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- User Account Info -->
                        @if($siswa->user)
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="text-primary border-bottom pb-2 mb-3">
                                    <i class="bx bx-key me-2"></i>Akun User
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted">Email Login:</div>
                                            <div class="col-8">{{ $siswa->user->email }}</div>
                                        </div>
                                        
                                        <div class="row mb-2">
                                            <div class="col-4 text-muted">Status Akun:</div>
                                            <div class="col-8">
                                                @if($siswa->user->is_active)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger">Tidak Aktif</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="bx bx-info-circle me-2"></i>
                                    Siswa ini belum memiliki akun user untuk login.
                                    <a href="{{ route('lembaga.users.manage.create', $lembaga->id) }}" class="alert-link">
                                        Buat akun user
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="bx bx-calendar me-1"></i>
                            Dibuat: {{ $siswa->created_at->format('d F Y H:i') }}
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            <i class="bx bx-edit me-1"></i>
                            Diupdate: {{ $siswa->updated_at->format('d F Y H:i') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
