@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-plus me-2"></i>
                    Input Absensi Siswa
                </h5>
                <a href="{{ route('lembaga.academic.absensi.index', $lembaga->id) }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i>
                    Kembali
                </a>
            </div>
            <div class="card-body">
                <!-- Form Selection -->
                <form method="POST" action="{{ route('lembaga.academic.absensi.store', $lembaga->id) }}">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                                   name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                            <select class="form-select @error('kelas_id') is-invalid @enderror" 
                                    name="kelas_id" id="kelasSelect" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" {{ old('kelas_id', request('kelas')) == $kelas->id ? 'selected' : '' }}>
                                        {{ $kelas->nama }} - Tingkat {{ $kelas->tingkat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Mata Pelajaran</label>
                            <select class="form-select" name="mata_pelajaran_id">
                                <option value="">Pilih Mata Pelajaran (Opsional)</option>
                                <!-- TODO: Add mata pelajaran options -->
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="button" class="btn btn-primary w-100" onclick="loadSiswa()">
                                    <i class="bx bx-search me-1"></i>Muat Data Siswa
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Siswa List -->
                    <div id="siswaContainer" style="display: none;">
                        <div class="card border">
                            <div class="card-header">
                                <h6 class="mb-0">Daftar Siswa</h6>
                                <small class="text-muted">Centang status kehadiran untuk setiap siswa</small>
                            </div>
                            <div class="card-body">
                                <!-- Quick Actions -->
                                <div class="mb-3">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('hadir')">
                                            <i class="bx bx-check me-1"></i>Semua Hadir
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="markAll('sakit')">
                                            <i class="bx bx-plus-medical me-1"></i>Semua Sakit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="markAll('izin')">
                                            <i class="bx bx-message-dots me-1"></i>Semua Izin
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="markAll('alpha')">
                                            <i class="bx bx-x me-1"></i>Semua Alpha
                                        </button>
                                    </div>
                                </div>

                                <!-- Siswa Table -->
                                <div class="table-responsive">
                                    <table class="table table-hover" id="siswaTable">
                                        <thead>
                                            <tr>
                                                <th width="5%">No</th>
                                                <th width="15%">NIS</th>
                                                <th width="30%">Nama Siswa</th>
                                                <th width="10%">L/P</th>
                                                <th width="15%">Hadir</th>
                                                <th width="15%">Sakit</th>
                                                <th width="15%">Izin</th>
                                                <th width="15%">Alpha</th>
                                                <th width="20%">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody id="siswaTableBody">
                                            <!-- Siswa rows will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>
                                Simpan Absensi
                            </button>
                        </div>
                    </div>
                </form>

                @if($kelasList->count() == 0)
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bx bx-building bx-lg text-muted"></i>
                    </div>
                    <h6 class="mb-1">Belum Ada Kelas</h6>
                    <p class="text-muted mb-4">Silakan buat kelas terlebih dahulu untuk mengelola absensi siswa</p>
                    
                    <a href="{{ route('lembaga.academic.kelas.index', $lembaga->id) }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>Buat Kelas
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function loadSiswa() {
    const kelasId = document.getElementById('kelasSelect').value;
    
    if (!kelasId) {
        alert('Silakan pilih kelas terlebih dahulu');
        return;
    }
    
    // TODO: Implement AJAX to load siswa data
    // For now, show demo data
    showDemoSiswa();
}

function showDemoSiswa() {
    const container = document.getElementById('siswaContainer');
    const tbody = document.getElementById('siswaTableBody');
    
    // Demo data
    const demoSiswa = [
        { no: 1, nis: '001', nama: 'Ahmad Rahman', jk: 'L' },
        { no: 2, nis: '002', nama: 'Siti Aminah', jk: 'P' },
        { no: 3, nis: '003', nama: 'Budi Santoso', jk: 'L' },
        { no: 4, nis: '004', nama: 'Dewi Sartika', jk: 'P' },
        { no: 5, nis: '005', nama: 'Eko Wijaya', jk: 'L' }
    ];
    
    let html = '';
    demoSiswa.forEach(siswa => {
        html += `
            <tr>
                <td>${siswa.no}</td>
                <td>${siswa.nis}</td>
                <td>${siswa.nama}</td>
                <td>
                    <span class="badge bg-label-${siswa.jk === 'L' ? 'primary' : 'danger'}">
                        ${siswa.jk === 'L' ? 'Laki-laki' : 'Perempuan'}
                    </span>
                </td>
                <td>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="absensi[${siswa.nis}]" value="hadir" id="hadir_${siswa.nis}" checked>
                        <label class="form-check-label text-success" for="hadir_${siswa.nis}">
                            <i class="bx bx-check"></i>
                        </label>
                    </div>
                </td>
                <td>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="absensi[${siswa.nis}]" value="sakit" id="sakit_${siswa.nis}">
                        <label class="form-check-label text-warning" for="sakit_${siswa.nis}">
                            <i class="bx bx-plus-medical"></i>
                        </label>
                    </div>
                </td>
                <td>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="absensi[${siswa.nis}]" value="izin" id="izin_${siswa.nis}">
                        <label class="form-check-label text-info" for="izin_${siswa.nis}">
                            <i class="bx bx-message-dots"></i>
                        </label>
                    </div>
                </td>
                <td>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="absensi[${siswa.nis}]" value="alpha" id="alpha_${siswa.nis}">
                        <label class="form-check-label text-danger" for="alpha_${siswa.nis}">
                            <i class="bx bx-x"></i>
                        </label>
                    </div>
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm" name="keterangan[${siswa.nis}]" placeholder="Keterangan...">
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    container.style.display = 'block';
}

function markAll(status) {
    const radios = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
    radios.forEach(radio => {
        radio.checked = true;
    });
}
</script>
@endpush
@endsection
