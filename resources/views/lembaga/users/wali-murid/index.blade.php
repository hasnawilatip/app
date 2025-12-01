@extends('layouts.app_sneat_lembaga')

@section('title', 'Wali Murid')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
        </span>
        Wali Murid
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data Wali Murid</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="bx bx-import me-1"></i>Import Excel
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-plus me-1"></i> Aksi
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('lembaga.users.wali-murid.create', $lembaga->id) }}">
                                    <i class="bx bx-plus me-1"></i> Tambah Wali Murid
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Alert Messages akan ditampilkan via SweetAlert di pojok -->

                    <!-- Filter -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Cari Wali Murid</label>
                            <input type="text" name="search" class="form-control" placeholder="Nama wali murid..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary d-block">
                                <i class="bx bx-search me-1"></i> Cari
                            </button>
                        </div>
                    </form>

                    @if($waliMurid->count() > 0)
                        <!-- Stats Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4 class="card-title text-white">{{ number_format($waliMurid->count()) }}</h4>
                                                <p class="card-text">Total Wali Murid</p>
                                            </div>
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-user fs-2"></i>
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
                                                <h4 class="card-title text-white">{{ number_format($waliMurid->where('status', 1)->count()) }}</h4>
                                                <p class="card-text">Aktif</p>
                                            </div>
                                            <div class="avatar flex-shrink-0">
                                                <i class="bx bx-check-circle fs-2"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Wali Murid</th>
                                        <th>Siswa</th>
                                        <th>Kontak</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($waliMurid as $index => $item)
                                        <tr>
                                            <td>{{ $waliMurid->firstItem() + $index }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-3">
                                                        <span class="avatar-initial rounded-circle bg-label-primary">
                                                            {{ strtoupper(substr($item->nama ?? 'N', 0, 2)) }}
                                                        </span>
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
                                                @if($item->siswa->isNotEmpty())
                                                    <span class="fw-semibold">{{ $item->siswa->first()->nama }}</span>
                                                    <br><small class="text-muted">{{ $item->siswa->first()->kelasRelation->nama ?? 'Belum ada kelas' }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->phone)
                                                    <i class="bx bx-phone me-1"></i> {{ $item->phone }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-label-{{ $item->status ? 'success' : 'danger' }}">
                                                    {{ $item->status ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('lembaga.users.wali-murid.show', [$lembaga->id, $item->id]) }}">
                                                            <i class="bx bx-show me-1"></i> Detail
                                                        </a>
                                                        <a class="dropdown-item" href="{{ route('lembaga.users.wali-murid.edit', [$lembaga->id, $item->id]) }}">
                                                            <i class="bx bx-edit me-1"></i> Edit
                                                        </a>
                                                        <form action="{{ route('lembaga.users.wali-murid.destroy', [$lembaga->id, $item->id]) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                                                <i class="bx bx-trash me-1"></i> Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div>
                                Menampilkan {{ $waliMurid->firstItem() }} sampai {{ $waliMurid->lastItem() }} 
                                dari {{ $waliMurid->total() }} data
                            </div>
                            <div>
                                {{ $waliMurid->links() }}
                            </div>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="avatar avatar-xl mx-auto mb-3">
                                <span class="avatar-initial rounded-circle bg-label-secondary">
                                    <i class="bx bx-user fs-2"></i>
                                </span>
                            </div>
                            <h5>Belum Ada Data Wali Murid</h5>
                            <p class="text-muted mb-4">Mulai tambahkan data wali murid untuk lembaga ini</p>
                            <a href="{{ route('lembaga.users.wali-murid.create', $lembaga->id) }}" class="btn btn-primary">
                                <i class="bx bx-plus me-1"></i> Tambah Wali Murid
                            </a>
                        </div>
                    @endif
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
                <h5 class="modal-title">Import Data Wali Murid</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('lembaga.users.wali-murid.import', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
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
                                <small>nama, email, phone, jenis_kelamin, alamat, pekerjaan, hubungan, siswa_nis, siswa_nama</small>
                            </div>
                            <a href="{{ route('lembaga.users.wali-murid.template', $lembaga->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bx bx-download me-1"></i>Download Template
                            </a>
                        </div>
                    </div>
                    <div class="alert alert-warning">
                        <small>
                            <strong>Catatan:</strong>
                            <ul class="mb-0 mt-1">
                                <li>Pastikan format email unik dan belum terdaftar</li>
                                <li>Siswa dapat dicari berdasarkan NIS atau nama</li>
                                <li>Jenis kelamin: L atau P</li>
                                <li>Hubungan: Ayah, Ibu, Wali, dll</li>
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
