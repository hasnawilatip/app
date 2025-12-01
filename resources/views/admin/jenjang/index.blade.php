@extends('layouts.admin')

@section('title', 'Manajemen Jenjang')

@push('styles')
<style>
.jenjang-card {
    transition: all 0.3s ease;
}
.jenjang-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.badge-jenjang {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
.status-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 5px;
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-school me-2"></i>
                Manajemen Jenjang Pendidikan
            </h1>
            <p class="text-muted">Kelola jenjang pendidikan (MI, MTS, MA) dalam sistem</p>
        </div>
        <div>
            <a href="{{ route('admin.jenjang.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                Tambah Jenjang
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Jenjang
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $jenjang->total() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-school fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Jenjang Aktif
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $jenjang->where('is_active', true)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Dengan Jurusan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $jenjang->where('has_jurusan', true)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Dengan UN
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $jenjang->where('has_ujian_nasional', true)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter & Pencarian</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari nama jenjang, kode, atau deskripsi..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                    <a href="{{ route('admin.jenjang.index') }}" class="btn btn-secondary">
                        <i class="fas fa-undo me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Jenjang List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jenjang</h6>
            <div>
                <button class="btn btn-sm btn-outline-primary" onclick="toggleBulkMode()">
                    <i class="fas fa-tasks me-1"></i>Bulk Actions
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($jenjang->count() > 0)
                <!-- Bulk Actions (hidden by default) -->
                <div id="bulkActionsPanel" class="alert alert-info" style="display: none;">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <span id="selectedCount">0</span> jenjang dipilih
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-success" onclick="bulkAction('activate')">
                                    <i class="fas fa-check me-1"></i>Aktifkan
                                </button>
                                <button class="btn btn-sm btn-warning" onclick="bulkAction('deactivate')">
                                    <i class="fas fa-pause me-1"></i>Nonaktifkan
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="bulkAction('delete')">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="jenjangTable">
                        <thead>
                            <tr>
                                <th width="30" class="bulk-checkbox" style="display: none;">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>Kode</th>
                                <th>Nama Jenjang</th>
                                <th>Tingkat</th>
                                <th>Fitur</th>
                                <th>Status</th>
                                <th>Lembaga</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jenjang as $item)
                                <tr>
                                    <td class="bulk-checkbox" style="display: none;">
                                        <input type="checkbox" class="item-checkbox" value="{{ $item->id }}">
                                    </td>
                                    <td>
                                        <span class="badge badge-jenjang bg-primary">{{ $item->kode }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $item->nama }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $item->nama_lengkap }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            Kelas {{ $item->tingkat_awal }}-{{ $item->tingkat_akhir }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($item->has_jurusan)
                                            <span class="badge bg-success me-1">Jurusan</span>
                                        @endif
                                        @if($item->has_ujian_nasional)
                                            <span class="badge bg-warning">UN</span>
                                        @endif
                                        @if(!$item->has_jurusan && !$item->has_ujian_nasional)
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-indicator {{ $item->is_active ? 'bg-success' : 'bg-danger' }}"></span>
                                        <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark">{{ $item->lembaga->count() ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.jenjang.show', $item->id) }}" 
                                               class="btn btn-outline-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.jenjang.edit', $item->id) }}" 
                                               class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.jenjang.toggle-status', $item->id) }}" 
                                                  style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-outline-{{ $item->is_active ? 'secondary' : 'success' }}" 
                                                        title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    <i class="fas fa-{{ $item->is_active ? 'pause' : 'play' }}"></i>
                                                </button>
                                            </form>
                                            @if($item->lembaga->count() == 0)
                                                <form method="POST" action="{{ route('admin.jenjang.destroy', $item->id) }}" 
                                                      style="display: inline;" 
                                                      onsubmit="return confirm('Yakin ingin menghapus jenjang {{ $item->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn btn-outline-danger" disabled title="Tidak dapat dihapus, masih digunakan">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            @endif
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
                        Menampilkan {{ $jenjang->firstItem() ?? 0 }} sampai {{ $jenjang->lastItem() ?? 0 }} 
                        dari {{ $jenjang->total() }} jenjang
                    </div>
                    <div>
                        {{ $jenjang->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-school fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">Belum ada jenjang</h5>
                    <p class="text-muted">Silakan tambahkan jenjang pendidikan terlebih dahulu.</p>
                    <a href="{{ route('admin.jenjang.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Tambah Jenjang Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let bulkModeActive = false;

function toggleBulkMode() {
    bulkModeActive = !bulkModeActive;
    
    const checkboxElements = document.querySelectorAll('.bulk-checkbox');
    const bulkPanel = document.getElementById('bulkActionsPanel');
    
    checkboxElements.forEach(el => {
        el.style.display = bulkModeActive ? 'table-cell' : 'none';
    });
    
    bulkPanel.style.display = bulkModeActive ? 'block' : 'none';
    
    if (!bulkModeActive) {
        // Reset all checkboxes
        document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
        updateSelectedCount();
    }
}

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

// Update selected count
function updateSelectedCount() {
    const selected = document.querySelectorAll('.item-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = selected;
}

// Listen to individual checkbox changes
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('item-checkbox')) {
        updateSelectedCount();
        
        // Update select all checkbox
        const allCheckboxes = document.querySelectorAll('.item-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.item-checkbox:checked');
        document.getElementById('selectAll').checked = allCheckboxes.length === checkedCheckboxes.length;
    }
});

// Bulk actions
function bulkAction(action) {
    const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked')).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        alert('Pilih setidaknya satu jenjang terlebih dahulu.');
        return;
    }
    
    const actionNames = {
        'activate': 'mengaktifkan',
        'deactivate': 'menonaktifkan', 
        'delete': 'menghapus'
    };
    
    if (!confirm(`Yakin ingin ${actionNames[action]} ${selectedIds.length} jenjang yang dipilih?`)) {
        return;
    }
    
    // Send AJAX request
    fetch('{{ route("admin.jenjang.bulk-action") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            action: action,
            ids: selectedIds
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memproses permintaan.');
    });
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips if available
    if (typeof bootstrap !== 'undefined') {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});
</script>
@endpush
