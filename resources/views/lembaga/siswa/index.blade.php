@extends('layouts.app_sneat_lembaga')

@section('title', 'Data Siswa - ' . $lembaga->nama)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title m-0">Data Siswa</h5>
                    <small class="text-muted">{{ $lembaga->nama }}</small>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-import"></i> Import/Export
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#importModal">
                                <i class="bx bx-upload me-2"></i>Import Data Siswa
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('public.template.siswa', $lembaga->id) }}?format=csv" target="_blank">
                                <i class="bx bx-file me-2"></i>Download Template CSV
                            </a>
                        </li>
                    </ul>
                    <a href="{{ route('lembaga.users.siswa.create', $lembaga->id) }}" class="btn btn-primary ms-2">
                        <i class="bx bx-plus"></i> Tambah Siswa
                    </a>
                </div>
            </div>
            
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                    <i class="bx bx-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mx-4 mt-3" role="alert">
                    <i class="bx bx-error-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if (session('import_errors'))
                <div class="alert alert-warning alert-dismissible fade show mx-4 mt-3" role="alert">
                    <i class="bx bx-error-circle me-2"></i><strong>Ada beberapa error saat import:</strong>
                    <ul class="mt-2 mb-0">
                        @foreach (session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Advanced Table Filters -->
<x-table-filters 
    :filters="$filters" 
    :sorts="$sorts" 
    search-placeholder="Cari nama, NIS, NISN, email..." 
    :show-export="true"
    :export-routes="$exportRoutes"
/>

<div class="row">
    <div class="col-12">
        <div class="card">
            <!-- Table Section -->
                </form>
            </div>

            <!-- Statistics -->
            <div class="card-body border-bottom">
                <div class="row">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-user-pin"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-0">Total Siswa</h6>
                                <small class="text-muted">{{ $siswa->total() }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="bx bx-male"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-0">Laki-laki</h6>
                                <small class="text-muted">{{ $siswa->where('jenis_kelamin', 'L')->count() }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-danger">
                                    <i class="bx bx-female"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-0">Perempuan</h6>
                                <small class="text-muted">{{ $siswa->where('jenis_kelamin', 'P')->count() }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="bx bx-building-house"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-0">Total Kelas</h6>
                                <small class="text-muted">{{ $kelasList->count() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card-body">
                @if($siswa->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS/NISN</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswa as $index => $item)
                                <tr>
                                    <td>{{ $siswa->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                @if($item->foto && Storage::disk('public')->exists($item->foto))
                                                    <img src="{{ asset('storage/' . $item->foto) }}" 
                                                         alt="{{ $item->nama }}" 
                                                         class="rounded-circle"
                                                         style="width: 34px; height: 34px; object-fit: cover;">
                                                @else
                                                    <span class="avatar-initial rounded-circle bg-label-{{ $item->jenis_kelamin == 'L' ? 'primary' : 'danger' }}">
                                                        {{ strtoupper(substr($item->nama ?? 'N', 0, 2)) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="fw-semibold">{{ $item->nama }}</span>
                                                @if($item->email)
                                                    <br><small class="text-muted">{{ $item->email }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="fw-semibold">{{ $item->nis }}</span>
                                            <br><small class="text-muted">NISN: {{ $item->nisn }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->kelasRelation)
                                            <span class="badge bg-label-info">{{ $item->kelasRelation->nama }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-label-{{ $item->jenis_kelamin == 'L' ? 'primary' : 'danger' }}">
                                            {{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-label-{{ $item->status_aktif ? 'success' : 'secondary' }}">
                                            {{ $item->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('lembaga.users.siswa.show', [$lembaga->id, $item->id]) }}">
                                                    <i class="bx bx-show me-1"></i> Detail
                                                </a>
                                                <a class="dropdown-item" href="{{ route('lembaga.users.siswa.edit', [$lembaga->id, $item->id]) }}">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="#" onclick="confirmDelete({{ $item->id }}, '{{ $item->nama }}')">
                                                    <i class="bx bx-trash me-1"></i> Hapus
                                                </a>
                                            </div>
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
                                Menampilkan {{ $siswa->firstItem() }} sampai {{ $siswa->lastItem() }} 
                                dari {{ $siswa->total() }} data
                            </small>
                        </div>
                        <div>
                            {{ $siswa->appends(request()->query())->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bx bx-user-pin display-4 text-muted"></i>
                        <h5 class="mt-3">Belum ada data siswa</h5>
                        <p class="text-muted">Klik tombol "Tambah Siswa" untuk menambahkan data siswa baru.</p>
                        <a href="{{ route('lembaga.users.siswa.create', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus"></i> Tambah Siswa Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">
                    <i class="bx bx-upload me-2"></i>Import Data Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('lembaga.users.siswa.import', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6><i class="bx bx-info-circle me-2"></i>Petunjuk Import:</h6>
                        <ol class="mb-0">
                            <li>Download template CSV terlebih dahulu</li>
                            <li>Isi data siswa sesuai format template</li>
                            <li>Upload file yang sudah diisi</li>
                            <li>Sistem akan membuat akun login otomatis untuk setiap siswa</li>
                            <li>Password default: <strong>password123</strong></li>
                        </ol>
                    </div>
                    
                    <div class="mb-3">
                        <label for="importFile" class="form-label">Pilih File CSV <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="importFile" name="file" accept=".csv,.txt" required>
                        <div class="form-text">
                            Format yang didukung: CSV (.csv). Maksimal 2MB.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-grid">
                            <a href="{{ route('public.template.siswa', $lembaga->id) }}?format=csv" class="btn btn-outline-primary" target="_blank">
                                <i class="bx bx-file me-2"></i>Download Template CSV
                            </a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bx bx-upload me-2"></i>Import Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(id, nama) {
    if (confirm('Apakah Anda yakin ingin menghapus data siswa "' + nama + '"?\n\nTindakan ini tidak dapat dibatalkan.')) {
        const form = document.getElementById('deleteForm');
        form.action = '{{ route("lembaga.users.siswa.destroy", [$lembaga->id, ":id"]) }}'.replace(':id', id);
        form.submit();
    }
}

// Auto dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>
@endpush
@endsection
