@extends('layouts.app_sneat_lembaga')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="row">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga) }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('lembaga.absensi.sessions.index', $lembaga) }}">Session Absensi</a></li>
                <li class="breadcrumb-item active">Edit Session</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Session Absensi
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('lembaga.absensi.sessions.update', [$lembaga, $session]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select @error('kelas_id') is-invalid @enderror" 
                                        id="kelas_id" name="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" 
                                                {{ old('kelas_id', $session->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="guru_id" class="form-label">Guru <span class="text-danger">*</span></label>
                                <select class="form-select @error('guru_id') is-invalid @enderror" 
                                        id="guru_id" name="guru_id" required>
                                    <option value="">Pilih Guru</option>
                                    @foreach($guruList as $guru)
                                        <option value="{{ $guru->id }}" 
                                                {{ old('guru_id', $session->guru_id) == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('guru_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select @error('mata_pelajaran_id') is-invalid @enderror" 
                                        id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    @foreach($mataPelajaranList as $mapel)
                                        @php
                                            $isSelected = false;
                                            // Check if this mata pelajaran matches the session's mata_pelajaran text
                                            if (old('mata_pelajaran_id')) {
                                                $isSelected = old('mata_pelajaran_id') == $mapel->id;
                                            } else {
                                                $isSelected = $mapel->nama == $session->mata_pelajaran;
                                            }
                                        @endphp
                                        <option value="{{ $mapel->id }}" {{ $isSelected ? 'selected' : '' }}>
                                            {{ $mapel->nama }} @if($mapel->kode)({{ $mapel->kode }})@endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('mata_pelajaran_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                                       id="tanggal" name="tanggal" 
                                       value="{{ old('tanggal', $session->tanggal->format('Y-m-d')) }}" required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" 
                                       id="jam_mulai" name="jam_mulai" 
                                       value="{{ old('jam_mulai', $session->jam_mulai) }}" required>
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" 
                                       id="jam_selesai" name="jam_selesai" 
                                       value="{{ old('jam_selesai', $session->jam_selesai) }}" required>
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                  id="catatan" name="catatan" rows="3" 
                                  placeholder="Catatan tambahan untuk session ini (opsional)">{{ old('catatan', $session->catatan) }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('lembaga.absensi.sessions.index', $lembaga) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Update Session
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Preview Card -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" id="previewCard" style="display: none;">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-eye me-2"></i>Preview Session
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Kelas:</small>
                        <div id="preview-kelas" class="fw-semibold">-</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Guru:</small>
                        <div id="preview-guru" class="fw-semibold">-</div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <small class="text-muted">Mata Pelajaran:</small>
                        <div id="preview-mapel" class="fw-semibold">-</div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Tanggal:</small>
                        <div id="preview-tanggal" class="fw-semibold">-</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Jam:</small>
                        <div id="preview-jam" class="fw-semibold">-</div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <small class="text-muted">Catatan:</small>
                        <div id="preview-catatan" class="fw-semibold">-</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Session Status Info -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-light">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Status Session
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    @if($session->status === 'aktif')
                        <span class="badge bg-success fs-6">
                            <i class="fas fa-play me-1"></i>Aktif
                        </span>
                        <p class="text-muted mt-2 mb-0">Session sedang berlangsung</p>
                    @elseif($session->status === 'selesai')
                        <span class="badge bg-secondary fs-6">
                            <i class="fas fa-check me-1"></i>Selesai
                        </span>
                        <p class="text-muted mt-2 mb-0">Session telah berakhir</p>
                    @else
                        <span class="badge bg-danger fs-6">
                            <i class="fas fa-ban me-1"></i>Dibatalkan
                        </span>
                        <p class="text-muted mt-2 mb-0">Session dibatalkan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 for all dropdowns
    $('#kelas_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Kelas',
        allowClear: true
    });
    
    $('#guru_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Guru',
        allowClear: true
    });
    
    $('#mata_pelajaran_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Mata Pelajaran',
        allowClear: true
    });

    // Initial preview update
    updatePreview();

    // Add event listeners for real-time preview
    const formElements = ['kelas_id', 'guru_id', 'mata_pelajaran_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'catatan'];
    formElements.forEach(elementId => {
        const element = document.getElementById(elementId);
        if (element) {
            element.addEventListener('change', updatePreview);
            if (element.tagName === 'TEXTAREA' || element.type === 'text') {
                element.addEventListener('input', updatePreview);
            }
        }
    });

    // Select2 change events
    $('#kelas_id, #guru_id, #mata_pelajaran_id').on('change', updatePreview);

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

    function formatDate(dateString) {
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    }

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const jamMulai = document.getElementById('jam_mulai').value;
        const jamSelesai = document.getElementById('jam_selesai').value;
        
        if (jamMulai && jamSelesai && jamSelesai <= jamMulai) {
            e.preventDefault();
            alert('Jam selesai harus lebih besar dari jam mulai');
            return false;
        }
    });
});
</script>
@endpush
