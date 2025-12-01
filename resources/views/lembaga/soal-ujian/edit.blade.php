@extends('layouts.app_sneat_lembaga')

@section('title', 'Edit Soal - ' . $ujianOnline->judul)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Soal #{{ $soalUjian->urutan }}</h4>
                        <div>
                            <a href="{{ route('lembaga.ujian-online.soal.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soalUjian->id]) }}" 
                               class="btn btn-info btn-sm">
                                <i class="bx bx-eye"></i> Lihat
                            </a>
                            <a href="{{ route('lembaga.ujian-online.soal.index', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                               class="btn btn-secondary btn-sm">
                                <i class="bx bx-arrow-back"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <strong>Ujian:</strong> {{ $ujianOnline->judul }}
                        </small>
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

                    <form action="{{ route('lembaga.ujian-online.soal.update', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soalUjian->id]) }}" 
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Pertanyaan -->
                                <div class="mb-3">
                                    <label for="pertanyaan" class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="pertanyaan" name="pertanyaan" rows="4" 
                                              placeholder="Tuliskan pertanyaan di sini..." required>{{ old('pertanyaan', $soalUjian->pertanyaan) }}</textarea>
                                    <div class="form-text">Gunakan bahasa yang jelas dan mudah dipahami</div>
                                </div>

                                <!-- Gambar Pendukung -->
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Gambar Pendukung (Opsional)</label>
                                    @if($soalUjian->gambar)
                                        <div class="mb-2">
                                            <div class="border rounded p-2">
                                                <img src="{{ Storage::url($soalUjian->gambar) }}" alt="Current Image" class="img-fluid" style="max-height: 200px;">
                                                <div class="mt-1">
                                                    <small class="text-muted">Gambar saat ini</small>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control" id="gambar" name="gambar" 
                                           accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah gambar.</div>
                                </div>

                                <!-- Tipe Soal -->
                                <div class="mb-3">
                                    <label for="tipe_soal" class="form-label">Tipe Soal <span class="text-danger">*</span></label>
                                    <select class="form-control" id="tipe_soal" name="tipe_soal" required onchange="toggleAnswerOptions()">
                                        <option value="">Pilih tipe soal</option>
                                        <option value="pilihan_ganda" {{ old('tipe_soal', $soalUjian->tipe_soal) == 'pilihan_ganda' ? 'selected' : '' }}>Pilihan Ganda</option>
                                        <option value="essay" {{ old('tipe_soal', $soalUjian->tipe_soal) == 'essay' ? 'selected' : '' }}>Essay</option>
                                        <option value="benar_salah" {{ old('tipe_soal', $soalUjian->tipe_soal) == 'benar_salah' ? 'selected' : '' }}>Benar/Salah</option>
                                    </select>
                                </div>

                                <!-- Pilihan Ganda Options -->
                                <div id="pilihan_ganda_section" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label">Pilihan Jawaban <span class="text-danger">*</span></label>
                                        
                                        <div class="mb-2">
                                            <div class="input-group">
                                                <span class="input-group-text fw-bold">A</span>
                                                <input type="text" class="form-control" name="pilihan_a" 
                                                       placeholder="Pilihan A" 
                                                       value="{{ old('pilihan_a', isset($soalUjian->pilihan_jawaban[0]) ? $soalUjian->pilihan_jawaban[0] : '') }}">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <div class="input-group">
                                                <span class="input-group-text fw-bold">B</span>
                                                <input type="text" class="form-control" name="pilihan_b" 
                                                       placeholder="Pilihan B" 
                                                       value="{{ old('pilihan_b', isset($soalUjian->pilihan_jawaban[1]) ? $soalUjian->pilihan_jawaban[1] : '') }}">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <div class="input-group">
                                                <span class="input-group-text fw-bold">C</span>
                                                <input type="text" class="form-control" name="pilihan_c" 
                                                       placeholder="Pilihan C" 
                                                       value="{{ old('pilihan_c', isset($soalUjian->pilihan_jawaban[2]) ? $soalUjian->pilihan_jawaban[2] : '') }}">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <div class="input-group">
                                                <span class="input-group-text fw-bold">D</span>
                                                <input type="text" class="form-control" name="pilihan_d" 
                                                       placeholder="Pilihan D" 
                                                       value="{{ old('pilihan_d', isset($soalUjian->pilihan_jawaban[3]) ? $soalUjian->pilihan_jawaban[3] : '') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="jawaban_benar_pg" class="form-label">Jawaban Benar <span class="text-danger">*</span></label>
                                        <select class="form-control" id="jawaban_benar_pg" name="jawaban_benar">
                                            <option value="">Pilih jawaban benar</option>
                                            <option value="0" {{ old('jawaban_benar', $soalUjian->jawaban_benar) == '0' ? 'selected' : '' }}>A</option>
                                            <option value="1" {{ old('jawaban_benar', $soalUjian->jawaban_benar) == '1' ? 'selected' : '' }}>B</option>
                                            <option value="2" {{ old('jawaban_benar', $soalUjian->jawaban_benar) == '2' ? 'selected' : '' }}>C</option>
                                            <option value="3" {{ old('jawaban_benar', $soalUjian->jawaban_benar) == '3' ? 'selected' : '' }}>D</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Benar/Salah Options -->
                                <div id="benar_salah_section" style="display: none;">
                                    <div class="mb-3">
                                        <label for="jawaban_benar_bs" class="form-label">Jawaban Benar <span class="text-danger">*</span></label>
                                        <select class="form-control" id="jawaban_benar_bs" name="jawaban_benar">
                                            <option value="">Pilih jawaban benar</option>
                                            <option value="benar" {{ old('jawaban_benar', $soalUjian->jawaban_benar) == 'benar' ? 'selected' : '' }}>Benar</option>
                                            <option value="salah" {{ old('jawaban_benar', $soalUjian->jawaban_benar) == 'salah' ? 'selected' : '' }}>Salah</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Essay Options -->
                                <div id="essay_section" style="display: none;">
                                    <div class="mb-3">
                                        <label for="jawaban_benar_essay" class="form-label">Kunci Jawaban/Pedoman Penilaian (Opsional)</label>
                                        <textarea class="form-control" id="jawaban_benar_essay" name="jawaban_benar" rows="3" 
                                                  placeholder="Tuliskan kunci jawaban atau pedoman penilaian untuk essay ini...">{{ old('jawaban_benar', $soalUjian->jawaban_benar) }}</textarea>
                                        <div class="form-text">Akan membantu dalam proses penilaian manual</div>
                                    </div>
                                </div>

                                <!-- Penjelasan -->
                                <div class="mb-3">
                                    <label for="penjelasan" class="form-label">Penjelasan/Pembahasan (Opsional)</label>
                                    <textarea class="form-control" id="penjelasan" name="penjelasan" rows="3" 
                                              placeholder="Berikan penjelasan atau pembahasan untuk jawaban...">{{ old('penjelasan', $soalUjian->penjelasan) }}</textarea>
                                    <div class="form-text">Akan ditampilkan setelah siswa selesai mengerjakan (jika diaktifkan)</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Info Ujian -->
                                <div class="card bg-light mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Info Ujian</h6>
                                        <small class="text-muted">
                                            <strong>Judul:</strong> {{ $ujianOnline->judul }}<br>
                                            <strong>Total Target:</strong> {{ $ujianOnline->total_soal }} soal<br>
                                            <strong>Soal Tersedia:</strong> {{ $ujianOnline->getTotalSoalTersedia() }} soal<br>
                                            <strong>Durasi:</strong> {{ $ujianOnline->durasi_menit }} menit
                                        </small>
                                    </div>
                                </div>

                                <!-- Settings -->
                                <div class="mb-3">
                                    <label for="urutan" class="form-label">Urutan Soal <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="urutan" name="urutan" 
                                           value="{{ old('urutan', $soalUjian->urutan) }}" min="1" required>
                                    <div class="form-text">Soal akan muncul berdasarkan urutan ini</div>
                                </div>

                                <div class="mb-3">
                                    <label for="bobot_nilai" class="form-label">Bobot Nilai <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="bobot_nilai" name="bobot_nilai" 
                                           value="{{ old('bobot_nilai', $soalUjian->bobot_nilai) }}" min="0.1" max="100" step="0.1" required>
                                    <div class="form-text">Bobot untuk perhitungan nilai akhir</div>
                                </div>

                                <!-- Preview Image -->
                                <div id="image_preview" style="display: none;">
                                    <div class="mb-3">
                                        <label class="form-label">Preview Gambar Baru</label>
                                        <div class="border rounded p-2">
                                            <img id="preview_img" src="" alt="Preview" class="img-fluid">
                                        </div>
                                    </div>
                                </div>

                                <!-- Info Update -->
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Informasi</h6>
                                        <small class="text-muted">
                                            <strong>Dibuat:</strong><br>
                                            {{ $soalUjian->created_at->format('d M Y H:i') }}
                                            <br><br>
                                            <strong>Terakhir diupdate:</strong><br>
                                            {{ $soalUjian->updated_at->format('d M Y H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('lembaga.ujian-online.soal.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soalUjian->id]) }}" 
                               class="btn btn-secondary">
                                <i class="bx bx-x"></i> Batal
                            </a>
                            <div>
                                <button type="submit" name="action" value="save" class="btn btn-primary">
                                    <i class="bx bx-save"></i> Simpan Perubahan
                                </button>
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
// Toggle answer options based on question type
function toggleAnswerOptions() {
    const tipesoal = document.getElementById('tipe_soal').value;
    
    // Hide all sections
    document.getElementById('pilihan_ganda_section').style.display = 'none';
    document.getElementById('benar_salah_section').style.display = 'none';
    document.getElementById('essay_section').style.display = 'none';
    
    // Clear name attributes to avoid validation conflicts
    document.querySelectorAll('#pilihan_ganda_section input, #pilihan_ganda_section select').forEach(el => {
        el.removeAttribute('name');
    });
    document.getElementById('jawaban_benar_bs').removeAttribute('name');
    document.getElementById('jawaban_benar_essay').removeAttribute('name');
    
    // Show appropriate section and restore name attributes
    if (tipesoal === 'pilihan_ganda') {
        document.getElementById('pilihan_ganda_section').style.display = 'block';
        document.querySelector('input[placeholder="Pilihan A"]').setAttribute('name', 'pilihan_a');
        document.querySelector('input[placeholder="Pilihan B"]').setAttribute('name', 'pilihan_b');
        document.querySelector('input[placeholder="Pilihan C"]').setAttribute('name', 'pilihan_c');
        document.querySelector('input[placeholder="Pilihan D"]').setAttribute('name', 'pilihan_d');
        document.getElementById('jawaban_benar_pg').setAttribute('name', 'jawaban_benar');
    } else if (tipesoal === 'benar_salah') {
        document.getElementById('benar_salah_section').style.display = 'block';
        document.getElementById('jawaban_benar_bs').setAttribute('name', 'jawaban_benar');
    } else if (tipesoal === 'essay') {
        document.getElementById('essay_section').style.display = 'block';
        document.getElementById('jawaban_benar_essay').setAttribute('name', 'jawaban_benar');
    }
}

// Preview image
document.getElementById('gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('image_preview');
    const img = document.getElementById('preview_img');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleAnswerOptions();
});
</script>
@endpush
@endsection
