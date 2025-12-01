@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Buku Induk')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.users.buku-induk.index', $lembaga->id) }}">Buku Induk</a> /
        </span>
        Edit Buku Induk
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bx bx-edit me-2"></i>
                        Edit Data Buku Induk - {{ $bukuInduk->siswa->nama ?? 'N/A' }}
                    </h5>
                </div>
                
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('lembaga.users.buku-induk.update', [$lembaga->id, $bukuInduk->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Siswa Info (Read Only) -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Siswa</label>
                                <input type="text" class="form-control" value="{{ $bukuInduk->siswa->nama ?? 'N/A' }} (NIS: {{ $bukuInduk->siswa->nis ?? 'N/A' }})" readonly>
                                <input type="hidden" name="siswa_id" value="{{ $bukuInduk->siswa_id }}">
                            </div>

                            <!-- Nomor Induk -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Induk <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_induk" class="form-control" value="{{ old('nomor_induk', $bukuInduk->nomor_induk) }}" required>
                            </div>

                            <!-- Asal Sekolah -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" class="form-control" value="{{ old('asal_sekolah', $bukuInduk->asal_sekolah) }}">
                            </div>

                            <!-- Tanggal Masuk -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Masuk</label>
                                <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $bukuInduk->tanggal_masuk) }}">
                            </div>

                            <!-- Nama Ayah -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $bukuInduk->nama_ayah) }}">
                            </div>

                            <!-- Nama Ibu -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $bukuInduk->nama_ibu) }}">
                            </div>

                            <!-- Pekerjaan Ayah -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <input type="text" name="pekerjaan_ayah" class="form-control" value="{{ old('pekerjaan_ayah', $bukuInduk->pekerjaan_ayah) }}">
                            </div>

                            <!-- Pekerjaan Ibu -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <input type="text" name="pekerjaan_ibu" class="form-control" value="{{ old('pekerjaan_ibu', $bukuInduk->pekerjaan_ibu) }}">
                            </div>

                            <!-- Alamat Orang Tua -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Alamat Orang Tua</label>
                                <textarea name="alamat_orangtua" class="form-control" rows="3">{{ old('alamat_orangtua', $bukuInduk->alamat_orangtua) }}</textarea>
                            </div>

                            <!-- No HP Orang Tua -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. HP Orang Tua</label>
                                <input type="text" name="no_hp_orangtua" class="form-control" value="{{ old('no_hp_orangtua', $bukuInduk->no_hp_orangtua) }}">
                            </div>

                            <!-- No Ijazah -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Ijazah</label>
                                <input type="text" name="no_ijazah" class="form-control" value="{{ old('no_ijazah', $bukuInduk->no_ijazah) }}">
                                <div class="form-text">Kosongkan jika siswa belum lulus</div>
                            </div>

                            <!-- Tanggal Lulus -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lulus</label>
                                <input type="date" name="tanggal_lulus" class="form-control" value="{{ old('tanggal_lulus', $bukuInduk->tanggal_lulus) }}">
                                <div class="form-text">Kosongkan jika siswa belum lulus</div>
                            </div>

                            <!-- Keterangan -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $bukuInduk->keterangan) }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('lembaga.users.buku-induk.show', [$lembaga->id, $bukuInduk->id]) }}" class="btn btn-secondary">
                                <i class="bx bx-arrow-back me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
