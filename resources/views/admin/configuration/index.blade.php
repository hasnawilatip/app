@extends('layouts.admin')

@section('title', 'Manajemen Konfigurasi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1">Manajemen Konfigurasi</h1>
                    <p class="text-muted">Kelola pengaturan sistem dan konfigurasi aplikasi</p>
                </div>
                <div>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-info dropdown-toggle" data-toggle="dropdown">
                            <i class="bi bi-gear"></i> Tools
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#" onclick="clearCache()">
                                <i class="bi bi-trash"></i> Clear Cache
                            </a>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#importModal">
                                <i class="bi bi-upload"></i> Import JSON
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.configuration.export') }}">
                                <i class="bi bi-download"></i> Export JSON
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('admin.configuration.create') }}" class="btn btn-primary ml-2">
                        <i class="bi bi-plus-lg"></i> Tambah Konfigurasi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Konfigurasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-gear-fill text-gray-300" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Global Config</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['global'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-globe text-gray-300" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Lembaga Config</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['lembaga'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-building text-gray-300" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Public Config</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['public'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-eye text-gray-300" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Type Distribution -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Tipe Data</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach(['string', 'integer', 'boolean', 'json', 'array'] as $type)
                            <div class="col-md">
                                <div class="text-center">
                                    <h5 class="font-weight-bold">{{ $stats['by_type'][$type] ?? 0 }}</h5>
                                    <small class="text-muted text-uppercase">{{ ucfirst($type) }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card shadow mb-4">
        <div class="card-header bg-light">
            <h6 class="m-0 font-weight-bold text-primary">Filter & Pencarian</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.configuration.index') }}" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search">Pencarian</label>
                            <input type="text" name="search" id="search" class="form-control" 
                                   placeholder="Key, value, atau deskripsi..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="entity_type">Entity Type</label>
                            <select name="entity_type" id="entity_type" class="form-control">
                                <option value="">Semua Entity</option>
                                <option value="global" {{ request('entity_type') == 'global' ? 'selected' : '' }}>Global</option>
                                <option value="lembaga" {{ request('entity_type') == 'lembaga' ? 'selected' : '' }}>Lembaga</option>
                                <option value="user" {{ request('entity_type') == 'user' ? 'selected' : '' }}>User</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="data_type">Data Type</label>
                            <select name="data_type" id="data_type" class="form-control">
                                <option value="">Semua Tipe</option>
                                <option value="string" {{ request('data_type') == 'string' ? 'selected' : '' }}>String</option>
                                <option value="integer" {{ request('data_type') == 'integer' ? 'selected' : '' }}>Integer</option>
                                <option value="boolean" {{ request('data_type') == 'boolean' ? 'selected' : '' }}>Boolean</option>
                                <option value="json" {{ request('data_type') == 'json' ? 'selected' : '' }}>JSON</option>
                                <option value="array" {{ request('data_type') == 'array' ? 'selected' : '' }}>Array</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="is_public">Visibility</label>
                            <select name="is_public" id="is_public" class="form-control">
                                <option value="">Semua</option>
                                <option value="true" {{ request('is_public') == 'true' ? 'selected' : '' }}>Public</option>
                                <option value="false" {{ request('is_public') == 'false' ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="bi bi-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <a href="{{ route('admin.configuration.index') }}" class="btn btn-outline-secondary btn-block" title="Reset">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Konfigurasi</h6>
            <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="bulkActionDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" disabled>
                    Aksi Massal
                </button>
                <div class="dropdown-menu" aria-labelledby="bulkActionDropdown">
                    <a class="dropdown-item" href="#" onclick="bulkAction('public')">
                        <i class="bi bi-eye text-success"></i> Jadikan Public
                    </a>
                    <a class="dropdown-item" href="#" onclick="bulkAction('private')">
                        <i class="bi bi-eye-slash text-warning"></i> Jadikan Private
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="#" onclick="bulkAction('delete')">
                        <i class="bi bi-trash"></i> Hapus
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($configurations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="40">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="selectAll">
                                        <label class="custom-control-label" for="selectAll"></label>
                                    </div>
                                </th>
                                <th>Key Name</th>
                                <th>Value</th>
                                <th>Entity</th>
                                <th>Data Type</th>
                                <th>Visibility</th>
                                <th>Description</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($configurations as $config)
                                <tr>
                                    <td>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input select-item" 
                                                   id="select{{ $config->id }}" value="{{ $config->id }}">
                                            <label class="custom-control-label" for="select{{ $config->id }}"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $config->key_name }}</strong>
                                        @if($config->entity_id)
                                            <br><small class="text-muted">ID: {{ $config->entity_id }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="config-value" data-toggle="tooltip" title="{{ $config->value }}">
                                            @if($config->data_type === 'boolean')
                                                <span class="badge badge-{{ $config->value == '1' ? 'success' : 'secondary' }}">
                                                    {{ $config->value == '1' ? 'True' : 'False' }}
                                                </span>
                                            @elseif(in_array($config->data_type, ['json', 'array']))
                                                <code>{{ Str::limit($config->value, 30) }}</code>
                                            @else
                                                {{ Str::limit($config->value, 50) }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $config->entity_type === 'global' ? 'primary' : ($config->entity_type === 'lembaga' ? 'info' : 'warning') }}">
                                            {{ ucfirst($config->entity_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-outline-secondary">{{ $config->data_type }}</span>
                                    </td>
                                    <td>
                                        @if($config->is_public)
                                            <i class="bi bi-eye text-success" title="Public"></i>
                                        @else
                                            <i class="bi bi-eye-slash text-muted" title="Private"></i>
                                        @endif
                                    </td>
                                    <td>
                                        @if($config->description)
                                            <small class="text-muted">{{ Str::limit($config->description, 30) }}</small>
                                        @else
                                            <small class="text-muted font-italic">No description</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Actions">
                                            <a href="{{ route('admin.configuration.show', $config) }}" 
                                               class="btn btn-outline-info btn-sm" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.configuration.edit', $config) }}" 
                                               class="btn btn-outline-warning btn-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteConfiguration({{ $config->id }}, '{{ $config->key_name }}')" 
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Menampilkan {{ $configurations->firstItem() ?? 0 }} sampai {{ $configurations->lastItem() ?? 0 }} 
                            dari {{ $configurations->total() }} konfigurasi
                        </small>
                    </div>
                    <div>
                        {{ $configurations->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-gear" style="font-size: 3rem; color: #dee2e6;"></i>
                    <h5 class="mt-3 text-muted">Tidak ada konfigurasi</h5>
                    <p class="text-muted">Belum ada konfigurasi yang terdaftar.</p>
                    <a href="{{ route('admin.configuration.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Konfigurasi Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.configuration.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Konfigurasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="import_file">File JSON</label>
                        <input type="file" name="file" id="import_file" class="form-control-file" accept=".json" required>
                        <small class="form-text text-muted">
                            Upload file JSON dengan format yang valid. Maksimal 2MB.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus konfigurasi <strong id="deleteItemName"></strong>?</p>
                <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan dan akan menghapus cache terkait.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.badge-outline-secondary {
    color: #6c757d;
    border: 1px solid #6c757d;
    background-color: transparent;
}
.config-value {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Select All functionality
    $('#selectAll').change(function() {
        $('.select-item').prop('checked', this.checked);
        toggleBulkActionButton();
    });

    $('.select-item').change(function() {
        toggleBulkActionButton();
        
        // Update select all checkbox
        var totalItems = $('.select-item').length;
        var checkedItems = $('.select-item:checked').length;
        $('#selectAll').prop('checked', totalItems === checkedItems);
    });
});

function toggleBulkActionButton() {
    var checkedItems = $('.select-item:checked').length;
    $('#bulkActionDropdown').prop('disabled', checkedItems === 0);
}

function bulkAction(action) {
    var selectedIds = $('.select-item:checked').map(function() {
        return this.value;
    }).get();

    if (selectedIds.length === 0) {
        showAlert('warning', 'Pilih konfigurasi terlebih dahulu');
        return;
    }

    var actionText = {
        'public': 'menjadikan public',
        'private': 'menjadikan private',
        'delete': 'menghapus'
    };

    if (confirm(`Apakah Anda yakin ingin ${actionText[action]} ${selectedIds.length} konfigurasi yang dipilih?`)) {
        $.ajax({
            url: '{{ route("admin.configuration.bulk-action") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                action: action,
                ids: selectedIds
            },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Gagal melakukan aksi massal');
            }
        });
    }
}

function deleteConfiguration(id, keyName) {
    $('#deleteItemName').text(keyName);
    $('#deleteForm').attr('action', `/admin/configuration/${id}`);
    $('#deleteModal').modal('show');
}

function clearCache() {
    if (confirm('Apakah Anda yakin ingin membersihkan cache konfigurasi? Ini akan memperlambat akses konfigurasi sementara.')) {
        $.ajax({
            url: '{{ route("admin.configuration.clear-cache") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Gagal membersihkan cache');
            }
        });
    }
}

function showAlert(type, message) {
    // Implementation depends on your alert system
    // You can use SweetAlert2, Bootstrap toast, or custom implementation
    alert(message); // Simple fallback
}
</script>
@endpush
