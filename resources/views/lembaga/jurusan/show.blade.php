@extends('layouts.app_sneat_lembaga')

@push('styles')
<style>
.jurusan-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 8px;
    padding: 2rem;
}

.info-card {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    height: 100%;
    transition: all 0.3s ease;
}

.info-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.capacity-chart {
    position: relative;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.capacity-progress {
    height: 20px;
    border-radius: 10px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-item {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1rem;
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.recent-activities {
    max-height: 400px;
    overflow-y: auto;
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="jurusan-header mb-4">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h2 class="mb-2">{{ $jurusan->nama_jurusan }}</h2>
                <div class="d-flex gap-3 mb-3">
                    <span class="badge bg-light text-dark fs-6">{{ $jurusan->kode_jurusan }}</span>
                    <span class="badge {{ $jurusan->status ? 'bg-success' : 'bg-secondary' }} fs-6">
                        {{ $jurusan->status ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                @if($jurusan->kompetensi_keahlian)
                    <p class="mb-2 opacity-90">
                        <i class="fas fa-certificate me-2"></i>
                        <strong>Kompetensi Keahlian:</strong> {{ $jurusan->kompetensi_keahlian }}
                    </p>
                @endif
                @if($jurusan->deskripsi)
                    <p class="mb-0 opacity-80">{{ $jurusan->deskripsi }}</p>
                @endif
            </div>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('lembaga.jurusan.edit', [$lembaga->id, $jurusan->id]) }}" 
                   class="btn btn-warning btn-sm">
                    <i class="fas fa-edit me-2"></i>Edit Jurusan
                </a>
                <a href="{{ route('lembaga.jurusan.index', $lembaga->id) }}" 
                   class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-number text-primary">{{ $jurusan->kelas_count }}</div>
            <div class="text-muted">Total Kelas</div>
        </div>
        <div class="stat-item">
            <div class="stat-number text-success">{{ $jurusan->siswa_count }}</div>
            <div class="text-muted">Total Siswa</div>
        </div>
        <div class="stat-item">
            <div class="stat-number text-info">{{ $jurusan->mata_pelajaran_count }}</div>
            <div class="text-muted">Mata Pelajaran</div>
        </div>
        <div class="stat-item">
            <div class="stat-number text-warning">{{ $jurusan->kapasitas_maksimal }}</div>
            <div class="text-muted">Kapasitas Maksimal</div>
        </div>
    </div>

    <div class="row">
        <!-- Kapasitas Section -->
        <div class="col-lg-6 mb-4">
            <div class="info-card">
                <h5 class="mb-3">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>
                    Kapasitas Siswa
                </h5>
                
                @php
                    $percentage = $jurusan->kapasitas_maksimal > 0 
                        ? ($jurusan->siswa_count / $jurusan->kapasitas_maksimal) * 100 
                        : 0;
                    $progressClass = $percentage >= 90 ? 'bg-danger' : ($percentage >= 70 ? 'bg-warning' : 'bg-success');
                @endphp

                <div class="capacity-chart mb-3">
                    <div class="text-center">
                        <div class="display-4 fw-bold text-{{ $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : 'success') }}">
                            {{ number_format($percentage, 1) }}%
                        </div>
                        <div class="text-muted">Terisi</div>
                    </div>
                </div>

                <div class="progress capacity-progress mb-3">
                    <div class="progress-bar {{ $progressClass }}" 
                         style="width: {{ min($percentage, 100) }}%">
                    </div>
                </div>

                <div class="d-flex justify-content-between text-sm">
                    <span><strong>{{ $jurusan->siswa_count }}</strong> siswa terdaftar</span>
                    <span><strong>{{ $jurusan->kapasitas_maksimal - $jurusan->siswa_count }}</strong> slot tersisa</span>
                </div>

                @if($percentage >= 90)
                    <div class="alert alert-danger mt-3 mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Kapasitas hampir penuh!</strong> Pertimbangkan untuk menambah kapasitas atau membuka kelas baru.
                    </div>
                @elseif($percentage >= 70)
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Kapasitas 70% terisi.</strong> Siapkan rencana untuk penambahan kapasitas.
                    </div>
                @endif
            </div>
        </div>

        <!-- Kelas yang Tersedia -->
        <div class="col-lg-6 mb-4">
            <div class="info-card">
                <h5 class="mb-3">
                    <i class="fas fa-users me-2 text-success"></i>
                    Daftar Kelas
                </h5>

                @if($jurusan->kelas->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama Kelas</th>
                                    <th>Tingkat</th>
                                    <th>Jumlah Siswa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jurusan->kelas->take(5) as $kelas)
                                    <tr>
                                        <td><strong>{{ $kelas->nama }}</strong></td>
                                        <td>Kelas {{ $kelas->tingkat }}</td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $kelas->siswa_count ?? 0 }}/{{ $kelas->kapasitas }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $kelas->status ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $kelas->status ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($jurusan->kelas->count() > 5)
                        <div class="text-center mt-2">
                            <small class="text-muted">Dan {{ $jurusan->kelas->count() - 5 }} kelas lainnya...</small>
                        </div>
                    @endif
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-users fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada kelas untuk jurusan ini</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Mata Pelajaran -->
        <div class="col-lg-6 mb-4">
            <div class="info-card">
                <h5 class="mb-3">
                    <i class="fas fa-book me-2 text-info"></i>
                    Mata Pelajaran
                </h5>

                @if($jurusan->mataPelajaran->count() > 0)
                    <div class="row">
                        @foreach($jurusan->mataPelajaran->take(6) as $mapel)
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-book-open text-info me-2"></i>
                                    <span class="small">{{ $mapel->nama_mata_pelajaran }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($jurusan->mataPelajaran->count() > 6)
                        <div class="text-center mt-2">
                            <small class="text-muted">Dan {{ $jurusan->mataPelajaran->count() - 6 }} mata pelajaran lainnya...</small>
                        </div>
                    @endif
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-book fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada mata pelajaran untuk jurusan ini</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Informasi Sistem -->
        <div class="col-lg-6 mb-4">
            <div class="info-card">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle me-2 text-secondary"></i>
                    Informasi Sistem
                </h5>

                <div class="row">
                    <div class="col-12 mb-2">
                        <strong>Dibuat:</strong> 
                        <span class="text-muted">{{ $jurusan->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="col-12 mb-2">
                        <strong>Terakhir Diupdate:</strong> 
                        <span class="text-muted">{{ $jurusan->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="col-12 mb-2">
                        <strong>ID Jurusan:</strong> 
                        <span class="text-muted">#{{ $jurusan->id }}</span>
                    </div>
                    <div class="col-12">
                        <strong>Lembaga:</strong> 
                        <span class="text-muted">{{ $lembaga->nama_lembaga }}</span>
                    </div>
                </div>

                <hr>

                <div class="d-flex gap-2">
                    <a href="{{ route('lembaga.jurusan.edit', [$lembaga->id, $jurusan->id]) }}" 
                       class="btn btn-warning btn-sm flex-fill">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <button type="button" 
                            class="btn btn-danger btn-sm"
                            onclick="confirmDelete({{ $jurusan->id }}, '{{ $jurusan->nama_jurusan }}')">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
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
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Peringatan:</strong> Menghapus jurusan akan mempengaruhi:
                    <ul class="mb-0 mt-2">
                        <li>{{ $jurusan->kelas_count }} kelas yang terkait</li>
                        <li>{{ $jurusan->siswa_count }} siswa yang terdaftar</li>
                        <li>{{ $jurusan->mata_pelajaran_count }} mata pelajaran</li>
                    </ul>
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
