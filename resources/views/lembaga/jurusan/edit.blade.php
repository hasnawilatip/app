@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2"></i>Edit Jurusan: {{ $jurusan->nama_jurusan }}
                        </h4>
                        <a href="{{ route('lembaga.jurusan.index', $lembaga->id) }}" class="btn btn-dark btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Terdapat kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Informasi Terkait -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Informasi Terkait</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Jumlah Kelas:</strong> {{ $jurusan->kelas_count }} kelas
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Jumlah Siswa:</strong> {{ $jurusan->siswa_count }} siswa
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Mata Pelajaran:</strong> {{ $jurusan->mata_pelajaran_count }} mapel
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Kapasitas:</strong> {{ $jurusan->total_siswa }}/{{ $jurusan->kapasitas_maksimal }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('lembaga.jurusan.update', [$lembaga->id, $jurusan->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kode_jurusan" class="form-label">
                                        Kode Jurusan <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('kode_jurusan') is-invalid @enderror" 
                                           id="kode_jurusan" 
                                           name="kode_jurusan" 
                                           value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}"
                                           placeholder="Contoh: IPA, IPS, AGAMA"
                                           required>
                                    <div class="form-text">Kode unik untuk jurusan (maksimal 10 karakter)</div>
                                    @error('kode_jurusan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_jurusan" class="form-label">
                                        Nama Jurusan <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('nama_jurusan') is-invalid @enderror" 
                                           id="nama_jurusan" 
                                           name="nama_jurusan" 
                                           value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}"
                                           placeholder="Contoh: Ilmu Pengetahuan Alam"
                                           required>
                                    @error('nama_jurusan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kompetensi_keahlian" class="form-label">
                                        Kompetensi Keahlian
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('kompetensi_keahlian') is-invalid @enderror" 
                                           id="kompetensi_keahlian" 
                                           name="kompetensi_keahlian" 
                                           value="{{ old('kompetensi_keahlian', $jurusan->kompetensi_keahlian) }}"
                                           placeholder="Contoh: Matematika dan Ilmu Pengetahuan Alam">
                                    <div class="form-text">Bidang keahlian khusus (opsional)</div>
                                    @error('kompetensi_keahlian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kapasitas_maksimal" class="form-label">
                                        Kapasitas Maksimal <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('kapasitas_maksimal') is-invalid @enderror" 
                                           id="kapasitas_maksimal" 
                                           name="kapasitas_maksimal" 
                                           value="{{ old('kapasitas_maksimal', $jurusan->kapasitas_maksimal) }}"
                                           min="1"
                                           max="1000"
                                           required>
                                    <div class="form-text">
                                        Jumlah maksimal siswa yang dapat diterima 
                                        @if($jurusan->siswa_count > 0)
                                            <span class="text-warning">(Saat ini: {{ $jurusan->siswa_count }} siswa)</span>
                                        @endif
                                    </div>
                                    @error('kapasitas_maksimal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" 
                                      name="deskripsi" 
                                      rows="4"
                                      placeholder="Deskripsi tentang jurusan ini, kurikulum, dan prospek karir...">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
                            <div class="form-text">Penjelasan detail tentang jurusan (opsional)</div>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="status" 
                                       name="status" 
                                       value="1"
                                       {{ old('status', $jurusan->status) ? 'checked' : '' }}>
                                <label class="form-check-label" for="status">
                                    <span class="status-text">{{ old('status', $jurusan->status) ? 'Aktif' : 'Nonaktif' }}</span>
                                </label>
                            </div>
                            <div class="form-text">
                                Jurusan aktif dapat menerima siswa baru
                                @if($jurusan->siswa_count > 0 && !$jurusan->status)
                                    <span class="text-warning">(Jurusan masih memiliki {{ $jurusan->siswa_count }} siswa aktif)</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Update Jurusan
                            </button>
                            <a href="{{ route('lembaga.jurusan.show', [$lembaga->id, $jurusan->id]) }}" class="btn btn-info">
                                <i class="fas fa-eye me-2"></i>Lihat Detail
                            </a>
                            <a href="{{ route('lembaga.jurusan.index', $lembaga->id) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSwitch = document.getElementById('status');
    const statusText = document.querySelector('.status-text');
    
    statusSwitch.addEventListener('change', function() {
        statusText.textContent = this.checked ? 'Aktif' : 'Nonaktif';
    });
    
    // Validasi kapasitas tidak boleh kurang dari jumlah siswa saat ini
    const kapasitasInput = document.getElementById('kapasitas_maksimal');
    const currentStudents = {{ $jurusan->siswa_count }};
    
    kapasitasInput.addEventListener('input', function() {
        if (parseInt(this.value) < currentStudents) {
            this.setCustomValidity(`Kapasitas tidak boleh kurang dari jumlah siswa saat ini (${currentStudents})`);
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endpush
