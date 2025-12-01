@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Semester')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit Semester - {{ $lembaga->nama }}</h5>
        <a href="{{ route('lembaga.academic.semester.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('lembaga.academic.semester.update', ['lembaga' => $lembaga->id, 'semester' => $semester->id]) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tahun_ajaran_id" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('tahun_ajaran_id') is-invalid @enderror" id="tahun_ajaran_id" name="tahun_ajaran_id" required>
                        <option value="">Pilih Tahun Ajaran</option>
                        @foreach($tahunAjaranList as $tahunAjaran)
                            <option value="{{ $tahunAjaran->id }}" {{ old('tahun_ajaran_id', $semester->tahun_ajaran_id) == $tahunAjaran->id ? 'selected' : '' }}>
                                {{ $tahunAjaran->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('tahun_ajaran_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama Semester <span class="text-danger">*</span></label>
                    <select class="form-select @error('nama') is-invalid @enderror" id="nama" name="nama" required>
                        <option value="">Pilih Semester</option>
                        <option value="Ganjil" {{ old('nama', $semester->nama) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('nama', $semester->nama) == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="is_active" class="form-label">Status</label>
                    <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                        <option value="0" {{ old('is_active', $semester->is_active) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="1" {{ old('is_active', $semester->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                           id="tanggal_mulai" name="tanggal_mulai" 
                           value="{{ old('tanggal_mulai', $semester->tanggal_mulai->format('Y-m-d')) }}" required>
                    @error('tanggal_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                           id="tanggal_selesai" name="tanggal_selesai" 
                           value="{{ old('tanggal_selesai', $semester->tanggal_selesai->format('Y-m-d')) }}" required>
                    @error('tanggal_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('lembaga.academic.semester.index', ['lembaga' => $lembaga->id]) }}" 
                   class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Date validation
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');
    
    tanggalMulai.addEventListener('change', function() {
        tanggalSelesai.setAttribute('min', this.value);
    });
    
    tanggalSelesai.addEventListener('change', function() {
        tanggalMulai.setAttribute('max', this.value);
    });
});
</script>
@endpush
