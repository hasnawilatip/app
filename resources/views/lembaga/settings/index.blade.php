@extends('layouts.app_sneat_lembaga')

@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Pengaturan</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('lembaga.dashboard', ['lembaga' => $lembaga->id]) }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Pengaturan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body p-0">
                    <!-- Tab Navigation -->
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="nav-general-tab" data-bs-toggle="tab" 
                                    data-bs-target="#nav-general" type="button" role="tab">
                                <i class="bx bx-cog me-2"></i>Umum & Tampilan
                            </button>
                            <button class="nav-link" id="nav-password-tab" data-bs-toggle="tab" 
                                    data-bs-target="#nav-password" type="button" role="tab">
                                <i class="bx bx-shield-lock me-2"></i>Ubah Password
                            </button>
                            <button class="nav-link" id="nav-notifications-tab" data-bs-toggle="tab" 
                                    data-bs-target="#nav-notifications" type="button" role="tab">
                                <i class="bx bx-bell me-2"></i>Notifikasi
                            </button>
                        </div>
                    </nav>

                    <!-- Tab Content -->
                    <div class="tab-content p-4" id="nav-tabContent">
                        <!-- General Tab - AKTIF -->
                        <div class="tab-pane fade show active" id="nav-general" role="tabpanel">
                            <form action="{{ route('lembaga.settings.general.update', ['lembaga' => $lembaga->id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <h5 class="mb-3">Pengaturan Umum & Tampilan</h5>
                                <p class="text-muted mb-4">Atur tampilan logo, nama singkat, dan preferensi sistem.</p>

                                <div class="row">
                                    <div class="col-lg-8">
                                        <!-- Nama Singkat Lembaga -->
                                        <div class="mb-4">
                                            <div class="card border-primary">
                                                <div class="card-body">
                                                    <h6 class="card-title text-primary">
                                                        <i class="bx bx-text me-2"></i>Tampilan Logo & Nama di Dashboard
                                                    </h6>
                                                    <div class="mb-3">
                                                        <label for="nama_singkat" class="form-label fw-bold">Nama Singkat Lembaga</label>
                                                        <input type="text" 
                                                               class="form-control form-control-lg @error('nama_singkat') is-invalid @enderror" 
                                                               id="nama_singkat" 
                                                               name="nama_singkat" 
                                                               value="{{ old('nama_singkat', $lembaga->nama_singkat) }}"
                                                               maxlength="50"
                                                               placeholder="Contoh: MIN 1, MTs Al-Hidayah, MA Unggulan">
                                                        @error('nama_singkat')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div class="form-text">
                                                            <div class="d-flex align-items-center mt-2">
                                                                <div class="me-3">
                                                                    <strong>Preview:</strong>
                                                                </div>
                                                                <div class="border rounded p-2 bg-light">
                                                                    <i class="bx bx-image me-2 text-muted"></i>
                                                                    <span id="preview-text">
                                                                        @if($lembaga->nama_singkat)
                                                                            {{ strtoupper($lembaga->nama_singkat) }}
                                                                        @else
                                                                            <em class="text-muted">Logo saja</em>
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <small class="text-muted mt-2 d-block">
                                                                Nama singkat ini akan ditampilkan dalam <strong>HURUF KAPITAL</strong> di sebelah logo pada header dashboard. 
                                                                Kosongkan jika ingin menampilkan logo saja tanpa teks.
                                                                <br><strong>Tips:</strong> Gunakan singkatan yang mudah dikenali seperti "MIN 1", "MTs Al-Hidayah", dll.
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-4">
                                        <h6 class="text-muted mb-3">Pengaturan Sistem Lainnya</h6>

                                        <div class="mb-3">
                                            <label for="timezone" class="form-label">Zona Waktu</label>
                                            <select class="form-select" id="timezone" name="timezone">
                                                <option value="Asia/Jakarta" {{ old('timezone', $lembaga->timezone ?? 'Asia/Jakarta') == 'Asia/Jakarta' ? 'selected' : '' }}>
                                                    Asia/Jakarta (WIB)
                                                </option>
                                                <option value="Asia/Makassar" {{ old('timezone', $lembaga->timezone) == 'Asia/Makassar' ? 'selected' : '' }}>
                                                    Asia/Makassar (WITA)
                                                </option>
                                                <option value="Asia/Jayapura" {{ old('timezone', $lembaga->timezone) == 'Asia/Jayapura' ? 'selected' : '' }}>
                                                    Asia/Jayapura (WIT)
                                                </option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="date_format" class="form-label">Format Tanggal</label>
                                            <select class="form-select" id="date_format" name="date_format">
                                                <option value="d/m/Y" {{ old('date_format', $lembaga->date_format ?? 'd/m/Y') == 'd/m/Y' ? 'selected' : '' }}>
                                                    dd/mm/yyyy ({{ now()->format('d/m/Y') }})
                                                </option>
                                                <option value="d-m-Y" {{ old('date_format', $lembaga->date_format) == 'd-m-Y' ? 'selected' : '' }}>
                                                    dd-mm-yyyy ({{ now()->format('d-m-Y') }})
                                                </option>
                                                <option value="Y-m-d" {{ old('date_format', $lembaga->date_format) == 'Y-m-d' ? 'selected' : '' }}>
                                                    yyyy-mm-dd ({{ now()->format('Y-m-d') }})
                                                </option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="time_format" class="form-label">Format Waktu</label>
                                            <select class="form-select" id="time_format" name="time_format">
                                                <option value="H:i" {{ old('time_format', $lembaga->time_format ?? 'H:i') == 'H:i' ? 'selected' : '' }}>
                                                    24 jam ({{ now()->format('H:i') }})
                                                </option>
                                                <option value="h:i A" {{ old('time_format', $lembaga->time_format) == 'h:i A' ? 'selected' : '' }}>
                                                    12 jam ({{ now()->format('h:i A') }})
                                                </option>
                                            </select>
                                        </div>

                                        <div class="mb-4">
                                            <label for="language" class="form-label">Bahasa</label>
                                            <select class="form-select" id="language" name="language">
                                                <option value="id" {{ old('language', $lembaga->language ?? 'id') == 'id' ? 'selected' : '' }}>
                                                    Bahasa Indonesia
                                                </option>
                                                <option value="en" {{ old('language', $lembaga->language) == 'en' ? 'selected' : '' }}>
                                                    English
                                                </option>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-check-lg me-2"></i>Simpan Pengaturan Umum
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Password Tab -->
                        <div class="tab-pane fade" id="nav-password" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-8">
                                    <form action="{{ route('lembaga.settings.password.update', ['lembaga' => $lembaga->id]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <h5 class="mb-3">Ubah Password</h5>
                                        <p class="text-muted mb-4">Untuk keamanan akun, gunakan password yang kuat dengan minimal 8 karakter.</p>

                                        <div class="mb-3">
                                            <label for="current_password" class="form-label">Password Saat Ini *</label>
                                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                                   id="current_password" name="current_password" required>
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password Baru *</label>
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" name="password" required>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru *</label>
                                            <input type="password" class="form-control" 
                                                   id="password_confirmation" name="password_confirmation" required>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-check-lg me-2"></i>Simpan Password Baru
                                        </button>
                                    </form>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <i class="bx bx-shield text-warning me-2"></i>Tips Password Aman
                                            </h6>
                                            <ul class="small mb-0">
                                                <li>Minimal 8 karakter</li>
                                                <li>Kombinasi huruf besar dan kecil</li>
                                                <li>Sertakan angka dan simbol</li>
                                                <li>Hindari informasi pribadi</li>
                                                <li>Jangan gunakan password yang sama di tempat lain</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notifications Tab -->
                        <div class="tab-pane fade" id="nav-notifications" role="tabpanel">
                            <form action="{{ route('lembaga.settings.notifications.update', ['lembaga' => $lembaga->id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <h5 class="mb-3">Pengaturan Notifikasi</h5>
                                <p class="text-muted mb-4">Pilih jenis notifikasi yang ingin Anda terima.</p>

                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="mb-4">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="email_notifications" 
                                                       name="email_notifications" value="1" checked>
                                                <label class="form-check-label" for="email_notifications">
                                                    <strong>Notifikasi Email</strong>
                                                    <div class="text-muted small">Terima notifikasi melalui email untuk aktivitas penting</div>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="sms_notifications" 
                                                       name="sms_notifications" value="1">
                                                <label class="form-check-label" for="sms_notifications">
                                                    <strong>Notifikasi SMS</strong>
                                                    <div class="text-muted small">Terima notifikasi melalui SMS untuk hal mendesak</div>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="push_notifications" 
                                                       name="push_notifications" value="1" checked>
                                                <label class="form-check-label" for="push_notifications">
                                                    <strong>Push Notifications</strong>
                                                    <div class="text-muted small">Terima notifikasi langsung di browser</div>
                                                </label>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-check-lg me-2"></i>Simpan Pengaturan Notifikasi
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.nav-tabs {
    border-bottom: 1px solid #dee2e6;
}

