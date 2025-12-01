@extends('layouts.app_sneat_lembaga')

@section('title', 'Tambah Ujian Online')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Tambah Ujian Online</h4>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="{{ route('lembaga.ujian-online.store', ['lembaga' => $lembaga->id]) }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Informasi Dasar Ujian -->
                                <div class="form-group">
                                    <label for="judul">Judul Ujian <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                           id="judul" name="judul" value="{{ old('judul') }}" required>
                                    @error('judul')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi</label>
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                              id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tanggal_mulai">Tanggal & Waktu Mulai <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                                   id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required>
                                            @error('tanggal_mulai')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tanggal_selesai">Tanggal & Waktu Selesai <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                                   id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
                                            @error('tanggal_selesai')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="durasi_menit">Durasi (menit) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('durasi_menit') is-invalid @enderror" 
                                                   id="durasi_menit" name="durasi_menit" value="{{ old('durasi_menit') }}" 
                                                   min="1" required>
                                            @error('durasi_menit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="total_soal">Total Soal <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('total_soal') is-invalid @enderror" 
                                                   id="total_soal" name="total_soal" value="{{ old('total_soal') }}" 
                                                   min="1" required>
                                            @error('total_soal')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="nilai_minimum">Nilai Minimum</label>
                                            <input type="number" class="form-control @error('nilai_minimum') is-invalid @enderror" 
                                                   id="nilai_minimum" name="nilai_minimum" value="{{ old('nilai_minimum', 0) }}" 
                                                   min="0" max="100" step="0.01">
                                            @error('nilai_minimum')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="instruksi">Instruksi Ujian</label>
                                    <textarea class="form-control @error('instruksi') is-invalid @enderror" 
                                              id="instruksi" name="instruksi" rows="4">{{ old('instruksi') }}</textarea>
                                    @error('instruksi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Pengaturan Ujian -->
                                <div class="form-group">
                                    <label>Kelas yang Diizinkan</label>
                                    @error('kelas_yang_diizinkan')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    <div style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px;">
                                        @foreach($kelasList as $kelas)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="kelas_yang_diizinkan[]" value="{{ $kelas->id }}" 
                                                   id="kelas_{{ $kelas->id }}"
                                                   {{ in_array($kelas->id, old('kelas_yang_diizinkan', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="kelas_{{ $kelas->id }}">
                                                {{ $kelas->nama }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="acak_soal" value="1" id="acak_soal"
                                               {{ old('acak_soal') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acak_soal">
                                            Acak Urutan Soal
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="tampilkan_hasil_langsung" value="1" id="tampilkan_hasil_langsung"
                                               {{ old('tampilkan_hasil_langsung', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tampilkan_hasil_langsung">
                                            Tampilkan Hasil Langsung
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Ujian
                            </button>
                            <a href="{{ route('lembaga.ujian-online.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
