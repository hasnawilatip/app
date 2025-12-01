@extends('layouts.app_sneat_superadmin')

@section('title', 'Hero Slides Management')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Pengaturan Sistem /</span> Hero Slides Management
    </h4>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-images me-2"></i>Hero Slides Management
                    </h5>
                    <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>Tambah Slide
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($slides->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="60px">Order</th>
                                        <th width="120px">Image</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Button</th>
                                        <th width="100px">Status</th>
                                        <th width="150px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable-slides">
                                    @foreach($slides as $slide)
                                    <tr data-id="{{ $slide->id }}">
                                        <td>
                                            <span class="badge bg-secondary">{{ $slide->order }}</span>
                                        </td>
                                        <td>
                                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" 
                                                 class="img-thumbnail" style="width: 100px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <strong>{{ $slide->title ?: 'Untitled' }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ Str::limit($slide->description, 60) }}
                                            </small>
                                        </td>
                                        <td>
                                            @if($slide->button_text)
                                                <span class="badge bg-info">{{ $slide->button_text }}</span>
                                                @if($slide->button_link)
                                                    <br><small class="text-muted">{{ Str::limit($slide->button_link, 30) }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">No button</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.hero-slides.toggle-status', $slide) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $slide->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                    {{ $slide->is_active ? 'Active' : 'Inactive' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.hero-slides.edit', $slide) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bx bx-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.hero-slides.destroy', $slide) }}" 
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('Yakin ingin menghapus slide ini?')">
                                                        <i class="bx bx-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bx bx-images" style="font-size: 4rem; color: #ddd;"></i>
                            <h6 class="mt-3 text-muted">Belum ada hero slides</h6>
                            <p class="text-muted">Klik tombol "Tambah Slide" untuk memulai</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
// Sortable functionality for reordering slides
if (document.getElementById('sortable-slides')) {
    new Sortable(document.getElementById('sortable-slides'), {
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd: function (evt) {
            let slides = [];
            document.querySelectorAll('#sortable-slides tr').forEach((row, index) => {
                slides.push({
                    id: row.dataset.id,
                    order: index + 1
                });
            });
            
            // Update order via AJAX
            fetch('{{ route("admin.hero-slides.update-order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({slides: slides})
            });
        }
    });
}
</script>
@endpush

@push('styles')
<style>
.sortable-ghost {
    opacity: 0.4;
}
</style>
@endpush
@endsection
