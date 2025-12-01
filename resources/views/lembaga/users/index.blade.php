@extends('layouts.app_sneat_lembaga')

@section('title', 'Manajemen User - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">{{ $lembaga->nama }} /</span> Manajemen User
                    </h4>
                    <p class="text-muted">Kelola akun user untuk guru, wali murid, dan siswa</p>
                </div>
                <a href="{{ route('lembaga.users.manage.create', $lembaga->id) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>Tambah User
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('lembaga.users.manage.index', $lembaga->id) }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari User</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Nama atau email..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="">Semua Role</option>
                            <option value="wali" {{ request('role') == 'wali' ? 'selected' : '' }}>Wali Murid</option>
                            <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="{{ route('lembaga.users.manage.index', $lembaga->id) }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Users List -->
    <div class="card">
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Telepon</th>
                                <th>Terkait</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                @php
                                    $role = $user->userRoles->first();
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                <span class="avatar-initial bg-primary rounded-circle">
                                                    {{ strtoupper(substr($user->name ?? 'N', 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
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
                                        <span class="badge bg-{{ $badgeColor }}">
                                            {{ $roleLabel }}
                                        </span>
                                    </td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>
                                        @if($role->role_name == 'siswa' && $user->siswa)
                                            <small class="text-muted">Siswa: {{ $user->siswa->nama }}</small>
                                        @elseif($role->role_name == 'wali' && $user->waliMurid)
                                            <small class="text-muted">Wali: {{ $user->waliMurid->nama }}</small>
                                        @elseif($role->role_name == 'guru' && $user->guruProfile)
                                            <small class="text-muted">Guru: {{ $user->guruProfile->nama }}</small>
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $role->is_active ? 'success' : 'secondary' }}">
                                            {{ $role->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('lembaga.users.manage.show', [$lembaga->id, $user->id]) }}">
                                                    <i class="bx bx-show me-1"></i> Detail
                                                </a>
                                                <a class="dropdown-item" href="{{ route('lembaga.users.manage.edit', [$lembaga->id, $user->id]) }}">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('lembaga.users.manage.destroy', [$lembaga->id, $user->id]) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                                        <i class="bx bx-trash me-1"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $users->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bx bx-user-x display-4 text-muted"></i>
                    </div>
                    <h5 class="text-muted">Belum ada data user</h5>
                    <p class="text-muted">Mulai dengan menambahkan user baru</p>
                    <a href="{{ route('lembaga.users.manage.create', $lembaga->id) }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>Tambah User
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-submit form on select change
    $('select[name="role"]').on('change', function() {
        $(this).closest('form').submit();
    });
});
</script>
@endpush
