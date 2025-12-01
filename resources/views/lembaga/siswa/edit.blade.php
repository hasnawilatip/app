@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Siswa - ' . $siswa->nama)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.siswa.index', $lembaga->id) }}">Siswa</a> /
        </span>
        Edit Siswa
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Edit Data Siswa</h5>
                    <div>
                        <a href="{{ route('lembaga.siswa.show', [$lembaga->id, $siswa->id]) }}" class="btn btn-outline-info btn-sm me-2">
                            <i class="bx bx-show"></i> Detail
                        </a>
                        <a href="{{ route('lembaga.siswa.index', $lembaga->id) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('lembaga.siswa.update', [$lembaga->id, $siswa->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Data Pribadi -->
                            <div class="col-md-6">
                                <h6 class="text-primary border-bottom pb-2 mb-3">Data Pribadi</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label" for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="nis">NIS</label>
                                            <input type="text" class="form-control @error('nis') is-invalid @enderror" 
                                                   id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}">
                                            @error('nis')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="nisn">NISN</label>
                                            <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                                                   id="nisn" name="nisn" value="{{ old('nisn', $siswa->nisn) }}">
                                            @error('nisn')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label" for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                            id="jenis_kelamin" name="jenis_kelamin" 
                                            placeholder="Pilih Jenis Kelamin" 
                                            data-allow-clear="false" 
                                            required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="tempat_lahir">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                                   id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" required>
                                            @error('tempat_lahir')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="tanggal_lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                                   id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}" required>
                                            @error('tanggal_lahir')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label" for="agama">Agama <span class="text-danger">*</span></label>
                                    <select class="form-select @error('agama') is-invalid @enderror" 
                                            id="agama" name="agama" 
                                            placeholder="Pilih Agama" 
                                            data-allow-clear="false" 
                                            required>
                                        <option value="">Pilih Agama</option>
                                        <option value="Islam" {{ old('agama', $siswa->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama', $siswa->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama', $siswa->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama', $siswa->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama', $siswa->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ old('agama', $siswa->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                    @error('agama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label" for="foto">Foto Siswa</label>
                                    <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                           id="foto" name="foto" accept="image/*">
                                    @if($siswa->foto)
                                        <div class="mt-2">
                                            <small class="text-muted">Foto saat ini:</small><br>
                                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama }}" 
                                                 class="img-thumbnail" style="max-height: 100px;">
                                        </div>
                                    @endif
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Data Kontak & Akademik -->
                            <div class="col-md-6">
                                <h6 class="text-primary border-bottom pb-2 mb-3">Kontak & Akademik</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label" for="alamat">Alamat <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" name="alamat" rows="3" required>{{ old('alamat', $siswa->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="no_telp">No. Telepon</label>
                                            <input type="tel" class="form-control @error('no_telp') is-invalid @enderror" 
                                                   id="no_telp" name="no_telp" value="{{ old('no_telp', $siswa->no_telp) }}"
                                                   placeholder="Contoh: 08123456789">
                                            @error('no_telp')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="email">Email</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" name="email" value="{{ old('email', $siswa->email) }}"
                                                   placeholder="Contoh: siswa@email.com">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label" for="tanggal_masuk">Tanggal Masuk <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" 
                                           id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $siswa->tanggal_masuk ? $siswa->tanggal_masuk->format('Y-m-d') : '') }}" required>
                                    @error('tanggal_masuk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="kelas_id">Kelas</label>
                                            <select class="form-select @error('kelas_id') is-invalid @enderror" 
                                                    id="kelas_id" name="kelas_id"
                                                    placeholder="Pilih Kelas"
                                                    data-allow-clear="true">
                                                <option value="">Pilih Kelas</option>
                                                @foreach($kelas as $k)
                                                    <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>
                                                        {{ $k->nama_kelas }}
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
                                            <label class="form-label" for="jurusan">Jurusan</label>
                                            <input type="text" class="form-control @error('jurusan') is-invalid @enderror" 
                                                   id="jurusan" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}">
                                            @error('jurusan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="wali_id">Wali Murid</label>
                                            <select class="form-select select2 @error('wali_id') is-invalid @enderror" 
                                                    id="wali_id" name="wali_id"
                                                    data-placeholder="Pilih Wali Murid"
                                                    data-allow-clear="true">
                                                <option value="">Pilih Wali Murid</option>
                                                @foreach($waliMurid as $wali)
                                                    <option value="{{ $wali->id }}" {{ old('wali_id', $siswa->wali_id) == $wali->id ? 'selected' : '' }}>
                                                        {{ $wali->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('wali_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="wali_status">Status Wali <span class="text-danger">*</span></label>
                                            <select class="form-select select2 @error('wali_status') is-invalid @enderror" 
                                                    id="wali_status" 
                                                    name="wali_status"
                                                    data-placeholder="Pilih Status Wali"
                                                    data-allow-clear="true">
                                                <option value="">Pilih Status Wali</option>
                                                <option value="Ayah Kandung" {{ old('wali_status', $siswa->wali_status) == 'Ayah Kandung' ? 'selected' : '' }}>Ayah Kandung</option>
                                                <option value="Ibu Kandung" {{ old('wali_status', $siswa->wali_status) == 'Ibu Kandung' ? 'selected' : '' }}>Ibu Kandung</option>
                                                <option value="Ayah Tiri" {{ old('wali_status', $siswa->wali_status) == 'Ayah Tiri' ? 'selected' : '' }}>Ayah Tiri</option>
                                                <option value="Ibu Tiri" {{ old('wali_status', $siswa->wali_status) == 'Ibu Tiri' ? 'selected' : '' }}>Ibu Tiri</option>
                                                <option value="Kakek" {{ old('wali_status', $siswa->wali_status) == 'Kakek' ? 'selected' : '' }}>Kakek</option>
                                                <option value="Nenek" {{ old('wali_status', $siswa->wali_status) == 'Nenek' ? 'selected' : '' }}>Nenek</option>
                                                <option value="Paman" {{ old('wali_status', $siswa->wali_status) == 'Paman' ? 'selected' : '' }}>Paman</option>
                                                <option value="Bibi" {{ old('wali_status', $siswa->wali_status) == 'Bibi' ? 'selected' : '' }}>Bibi</option>
                                                <option value="Kakak" {{ old('wali_status', $siswa->wali_status) == 'Kakak' ? 'selected' : '' }}>Kakak</option>
                                                <option value="Wali" {{ old('wali_status', $siswa->wali_status) == 'Wali' ? 'selected' : '' }}>Wali</option>
                                                <option value="Lainnya" {{ old('wali_status', $siswa->wali_status) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                            </select>
                                            @error('wali_status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="status_aktif" name="status_aktif" 
                                               value="1" {{ old('status_aktif', $siswa->status_aktif) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_aktif">Status Aktif</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('lembaga.siswa.show', [$lembaga->id, $siswa->id]) }}" class="btn btn-outline-secondary">
                                        <i class="bx bx-arrow-back"></i> Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bx bx-save"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
