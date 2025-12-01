@extends('layouts.app_sneat_lembaga')

@section('title', 'Tambah Wali Murid')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.users.wali-murid.index', $lembaga->id) }}">Wali Murid</a> /
        </span>
        Tambah Wali Murid
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Formulir Tambah Wali Murid</h5>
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

                    <form action="{{ route('lembaga.users.wali-murid.store', $lembaga->id) }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama') }}" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}">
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
                                           id="phone" name="phone" value="{{ old('phone') }}">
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
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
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
                                    <select class="form-select select2-siswa @error('siswa_id') is-invalid @enderror" 
                                            id="siswa_id" name="siswa_id" required>
                                        <option value="">Pilih Siswa</option>
                                        @foreach($siswaList as $siswa)
                                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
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
                                        <option value="Ayah" {{ old('hubungan') == 'Ayah' ? 'selected' : '' }}>Ayah</option>
                                        <option value="Ibu" {{ old('hubungan') == 'Ibu' ? 'selected' : '' }}>Ibu</option>
                                        <option value="Wali" {{ old('hubungan') == 'Wali' ? 'selected' : '' }}>Wali</option>
                                        <option value="Kakek" {{ old('hubungan') == 'Kakek' ? 'selected' : '' }}>Kakek</option>
                                        <option value="Nenek" {{ old('hubungan') == 'Nenek' ? 'selected' : '' }}>Nenek</option>
                                        <option value="Lainnya" {{ old('hubungan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                                              id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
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
                                        <option value="PNS" {{ old('pekerjaan') == 'PNS' ? 'selected' : '' }}>PNS</option>
                                        <option value="TNI" {{ old('pekerjaan') == 'TNI' ? 'selected' : '' }}>TNI</option>
                                        <option value="POLRI" {{ old('pekerjaan') == 'POLRI' ? 'selected' : '' }}>POLRI</option>
                                        <option value="Guru" {{ old('pekerjaan') == 'Guru' ? 'selected' : '' }}>Guru</option>
                                        <option value="Dosen" {{ old('pekerjaan') == 'Dosen' ? 'selected' : '' }}>Dosen</option>
                                        <option value="Dokter" {{ old('pekerjaan') == 'Dokter' ? 'selected' : '' }}>Dokter</option>
                                        <option value="Perawat" {{ old('pekerjaan') == 'Perawat' ? 'selected' : '' }}>Perawat</option>
                                        <option value="Bidan" {{ old('pekerjaan') == 'Bidan' ? 'selected' : '' }}>Bidan</option>
                                        <option value="Karyawan Swasta" {{ old('pekerjaan') == 'Karyawan Swasta' ? 'selected' : '' }}>Karyawan Swasta</option>
                                        <option value="Wiraswasta" {{ old('pekerjaan') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                                        <option value="Pengusaha" {{ old('pekerjaan') == 'Pengusaha' ? 'selected' : '' }}>Pengusaha</option>
                                        <option value="Pedagang" {{ old('pekerjaan') == 'Pedagang' ? 'selected' : '' }}>Pedagang</option>
                                        <option value="Petani" {{ old('pekerjaan') == 'Petani' ? 'selected' : '' }}>Petani</option>
                                        <option value="Peternak" {{ old('pekerjaan') == 'Peternak' ? 'selected' : '' }}>Peternak</option>
                                        <option value="Nelayan" {{ old('pekerjaan') == 'Nelayan' ? 'selected' : '' }}>Nelayan</option>
                                        <option value="Sopir" {{ old('pekerjaan') == 'Sopir' ? 'selected' : '' }}>Sopir</option>
                                        <option value="Teknisi" {{ old('pekerjaan') == 'Teknisi' ? 'selected' : '' }}>Teknisi</option>
                                        <option value="Mekanik" {{ old('pekerjaan') == 'Mekanik' ? 'selected' : '' }}>Mekanik</option>
                                        <option value="Tukang" {{ old('pekerjaan') == 'Tukang' ? 'selected' : '' }}>Tukang</option>
                                        <option value="Buruh" {{ old('pekerjaan') == 'Buruh' ? 'selected' : '' }}>Buruh</option>
                                        <option value="Ibu Rumah Tangga" {{ old('pekerjaan') == 'Ibu Rumah Tangga' ? 'selected' : '' }}>Ibu Rumah Tangga</option>
                                        <option value="Pensiunan" {{ old('pekerjaan') == 'Pensiunan' ? 'selected' : '' }}>Pensiunan</option>
                                        <option value="Tidak Bekerja" {{ old('pekerjaan') == 'Tidak Bekerja' ? 'selected' : '' }}>Tidak Bekerja</option>
                                        <option value="Lainnya" {{ old('pekerjaan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                                        <input class="form-check-input" type="checkbox" id="status" name="status" value="1" {{ old('status', 1) ? 'checked' : '' }}>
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
                                <i class="bx bx-save me-1"></i> Simpan Wali Murid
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
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
/* Custom Select2 styling */
.select2-container--bootstrap-5 .select2-selection {
    min-height: 38px;
    border: 1px solid #d9dee3;
    border-radius: 0.375rem;
}

.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    padding-left: 12px;
    padding-right: 20px;
    color: #697a8d;
    line-height: 36px;
}

.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
    height: 36px;
    right: 12px;
}

.select2-dropdown {
    border: 1px solid #d9dee3;
    border-radius: 0.375rem;
}

.select2-container--bootstrap-5.select2-container--focus .select2-selection {
    border-color: #696cff;
    box-shadow: 0 0 0 0.25rem rgba(105, 108, 255, 0.25);
}

.select2-results__option {
    padding: 8px 12px;
}

.select2-results__option--highlighted {
    background-color: #696cff !important;
    color: white;
}

/* Custom option styling */
.siswa-option {
    display: flex;
    flex-direction: column;
}

.siswa-name {
    font-weight: 500;
    color: #566a7f;
}

.siswa-class {
    font-size: 0.875rem;
    color: #a1acb8;
    margin-top: 2px;
}
</style>
@endpush

@push('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2 for siswa selection
    $('.select2-siswa').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Ketik untuk mencari siswa...',
        allowClear: true,
        minimumInputLength: 0,
        language: {
            noResults: function() {
                return "Tidak ada siswa yang ditemukan";
            },
            searching: function() {
                return "Mencari siswa...";
            },
            inputTooShort: function() {
                return "Ketik nama siswa untuk mencari";
            }
        },
        templateResult: formatSiswa,
        templateSelection: formatSiswaSelection
    });
    
    // Format function for displaying search results
    function formatSiswa(siswa) {
        if (siswa.loading) {
            return siswa.text;
        }
        
        if (!siswa.id) {
            return siswa.text;
        }
        
        var parts = siswa.text.split(' - ');
        var nama = parts[0];
        var kelas = parts[1] || 'Belum ada kelas';
        
        var $siswa = $(
            '<div class="siswa-option">' +
                '<div class="siswa-name">' + nama + '</div>' +
                '<div class="siswa-class">' + kelas + '</div>' +
            '</div>'
        );
        
        return $siswa;
    }
    
    // Format function for displaying selected option
    function formatSiswaSelection(siswa) {
        if (!siswa.id) {
            return siswa.text;
        }
        
        var parts = siswa.text.split(' - ');
        return parts[0]; // Only show student name in selection
    }
    
    // Add search highlighting
    $('.select2-siswa').on('select2:open', function() {
        $('.select2-search__field').attr('placeholder', 'Cari nama siswa...');
    });
});
</script>
@endpush
