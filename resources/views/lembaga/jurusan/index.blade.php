@extends('layouts.app_sneat_lembaga')

@push('styles')
<style>
.jurusan-card {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.jurusan-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.capacity-progress {
    height: 8px;
    border-radius: 4px;
}

.jurusan-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 8px 8px 0 0;
    padding: 1rem;
}
</style>
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="jurusan-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Manajemen Jurusan
                            </h4>
                            <p class="mb-0 opacity-75">Kelola program keahlian untuk {{ $lembaga->nama_lembaga }}</p>
                        </div>
                        <a href="{{ route('lembaga.jurusan.create', $lembaga->id) }}" class="btn btn-light">
                            <i class="fas fa-plus me-2"></i>Tambah Jurusan
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($jurusans->count() > 0)
                        <div class="row">
                            @foreach($jurusans as $jurusan)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="jurusan-card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <h5 class="card-title mb-1">{{ $jurusan->nama_jurusan }}</h5>
                                                    <span class="badge bg-primary">{{ $jurusan->kode_jurusan }}</span>
                                                </div>
                                                <span class="badge status-badge {{ $jurusan->status ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $jurusan->status ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </div>

                                            @if($jurusan->kompetensi_keahlian)
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">Kompetensi Keahlian:</small>
                                                    <span class="fw-medium">{{ $jurusan->kompetensi_keahlian }}</span>
                                                </div>
                                            @endif

                                            @if($jurusan->deskripsi)
                                                <p class="card-text text-muted small">
                                                    {{ Str::limit($jurusan->deskripsi, 100) }}
                                                </p>
                                            @endif

                                            <!-- Kapasitas dan Siswa -->
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <small class="text-muted">Kapasitas Siswa:</small>
                                                    <small class="fw-medium">
                                                        {{ $jurusan->siswa_count }} / {{ $jurusan->kapasitas_maksimal }}
                                                    </small>
                                                </div>
                                                <div class="progress capacity-progress">
                                                    @php
                                                        $percentage = $jurusan->kapasitas_maksimal > 0 
                                                            ? ($jurusan->siswa_count / $jurusan->kapasitas_maksimal) * 100 
                                                            : 0;
                                                        $progressClass = $percentage >= 90 ? 'bg-danger' : ($percentage >= 70 ? 'bg-warning' : 'bg-success');
                                                    @endphp
                                                    <div class="progress-bar {{ $progressClass }}" 
                                                         style="width: {{ min($percentage, 100) }}%">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Info Kelas -->
                                            <div class="row text-center mb-3">
                                                <div class="col-4">
                                                    <div class="border-end">
                                                        <div class="fw-bold text-primary">{{ $jurusan->kelas_count }}</div>
                                                        <small class="text-muted">Kelas</small>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="border-end">
                                                        <div class="fw-bold text-success">{{ $jurusan->siswa_count }}</div>
                                                        <small class="text-muted">Siswa</small>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="fw-bold text-info">{{ $jurusan->mata_pelajaran_count }}</div>
                                                    <small class="text-muted">Mapel</small>
                                                </div>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('lembaga.jurusan.show', [$lembaga->id, $jurusan->id]) }}" 
                                                   class="btn btn-sm btn-outline-primary flex-fill">
                                                    <i class="fas fa-eye me-1"></i>Detail
                                                </a>
                                                <a href="{{ route('lembaga.jurusan.edit', [$lembaga->id, $jurusan->id]) }}" 
                                                   class="btn btn-sm btn-outline-secondary flex-fill">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="confirmDelete({{ $jurusan->id }}, '{{ $jurusan->nama_jurusan }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{ $jurusans->links() }}
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-graduation-cap fa-4x text-muted"></i>
                            </div>
                            <h5 class="text-muted">Belum ada jurusan</h5>
                            <p class="text-muted">Mulai dengan menambahkan program keahlian pertama untuk lembaga ini.</p>
                            <a href="{{ route('lembaga.jurusan.create', $lembaga->id) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Jurusan Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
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
                <p>Apakah Anda yakin ingin menghapus jurusan <strong id="jurusan-name"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan:</strong> Menghapus jurusan akan mempengaruhi data kelas dan siswa yang terkait.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="delete-form" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Hapus Jurusan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('jurusan-name').textContent = name;
    document.getElementById('delete-form').action = `{{ route('lembaga.jurusan.destroy', [$lembaga->id, '']) }}/${id}`;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>
@endpush
