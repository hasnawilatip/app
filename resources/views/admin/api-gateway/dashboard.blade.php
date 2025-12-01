@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">WhatsApp Gateway Dashboard</h5>
                            <p class="mb-4">Monitor dan kelola integrasi WhatsApp Gateway untuk sistem notifikasi otomatis</p>
                            <a href="{{ route('admin.api-gateway.whatsapp') }}" class="btn btn-sm btn-outline-primary">Lihat Config</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" 
                                 height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" 
                                 data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="{{ asset('assets/img/icons/unicons/chart-success.png') }}" alt="chart success" class="rounded">
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1">Pesan Terkirim Hari Ini</span>
                    <h3 class="card-title mb-2" id="today-sent">0</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +72.80%</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="{{ asset('assets/img/icons/unicons/wallet-info.png') }}" alt="Credit Card" class="rounded">
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt6" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <span>Total Notifikasi Bulan Ini</span>
                    <h3 class="card-title text-nowrap mb-1" id="month-total">0</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +28.42%</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="{{ asset('assets/img/icons/unicons/paypal.png') }}" alt="paypal" class="rounded">
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt4" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt4">
                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <span>Tingkat Keberhasilan</span>
                    <h3 class="card-title text-nowrap mb-1" id="success-rate">98.5%</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +2.1%</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <img src="{{ asset('assets/img/icons/unicons/cc-primary.png') }}" alt="cc primary" class="rounded">
                        </div>
                        <div class="dropdown">
                            <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt1">
                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                            </div>
                        </div>
                    </div>
                    <span>Lembaga Aktif</span>
                    <h3 class="card-title text-nowrap mb-2" id="active-lembaga">0</h3>
                    <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +12.2%</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="row">
        <!-- Recent Activity -->
        <div class="col-md-6 col-lg-8 col-xl-8 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Aktivitas Notifikasi Terbaru</h5>
                        <small class="text-muted">Log pengiriman pesan WhatsApp</small>
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="orederStatistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                            <a class="dropdown-item" href="javascript:void(0);">Export</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-column align-items-center gap-1">
                            <h2 class="mb-2" id="total-notifications">0</h2>
                            <span>Total Notifikasi</span>
                        </div>
                    </div>
                    <ul class="p-0 m-0" id="recent-activity">
                        <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-mobile-alt"></i></span>
                            </div>
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                <div class="me-2">
                                    <h6 class="mb-0">Loading...</h6>
                                    <small class="text-muted">Memuat data aktivitas terbaru</small>
                                </div>
                                <div class="user-progress">
                                    <small class="fw-semibold">Sedang memuat</small>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-6 col-lg-4 order-1 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Quick Actions</h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="quickActions" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="quickActions">
                            <a class="dropdown-item" href="javascript:void(0);">Select All</a>
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="card border border-primary">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-cog text-primary mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Konfigurasi</h6>
                                    <small class="text-muted">Setup WhatsApp</small>
                                    <div class="mt-2">
                                        <a href="{{ route('admin.api-gateway.whatsapp') }}" class="btn btn-sm btn-primary">Setup</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-success">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-test-tube text-success mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Test Kirim</h6>
                                    <small class="text-muted">Uji coba pesan</small>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-success" onclick="testWhatsAppMessage()">Test</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-info">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-bar-chart text-info mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Analytics</h6>
                                    <small class="text-muted">Laporan detail</small>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-info">Lihat</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border border-warning">
                                <div class="card-body text-center p-3">
                                    <i class="bx bx-notification text-warning mb-2" style="font-size: 2rem;"></i>
                                    <h6 class="mb-0">Template</h6>
                                    <small class="text-muted">Kelola template</small>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-warning">Edit</button>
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

<!-- Test Modal -->
<div class="modal fade" id="testModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Test WhatsApp Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="testForm">
                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" class="form-control" id="testNumber" placeholder="628123456789" required>
                        <small class="text-muted">Format: 628xxxxxxxxx (tanpa +)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan Test</label>
                        <textarea class="form-control" id="testMessage" rows="3" required>Halo, ini adalah pesan test dari WhatsApp Gateway {{ config('app.name') }}. 

Waktu: {{ date('d/m/Y H:i:s') }}
Status: Test berhasil ✅</textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="sendTestMessage()">Kirim Test</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Test WhatsApp Message Function
function testWhatsAppMessage() {
    $('#testModal').modal('show');
}

function sendTestMessage() {
    const number = document.getElementById('testNumber').value;
    const message = document.getElementById('testMessage').value;
    
    if (!number || !message) {
        alert('Harap isi nomor dan pesan!');
        return;
    }
    
    // Show loading
    const btn = document.querySelector('#testModal .btn-primary');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Mengirim...';
    
    // Simulate API call
    fetch('/admin/api-gateway/test-whatsapp', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            number: number,
            message: message
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Pesan test berhasil dikirim!');
            $('#testModal').modal('hide');
            loadDashboardStats(); // Refresh stats
        } else {
            alert('❌ Gagal mengirim pesan: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan saat mengirim pesan');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = originalText;
    });
}

// Load Dashboard Statistics
function loadDashboardStats() {
    fetch('/admin/api-gateway/stats')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('today-sent').textContent = data.stats.today_sent || 0;
            document.getElementById('month-total').textContent = data.stats.month_total || 0;
            document.getElementById('success-rate').textContent = (data.stats.success_rate || 0) + '%';
            document.getElementById('active-lembaga').textContent = data.stats.active_lembaga || 0;
            document.getElementById('total-notifications').textContent = data.stats.total_notifications || 0;
            
            // Update recent activity
            updateRecentActivity(data.recent_activity || []);
        }
    })
    .catch(error => {
        console.error('Error loading stats:', error);
    });
}

// Update Recent Activity List
function updateRecentActivity(activities) {
    const container = document.getElementById('recent-activity');
    
    if (activities.length === 0) {
        container.innerHTML = `
            <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-secondary"><i class="bx bx-info-circle"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                    <div class="me-2">
                        <h6 class="mb-0">Belum ada aktivitas</h6>
                        <small class="text-muted">Belum ada notifikasi yang dikirim hari ini</small>
                    </div>
                    <div class="user-progress">
                        <small class="fw-semibold text-muted">-</small>
                    </div>
                </div>
            </li>
        `;
        return;
    }
    
    container.innerHTML = activities.map(activity => `
        <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
                <span class="avatar-initial rounded bg-label-${activity.status === 'sent' ? 'success' : activity.status === 'failed' ? 'danger' : 'warning'}">
                    <i class="bx bx-${activity.status === 'sent' ? 'check' : activity.status === 'failed' ? 'x' : 'clock'}"></i>
                </span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                <div class="me-2">
                    <h6 class="mb-0">${activity.type || 'Notifikasi'}</h6>
                    <small class="text-muted">${activity.lembaga_name || 'Unknown'} - ${activity.target || 'No target'}</small>
                </div>
                <div class="user-progress">
                    <small class="fw-semibold">${activity.time || 'Unknown time'}</small>
                </div>
            </div>
        </li>
    `).join('');
}

// Initialize dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardStats();
    
    // Refresh stats every 30 seconds
    setInterval(loadDashboardStats, 30000);
});
</script>
@endsection
