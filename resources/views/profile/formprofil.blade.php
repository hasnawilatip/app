@extends('layouts.app_sneat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Profil Lembaga</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nsm" class="form-label">NSM <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nsm') is-invalid @enderror" 
                                           id="nsm" name="nsm" value="{{ old('nsm', $profile->nsm ?? '') }}">
                                    @error('nsm')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="npsn" class="form-label">NPSN <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('npsn') is-invalid @enderror" 
                                           id="npsn" name="npsn" value="{{ old('npsn', $profile->npsn ?? '') }}">
                                    @error('npsn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="namalembaga" class="form-label">Nama Lembaga <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('namalembaga') is-invalid @enderror" 
                                           id="namalembaga" name="namalembaga" value="{{ old('namalembaga', $profile->namalembaga ?? '') }}">
                                    @error('namalembaga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $profile->email ?? '') }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nohp" class="form-label">No HP <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nohp') is-invalid @enderror" 
                                           id="nohp" name="nohp" value="{{ old('nohp', $profile->nohp ?? '') }}">
                                    @error('nohp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="foto" class="form-label">Foto Lembaga</label>
                                    <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                           id="foto" name="foto" accept="image/*">
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if(isset($profile) && $profile->foto)
                                        <small class="text-muted">Current: <a href="{{ asset('storage/' . $profile->foto) }}" target="_blank">Lihat Foto</a></small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alamatlembaga" class="form-label">Alamat Lembaga <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamatlembaga') is-invalid @enderror" 
                                      id="alamatlembaga" name="alamatlembaga" rows="3">{{ old('alamatlembaga', $profile->alamatlembaga ?? '') }}</textarea>
                            @error('alamatlembaga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        <h6>Data Kepala Lembaga</h6>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="namakepala" class="form-label">Nama Kepala <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('namakepala') is-invalid @enderror" 
                                           id="namakepala" name="namakepala" value="{{ old('namakepala', $profile->namakepala ?? '') }}">
                                    @error('namakepala')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hpkepala" class="form-label">HP Kepala <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('hpkepala') is-invalid @enderror" 
                                           id="hpkepala" name="hpkepala" value="{{ old('hpkepala', $profile->hpkepala ?? '') }}">
                                    @error('hpkepala')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alamatkepala" class="form-label">Alamat Kepala <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamatkepala') is-invalid @enderror" 
                                      id="alamatkepala" name="alamatkepala" rows="3">{{ old('alamatkepala', $profile->alamatkepala ?? '') }}</textarea>
                            @error('alamatkepala')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="cv" class="form-label">CV Kepala</label>
                            <input type="file" class="form-control @error('cv') is-invalid @enderror" 
                                   id="cv" name="cv" accept=".pdf,.doc,.docx">
                            @error('cv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if(isset($profile) && $profile->cv)
                                <small class="text-muted">Current: <a href="{{ asset('storage/' . $profile->cv) }}" target="_blank">Lihat CV</a></small>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
