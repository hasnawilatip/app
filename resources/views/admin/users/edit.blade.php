@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">Edit User: {{ $user->name }}</h5>
            <div class="card-body">
                {!! Form::model($user, ['route' => ['admin.users.update', $user->id], 'method' => 'PUT']) !!}
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : ''), 'required', 'placeholder' => 'Masukkan nama lengkap']) !!}
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'required', 'placeholder' => 'email@example.com']) !!}
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    {!! Form::text('phone', null, ['class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : ''), 'placeholder' => 'contoh: 08123456789']) !!}
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nohp" class="form-label">Nomor HP (Legacy)</label>
                    {!! Form::text('nohp', null, ['class' => 'form-control' . ($errors->has('nohp') ? ' is-invalid' : ''), 'placeholder' => 'contoh: 08123456789']) !!}
                    @error('nohp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    {!! Form::password('password', ['class' => 'form-control' . ($errors->has('password') ? ' is-invalid' : '')]) !!}
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah password</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    {!! Form::password('password_confirmation', ['class' => 'form-control']) !!}
                </div>

                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    {!! Form::select('jenis_kelamin', ['L' => 'Laki-laki', 'P' => 'Perempuan'], null, ['class' => 'form-control' . ($errors->has('jenis_kelamin') ? ' is-invalid' : ''), 'placeholder' => 'Pilih Jenis Kelamin']) !!}
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    {!! Form::date('tanggal_lahir', null, ['class' => 'form-control' . ($errors->has('tanggal_lahir') ? ' is-invalid' : '')]) !!}
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    {!! Form::textarea('alamat', null, ['class' => 'form-control' . ($errors->has('alamat') ? ' is-invalid' : ''), 'rows' => 3]) !!}
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <div class="form-check form-switch">
                        {!! Form::checkbox('status', 1, null, ['class' => 'form-check-input', 'id' => 'status']) !!}
                        <label class="form-check-label" for="status">Aktif</label>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">User Roles</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th>Lembaga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($user->activeRoles as $role)
                                    <tr>
                                        <td>{{ $user->getRoleDisplayName($role->role_name) }}</td>
                                        <td>{{ $role->lembaga->nama ?? 'Tidak ada lembaga' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#removeRoleModal"
                                                data-user-id="{{ $user->id }}"
                                                data-role-name="{{ $role->role_name }}"
                                                data-lembaga-id="{{ $role->lembaga_id ?? '' }}">
                                                <i class="bx bx-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Tidak ada role</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm mt-3" 
                            data-bs-toggle="modal" 
                            data-bs-target="#assignRoleModal"
                            data-user-id="{{ $user->id }}"
                            data-user-name="{{ $user->name }}">
                            <i class="bx bx-plus"></i> Tambah Role
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>

<!-- Modal Assign Role -->
<div class="modal fade" id="assignRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Role untuk <span id="userName">{{ $user->name }}</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignRoleForm" method="POST" action="{{ route('admin.users.assign-role', $user->id) }}" autocomplete="off">
                @csrf
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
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
                        @error('role_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3" id="lembagaContainer" style="display: none;">
                        <label class="form-label">Lembaga</label>
                        <select class="form-select" name="lembaga_id">
                            <option value="">Pilih Lembaga</option>
                            @foreach(\App\Models\Lembaga::where('status', true)->get() as $lembaga)
                                <option value="{{ $lembaga->id }}">{{ $lembaga->nama }}</option>
                            @endforeach
                        </select>
                        @error('lembaga_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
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
                @method('DELETE')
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
        const lembagaSelect = document.querySelector('#assignRoleModal [name="lembaga_id"]');
        const assignRoleForm = document.getElementById('assignRoleForm');
        
        roleSelect.addEventListener('change', function() {
            if (this.value === 'admin') {
                lembagaContainer.style.display = 'none';
                lembagaSelect.removeAttribute('required');
            } else {
                lembagaContainer.style.display = 'block';
                lembagaSelect.setAttribute('required', 'required');
            }
        });
        
        // Handle Assign Role Form submission
        assignRoleForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear any previous error messages
            const errorMessages = this.querySelectorAll('.invalid-feedback');
            errorMessages.forEach(el => el.remove());
            
            const formData = new FormData(this);
            const url = this.getAttribute('action');
            
            // Basic validation
            if (!formData.get('role_name')) {
                showError(roleSelect, 'Silakan pilih role');
                return;
            }
            
            if (formData.get('role_name') !== 'admin' && !formData.get('lembaga_id')) {
                showError(lembagaSelect, 'Silakan pilih lembaga');
                return;
            }
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    window.location.reload();
                } else if (data.error) {
                    alert(data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menambahkan role');
            });
        });
        
        // Helper function to show error messages
        function showError(element, message) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback d-block';
            errorDiv.textContent = message;
            element.parentNode.appendChild(errorDiv);
            element.classList.add('is-invalid');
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
                // Only set lembaga_id if it's not empty
                if (lembagaId && lembagaId !== '') {
                    document.getElementById('removeLembagaId').value = lembagaId;
                } else {
                    document.getElementById('removeLembagaId').value = '';
                }
            });
        }
    });
</script>
@endpush
