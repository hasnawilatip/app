@extends('layouts.app_sneat_lembaga')

@section('title', 'Management Soal - ' . $ujianOnline->judul)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Info -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-1">{{ $ujianOnline->judul }}</h4>
                            <p class="text-muted mb-0">{{ $ujianOnline->deskripsi }}</p>
                            <small class="text-muted">
                                <i class="bx bx-calendar"></i> 
                                {{ $ujianOnline->tanggal_mulai->format('d M Y H:i') }} - 
                                {{ $ujianOnline->tanggal_selesai->format('d M Y H:i') }}
                            </small>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="mb-2">
                                <span class="badge bg-{{ $ujianOnline->status == 'published' ? 'success' : ($ujianOnline->status == 'draft' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($ujianOnline->status) }}
                                </span>
                            </div>
                            <div class="small">
                                <strong>{{ $ujianOnline->getTotalSoalTersedia() }}</strong> dari <strong>{{ $ujianOnline->total_soal }}</strong> soal
                                @if($ujianOnline->isReady())
                                    <i class="bx bx-check-circle text-success ms-1"></i>
                                @else
                                    <i class="bx bx-x-circle text-danger ms-1"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Management Soal -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Management Soal</h5>
                        <div>
                            <a href="{{ route('lembaga.ujian-online.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                               class="btn btn-info btn-sm">
                                <i class="bx bx-arrow-back"></i> Kembali ke Ujian
                            </a>
                            <a href="{{ route('lembaga.ujian-online.soal.create', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="bx bx-plus"></i> Tambah Soal
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($soalUjians->count() > 0)
                        <!-- Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ $soalUjians->total() }}</h4>
                                        <small>Total Soal</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ $soalUjians->where('tipe_soal', 'pilihan_ganda')->count() }}</h4>
                                        <small>Pilihan Ganda</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ $soalUjians->where('tipe_soal', 'essay')->count() }}</h4>
                                        <small>Essay</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ $soalUjians->where('tipe_soal', 'benar_salah')->count() }}</h4>
                                        <small>Benar/Salah</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Soal List -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Pertanyaan</th>
                                        <th width="120">Tipe</th>
                                        <th width="80" class="text-center">Bobot</th>
                                        <th width="80" class="text-center">Status</th>
                                        <th width="150" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable-soal">
                                    @foreach($soalUjians as $index => $soal)
                                        <tr data-id="{{ $soal->id }}">
                                            <td>
                                                <span class="badge bg-secondary">{{ $soal->urutan }}</span>
                                                <i class="bx bx-menu ms-2 text-muted" style="cursor: move;" title="Drag to reorder"></i>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark">
                                                    {{ Str::limit($soal->pertanyaan, 80) }}
                                                </div>
                                                @if($soal->gambar)
                                                    <small class="text-muted">
                                                        <i class="bx bx-image"></i> Ada gambar
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($soal->tipe_soal == 'pilihan_ganda')
                                                    <span class="badge bg-success">Pilihan Ganda</span>
                                                @elseif($soal->tipe_soal == 'essay')
                                                    <span class="badge bg-info">Essay</span>
                                                @else
                                                    <span class="badge bg-warning">Benar/Salah</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="fw-bold">{{ $soal->bobot_nilai }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($soal->status)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Non-aktif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('lembaga.ujian-online.soal.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soal->id]) }}" 
                                                       class="btn btn-info btn-sm" title="Lihat">
                                                        <i class="bx bx-eye"></i>
                                                    </a>
                                                    <a href="{{ route('lembaga.ujian-online.soal.edit', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soal->id]) }}" 
                                                       class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="bx bx-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-sm" 
                                                            onclick="confirmDelete({{ $soal->id }})" title="Hapus">
                                                        <i class="bx bx-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $soalUjians->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bx bx-help-circle display-1 text-muted"></i>
                            <h5 class="mt-3">Belum ada soal</h5>
                            <p class="text-muted">Mulai tambahkan soal untuk ujian ini</p>
                            <a href="{{ route('lembaga.ujian-online.soal.create', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                               class="btn btn-primary">
                                <i class="bx bx-plus"></i> Tambah Soal Pertama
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
                <p>Apakah Anda yakin ingin menghapus soal ini?</p>
                <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan.</small></p>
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

@push('scripts')
<!-- Include SortableJS for drag and drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
// Delete confirmation
function confirmDelete(soalId) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `{{ route('lembaga.ujian-online.soal.destroy', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => ':id']) }}`.replace(':id', soalId);
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

// Sortable for reordering questions
document.addEventListener('DOMContentLoaded', function() {
    const sortableList = document.getElementById('sortable-soal');
    if (sortableList) {
        new Sortable(sortableList, {
            handle: '.bx-menu',
            animation: 150,
            onEnd: function(evt) {
                // Get new order
                const soalIds = Array.from(sortableList.children).map(row => row.dataset.id);
                
                // Send AJAX request to update order
                fetch(`{{ route('lembaga.ujian-online.soal.reorder', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        soal_ids: soalIds
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update urutan numbers in the table
                        soalIds.forEach((id, index) => {
                            const row = document.querySelector(`tr[data-id="${id}"]`);
                            const badge = row.querySelector('.badge');
                            badge.textContent = index + 1;
                        });
                        
                        // Show success message
                        showAlert('Urutan soal berhasil diperbarui', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Gagal memperbarui urutan soal', 'danger');
                });
            }
        });
    }
});

// Show alert function
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.card-body');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto dismiss after 3 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
</script>
@endpush
@endsection
