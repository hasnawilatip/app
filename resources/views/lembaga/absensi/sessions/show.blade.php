@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Session Absensi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold py-3 mb-4">
                <span class="text-muted fw-light">Absensi / Session /</span> Detail
            </h4>
        </div>
        <div>
            <a href="{{ route('lembaga.absensi.sessions.index', $lembaga) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            @if($session->status === 'aktif')
                <button class="btn btn-success me-2" onclick="generateQrCode({{ $session->id }})">
                    <i class="fas fa-qrcode"></i> Generate QR Code
                </button>
                <a href="{{ route('lembaga.absensi.sessions.edit', [$lembaga, $session]) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit"></i> Edit Session
                </a>
                <button class="btn btn-danger" onclick="closeSession({{ $session->id }})">
                    <i class="fas fa-stop"></i> Tutup Session
                </button>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Session Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle text-primary"></i> Informasi Session
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="text-muted">Status</label>
                            <div>
                                @if($session->status === 'aktif')
                                    <span class="badge bg-success fs-6">Aktif</span>
                                @elseif($session->status === 'selesai')
                                    <span class="badge bg-secondary fs-6">Selesai</span>
                                @else
                                    <span class="badge bg-danger fs-6">Dibatalkan</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted">Kelas</label>
                            <div><strong>{{ $session->kelas->nama_kelas }}</strong></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted">Mata Pelajaran</label>
                            <div><strong>{{ $session->mata_pelajaran }}</strong></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted">Guru</label>
                            <div>{{ $session->guru->name }}</div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted">Tanggal</label>
                            <div>{{ $session->tanggal->format('l, d F Y') }}</div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted">Jam</label>
                            <div>{{ date('H:i', strtotime($session->jam_mulai)) }} - {{ date('H:i', strtotime($session->jam_selesai)) }}</div>
                        </div>
                        @if($session->catatan)
                        <div class="col-12 mb-3">
                            <label class="text-muted">Catatan</label>
                            <div>{{ $session->catatan }}</div>
                        </div>
                        @endif
                        <div class="col-12 mb-3">
                            <label class="text-muted">QR Code</label>
                            <div><code>{{ $session->qr_code }}</code></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-primary"></i> Statistik Kehadiran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h3 class="text-primary mb-1">{{ $statistik['total_siswa'] }}</h3>
                                <small class="text-muted">Total Siswa</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h3 class="text-success mb-1">{{ $statistik['total_absen'] }}</h3>
                                <small class="text-muted">Sudah Absen</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h3 class="text-warning mb-1">{{ $statistik['belum_absen'] }}</h3>
                                <small class="text-muted">Belum Absen</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                @php
                                    $persentase = $statistik['total_siswa'] > 0 ? round(($statistik['total_absen'] / $statistik['total_siswa']) * 100) : 0;
                                @endphp
                                <h3 class="text-info mb-1">{{ $persentase }}%</h3>
                                <small class="text-muted">Persentase</small>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar" role="progressbar" style="width: {{ $persentase }}%"></div>
                    </div>

                    <!-- Status Detail -->
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Hadir: {{ $statistik['hadir'] ?? 0 }}</small><br>
                            <small class="text-muted">Terlambat: {{ $statistik['terlambat'] ?? 0 }}</small><br>
                            <small class="text-muted">Sakit: {{ $statistik['sakit'] ?? 0 }}</small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Izin: {{ $statistik['izin'] ?? 0 }}</small><br>
                            <small class="text-muted">Alpha: {{ $statistik['alpha'] ?? 0 }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Siswa -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-users text-primary"></i> Daftar Kehadiran Siswa
                    </h5>
                    <div>
                        <button class="btn btn-outline-primary btn-sm" onclick="exportAbsensi()">
                            <i class="fas fa-download"></i> Export
                        </button>
                        @if($session->status === 'aktif')
                            <button class="btn btn-primary btn-sm" onclick="refreshData()">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NISN</th>
                                    <th>Status</th>
                                    <th>Waktu Absen</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswaList as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                <div class="avatar-initial bg-light rounded-circle">
                                                    {{ substr($item['siswa']->nama_lengkap ?? $item['siswa']->nama ?? 'N', 0, 1) }}
                                                </div>
                                            </div>
                                            <div>
                                                <strong>{{ $item['siswa']->nama_lengkap }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item['siswa']->nisn ?? '-' }}</td>
                                    <td>
                                        @if($item['status'] === 'belum_absen')
                                            <span class="badge bg-secondary">Belum Absen</span>
                                        @elseif($item['record']->status === 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($item['record']->status === 'terlambat')
                                            <span class="badge bg-warning">Terlambat</span>
                                        @elseif($item['record']->status === 'sakit')
                                            <span class="badge bg-info">Sakit</span>
                                        @elseif($item['record']->status === 'izin')
                                            <span class="badge bg-primary">Izin</span>
                                        @else
                                            <span class="badge bg-danger">Alpha</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item['record'])
                                            {{ $item['record']->waktu_absen ? $item['record']->waktu_absen->format('H:i:s') : '-' }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($item['record'] && $item['record']->keterangan)
                                            {{ $item['record']->keterangan }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($session->status === 'aktif')
                                            @if($item['status'] === 'belum_absen')
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-outline-success btn-sm" 
                                                            onclick="markAttendance({{ $item['siswa']->id }}, 'hadir')">
                                                        Hadir
                                                    </button>
                                                    <button class="btn btn-outline-warning btn-sm" 
                                                            onclick="markAttendance({{ $item['siswa']->id }}, 'terlambat')">
                                                        Terlambat
                                                    </button>
                                                    <button class="btn btn-outline-info btn-sm" 
                                                            onclick="markAttendance({{ $item['siswa']->id }}, 'sakit')">
                                                        Sakit
                                                    </button>
                                                    <button class="btn btn-outline-primary btn-sm" 
                                                            onclick="markAttendance({{ $item['siswa']->id }}, 'izin')">
                                                        Izin
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-sm" 
                                                            onclick="markAttendance({{ $item['siswa']->id }}, 'alpha')">
                                                        Alpha
                                                    </button>
                                                </div>
                                            @else
                                                <button class="btn btn-outline-secondary btn-sm" 
                                                        onclick="editAttendance({{ $item['record']->id }})">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                            @endif
                                        @else
                                            <span class="text-muted">Session Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($siswaList->isEmpty())
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada siswa di kelas ini</h5>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">QR Code Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qrCodeContainer">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div id="sessionInfo" class="mt-3" style="display: none;">
                    <h6>{{ $session->mata_pelajaran }}</h6>
                    <p class="text-muted">{{ $session->kelas->nama_kelas }} • {{ $session->tanggal->format('d/m/Y') }} • {{ date('H:i', strtotime($session->jam_mulai)) }} - {{ date('H:i', strtotime($session->jam_selesai)) }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printQrCode()">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Close Session Modal -->
<div class="modal fade" id="closeSessionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tutup Session</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menutup session ini?</p>
                <p class="text-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Session yang sudah ditutup tidak bisa dibuka kembali.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmCloseSession">
                    <i class="fas fa-stop"></i> Tutup Session
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const lembagaId = {{ $lembaga->id }};
const sessionId = {{ $session->id }};

// Generate QR Code
function generateQrCode(sessionId) {
    $('#qrModal').modal('show');
    
    fetch(`/lembaga/${lembagaId}/absensi/sessions/${sessionId}/qr-code`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#qrCodeContainer').html(data.qr_code);
            $('#sessionInfo').show();
        } else {
            $('#qrCodeContainer').html('<div class="alert alert-danger">Gagal generate QR Code</div>');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        $('#qrCodeContainer').html('<div class="alert alert-danger">Terjadi kesalahan</div>');
    });
}

// Close Session
function closeSession(sessionId) {
    $('#closeSessionModal').modal('show');
}

// Confirm Close Session
$('#confirmCloseSession').click(function() {
    fetch(`/lembaga/${lembagaId}/absensi/sessions/${sessionId}/close`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#closeSessionModal').modal('hide');
            location.reload();
        } else {
            alert('Gagal menutup session: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menutup session');
    });
});

// Mark Attendance
function markAttendance(siswaId, status) {
    const keterangan = prompt(`Keterangan untuk status ${status} (opsional):`);
    
    fetch(`/lembaga/${lembagaId}/absensi/records`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        body: JSON.stringify({
            session_id: sessionId,
            siswa_id: siswaId,
            status: status,
            keterangan: keterangan,
            waktu_absen: new Date().toISOString()
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal menyimpan absensi: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan absensi');
    });
}

// Edit Attendance
function editAttendance(recordId) {
    // Redirect to edit page or open modal
    alert('Fitur edit absensi akan segera tersedia');
}

// Export Attendance
function exportAbsensi() {
    window.location.href = `/lembaga/${lembagaId}/absensi/records/session/${sessionId}?export=csv`;
}

// Refresh Data
function refreshData() {
    location.reload();
}

// Print QR Code
function printQrCode() {
    const qrContent = $('#qrCodeContainer').html();
    const sessionTitle = '{{ $session->mata_pelajaran }}';
    const sessionDetails = '{{ $session->kelas->nama_kelas }} • {{ $session->tanggal->format("d/m/Y") }} • {{ date("H:i", strtotime($session->jam_mulai)) }} - {{ date("H:i", strtotime($session->jam_selesai)) }}';
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>QR Code - ${sessionTitle}</title>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; padding: 20px; }
                    .qr-container { margin: 20px 0; }
                    .session-info { margin-top: 20px; }
                    h2 { color: #333; margin-bottom: 10px; }
                    p { color: #666; margin: 5px 0; }
                </style>
            </head>
            <body>
                <h2>${sessionTitle}</h2>
                <p>${sessionDetails}</p>
                <div class="qr-container">${qrContent}</div>
                <p>Scan QR Code ini untuk absensi</p>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

// Auto refresh for active sessions
@if($session->status === 'aktif')
setInterval(function() {
    // Auto refresh every 30 seconds for active sessions
    // location.reload();
}, 30000);
@endif
</script>
@endpush
