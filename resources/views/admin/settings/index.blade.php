@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">
                Pengaturan Sistem
            </h5>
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
                
                <!-- Debug Info -->
                <div class="alert alert-info alert-sm mb-3">
                    <small>
                        <i class="bx bx-info-circle"></i>
                        Nama Aplikasi Saat Ini: <strong>{{ config('app.name') }}</strong> 
                        | Terakhir Update: {{ date('d-m-Y H:i:s') }}
                    </small>
                </div>

                <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
                            Pengaturan Umum
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                            Keamanan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email" type="button" role="tab" aria-controls="email" aria-selected="false">
                            Email
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="backup-tab" data-bs-toggle="tab" data-bs-target="#backup" type="button" role="tab" aria-controls="backup" aria-selected="false">
                            Backup & Restore
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-3 border border-top-0 rounded-bottom" id="settingsTabsContent">
                    <!-- General Settings -->
                    <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6>Informasi Aplikasi</h6>
                                    <div class="mb-3">
                                        <label for="app_name" class="form-label">Nama Aplikasi</label>
                                        <input type="text" class="form-control" id="app_name" name="app_name" 
                                               value="{{ $profilYayasan['nama_yayasan'] ?? config('app.name') }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama_kepala" class="form-label">Nama Kepala Yayasan</label>
                                        <input type="text" class="form-control" id="nama_kepala" name="nama_kepala" 
                                               value="{{ $profilYayasan['nama_kepala'] ?? '' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="2">{{ $profilYayasan['alamat'] ?? '' }}</textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="telepon" class="form-label">Telepon</label>
                                            <input type="text" class="form-control" id="telepon" name="telepon" 
                                                   value="{{ $profilYayasan['telepon'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" 
                                                   value="{{ $profilYayasan['email'] ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="logo" class="form-label">Logo Aplikasi</label>
                                        <div class="d-flex align-items-center mb-2">
                                            @if(isset($logo) && $logo)
                                                <img src="{{ $logo }}" alt="Logo Aplikasi" class="me-3 border rounded" style="width: 80px; height: 80px; object-fit: cover;" id="current-logo">
                                            @else
                                                <div class="me-3 border rounded d-flex align-items-center justify-content-center text-muted" style="width: 80px; height: 80px;" id="logo-placeholder">
                                                    <i class="bx bx-image" style="font-size: 2rem;"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <small class="text-muted d-block">Logo saat ini</small>
                                                <small class="text-muted">{{ basename($logo ?? 'Belum ada logo') }}</small>
                                            </div>
                                        </div>
                                        <input type="file" class="form-control" id="logo" name="logo" accept="image/png,image/jpg,image/jpeg">
                                        <small class="text-muted">Direkomendasikan: 200x200 piksel (format PNG/JPG, maksimal 2MB)</small>
                                        
                                        <!-- Preview upload -->
                                        <div class="mt-2" id="logo-preview" style="display: none;">
                                            <small class="text-success">Preview logo baru:</small>
                                            <div class="mt-1">
                                                <img id="preview-image" src="" alt="Preview" class="border rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <script>
                                    document.getElementById('logo').addEventListener('change', function(e) {
                                        const file = e.target.files[0];
                                        const preview = document.getElementById('logo-preview');
                                        const previewImage = document.getElementById('preview-image');
                                        
                                        if (file) {
                                            // Validasi file
                                            if (!file.type.match('image.*')) {
                                                alert('Hanya file gambar yang diizinkan!');
                                                e.target.value = '';
                                                preview.style.display = 'none';
                                                return;
                                            }
                                            
                                            if (file.size > 2 * 1024 * 1024) { // 2MB
                                                alert('Ukuran file maksimal 2MB!');
                                                e.target.value = '';
                                                preview.style.display = 'none';
                                                return;
                                            }
                                            
                                            // Show preview
                                            const reader = new FileReader();
                                            reader.onload = function(e) {
                                                previewImage.src = e.target.result;
                                                preview.style.display = 'block';
                                            };
                                            reader.readAsDataURL(file);
                                        } else {
                                            preview.style.display = 'none';
                                        }
                                    });
                                    </script>
                                </div>
                                <div class="col-md-6">
                                    <h6>Pengaturan Tampilan</h6>
                                    <div class="mb-3">
                                        <label for="pagination_limit" class="form-label">Batas Pagination</label>
                                        <input type="number" class="form-control" id="pagination_limit" name="pagination_limit" value="{{ config('app.pagination_limit', 10) }}">
                                        <small class="text-muted">Jumlah item yang ditampilkan per halaman</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_format" class="form-label">Format Tanggal</label>
                                        <select class="form-select" id="date_format" name="date_format">
                                            <option value="d/m/Y" {{ config('app.date_format') == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY (31/12/2025)</option>
                                            <option value="m/d/Y" {{ config('app.date_format') == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY (12/31/2025)</option>
                                            <option value="Y-m-d" {{ config('app.date_format') == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD (2025-12-31)</option>
                                            <option value="d-m-Y" {{ config('app.date_format') == 'd-m-Y' ? 'selected' : '' }}>DD-MM-YYYY (31-12-2025)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>

                    <!-- Security Settings -->
                    <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="section" value="security">
                            <div class="mb-3">
                                <label class="form-label">Keamanan Otentikasi</label>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="enable_2fa" name="enable_2fa" {{ config('app.enable_2fa') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_2fa">Aktifkan Otentikasi Dua Faktor</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="force_password_change" name="force_password_change" {{ config('app.force_password_change') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="force_password_change">Paksa Perubahan Password Berkala (90 hari)</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="password_min_length" class="form-label">Panjang Minimal Password</label>
                                <input type="number" class="form-control" id="password_min_length" name="password_min_length" value="{{ config('app.password_min_length', 8) }}">
                            </div>
                            <div class="mb-3">
                                <label for="session_lifetime" class="form-label">Masa Aktif Sesi (menit)</label>
                                <input type="number" class="form-control" id="session_lifetime" name="session_lifetime" value="{{ config('session.lifetime', 120) }}">
                                <small class="text-muted">Lama waktu user tetap login sebelum harus login ulang</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>

                    <!-- Email Settings -->
                    <div class="tab-pane fade" id="email" role="tabpanel" aria-labelledby="email-tab">
                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="section" value="email">
                            <div class="mb-3">
                                <label for="mail_driver" class="form-label">Driver Email</label>
                                <select class="form-select" id="mail_driver" name="mail_driver">
                                    <option value="smtp" {{ config('mail.default') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                    <option value="sendmail" {{ config('mail.default') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                    <option value="mailgun" {{ config('mail.default') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="mail_host" class="form-label">SMTP Host</label>
                                <input type="text" class="form-control" id="mail_host" name="mail_host" value="{{ config('mail.mailers.smtp.host') }}">
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="mail_port" class="form-label">SMTP Port</label>
                                    <input type="text" class="form-control" id="mail_port" name="mail_port" value="{{ config('mail.mailers.smtp.port') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="mail_encryption" class="form-label">Enkripsi</label>
                                    <select class="form-select" id="mail_encryption" name="mail_encryption">
                                        <option value="tls" {{ config('mail.mailers.smtp.encryption') == 'tls' ? 'selected' : '' }}>TLS</option>
                                        <option value="ssl" {{ config('mail.mailers.smtp.encryption') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                        <option value="" {{ config('mail.mailers.smtp.encryption') == '' ? 'selected' : '' }}>None</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="mail_username" class="form-label">SMTP Username</label>
                                <input type="text" class="form-control" id="mail_username" name="mail_username" value="{{ config('mail.mailers.smtp.username') }}">
                            </div>
                            <div class="mb-3">
                                <label for="mail_password" class="form-label">SMTP Password</label>
                                <input type="password" class="form-control" id="mail_password" name="mail_password" value="{{ config('mail.mailers.smtp.password') }}">
                            </div>
                            <div class="mb-3">
                                <label for="mail_from_address" class="form-label">Alamat Pengirim</label>
                                <input type="email" class="form-control" id="mail_from_address" name="mail_from_address" value="{{ config('mail.from.address') }}">
                            </div>
                            <div class="mb-3">
                                <label for="mail_from_name" class="form-label">Nama Pengirim</label>
                                <input type="text" class="form-control" id="mail_from_name" name="mail_from_name" value="{{ config('mail.from.name') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <button type="button" class="btn btn-info ms-2">Kirim Email Test</button>
                        </form>
                    </div>

                    <!-- Backup & Restore -->
                    <div class="tab-pane fade" id="backup" role="tabpanel" aria-labelledby="backup-tab">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Backup Database</h6>
                                    </div>
                                    <div class="card-body">
                                        <p>Backup database akan mengunduh file SQL yang berisi seluruh data aplikasi.</p>
                                        <form action="{{ route('settings.backupDatabase') }}" method="GET">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bx bx-download me-1"></i> Backup Database
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Restore Database</h6>
                                    </div>
                                    <div class="card-body">
                                        <p>Restore database akan menimpa seluruh data yang ada sekarang. Pastikan Anda telah membuat backup sebelum melakukan restore.</p>
                                        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="section" value="restore">
                                            <div class="mb-3">
                                                <label for="restore_file" class="form-label">File SQL</label>
                                                <input type="file" class="form-control" id="restore_file" name="restore_file" accept=".sql">
                                            </div>
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Anda yakin ingin melakukan restore database? Semua data akan ditimpa!')">
                                                <i class="bx bx-upload me-1"></i> Restore Database
                                            </button>
                                        </form>
                                    </div>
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
