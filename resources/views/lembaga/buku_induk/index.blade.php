@extends('layouts.app_sneat_lembaga')

@section('title', 'Buku Induk Siswa')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
        </span>
        Buku Induk Siswa
    </h4>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-primary">
                                <i class="bx bx-user fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">Total Siswa</small>
                            <h5 class="mb-0">{{ $bukuInduk->total() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-success">
                                <i class="bx bx-check-circle fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">Data Terverifikasi</small>
                            <h5 class="mb-0">{{ $bukuInduk->where('status_verifikasi', 'verified')->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-warning">
                                <i class="bx bx-time fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">Menunggu Verifikasi</small>
                            <h5 class="mb-0">{{ $bukuInduk->where('status_verifikasi', 'pending')->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-info">
                                <i class="bx bx-graduation fs-4"></i>
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">Sudah Lulus</small>
                            <h5 class="mb-0">{{ $bukuInduk->whereNotNull('tanggal_lulus')->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-book-bookmark me-2"></i>
                        Manajemen Buku Induk Siswa
                    </h5>
                    <div class="d-flex gap-2">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-info dropdown-toggle" data-bs-toggle="dropdown" title="Cetak Buku Induk">
                                <i class="bx bx-printer me-1"></i>Cetak Semua
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="printAllBukuInduk()">
                                    <i class="bx bx-book me-1"></i>Semua Data
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#printFilterModal">
                                    <i class="bx bx-filter me-1"></i>Dengan Filter
                                </a></li>
                            </ul>
                        </div>
                        <button class="btn btn-outline-primary" onclick="window.location.reload()" title="Refresh Data">
                            <i class="bx bx-refresh me-1"></i>Refresh
                        </button>
                        <form action="{{ route('lembaga.users.buku-induk.sync', $lembaga->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline-warning" title="Sinkronisasi data siswa yang belum memiliki buku induk">
                                <i class="bx bx-sync me-1"></i>Sync Siswa
                            </button>
                        </form>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="bx bx-import me-1"></i>Import Data
                        </button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bx bx-plus me-1"></i>Tambah Data
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('lembaga.users.buku-induk.create', $lembaga->id) }}">
                                    <i class="bx bx-plus me-1"></i>Tambah Manual
                                </a></li>
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ppdbModal">
                                    <i class="bx bx-download me-1"></i>Dari PPDB
                                </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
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

                    <!-- Filter dan Search -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Cari Siswa</label>
                            <input type="text" id="searchInput" class="form-control" placeholder="Nama, NIS, NISN..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Kelas</label>
                            <select id="kelasFilter" class="form-select">
                                <option value="">Semua Kelas</option>
                                @if(isset($kelas))
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kelas }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status Verifikasi</label>
                            <select id="statusFilter" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status_verifikasi') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="verified" {{ request('status_verifikasi') == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                                <option value="rejected" {{ request('status_verifikasi') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tahun Masuk</label>
                            <select id="tahunFilter" class="form-select">
                                <option value="">Semua Tahun</option>
                                @for($i = date('Y'); $i >= date('Y')-10; $i--)
                                    <option value="{{ $i }}" {{ request('tahun_masuk') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="button" id="searchBtn" class="btn btn-primary">
                                    <i class="bx bx-search me-1"></i>Cari
                                </button>
                                <button type="button" id="resetBtn" class="btn btn-secondary">
                                    <i class="bx bx-reset me-1"></i>Reset
                                </button>
                            </div>
                        </div>
                    </div>

                    @if($bukuInduk && $bukuInduk->count() > 0)
                        <!-- Data Table -->
                        <div class="table-responsive">
                            <table class="table table-hover" id="bukuIndukTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="3%">#</th>
                                        <th width="10%">Foto</th>
                                        <th width="15%">Data Siswa</th>
                                        <th width="12%">Kelas/Jurusan</th>
                                        <th width="12%">NISN/NIK</th>
                                        <th width="10%">Status</th>
                                        <th width="12%">Tanggal Verifikasi</th>
                                        <th width="10%">Petugas</th>
                                        <th width="16%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bukuInduk as $key => $buku)
                                        <tr>
                                            <td>{{ $bukuInduk->firstItem() + $key }}</td>
                                            <td>
                                                @if($buku->siswa && $buku->siswa->foto)
                                                    <img src="{{ asset('storage/'.$buku->siswa->foto) }}" 
                                                         alt="Foto" class="avatar avatar-sm rounded-circle">
                                                @else
                                                    <div class="avatar avatar-sm">
                                                        <span class="avatar-initial rounded-circle bg-label-secondary">
                                                            <i class="bx bx-user"></i>
                                                        </span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <h6 class="mb-1">{{ $buku->siswa->nama ?? 'N/A' }}</h6>
                                                    <small class="text-muted">
                                                        NIS: {{ $buku->siswa->nis ?? 'N/A' }}
                                                    </small>
                                                    <small class="text-muted">
                                                        {{ $buku->siswa->tempat_lahir ?? '' }}, 
                                                        {{ $buku->siswa->tanggal_lahir ? date('d/m/Y', strtotime($buku->siswa->tanggal_lahir)) : '' }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($buku->siswa && $buku->siswa->kelasRelation)
                                                    <span class="badge bg-label-primary">{{ $buku->siswa->kelasRelation->nama_kelas }}</span>
                                                    @if($buku->siswa->jurusanRelation)
                                                        <br><small class="text-muted">{{ $buku->siswa->jurusanRelation->nama_jurusan }}</small>
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <small><strong>NISN:</strong> {{ $buku->nisn ?? 'Belum ada' }}</small>
                                                    <small><strong>NIK:</strong> {{ $buku->siswa->nik ?? 'Belum ada' }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @switch($buku->status_verifikasi)
                                                    @case('verified')
                                                        <span class="badge bg-success">
                                                            <i class="bx bx-check me-1"></i>Terverifikasi
                                                        </span>
                                                        @break
                                                    @case('pending')
                                                        <span class="badge bg-warning">
                                                            <i class="bx bx-time me-1"></i>Menunggu
                                                        </span>
                                                        @break
                                                    @case('rejected')
                                                        <span class="badge bg-danger">
                                                            <i class="bx bx-x me-1"></i>Ditolak
                                                        </span>
                                                        @break
                                                    @default
                                                        <span class="badge bg-secondary">
                                                            <i class="bx bx-question-mark me-1"></i>Belum Diproses
                                                        </span>
                                                @endswitch
                                            </td>
                                            <td>
                                                @if($buku->tanggal_verifikasi)
                                                    <small>{{ date('d/m/Y H:i', strtotime($buku->tanggal_verifikasi)) }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($buku->verified_by)
                                                    <small>{{ $buku->verifiedBy->name ?? 'N/A' }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-sm btn-icon btn-outline-primary dropdown-toggle hide-arrow" 
                                                            data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="{{ route('lembaga.users.buku-induk.show', [$lembaga->id, $buku->id]) }}">
                                                            <i class="bx bx-show me-1"></i>Lihat Detail
                                                        </a>
                                                        <a class="dropdown-item" href="{{ route('lembaga.users.buku-induk.edit', [$lembaga->id, $buku->id]) }}">
                                                            <i class="bx bx-edit me-1"></i>Edit Data
                                                        </a>
                                                        @if($buku->status_verifikasi == 'pending')
                                                            <div class="dropdown-divider"></div>
                                                            <button class="dropdown-item text-success" 
                                                                    onclick="updateStatus({{ $buku->id }}, 'verified')">
                                                                <i class="bx bx-check me-1"></i>Verifikasi
                                                            </button>
                                                            <button class="dropdown-item text-danger" 
                                                                    onclick="updateStatus({{ $buku->id }}, 'rejected')">
                                                                <i class="bx bx-x me-1"></i>Tolak
                                                            </button>
                                                        @elseif($buku->status_verifikasi == 'verified')
                                                            <div class="dropdown-divider"></div>
                                                            <button class="dropdown-item text-warning" 
                                                                    onclick="updateStatus({{ $buku->id }}, 'pending')">
                                                                <i class="bx bx-time me-1"></i>Batalkan Verifikasi
                                                            </button>
                                                        @endif
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item text-primary" href="#" 
                                                           onclick="generateNIS({{ $buku->id }})">
                                                            <i class="bx bx-id-card me-1"></i>Generate NIS
                                                        </a>
                                                        <a class="dropdown-item text-info" href="#" 
                                                           onclick="printBukuInduk({{ $buku->id }})">
                                                            <i class="bx bx-printer me-1"></i>Cetak Buku Induk
                                                        </a>
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item text-danger" href="#" 
                                                           onclick="deleteBukuInduk({{ $buku->id }})">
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
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Menampilkan {{ $bukuInduk->firstItem() }} sampai {{ $bukuInduk->lastItem() }} 
                                dari {{ $bukuInduk->total() }} data
                            </div>
                            {{ $bukuInduk->links() }}
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="avatar avatar-xl mx-auto mb-3">
                                <span class="avatar-initial rounded-circle bg-label-secondary">
                                    <i class="bx bx-book fs-2"></i>
                                </span>
                            </div>
                            <h5>Belum Ada Data Buku Induk</h5>
                            <p class="text-muted mb-4">Mulai tambahkan data buku induk siswa untuk lembaga ini</p>
                            <a href="{{ route('lembaga.users.buku-induk.create', $lembaga->id) }}" class="btn btn-primary">
                                <i class="bx bx-plus me-1"></i> Tambah Buku Induk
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
                <h5 class="modal-title">Import Data Buku Induk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('lembaga.users.buku-induk.import', $lembaga->id) }}" method="POST" enctype="multipart/form-data">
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
                                <small>siswa_nis, nomor_induk, asal_sekolah, tanggal_masuk, nama_ayah, nama_ibu, dll</small>
                            </div>
                            <a href="{{ route('lembaga.users.buku-induk.template', $lembaga->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bx bx-download me-1"></i>Download Template
                            </a>
                        </div>
                    </div>
                    <div class="alert alert-warning">
                        <small>
                            <strong>Catatan:</strong>
                            <ul class="mb-0 mt-1">
                                <li>Pastikan NIS siswa sudah terdaftar di sistem</li>
                                <li>Nomor induk harus unik</li>
                                <li>Format tanggal: YYYY-MM-DD</li>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data buku induk untuk siswa <strong id="siswa-name"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="bx bx-error-circle me-2"></i>
                    <strong>Perhatian:</strong> Data yang sudah dihapus tidak dapat dikembalikan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bx bx-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- PPDB Import Modal -->
<div class="modal fade" id="ppdbModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Data dari PPDB</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    Fitur ini akan mengambil data calon siswa yang sudah diterima dari sistem PPDB
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tahun Ajaran</label>
                        <select class="form-select" id="tahunAjaran">
                            <option value="">Pilih Tahun Ajaran</option>
                            @for($i = date('Y'); $i >= date('Y')-5; $i--)
                                <option value="{{ $i }}/{{ $i+1 }}">{{ $i }}/{{ $i+1 }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status PPDB</label>
                        <select class="form-select" id="statusPpdb">
                            <option value="">Semua Status</option>
                            <option value="diterima">Diterima</option>
                            <option value="cadangan">Cadangan</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive" id="ppdbDataContainer" style="display: none;">
                    <table class="table table-sm" id="ppdbTable">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Nama</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="ppdbTableBody">
                            <!-- Data akan dimuat via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="loadPpdbData">
                    <i class="bx bx-search me-1"></i>Cari Data PPDB
                </button>
                <button type="button" class="btn btn-success" id="importPpdbData" style="display: none;">
                    <i class="bx bx-import me-1"></i>Import Data Terpilih
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Status Verifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Status Verifikasi</label>
                    <select class="form-select" id="newStatus">
                        <option value="pending">Menunggu Verifikasi</option>
                        <option value="verified">Terverifikasi</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
                <div class="mb-3" id="alasanContainer" style="display: none;">
                    <label class="form-label">Alasan Penolakan</label>
                    <textarea class="form-control" id="alasanPenolakan" rows="3" placeholder="Masukkan alasan penolakan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="updateStatusBtn">
                    <i class="bx bx-save me-1"></i>Update Status
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search and Filter functionality
    let searchTimeout;
    
    function performSearch() {
        const search = document.getElementById('searchInput').value;
        const kelas = document.getElementById('kelasFilter').value;
        const status = document.getElementById('statusFilter').value;
        const tahun = document.getElementById('tahunFilter').value;
        
        const params = new URLSearchParams(window.location.search);
        
        if (search) params.set('search', search);
        else params.delete('search');
        
        if (kelas) params.set('kelas_id', kelas);
        else params.delete('kelas_id');
        
        if (status) params.set('status_verifikasi', status);
        else params.delete('status_verifikasi');
        
        if (tahun) params.set('tahun_masuk', tahun);
        else params.delete('tahun_masuk');
        
        window.location.search = params.toString();
    }
    
    // Search input with debounce
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 500);
    });
    
    // Filter dropdowns
    document.getElementById('kelasFilter').addEventListener('change', performSearch);
    document.getElementById('statusFilter').addEventListener('change', performSearch);
    document.getElementById('tahunFilter').addEventListener('change', performSearch);
    
    // Search button
    document.getElementById('searchBtn').addEventListener('click', performSearch);
    
    // Reset button
    document.getElementById('resetBtn').addEventListener('click', function() {
        document.getElementById('searchInput').value = '';
        document.getElementById('kelasFilter').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('tahunFilter').value = '';
        window.location.href = window.location.pathname;
    });
    
    // PPDB Modal functionality
    document.getElementById('loadPpdbData').addEventListener('click', function() {
        const tahun = document.getElementById('tahunAjaran').value;
        const status = document.getElementById('statusPpdb').value;
        
        if (!tahun) {
            alert('Pilih tahun ajaran terlebih dahulu');
            return;
        }
        
        // Load actual PPDB data
        const tableBody = document.getElementById('ppdbTableBody');
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Memuat data...</td></tr>';
        document.getElementById('ppdbDataContainer').style.display = 'block';
        
        // Fetch actual PPDB data
        fetch(`{{ route('lembaga.users.buku-induk.ppdb-data', ['lembaga' => $lembaga->id]) }}`)
            .then(response => response.json())
            .then(data => {
                let tableContent = '';
                if (data.success && data.data && data.data.length > 0) {
                    data.data.forEach(ppdb => {
                        tableContent += `
                            <tr>
                                <td><input type="checkbox" class="form-check-input ppdb-select" value="${ppdb.id}"></td>
                                <td>${ppdb.nama_lengkap}</td>
                                <td>${ppdb.nik}</td>
                                <td>${ppdb.asal_sekolah || '-'}</td>
                                <td><span class="badge bg-success">Diterima</span></td>
                            </tr>
                        `;
                    });
                } else {
                    tableContent = '<tr><td colspan="5" class="text-center">Tidak ada data PPDB yang diterima atau belum diverifikasi</td></tr>';
                }
                tableBody.innerHTML = tableContent;
                document.getElementById('importPpdbData').style.display = 'inline-block';
            })
            .catch(error => {
                console.error('Error:', error);
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data</td></tr>';
            });
    });
    
    // Select all checkbox for PPDB
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.ppdb-select');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
    
    // Import PPDB Data functionality
    document.getElementById('importPpdbData').addEventListener('click', function() {
        const selectedCheckboxes = document.querySelectorAll('.ppdb-select:checked');
        
        if (selectedCheckboxes.length === 0) {
            alert('Pilih minimal satu data untuk diimpor');
            return;
        }
        
        const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);
        
        if (confirm(`Anda akan mengimpor ${selectedIds.length} data siswa ke buku induk. Lanjutkan?`)) {
            // Show loading
            this.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Mengimpor...';
            this.disabled = true;
            
            // Send AJAX request to import data
            fetch(`{{ route('lembaga.users.buku-induk.import-ppdb', ['lembaga' => $lembaga->id]) }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    selected_ids: selectedIds
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Berhasil mengimpor ${data.imported_count} data siswa`);
                    // Close modal and refresh page
                    bootstrap.Modal.getInstance(document.getElementById('ppdbModal')).hide();
                    location.reload();
                } else {
                    alert('Gagal mengimpor data: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengimpor data');
            })
            .finally(() => {
                // Reset button
                this.innerHTML = '<i class="bx bx-import me-1"></i>Import Data Terpilih';
                this.disabled = false;
            });
        }
    });
    
    // Status update modal
    let currentBukuId = null;
    
    window.updateStatus = function(bukuId, newStatus) {
        currentBukuId = bukuId;
        document.getElementById('newStatus').value = newStatus;
        
        const alasanContainer = document.getElementById('alasanContainer');
        if (newStatus === 'rejected') {
            alasanContainer.style.display = 'block';
        } else {
            alasanContainer.style.display = 'none';
        }
        
        new bootstrap.Modal(document.getElementById('statusModal')).show();
    };
    
    document.getElementById('updateStatusBtn').addEventListener('click', function() {
        const status = document.getElementById('newStatus').value;
        const alasan = document.getElementById('alasanPenolakan').value;
        
        if (status === 'rejected' && !alasan.trim()) {
            alert('Alasan penolakan harus diisi');
            return;
        }
        
        // Simulate AJAX update (replace with actual AJAX)
        fetch(`/lembaga/buku-induk/${currentBukuId}/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                status: status,
                alasan: alasan
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal update status: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat update status');
        });
    });
    
    // Generate NIS function
    window.generateNIS = function(bukuId) {
        if (confirm('Generate/Update NIS siswa ke format baru?')) {
            fetch(`/lembaga/{{ $lembaga->id }}/users/buku-induk/${bukuId}/generate-nis`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let message = data.message + '\nNIS Baru: ' + data.nis;
                    if (data.old_nis) {
                        message += '\nNIS Lama: ' + data.old_nis;
                    }
                    alert(message);
                    location.reload();
                } else {
                    alert('Gagal generate NIS: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat generate NIS');
            });
        }
    };
    
    // Print function
    window.printBukuInduk = function(bukuId) {
        window.open(`/lembaga/{{ $lembaga->id }}/users/buku-induk/${bukuId}/print`, '_blank');
    };
    
    // Print All function for Alumni Archive
    window.printAllBukuInduk = function() {
        if (confirm('Cetak semua buku induk? Ini akan membuka halaman baru untuk pencetakan arsip/buku alumni.')) {
            window.open(`/lembaga/{{ $lembaga->id }}/users/buku-induk/print-all`, '_blank');
        }
    };
    
    // Print with Filter function
    window.printWithFilter = function() {
        const form = document.getElementById('printFilterForm');
        const formData = new FormData(form);
        
        // Build query string
        const params = new URLSearchParams();
        
        if (formData.get('tahun_ajaran')) {
            params.append('tahun_ajaran', formData.get('tahun_ajaran'));
        }
        if (formData.get('kelas')) {
            params.append('kelas_id', formData.get('kelas'));
        }
        if (formData.get('status_siswa')) {
            params.append('status_siswa', formData.get('status_siswa'));
        }
        if (formData.get('tahun_masuk')) {
            params.append('tahun_masuk', formData.get('tahun_masuk'));
        }
        if (formData.get('include_foto')) {
            params.append('include_foto', '1');
        }
        
        const queryString = params.toString();
        const url = `/lembaga/{{ $lembaga->id }}/users/buku-induk/print-all${queryString ? '?' + queryString : ''}`;
        
        // Close modal and open print page
        bootstrap.Modal.getInstance(document.getElementById('printFilterModal')).hide();
        window.open(url, '_blank');
    };
    
    // Delete function
    window.deleteBukuInduk = function(bukuId) {
        // Get siswa name from the row
        const row = event.target.closest('tr');
        const siswaName = row.querySelector('h6').textContent;
        
        document.getElementById('siswa-name').textContent = siswaName;
        document.getElementById('deleteForm').action = `/lembaga/{{ $lembaga->id }}/users/buku-induk/${bukuId}`;
        
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    };
    
    // Show/hide alasan penolakan based on status
    document.getElementById('newStatus').addEventListener('change', function() {
        const alasanContainer = document.getElementById('alasanContainer');
        if (this.value === 'rejected') {
            alasanContainer.style.display = 'block';
        } else {
            alasanContainer.style.display = 'none';
        }
    });
});
</script>

<!-- Print Filter Modal -->
<div class="modal fade" id="printFilterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bx bx-filter me-2"></i>
                    Filter Cetak Buku Induk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="printFilterForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tahun Ajaran</label>
                                <select class="form-select" id="tahunAjaran" name="tahun_ajaran">
                                    <option value="">Semua Tahun</option>
                                    @php
                                        $currentYear = date('Y');
                                        $years = [];
                                        for($i = $currentYear; $i >= $currentYear - 10; $i--) {
                                            $years[] = ($i-1) . '/' . $i;
                                        }
                                    @endphp
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ $year == (date('Y')-1).'/'.date('Y') ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <select class="form-select" id="filterKelas" name="kelas">
                                    <option value="">Semua Kelas</option>
                                    @php
                                        $kelasList = App\Models\Kelas::where('lembaga_id', $lembaga->id)->orderBy('nama')->get();
                                    @endphp
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status Siswa</label>
                                <select class="form-select" id="statusSiswa" name="status_siswa">
                                    <option value="">Semua Status</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="lulus">Lulus</option>
                                    <option value="pindah">Pindah</option>
                                    <option value="keluar">Keluar</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tahun Masuk</label>
                                <select class="form-select" id="tahunMasuk" name="tahun_masuk">
                                    <option value="">Semua Tahun Masuk</option>
                                    @for($year = date('Y'); $year >= date('Y') - 15; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="includeFoto" name="include_foto" checked>
                            <label class="form-check-label" for="includeFoto">
                                Sertakan Foto Siswa
                            </label>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-1"></i>
                        <strong>Info:</strong> Filter ini akan membantu Anda membuat arsip buku induk yang lebih spesifik. 
                        Cocok untuk membuat buku alumni per angkatan atau per kelas.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="printWithFilter()">
                    <i class="bx bx-printer me-1"></i>Cetak dengan Filter
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
