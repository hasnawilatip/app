@extends('layouts.app_sneat_lembaga')

@section('title', 'Tambah User - ' . $lembaga->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold py-3 mb-2">
                        <span class="text-muted fw-light">{{ $lembaga->nama }} / Manajemen User /</span> Tambah User
                    </h4>
                    <p class="text-muted">Buat akun user baru untuk wali murid atau siswa</p>
                </div>
                <a href="{{ route('lembaga.users.manage.index', $lembaga->id) }}" class="btn btn-outline-secondary">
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
                    <form action="{{ route('lembaga.users.manage.store', $lembaga->id) }}" method="POST">
                        @csrf
                        
                        <!-- Role Selection -->
                        <div class="mb-4">
                            <label class="form-label" for="role_name">Role User <span class="text-danger">*</span></label>
                            <select class="form-select select2 @error('role_name') is-invalid @enderror" 
                                    name="role_name" 
                                    id="role_name" 
                                    required
                                    data-placeholder="Pilih Role"
                                    data-allow-clear="true">
                                <option value="">Pilih Role</option>
                                <option value="wali" {{ old('role_name') == 'wali' ? 'selected' : '' }}>Wali Murid</option>
                                <option value="siswa" {{ old('role_name') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                                <option value="guru" {{ old('role_name') == 'guru' ? 'selected' : '' }}>Guru</option>
                            </select>
                            @error('role_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Related Person Selection -->
                        <div class="mb-4" id="related-person-section" style="display: none;">
                            <!-- Wali Murid Selection -->
                            <div id="wali-selection" style="display: none;">
                                <label class="form-label" for="wali_murid_id">Pilih Wali Murid</label>
                                <select class="form-select select2" 
                                        name="related_id" 
                                        id="wali_murid_id"
                                        data-placeholder="Pilih Wali Murid"
                                        data-allow-clear="true">
                                    <option value="">Pilih Wali Murid (Opsional)</option>
                                    @foreach($availableWaliMurid as $wali)
                                        <option value="{{ $wali->id }}" {{ old('related_id') == $wali->id ? 'selected' : '' }}>
                                            {{ $wali->nama }}
                                            @if($wali->user_id)
                                                (Sudah punya user account)
                                            @else
                                                (Belum punya user account)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Pilih wali murid untuk menghubungkan dengan akun ini</small>
                            </div>

                            <!-- Siswa Selection -->
                            <div id="siswa-selection" style="display: none;">
                                <label class="form-label" for="siswa_id">Pilih Siswa</label>
                                <select class="form-select select2" 
                                        name="related_id" 
                                        id="siswa_id"
                                        data-placeholder="Pilih Siswa"
                                        data-allow-clear="true">
                                    <option value="">Pilih Siswa (Opsional)</option>
                                    @foreach($availableSiswa as $siswa)
                                        <option value="{{ $siswa->id }}" {{ old('related_id') == $siswa->id ? 'selected' : '' }}>
                                            {{ $siswa->nama }} - {{ $siswa->kelasRelation ? $siswa->kelasRelation->nama : 'Tidak ada kelas' }}
                                            @if($siswa->user_id)
                                                (Sudah punya user account)
                                            @else
                                                (Belum punya user account)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Pilih siswa untuk menghubungkan dengan akun ini</small>
                            </div>

                            <!-- Guru Selection -->
                            <div id="guru-selection" style="display: none;">
                                <label class="form-label" for="guru_id">Pilih Guru</label>
                                <select class="form-select select2" 
                                        name="related_id" 
                                        id="guru_id"
                                        data-placeholder="Pilih Guru"
                                        data-allow-clear="true">
                                    <option value="">Pilih Guru (Opsional)</option>
                                    @foreach($availableGuru as $guru)
                                        <option value="{{ $guru->id }}" {{ old('related_id') == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->nama }} - {{ $guru->jabatan ?? 'Guru' }}
                                            @if($guru->user_id)
                                                (Sudah punya user account)
                                            @else
                                                (Belum punya user account)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Pilih guru untuk menghubungkan dengan akun ini</small>
                            </div>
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
                            <a href="{{ route('lembaga.users.manage.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Simpan User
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
                        <p><strong>Role User:</strong></p>
                        <ul>
                            <li><strong>Wali Murid:</strong> Akun untuk orang tua/wali siswa</li>
                            <li><strong>Siswa:</strong> Akun untuk siswa</li>
                        </ul>
                        
                        <p><strong>Menghubungkan dengan Data Existing:</strong></p>
                        <p>Anda dapat menghubungkan akun user dengan data wali murid atau siswa yang sudah ada di sistem.</p>
                        
                        <p><strong>Password:</strong></p>
                        <p>Minimal 8 karakter. Pastikan menggunakan kombinasi huruf dan angka yang aman.</p>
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
    // Handle role selection change
    $('#role_name').on('change', function() {
        var role = $(this).val();
        var relatedSection = $('#related-person-section');
        var waliSelection = $('#wali-selection');
        var siswaSelection = $('#siswa-selection');
        var guruSelection = $('#guru-selection');
        
        if (role === 'wali') {
            relatedSection.show();
            waliSelection.show();
            siswaSelection.hide();
            guruSelection.hide();
            // Clear other selections
            $('#siswa_id').val('');
            $('#guru_id').val('');
        } else if (role === 'siswa') {
            relatedSection.show();
            siswaSelection.show();
            waliSelection.hide();
            guruSelection.hide();
            // Clear other selections
            $('#wali_murid_id').val('');
            $('#guru_id').val('');
        } else if (role === 'guru') {
            relatedSection.show();
            guruSelection.show();
            waliSelection.hide();
            siswaSelection.hide();
            // Clear other selections
            $('#wali_murid_id').val('');
            $('#siswa_id').val('');
        } else {
            relatedSection.hide();
            waliSelection.hide();
            siswaSelection.hide();
            guruSelection.hide();
        }
    });
    
    // Trigger change event on page load to handle old values
    $('#role_name').trigger('change');
});
</script>
@endpush
