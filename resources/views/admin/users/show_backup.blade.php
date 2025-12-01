@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail User: {{ $user->name }}</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm">
                        <i class="bx bx-edit-alt me-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- User Profile -->
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <div class="avatar avatar-xl mb-3">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle">
                                    @else
                                        <div class="avatar-initial rounded-circle bg-primary">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <h5 class="mb-2">{{ $user->name }}</h5>
                                <p class="text-muted mb-3">{{ $user->email }}</p>
                                
                                <div class="d-flex justify-content-center gap-2 mb-3">
                                    @if($user->status)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                    @if($user->id == 1)
                                        <span class="badge bg-warning">Super Admin</span>
                                    @endif
                                </div>
                                
                                <div class="text-start">
                                    <h6 class="mb-2">Informasi Kontak</h6>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-1">
                                            <i class="bx bx-envelope me-2"></i>{{ $user->email }}
                                        </li>
                                        @if($user->phone || $user->nohp)
                                        <li class="mb-1">
                                            <i class="bx bx-phone me-2"></i>{{ $user->phone ?? $user->nohp }}
                                        </li>
                                        @endif
                                        @if($user->alamat)
                                        <li class="mb-1">
                                            <i class="bx bx-map me-2"></i>{{ $user->alamat }}
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Details & Roles -->
                    <div class="col-md-8">
                        <!-- Personal Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Informasi Personal</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Nama Lengkap</label>
                                            <p class="mb-0">{{ $user->name }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Email</label>
                                            <p class="mb-0">{{ $user->email }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Telepon</label>
                                            <p class="mb-0">{{ $user->phone ?? $user->nohp ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Jenis Kelamin</label>
                                            <p class="mb-0">
                                                @if($user->jenis_kelamin == 'L')
                                                    Laki-laki
                                                @elseif($user->jenis_kelamin == 'P')
                                                    Perempuan
                                                @else
                                                    -
                                                @endif
                                            </p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Tanggal Lahir</label>
                                            <p class="mb-0">
                                                {{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('d F Y') : '-' }}
                                            </p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Status</label>
                                            <p class="mb-0">
                                                @if($user->status)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-danger">Nonaktif</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @if($user->alamat)
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-0">
                                            <label class="form-label text-muted">Alamat</label>
                                            <p class="mb-0">{{ $user->alamat }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary me-2">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                        <i class="bx bx-arrow-back me-1"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between">
                                <h5 class="mb-0">Informasi User</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Nama Lengkap</div>
                                    <div class="col-md-8">{{ $user->name }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Email</div>
                                    <div class="col-md-8">{{ $user->email }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Telepon</div>
                                    <div class="col-md-8">{{ $user->nohp ?? $user->phone ?? '-' }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Jenis Kelamin</div>
                                    <div class="col-md-8">
                                        @if($user->jenis_kelamin == 'L')
                                            Laki-laki
                                        @elseif($user->jenis_kelamin == 'P')
                                            Perempuan
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Tanggal Lahir</div>
                                    <div class="col-md-8">{{ $user->tanggal_lahir ? date('d F Y', strtotime($user->tanggal_lahir)) : '-' }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Alamat</div>
                                    <div class="col-md-8">{{ $user->alamat ?? '-' }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Tanggal Dibuat</div>
                                    <div class="col-md-8">{{ $user->created_at->format('d F Y H:i') }}</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4 text-muted">Terakhir Diupdate</div>
                                    <div class="col-md-8">{{ $user->updated_at->format('d F Y H:i') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Roles & Lembaga</h5>
                                <button type="button" class="btn btn-primary btn-sm" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#assignRoleModal"
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->name }}">
                                    <i class="bx bx-plus"></i> Tambah Role
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Role</th>
                                                <th>Lembaga</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($user->userRoles as $role)
                                            <tr>
                                                <td>{{ $user->getRoleDisplayName($role->role_name) }}</td>
                                                <td>{{ $role->lembaga->nama ?? 'Tidak ada lembaga' }}</td>
                                                <td>
                                                    @if($role->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-danger">Nonaktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#removeRoleModal"
                                                        data-user-id="{{ $user->id }}"
                                                        data-role-name="{{ $role->role_name }}"
                                                        data-lembaga-id="{{ $role->lembaga_id }}">
                                                        <i class="bx bx-trash"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center">Tidak ada role</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Assign Role -->
<div class="modal fade" id="assignRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Role untuk {{ $user->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignRoleForm" method="POST" action="{{ route('admin.users.assign-role', $user->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role_name" required>
                            <option value="">Pilih Role</option>
                            <option value="admin">Super Admin</option>
                            <option value="admin_lembaga">Admin Lembaga</option>
                            <option value="guru">Guru</option>
                            <option value="wali_murid">Wali Murid</option>
                        </select>
                    </div>
                    <div class="mb-3" id="lembagaContainer">
                        <label class="form-label">Lembaga</label>
                        <select class="form-select" name="lembaga_id">
                            <option value="">Pilih Lembaga</option>
                            @foreach(\App\Models\Lembaga::where('status', true)->get() as $lembaga)
                                <option value="{{ $lembaga->id }}">{{ $lembaga->nama }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hanya diperlukan untuk role selain Super Admin</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Remove Role -->
<div class="modal fade" id="removeRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="removeRoleForm" method="POST" action="{{ route('admin.users.remove-role', $user->id) }}">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus role ini?</p>
                    <input type="hidden" name="role_name" id="removeRoleName">
                    <input type="hidden" name="lembaga_id" id="removeLembagaId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Assign Role Modal
        const roleSelect = document.querySelector('#assignRoleModal [name="role_name"]');
        const lembagaContainer = document.getElementById('lembagaContainer');
        
        roleSelect.addEventListener('change', function() {
            if (this.value === 'admin') {
                lembagaContainer.style.display = 'none';
            } else {
                lembagaContainer.style.display = 'block';
            }
        });
        
        // Remove Role Modal
        const removeRoleModal = document.getElementById('removeRoleModal');
        if (removeRoleModal) {
            removeRoleModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const roleName = button.getAttribute('data-role-name');
                const lembagaId = button.getAttribute('data-lembaga-id');
                
                document.getElementById('removeRoleName').value = roleName;
                document.getElementById('removeLembagaId').value = lembagaId;
            });
        }
    });
</script>
@endpush
