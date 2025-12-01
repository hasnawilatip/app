@extends('layouts.app_sneat_lembaga')

@section('title', 'Kelola Session Absensi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold py-3 mb-4">
                <span class="text-muted fw-light">Absensi /</span> Kelola Session
            </h4>
        </div>
        <div>
            <a href="{{ route('lembaga.absensi.dashboard', $lembaga) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
            <a href="{{ route('lembaga.absensi.sessions.create', $lembaga) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Session Baru
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="tanggal_dari" class="form-label">Tanggal Dari</label>
                    <input type="date" class="form-control" id="tanggal_dari" name="tanggal_dari" 
                           value="{{ request('tanggal_dari') }}">
                </div>
                <div class="col-md-3">
                    <label for="tanggal_sampai" class="form-label">Tanggal Sampai</label>
                    <input type="date" class="form-control" id="tanggal_sampai" name="tanggal_sampai" 
                           value="{{ request('tanggal_sampai') }}">
                </div>
                <div class="col-md-3">
                    <label for="kelas_id" class="form-label">Kelas</label>
                    <select class="form-select" id="kelas_id" name="kelas_id">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua Status</option>
                        @foreach($statusList as $key => $value)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('lembaga.absensi.sessions.index', $lembaga) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Reset
                    </a>
                    <a href="{{ route('lembaga.absensi.sessions.export', $lembaga) }}?format=csv" class="btn btn-success ms-2">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Sessions Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Session Absensi ({{ $sessions->total() }} session)</h5>
        </div>
        <div class="card-body p-0">
            @if($sessions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru</th>
                                <th>Status</th>
                                <th>Kehadiran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $session)
                            @php
                                $stats = $session->getStatistik();
                                $progress = $stats['total_siswa'] > 0 ? round(($stats['total_absen'] / $stats['total_siswa']) * 100) : 0;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $session->tanggal->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $session->tanggal->format('l') }}</small>
                                </td>
                                <td>
                                    {{ date('H:i', strtotime($session->jam_mulai)) }} - 
                                    {{ date('H:i', strtotime($session->jam_selesai)) }}
                                </td>
                                <td>
                                    <strong>{{ $session->kelas->nama }}</strong>
                                </td>
                                <td>{{ $session->mata_pelajaran }}</td>
                                <td>{{ $session->guru->name }}</td>
                                <td>
                                    @if($session->status === 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif($session->status === 'selesai')
                                        <span class="badge bg-secondary">Selesai</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress me-2" style="width: 80px; height: 8px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ $progress }}%"
                                                 title="{{ $stats['total_absen'] }}/{{ $stats['total_siswa'] }} siswa">
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            {{ $stats['total_absen'] }}/{{ $stats['total_siswa'] }}
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <!-- Detail Session -->
                                        <a href="{{ route('lembaga.absensi.sessions.show', [$lembaga, $session]) }}" 
                                           class="btn btn-outline-primary btn-sm" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- QR Code - untuk session aktif -->
                                        @if($session->status === 'aktif')
                                            <button class="btn btn-outline-success btn-sm" 
                                                    onclick="generateQrCode({{ $session->id }})" title="Generate QR Code">
                                                <i class="fas fa-qrcode"></i>
                                            </button>
                                        @endif
                                        
                                        <!-- Edit Session - untuk semua status -->
                                        <a href="{{ route('lembaga.absensi.sessions.edit', [$lembaga, $session]) }}" 
                                           class="btn btn-outline-warning btn-sm" title="Edit Session">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Close Session - hanya untuk session aktif -->
                                        @if($session->status === 'aktif')
                                            <button class="btn btn-outline-secondary btn-sm" 
                                                    onclick="closeSession({{ $session->id }})" title="Tutup Session">
                                                <i class="fas fa-stop"></i>
                                            </button>
                                        @endif
                                        
                                        <!-- Delete Session - untuk semua status -->
                                        <button class="btn btn-outline-danger btn-sm" 
                                                onclick="deleteSession({{ $session->id }})" title="Hapus Session">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white">
                    {{ $sessions->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada session absensi</h5>
                    <p class="text-muted">Mulai buat session absensi untuk mengatur kehadiran siswa</p>
                    <a href="{{ route('lembaga.absensi.sessions.create', $lembaga) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Buat Session Pertama
                    </a>
                </div>
            @endif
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
                    <h6 id="sessionTitle"></h6>
                    <p id="sessionDetails" class="text-muted"></p>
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
let currentSessionId = null;

// Generate QR Code
function generateQrCode(sessionId) {
    console.log('Generating QR Code for session:', sessionId);
    currentSessionId = sessionId;
    $('#qrModal').modal('show');
    
    // Show loading state
    $('#qrCodeContainer').html(`
        <div class="d-flex justify-content-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Generating QR Code...</span>
            </div>
        </div>
    `);
    
    fetch(`/lembaga/{{ $lembaga->id }}/absensi/sessions/${sessionId}/qr-code`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            $('#qrCodeContainer').html(data.qr_code);
            $('#sessionTitle').text(data.session_info.mata_pelajaran || 'Session Absensi');
            $('#sessionDetails').text(`${data.session_info.kelas} • ${data.session_info.tanggal} • ${data.session_info.jam}`);
            $('#sessionInfo').show();
        } else {
            $('#qrCodeContainer').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    ${data.error || 'Gagal generate QR Code'}
                </div>
            `);
        }
    })
    .catch(error => {
        console.error('Error details:', error);
        $('#qrCodeContainer').html(`
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Terjadi kesalahan: ${error.message}
            </div>
        `);
    });
}

// Close Session
function closeSession(sessionId) {
    currentSessionId = sessionId;
    $('#closeSessionModal').modal('show');
}

// Confirm Close Session
$('#confirmCloseSession').click(function() {
    if (currentSessionId) {
        fetch(`/lembaga/${lembagaId}/absensi/sessions/${currentSessionId}/close`, {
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
    }
});

// Delete Session
function deleteSession(sessionId) {
    if (confirm('Apakah Anda yakin ingin menghapus session ini? Data absensi yang terkait juga akan ikut terhapus.')) {
        
        console.log('Deleting session ID:', sessionId);
        
        // Construct proper URL for delete
        const deleteUrl = `{{ route('lembaga.absensi.sessions.index', $lembaga) }}/${sessionId}`;
        console.log('Delete URL:', deleteUrl);
        
        fetch(deleteUrl, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // Show success message
                const alert = $(`
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        ${data.message || 'Session berhasil dihapus!'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `);
                $('.container-fluid').prepend(alert);
                
                // Reload page after short delay
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                alert('Gagal menghapus session: ' + (data.message || 'Terjadi kesalahan'));
            }
        })
        .catch(error => {
            console.error('Error details:', error);
            alert('Terjadi kesalahan saat menghapus session: ' + error.message);
        });
    }
}

// Print QR Code
function printQrCode() {
    const qrContent = $('#qrCodeContainer').html();
    const sessionTitle = $('#sessionTitle').text();
    const sessionDetails = $('#sessionDetails').text();
    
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
</script>
@endpush
