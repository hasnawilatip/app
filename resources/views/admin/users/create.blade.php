@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <h5 class="card-header">Tambah User Baru</h5>
            <div class="card-body">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bx bx-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bx bx-x-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- General Validation Errors -->
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bx bx-error me-2"></i>
                        <strong>Form belum lengkap!</strong> Silakan perbaiki field berikut:
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {!! Form::open(['route' => 'admin.users.store', 'method' => 'POST']) !!}
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : ''), 'required', 'placeholder' => 'Masukkan nama lengkap']) !!}
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'required', 'placeholder' => 'email@example.com']) !!}
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    {!! Form::text('phone', null, [
                        'class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : ''), 
                        'placeholder' => 'contoh: 08123456789',
                        'pattern' => '^(\+62|62|0)8[1-9][0-9]{6,9}$',
                        'title' => 'Masukkan nomor telepon yang valid (contoh: 08123456789)'
                    ]) !!}
                    <small class="text-muted">Format: 08xxxxxxxxx atau +628xxxxxxxxx</small>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    {!! Form::password('password', [
                        'class' => 'form-control' . ($errors->has('password') ? ' is-invalid' : ''), 
                        'required',
                        'minlength' => '8',
                        'pattern' => '(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+',
                        'title' => 'Password harus minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, dan angka'
                    ]) !!}
                    <small class="text-muted">Minimal 8 karakter, mengandung huruf besar, kecil, dan angka</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                    {!! Form::password('password_confirmation', [
                        'class' => 'form-control' . ($errors->has('password_confirmation') ? ' is-invalid' : ''), 
                        'required',
                        'title' => 'Ulangi password yang sama dengan di atas'
                    ]) !!}
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                        {!! Form::checkbox('status', 1, true, ['class' => 'form-check-input', 'id' => 'status']) !!}
                        <label class="form-check-label" for="status">Aktif</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role Awal (Opsional)</label>
                    <select class="form-select{{ $errors->has('initial_role') ? ' is-invalid' : '' }}" name="initial_role">
                        <option value="">Tidak ada role awal</option>
                        <option value="admin" {{ old('initial_role') == 'admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin_lembaga" {{ old('initial_role') == 'admin_lembaga' ? 'selected' : '' }}>Admin Lembaga</option>
                        <option value="guru" {{ old('initial_role') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="wali_murid" {{ old('initial_role') == 'wali_murid' ? 'selected' : '' }}>Wali Murid</option>
                    </select>
                    @error('initial_role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Role dapat ditambahkan nanti</small>
                </div>

                <div class="mb-3" id="lembagaContainer">
                    <label class="form-label">Lembaga <span class="text-danger">*</span></label>
                    <select class="form-select{{ $errors->has('lembaga_id') ? ' is-invalid' : '' }}" name="lembaga_id" id="lembaga_id">
                        <option value="">Pilih Lembaga</option>
                        @if(isset($lembaga) && $lembaga->count() > 0)
                            @foreach($lembaga as $l)
                                <option value="{{ $l->id }}" {{ old('lembaga_id') == $l->id ? 'selected' : '' }}>
                                    {{ $l->nama }}
                                </option>
                            @endforeach
                        @else
                            <option value="" disabled>Tidak ada lembaga tersedia</option>
                        @endif
                    </select>
                    @error('lembaga_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Wajib dipilih untuk role non-admin</small>
                    
                    <!-- Debug info -->
                    <small class="text-info d-block mt-1">
                        Debug: {{ isset($lembaga) ? $lembaga->count() : 0 }} lembaga tersedia
                    </small>
                </div>

                <!-- Field Info -->
                <div class="alert alert-info mt-3">
                    <h6><i class="bx bx-info-circle me-2"></i>Keterangan Pengisian Form:</h6>
                    <ul class="mb-0">
                        <li><span class="text-danger">*</span> = Field wajib diisi</li>
                        <li><strong>Nama, Email, Password</strong> wajib diisi untuk semua user</li>
                        <li><strong>Lembaga</strong> wajib dipilih jika role bukan Admin</li>
                        <li>Field lainnya bersifat opsional</li>
                        <li>Password minimal 8 karakter dengan kombinasi huruf besar, kecil, dan angka</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-2"></i>Simpan User
                    </button>
                </div>

                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Real-time validation
        const passwordInput = document.querySelector('[name="password"]');
        const confirmPasswordInput = document.querySelector('[name="password_confirmation"]');
        const emailInput = document.querySelector('[name="email"]');
        const nameInput = document.querySelector('[name="name"]');
        
        // Name validation
        if (nameInput) {
            nameInput.addEventListener('blur', function() {
                const name = this.value.trim();
                const isValid = name.length >= 2;
                
                this.classList.toggle('is-valid', isValid);
                this.classList.toggle('is-invalid', !isValid && name.length > 0);
            });
        }
        
        // Email validation
        if (emailInput) {
            emailInput.addEventListener('blur', function() {
                const email = this.value.trim();
                const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
                
                this.classList.toggle('is-valid', isValid && email.length > 0);
                this.classList.toggle('is-invalid', !isValid && email.length > 0);
            });
        }
        
        // Password validation
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const isValid = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/.test(password);
                
                this.classList.toggle('is-valid', isValid);
                this.classList.toggle('is-invalid', !isValid && password.length > 0);
                
                // Also validate confirm password if it has value
                if (confirmPasswordInput && confirmPasswordInput.value) {
                    confirmPasswordInput.dispatchEvent(new Event('input'));
                }
            });
        }
        
        // Confirm password validation
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                const password = passwordInput ? passwordInput.value : '';
                const confirmPassword = this.value;
                const isMatch = password === confirmPassword && password.length > 0;
                
                this.classList.toggle('is-valid', isMatch);
                this.classList.toggle('is-invalid', !isMatch && confirmPassword.length > 0);
            });
        }
        
        // Role and Lembaga logic
        const roleSelect = document.querySelector('[name="initial_role"]');
        const lembagaContainer = document.getElementById('lembagaContainer');
        const lembagaSelect = document.getElementById('lembaga_id');
        const form = document.querySelector('form');
        
        function toggleLembagaField() {
            console.log('toggleLembagaField called, current role:', roleSelect.value);
            
            if (roleSelect.value === 'admin' || roleSelect.value === '') {
                lembagaContainer.style.display = 'none';
                lembagaSelect.removeAttribute('required');
                lembagaSelect.value = ''; // Clear selection
                console.log('Hiding lembaga field');
            } else {
                lembagaContainer.style.display = 'block';
                lembagaSelect.setAttribute('required', 'required');
                console.log('Showing lembaga field');
            }
        }
        
        // Initial toggle - show by default for debugging
        console.log('Initial setup, showing lembaga field');
        lembagaContainer.style.display = 'block';
        
        // Then apply correct logic
        setTimeout(() => {
            toggleLembagaField();
        }, 100);
        
        // Handle role change
        roleSelect.addEventListener('change', toggleLembagaField);
        
        // Form validation before submit
        form.addEventListener('submit', function(e) {
            const selectedRole = roleSelect.value;
            const selectedLembaga = lembagaSelect.value;
            
            if (selectedRole && selectedRole !== 'admin' && !selectedLembaga) {
                e.preventDefault();
                alert('Lembaga wajib dipilih untuk role ' + roleSelect.options[roleSelect.selectedIndex].text);
                lembagaSelect.focus();
                return false;
            }
        });
        
        // Show container if there's validation error on lembaga_id or old value present
        @if((old('initial_role') && old('initial_role') !== 'admin') || $errors->has('lembaga_id'))
            lembagaContainer.style.display = 'block';
            if (roleSelect.value && roleSelect.value !== 'admin') {
                lembagaSelect.setAttribute('required', 'required');
            }
        @endif
    });
</script>
@endpush
