@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Tagihan')

@section('page_title', 'Edit Tagihan')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}">Tagihan</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
                        <i class="bx bx-edit-alt me-2"></i>Edit Tagihan
                    </h5>
                    <div>
                        <a href="{{ route('lembaga.financial.tagihan.show', [$lembaga->id, $tagihan->id]) }}" class="btn btn-outline-info btn-sm">
                            <i class="bx bx-show"></i> Lihat Detail
                        </a>
                        <a href="{{ route('lembaga.financial.tagihan.index', $lembaga->id) }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('lembaga.financial.tagihan.update', [$lembaga->id, $tagihan->id]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Siswa -->
                            <div class="col-md-6 mb-3">
                                <label for="siswa_id" class="form-label">Siswa <span class="text-danger">*</span></label>
                                <select class="form-select @error('siswa_id') is-invalid @enderror" name="siswa_id" id="siswa_id" required>
                                    <option value="">Pilih Siswa</option>
                                    @foreach($siswa as $student)
                                        <option value="{{ $student->id }}" {{ (old('siswa_id', $tagihan->siswa_id) == $student->id) ? 'selected' : '' }}>
                                            {{ $student->nama }} - {{ $student->kelasRelation->nama ?? 'Tanpa Kelas' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('siswa_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status" id="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="baru" {{ old('status', $tagihan->status) == 'baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="angsur" {{ old('status', $tagihan->status) == 'angsur' ? 'selected' : '' }}>Angsur</option>
                                    <option value="lunas" {{ old('status', $tagihan->status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Tanggal Tagihan -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_tagihan" class="form-label">Tanggal Tagihan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_tagihan') is-invalid @enderror" 
                                       name="tanggal_tagihan" id="tanggal_tagihan" value="{{ old('tanggal_tagihan', $tagihan->tanggal_tagihan) }}" required>
                                @error('tanggal_tagihan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal Jatuh Tempo -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror" 
                                       name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', $tagihan->tanggal_jatuh_tempo) }}" required>
                                @error('tanggal_jatuh_tempo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                      name="keterangan" id="keterangan" rows="3" placeholder="Masukkan keterangan tagihan">{{ old('keterangan', $tagihan->keterangan) }}</textarea>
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
                                        @php
                                            $currentBiayaIds = old('jenis_biaya_ids', $tagihan->tagihanDetails->map(function($detail) use ($jenisBiaya) {
                                                return $jenisBiaya->where('nama', $detail->nama_biaya)->first()?->id;
                                            })->filter()->toArray());
                                        @endphp
                                        
                                        @foreach($jenisBiaya as $jenis)
                                            <div class="col-md-6 col-lg-4 mb-3">
                                                <div class="card border h-100">
                                                    <div class="card-body p-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="jenis_biaya_ids[]" 
                                                                   value="{{ $jenis->id }}" id="biaya_{{ $jenis->id }}"
                                                                   {{ in_array($jenis->id, $currentBiayaIds) ? 'checked' : '' }}>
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
                                <i class="bx bx-save"></i> Update Tagihan
                            </button>
                            <a href="{{ route('lembaga.financial.tagihan.show', [$lembaga->id, $tagihan->id]) }}" class="btn btn-outline-info">
                                <i class="bx bx-show"></i> Lihat Detail
                            </a>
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

@section('scripts')
<script>
    // Set minimum jatuh tempo to tanggal tagihan
    document.addEventListener('DOMContentLoaded', function() {
        const tanggalTagihan = document.getElementById('tanggal_tagihan');
        const tanggalJatuhTempo = document.getElementById('tanggal_jatuh_tempo');
        
        tanggalTagihan.addEventListener('change', function() {
            tanggalJatuhTempo.min = this.value;
        });
        
        // Set initial min value
        if (tanggalTagihan.value) {
            tanggalJatuhTempo.min = tanggalTagihan.value;
        }
    });

    // Jenis Biaya selection helpers
    function selectAllBiaya() {
        document.querySelectorAll('input[name="jenis_biaya_ids[]"]').forEach(cb => {
            cb.checked = true;
        });
    }

    function clearAllBiaya() {
        document.querySelectorAll('input[name="jenis_biaya_ids[]"]').forEach(cb => {
            cb.checked = false;
        });
    }

    // Form validation before submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const biayaSelected = document.querySelectorAll('input[name="jenis_biaya_ids[]"]:checked').length > 0;

        if (!biayaSelected) {
            e.preventDefault();
            alert('Silakan pilih minimal satu jenis biaya.');
            return false;
        }
    });
</script>
@endsection
