@extends('layouts.app_sneat_superadmin')

@section('title', 'Admin Lembaga Users')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Admin Lembaga Users</h5>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus"></i> Tambah User
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <!-- Debug Info (can be removed in production) -->
                @if(isset($debugInfo))
                    <div class="alert alert-info">
                        <strong>Debug Info:</strong><br>
                        <small>
                            Admin Lembaga Records: {{ $debugInfo['total_admin_lembaga'] }}<br>
                            Lembaga Records: {{ $debugInfo['total_lembaga'] }}<br>
                            Found Users: {{ $debugInfo['found_users'] }}<br>
                            Available Roles: {{ implode(', ', $debugInfo['available_roles']) }}
                        </small>
                    </div>
                @elseif(isset($availableRoles) && count($availableRoles) > 0)
                    <div class="alert alert-info">
                        <strong>Available Roles:</strong> 
                        {{ implode(', ', $availableRoles) }}
                    </div>
                @endif
                
                @if($users->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Lembaga</th>
                                    <th>Status</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial rounded-circle bg-label-info">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </span>
                                            </div>
                                            {{ $user->name }}
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @forelse($user->userRoles as $role)
                                            @if($role->lembaga)
                                                <small class="text-muted">{{ $role->lembaga->nama }}</small><br>
                                            @else
                                                <small class="text-muted">Tidak ada lembaga</small><br>
                                            @endif
                                        @empty
                                            <small class="text-muted">-</small>
                                        @endforelse
                                    </td>
                                    <td>
                                        @forelse($user->userRoles as $role)
                                            <span class="badge bg-label-{{ $role->role_name == 'superadmin' ? 'danger' : 'info' }}">
                                                {{ ucfirst(str_replace('_', ' ', $role->role_name)) }}
                                            </span>
                                        @empty
                                            <span class="badge bg-label-secondary">No Role</span>
                                        @endforelse
                                    </td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('admin.users.edit', $user->id) }}">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                                                      onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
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
                    
                    {{ $users->links() }}
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-building display-4 text-muted"></i>
                        </div>
                        <h5>Tidak ada Admin Lembaga</h5>
                        <p class="text-muted">Belum ada user dengan role Admin Lembaga</p>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                            <i class="bx bx-plus"></i> Tambah Admin Lembaga
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
