@extends('layouts.admin')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Tambah Mata Pelajaran</h1>
            <p class="text-muted">Tambah mata pelajaran baru untuk sistem</p>
        </div>
        <div>
            <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-8">
            <form action="{{ route('admin.mata-pelajaran.store') }}" method="POST" id="mataPelajaranForm">
                @csrf
                
                <!-- Basic Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle text-primary me-2"></i>Informasi Dasar
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" name="nama" value="{{ old('nama') }}" 
                                           placeholder="Contoh: Matematika" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="kode" class="form-label">Kode <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode') is-invalid @enderror" 
                                           id="kode" name="kode" value="{{ old('kode') }}" 
                                           placeholder="Contoh: MTK" required>
                                    @error('kode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Kode unik untuk mata pelajaran</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kategori') is-invalid @enderror" 
                                            id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="Umum" {{ old('kategori') == 'Umum' ? 'selected' : '' }}>Umum</option>
                                        <option value="Agama" {{ old('kategori') == 'Agama' ? 'selected' : '' }}>Agama</option>
                                        <option value="Peminatan" {{ old('kategori') == 'Peminatan' ? 'selected' : '' }}>Peminatan</option>
                                        <option value="Muatan Lokal" {{ old('kategori') == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                                    </select>
                                    @error('kategori')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="kelompok" class="form-label">Kelompok <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kelompok') is-invalid @enderror" 
                                            id="kelompok" name="kelompok" required>
                                        <option value="">Pilih Kelompok</option>
                                        <option value="A" {{ old('kelompok') == 'A' ? 'selected' : '' }}>Kelompok A (Wajib)</option>
                                        <option value="B" {{ old('kelompok') == 'B' ? 'selected' : '' }}>Kelompok B (Wajib)</option>
                                        <option value="C" {{ old('kelompok') == 'C' ? 'selected' : '' }}>Kelompok C (Peminatan)</option>
                                    </select>
                                    @error('kelompok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_wajib" 
                                                   name="is_wajib" value="1" {{ old('is_wajib', '1') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_wajib">
                                                Mata Pelajaran Wajib
                                            </label>
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_active" 
                                                   name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Status Aktif
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" name="deskripsi" rows="3" 
                                      placeholder="Deskripsi mata pelajaran (opsional)">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Jenjang Configuration -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-layer-group text-primary me-2"></i>Konfigurasi Jenjang
                        </h5>
                        <small class="text-muted">Pilih jenjang dan konfigurasi untuk mata pelajaran ini</small>
                    </div>
                    <div class="card-body">
                        <div id="jenjangContainer">
                            @foreach($jenjangList as $index => $jenjang)
                            <div class="jenjang-item border rounded p-3 mb-3" data-jenjang-id="{{ $jenjang->id }}">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input jenjang-checkbox" type="checkbox" 
                                               id="jenjang_{{ $jenjang->id }}" 
                                               name="jenjang[{{ $index }}][id]" 
                                               value="{{ $jenjang->id }}"
                                               {{ collect(old('jenjang', []))->pluck('id')->contains($jenjang->id) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="jenjang_{{ $jenjang->id }}">
                                            {{ $jenjang->nama_lengkap }} ({{ $jenjang->nama }})
                                        </label>
                                    </div>
                                    <small class="text-muted">Kelas {{ $jenjang->tingkat_awal }} - {{ $jenjang->tingkat_akhir }}</small>
                                </div>

                                <div class="jenjang-config" style="display: {{ collect(old('jenjang', []))->pluck('id')->contains($jenjang->id) ? 'block' : 'none' }};">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label">Tingkat Kelas <span class="text-danger">*</span></label>
                                            <div class="mb-2">
                                                @for($i = $jenjang->tingkat_awal; $i <= $jenjang->tingkat_akhir; $i++)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input tingkat-checkbox" type="checkbox" 
                                                           name="jenjang[{{ $index }}][tingkat_kelas][]" 
                                                           value="{{ $i }}" 
                                                           id="tingkat_{{ $jenjang->id }}_{{ $i }}"
                                                           {{ in_array($i, old("jenjang.{$index}.tingkat_kelas", [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="tingkat_{{ $jenjang->id }}_{{ $i }}">
                                                        Kelas {{ $i }}
                                                    </label>
                                                </div>
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Jam/Minggu</label>
                                            <input type="number" class="form-control" 
                                                   name="jenjang[{{ $index }}][jam_per_minggu]" 
                                                   value="{{ old("jenjang.{$index}.jam_per_minggu", 2) }}" 
                                                   min="1" max="10">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Semester</label>
                                            <select class="form-select" name="jenjang[{{ $index }}][semester]">
                                                <option value="Kedua" {{ old("jenjang.{$index}.semester") == 'Kedua' ? 'selected' : '' }}>Kedua Semester</option>
                                                <option value="Ganjil" {{ old("jenjang.{$index}.semester") == 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                                                <option value="Genap" {{ old("jenjang.{$index}.semester") == 'Genap' ? 'selected' : '' }}>Semester Genap</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="jenjang[{{ $index }}][is_wajib]" value="1"
                                                   id="wajib_{{ $jenjang->id }}"
                                                   {{ old("jenjang.{$index}.is_wajib", '1') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="wajib_{{ $jenjang->id }}">
                                                Wajib di jenjang ini
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Mata Pelajaran
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Help Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Templates -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-magic me-2"></i>Template Cepat
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Klik template untuk mengisi form dengan data umum:</p>
                    
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="fillTemplate('matematika')">
                            <i class="fas fa-calculator me-2"></i>Matematika
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="fillTemplate('agama')">
                            <i class="fas fa-moon me-2"></i>Pendidikan Agama Islam
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="fillTemplate('bahasa_indonesia')">
                            <i class="fas fa-language me-2"></i>Bahasa Indonesia
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="fillTemplate('ipa')">
                            <i class="fas fa-atom me-2"></i>Ilmu Pengetahuan Alam
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="fillTemplate('seni')">
                            <i class="fas fa-palette me-2"></i>Seni Budaya
                        </button>
                    </div>
                </div>
            </div>

            <!-- Help Guide -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-question-circle me-2"></i>Panduan Pengisian
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="mb-3">
                            <strong>Kategori:</strong>
                            <ul class="mt-1 mb-0">
                                <li><strong>Umum:</strong> Mata pelajaran umum seperti Matematika, Bahasa Indonesia</li>
                                <li><strong>Agama:</strong> Mata pelajaran keagamaan</li>
                                <li><strong>Peminatan:</strong> Mata pelajaran pilihan/peminatan</li>
                                <li><strong>Muatan Lokal:</strong> Mata pelajaran khas daerah</li>
                            </ul>
                        </div>
                        
                        <div class="mb-3">
                            <strong>Kelompok:</strong>
                            <ul class="mt-1 mb-0">
                                <li><strong>A:</strong> Kelompok wajib (Agama, Kewarganegaraan, Bahasa)</li>
                                <li><strong>B:</strong> Kelompok wajib (Matematika, IPA, IPS)</li>
                                <li><strong>C:</strong> Kelompok peminatan</li>
                            </ul>
                        </div>

                        <div>
                            <strong>Tips:</strong>
                            <ul class="mt-1 mb-0">
                                <li>Kode mata pelajaran sebaiknya singkat dan unik</li>
                                <li>Pilih jenjang yang sesuai dengan kurikulum</li>
                                <li>Sesuaikan jam per minggu dengan standar kurikulum</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Jenjang checkbox toggle
    $('.jenjang-checkbox').change(function() {
        const config = $(this).closest('.jenjang-item').find('.jenjang-config');
        const tingkatCheckboxes = config.find('.tingkat-checkbox');
        
        if ($(this).is(':checked')) {
            config.show();
            // Check all tingkat by default
            tingkatCheckboxes.prop('checked', true);
        } else {
            config.hide();
            // Clear required fields when unchecked
            tingkatCheckboxes.prop('checked', false);
        }
    });

    // Auto-generate kode from nama
    $('#nama').on('input', function() {
        if ($('#kode').val() === '') {
            const nama = $(this).val();
            const kode = generateKode(nama);
            $('#kode').val(kode);
        }
    });

    // Form validation
    $('#mataPelajaranForm').on('submit', function(e) {
        const selectedJenjang = $('.jenjang-checkbox:checked').length;
        
        if (selectedJenjang === 0) {
            e.preventDefault();
            showAlert('warning', 'Pilih minimal satu jenjang untuk mata pelajaran ini');
            return false;
        }

        // Validate tingkat kelas for each selected jenjang
        let isValid = true;
        $('.jenjang-checkbox:checked').each(function() {
            const jenjangItem = $(this).closest('.jenjang-item');
            const selectedTingkat = jenjangItem.find('.tingkat-checkbox:checked').length;
            
            if (selectedTingkat === 0) {
                isValid = false;
                const jenjangName = $(this).next('label').text();
                showAlert('warning', `Pilih minimal satu tingkat kelas untuk ${jenjangName}`);
                return false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            return false;
        }
    });
});

function generateKode(nama) {
    // Generate simple code from name
    const words = nama.split(' ');
    if (words.length === 1) {
        return words[0].substring(0, 3).toUpperCase();
    } else {
        return words.map(word => word.charAt(0)).join('').toUpperCase();
    }
}

function fillTemplate(type) {
    const templates = {
        matematika: {
            nama: 'Matematika',
            kode: 'MTK',
            kategori: 'Umum',
            kelompok: 'B',
            is_wajib: true,
            deskripsi: 'Mata pelajaran yang mempelajari konsep bilangan, aljabar, geometri, dan statistika'
        },
        agama: {
            nama: 'Pendidikan Agama Islam',
            kode: 'PAI',
            kategori: 'Agama',
            kelompok: 'A',
            is_wajib: true,
            deskripsi: 'Mata pelajaran yang mempelajari ajaran agama Islam'
        },
        bahasa_indonesia: {
            nama: 'Bahasa Indonesia',
            kode: 'BI',
            kategori: 'Umum',
            kelompok: 'A',
            is_wajib: true,
            deskripsi: 'Mata pelajaran yang mempelajari bahasa Indonesia sebagai bahasa nasional'
        },
        ipa: {
            nama: 'Ilmu Pengetahuan Alam',
            kode: 'IPA',
            kategori: 'Umum',
            kelompok: 'B',
            is_wajib: true,
            deskripsi: 'Mata pelajaran yang mempelajari fenomena alam dan lingkungan'
        },
        seni: {
            nama: 'Seni Budaya',
            kode: 'SBK',
            kategori: 'Umum',
            kelompok: 'B',
            is_wajib: false,
            deskripsi: 'Mata pelajaran yang mempelajari seni dan budaya'
        }
    };

    const template = templates[type];
    if (template) {
        $('#nama').val(template.nama);
        $('#kode').val(template.kode);
        $('#kategori').val(template.kategori);
        $('#kelompok').val(template.kelompok);
        $('#is_wajib').prop('checked', template.is_wajib);
        $('#deskripsi').val(template.deskripsi);
        
        showAlert('success', `Template ${template.nama} berhasil diterapkan!`);
    }
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 
                      type === 'warning' ? 'alert-warning' : 'alert-danger';
    
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    $('.container-fluid').prepend(alertHtml);
    
    // Auto remove after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);
}
</script>
@endpush
