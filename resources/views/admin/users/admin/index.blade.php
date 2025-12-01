@extends('layouts.app_sneat_superadmin')

@section('title', 'Manajemen Admin Lembaga')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">Manajemen User /</span> Admin Lembaga
                    </h4>
                    <p class="text-muted">Kelola akun admin untuk setiap lembaga</p>
                </div>
                <a href="{{ route('admin.users.admin.admin-users.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>Tambah Admin Lembaga
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.admin.admin-users.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Admin</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Nama atau email..." 
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Lembaga</label>
                        <select name="lembaga_id" class="form-select">
                            <option value="">Semua Lembaga</option>
                            @foreach($lembagas as $lembaga)
                                <option value="{{ $lembaga->id }}" {{ request('lembaga_id') == $lembaga->id ? 'selected' : '' }}>
                                    {{ $lembaga->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="{{ route('admin.users.admin.admin-users.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial bg-primary rounded">
                                <i class="bx bx-user-check"></i>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Total Admin Aktif</span>
                    <h3 class="card-title mb-2">{{ $users->where('userRoles.0.is_active', true)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <div class="avatar-initial bg-success rounded">
                                <i class="bx bx-buildings"></i>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Lembaga Terkelola</span>
                    <h3 class="card-title mb-2">{{ $lembagas->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin List -->
    <div class="card">
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Admin</th>
                                <th>Email</th>
                                <th>Lembaga</th>
                                <th>Telepon</th>
                                <th>Status</th>
                                <th>Bergabung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                @php
                                    $adminRole = $user->userRoles->first();
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                <span class="avatar-initial bg-primary rounded-circle">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                                <small class="text-muted">Admin Lembaga</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($adminRole && $adminRole->lembaga)
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-building me-2 text-info"></i>
                                                <div>
                                                    <span class="fw-medium">{{ $adminRole->lembaga->nama }}</span>
                                                    <small class="text-muted d-block">{{ $adminRole->lembaga->jenis_lembaga }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->phone ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $adminRole->is_active ? 'success' : 'secondary' }}">
                                            {{ $adminRole->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $user->created_at->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('admin.users.admin.admin-users.show', $user->id) }}">
                                                    <i class="bx bx-show me-1"></i> Detail
                                                </a>
                                                <a class="dropdown-item" href="{{ route('admin.users.admin.admin-users.edit', $user->id) }}">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('admin.users.admin.toggle-status', $user->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bx bx-{{ $adminRole->is_active ? 'user-x' : 'user-check' }} me-1"></i> 
                                                        {{ $adminRole->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('admin.users.admin.admin-users.destroy', $user->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus admin ini?')">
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
                    <h5 class="text-muted">Belum ada admin lembaga</h5>
                    <p class="text-muted">Mulai dengan menambahkan admin lembaga baru</p>
                    <a href="{{ route('admin.users.admin.admin-users.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>Tambah Admin Lembaga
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
    $('select[name="lembaga_id"]').on('change', function() {
        $(this).closest('form').submit();
    });
});
</script>
@endpush
