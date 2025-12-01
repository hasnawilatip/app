@extends('layouts.lembaga')

@section('title', 'QR Code - ' . $session->session_name)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Session Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-qrcode me-2"></i>{{ $session->session_name }}
                        </h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark">
                                {{ ucfirst($session->status) }}
                            </span>
                            <button class="btn btn-sm btn-light" onclick="toggleFullscreen()">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body text-center">
                    <!-- Session Details -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <strong>Tanggal:</strong><br>
                            {{ \Carbon\Carbon::parse($session->tanggal)->format('d/m/Y') }}
                        </div>
                        <div class="col-md-3">
                            <strong>Waktu:</strong><br>
                            {{ \Carbon\Carbon::parse($session->jam_mulai)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($session->jam_selesai)->format('H:i') }}
                        </div>
                        <div class="col-md-3">
                            <strong>Target:</strong><br>
                            {{ ucfirst($session->user_type) }}
                        </div>
                        <div class="col-md-3">
                            <strong>Hadir:</strong><br>
                            <span class="badge bg-success fs-6">{{ $session->attendanceRecords->count() }}</span>
                        </div>
                    </div>

                    @if($session->kelas)
                    <div class="alert alert-info">
                        <i class="fas fa-chalkboard-teacher"></i> Kelas: {{ $session->kelas->nama }}
                    </div>
                    @endif

                    @if($session->lokasi)
                    <div class="alert alert-secondary">
                        <i class="fas fa-map-marker-alt"></i> Lokasi: {{ $session->lokasi }}
                        @if($session->radius_meter > 0)
                            (Radius: {{ $session->radius_meter }}m)
                        @endif
                    </div>
                    @endif

                    <!-- QR Code Display -->
                    <div class="qr-container mb-4">
                        <div class="qr-wrapper p-4 bg-white border rounded shadow-sm d-inline-block">
                            <div id="qr-code"></div>
                            <p class="mt-3 mb-0 text-center small text-muted">
                                Scan QR code ini untuk absensi
                            </p>
                        </div>
                    </div>

                    <!-- QR Code Info -->
                    <div class="row text-start">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-info-circle text-info"></i> Kode Sesi
                                    </h6>
                                    <code class="fs-6">{{ $session->qr_code }}</code>
                                    <button class="btn btn-sm btn-outline-secondary ms-2" onclick="copyToClipboard('{{ $session->qr_code }}')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-link text-success"></i> Link Absensi
                                    </h6>
                                    <small class="text-muted">
                                        {{ route('attendance.scan', $session->qr_code) }}
                                    </small>
                                    <button class="btn btn-sm btn-outline-secondary ms-2" onclick="copyToClipboard('{{ route('attendance.scan', $session->qr_code) }}')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Real-time Attendance -->
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-users"></i> Kehadiran Real-time
                        <span class="badge bg-primary ms-2" id="attendanceCount">{{ $session->attendanceRecords->count() }}</span>
                    </h6>
                    <div>
                        <button class="btn btn-sm btn-outline-primary" onclick="exportAttendance()">
                            <i class="fas fa-download"></i> Export
                        </button>
                        @if($session->status === 'aktif')
                        <button class="btn btn-sm btn-outline-danger" onclick="closeSession()">
                            <i class="fas fa-stop"></i> Tutup Sesi
                        </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="attendanceTable">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Nama</th>
                                    <th>Tipe</th>
                                    <th>Identitas</th>
                                    <th>Status</th>
                                    <th>Lokasi</th>
                                </tr>
                            </thead>
                            <tbody id="attendanceTableBody">
                                @foreach($session->attendanceRecords->sortByDesc('waktu_scan') as $record)
                                <tr>
                                    <td class="small">{{ $record->waktu_scan->format('H:i:s') }}</td>
                                    <td>
                                        <strong>{{ $record->user->name }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $record->user_type === 'siswa' ? 'info' : ($record->user_type === 'guru' ? 'success' : 'warning') }}">
                                            {{ ucfirst($record->user_type) }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        @if($record->user_reference_id)
                                            @if($record->user_type === 'siswa')
                                                NIS: {{ $record->siswa->nis ?? '-' }}
                                            @elseif($record->user_type === 'guru') 
                                                NIP: {{ $record->guru->nip ?? '-' }}
                                            @else
                                                NIP: {{ $record->staf->nip ?? '-' }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $record->status === 'hadir' ? 'success' : ($record->status === 'terlambat' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $record->lokasi ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        @if($session->attendanceRecords->count() === 0)
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>Belum ada yang absensi</p>
                            <small>Data akan muncul secara real-time</small>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt"></i> Aksi Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-success" onclick="printQR()">
                            <i class="fas fa-print"></i> Print QR Code
                        </button>
                        <button class="btn btn-info" onclick="shareSession()">
                            <i class="fas fa-share"></i> Bagikan Sesi
                        </button>
                        <button class="btn btn-warning" onclick="sendReminder()">
                            <i class="fas fa-bell"></i> Kirim Reminder
                        </button>
                        <a href="{{ route('lembaga.qr-attendance.edit', $session->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit Sesi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Session Stats -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-bar"></i> Statistik Sesi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="stats-item mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-success">Hadir</span>
                            <span class="badge bg-success" id="hadirCount">
                                {{ $session->attendanceRecords->where('status', 'hadir')->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="stats-item mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-warning">Terlambat</span>
                            <span class="badge bg-warning" id="terlambatCount">
                                {{ $session->attendanceRecords->where('status', 'terlambat')->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="stats-item mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-info">Izin</span>
                            <span class="badge bg-info" id="izinCount">
                                {{ $session->attendanceRecords->where('status', 'izin')->count() }}
                            </span>
                        </div>
                    </div>

                    <hr>
                    
                    <div class="text-center">
                        <div class="d-inline-flex align-items-center">
                            <div class="progress-circle me-3" data-percentage="{{ $attendancePercentage }}">
                                <span class="percentage">{{ number_format($attendancePercentage, 1) }}%</span>
                            </div>
                            <div class="text-start">
                                <strong>Tingkat Kehadiran</strong>
                                <br><small class="text-muted">dari target pengguna</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen QR Modal -->
<div class="modal fade" id="fullscreenQRModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">{{ $session->session_name }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="fullscreen-qr-code" class="mb-3"></div>
                <h4 class="text-primary">{{ $session->session_name }}</h4>
                <p class="text-muted">
                    {{ \Carbon\Carbon::parse($session->tanggal)->format('d/m/Y') }} | 
                    {{ \Carbon\Carbon::parse($session->jam_mulai)->format('H:i') }} - 
                    {{ \Carbon\Carbon::parse($session->jam_selesai)->format('H:i') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.qr-wrapper {
    max-width: 300px;
    margin: 0 auto;
}

.progress-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: conic-gradient(#28a745 0deg, #28a745 var(--percentage), #e9ecef var(--percentage), #e9ecef 360deg);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.progress-circle::before {
    content: '';
    width: 45px;
    height: 45px;
    background: white;
    border-radius: 50%;
    position: absolute;
}

.progress-circle .percentage {
    position: relative;
    z-index: 1;
    font-weight: bold;
    font-size: 12px;
    color: #28a745;
}

.stats-item {
    padding: 8px 12px;
    border-radius: 4px;
    background: #f8f9fa;
}

@media print {
    .card-header, .btn, .modal, .navbar {
        display: none !important;
    }
    
    .qr-wrapper {
        page-break-inside: avoid;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
// Generate QR Code
const qrData = {
    session_id: {{ $session->id }},
    qr_code: "{{ $session->qr_code }}",
    url: "{{ route('attendance.scan', $session->qr_code) }}"
};

// Generate main QR code
QRCode.toCanvas(document.getElementById('qr-code'), qrData.url, {
    width: 250,
    margin: 2,
    color: {
        dark: '#000',
        light: '#FFF'
    }
}, function (error) {
    if (error) console.error(error);
});

// Generate fullscreen QR code
QRCode.toCanvas(document.getElementById('fullscreen-qr-code'), qrData.url, {
    width: 400,
    margin: 2,
    color: {
        dark: '#000',
        light: '#FFF'
    }
}, function (error) {
    if (error) console.error(error);
});

// Set progress circle percentage
document.addEventListener('DOMContentLoaded', function() {
    const progressCircles = document.querySelectorAll('.progress-circle');
    progressCircles.forEach(circle => {
        const percentage = circle.getAttribute('data-percentage');
        const deg = (percentage / 100) * 360;
        circle.style.setProperty('--percentage', deg + 'deg');
    });
});

// Real-time updates
let updateInterval;
@if($session->status === 'aktif')
updateInterval = setInterval(() => {
    fetch(`{{ route('lembaga.qr-attendance.attendance-data', $session->id) }}`)
        .then(response => response.json())
        .then(data => {
            // Update attendance count
            document.getElementById('attendanceCount').textContent = data.total;
            document.getElementById('hadirCount').textContent = data.hadir;
            document.getElementById('terlambatCount').textContent = data.terlambat;
            document.getElementById('izinCount').textContent = data.izin;
            
            // Update table (you can implement this to show new entries)
            // updateAttendanceTable(data.records);
        })
        .catch(error => console.error('Error fetching attendance data:', error));
}, 10000); // Update every 10 seconds
@endif

// Utility functions
function toggleFullscreen() {
    const modal = new bootstrap.Modal(document.getElementById('fullscreenQRModal'));
    modal.show();
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Show toast or alert
        const toast = document.createElement('div');
        toast.className = 'toast-message';
        toast.textContent = 'Disalin ke clipboard!';
        toast.style.cssText = 'position:fixed;top:20px;right:20px;background:#28a745;color:white;padding:10px 20px;border-radius:4px;z-index:9999;';
        document.body.appendChild(toast);
        setTimeout(() => document.body.removeChild(toast), 2000);
    });
}

function printQR() {
    window.print();
}

function shareSession() {
    const shareData = {
        title: '{{ $session->session_name }}',
        text: 'Scan QR code untuk absensi: {{ $session->session_name }}',
        url: qrData.url
    };
    
    if (navigator.share) {
        navigator.share(shareData);
    } else {
        copyToClipboard(shareData.url);
    }
}

function sendReminder() {
    if (confirm('Kirim reminder ke semua target pengguna?')) {
        fetch(`{{ route('lembaga.qr-attendance.send-reminder', $session->id) }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message || 'Reminder berhasil dikirim!');
        })
        .catch(error => {
            alert('Gagal mengirim reminder: ' + error.message);
        });
    }
}

function closeSession() {
    if (confirm('Tutup sesi absensi ini? Setelah ditutup, tidak ada lagi yang bisa absensi.')) {
        fetch(`{{ route('lembaga.qr-attendance.close', $session->id) }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
                if (updateInterval) {
                    clearInterval(updateInterval);
                }
            } else {
                alert('Gagal menutup sesi: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan: ' + error.message);
        });
    }
}

function exportAttendance() {
    window.open(`{{ route('lembaga.qr-attendance.export', $session->id) }}`, '_blank');
}

// Cleanup interval on page unload
window.addEventListener('beforeunload', () => {
    if (updateInterval) {
        clearInterval(updateInterval);
    }
});
</script>
@endpush
