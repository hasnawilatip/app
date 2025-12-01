@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-pencil-outline"></i> Edit Mata Pelajaran
                            </h4>
                            <p class="text-muted mb-0">Edit mata pelajaran: <strong>{{ $mataPelajaran->nama }}</strong></p>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('mata-pelajaran.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h6><i class="mdi mdi-alert-circle-outline"></i> Terdapat kesalahan:</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('mata-pelajaran.update', $mataPelajaran) }}" method="POST" id="mataPelajaranForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Informasi Dasar</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="kode" class="form-label required">Kode Mata Pelajaran</label>
                                                    <input type="text" class="form-control @error('kode') is-invalid @enderror" 
                                                           id="kode" name="kode" value="{{ old('kode', $mataPelajaran->kode) }}" 
                                                           placeholder="Contoh: MTK, IPA, IPS" maxlength="20" required>
                                                    @error('kode')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="text-muted">Kode unik untuk mata pelajaran (maksimal 20 karakter)</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="nama" class="form-label required">Nama Mata Pelajaran</label>
                                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                                           id="nama" name="nama" value="{{ old('nama', $mataPelajaran->nama) }}" 
                                                           placeholder="Contoh: Matematika" maxlength="100" required>
                                                    @error('nama')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="kategori" class="form-label required">Kategori</label>
                                                    <select class="form-select @error('kategori') is-invalid @enderror" 
                                                            id="kategori" name="kategori" required>
                                                        <option value="">Pilih Kategori</option>
                                                        <option value="Umum" {{ old('kategori', $mataPelajaran->kategori) == 'Umum' ? 'selected' : '' }}>Umum</option>
                                                        <option value="Agama" {{ old('kategori', $mataPelajaran->kategori) == 'Agama' ? 'selected' : '' }}>Agama</option>
                                                        <option value="Peminatan" {{ old('kategori', $mataPelajaran->kategori) == 'Peminatan' ? 'selected' : '' }}>Peminatan</option>
                                                        <option value="Muatan Lokal" {{ old('kategori', $mataPelajaran->kategori) == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                                                    </select>
                                                    @error('kategori')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="kelompok" class="form-label required">Kelompok</label>
                                                    <select class="form-select @error('kelompok') is-invalid @enderror" 
                                                            id="kelompok" name="kelompok" required>
                                                        <option value="">Pilih Kelompok</option>
                                                        <option value="A" {{ old('kelompok', $mataPelajaran->kelompok) == 'A' ? 'selected' : '' }}>Kelompok A (Wajib)</option>
                                                        <option value="B" {{ old('kelompok', $mataPelajaran->kelompok) == 'B' ? 'selected' : '' }}>Kelompok B (Wajib)</option>
                                                        <option value="C" {{ old('kelompok', $mataPelajaran->kelompok) == 'C' ? 'selected' : '' }}>Kelompok C (Peminatan)</option>
                                                    </select>
                                                    @error('kelompok')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <div class="form-check form-switch mt-4">
                                                        <input class="form-check-input" type="checkbox" 
                                                               id="is_wajib" name="is_wajib" value="1"
                                                               {{ old('is_wajib', $mataPelajaran->is_wajib) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="is_wajib">
                                                            <strong>Mata Pelajaran Wajib</strong>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                                      id="deskripsi" name="deskripsi" rows="3" 
                                                      placeholder="Deskripsi mata pelajaran">{{ old('deskripsi', $mataPelajaran->deskripsi) }}</textarea>
                                            @error('deskripsi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Jenjang Assignment -->
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <h5 class="card-title">Penugasan Jenjang</h5>
                                        <p class="text-muted">Pilih jenjang yang akan menggunakan mata pelajaran ini</p>
                                        
                                        @if($jenjangs->count() > 0)
                                            <div class="row">
                                                @php
                                                    $assignedJenjang = $mataPelajaran->jenjang->pluck('id')->toArray();
                                                    $oldJenjang = old('jenjang', $assignedJenjang);
                                                @endphp
                                                @foreach($jenjangs as $jenjang)
                                                    @php
                                                        $pivotData = $mataPelajaran->jenjang->where('id', $jenjang->id)->first();
                                                        $isAssigned = in_array($jenjang->id, $oldJenjang);
                                                    @endphp
                                                    <div class="col-md-6 mb-3">
                                                        <div class="card border">
                                                            <div class="card-body">
                                                                <div class="form-check mb-3">
                                                                    <input class="form-check-input jenjang-checkbox" 
                                                                           type="checkbox" 
                                                                           id="jenjang_{{ $jenjang->id }}" 
                                                                           name="jenjang[]" 
                                                                           value="{{ $jenjang->id }}"
                                                                           {{ $isAssigned ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="jenjang_{{ $jenjang->id }}">
                                                                        <strong>{{ $jenjang->nama }} - {{ $jenjang->nama_lengkap }}</strong>
                                                                        <br><small class="text-muted">Kelas {{ $jenjang->tingkat_awal }} - {{ $jenjang->tingkat_akhir }}</small>
                                                                    </label>
                                                                </div>
                                                                
                                                                <div class="jenjang-details" id="details_{{ $jenjang->id }}" style="display: {{ $isAssigned ? 'block' : 'none' }};">
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label class="form-label">Jam per Minggu</label>
                                                                            <input type="number" 
                                                                                   class="form-control form-control-sm" 
                                                                                   name="jam_per_minggu[{{ $jenjang->id }}]" 
                                                                                   value="{{ old("jam_per_minggu.{$jenjang->id}", $pivotData ? $pivotData->pivot->jam_per_minggu : 2) }}" 
                                                                                   min="1" max="10">
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <label class="form-label">Semester</label>
                                                                            <select class="form-select form-select-sm" 
                                                                                    name="semester[{{ $jenjang->id }}]">
                                                                                @php $currentSemester = old("semester.{$jenjang->id}", $pivotData ? $pivotData->pivot->semester : 'Kedua'); @endphp
                                                                                <option value="Ganjil" {{ $currentSemester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                                                                <option value="Genap" {{ $currentSemester == 'Genap' ? 'selected' : '' }}>Genap</option>
                                                                                <option value="Kedua" {{ $currentSemester == 'Kedua' ? 'selected' : '' }}>Kedua (Ganjil & Genap)</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="mt-2">
                                                                        <label class="form-label">Tingkat Kelas</label>
                                                                        <div class="d-flex flex-wrap gap-2">
                                                                            @php
                                                                                $kelasRange = range($jenjang->tingkat_awal, $jenjang->tingkat_akhir);
                                                                                $currentKelas = $pivotData ? json_decode($pivotData->pivot->tingkat_kelas, true) : $kelasRange;
                                                                                $oldKelas = old("tingkat_kelas.{$jenjang->id}", $currentKelas);
                                                                            @endphp
                                                                            @foreach($kelasRange as $kelas)
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="checkbox" 
                                                                                           id="kelas_{{ $jenjang->id }}_{{ $kelas }}"
                                                                                           name="tingkat_kelas[{{ $jenjang->id }}][]" 
                                                                                           value="{{ $kelas }}"
                                                                                           {{ in_array($kelas, (array)$oldKelas) ? 'checked' : '' }}>
                                                                                    <label class="form-check-label" for="kelas_{{ $jenjang->id }}_{{ $kelas }}">
                                                                                        {{ $kelas }}
                                                                                    </label>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="alert alert-warning">
                                                <i class="mdi mdi-alert-outline"></i>
                                                Belum ada jenjang yang tersedia. 
                                                <a href="{{ route('jenjang.create') }}">Tambah jenjang</a> terlebih dahulu.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Pengaturan</h5>
                                        
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="is_active" name="is_active" value="1"
                                                       {{ old('is_active', $mataPelajaran->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    <strong>Status Aktif</strong>
                                                </label>
                                            </div>
                                            <small class="text-muted">
                                                Mata pelajaran aktif akan muncul dalam pilihan
                                            </small>
                                        </div>

                                        <hr>

                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="mdi mdi-content-save"></i> Update Mata Pelajaran
                                            </button>
                                            <a href="{{ route('mata-pelajaran.index') }}" class="btn btn-outline-secondary">
                                                <i class="mdi mdi-arrow-left"></i> Batal
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary -->
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Informasi Kelompok</h6>
                                        <small class="text-muted">
                                            <strong>Kelompok A:</strong> Mata pelajaran wajib yang harus dipelajari semua siswa<br>
                                            <strong>Kelompok B:</strong> Mata pelajaran wajib sesuai jenjang pendidikan<br>
                                            <strong>Kelompok C:</strong> Mata pelajaran peminatan/pilihan
                                        </small>
                                    </div>
                                </div>

                                <!-- Current Status -->
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Status Saat Ini</h6>
                                        <div class="mb-2">
                                            <span class="badge bg-info">{{ $mataPelajaran->kategori }}</span>
                                            <span class="badge bg-secondary">Kelompok {{ $mataPelajaran->kelompok }}</span>
                                        </div>
                                        <div class="mb-2">
                                            @if($mataPelajaran->is_wajib)
                                                <span class="badge bg-warning text-dark">Wajib</span>
                                            @else
                                                <span class="badge bg-secondary">Pilihan</span>
                                            @endif
                                            @if($mataPelajaran->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Nonaktif</span>
                                            @endif
                                        </div>
                                        <small class="text-muted">
                                            Digunakan di {{ $mataPelajaran->jenjang->count() }} jenjang
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.required::after {
    content: " *";
    color: red;
}
.jenjang-details {
    border-top: 1px solid #dee2e6;
    padding-top: 0.75rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle jenjang checkbox changes
    const jenjangCheckboxes = document.querySelectorAll('.jenjang-checkbox');
    
    jenjangCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const jenjangId = this.value;
            const detailsDiv = document.getElementById('details_' + jenjangId);
            
            if (this.checked) {
                detailsDiv.style.display = 'block';
            } else {
                detailsDiv.style.display = 'none';
            }
        });
    });

    // Form validation
    document.getElementById('mataPelajaranForm').addEventListener('submit', function(e) {
        const checkedJenjang = document.querySelectorAll('.jenjang-checkbox:checked');
        
        if (checkedJenjang.length === 0) {
            e.preventDefault();
            alert('Pilih minimal satu jenjang untuk mata pelajaran ini.');
            return false;
        }
    });
});
</script>
@endsection
