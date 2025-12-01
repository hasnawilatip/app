@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Wali Murid')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.users.wali-murid.index', $lembaga->id) }}">Wali Murid</a> /
        </span>
        Edit Wali Murid
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Edit Wali Murid: {{ $waliMurid->nama }}</h5>
                    <a href="{{ route('lembaga.users.wali-murid.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Kembali
                    </a>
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

                    <form action="{{ route('lembaga.users.wali-murid.update', [$lembaga->id, $waliMurid->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama', $waliMurid->nama) }}" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $waliMurid->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="phone">No. Telepon</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', $waliMurid->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
                                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                            id="jenis_kelamin" name="jenis_kelamin">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin', $waliMurid->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $waliMurid->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="siswa_id">Siswa <span class="text-danger">*</span></label>
                                    <select class="form-select @error('siswa_id') is-invalid @enderror" 
                                            id="siswa_id" name="siswa_id" required>
                                        <option value="">Pilih Siswa</option>
                                        @foreach($siswaList as $siswa)
                                            <option value="{{ $siswa->id }}" {{ old('siswa_id', $waliMurid->siswa->first()->id ?? '') == $siswa->id ? 'selected' : '' }}>
                                                {{ $siswa->nama }} - {{ $siswa->kelasRelation->nama ?? 'Belum ada kelas' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('siswa_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="hubungan">Hubungan dengan Siswa</label>
                                    <select class="form-select @error('hubungan') is-invalid @enderror" 
                                            id="hubungan" name="hubungan">
                                        <option value="">Pilih Hubungan</option>
                                        <option value="ayah" {{ old('hubungan', $waliMurid->hubungan) == 'ayah' ? 'selected' : '' }}>Ayah</option>
                                        <option value="ibu" {{ old('hubungan', $waliMurid->hubungan) == 'ibu' ? 'selected' : '' }}>Ibu</option>
                                        <option value="wali" {{ old('hubungan', $waliMurid->hubungan) == 'wali' ? 'selected' : '' }}>Wali</option>
                                        <option value="kakek" {{ old('hubungan', $waliMurid->hubungan) == 'kakek' ? 'selected' : '' }}>Kakek</option>
                                        <option value="nenek" {{ old('hubungan', $waliMurid->hubungan) == 'nenek' ? 'selected' : '' }}>Nenek</option>
                                        <option value="lainnya" {{ old('hubungan', $waliMurid->hubungan) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('hubungan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label" for="alamat">Alamat</label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                              id="alamat" name="alamat" rows="3">{{ old('alamat', $waliMurid->alamat) }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="pekerjaan">Pekerjaan</label>
                                    <select class="form-select @error('pekerjaan') is-invalid @enderror" 
                                            id="pekerjaan" name="pekerjaan">
                                        <option value="">Pilih Pekerjaan</option>
                                        <option value="PNS" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'PNS' ? 'selected' : '' }}>PNS</option>
                                        <option value="TNI" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'TNI' ? 'selected' : '' }}>TNI</option>
                                        <option value="POLRI" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'POLRI' ? 'selected' : '' }}>POLRI</option>
                                        <option value="Guru" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Guru' ? 'selected' : '' }}>Guru</option>
                                        <option value="Dosen" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Dosen' ? 'selected' : '' }}>Dosen</option>
                                        <option value="Dokter" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Dokter' ? 'selected' : '' }}>Dokter</option>
                                        <option value="Perawat" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Perawat' ? 'selected' : '' }}>Perawat</option>
                                        <option value="Bidan" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Bidan' ? 'selected' : '' }}>Bidan</option>
                                        <option value="Karyawan Swasta" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Karyawan Swasta' ? 'selected' : '' }}>Karyawan Swasta</option>
                                        <option value="Wiraswasta" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                                        <option value="Pengusaha" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Pengusaha' ? 'selected' : '' }}>Pengusaha</option>
                                        <option value="Pedagang" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Pedagang' ? 'selected' : '' }}>Pedagang</option>
                                        <option value="Petani" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Petani' ? 'selected' : '' }}>Petani</option>
                                        <option value="Peternak" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Peternak' ? 'selected' : '' }}>Peternak</option>
                                        <option value="Nelayan" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Nelayan' ? 'selected' : '' }}>Nelayan</option>
                                        <option value="Sopir" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Sopir' ? 'selected' : '' }}>Sopir</option>
                                        <option value="Teknisi" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Teknisi' ? 'selected' : '' }}>Teknisi</option>
                                        <option value="Mekanik" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Mekanik' ? 'selected' : '' }}>Mekanik</option>
                                        <option value="Tukang" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Tukang' ? 'selected' : '' }}>Tukang</option>
                                        <option value="Buruh" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Buruh' ? 'selected' : '' }}>Buruh</option>
                                        <option value="Ibu Rumah Tangga" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Ibu Rumah Tangga' ? 'selected' : '' }}>Ibu Rumah Tangga</option>
                                        <option value="Pensiunan" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Pensiunan' ? 'selected' : '' }}>Pensiunan</option>
                                        <option value="Tidak Bekerja" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Tidak Bekerja' ? 'selected' : '' }}>Tidak Bekerja</option>
                                        <option value="Lainnya" {{ old('pekerjaan', $waliMurid->pekerjaan) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('pekerjaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="status">Status</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ old('status', $waliMurid->status) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status">Aktif</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('lembaga.users.wali-murid.index', $lembaga->id) }}" class="btn btn-secondary">
                                <i class="bx bx-arrow-back me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Simple form styling */
.form-select:focus {
    border-color: #696cff;
    box-shadow: 0 0 0 0.25rem rgba(105, 108, 255, 0.25);
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    console.log('WaliMurid edit form loaded successfully');
    
    // Simple form validation debugging
    $('form').on('submit', function(e) {
        console.log('Form submission data:', $(this).serialize());
    });
});
</script>
@endpush
