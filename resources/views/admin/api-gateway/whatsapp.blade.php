@extends('layouts.admin')

@section('title', 'WhatsApp Gateway Configuration')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="bx bxl-whatsapp text-success me-2"></i>
                        WhatsApp Gateway Configuration
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-2"></i>
                        Konfigurasi WhatsApp Gateway untuk notifikasi otomatis absensi dan pembayaran.
                        <strong>Rekomendasi Provider:</strong> Fonnte.com, Wablas.com, atau WhatsApp Business API
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Configuration Form -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">API Configuration</h5>
                </div>
                <div class="card-body">
                    <form id="whatsapp-config-form">
                        @csrf
                        
                        <!-- Enable WhatsApp -->
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="whatsapp_enabled" 
                                       {{ env('NOTIFICATION_WHATSAPP_ENABLED') ? 'checked' : '' }}>
                                <label class="form-check-label" for="whatsapp_enabled">
                                    <strong>Enable WhatsApp Gateway</strong>
                                </label>
                            </div>
                            <div class="form-text">Aktifkan untuk mengirim notifikasi via WhatsApp</div>
                        </div>

                        <!-- API Provider -->
                        <div class="mb-3">
                            <label for="api_provider" class="form-label">Provider</label>
                            <select class="form-select" id="api_provider">
                                <option value="fonnte">Fonnte.com (Recommended)</option>
                                <option value="wablas">Wablas.com</option>
                                <option value="qontak">Qontak</option>
                                <option value="official">WhatsApp Business API</option>
                                <option value="custom">Custom API</option>
                            </select>
                        </div>

                        <!-- API URL -->
                        <div class="mb-3">
                            <label for="api_url" class="form-label">API URL</label>
                            <input type="url" class="form-control" id="api_url" 
                                   value="{{ env('NOTIFICATION_WHATSAPP_API_URL', 'https://api.fonnte.com/send') }}"
                                   placeholder="https://api.fonnte.com/send">
                            <div class="form-text">Endpoint API untuk mengirim pesan WhatsApp</div>
                        </div>

                        <!-- API Token -->
                        <div class="mb-3">
                            <label for="api_token" class="form-label">API Token</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="api_token" 
                                       value="{{ env('NOTIFICATION_WHATSAPP_API_TOKEN') }}"
                                       placeholder="Masukkan API Token Anda">
                                <button class="btn btn-outline-secondary" type="button" id="toggle-token">
                                    <i class="bx bx-show"></i>
                                </button>
                            </div>
                            <div class="form-text">Token autentikasi dari provider WhatsApp Gateway</div>
                        </div>

                        <!-- Sender Number -->
                        <div class="mb-3">
                            <label for="sender_number" class="form-label">Sender Number</label>
                            <input type="text" class="form-control" id="sender_number" 
                                   value="{{ env('NOTIFICATION_WHATSAPP_SENDER_NUMBER') }}"
                                   placeholder="628123456789">
                            <div class="form-text">Nomor WhatsApp pengirim (format: 628xxxxxxxxx)</div>
                        </div>

                        <!-- Test Configuration -->
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">Test Configuration</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="test_number" class="form-label">Test Number</label>
                                        <input type="text" class="form-control" id="test_number" 
                                               placeholder="628123456789">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="test_message" class="form-label">Test Message</label>
                                        <input type="text" class="form-control" id="test_message" 
                                               value="Test pesan dari Sistem Madrasah! ✅">
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary" id="test-connection">
                                        <i class="bx bx-paper-plane me-2"></i>Send Test Message
                                    </button>
                                    <div id="test-result" class="mt-2"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success me-2">
                                <i class="bx bx-save me-2"></i>Save Configuration
                            </button>
                            <button type="button" class="btn btn-secondary" id="reset-config">
                                <i class="bx bx-reset me-2"></i>Reset to Default
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Setup Guide -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Setup Guide</h5>
                </div>
                <div class="card-body">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h6>Daftar Provider</h6>
                            <p>Buat akun di <a href="https://fonnte.com" target="_blank">Fonnte.com</a> atau provider lainnya</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h6>Dapatkan API Token</h6>
                            <p>Copy API Token dari dashboard provider</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h6>Setup Device</h6>
                            <p>Hubungkan nomor WhatsApp Anda ke provider</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h6>Test & Activate</h6>
                            <p>Test kirim pesan, lalu aktifkan notifikasi</p>
                        </div>
                    </div>

                    <div class="alert alert-warning mt-3">
                        <i class="bx bx-info-circle me-2"></i>
                        <strong>Estimasi Biaya:</strong><br>
                        Fonnte: Rp 200-300/pesan<br>
                        Paket: Rp 50.000/bulan (1000 pesan)
                    </div>
                </div>
            </div>

            <!-- Provider Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Provider Recommendations</h5>
                </div>
                <div class="card-body">
                    <div class="provider-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Fonnte.com</strong>
                                <div class="text-muted small">Indonesia • Easy Setup</div>
                            </div>
                            <span class="badge bg-success">Recommended</span>
                        </div>
                    </div>
                    
                    <div class="provider-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Wablas.com</strong>
                                <div class="text-muted small">Indonesia • Local Support</div>
                            </div>
                            <span class="badge bg-info">Good</span>
                        </div>
                    </div>
                    
                    <div class="provider-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>WhatsApp Business API</strong>
                                <div class="text-muted small">Official • Enterprise</div>
                            </div>
                            <span class="badge bg-warning">Advanced</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.step {
    display: flex;
    margin-bottom: 1rem;
    align-items: flex-start;
}

