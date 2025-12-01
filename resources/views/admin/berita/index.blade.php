@extends('layouts.app_sneat_superadmin')

@section('title', 'Manajemen Berita')

@section('content')
<!-- Header -->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-widget-separator-wrapper">
                    <div class="card-body card-widget-separator">
                        <div class="row gy-4 gy-sm-1">
                            <div class="col-sm-6 col-lg-3">
                                <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0">
                                    <div>
                                        <h3 class="mb-1">{{ $beritas->total() }}</h3>
                                        <p class="mb-0">Total Berita</p>
                                    </div>
                                    <div class="avatar me-sm-4">
                                        <span class="avatar-initial rounded bg-label-secondary">
                                            <i class="bx bx-news fs-5"></i>
                                        </span>
                                    </div>
                                </div>
                                <hr class="d-none d-sm-block d-lg-none me-4">
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-3 pb-sm-0">
                                    <div>
                                        <h3 class="mb-1">{{ $beritas->where('is_published', true)->count() }}</h3>
                                        <p class="mb-0">Dipublikasi</p>
                                    </div>
                                    <div class="avatar me-sm-4">
                                        <span class="avatar-initial rounded bg-label-success">
                                            <i class="bx bx-check-circle fs-5"></i>
                                        </span>
                                    </div>
                                </div>
                                <hr class="d-none d-sm-block d-lg-none">
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="d-flex justify-content-between align-items-start border-end pb-3 pb-sm-0">
                                    <div>
                                        <h3 class="mb-1">{{ $beritas->where('status', 'draft')->count() }}</h3>
                                        <p class="mb-0">Draft</p>
                                    </div>
                                    <div class="avatar me-lg-4">
                                        <span class="avatar-initial rounded bg-label-warning">
                                            <i class="bx bx-edit fs-5"></i>
                                        </span>
                                    </div>
                                </div>
                                <hr class="d-none d-sm-block d-lg-none">
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h3 class="mb-1">0</h3>
                                        <p class="mb-0">Unggulan (Disabled)</p>
                                    </div>
                                    <div class="avatar">
                                        <span class="avatar-initial rounded bg-label-info">
                                            <i class="bx bx-star fs-5"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Actions -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bx bx-news me-2"></i>Daftar Berita
            </h5>
            <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i>Tambah Berita
            </a>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <div class="row mb-3">
                <div class="col-12">
                    <form method="GET" action="{{ route('admin.berita.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Cari Berita</label>
                            <input type="text" name="search" class="form-control" placeholder="Judul atau konten..." value="{{ request('search') }}">
                        </div>
                        @if(auth()->user()->hasRole('superadmin') || auth()->user()->hasRole('admin_yayasan'))
                        <div class="col-md-3">
                            <label class="form-label">Lembaga</label>
                            <select name="lembaga_id" class="form-select">
                                <option value="">Semua Lembaga</option>
                                <option value="yayasan" {{ request('lembaga_id') == 'yayasan' ? 'selected' : '' }}>Yayasan</option>
                                @foreach($lembagas as $lembaga)
                                    <option value="{{ $lembaga->id }}" {{ request('lembaga_id') == $lembaga->id ? 'selected' : '' }}>{{ $lembaga->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Dipublikasi</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                <option value="umum" {{ request('kategori') == 'umum' ? 'selected' : '' }}>Umum</option>
                                <option value="akademik" {{ request('kategori') == 'akademik' ? 'selected' : '' }}>Akademik</option>
                                <option value="prestasi" {{ request('kategori') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                                <option value="kegiatan" {{ request('kategori') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                                <option value="pengumuman" {{ request('kategori') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-search me-1"></i>Filter
                                </button>
                                <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-refresh me-1"></i>Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Berita Table -->
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Lembaga</th>
                        <th>Status</th>
                        <th>Penulis</th>
                        <th>Tanggal Publish</th>
                        <th>Views</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($beritas as $berita)
                    <tr>
                        <td>{{ $loop->iteration + ($beritas->currentPage() - 1) * $beritas->perPage() }}</td>
                        <td>
                            @if($berita->gambar)
                                <img src="{{ Storage::url($berita->gambar) }}" alt="Gambar Berita" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <div class="avatar avatar-sm bg-label-secondary rounded">
                                    <i class="bx bx-image fs-6"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                <h6 class="mb-0 text-truncate" style="max-width: 200px;">{{ $berita->judul }}</h6>
                                <small class="text-muted">{{ Str::limit($berita->excerpt, 50) }}</small>
                                {{-- DISABLED: is_featured column does not exist --}}
                                {{-- @if($berita->is_featured)
                                    <span class="badge bg-label-info mt-1" style="width: fit-content;">
                                        <i class="bx bx-star me-1"></i>Unggulan
                                    </span>
                                @endif --}}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-label-primary">{{ ucfirst($berita->kategori) }}</span>
                        </td>
                        <td>
                            @if($berita->lembaga)
                                <span class="text-primary">{{ $berita->lembaga->nama }}</span>
                            @else
                                <span class="text-info">Yayasan</span>
                            @endif
                        </td>
                        <td>
                            @switch($berita->status)
                                @case('published')
                                    <span class="badge bg-label-success">Dipublikasi</span>
                                    @break
                                @case('draft')
                                    <span class="badge bg-label-warning">Draft</span>
                                    @break
                                @case('archived')
                                    <span class="badge bg-label-secondary">Diarsipkan</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-xs me-2">
                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                        {{ substr($berita->author->name, 0, 1) }}
                                    </span>
                                </div>
                                <span>{{ $berita->author->name }}</span>
                            </div>
                        </td>
                        <td>
                            @if($berita->published_at)
                                <span class="text-primary">{{ $berita->published_at->format('d M Y') }}</span>
                                <small class="text-muted d-block">{{ $berita->published_at->format('H:i') }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-label-info">{{ number_format($berita->views) }}</span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('admin.berita.show', $berita->id) }}">
                                        <i class="bx bx-show me-1"></i> Lihat
                                    </a>
                                    <a class="dropdown-item" href="{{ route('admin.berita.edit', $berita->id) }}">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    @if($berita->status == 'published')
                                        <a class="dropdown-item" href="{{ route('berita.show', $berita->slug) }}" target="_blank">
                                            <i class="bx bx-link-external me-1"></i> Lihat Publik
                                        </a>
                                    @endif
                                    <div class="dropdown-divider"></div>
                                    <form method="POST" action="{{ route('admin.berita.destroy', $berita) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                            <i class="bx bx-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="bx bx-news fs-1 text-muted"></i>
                                </div>
                                <h5 class="empty-state-title">Tidak ada berita</h5>
                                <p class="empty-state-text">Belum ada berita yang dibuat. Klik tombol "Tambah Berita" untuk membuat berita pertama.</p>
                                <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
                                    <i class="bx bx-plus me-1"></i>Tambah Berita
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($beritas->hasPages())
        <div class="card-footer">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p class="text-muted mb-0">
                        Menampilkan {{ $beritas->firstItem() }} - {{ $beritas->lastItem() }} dari {{ $beritas->total() }} berita
                    </p>
                </div>
                <div class="col-lg-6">
                    {{ $beritas->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            if (alert.classList.contains('show')) {
                alert.classList.remove('show');
                setTimeout(function() {
                    alert.remove();
                }, 150);
            }
        }, 5000);
    });
    
    // Show alert for session messages
    @if(session('success'))
        console.log('Success message:', '{{ session('success') }}');
    @endif
    
    @if(session('error'))
        console.log('Error message:', '{{ session('error') }}');
    @endif
});

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(() => {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 150);
        }, 5000);
    });
});
</script>
@endpush

@push('styles')
<style>
.empty-state {
    padding: 3rem 1rem;
}

.empty-state-icon {
    margin-bottom: 1rem;
}

.empty-state-title {
    color: #566a7f;
    margin-bottom: 0.5rem;
}

.empty-state-text {
    color: #a8b1bb;
    margin-bottom: 1.5rem;
}

.table td {
    vertical-align: middle;
}

.text-truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>
@endpush
