@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">User Management</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.export', request()->all()) }}" class="btn btn-outline-success btn-sm">
                        <i class="bx bx-export me-1"></i>Export
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
                        <i class="bx bx-plus me-1"></i>Tambah User
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Flash Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bx bx-check me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bx bx-x me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bx bx-error me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bx bx-info-circle me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                <!-- Advanced Search & Filter -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="card-title">Filter & Pencarian</h6>
                        {!! Form::open(['route' => 'admin.users.index', 'method' => 'GET', 'id' => 'filterForm']) !!}
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Cari User</label>
                                <input name="q" type="text" class="form-control" 
                                    placeholder="Nama, email, atau telepon" value="{{ request('q') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select">
                                    <option value="">Semua Role</option>
                                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Super Admin</option>
                                    <option value="admin_lembaga" {{ request('role') == 'admin_lembaga' ? 'selected' : '' }}>Admin Lembaga</option>
                                    <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                                    <option value="wali_murid" {{ request('role') == 'wali_murid' ? 'selected' : '' }}>Wali Murid</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Lembaga</label>
                                <select name="lembaga_id" class="form-select">
                                    <option value="">Semua Lembaga</option>
                                    @foreach($lembagaList as $lembaga)
                                        <option value="{{ $lembaga->id }}" {{ request('lembaga_id') == $lembaga->id ? 'selected' : '' }}>
                                            {{ $lembaga->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-1">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="bx bx-search"></i>
                                    </button>
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bx bx-reset"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>

                <!-- Bulk Actions -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                            <label class="form-check-label" for="selectAll">Pilih Semua</label>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                                    id="bulkActionDropdown" data-bs-toggle="dropdown" disabled>
                                Aksi Terpilih
                            </button>
                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item" type="button" onclick="bulkAction('activate')">
                                    <i class="bx bx-check-circle me-1"></i>Aktifkan
                                </button></li>
                                <li><button class="dropdown-item" type="button" onclick="bulkAction('deactivate')">
                                    <i class="bx bx-x-circle me-1"></i>Nonaktifkan
                                </button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button class="dropdown-item text-danger" type="button" onclick="bulkAction('delete')">
                                    <i class="bx bx-trash me-1"></i>Hapus
                                </button></li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-muted small">
                        Menampilkan {{ $users->count() }} dari {{ $users->total() }} user
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th width="30">
                                    <input type="checkbox" class="form-check-input" id="selectAllTable">
                                </th>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Roles</th>
                                <th>Status</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input user-checkbox" 
                                           value="{{ $user->id }}" {{ $user->id == 1 ? 'disabled' : '' }}>
                                </td>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            @if($user->avatar)
                                                <img src="{{ $user->avatar }}" alt="Avatar" class="rounded-circle">
                                            @else
                                                <div class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $user->name }}</strong>
                                            @if($user->id == 1)
                                                <span class="badge bg-warning ms-1">Super Admin</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? $user->nohp ?? '-' }}</td>
                                <td>
                                    @forelse ($user->activeRoles as $role)
                                        <span class="badge bg-primary me-1 mb-1">
                                            {{ $user->getRoleDisplayName($role->role_name) }} 
                                            @if($role->lembaga)
                                                <br><small>({{ $role->lembaga->nama }})</small>
                                            @endif
                                        </span>
                                    @empty
                                        <span class="text-muted">Tidak ada role</span>
                                    @endforelse
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input status-toggle" type="checkbox" 
                                               data-user-id="{{ $user->id }}"
                                               {{ $user->status ? 'checked' : '' }}
                                               {{ $user->id == 1 ? 'disabled' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow py-0" 
                                                data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.users.show', $user->id) }}" class="dropdown-item">
                                                <i class="bx bx-show me-1"></i> Detail
                                            </a>
                                            <a href="#" class="dropdown-item" data-bs-toggle="modal" 
                                               data-bs-target="#assignRoleModal" 
                                               data-user-id="{{ $user->id }}" 
                                               data-user-name="{{ $user->name }}">
                                                <i class="bx bx-user-check me-1"></i> Assign Role
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="dropdown-item">
                                                <i class="bx bx-edit-alt me-1"></i> Edit
                                            </a>
                                            @if($user->id != 1)
                                            <div class="dropdown-divider"></div>
                                            <a href="#" class="dropdown-item text-danger delete-user-btn" 
                                               data-user-id="{{ $user->id }}"
                                               data-user-name="{{ $user->name }}"
                                               data-delete-url="{{ route('admin.users.destroy', $user->id) }}">
                                                <i class="bx bx-trash me-1"></i> Delete
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bx bx-user-x bx-lg mb-2 d-block"></i>
                                        Tidak ada data user
                                        @if(request()->filled('q') || request()->filled('role') || request()->filled('status'))
                                            <br><small>Coba ubah filter pencarian</small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} 
                        dari {{ $users->total() }} user
                    </div>
                    {{ $users->links() }}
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
                <h5 class="modal-title">Assign Role untuk <span id="userName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignRoleForm" method="POST" action="">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Debug Info:</strong>
                        <div>Form Action: <span id="debugAction">Not set</span></div>
                        <div>User ID: <span id="debugUserId">Not set</span></div>
                    </div>
                    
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
            <form id="removeRoleForm" method="POST">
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
        // Checkbox functionality
        const selectAll = document.getElementById('selectAll');
        const selectAllTable = document.getElementById('selectAllTable');
        const userCheckboxes = document.querySelectorAll('.user-checkbox');
        const bulkActionDropdown = document.getElementById('bulkActionDropdown');
        
        function updateBulkActionButton() {
            const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
            bulkActionDropdown.disabled = checkedBoxes.length === 0;
        }
        
        // Select all functionality
        [selectAll, selectAllTable].forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                userCheckboxes.forEach(cb => {
                    if (!cb.disabled) {
                        cb.checked = this.checked;
                    }
                });
                // Sync both select all checkboxes
                if (this === selectAll) {
                    selectAllTable.checked = this.checked;
                } else {
                    selectAll.checked = this.checked;
                }
                updateBulkActionButton();
            });
        });
        
        // Individual checkbox change
        userCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActionButton);
        });
        
        // Status toggle
        document.querySelectorAll('.status-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const userId = this.dataset.userId;
                const isChecked = this.checked;
                
                fetch(`/admin/users/${userId}/toggle-status`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.message) {
                        // Show success message (you can implement toast notification here)
                        console.log(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert toggle on error
                    this.checked = !isChecked;
                });
            });
        });
        
        // Assign Role Modal
        const assignRoleModal = document.getElementById('assignRoleModal');
        if (assignRoleModal) {
            assignRoleModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const userId = button.getAttribute('data-user-id');
                const userName = button.getAttribute('data-user-name');
                
                console.log('Assign Role Modal opened for:', userName, 'ID:', userId);
                
                document.getElementById('userName').textContent = userName;
                
                // Set form action with full URL
                const formAction = window.location.origin + `/admin/users/${userId}/assign-role`;
                document.getElementById('assignRoleForm').action = formAction;
                
                // Debug info
                document.getElementById('debugAction').textContent = formAction;
                document.getElementById('debugUserId').textContent = userId;
                
                console.log('Form action set to:', formAction);
                
                // Reset form
                document.querySelector('[name="role_name"]').value = '';
                document.querySelector('[name="lembaga_id"]').value = '';
                document.getElementById('lembagaContainer').style.display = 'none';
                
                // Show/hide lembaga field based on role selection
                const roleSelect = document.querySelector('[name="role_name"]');
                const lembagaContainer = document.getElementById('lembagaContainer');
                
                // Remove previous event listeners
                const newRoleSelect = roleSelect.cloneNode(true);
                roleSelect.parentNode.replaceChild(newRoleSelect, roleSelect);
                
                newRoleSelect.addEventListener('change', function() {
                    console.log('Role selected:', this.value);
                    if (this.value === 'admin' || this.value === '') {
                        lembagaContainer.style.display = 'none';
                        document.querySelector('[name="lembaga_id"]').removeAttribute('required');
                    } else {
                        lembagaContainer.style.display = 'block';
                        document.querySelector('[name="lembaga_id"]').setAttribute('required', 'required');
                    }
                });
            });
            
            // Add form submit handler for debugging
            const assignRoleForm = document.getElementById('assignRoleForm');
            assignRoleForm.addEventListener('submit', function(e) {
                console.log('Form submitting to:', this.action);
                console.log('Form data:', new FormData(this));
                console.log('Role name:', document.querySelector('[name="role_name"]').value);
                console.log('Lembaga ID:', document.querySelector('[name="lembaga_id"]').value);
                
                // Don't prevent default - let it submit normally
            });
        }
        
        // Remove Role Modal
        const removeRoleModal = document.getElementById('removeRoleModal');
        if (removeRoleModal) {
            removeRoleModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const userId = button.getAttribute('data-user-id');
                const roleName = button.getAttribute('data-role-name');
                const lembagaId = button.getAttribute('data-lembaga-id');
                
                document.getElementById('removeRoleName').value = roleName;
                document.getElementById('removeLembagaId').value = lembagaId;
                document.getElementById('removeRoleForm').action = `/admin/users/${userId}/remove-role`;
            });
        }
    });
    
    // Bulk action function
    function bulkAction(action) {
        const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
        if (checkedBoxes.length === 0) {
            alert('Pilih minimal satu user');
            return;
        }
        
        let confirmMessage = '';
        switch(action) {
            case 'activate':
                confirmMessage = `Aktifkan ${checkedBoxes.length} user terpilih?`;
                break;
            case 'deactivate':
                confirmMessage = `Nonaktifkan ${checkedBoxes.length} user terpilih?`;
                break;
            case 'delete':
                confirmMessage = `Hapus ${checkedBoxes.length} user terpilih? Tindakan ini tidak dapat dibatalkan!`;
                break;
        }
        
        if (!confirm(confirmMessage)) {
            return;
        }
        
        const userIds = Array.from(checkedBoxes).map(cb => cb.value);
        
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/users/bulk-action';
        
        // CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;
        form.appendChild(csrfInput);
        
        // Action
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = action;
        form.appendChild(actionInput);
        
        // User IDs
        userIds.forEach(id => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'user_ids[]';
            idInput.value = id;
            form.appendChild(idInput);
        });
        
        document.body.appendChild(form);
        form.submit();
    }
    
    // Auto hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // 5 seconds
    });
    
    // Delete user confirmation - improved version with better error handling
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-user-btn') || e.target.closest('.delete-user-btn')) {
            e.preventDefault();
            
            const deleteBtn = e.target.classList.contains('delete-user-btn') ? e.target : e.target.closest('.delete-user-btn');
            const userName = deleteBtn.getAttribute('data-user-name');
            const userId = deleteBtn.getAttribute('data-user-id');
            const deleteUrl = deleteBtn.getAttribute('data-delete-url');
            
            console.log('Delete clicked for:', userName, 'URL:', deleteUrl);
            
            // Check for CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                alert('Error: CSRF token tidak ditemukan. Silakan refresh halaman.');
                return;
            }
            
            if (confirm(`Apakah Anda yakin ingin menghapus user "${userName}"?\n\nTindakan ini tidak dapat dibatalkan!`)) {
                // Show loading state
                deleteBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Menghapus...';
                deleteBtn.classList.add('disabled');
                
                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                form.style.display = 'none';
                
                // CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken.content;
                form.appendChild(csrfInput);
                
                // Method override
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                document.body.appendChild(form);
                
                // Add form submit handler for error handling
                form.addEventListener('submit', function() {
                    console.log('Form submitted for user deletion:', userName);
                });
                
                try {
                    form.submit();
                } catch (error) {
                    console.error('Error submitting delete form:', error);
                    alert('Terjadi kesalahan saat menghapus user. Silakan coba lagi.');
                    
                    // Restore button state
                    deleteBtn.innerHTML = '<i class="bx bx-trash me-1"></i> Delete';
                    deleteBtn.classList.remove('disabled');
                    
                    // Remove form
                    document.body.removeChild(form);
                }
            }
        }
    });
</script>
@endpush
