@extends('layouts.admin')

@section('title', 'Manajemen Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Manajemen Mata Pelajaran</h1>
            <p class="text-muted">Kelola mata pelajaran untuk semua jenjang pendidikan</p>
        </div>
        <div>
            <a href="{{ route('admin.mata-pelajaran.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Mata Pelajaran
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-book text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Total Mata Pelajaran</h6>
                            <h4 class="mb-0">{{ $stats['total'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Aktif</h6>
                            <h4 class="mb-0">{{ $stats['active'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-star text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Mata Pelajaran Wajib</h6>
                            <h4 class="mb-0">{{ $stats['wajib'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-layer-group text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title mb-0">Kategori</h6>
                            <h4 class="mb-0">{{ count($stats['by_kategori']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <!-- Search and Filters -->
            <form method="GET" action="{{ route('admin.mata-pelajaran.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Pencarian</label>
                    <input type="text" class="form-control" name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Cari nama, kode, atau deskripsi...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="kategori">
                        <option value="">Semua Kategori</option>
                        <option value="Umum" {{ request('kategori') == 'Umum' ? 'selected' : '' }}>Umum</option>
                        <option value="Agama" {{ request('kategori') == 'Agama' ? 'selected' : '' }}>Agama</option>
                        <option value="Peminatan" {{ request('kategori') == 'Peminatan' ? 'selected' : '' }}>Peminatan</option>
                        <option value="Muatan Lokal" {{ request('kategori') == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Kelompok</label>
                    <select class="form-select" name="kelompok">
                        <option value="">Semua Kelompok</option>
                        <option value="A" {{ request('kelompok') == 'A' ? 'selected' : '' }}>Kelompok A</option>
                        <option value="B" {{ request('kelompok') == 'B' ? 'selected' : '' }}>Kelompok B</option>
                        <option value="C" {{ request('kelompok') == 'C' ? 'selected' : '' }}>Kelompok C</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jenjang</label>
                    <select class="form-select" name="jenjang_id">
                        <option value="">Semua Jenjang</option>
                        @foreach($jenjangList as $jenjang)
                            <option value="{{ $jenjang->id }}" {{ request('jenjang_id') == $jenjang->id ? 'selected' : '' }}>
                                {{ $jenjang->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <!-- Bulk Actions -->
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <div class="d-flex align-items-center">
                    <input type="checkbox" class="form-check-input me-2" id="selectAll">
                    <label class="form-check-label me-3" for="selectAll">Pilih Semua</label>
                    
                    <div class="btn-group" id="bulkActions" style="display: none;">
                        <button type="button" class="btn btn-sm btn-success" onclick="bulkAction('activate')">
                            <i class="fas fa-check"></i> Aktifkan
                        </button>
                        <button type="button" class="btn btn-sm btn-warning" onclick="bulkAction('deactivate')">
                            <i class="fas fa-pause"></i> Nonaktifkan
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="bulkAction('delete')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
                
                <div class="text-muted">
                    Menampilkan {{ $mataPelajaran->firstItem() ?? 0 }} - {{ $mataPelajaran->lastItem() ?? 0 }} 
                    dari {{ $mataPelajaran->total() }} mata pelajaran
                </div>
            </div>

            <!-- Data Table -->
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">
                                <input type="checkbox" class="form-check-input" id="selectAllTable">
                            </th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'nama', 'sort_dir' => request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" 
                                   class="text-decoration-none text-dark">
                                    Mata Pelajaran
                                    @if(request('sort_by') == 'nama')
                                        <i class="fas fa-sort-{{ request('sort_dir') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th>Kelompok</th>
                            <th>Jenjang</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mataPelajaran as $mp)
                        <tr>
                            <td>
                                <input type="checkbox" class="form-check-input item-checkbox" value="{{ $mp->id }}">
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $mp->nama }}</strong>
                                    @if($mp->is_wajib)
                                        <span class="badge bg-warning text-dark ms-1">Wajib</span>
                                    @endif
                                </div>
                                @if($mp->deskripsi)
                                    <small class="text-muted">{{ Str::limit($mp->deskripsi, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                <code class="bg-light p-1 rounded">{{ $mp->kode }}</code>
                            </td>
                            <td>
                                <span class="badge bg-{{ $mp->kategori == 'Agama' ? 'success' : ($mp->kategori == 'Peminatan' ? 'info' : 'secondary') }}">
                                    {{ $mp->kategori }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-dark">Kelompok {{ $mp->kelompok }}</span>
                            </td>
                            <td>
                                @foreach($mp->jenjang as $jenjang)
                                    <span class="badge bg-primary me-1">{{ $jenjang->nama }}</span>
                                @endforeach
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input status-toggle" type="checkbox" 
                                           id="status_{{ $mp->id }}" 
                                           data-id="{{ $mp->id }}"
                                           {{ $mp->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_{{ $mp->id }}">
                                        {{ $mp->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </label>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.mata-pelajaran.show', $mp) }}" 
                                       class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.mata-pelajaran.edit', $mp) }}" 
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmDelete({{ $mp->id }})" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-book fa-3x mb-3"></i>
                                    <h5>Belum ada mata pelajaran</h5>
                                    <p>Silakan tambah mata pelajaran baru untuk memulai.</p>
                                    <a href="{{ route('admin.mata-pelajaran.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Tambah Mata Pelajaran
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($mataPelajaran->hasPages())
            <div class="d-flex justify-content-center p-3">
                {{ $mataPelajaran->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus mata pelajaran ini?</p>
                <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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

@push('scripts')
<script>
$(document).ready(function() {
    // Select all functionality
    $('#selectAll, #selectAllTable').change(function() {
        const isChecked = $(this).is(':checked');
        $('.item-checkbox').prop('checked', isChecked);
        toggleBulkActions();
    });

    $('.item-checkbox').change(function() {
        toggleBulkActions();
        updateSelectAllState();
    });

    // Status toggle
    $('.status-toggle').change(function() {
        const id = $(this).data('id');
        const isActive = $(this).is(':checked');
        
        $.ajax({
            url: `/admin/mata-pelajaran/${id}/toggle-status`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    // Update label
                    const label = $(`.status-toggle[data-id="${id}"]`).next('label');
                    label.text(response.status ? 'Aktif' : 'Nonaktif');
                } else {
                    showAlert('error', response.message);
                    // Revert toggle
                    $(`.status-toggle[data-id="${id}"]`).prop('checked', !isActive);
                }
            },
            error: function() {
                showAlert('error', 'Terjadi kesalahan saat mengubah status');
                $(`.status-toggle[data-id="${id}"]`).prop('checked', !isActive);
            }
        });
    });
});

function toggleBulkActions() {
    const checkedItems = $('.item-checkbox:checked').length;
    if (checkedItems > 0) {
        $('#bulkActions').show();
    } else {
        $('#bulkActions').hide();
    }
}

function updateSelectAllState() {
    const totalItems = $('.item-checkbox').length;
    const checkedItems = $('.item-checkbox:checked').length;
    
    if (checkedItems === 0) {
        $('#selectAll, #selectAllTable').prop('indeterminate', false).prop('checked', false);
    } else if (checkedItems === totalItems) {
        $('#selectAll, #selectAllTable').prop('indeterminate', false).prop('checked', true);
    } else {
        $('#selectAll, #selectAllTable').prop('indeterminate', true).prop('checked', false);
    }
}

function bulkAction(action) {
    const selectedIds = $('.item-checkbox:checked').map(function() {
        return $(this).val();
    }).get();

    if (selectedIds.length === 0) {
        showAlert('warning', 'Pilih minimal satu mata pelajaran');
        return;
    }

    const actionText = {
        'activate': 'mengaktifkan',
        'deactivate': 'menonaktifkan', 
        'delete': 'menghapus'
    };

    if (confirm(`Apakah Anda yakin ingin ${actionText[action]} ${selectedIds.length} mata pelajaran yang dipilih?`)) {
        $.ajax({
            url: '{{ route("admin.mata-pelajaran.bulk-action") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                action: action,
                ids: selectedIds
            },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    location.reload();
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Terjadi kesalahan saat memproses bulk action');
            }
        });
    }
}

function confirmDelete(id) {
    $('#deleteForm').attr('action', `/admin/mata-pelajaran/${id}`);
    $('#deleteModal').modal('show');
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