.nav-tabs .nav-link {
    border: none;
    border-bottom: 3px solid transparent;
    color: #6c757d;
    padding: 1rem 1.5rem;
}

.nav-tabs .nav-link:hover {
    border-color: transparent;
    color: #0d6efd;
}

.nav-tabs .nav-link.active {
    color: #0d6efd;
    background-color: transparent;
    border-color: transparent transparent #0d6efd;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.form-switch .form-check-input {
    width: 2em;
    margin-left: -2.5em;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}
</style>
@endpush

@push('scripts')
<script>
// Auto-hide success alert after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.querySelector('.alert-success');
    if (alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    }
    
    // Real-time preview untuk nama singkat
    const namaSingkatInput = document.getElementById('nama_singkat');
    const previewText = document.getElementById('preview-text');
    
    if (namaSingkatInput && previewText) {
        namaSingkatInput.addEventListener('input', function() {
            const value = this.value.trim();
            if (value) {
                previewText.innerHTML = value.toUpperCase();
                previewText.className = '';
            } else {
                previewText.innerHTML = '<em class="text-muted">Logo saja</em>';
            }
        });
    }
    
    // Switch ke tab General jika ada error pada nama_singkat
    @if($errors->has('nama_singkat'))
        const generalTab = document.getElementById('nav-general-tab');
        const generalPane = document.getElementById('nav-general');
        const passwordTab = document.getElementById('nav-password-tab');
        const passwordPane = document.getElementById('nav-password');
        
        if (generalTab && generalPane && passwordTab && passwordPane) {
            // Remove active dari password tab
            passwordTab.classList.remove('active');
            passwordPane.classList.remove('show', 'active');
            
            // Add active ke general tab
            generalTab.classList.add('active');
            generalPane.classList.add('show', 'active');
        }
    @endif
});
</script>
@endpush
