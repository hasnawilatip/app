@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail User - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">{{ $lembaga->nama }} / Manajemen User /</span> Detail User
                    </h4>
                    <p class="text-muted">Detail informasi akun user {{ $user->name }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('lembaga.users.manage.edit', [$lembaga->id, $user->id]) }}" class="btn btn-primary">
                        <i class="bx bx-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('lembaga.users.manage.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Profile Card -->
        <div class="col-xl-4 col-lg-5 col-md-5">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar avatar-xl mx-auto mb-3">
                        <span class="avatar-initial bg-primary rounded-circle fs-2">
                            {{ strtoupper(substr($user->name ?? 'N', 0, 1)) }}
                        </span>
                    </div>
                    <h4 class="mb-1">{{ $user->name }}</h4>
                    @php
                        $role = $user->userRoles->first();
                        $badgeColor = match($role->role_name) {
                            'wali' => 'info',
                            'siswa' => 'success', 
                            'guru' => 'warning',
                            default => 'secondary'
                        };
                        $roleLabel = match($role->role_name) {
                            'wali' => 'Wali Murid',
                            'siswa' => 'Siswa',
                            'guru' => 'Guru',
                            default => ucfirst($role->role_name)
                        };
                    @endphp
                    <span class="badge bg-{{ $badgeColor }} mb-3">
                        {{ $roleLabel }}
                    </span>
                    <p class="text-muted">{{ $user->email }}</p>
                    
                    @if($user->phone)
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <i class="bx bx-phone me-2"></i>
                            <span>{{ $user->phone }}</span>
                        </div>
                    @endif
                    
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bx bx-time me-2"></i>
                        <span class="text-muted">Bergabung {{ $user->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Details -->
        <div class="col-xl-8 col-lg-7 col-md-7">
            <div class="row">
                <!-- Account Information -->
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Informasi Akun</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Nama Lengkap</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    {{ $user->name }}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Email</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    {{ $user->email }}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Role</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <span class="badge bg-{{ $badgeColor }}">
                                        {{ $roleLabel }}
                                    </span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Nomor Telepon</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    {{ $user->phone ?? 'Tidak ada' }}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Status</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <span class="badge bg-{{ $role->is_active ? 'success' : 'secondary' }}">
                                        {{ $role->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Lembaga</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    {{ $role->lembaga->nama }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Information -->
                @if(($role->role_name == 'siswa' && $user->siswa) || ($role->role_name == 'wali' && $user->waliMurid) || ($role->role_name == 'guru' && $user->guruProfile))
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                @if($role->role_name == 'siswa')
                                    Informasi Siswa Terkait
                                @elseif($role->role_name == 'wali')
                                    Informasi Wali Murid Terkait
                                @else
                                    Informasi Guru Terkait
                                @endif
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($role->role_name == 'siswa' && $user->siswa)
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Nama Siswa</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->siswa->nama }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">NISN</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->siswa->nisn ?? 'Tidak ada' }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Kelas</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->siswa->kelasRelation->nama ?? 'Tidak ada kelas' }}
                                    </div>
                                </div>
                            @elseif($role->role_name == 'wali' && $user->waliMurid)
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Nama Wali</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->waliMurid->nama }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Hubungan</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->waliMurid->hubungan ?? 'Tidak ada' }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Siswa</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->waliMurid->siswa->first()->nama ?? 'Tidak ada siswa' }}
                                    </div>
                                </div>
                            @elseif($role->role_name == 'guru' && $user->guruProfile)
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Nama Guru</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->guruProfile->nama }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">NIP</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->guruProfile->nip ?? 'Tidak ada' }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Jabatan</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->guruProfile->jabatan ?? 'Guru' }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Status Kepegawaian</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        {{ $user->guruProfile->status_kepegawaian ?? 'Tidak ada' }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Activity Timeline -->
                <div class="col-12 mt-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Aktivitas Terakhir</h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <span class="timeline-indicator timeline-indicator-success">
                                        <i class="bx bx-user-plus"></i>
                                    </span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Akun Dibuat</h6>
                                            <small class="text-muted">{{ $user->created_at->format('d M Y, H:i') }}</small>
                                        </div>
                                        <p class="mb-0">User account berhasil dibuat dengan role {{ $role->role_name == 'wali' ? 'Wali Murid' : 'Siswa' }}</p>
                                    </div>
                                </div>
                                
                                @if($user->updated_at != $user->created_at)
                                <div class="timeline-item">
                                    <span class="timeline-indicator timeline-indicator-primary">
                                        <i class="bx bx-edit"></i>
                                    </span>
                                    <div class="timeline-event">
                                        <div class="timeline-header">
                                            <h6 class="mb-0">Profil Diperbarui</h6>
                                            <small class="text-muted">{{ $user->updated_at->format('d M Y, H:i') }}</small>
                                        </div>
                                        <p class="mb-0">Informasi profil telah diperbarui</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
