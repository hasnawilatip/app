@extends('layouts.admin')

@section('title', 'Tambah Konfigurasi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1">Tambah Konfigurasi</h1>
                    <p class="text-muted">Buat konfigurasi baru untuk pengaturan sistem</p>
                </div>
                <div>
                    <a href="{{ route('admin.configuration.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Templates -->
    <div class="card shadow mb-4">
        <div class="card-header bg-light">
            <h6 class="m-0 font-weight-bold text-primary">Template Konfigurasi</h6>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Pilih template untuk mengisi form dengan cepat:</p>
            <div class="row">
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-primary btn-block" onclick="fillTemplate('app_name')">
                        <i class="bi bi-app"></i> App Name
                    </button>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-success btn-block" onclick="fillTemplate('timezone')">
                        <i class="bi bi-clock"></i> Timezone
                    </button>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-info btn-block" onclick="fillTemplate('language')">
                        <i class="bi bi-translate"></i> Language
                    </button>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-warning btn-block" onclick="fillTemplate('maintenance')">
                        <i class="bi bi-tools"></i> Maintenance Mode
                    </button>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-secondary btn-block" onclick="fillTemplate('max_upload')">
                        <i class="bi bi-upload"></i> Max Upload Size
                    </button>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-dark btn-block" onclick="fillTemplate('pagination')">
                        <i class="bi bi-list"></i> Pagination Size
                    </button>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-danger btn-block" onclick="fillTemplate('email_settings')">
                        <i class="bi bi-envelope"></i> Email Settings
                    </button>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-primary btn-block" onclick="fillTemplate('academic_year')">
                        <i class="bi bi-calendar"></i> Academic Year
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form -->
    <form action="{{ route('admin.configuration.store') }}" method="POST" id="configurationForm">
        @csrf
        
        <!-- Basic Information -->
        <div class="card shadow mb-4">
            <div class="card-header bg-light">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Dasar</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="key_name" class="font-weight-bold">Key Name <span class="text-danger">*</span></label>
                            <input type="text" name="key_name" id="key_name" class="form-control @error('key_name') is-invalid @enderror" 
                                   placeholder="Contoh: app_name, timezone, max_upload_size" 
                                   value="{{ old('key_name') }}" required>
                            @error('key_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Gunakan format snake_case untuk key name</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="data_type" class="font-weight-bold">Data Type <span class="text-danger">*</span></label>
                            <select name="data_type" id="data_type" class="form-control @error('data_type') is-invalid @enderror" required>
                                <option value="">Pilih Tipe Data</option>
                                <option value="string" {{ old('data_type') == 'string' ? 'selected' : '' }}>String (Text)</option>
                                <option value="integer" {{ old('data_type') == 'integer' ? 'selected' : '' }}>Integer (Number)</option>
                                <option value="boolean" {{ old('data_type') == 'boolean' ? 'selected' : '' }}>Boolean (True/False)</option>
                                <option value="json" {{ old('data_type') == 'json' ? 'selected' : '' }}>JSON (Object)</option>
                                <option value="array" {{ old('data_type') == 'array' ? 'selected' : '' }}>Array (List)</option>
                            </select>
                            @error('data_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="value" class="font-weight-bold">Value <span class="text-danger">*</span></label>
                    <div id="value-container">
                        <!-- String/Integer input -->
                        <input type="text" name="value" id="value_text" class="form-control value-input @error('value') is-invalid @enderror" 
                               placeholder="Masukkan nilai konfigurasi..." 
                               value="{{ old('value') }}" style="display: none;">
                        
                        <!-- Boolean select -->
                        <select name="value" id="value_boolean" class="form-control value-input @error('value') is-invalid @enderror" style="display: none;">
                            <option value="1" {{ old('value') == '1' ? 'selected' : '' }}>True</option>
                            <option value="0" {{ old('value') == '0' ? 'selected' : '' }}>False</option>
                        </select>
                        
                        <!-- JSON/Array textarea -->
                        <textarea name="value" id="value_json" rows="5" class="form-control value-input @error('value') is-invalid @enderror" 
                                  placeholder='{"key": "value"} atau ["item1", "item2"]' 
                                  style="display: none;">{{ old('value') }}</textarea>
                    </div>
                    @error('value')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted" id="value-help">Masukkan nilai sesuai dengan tipe data yang dipilih</small>
                </div>

                <div class="form-group">
                    <label for="description" class="font-weight-bold">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                              placeholder="Deskripsi tentang konfigurasi ini...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Entity & Scope Configuration -->
        <div class="card shadow mb-4">
            <div class="card-header bg-light">
                <h6 class="m-0 font-weight-bold text-primary">Scope & Entity Configuration</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="entity_type" class="font-weight-bold">Entity Type <span class="text-danger">*</span></label>
                            <select name="entity_type" id="entity_type" class="form-control @error('entity_type') is-invalid @enderror" required>
                                <option value="global" {{ old('entity_type', 'global') == 'global' ? 'selected' : '' }}>Global (Semua Sistem)</option>
                                <option value="lembaga" {{ old('entity_type') == 'lembaga' ? 'selected' : '' }}>Lembaga (Per Lembaga)</option>
                                <option value="user" {{ old('entity_type') == 'user' ? 'selected' : '' }}>User (Per User)</option>
                            </select>
                            @error('entity_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="entity_id" class="font-weight-bold">Entity ID</label>
                            <input type="number" name="entity_id" id="entity_id" class="form-control @error('entity_id') is-invalid @enderror" 
                                   placeholder="Kosongkan untuk entity global" 
                                   value="{{ old('entity_id') }}" disabled>
                            @error('entity_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted" id="entity-help">ID entity akan otomatis disabled untuk global config</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="hidden" name="is_public" value="0">
                                <input type="checkbox" name="is_public" id="is_public" value="1" 
                                       class="custom-control-input" {{ old('is_public') ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="is_public">
                                    Public Configuration
                                    <br><small class="text-muted font-weight-normal">Dapat diakses dari frontend/API publik</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i>
                            <strong>Entity Type Guide:</strong><br>
                            <small>
                                • <strong>Global:</strong> Berlaku untuk seluruh sistem<br>
                                • <strong>Lembaga:</strong> Spesifik untuk lembaga tertentu<br>
                                • <strong>User:</strong> Pengaturan personal user
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="bi bi-check-lg"></i> Simpan Konfigurasi
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                            <i class="bi bi-arrow-clockwise"></i> Reset Form
                        </button>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="{{ route('admin.configuration.index') }}" class="btn btn-outline-danger">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize form state
    updateValueInput();
    updateEntityIdState();
    
    // Data type change handler
    $('#data_type').change(function() {
        updateValueInput();
    });
    
    // Entity type change handler
    $('#entity_type').change(function() {
        updateEntityIdState();
    });

    // Form validation
    $('#configurationForm').submit(function(e) {
        if (!validateForm()) {
            e.preventDefault();
        }
    });
});

function updateValueInput() {
    var dataType = $('#data_type').val();
    var currentValue = getCurrentValue();
    
    // Hide all value inputs
    $('.value-input').hide().prop('disabled', true);
    
    // Show appropriate input based on data type
    switch(dataType) {
        case 'string':
            $('#value_text').show().prop('disabled', false);
            $('#value_text').attr('type', 'text');
            $('#value_text').attr('placeholder', 'Masukkan text...');
            $('#value-help').text('Masukkan nilai text');
            break;
            
        case 'integer':
            $('#value_text').show().prop('disabled', false);
            $('#value_text').attr('type', 'number');
            $('#value_text').attr('placeholder', 'Masukkan angka...');
            $('#value-help').text('Masukkan nilai angka');
            break;
            
        case 'boolean':
            $('#value_boolean').show().prop('disabled', false);
            $('#value-help').text('Pilih True atau False');
            break;
            
        case 'json':
            $('#value_json').show().prop('disabled', false);
            $('#value_json').attr('placeholder', '{"key": "value", "key2": "value2"}');
            $('#value-help').text('Masukkan format JSON yang valid');
            break;
            
        case 'array':
            $('#value_json').show().prop('disabled', false);
            $('#value_json').attr('placeholder', '["item1", "item2", "item3"]');
            $('#value-help').text('Masukkan format array JSON yang valid');
            break;
            
        default:
            $('#value_text').show().prop('disabled', false);
            $('#value_text').attr('type', 'text');
            $('#value-help').text('Masukkan nilai sesuai dengan tipe data');
    }
    
    // Set current value to visible input
    setCurrentValue(currentValue);
}

function updateEntityIdState() {
    var entityType = $('#entity_type').val();
    var entityIdInput = $('#entity_id');
    
    if (entityType === 'global') {
        entityIdInput.prop('disabled', true).val('');
        $('#entity-help').text('ID entity tidak diperlukan untuk global config');
    } else {
        entityIdInput.prop('disabled', false);
        $('#entity-help').text(`Masukkan ID ${entityType} yang spesifik (opsional untuk default)`);
    }
}

function getCurrentValue() {
    // Get value from currently visible input
    var visibleInput = $('.value-input:visible');
    return visibleInput.length > 0 ? visibleInput.val() : '';
}

function setCurrentValue(value) {
    // Set value to currently visible input
    var visibleInput = $('.value-input:visible');
    if (visibleInput.length > 0) {
        visibleInput.val(value);
    }
}

function validateForm() {
    var errors = [];
    var dataType = $('#data_type').val();
    var value = getCurrentValue();
    
    // Validate JSON/Array format
    if ((dataType === 'json' || dataType === 'array') && value) {
        try {
            var parsed = JSON.parse(value);
            if (dataType === 'array' && !Array.isArray(parsed)) {
                errors.push('Nilai harus berupa array untuk tipe data array');
            }
        } catch (e) {
            errors.push('Format JSON tidak valid');
        }
    }
    
    // Validate integer
    if (dataType === 'integer' && value && isNaN(parseInt(value))) {
        errors.push('Nilai harus berupa angka untuk tipe data integer');
    }
    
    if (errors.length > 0) {
        alert('Error:\n' + errors.join('\n'));
        return false;
    }
    
    return true;
}

function resetForm() {
    if (confirm('Apakah Anda yakin ingin mereset form? Semua data yang diisi akan hilang.')) {
        document.getElementById('configurationForm').reset();
        updateValueInput();
        updateEntityIdState();
    }
}

// Template functions
function fillTemplate(type) {
    var templates = {
        'app_name': {
            key_name: 'app_name',
            value: 'Sistem Manajemen Madrasah',
            data_type: 'string',
            entity_type: 'global',
            description: 'Nama aplikasi yang ditampilkan di header dan title'
        },
        'timezone': {
            key_name: 'timezone',
            value: 'Asia/Jakarta',
            data_type: 'string',
            entity_type: 'global',
            description: 'Timezone default untuk sistem'
        },
        'language': {
            key_name: 'default_language',
            value: 'id',
            data_type: 'string',
            entity_type: 'global',
            description: 'Bahasa default untuk interface'
        },
        'maintenance': {
            key_name: 'maintenance_mode',
            value: '0',
            data_type: 'boolean',
            entity_type: 'global',
            description: 'Mode maintenance untuk sistem'
        },
        'max_upload': {
            key_name: 'max_upload_size',
            value: '10',
            data_type: 'integer',
            entity_type: 'global',
            description: 'Maksimal ukuran upload file dalam MB'
        },
        'pagination': {
            key_name: 'pagination_size',
            value: '15',
            data_type: 'integer',
            entity_type: 'global',
            description: 'Jumlah item per halaman untuk pagination'
        },
        'email_settings': {
            key_name: 'email_settings',
            value: '{"smtp_host": "smtp.gmail.com", "smtp_port": 587, "encryption": "tls"}',
            data_type: 'json',
            entity_type: 'global',
            description: 'Pengaturan email SMTP'
        },
        'academic_year': {
            key_name: 'current_academic_year',
            value: '2024/2025',
            data_type: 'string',
            entity_type: 'lembaga',
            description: 'Tahun akademik yang sedang berjalan'
        }
    };
    
    var template = templates[type];
    if (template) {
        $('#key_name').val(template.key_name);
        $('#data_type').val(template.data_type).trigger('change');
        $('#entity_type').val(template.entity_type).trigger('change');
        $('#description').val(template.description);
        
        // Set value after data type is updated
        setTimeout(() => {
            setCurrentValue(template.value);
        }, 100);
    }
}
</script>
@endpush
