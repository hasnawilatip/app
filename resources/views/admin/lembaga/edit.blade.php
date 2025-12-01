@extends('layouts.app_sneat_superadmin')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Manajemen Lembaga /</span> Edit Lembaga</h4>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Form Edit Lembaga</h5>
                <a href="{{ route('admin.lembaga.index') }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.lembaga.update', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="yayasan_id">Yayasan</label>
                        <div class="col-sm-10">
                            <select id="yayasan_id" name="yayasan_id" class="form-select @error('yayasan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Yayasan --</option>
                                @foreach($yayasan as $item)
                                <option value="{{ $item->id }}" {{ old('yayasan_id', $lembaga->yayasan_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                                @endforeach
                            </select>
                            @error('yayasan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nama">Nama Lembaga</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                id="nama" name="nama" value="{{ old('nama', $lembaga->nama) }}" required placeholder="Masukkan nama lembaga" />
                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="npsn">NPSN</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('npsn') is-invalid @enderror" 
                                id="npsn" name="npsn" value="{{ old('npsn', $lembaga->npsn) }}" 
                                placeholder="Nomor Pokok Sekolah Nasional (8 digit)" maxlength="8" pattern="[0-9]{8}" />
                            <small class="text-muted">NPSN terdiri dari 8 digit angka</small>
                            @error('npsn')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nsm">NSM</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('nsm') is-invalid @enderror" 
                                id="nsm" name="nsm" value="{{ old('nsm', $lembaga->nsm) }}" 
                                placeholder="Nomor Statistik Madrasah (12 digit)" maxlength="12" pattern="[0-9]{12}" />
                            <small class="text-muted">NSM terdiri dari 12 digit angka (digunakan untuk generate NIS siswa)</small>
                            @error('nsm')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="jenis">Jenis Lembaga</label>
                        <div class="col-sm-10">
                            <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                                <option value="">-- Pilih Jenis Lembaga --</option>
                                <option value="MI" {{ old('jenis', $lembaga->jenis) == 'MI' ? 'selected' : '' }}>MI (Madrasah Ibtidaiyah)</option>
                                <option value="MTs" {{ old('jenis', $lembaga->jenis) == 'MTs' ? 'selected' : '' }}>MTs (Madrasah Tsanawiyah)</option>
                                <option value="MA" {{ old('jenis', $lembaga->jenis) == 'MA' ? 'selected' : '' }}>MA (Madrasah Aliyah)</option>
                                <option value="Lainnya" {{ old('jenis', $lembaga->jenis) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="alamat">Alamat</label>
                        <div class="col-sm-10">
                            <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                                      rows="3" placeholder="Masukkan alamat lengkap">{{ old('alamat', $lembaga->alamat) }}</textarea>
                            @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="phone">Telepon</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                id="phone" name="phone" value="{{ old('phone', $lembaga->phone) }}" placeholder="Masukkan nomor telepon" />
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="email">Email</label>
                        <div class="col-sm-10">
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email', $lembaga->email) }}" placeholder="Masukkan email lembaga" />
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kepala_sekolah">Kepala Lembaga</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('kepala_sekolah') is-invalid @enderror" 
                                id="kepala_sekolah" name="kepala_sekolah" value="{{ old('kepala_sekolah', $lembaga->kepala_sekolah) }}" 
                                placeholder="Masukkan nama kepala lembaga" />
                            @error('kepala_sekolah')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kode_lembaga">Kode Lembaga</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control @error('kode_lembaga') is-invalid @enderror" 
                                id="kode_lembaga" name="kode_lembaga" value="{{ old('kode_lembaga', $lembaga->kode_lembaga) }}" 
                                placeholder="Kosongkan untuk generate otomatis (mis: MI001, MTs001)" />
                            <div class="form-text">Jika dikosongkan, sistem akan generate otomatis berdasarkan jenis lembaga</div>
                            @error('kode_lembaga')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="logo">Logo Lembaga</label>
                        <div class="col-sm-10">
                            @if($lembaga->logo)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $lembaga->logo) }}" alt="Logo" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                            @endif
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                                id="logo" name="logo" accept="image/*" />
                            <small class="text-muted">Format: JPG, PNG, GIF. Maks: 2MB. Biarkan kosong jika tidak ingin mengubah logo.</small>
                            @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="status">Status</label>
                        <div class="col-sm-10">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="status" name="status" value="1" 
                                    {{ old('status', $lembaga->status) == '1' ? 'checked' : '' }} />
                                <label class="form-check-label" for="status">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-end">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save"></i> Simpan Perubahan
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
