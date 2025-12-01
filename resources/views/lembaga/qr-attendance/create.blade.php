@extends('layouts.lembaga')

@section('title', 'Buat Sesi Absensi QR Code')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('lembaga.qr-attendance.index') }}">Absensi QR</a>
                    </li>
                    <li class="breadcrumb-item active">Buat Sesi Baru</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus-circle text-primary me-2"></i>Buat Sesi Absensi QR Code
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-cog"></i> Konfigurasi Sesi Absensi
                    </h6>
                </div>
                <div class="card-body">
                    <form id="createSessionForm" method="POST" action="{{ route('lembaga.qr-attendance.store') }}">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="session_name" class="form-label">Nama Sesi *</label>
                                <input type="text" 
                                       class="form-control @error('session_name') is-invalid @enderror" 
                                       id="session_name" 
                                       name="session_name" 
                                       value="{{ old('session_name') }}"
                                       placeholder="Contoh: Masuk Pagi, Mata Pelajaran Matematika"
                                       required>
                                @error('session_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="session_type" class="form-label">Tipe Sesi *</label>
                                <select class="form-select @error('session_type') is-invalid @enderror" 
                                        id="session_type" 
                                        name="session_type" 
                                        required>
                                    <option value="">Pilih Tipe Sesi</option>
                                    <option value="general" {{ old('session_type', $type ?? '') === 'general' ? 'selected' : '' }}>
                                        Umum (Masuk/Pulang)
                                    </option>
                                    <option value="class" {{ old('session_type', $type ?? '') === 'class' ? 'selected' : '' }}>
                                        Kelas (Mata Pelajaran) - Pilih ini untuk memunculkan dropdown kelas
                                    </option>
                                    <option value="meeting" {{ old('session_type', $type ?? '') === 'meeting' ? 'selected' : '' }}>
                                        Rapat/Acara Khusus
                                    </option>
                                </select>
                                <small class="form-text text-muted">
                                    💡 Pilih "Kelas (Mata Pelajaran)" untuk menampilkan pilihan kelas spesifik
                                </small>
                                @error('session_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="user_type" class="form-label">Target Pengguna *</label>
                                <select class="form-select @error('user_type') is-invalid @enderror" 
                                        id="user_type" 
                                        name="user_type" 
                                        required>
                                    <option value="">Pilih Target Pengguna</option>
                                    <option value="siswa" {{ old('user_type') === 'siswa' ? 'selected' : '' }}>
                                        Siswa Saja
                                    </option>
                                    <option value="guru" {{ old('user_type') === 'guru' ? 'selected' : '' }}>
                                        Guru Saja
                                    </option>
                                    <option value="staf" {{ old('user_type') === 'staf' ? 'selected' : '' }}>
                                        Staf Saja
                                    </option>
                                    <option value="all" {{ old('user_type') === 'all' ? 'selected' : '' }}>
                                        Semua Pengguna
                                    </option>
                                </select>
                                @error('user_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6" id="kelasContainer" style="display: none;">
                                <div style="background: yellow; padding: 10px; border: 3px solid red; margin-bottom: 10px;">
                                    <strong style="color: black;">⚠️ TEST VISIBILITY - Jika Anda melihat kotak kuning ini, dropdown sudah muncul!</strong>
                                </div>
                                
                                <label for="kelas_id" class="form-label">
                                    <span style="background: lime; color: black; padding: 2px;">🎓 PILIH KELAS (HIJAU = TERLIHAT)</span>
                                </label>
                                
                                <select class="form-select" id="kelas_id" name="kelas_id" 
                                        style="font-size: 16px !important; font-weight: bold !important; color: red !important; background: yellow !important;">
                                    <option value="" style="color: blue !important; background: white !important; font-weight: bold !important;">== PILIH KELAS ==</option>
                                    
                                    <!-- HARDCODE TEST -->
                                    <option value="1" style="color: red !important; background: cyan !important; font-weight: bold !important;">HARDCODE: Kelas 1A</option>
                                    <option value="2" style="color: red !important; background: cyan !important; font-weight: bold !important;">HARDCODE: Kelas 2A</option>
                                    <option value="3" style="color: red !important; background: cyan !important; font-weight: bold !important;">HARDCODE: Kelas 3A</option>
                                    
                                    <!-- DYNAMIC FROM DATABASE -->
@foreach($kelas as $k)
                                    <option value="{{ $k->id }}" style="color: green !important; background: pink !important; font-weight: bold !important;">DATABASE: {{ $k->nama }} (ID: {{ $k->id }})</option>
@endforeach
                                </select>
                                @error('kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                <!-- Debug info yang lebih detail -->
                                <div class="mt-2 p-2" style="background: #e9ecef; border-radius: 5px; border: 1px solid #dee2e6;">
                                    <small style="color: #000; font-weight: bold;">
                                        📊 Debug Info:<br>
                                        - Total kelas: {{ count($kelas) }}<br>
@foreach($kelas as $k)
                                        - Kelas {{ $k->id }}: "{{ $k->nama }}" (length: {{ strlen($k->nama) }})<br>
@endforeach
                                        - Status: Dropdown kelas siap digunakan!
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="tanggal" class="form-label">Tanggal *</label>
                                <input type="date" 
                                       class="form-control @error('tanggal') is-invalid @enderror" 
                                       id="tanggal" 
                                       name="tanggal" 
                                       value="{{ old('tanggal', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="jam_mulai" class="form-label">Jam Mulai *</label>
                                <input type="time" 
                                       class="form-control @error('jam_mulai') is-invalid @enderror" 
                                       id="jam_mulai" 
                                       name="jam_mulai" 
                                       value="{{ old('jam_mulai') }}"
                                       required>
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="jam_selesai" class="form-label">Jam Selesai *</label>
                                <input type="time" 
                                       class="form-control @error('jam_selesai') is-invalid @enderror" 
                                       id="jam_selesai" 
                                       name="jam_selesai" 
                                       value="{{ old('jam_selesai') }}"
                                       required>
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Location Settings -->
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="lokasi" class="form-label">Lokasi (Opsional)</label>
                                <input type="text" 
                                       class="form-control @error('lokasi') is-invalid @enderror" 
                                       id="lokasi" 
                                       name="lokasi" 
                                       value="{{ old('lokasi') }}"
                                       placeholder="Contoh: Ruang Kelas 7A, Aula, Lapangan">
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="radius_meter" class="form-label">Radius Lokasi (meter)</label>
                                <input type="number" 
                                       class="form-control @error('radius_meter') is-invalid @enderror" 
                                       id="radius_meter" 
                                       name="radius_meter" 
                                       value="{{ old('radius_meter', 50) }}"
                                       min="10" 
                                       max="1000"
                                       placeholder="50">
                                <small class="text-muted">Radius dalam meter untuk validasi lokasi</small>
                                @error('radius_meter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" 
                                      name="deskripsi" 
                                      rows="3"
                                      placeholder="Informasi tambahan tentang sesi absensi ini...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Advanced Settings -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <button class="btn btn-link p-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#advancedSettings">
                                        <i class="fas fa-cog"></i> Pengaturan Lanjutan
                                    </button>
                                </h6>
                            </div>
                            <div class="collapse" id="advancedSettings">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="auto_close" 
                                                       name="settings[auto_close]" 
                                                       value="1"
                                                       {{ old('settings.auto_close') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="auto_close">
                                                    Tutup otomatis setelah jam selesai
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="allow_late" 
                                                       name="settings[allow_late]" 
                                                       value="1"
                                                       {{ old('settings.allow_late', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="allow_late">
                                                    Izinkan absensi terlambat
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="late_tolerance" class="form-label">Toleransi Keterlambatan (menit)</label>
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="late_tolerance" 
                                                   name="settings[late_tolerance]" 
                                                   value="{{ old('settings.late_tolerance', 15) }}"
                                                   min="0" 
                                                   max="120">
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="require_location" 
                                                       name="settings[require_location]" 
                                                       value="1"
                                                       {{ old('settings.require_location') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="require_location">
                                                    Wajibkan validasi lokasi GPS
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('lembaga.qr-attendance.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-qrcode"></i> Buat Sesi & QR Code
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview Panel -->
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-eye"></i> Preview Sesi
                    </h6>
                </div>
                <div class="card-body">
                    <div id="sessionPreview">
                        <div class="text-center text-muted">
                            <i class="fas fa-qrcode fa-3x mb-3"></i>
                            <p>Preview akan muncul setelah Anda mengisi form</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Templates -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-magic"></i> Template Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTemplate('masuk_pagi')">
                            <i class="fas fa-sun"></i> Masuk Pagi (07:00-08:00)
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTemplate('pulang_siang')">
                            <i class="fas fa-moon"></i> Pulang Siang (12:00-13:00)
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="applyTemplate('mata_pelajaran')">
                            <i class="fas fa-chalkboard-teacher"></i> Mata Pelajaran
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="applyTemplate('rapat')">
                            <i class="fas fa-handshake"></i> Rapat Mingguan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Show/hide kelas dropdown based on session type
function toggleKelasContainer() {
    const sessionType = document.getElementById('session_type');
    const kelasContainer = document.getElementById('kelasContainer');
    
    console.log('=== TOGGLE KELAS CONTAINER ===');
    console.log('Session type element:', sessionType);
    console.log('Session type value:', sessionType.value);
    console.log('Kelas container element:', kelasContainer);
    
    if (sessionType.value === 'class') {
        console.log('✅ Showing kelas container...');
        kelasContainer.style.display = 'block';
        kelasContainer.style.opacity = '1';
        kelasContainer.style.visibility = 'visible';
        
        // Force container to be visible
        kelasContainer.setAttribute('style', 'display: block !important; opacity: 1 !important; visibility: visible !important;');
        
        console.log('Container display style:', window.getComputedStyle(kelasContainer).display);
        console.log('Container opacity:', window.getComputedStyle(kelasContainer).opacity);
        
        // Check select element
        const selectElement = document.getElementById('kelas_id');
        console.log('Select element found:', !!selectElement);
        if (selectElement) {
            console.log('Select options count:', selectElement.options.length);
            for (let i = 0; i < selectElement.options.length; i++) {
                const option = selectElement.options[i];
                console.log(`Option ${i}: value="${option.value}", text="${option.text}"`);
            }
        }
        
        // Add alert for user feedback
        setTimeout(() => {
            alert('DROPDOWN KELAS SUDAH MUNCUL!\nCek dropdown di sebelah kanan.\nJika masih kosong, buka Console (F12) untuk debug info.');
        }, 500);
        
    } else {
        console.log('❌ Hiding kelas container...');
        kelasContainer.style.display = 'none';
    }
}

// Add event listener
document.getElementById('session_type').addEventListener('change', toggleKelasContainer);

// Check initial state when page loads
document.addEventListener('DOMContentLoaded', function() {
    toggleKelasContainer();
});

// Update preview when form changes
const formInputs = document.querySelectorAll('#createSessionForm input, #createSessionForm select, #createSessionForm textarea');
formInputs.forEach(input => {
    input.addEventListener('change', updatePreview);
    input.addEventListener('keyup', updatePreview);
});

function updatePreview() {
    const sessionName = document.getElementById('session_name').value || 'Nama Sesi';
    const sessionType = document.getElementById('session_type').value;
    const userType = document.getElementById('user_type').value;
    const tanggal = document.getElementById('tanggal').value;
    const jamMulai = document.getElementById('jam_mulai').value;
    const jamSelesai = document.getElementById('jam_selesai').value;
    const lokasi = document.getElementById('lokasi').value;
    const kelas = document.getElementById('kelas_id');
    const kelasText = kelas.options[kelas.selectedIndex]?.text || '';

    const preview = document.getElementById('sessionPreview');
    
    if (sessionName && sessionType && userType && tanggal && jamMulai && jamSelesai) {
        preview.innerHTML = `
            <div class="card border-primary">
                <div class="card-body">
                    <h6 class="card-title text-primary">${sessionName}</h6>
                    <p class="card-text small">
                        <i class="fas fa-tag"></i> ${sessionType.replace('_', ' ').toUpperCase()}<br>
                        <i class="fas fa-users"></i> ${userType.toUpperCase()}<br>
                        <i class="fas fa-calendar"></i> ${new Date(tanggal).toLocaleDateString('id-ID')}<br>
                        <i class="fas fa-clock"></i> ${jamMulai} - ${jamSelesai}
                        ${kelasText ? '<br><i class="fas fa-chalkboard"></i> ' + kelasText : ''}
                        ${lokasi ? '<br><i class="fas fa-map-marker-alt"></i> ' + lokasi : ''}
                    </p>
                    <div class="text-center">
                        <div class="bg-light p-3 rounded">
                            <i class="fas fa-qrcode fa-3x text-muted"></i>
                            <br><small class="text-muted">QR Code akan dibuat otomatis</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
    } else {
        preview.innerHTML = `
            <div class="text-center text-muted">
                <i class="fas fa-qrcode fa-3x mb-3"></i>
                <p>Preview akan muncul setelah Anda mengisi form</p>
            </div>
        `;
    }
}

// Template functions
function applyTemplate(template) {
    const today = new Date().toISOString().split('T')[0];
    
    switch(template) {
        case 'masuk_pagi':
            document.getElementById('session_name').value = 'Masuk Pagi';
            document.getElementById('session_type').value = 'general';
            document.getElementById('user_type').value = 'all';
            document.getElementById('tanggal').value = today;
            document.getElementById('jam_mulai').value = '07:00';
            document.getElementById('jam_selesai').value = '08:00';
            break;
        case 'pulang_siang':
            document.getElementById('session_name').value = 'Pulang Siang';
            document.getElementById('session_type').value = 'general';
            document.getElementById('user_type').value = 'all';
            document.getElementById('tanggal').value = today;
            document.getElementById('jam_mulai').value = '12:00';
            document.getElementById('jam_selesai').value = '13:00';
            break;
        case 'mata_pelajaran':
            document.getElementById('session_name').value = 'Mata Pelajaran';
            document.getElementById('session_type').value = 'class';
            document.getElementById('user_type').value = 'siswa';
            document.getElementById('tanggal').value = today;
            document.getElementById('jam_mulai').value = '08:00';
            document.getElementById('jam_selesai').value = '09:30';
            break;
        case 'rapat':
            document.getElementById('session_name').value = 'Rapat Mingguan';
            document.getElementById('session_type').value = 'meeting';
            document.getElementById('user_type').value = 'guru';
            document.getElementById('tanggal').value = today;
            document.getElementById('jam_mulai').value = '14:00';
            document.getElementById('jam_selesai').value = '16:00';
            break;
    }
    
    // Trigger change events
    document.getElementById('session_type').dispatchEvent(new Event('change'));
    updatePreview();
}

// Initialize preview
updatePreview();

// Form validation
document.getElementById('createSessionForm').addEventListener('submit', function(e) {
    const jamMulai = document.getElementById('jam_mulai').value;
    const jamSelesai = document.getElementById('jam_selesai').value;
    
    if (jamMulai >= jamSelesai) {
        e.preventDefault();
        alert('Jam selesai harus lebih besar dari jam mulai!');
        return false;
    }
});
</script>
@endpush

@push('styles')
<style>
/* Custom CSS untuk dropdown kelas QR Attendance */
#kelasContainer {
    transition: all 0.3s ease-in-out !important;
}

#kelasContainer select {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
}

#kelasContainer select:focus {
    border-color: #007bff !important;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25) !important;
}

/* Pulse animation */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Highlight animation for options */
#kelasContainer option:hover {
    background-color: #e3f2fd !important;
}

/* Success highlight */
.kelas-highlight {
    animation: highlight 2s ease-in-out;
}

@keyframes highlight {
    0% { background-color: transparent; }
    50% { background-color: #d4edda; }
    100% { background-color: transparent; }
}
</style>
@endpush
