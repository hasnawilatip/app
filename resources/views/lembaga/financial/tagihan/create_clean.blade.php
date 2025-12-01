@extends('layouts.app_sneat_lembaga')

@section('title', 'Tambah Tagihan')

@section('page_title', 'Tambah Tagihan')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}">Tagihan</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-plus me-2"></i>Tambah Tagihan Baru
                    </h5>
                    <a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    <!-- Alert Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bx bx-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bx bx-x-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bx bx-error me-2"></i>{{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bx bx-error me-2"></i>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('lembaga.financial.tagihan.store', $lembaga->id) }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Siswa (Optional) -->
                            <div class="col-md-12 mb-3">
                                <label for="siswa_id" class="form-label">Siswa <small class="text-muted">(Opsional - Kosongkan untuk generasi masal)</small></label>
                                <select class="form-select @error('siswa_id') is-invalid @enderror" name="siswa_id" id="siswa_id">
                                    <option value="">Pilih Siswa (Opsional)</option>
                                    @foreach($siswa as $student)
                                        <option value="{{ $student->id }}" {{ old('siswa_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->nama }} - {{ $student->kelasRelation->nama ?? 'Tanpa Kelas' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('siswa_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <strong>Catatan:</strong> Jika siswa dipilih, tagihan akan dibuat untuk siswa tersebut. 
                                    Jika tidak dipilih, tagihan akan dibuat secara masal sesuai tahun ajaran dan kelas yang dipilih.
                                </div>
                            </div>
                        </div>

                        <!-- Bulk Generation Options -->
                        <div class="card border mb-4" id="bulk-options">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bx bx-group me-2"></i>Generasi Masal Tagihan
                                    <small class="text-muted">(Aktif jika siswa tidak dipilih)</small>
                                </h6>
                            </div>
                            <div class="card-body">
                                <!-- Quick Actions -->
                                <div class="mb-3">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-primary" onclick="selectAllTahunSimple()">
                                            <i class="bx bx-check-square"></i> Pilih Semua Tahun
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="clearAllSelectionsSimple()">
                                            <i class="bx bx-x"></i> Reset Pilihan
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Tahun Ajaran -->
                                    <div class="col-md-6">
                                        <label class="form-label">Tahun Ajaran</label>
                                        <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                            @foreach($tahunAjaran as $tahun)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="tahun_ajaran_ids[]" 
                                                           value="{{ $tahun->id }}" id="tahun_{{ $tahun->id }}"
                                                           {{ in_array($tahun->id, old('tahun_ajaran_ids', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="tahun_{{ $tahun->id }}">
                                                        {{ $tahun->nama }}
                                                        @if($tahun->is_active)
                                                            <span class="badge bg-success ms-1">Aktif</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('tahun_ajaran_ids')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Kelas -->
                                    <div class="col-md-6">
                                        <label class="form-label">Kelas</label>
                                        <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                            @foreach($kelas->groupBy('tingkat') as $tingkat => $kelasGroup)
                                                <div class="mb-2">
                                                    <strong class="text-primary">Tingkat {{ $tingkat }}</strong>
                                                    @foreach($kelasGroup as $k)
                                                        <div class="form-check ms-3">
                                                            <input class="form-check-input" type="checkbox" name="kelas_ids[]" 
                                                                   value="{{ $k->id }}" id="kelas_{{ $k->id }}"
                                                                   {{ in_array($k->id, old('kelas_ids', [])) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="kelas_{{ $k->id }}">
                                                                {{ $k->nama }}
                                                                <small class="text-muted">({{ $k->tahunAjaran->nama }})</small>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('kelas_ids')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="alert alert-info mt-3">
                                    <i class="bx bx-info-circle me-2"></i>
                                    <strong>Tips Pembuatan Tagihan Masal:</strong>
                                    <ul class="mb-0 mt-2">
                                        <li>Pilih tahun ajaran dan/atau kelas untuk membuat tagihan secara masal</li>
                                        <li>Jika keduanya dipilih, sistem akan membuat tagihan untuk siswa yang sesuai dengan kedua kriteria</li>
                                        <li><strong>Pastikan sudah ada siswa yang terdaftar</strong> di tahun ajaran dan kelas yang dipilih</li>
                                        <li>Jika tidak ada siswa ditemukan, periksa data siswa di menu manajemen siswa</li>
                                    </ul>
                                </div>

                                <!-- Preview Section -->
                                <div class="alert alert-warning mt-3" id="preview-section" style="display: none;">
                                    <div class="d-flex align-items-center">
                                        <i class="bx bx-group me-2"></i>
                                        <div>
                                            <strong>Preview Generasi:</strong>
                                            <div id="preview-text" class="mt-1"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Tanggal Tagihan -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_tagihan" class="form-label">Tanggal Tagihan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_tagihan') is-invalid @enderror" 
                                       name="tanggal_tagihan" id="tanggal_tagihan" value="{{ old('tanggal_tagihan', date('Y-m-d')) }}" required>
                                @error('tanggal_tagihan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal Jatuh Tempo -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror" 
                                       name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo') }}" required>
                                @error('tanggal_jatuh_tempo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status" id="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="baru" {{ old('status', 'baru') == 'baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="angsur" {{ old('status') == 'angsur' ? 'selected' : '' }}>Angsur</option>
                                    <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Spacer -->
                            <div class="col-md-6"></div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                      name="keterangan" id="keterangan" rows="3" placeholder="Masukkan keterangan tagihan">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jenis Biaya Section -->
                        <div class="card border">
                            <div class="card-header">
                                <h6 class="mb-0">Pilih Jenis Biaya <span class="text-danger">*</span></h6>
                            </div>
                            <div class="card-body">
                                @if($jenisBiaya->count() > 0)
                                    <!-- Quick Actions -->
                                    <div class="mb-3">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-primary" onclick="selectAllBiaya()">
                                                <i class="bx bx-check-square"></i> Pilih Semua
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" onclick="clearAllBiaya()">
                                                <i class="bx bx-x"></i> Batal Pilih
                                            </button>
                                        </div>
                                    </div>

                                    <div class="row">
                                        @foreach($jenisBiaya as $jenis)
                                            <div class="col-md-6 col-lg-4 mb-3">
                                                <div class="card border h-100">
                                                    <div class="card-body p-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="jenis_biaya_ids[]" 
                                                                   value="{{ $jenis->id }}" id="biaya_{{ $jenis->id }}"
                                                                   {{ in_array($jenis->id, old('jenis_biaya_ids', [])) ? 'checked' : '' }}>
                                                            <label class="form-check-label w-100" for="biaya_{{ $jenis->id }}">
                                                                <div class="d-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <strong>{{ $jenis->nama }}</strong>
                                                                        <br>
                                                                        <small class="text-muted">{{ $jenis->kode }}</small>
                                                                    </div>
                                                                    <div class="text-end">
                                                                        <span class="badge bg-primary">
                                                                            {{ $jenis->formatted_nominal }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                @if($jenis->keterangan)
                                                                    <small class="text-muted d-block mt-1">{{ $jenis->keterangan }}</small>
                                                                @endif
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @error('jenis_biaya_ids')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                @else
                                    <div class="text-center py-4">
                                        <i class="bx bx-info-circle bx-lg text-muted"></i>
                                        <p class="text-muted mt-2">Belum ada jenis biaya aktif.</p>
                                        <a href="{{ route('lembaga.financial.jenis-biaya.create', $lembaga->id) }}" class="btn btn-outline-primary">
                                            <i class="bx bx-plus"></i> Tambah Jenis Biaya
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save"></i> Simpan Tagihan
                            </button>
                            <a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}" class="btn btn-secondary">
                                <i class="bx bx-x"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
