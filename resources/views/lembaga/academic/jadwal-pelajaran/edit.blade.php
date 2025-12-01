@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Jadwal Pelajaran</h5>
                <a href="{{ route('lembaga.academic.jadwal-pelajaran.index', $lembaga->id) }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back me-1"></i>
                    Kembali
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('lembaga.academic.jadwal-pelajaran.update', ['lembaga' => $lembaga->id, 'jadwal_pelajaran' => $jadwal->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                                <select class="form-select @error('kelas_id') is-invalid @enderror" id="kelas_id" name="kelas_id">
                                    <option value="">Pilih Kelas</option>
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ (old('kelas_id', $jadwal->kelas_id) == $kelas->id) ? 'selected' : '' }}>
                                            Kelas {{ $kelas->nama }} (Tingkat {{ $kelas->tingkat }}{{ $kelas->jurusan ? ' - ' . $kelas->jurusan : '' }}) - {{ $kelas->siswa_count }}/{{ $kelas->kapasitas }} siswa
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
                                <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                <select class="form-select @error('mata_pelajaran_id') is-invalid @enderror" id="mata_pelajaran_id" name="mata_pelajaran_id">
                                    <option value="">Pilih Mata Pelajaran</option>
                                    @foreach($mataPelajaranList as $mataPelajaran)
                                        <option value="{{ $mataPelajaran->id }}" {{ (old('mata_pelajaran_id', $jadwal->mata_pelajaran_id) == $mataPelajaran->id) ? 'selected' : '' }}>
                                            {{ $mataPelajaran->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('mata_pelajaran_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="guru_id" class="form-label">Guru <span class="text-danger">*</span></label>
                                <select class="form-select @error('guru_id') is-invalid @enderror" id="guru_id" name="guru_id">
                                    <option value="">Pilih Guru</option>
                                    @foreach($guruList as $guru)
                                        <option value="{{ $guru->id }}" {{ (old('guru_id', $jadwal->guru_id) == $guru->id) ? 'selected' : '' }}>
                                            {{ $guru->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('guru_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                                <select class="form-select @error('hari') is-invalid @enderror" id="hari" name="hari">
                                    <option value="">Pilih Hari</option>
                                    @foreach($hariOptions as $hari)
                                        <option value="{{ $hari }}" {{ (old('hari', $jadwal->hari) == $hari) ? 'selected' : '' }}>
                                            {{ $hari }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" 
                                       id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jam_mulai ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') : '') }}">
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" 
                                       id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', $jadwal->jam_selesai ? \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') : '') }}">
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ruang_kelas" class="form-label">Ruang Kelas</label>
                                <select class="form-select @error('ruang_kelas') is-invalid @enderror" id="ruang_kelas" name="ruang_kelas">
                                    <option value="">Pilih Ruang Kelas</option>
                                    @foreach($kelasList as $kelas)
                                        <option value="Ruang {{ $kelas->nama }}" {{ (old('ruang_kelas', $jadwal->ruang_kelas) == "Ruang {$kelas->nama}") ? 'selected' : '' }}>
                                            Ruang {{ $kelas->nama }}
                                        </option>
                                    @endforeach
                                    <!-- Option untuk ruang umum -->
                                    <option value="Ruang Guru" {{ (old('ruang_kelas', $jadwal->ruang_kelas) == 'Ruang Guru') ? 'selected' : '' }}>Ruang Guru</option>
                                    <option value="Ruang Serbaguna" {{ (old('ruang_kelas', $jadwal->ruang_kelas) == 'Ruang Serbaguna') ? 'selected' : '' }}>Ruang Serbaguna</option>
                                    <option value="Lapangan" {{ (old('ruang_kelas', $jadwal->ruang_kelas) == 'Lapangan') ? 'selected' : '' }}>Lapangan</option>
                                    <option value="Lab Komputer" {{ (old('ruang_kelas', $jadwal->ruang_kelas) == 'Lab Komputer') ? 'selected' : '' }}>Lab Komputer</option>
                                    <option value="Perpustakaan" {{ (old('ruang_kelas', $jadwal->ruang_kelas) == 'Perpustakaan') ? 'selected' : '' }}>Perpustakaan</option>
                                </select>
                                @error('ruang_kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" id="status" name="status" value="1" 
                                           {{ old('status', $jadwal->status) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status">
                                        Status Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('lembaga.academic.jadwal-pelajaran.index', $lembaga->id) }}" class="btn btn-secondary">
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
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validasi jam selesai harus lebih besar dari jam mulai
    const jamMulai = document.getElementById('jam_mulai');
    const jamSelesai = document.getElementById('jam_selesai');
    
    function validateTime() {
        if (jamMulai.value && jamSelesai.value) {
            if (jamSelesai.value <= jamMulai.value) {
                jamSelesai.setCustomValidity('Jam selesai harus lebih besar dari jam mulai');
            } else {
                jamSelesai.setCustomValidity('');
            }
        }
    }
    
    jamMulai.addEventListener('change', validateTime);
    jamSelesai.addEventListener('change', validateTime);
});
</script>
@endpush
