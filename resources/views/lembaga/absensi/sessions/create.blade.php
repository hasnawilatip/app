@extends('layouts.app_sneat_lembaga')

@section('title', 'Buat Session Absensi')

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold py-3 mb-4">
                <span class="text-muted fw-light">Absensi / Session /</span> Buat Baru
            </h4>
        </div>
        <div>
            <a href="{{ route('lembaga.absensi.sessions.index', $lembaga) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus text-primary"></i> Buat Session Absensi Baru
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('lembaga.absensi.sessions.store', $lembaga) }}">
                        @csrf
                        
                        <div class="row">
                            <!-- Kelas -->
                            <div class="col-md-6 mb-3">
                                <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('kelas_id') is-invalid @enderror" id="kelas_id" name="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Guru -->
                            <div class="col-md-6 mb-3">
                                <label for="guru_id" class="form-label">Guru <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('guru_id') is-invalid @enderror" id="guru_id" name="guru_id" required>
                                    <option value="">Pilih Guru</option>
                                    @foreach($guruList as $guru)
                                        <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('guru_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mata Pelajaran -->
                            <div class="col-md-6 mb-3">
                                <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('mata_pelajaran_id') is-invalid @enderror" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    @foreach($mataPelajaranList as $mataPelajaran)
                                        <option value="{{ $mataPelajaran->id }}" {{ old('mata_pelajaran_id') == $mataPelajaran->id ? 'selected' : '' }}>
                                            {{ $mataPelajaran->nama }} @if($mataPelajaran->kode) ({{ $mataPelajaran->kode }}) @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('mata_pelajaran_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                                       id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jam Mulai -->
                            <div class="col-md-6 mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" 
                                       id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}" required>
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jam Selesai -->
                            <div class="col-md-6 mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" 
                                       id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}" required>
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Catatan -->
                            <div class="col-12 mb-3">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                          id="catatan" name="catatan" rows="3" 
                                          placeholder="Catatan tambahan untuk session ini (opsional)">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Quick Time Buttons -->
                        <div class="mb-3">
                            <label class="form-label">Template Jam Cepat</label>
                            <div class="btn-group-toggle" data-toggle="buttons">
                                <button type="button" class="btn btn-outline-secondary btn-sm me-2" onclick="setTime('07:00', '08:30')">
                                    07:00 - 08:30
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm me-2" onclick="setTime('08:30', '10:00')">
                                    08:30 - 10:00
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm me-2" onclick="setTime('10:15', '11:45')">
                                    10:15 - 11:45
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm me-2" onclick="setTime('13:00', '14:30')">
                                    13:00 - 14:30
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="setTime('14:30', '16:00')">
                                    14:30 - 16:00
                                </button>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Session
                                </button>
                                <button type="submit" name="action" value="save_and_generate_qr" class="btn btn-success ms-2">
                                    <i class="fas fa-qrcode"></i> Simpan & Generate QR
                                </button>
                            </div>
                            <div>
                                <a href="{{ route('lembaga.absensi.sessions.index', $lembaga) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Card -->
    <div class="row mt-4" id="previewCard" style="display: none;">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-eye"></i> Preview Session
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Kelas:</strong> <span id="preview-kelas">-</span></p>
                            <p><strong>Guru:</strong> <span id="preview-guru">-</span></p>
                            <p><strong>Mata Pelajaran:</strong> <span id="preview-mapel">-</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tanggal:</strong> <span id="preview-tanggal">-</span></p>
                            <p><strong>Jam:</strong> <span id="preview-jam">-</span></p>
                            <p><strong>Catatan:</strong> <span id="preview-catatan">-</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Initialize Select2 when document is ready
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: function(){
            return $(this).data('placeholder') || 'Pilih...';
        },
        allowClear: true
    });
});

// Set time templates
function setTime(jamMulai, jamSelesai) {
    document.getElementById('jam_mulai').value = jamMulai;
    document.getElementById('jam_selesai').value = jamSelesai;
    updatePreview();
}

// Update preview
function updatePreview() {
    const kelasSelect = document.getElementById('kelas_id');
    const guruSelect = document.getElementById('guru_id');
    const mataPelajaranSelect = document.getElementById('mata_pelajaran_id');
    const tanggal = document.getElementById('tanggal').value;
    const jamMulai = document.getElementById('jam_mulai').value;
    const jamSelesai = document.getElementById('jam_selesai').value;
    const catatan = document.getElementById('catatan').value;

    // Update preview elements
    document.getElementById('preview-kelas').textContent = kelasSelect.selectedOptions[0]?.text || '-';
    document.getElementById('preview-guru').textContent = guruSelect.selectedOptions[0]?.text || '-';
    document.getElementById('preview-mapel').textContent = mataPelajaranSelect.selectedOptions[0]?.text || '-';
    document.getElementById('preview-tanggal').textContent = tanggal ? formatDate(tanggal) : '-';
    document.getElementById('preview-jam').textContent = jamMulai && jamSelesai ? `${jamMulai} - ${jamSelesai}` : '-';
    document.getElementById('preview-catatan').textContent = catatan || 'Tidak ada catatan';

    // Show/hide preview card
    const hasData = kelasSelect.value || guruSelect.value || mataPelajaranSelect.value || tanggal || jamMulai || jamSelesai;
    document.getElementById('previewCard').style.display = hasData ? 'block' : 'none';
}

// Format date for display
function formatDate(dateString) {
    const date = new Date(dateString);
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                   'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    return `${days[date.getDay()]}, ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
}

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for preview update
    const formElements = ['kelas_id', 'guru_id', 'mata_pelajaran', 'tanggal', 'jam_mulai', 'jam_selesai', 'catatan'];
    formElements.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', updatePreview);
            element.addEventListener('input', updatePreview);
        }
    });

    // Time validation
    const jamMulai = document.getElementById('jam_mulai');
    const jamSelesai = document.getElementById('jam_selesai');
    
    function validateTime() {
        if (jamMulai.value && jamSelesai.value) {
            if (jamMulai.value >= jamSelesai.value) {
                jamSelesai.setCustomValidity('Jam selesai harus lebih besar dari jam mulai');
            } else {
                jamSelesai.setCustomValidity('');
            }
        }
    }
    
    jamMulai.addEventListener('change', validateTime);
    jamSelesai.addEventListener('change', validateTime);

    // Initial preview update
    updatePreview();
});

// Auto-fill current time when focus on time inputs
document.getElementById('jam_mulai').addEventListener('focus', function() {
    if (!this.value) {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(Math.round(now.getMinutes() / 15) * 15).padStart(2, '0');
        this.value = `${hours}:${minutes}`;
        updatePreview();
    }
});

document.getElementById('jam_selesai').addEventListener('focus', function() {
    if (!this.value && document.getElementById('jam_mulai').value) {
        const jamMulai = document.getElementById('jam_mulai').value;
        const [hours, minutes] = jamMulai.split(':');
        const endTime = new Date();
        endTime.setHours(parseInt(hours));
        endTime.setMinutes(parseInt(minutes) + 90); // Add 90 minutes
        
        const endHours = String(endTime.getHours()).padStart(2, '0');
        const endMinutes = String(endTime.getMinutes()).padStart(2, '0');
        this.value = `${endHours}:${endMinutes}`;
        updatePreview();
    }
});
</script>
@endpush
