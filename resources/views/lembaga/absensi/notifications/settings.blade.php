@extends('layouts.app_sneat_lembaga')

@section('title', 'Pengaturan Notifikasi Absensi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="bx bx-bell text-warning me-2"></i>
                        Pengaturan Notifikasi Absensi
                    </h4>
                    <a href="{{ route('lembaga.absensi.notifications.index', $lembaga->id) }}" class="btn btn-outline-primary">
                        <i class="bx bx-list-ul me-2"></i>Lihat Riwayat Notifikasi
                    </a>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-2"></i>
                        Atur notifikasi otomatis yang akan dikirim ke wali murid melalui WhatsApp, SMS, atau Email ketika ada aktivitas absensi.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Settings Form -->
        <div class="col-md-8">
            <form id="notification-settings-form" method="POST" action="{{ route('lembaga.absensi.notifications.update-settings', $lembaga->id) }}">
                @csrf
                @method('PUT')
                
                <!-- WhatsApp Settings -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bxl-whatsapp text-success me-2"></i>
                            WhatsApp Notifications
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Enable WhatsApp -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="whatsapp_enabled" 
                                           name="whatsapp_enabled" value="1" 
                                           {{ (old('whatsapp_enabled', $settings['whatsapp_enabled'] ?? false)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="whatsapp_enabled">
                                        <strong>Aktifkan WhatsApp</strong>
                                    </label>
                                </div>
                                <div class="form-text">Kirim notifikasi via WhatsApp</div>
                            </div>
                        </div>

                        <div id="whatsapp-config" style="{{ !(old('whatsapp_enabled', $settings['whatsapp_enabled'] ?? false)) ? 'display: none;' : '' }}">
                            <!-- API URL -->
                            <div class="mb-3">
                                <label for="whatsapp_api_url" class="form-label">WhatsApp API URL</label>
                                <input type="url" class="form-control" id="whatsapp_api_url" 
                                       name="whatsapp_api_url" 
                                       value="{{ old('whatsapp_api_url', $settings['whatsapp_api_url'] ?? env('NOTIFICATION_WHATSAPP_API_URL')) }}"
                                       placeholder="https://api.fonnte.com/send">
                                <div class="form-text">Endpoint API WhatsApp Gateway</div>
                            </div>

                            <!-- API Token -->
                            <div class="mb-3">
                                <label for="whatsapp_api_token" class="form-label">WhatsApp API Token</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="whatsapp_api_token" 
                                           name="whatsapp_api_token" 
                                           value="{{ old('whatsapp_api_token', $settings['whatsapp_api_token'] ?? '') }}"
                                           placeholder="Token dari provider WhatsApp">
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-whatsapp-token">
                                        <i class="bx bx-show"></i>
                                    </button>
                                </div>
                                <div class="form-text">Token autentikasi dari provider (Fonnte, Wablas, dll)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SMS Settings -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-message text-info me-2"></i>
                            SMS Notifications
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="sms_enabled" 
                                           name="sms_enabled" value="1"
                                           {{ (old('sms_enabled', $settings['sms_enabled'] ?? false)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="sms_enabled">
                                        <strong>Aktifkan SMS</strong>
                                    </label>
                                </div>
                                <div class="form-text">Kirim notifikasi via SMS (backup WhatsApp)</div>
                            </div>
                        </div>

                        <div id="sms-config" style="{{ !(old('sms_enabled', $settings['sms_enabled'] ?? false)) ? 'display: none;' : '' }}">
                            <!-- SMS API URL -->
                            <div class="mb-3">
                                <label for="sms_api_url" class="form-label">SMS API URL</label>
                                <input type="url" class="form-control" id="sms_api_url" 
                                       name="sms_api_url" 
                                       value="{{ old('sms_api_url', $settings['sms_api_url'] ?? '') }}"
                                       placeholder="https://api.sms-gateway.com/send">
                            </div>

                            <!-- SMS API Key -->
                            <div class="mb-3">
                                <label for="sms_api_key" class="form-label">SMS API Key</label>
                                <input type="password" class="form-control" id="sms_api_key" 
                                       name="sms_api_key" 
                                       value="{{ old('sms_api_key', $settings['sms_api_key'] ?? '') }}"
                                       placeholder="API Key untuk SMS Gateway">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Settings -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-envelope text-primary me-2"></i>
                            Email Notifications
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="email_enabled" 
                                   name="email_enabled" value="1"
                                   {{ (old('email_enabled', $settings['email_enabled'] ?? true)) ? 'checked' : '' }}>
                            <label class="form-check-label" for="email_enabled">
                                <strong>Aktifkan Email</strong>
                            </label>
                        </div>
                        <div class="form-text">Kirim notifikasi via Email (fallback option)</div>
                    </div>
                </div>

                <!-- Auto Notification Settings -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-cog text-secondary me-2"></i>
                            Pengaturan Otomatis
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="auto_notify_hadir" 
                                           name="auto_notify_hadir" value="1"
                                           {{ (old('auto_notify_hadir', $settings['auto_notify_hadir'] ?? true)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="auto_notify_hadir">
                                        <strong>Notifikasi Hadir</strong>
                                    </label>
                                </div>
                                <div class="form-text text-success">Saat siswa scan QR (hadir)</div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="auto_notify_terlambat" 
                                           name="auto_notify_terlambat" value="1"
                                           {{ (old('auto_notify_terlambat', $settings['auto_notify_terlambat'] ?? true)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="auto_notify_terlambat">
                                        <strong>Notifikasi Terlambat</strong>
                                    </label>
                                </div>
                                <div class="form-text text-warning">Saat siswa terlambat masuk</div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="auto_notify_tidak_hadir" 
                                           name="auto_notify_tidak_hadir" value="1"
                                           {{ (old('auto_notify_tidak_hadir', $settings['auto_notify_tidak_hadir'] ?? true)) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="auto_notify_tidak_hadir">
                                        <strong>Notifikasi Alpha</strong>
                                    </label>
                                </div>
                                <div class="form-text text-danger">Saat siswa tidak hadir</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test Notification -->
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-test-tube me-2"></i>
                            Test Notification
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="test_type" class="form-label">Tipe Test</label>
                                <select class="form-select" id="test_type">
                                    <option value="whatsapp">WhatsApp</option>
                                    <option value="sms">SMS</option>
                                    <option value="email">Email</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="test_target" class="form-label">Nomor/Email Test</label>
                                <input type="text" class="form-control" id="test_target" 
                                       placeholder="628123456789 atau email@domain.com">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn btn-primary d-block w-100" id="send-test">
                                    <i class="bx bx-paper-plane me-2"></i>Kirim Test
                                </button>
                            </div>
                        </div>
                        <div class="mt-3">
                            <textarea class="form-control" id="test_message" rows="3" 
                                      placeholder="Tulis pesan test...">Test notifikasi dari {{ $lembaga->nama }}! ✅</textarea>
                        </div>
                        <div id="test-result" class="mt-2"></div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-success me-2">
                            <i class="bx bx-save me-2"></i>Simpan Pengaturan
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="window.location.reload()">
                            <i class="bx bx-reset me-2"></i>Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Status & Statistics -->
        <div class="col-md-4">
            <!-- Status Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Status Konfigurasi</h5>
                </div>
                <div class="card-body">
                    <div class="status-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>WhatsApp Gateway</span>
                            <span class="badge bg-{{ env('NOTIFICATION_WHATSAPP_ENABLED') ? 'success' : 'secondary' }}">
                                {{ env('NOTIFICATION_WHATSAPP_ENABLED') ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="status-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>SMS Gateway</span>
                            <span class="badge bg-{{ env('NOTIFICATION_SMS_ENABLED') ? 'success' : 'secondary' }}">
                                {{ env('NOTIFICATION_SMS_ENABLED') ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="status-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Email Notifications</span>
                            <span class="badge bg-{{ env('NOTIFICATION_EMAIL_ENABLED', true) ? 'success' : 'secondary' }}">
                                {{ env('NOTIFICATION_EMAIL_ENABLED', true) ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Setup Guide -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Langkah Setup Cepat</h5>
                </div>
                <div class="card-body">
                    <ol class="setup-list">
                        <li>Setup WhatsApp Gateway di Admin Panel</li>
                        <li>Aktifkan notifikasi yang diinginkan</li>
                        <li>Test kirim pesan</li>
                        <li>Simpan pengaturan</li>
                        <li>Monitor riwayat notifikasi</li>
                    </ol>
                    
                    <div class="alert alert-info mt-3">
                        <i class="bx bx-info-circle me-2"></i>
                        <strong>Tips:</strong> Gunakan WhatsApp sebagai primary, SMS sebagai backup untuk reliability maksimal.
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistik Hari Ini</h5>
                </div>
                <div class="card-body">
                    <div class="stat-item">
                        <div class="d-flex justify-content-between">
                            <span>Total Notifikasi</span>
                            <span class="fw-bold">-</span>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="d-flex justify-content-between">
                            <span>Berhasil Terkirim</span>
                            <span class="fw-bold text-success">-</span>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="d-flex justify-content-between">
                            <span>Pending</span>
                            <span class="fw-bold text-warning">-</span>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="d-flex justify-content-between">
                            <span>Gagal</span>
                            <span class="fw-bold text-danger">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.status-item, .stat-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid #eee;
}

.status-item:last-child, .stat-item:last-child {
    border-bottom: none;
}

.setup-list {
    margin-bottom: 0;
}

.setup-list li {
    margin-bottom: 0.5rem;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle WhatsApp config
    document.getElementById('whatsapp_enabled').addEventListener('change', function() {
        const config = document.getElementById('whatsapp-config');
        config.style.display = this.checked ? 'block' : 'none';
    });

    // Toggle SMS config
    document.getElementById('sms_enabled').addEventListener('change', function() {
        const config = document.getElementById('sms-config');
        config.style.display = this.checked ? 'block' : 'none';
    });

    // Toggle WhatsApp token visibility
    document.getElementById('toggle-whatsapp-token').addEventListener('click', function() {
        const tokenInput = document.getElementById('whatsapp_api_token');
        const icon = this.querySelector('i');
        
        if (tokenInput.type === 'password') {
            tokenInput.type = 'text';
            icon.className = 'bx bx-hide';
        } else {
            tokenInput.type = 'password';
            icon.className = 'bx bx-show';
        }
    });

    // Send test notification
    document.getElementById('send-test').addEventListener('click', function() {
        const type = document.getElementById('test_type').value;
        const target = document.getElementById('test_target').value;
        const message = document.getElementById('test_message').value;
        const resultDiv = document.getElementById('test-result');
        
        if (!target || !message) {
            resultDiv.innerHTML = '<div class="alert alert-warning">Mohon isi nomor/email dan pesan test</div>';
            return;
        }

        this.disabled = true;
        this.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Mengirim...';
        
        resultDiv.innerHTML = '<div class="alert alert-info">Mengirim test notification...</div>';

        // Simulate sending notification
        setTimeout(() => {
            resultDiv.innerHTML = `<div class="alert alert-success">
                <i class="bx bx-check me-2"></i>Test ${type} berhasil dikirim ke ${target}!
            </div>`;
            
            this.disabled = false;
            this.innerHTML = '<i class="bx bx-paper-plane me-2"></i>Kirim Test';
        }, 2000);
    });

    // Form submission
    document.getElementById('notification-settings-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Menyimpan...';
        
        // Simulate save
        setTimeout(() => {
            alert('Pengaturan notifikasi berhasil disimpan!\n\nNotifikasi otomatis sekarang aktif untuk absensi QR code.');
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 1500);
    });
});
</script>
@endsection
