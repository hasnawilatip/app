@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Ujian Online')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Ujian Online</h4>
                    <div class="float-end">
                        <a href="{{ route('lembaga.ujian-online.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('lembaga.ujian-online.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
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

                    <form action="{{ route('lembaga.ujian-online.update', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Judul -->
                                <div class="mb-3">
                                    <label for="judul" class="form-label">Judul Ujian <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="judul" name="judul" 
                                           value="{{ old('judul', $ujianOnline->judul) }}" required>
                                </div>

                                <!-- Deskripsi -->
                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi</label>
                                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" 
                                              placeholder="Deskripsi ujian...">{{ old('deskripsi', $ujianOnline->deskripsi) }}</textarea>
                                </div>

                                <!-- Instruksi -->
                                <div class="mb-3">
                                    <label for="instruksi" class="form-label">Instruksi Ujian</label>
                                    <textarea class="form-control" id="instruksi" name="instruksi" rows="5" 
                                              placeholder="Instruksi untuk peserta ujian...">{{ old('instruksi', $ujianOnline->instruksi) }}</textarea>
                                </div>

                                <!-- Tanggal dan Waktu -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tanggal_mulai" class="form-label">Tanggal & Waktu Mulai <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="tanggal_mulai" name="tanggal_mulai" 
                                                   value="{{ old('tanggal_mulai', $ujianOnline->tanggal_mulai->format('Y-m-d\TH:i')) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tanggal_selesai" class="form-label">Tanggal & Waktu Selesai <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control" id="tanggal_selesai" name="tanggal_selesai" 
                                                   value="{{ old('tanggal_selesai', $ujianOnline->tanggal_selesai->format('Y-m-d\TH:i')) }}" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Durasi dan Total Soal -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="durasi_menit" class="form-label">Durasi (menit) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="durasi_menit" name="durasi_menit" 
                                                   value="{{ old('durasi_menit', $ujianOnline->durasi_menit) }}" min="1" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="total_soal" class="form-label">Total Soal <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="total_soal" name="total_soal" 
                                                   value="{{ old('total_soal', $ujianOnline->total_soal) }}" min="1" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Nilai Minimum -->
                                <div class="mb-3">
                                    <label for="nilai_minimum" class="form-label">Nilai Minimum (Opsional)</label>
                                    <input type="number" class="form-control" id="nilai_minimum" name="nilai_minimum" 
                                           value="{{ old('nilai_minimum', $ujianOnline->nilai_minimum) }}" min="0" max="100" step="0.1">
                                    <div class="form-text">Kosongkan jika tidak ada batas minimum</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Status -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="draft" {{ old('status', $ujianOnline->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status', $ujianOnline->status) == 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="archived" {{ old('status', $ujianOnline->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                                    </select>
                                </div>

                                <!-- Kelas yang Diizinkan -->
                                <div class="mb-3">
                                    <label class="form-label">Kelas yang Diizinkan</label>
                                    @if($kelasList->count() > 0)
                                        @foreach($kelasList as $kelas)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       id="kelas_{{ $kelas->id }}" 
                                                       name="kelas_yang_diizinkan[]" 
                                                       value="{{ $kelas->id }}"
                                                       {{ in_array($kelas->id, old('kelas_yang_diizinkan', $ujianOnline->kelas_yang_diizinkan ?? [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="kelas_{{ $kelas->id }}">
                                                    {{ $kelas->nama }} ({{ $kelas->tingkat }})
                                                </label>
                                            </div>
                                        @endforeach
                                        <div class="form-text">Kosongkan untuk mengizinkan semua kelas</div>
                                    @else
                                        <div class="text-muted">Belum ada kelas yang terdaftar</div>
                                    @endif
                                </div>

                                <!-- Settings -->
                                <div class="mb-3">
                                    <label class="form-label">Pengaturan Ujian</label>
                                    
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="acak_soal" name="acak_soal" 
                                               value="1" {{ old('acak_soal', $ujianOnline->acak_soal) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acak_soal">
                                            Acak Urutan Soal
                                        </label>
                                    </div>
                                    
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tampilkan_hasil_langsung" name="tampilkan_hasil_langsung" 
                                               value="1" {{ old('tampilkan_hasil_langsung', $ujianOnline->tampilkan_hasil_langsung) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tampilkan_hasil_langsung">
                                            Tampilkan Hasil Langsung
                                        </label>
                                    </div>
                                </div>

                                <!-- Info Terakhir Update -->
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Informasi</h6>
                                        <small class="text-muted">
                                            <strong>Dibuat:</strong><br>
                                            {{ $ujianOnline->created_at->format('d M Y H:i') }}
                                            <br><br>
                                            <strong>Terakhir diupdate:</strong><br>
                                            {{ $ujianOnline->updated_at->format('d M Y H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('lembaga.ujian-online.index', ['lembaga' => $lembaga->id]) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <div>
                                <button type="submit" name="action" value="save" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                @if($ujianOnline->status == 'draft')
                                    <button type="submit" name="action" value="save_and_publish" class="btn btn-success">
                                        <i class="fas fa-play"></i> Simpan & Publish
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validate end date is after start date
    const startDate = document.getElementById('tanggal_mulai');
    const endDate = document.getElementById('tanggal_selesai');
    
    function validateDates() {
        if (startDate.value && endDate.value) {
            if (new Date(endDate.value) <= new Date(startDate.value)) {
                endDate.setCustomValidity('Tanggal selesai harus setelah tanggal mulai');
            } else {
                endDate.setCustomValidity('');
            }
        }
    }
    
    startDate.addEventListener('change', validateDates);
    endDate.addEventListener('change', validateDates);
    
    // Auto-calculate duration if needed
    function calculateDuration() {
        if (startDate.value && endDate.value) {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);
            const diffMinutes = Math.round((end - start) / (1000 * 60));
            
            if (diffMinutes > 0) {
                const durationField = document.getElementById('durasi_menit');
                if (!durationField.value || durationField.value == 0) {
                    durationField.value = diffMinutes;
                }
            }
        }
    }
    
    startDate.addEventListener('change', calculateDuration);
    endDate.addEventListener('change', calculateDuration);
});
</script>
@endpush
@endsection
