@extends('layouts.app_sneat_lembaga')

@section('title', 'Berita & Konten')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Berita & Konten</h4>
                    <a href="{{ route('lembaga.berita.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Berita
                    </a>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <form method="GET" action="{{ route('lembaga.berita.index', ['lembaga' => $lembaga->id]) }}" id="filterForm">
                                <select name="kategori" class="form-control" onchange="document.getElementById('filterForm').submit();">
                                    <option value="">Semua Kategori</option>
                                    <option value="pengumuman" {{ request('kategori') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                    <option value="kegiatan" {{ request('kategori') == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                                    <option value="prestasi" {{ request('kategori') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                                    <option value="informasi" {{ request('kategori') == 'informasi' ? 'selected' : '' }}>Informasi</option>
                                    <option value="artikel" {{ request('kategori') == 'artikel' ? 'selected' : '' }}>Artikel</option>
                                </select>
                        </div>
                        <div class="col-md-3">
                                <select name="status" class="form-control" onchange="document.getElementById('filterForm').submit();">
                                    <option value="">Semua Status</option>
                                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                        </div>
                        <div class="col-md-4">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Cari judul berita..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Cari</button>
                            </form>
                        </div>
                    </div>

                    <!-- Table Section -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-white">Judul</th>
                                    <th class="text-white">Kategori</th>
                                    <th class="text-white">Penulis</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-white">Views</th>
                                    <th class="text-white">Tanggal</th>
                                    <th class="text-white">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($berita as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->gambar_utama)
                                                <img src="{{ Storage::url($item->gambar_utama) }}" 
                                                     alt="Gambar" class="rounded me-2" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong class="text-dark">{{ $item->judul }}</strong>
                                                @if($item->is_featured)
                                                    <span class="badge bg-warning text-dark">Featured</span>
                                                @endif
                                                <br><small class="text-muted">{{ Str::limit($item->excerpt, 60) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary text-white">
                                            {{ ucfirst($item->kategori) }}
                                        </span>
                                    </td>
                                    <td class="text-dark">{{ $item->author->name ?? 'Unknown' }}</td>
                                    <td>
                                        @if($item->status == 'draft')
                                            <span class="badge bg-secondary text-white">Draft</span>
                                        @elseif($item->status == 'published')
                                            <span class="badge bg-success text-white">Published</span>
                                        @else
                                            <span class="badge bg-dark text-white">Archived</span>
                                        @endif
                                    </td>
                                    <td class="text-dark">{{ number_format($item->views_count) }}</td>
                                    <td class="text-dark">
                                        {{ $item->created_at->format('d/m/Y') }}
                                        @if($item->published_at)
                                            <br><small class="text-muted">Publish: {{ $item->published_at->format('d/m/Y') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('lembaga.berita.show', ['lembaga' => $lembaga->id, 'beritum' => $item->id]) }}" 
                                               class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('lembaga.berita.edit', ['lembaga' => $lembaga->id, 'beritum' => $item->id]) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            @if($item->status == 'draft')
                                                <form method="POST" action="{{ route('lembaga.berita.publish', ['lembaga' => $lembaga->id, 'id' => $item->id]) }}" 
                                                      style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm" title="Publish">
                                                        <i class="fas fa-upload"></i>
                                                    </button>
                                                </form>
                                            @elseif($item->status == 'published')
                                                <form method="POST" action="{{ route('lembaga.berita.unpublish', ['lembaga' => $lembaga->id, 'id' => $item->id]) }}" 
                                                      style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-secondary btn-sm" title="Unpublish">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form method="POST" action="{{ route('lembaga.berita.toggle-featured', ['lembaga' => $lembaga->id, 'id' => $item->id]) }}" 
                                                  style="display: inline;">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn {{ $item->is_featured ? 'btn-warning' : 'btn-outline-warning' }} btn-sm" 
                                                        title="{{ $item->is_featured ? 'Remove from Featured' : 'Set as Featured' }}">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            </form>
                                            
                                            <form method="POST" action="{{ route('lembaga.berita.destroy', ['lembaga' => $lembaga->id, 'beritum' => $item->id]) }}" 
                                                  style="display: inline;" 
                                                  onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-newspaper fa-3x mb-3 text-muted"></i>
                                        <br>Belum ada berita
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $berita->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
