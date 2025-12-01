@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Guru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-edit me-2"></i>
                        Edit Data Guru
                    </h5>
                    <a href="{{ route('lembaga.users.guru.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('lembaga.users.guru.update', [$lembaga->id, $guru->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Data Personal -->
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Data Personal</h6>
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $guru->name) }}" 
                                           placeholder="Masukkan nama lengkap">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $guru->email) }}" 
                                           placeholder="Masukkan email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password <small class="text-muted">(kosongkan jika tidak ingin mengubah)</small></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" 
                                           placeholder="Masukkan password baru">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" 
                                           placeholder="Konfirmasi password baru">
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', $guru->guruProfile->phone ?? $guru->phone) }}" 
                                           placeholder="Masukkan nomor telepon">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select class="form-select select2 @error('jenis_kelamin') is-invalid @enderror" 
                                            id="jenis_kelamin" 
                                            name="jenis_kelamin"
                                            data-placeholder="Pilih Jenis Kelamin"
                                            data-allow-clear="true">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin', $guru->guruProfile->jenis_kelamin ?? $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $guru->guruProfile->jenis_kelamin ?? $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Data Kepegawaian -->
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Data Kepegawaian</h6>
                                
                                <div class="mb-3">
                                    <label for="nip" class="form-label">NIP</label>
                                    <input type="text" class="form-control @error('nip') is-invalid @enderror" 
                                           id="nip" name="nip" value="{{ old('nip', $guru->guruProfile->nip ?? '') }}" 
                                           placeholder="Masukkan NIP">
                                    @error('nip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="nuptk" class="form-label">NUPTK</label>
                                    <input type="text" class="form-control @error('nuptk') is-invalid @enderror" 
                                           id="nuptk" name="nuptk" value="{{ old('nuptk', $guru->guruProfile->nuptk ?? '') }}" 
                                           placeholder="Masukkan NUPTK">
                                    @error('nuptk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="jabatan" class="form-label">Jabatan</label>
                                    <input type="text" class="form-control @error('jabatan') is-invalid @enderror" 
                                           id="jabatan" name="jabatan" value="{{ old('jabatan', $guru->guruProfile->jabatan ?? '') }}" 
                                           placeholder="Contoh: Guru Kelas, Guru Mapel">
                                    @error('jabatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="status_pegawai" class="form-label">Status Kepegawaian</label>
                                    <select class="form-select select2 @error('status_pegawai') is-invalid @enderror" 
                                            id="status_pegawai" 
                                            name="status_pegawai"
                                            data-placeholder="Pilih Status Kepegawaian"
                                            data-allow-clear="true">
                                        <option value="">Pilih Status Kepegawaian</option>
                                        <option value="PNS" {{ old('status_pegawai', $guru->guruProfile->status_kepegawaian ?? '') == 'PNS' ? 'selected' : '' }}>PNS</option>
                                        <option value="Honorer" {{ old('status_pegawai', $guru->guruProfile->status_kepegawaian ?? '') == 'Honorer' ? 'selected' : '' }}>Honorer</option>
                                        <option value="GTT" {{ old('status_pegawai', $guru->guruProfile->status_kepegawaian ?? '') == 'GTT' ? 'selected' : '' }}>GTT</option>
                                        <option value="GTY" {{ old('status_pegawai', $guru->guruProfile->status_kepegawaian ?? '') == 'GTY' ? 'selected' : '' }}>GTY</option>
                                    </select>
                                    @error('status_pegawai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="tanggal_mulai_tugas" class="form-label">Tanggal Mulai Tugas</label>
                                    <input type="date" class="form-control @error('tanggal_mulai_tugas') is-invalid @enderror" 
                                           id="tanggal_mulai_tugas" name="tanggal_mulai_tugas" 
                                           value="{{ old('tanggal_mulai_tugas', $guru->guruProfile && $guru->guruProfile->tanggal_mulai_tugas ? $guru->guruProfile->tanggal_mulai_tugas->format('Y-m-d') : '') }}">
                                    @error('tanggal_mulai_tugas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" name="alamat" rows="3" 
                                              placeholder="Masukkan alamat lengkap">{{ old('alamat', $guru->guruProfile->alamat ?? $guru->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="status" name="status" value="1" 
                                               {{ old('status', $guru->status) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status">
                                            Status Aktif
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('lembaga.users.guru.index', $lembaga->id) }}" class="btn btn-secondary">
                                        <i class="bx bx-x me-1"></i>
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bx bx-check me-1"></i>
                                        Update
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
