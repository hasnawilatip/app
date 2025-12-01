@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Mata Pelajaran</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('lembaga.academic.mata-pelajaran.update', ['lembaga' => $lembaga->id, 'mata_pelajaran' => $mataPelajaran->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama', $mataPelajaran->nama) }}" 
                                       placeholder="Contoh: Matematika">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode" class="form-label">Kode Mata Pelajaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode') is-invalid @enderror" 
                                       id="kode" name="kode" value="{{ old('kode', $mataPelajaran->kode) }}" 
                                       placeholder="Contoh: MTK">
                                @error('kode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                                <select class="form-select @error('tingkat') is-invalid @enderror" id="tingkat" name="tingkat">
                                    <option value="">Pilih Tingkat</option>
                                    @foreach($lembaga->tingkat_names as $tingkat => $nama)
                                        <option value="{{ $tingkat }}" {{ old('tingkat', $mataPelajaran->tingkat) == $tingkat ? 'selected' : '' }}>
                                            {{ $nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tingkat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelompok" class="form-label">Kelompok <span class="text-danger">*</span></label>
                                <select class="form-select @error('kelompok') is-invalid @enderror" id="kelompok" name="kelompok">
                                    <option value="">Pilih Kelompok</option>
                                    <option value="Wajib" {{ old('kelompok', $mataPelajaran->kelompok) == 'Wajib' ? 'selected' : '' }}>Wajib</option>
                                    <option value="Pilihan" {{ old('kelompok', $mataPelajaran->kelompok) == 'Pilihan' ? 'selected' : '' }}>Pilihan</option>
                                    <option value="Muatan Lokal" {{ old('kelompok', $mataPelajaran->kelompok) == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                                </select>
                                @error('kelompok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ old('status', $mataPelajaran->status) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status">
                                        Status Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('lembaga.academic.mata-pelajaran.index', $lembaga->id) }}" class="btn btn-secondary">
                                    <i class="bx bx-arrow-back"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-save"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
