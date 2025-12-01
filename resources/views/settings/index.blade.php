@extends('layouts.app_sneat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Profil Yayasan</h5>
                    <p class="text-muted mb-0">Kelola informasi lengkap profil yayasan/sekolah</p>
                    <small class="text-info">
                        <i class="bx bx-info-circle"></i>
                        Nama Aplikasi Saat Ini: <strong>{{ config('app.name') }}</strong> 
                        | Terakhir Update: {{ date('d-m-Y H:i:s') }}
                    </small>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            @if(session('updated_name'))
                                <br><strong>Nama Aplikasi Saat Ini: {{ session('updated_name') }}</strong>
                            @endif
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <script>
                            // Force page reload after successful update
                            setTimeout(function() {
                                location.reload(true); // Force reload from server
                            }, 2000);
                        </script>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs" id="profilTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="data-tab" data-bs-toggle="tab" data-bs-target="#data" type="button" role="tab">
                                <i class="bx bx-building me-1"></i>Data Yayasan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="logo-tab" data-bs-toggle="tab" data-bs-target="#logo" type="button" role="tab">
                                <i class="bx bx-image me-1"></i>Logo & Identitas
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="backup-tab" data-bs-toggle="tab" data-bs-target="#backup" type="button" role="tab">
                                <i class="bx bx-download me-1"></i>Backup Data
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="profilTabsContent">
                        
                        <!-- Tab Data Yayasan -->
                        <div class="tab-pane fade show active" id="data" role="tabpanel">
                            <div class="row mt-4">
                                <!-- Form Input -->
                                <div class="col-md-8">
                                    <h6 class="text-primary mb-3">Input Data Profil Yayasan</h6>
                                    <form method="POST" action="{{ route('settings.updateProfilYayasan') }}?t={{ time() }}" id="settingsForm">
                                        @csrf
                                        
                                        <!-- Debug Info -->
                                        <div class="alert alert-info alert-sm mb-3">
                                            <small>
                                                <i class="bx bx-code-alt"></i>
                                                Debug: config('app.name') = "{{ config('app.name') }}"
                                            </small>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="nama_yayasan" class="form-label">Nama Yayasan/Sekolah <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('nama_yayasan') is-invalid @enderror" 
                                                       id="nama_yayasan" name="nama_yayasan" value="{{ $profilYayasan['nama_yayasan'] }}" required>
                                                @error('nama_yayasan')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="nama_kepala" class="form-label">Nama Kepala Yayasan <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('nama_kepala') is-invalid @enderror" 
                                                       id="nama_kepala" name="nama_kepala" value="{{ $profilYayasan['nama_kepala'] }}" required>
                                                @error('nama_kepala')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                                      id="alamat" name="alamat" rows="3" required>{{ $profilYayasan['alamat'] }}</textarea>
                                            @error('alamat')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="telepon" class="form-label">Nomor Telepon</label>
                                                <input type="tel" class="form-control @error('telepon') is-invalid @enderror" 
                                                       id="telepon" name="telepon" value="{{ $profilYayasan['telepon'] }}">
                                                @error('telepon')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                       id="email" name="email" value="{{ $profilYayasan['email'] }}">
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="website" class="form-label">Website</label>
                                                <input type="url" class="form-control @error('website') is-invalid @enderror" 
                                                       id="website" name="website" value="{{ $profilYayasan['website'] }}" placeholder="https://example.com">
                                                @error('website')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="tahun_berdiri" class="form-label">Tahun Berdiri</label>
                                                <input type="number" class="form-control @error('tahun_berdiri') is-invalid @enderror" 
                                                       id="tahun_berdiri" name="tahun_berdiri" value="{{ $profilYayasan['tahun_berdiri'] }}" 
                                                       min="1900" max="2025">
                                                @error('tahun_berdiri')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="npsn" class="form-label">NPSN</label>
                                                <input type="text" class="form-control @error('npsn') is-invalid @enderror" 
                                                       id="npsn" name="npsn" value="{{ $profilYayasan['npsn'] }}">
                                                @error('npsn')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="nsm" class="form-label">NSM</label>
                                                <input type="text" class="form-control @error('nsm') is-invalid @enderror" 
                                                       id="nsm" name="nsm" value="{{ $profilYayasan['nsm'] }}">
                                                @error('nsm')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="status_sekolah" class="form-label">Status Sekolah <span class="text-danger">*</span></label>
                                                <select class="form-select @error('status_sekolah') is-invalid @enderror" 
                                                        id="status_sekolah" name="status_sekolah" required>
                                                    <option value="Swasta" {{ $profilYayasan['status_sekolah'] == 'Swasta' ? 'selected' : '' }}>Swasta</option>
                                                    <option value="Negeri" {{ $profilYayasan['status_sekolah'] == 'Negeri' ? 'selected' : '' }}>Negeri</option>
                                                </select>
                                                @error('status_sekolah')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="akreditasi" class="form-label">Akreditasi</label>
                                            <select class="form-select @error('akreditasi') is-invalid @enderror" 
                                                    id="akreditasi" name="akreditasi">
                                                <option value="">Pilih Akreditasi</option>
                                                <option value="A" {{ $profilYayasan['akreditasi'] == 'A' ? 'selected' : '' }}>A</option>
                                                <option value="B" {{ $profilYayasan['akreditasi'] == 'B' ? 'selected' : '' }}>B</option>
                                                <option value="C" {{ $profilYayasan['akreditasi'] == 'C' ? 'selected' : '' }}>C</option>
                                                <option value="Belum Terakreditasi" {{ $profilYayasan['akreditasi'] == 'Belum Terakreditasi' ? 'selected' : '' }}>Belum Terakreditasi</option>
                                            </select>
                                            @error('akreditasi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-save me-1"></i>Simpan Profil Yayasan
                                        </button>
                                    </form>
                                </div>

                                <!-- Output/Display -->
                                <div class="col-md-4">
                                    <h6 class="text-success mb-3">Output Data Saat Ini</h6>
                                    <div class="card border-success">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <strong>Nama Yayasan:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['nama_yayasan'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Kepala Yayasan:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['nama_kepala'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Alamat:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['alamat'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Telepon:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['telepon'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Email:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['email'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Website:</strong><br>
                                                <span class="text-muted">
                                                    @if($profilYayasan['website'])
                                                        <a href="{{ $profilYayasan['website'] }}" target="_blank" class="text-primary">{{ $profilYayasan['website'] }}</a>
                                                    @else
                                                        -
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>NPSN:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['npsn'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>NSM:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['nsm'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Status:</strong><br>
                                                <span class="badge bg-{{ $profilYayasan['status_sekolah'] == 'Negeri' ? 'primary' : 'success' }}">
                                                    {{ $profilYayasan['status_sekolah'] }}
                                                </span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Akreditasi:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['akreditasi'] ?: '-' }}</span>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Tahun Berdiri:</strong><br>
                                                <span class="text-muted">{{ $profilYayasan['tahun_berdiri'] ?: '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Logo & Identitas -->
                        <div class="tab-pane fade" id="logo" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <h6 class="text-muted">Logo Saat Ini</h6>
                                    <div class="border rounded p-3 text-center">
                                        <img src="{{ $logo }}" alt="Logo Yayasan" class="img-fluid" style="max-width:150px; max-height:150px;">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted">Upload Logo Baru</h6>
                                    <form method="POST" action="{{ route('settings.uploadLogo') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="logo" class="form-label">Pilih File Logo</label>
                                            <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" 
                                                   accept="image/*" required>
                                            @error('logo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Format: PNG, JPG, JPEG, GIF. Maksimal 2MB.</div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bx bx-upload me-1"></i>Upload Logo
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Backup Database -->
                        <div class="tab-pane fade" id="backup" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-8">
                                    <h6 class="text-muted">Backup Database</h6>
                                    <p class="text-muted">Download backup database dalam format SQL untuk keperluan cadangan data.</p>
                                    <div class="alert alert-info">
                                        <i class="bx bx-info-circle me-2"></i>
                                        Backup akan mencakup semua data aplikasi termasuk profil yayasan, data siswa, pembayaran, dan pengaturan lainnya.
                                    </div>
                                    <a href="{{ route('settings.backupDatabase') }}" class="btn btn-success">
                                        <i class="bx bx-download me-1"></i>Backup & Download Database
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const settingsForm = document.getElementById('settingsForm');
    const submitBtn = settingsForm.querySelector('button[type="submit"]');
    
    settingsForm.addEventListener('submit', function(e) {
        // Show loading state
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Menyimpan...';
        submitBtn.disabled = true;
        
        // Add current timestamp to debug
        console.log('Form submitted at:', new Date().toLocaleString());
        console.log('Current app name:', document.querySelector('.alert-info small').textContent);
    });
    
    // Auto-refresh page title when form is submitted successfully
    @if(session('success'))
        // Update page title immediately
        document.title = '{{ config("app.name") }} - Pengaturan Sistem';
        
        // Update brand text in layout if exists
        const brandText = document.querySelector('.app-brand-text');
        if (brandText) {
            brandText.textContent = '{{ config("app.name") }}';
            brandText.title = '{{ config("app.name") }}';
        }
        
        console.log('Settings updated successfully. New name:', '{{ config("app.name") }}');
    @endif
});
</script>
@endpush
