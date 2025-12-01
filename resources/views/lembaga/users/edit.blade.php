@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit User - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">{{ $lembaga->nama }} / Manajemen User /</span> Edit User
                    </h4>
                    <p class="text-muted">Edit informasi akun user {{ $user->name }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('lembaga.users.manage.show', [$lembaga->id, $user->id]) }}" class="btn btn-outline-info">
                        <i class="bx bx-show me-1"></i>Detail
                    </a>
                    <a href="{{ route('lembaga.users.manage.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('lembaga.users.manage.update', [$lembaga->id, $user->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        @php
                            $role = $user->userRoles->first();
                        @endphp
                        
                        @php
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

                        <!-- Role Information (Read Only) -->
                        <div class="mb-4">
                            <label class="form-label">Role User</label>
                            <div class="form-control-plaintext">
                                <span class="badge bg-{{ $badgeColor }}">
                                    {{ $roleLabel }}
                                </span>
                                <small class="text-muted d-block">Role tidak dapat diubah setelah akun dibuat</small>
                            </div>
                        </div>

                        <!-- Related Information (Read Only) -->
                        @if(($role->role_name == 'siswa' && $user->siswa) || ($role->role_name == 'wali' && $user->waliMurid))
                        <div class="mb-4">
                            <label class="form-label">
                                @if($role->role_name == 'siswa')
                                    Siswa Terkait
                                @else
                                    Wali Murid Terkait
                                @endif
                            </label>
                            <div class="form-control-plaintext">
                                @if($role->role_name == 'siswa' && $user->siswa)
                                    <strong>{{ $user->siswa->nama }}</strong>
                                    <small class="text-muted d-block">{{ $user->siswa->kelasRelation->nama ?? 'Tidak ada kelas' }}</small>
                                @elseif($role->role_name == 'wali' && $user->waliMurid)
                                    <strong>{{ $user->waliMurid->nama }}</strong>
                                    <small class="text-muted d-block">{{ $user->waliMurid->siswa->first()->nama ?? 'Tidak ada siswa' }}</small>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Basic User Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">Nomor Telepon</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Section -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-3">Ubah Password (Opsional)</h6>
                                <p class="text-muted small">Kosongkan jika tidak ingin mengubah password</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password">Password Baru</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Minimal 8 karakter</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('lembaga.users.manage.show', [$lembaga->id, $user->id]) }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- User Info Card -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="avatar avatar-xl mx-auto mb-3">
                        <span class="avatar-initial bg-primary rounded-circle fs-2">
                            {{ strtoupper(substr($user->name ?? 'N', 0, 1)) }}
                        </span>
                    </div>
                    <h5 class="mb-1">{{ $user->name }}</h5>
                    @php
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
                    <p class="text-muted mb-1">{{ $user->email }}</p>
                    <small class="text-muted">Bergabung {{ $user->created_at->format('d M Y') }}</small>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title">Bantuan</h6>
                    <div class="small text-muted">
                        <p><strong>Edit User:</strong></p>
                        <ul>
                            <li>Role dan hubungan dengan data existing tidak dapat diubah</li>
                            <li>Email harus unik dalam sistem</li>
                            <li>Password baru minimal 8 karakter</li>
                            <li>Kosongkan password jika tidak ingin mengubah</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Password confirmation validation
    $('#password_confirmation').on('keyup', function() {
        var password = $('#password').val();
        var confirmPassword = $(this).val();
        
        if (password !== '' && confirmPassword !== '') {
            if (password !== confirmPassword) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid').addClass('is-valid');
            }
        } else {
            $(this).removeClass('is-invalid is-valid');
        }
    });
    
    $('#password').on('keyup', function() {
        $('#password_confirmation').trigger('keyup');
    });
});
</script>
@endpush