.step-number {
    width: 30px;
    height: 30px;
    background: #007bff;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 1rem;
    flex-shrink: 0;
}

.step-content h6 {
    margin-bottom: 0.25rem;
}

.step-content p {
    margin-bottom: 0;
    font-size: 0.875rem;
    color: #6c757d;
}

.provider-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid #eee;
}

.provider-item:last-child {
    border-bottom: none;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.getElementById('toggle-token').addEventListener('click', function() {
        const tokenInput = document.getElementById('api_token');
        const icon = this.querySelector('i');
        
        if (tokenInput.type === 'password') {
            tokenInput.type = 'text';
            icon.className = 'bx bx-hide';
        } else {
            tokenInput.type = 'password';
            icon.className = 'bx bx-show';
        }
    });

    // Provider change handler
    document.getElementById('api_provider').addEventListener('change', function() {
        const provider = this.value;
        const apiUrlInput = document.getElementById('api_url');
        
        switch(provider) {
            case 'fonnte':
                apiUrlInput.value = 'https://api.fonnte.com/send';
                break;
            case 'wablas':
                apiUrlInput.value = 'https://console.wablas.com/api/send-message';
                break;
            case 'qontak':
                apiUrlInput.value = 'https://service-chat.qontak.com/api/open/v1/broadcasts/whatsapp/direct';
                break;
            default:
                apiUrlInput.value = '';
        }
    });

    // Test connection
    document.getElementById('test-connection').addEventListener('click', function() {
        const testNumber = document.getElementById('test_number').value;
        const testMessage = document.getElementById('test_message').value;
        const apiUrl = document.getElementById('api_url').value;
        const apiToken = document.getElementById('api_token').value;
        const resultDiv = document.getElementById('test-result');
        
        if (!testNumber || !testMessage || !apiUrl || !apiToken) {
            resultDiv.innerHTML = '<div class="alert alert-warning">Mohon lengkapi semua field untuk test</div>';
            return;
        }

        this.disabled = true;
        this.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Sending...';
        
        resultDiv.innerHTML = '<div class="alert alert-info">Mengirim test message...</div>';

        // Simulate API call - replace with actual API call
        setTimeout(() => {
            // Simulated success response
            resultDiv.innerHTML = '<div class="alert alert-success"><i class="bx bx-check me-2"></i>Test message berhasil dikirim!</div>';
            
            this.disabled = false;
            this.innerHTML = '<i class="bx bx-paper-plane me-2"></i>Send Test Message';
        }, 2000);
    });

    // Save configuration
    document.getElementById('whatsapp-config-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            whatsapp_enabled: document.getElementById('whatsapp_enabled').checked,
            api_url: document.getElementById('api_url').value,
            api_token: document.getElementById('api_token').value,
            sender_number: document.getElementById('sender_number').value
        };

        // Simulate save - replace with actual API call
        alert('Konfigurasi WhatsApp Gateway berhasil disimpan!\n\nSelanjutnya: Aktifkan notifikasi di menu Absensi → Notifications');
    });

    // Reset configuration
    document.getElementById('reset-config').addEventListener('click', function() {
        if (confirm('Reset konfigurasi ke default?')) {
            document.getElementById('whatsapp_enabled').checked = false;
            document.getElementById('api_provider').value = 'fonnte';
            document.getElementById('api_url').value = 'https://api.fonnte.com/send';
            document.getElementById('api_token').value = '';
            document.getElementById('sender_number').value = '';
        }
    });
});
</script>
@endsection
