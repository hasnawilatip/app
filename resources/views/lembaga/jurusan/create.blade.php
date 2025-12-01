@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-plus me-2"></i>Tambah Jurusan Baru
                        </h4>
                        <a href="{{ route('lembaga.jurusan.index', $lembaga->id) }}" class="btn btn-light btn-sm">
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

                    <form action="{{ route('lembaga.jurusan.store', $lembaga->id) }}" method="POST">
                        @csrf
                        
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
                                           value="{{ old('kode_jurusan') }}"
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
                                           value="{{ old('nama_jurusan') }}"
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
                                           value="{{ old('kompetensi_keahlian') }}"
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
                                           value="{{ old('kapasitas_maksimal', 200) }}"
                                           min="1"
                                           max="1000"
                                           required>
                                    <div class="form-text">Jumlah maksimal siswa yang dapat diterima</div>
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
                                      placeholder="Deskripsi tentang jurusan ini, kurikulum, dan prospek karir...">{{ old('deskripsi') }}</textarea>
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
                                       {{ old('status', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="status">
                                    <span class="status-text">{{ old('status', true) ? 'Aktif' : 'Nonaktif' }}</span>
                                </label>
                            </div>
                            <div class="form-text">Jurusan aktif dapat menerima siswa baru</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Jurusan
                            </button>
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
    
    // Auto-generate kode from nama
    const namaInput = document.getElementById('nama_jurusan');
    const kodeInput = document.getElementById('kode_jurusan');
    
    namaInput.addEventListener('input', function() {
        if (!kodeInput.value) {
            let kode = this.value
                .toUpperCase()
                .replace(/[^A-Z\s]/g, '')
                .split(' ')
                .map(word => word.charAt(0))
                .join('')
                .substring(0, 10);
            kodeInput.value = kode;
        }
    });
});
</script>
@endpush
