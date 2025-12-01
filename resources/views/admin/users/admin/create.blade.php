@extends('layouts.app_sneat_superadmin')

@section('title', 'Tambah Admin Lembaga')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">Manajemen User / Admin Lembaga /</span> Tambah Admin
                    </h4>
                    <p class="text-muted">Buat akun admin baru untuk mengelola lembaga</p>
                </div>
                <a href="{{ route('admin.users.admin.admin-users.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.users.admin.admin-users.store') }}" method="POST">
                        @csrf
                        
                        <!-- Lembaga Selection -->
                        <div class="mb-4">
                            <label class="form-label" for="lembaga_id">Lembaga <span class="text-danger">*</span></label>
                            <select class="form-select @error('lembaga_id') is-invalid @enderror" name="lembaga_id" id="lembaga_id" required>
                                <option value="">Pilih Lembaga</option>
                                @foreach($lembagas as $lembaga)
                                    <option value="{{ $lembaga->id }}" {{ old('lembaga_id') == $lembaga->id ? 'selected' : '' }}>
                                        {{ $lembaga->nama }} ({{ $lembaga->jenis_lembaga }})
                                    </option>
                                @endforeach
                            </select>
                            @error('lembaga_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Pilih lembaga yang akan dikelola oleh admin ini</small>
                        </div>

                        <!-- Basic User Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="password_confirmation">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">Nomor Telepon</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.admin.admin-users.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Simpan Admin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Card -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Bantuan</h5>
                    <div class="small text-muted">
                        <p><strong>Admin Lembaga:</strong></p>
                        <p>Admin lembaga memiliki akses untuk mengelola:</p>
                        <ul>
                            <li>Data guru, siswa, dan wali murid</li>
                            <li>Manajemen akademik (kelas, mata pelajaran)</li>
                            <li>Data siswa dan nilai</li>
                            <li>Keuangan lembaga</li>
                            <li>Laporan lembaga</li>
                        </ul>
                        
                        <p><strong>Akses Terbatas:</strong></p>
                        <p>Admin lembaga hanya dapat membuat akun user untuk wali murid dan siswa di lembaganya, tidak dapat mengelola admin lembaga lain.</p>
                        
                        <p><strong>Password:</strong></p>
                        <p>Minimal 8 karakter. Pastikan menggunakan kombinasi huruf dan angka yang aman.</p>
                    </div>
                </div>
            </div>

            <!-- Lembaga Info -->
            <div class="card mt-4" id="lembaga-info" style="display: none;">
                <div class="card-body">
                    <h6 class="card-title">Informasi Lembaga</h6>
                    <div id="lembaga-details" class="small text-muted">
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
    // Handle lembaga selection
    $('#lembaga_id').on('change', function() {
        var lembagaId = $(this).val();
        var lembagaText = $(this).find('option:selected').text();
        
        if (lembagaId) {
            var parts = lembagaText.split(' (');
            var nama = parts[0];
            var jenis = parts[1] ? parts[1].replace(')', '') : '';
            
            $('#lembaga-details').html(`
                <p><strong>Nama:</strong> ${nama}</p>
                <p><strong>Jenis:</strong> ${jenis}</p>
                <p class="mb-0">Admin ini akan memiliki akses penuh untuk mengelola lembaga ini.</p>
            `);
            $('#lembaga-info').show();
        } else {
            $('#lembaga-info').hide();
        }
    });
    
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
    
    // Trigger change event on page load to handle old values
    $('#lembaga_id').trigger('change');
});
</script>
@endpush
