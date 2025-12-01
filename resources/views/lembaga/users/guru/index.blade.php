@extends('layouts.app_sneat_lembaga')

@section('title', 'Data Guru')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-user-check me-2"></i>
                        Manajemen Data Guru
                    </h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="bx bx-import me-1"></i>Import Excel
                        </button>
                        <a href="{{ route('lembaga.users.guru.create', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i>Tambah Guru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('import_errors'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <h6><i class="bx bx-error me-1"></i>Error Import Data:</h6>
            <ul class="mb-0">
                @foreach(session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Total Guru</h6>
                            <h4 class="text-white mb-0">{{ $guruStats['total_guru'] }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-primary rounded">
                                <i class="bx bx-user"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Guru Aktif</h6>
                            <h4 class="text-white mb-0">{{ $guruStats['guru_aktif'] }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-success rounded">
                                <i class="bx bx-check-circle"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Dengan NIP</h6>
                            <h4 class="text-white mb-0">{{ $guruStats['dengan_nip'] }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-info rounded">
                                <i class="bx bx-id-card"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white mb-1">Mata Pelajaran</h6>
                            <h4 class="text-white mb-0">{{ $guruStats['mata_pelajaran'] }}</h4>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial bg-white text-warning rounded">
                                <i class="bx bx-book"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Daftar Guru</h6>
                    <div class="d-flex gap-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-filter me-1"></i>Filter
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Semua</a></li>
                                <li><a class="dropdown-item" href="#">Aktif</a></li>
                                <li><a class="dropdown-item" href="#">Non-Aktif</a></li>
                            </ul>
                        </div>
                        <button class="btn btn-outline-success" onclick="exportData()">
                            <i class="bx bx-export me-1"></i>Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($guru->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Email</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Telepon</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($guru as $index => $g)
                                <tr>
                                    <td>{{ $guru->firstItem() + $index }}</td>
                                    <td>
                                        <div class="avatar avatar-sm">
                                            @if($g->photo)
                                                <img src="{{ asset('storage/' . $g->photo) }}" alt="Photo" class="rounded-circle">
                                            @else
                                                <span class="avatar-initial bg-label-primary rounded-circle">
                                                    {{ strtoupper(substr($g->name ?? 'N', 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $g->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $g->created_at->format('d M Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($g->guruProfile && $g->guruProfile->nip)
                                            <span class="badge bg-label-info">{{ $g->guruProfile->nip }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $g->email }}</td>
                                    <td>
                                        @if($g->guruProfile && $g->guruProfile->jadwalPelajarans->count() > 0)
                                            @php
                                                $mataPelajarans = $g->guruProfile->jadwalPelajarans->pluck('mataPelajaran.nama')->unique();
                                            @endphp
                                            @foreach($mataPelajarans as $mapel)
                                                <span class="badge bg-label-primary me-1 mb-1">{{ $mapel }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $g->guruProfile->phone ?? $g->phone ?? '-' }}</td>
                                    <td>
                                        @if(($g->guruProfile && $g->guruProfile->status) || (!$g->guruProfile && ($g->status ?? true)))
                                            <span class="badge bg-label-success">Aktif</span>
                                        @else
                                            <span class="badge bg-label-secondary">Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('lembaga.users.guru.show', [$lembaga->id, $g->id]) }}">
                                                    <i class="bx bx-show me-1"></i>Detail
                                                </a>
                                                <a class="dropdown-item" href="{{ route('lembaga.users.guru.edit', [$lembaga->id, $g->id]) }}">
                                                    <i class="bx bx-edit me-1"></i>Edit
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item text-danger" href="#" onclick="confirmDelete({{ $g->id }})">
                                                    <i class="bx bx-trash me-1"></i>Hapus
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
                                Menampilkan {{ $guru->firstItem() }} - {{ $guru->lastItem() }} dari {{ $guru->total() }} data
                            </small>
                        </div>
                        <div>
                            {{ $guru->links() }}
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <div class="d-flex flex-column align-items-center">
                            <i class="bx bx-user fs-1 text-muted mb-2"></i>
                            <h6 class="text-muted">Belum ada data guru</h6>
                            <p class="text-muted mb-3">Mulai dengan menambahkan data guru pertama</p>
                            <a href="{{ route('lembaga.users.guru.create', $lembaga->id) }}" class="btn btn-primary">
                                <i class="bx bx-plus me-1"></i>Tambah Guru
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h6 class="text-primary">
                        <i class="bx bx-info-circle me-1"></i>
                        Manajemen Guru
                    </h6>
                    <p class="text-muted small mb-0">
                        Kelola data guru dengan sistem yang terintegrasi untuk 
                        administrasi dan akademik yang lebih efisien.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h6 class="text-success">
                        <i class="bx bx-check-circle me-1"></i>
                        Fitur Tersedia
                    </h6>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li>• Profil lengkap guru</li>
                        <li>• Manajemen mata pelajaran</li>
                        <li>• Import data Excel</li>
                        <li>• Laporan guru</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-body">
                    <h6 class="text-info">
                        <i class="bx bx-bulb me-1"></i>
                        Tips
                    </h6>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li>• Lengkapi data NIP</li>
                        <li>• Assign mata pelajaran</li>
                        <li>• Update foto profil</li>
                        <li>• Verifikasi kontak</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Data Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('lembaga.users.guru.import', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">File Excel/CSV</label>
                        <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Format: .xlsx, .xls, atau .csv (maksimal 2MB)</div>
                    </div>
                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Template kolom:</strong><br>
                                <small>nama, email, password, nip, mata_pelajaran, phone, jenis_kelamin, tanggal_lahir, alamat</small>
                            </div>
                            <a href="{{ route('lembaga.users.guru.template', $lembaga->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bx bx-download me-1"></i>Download Template
                            </a>
                        </div>
                    </div>
                    <div class="alert alert-warning">
                        <small>
                            <strong>Catatan:</strong>
                            <ul class="mb-0 mt-1">
                                <li>Pastikan format email unik dan belum terdaftar</li>
                                <li>Password default jika kosong: password123</li>
                                <li>Format tanggal lahir: YYYY-MM-DD (contoh: 1980-01-15)</li>
                                <li>Jenis kelamin: L atau P</li>
                            </ul>
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bx bx-import me-1"></i>Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-sm {
        width: 32px;
        height: 32px;
    }
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-2px);
    }
    .avatar-initial {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data guru ini?')) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('lembaga.users.guru.index', $lembaga->id) }}/${id}`;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = '{{ csrf_token() }}';
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function exportData() {
    window.location.href = '{{ route("lembaga.users.guru.index", $lembaga->id) }}?export=excel';
}
</script>
@endpush
