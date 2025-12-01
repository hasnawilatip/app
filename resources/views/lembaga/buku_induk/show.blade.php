@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Buku Induk')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route('lembaga.dashboard', $lembaga->id) }}">Dashboard</a> /
            <a href="{{ route('lembaga.users.buku-induk.index', $lembaga->id) }}">Buku Induk</a> /
        </span>
        Detail Buku Induk
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-book me-2"></i>
                        Detail Buku Induk - {{ $bukuInduk->siswa->nama ?? 'N/A' }}
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('lembaga.users.buku-induk.edit', [$lembaga->id, $bukuInduk->id]) }}" class="btn btn-primary">
                            <i class="bx bx-edit me-1"></i>Edit
                        </a>
                        <button class="btn btn-danger" onclick="confirmDelete({{ $bukuInduk->id }}, '{{ $bukuInduk->siswa->nama ?? 'N/A' }}')">
                            <i class="bx bx-trash me-1"></i>Hapus
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Data Siswa -->
                        <div class="col-md-6">
                            <h6 class="text-muted">INFORMASI SISWA</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-medium" style="width: 40%">Nama Siswa</td>
                                    <td>: {{ $bukuInduk->siswa->nama ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">NIS</td>
                                    <td>: {{ $bukuInduk->siswa->nis ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Kelas</td>
                                    <td>: {{ $bukuInduk->siswa->kelasRelation->nama ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Asal Sekolah</td>
                                    <td>: {{ $bukuInduk->asal_sekolah ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Tanggal Masuk</td>
                                    <td>: {{ $bukuInduk->tanggal_masuk ? \Carbon\Carbon::parse($bukuInduk->tanggal_masuk)->format('d F Y') : '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Status</td>
                                    <td>: 
                                        @if($bukuInduk->siswa && $bukuInduk->siswa->status_aktif)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Data Orang Tua -->
                        <div class="col-md-6">
                            <h6 class="text-muted">INFORMASI ORANG TUA</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-medium" style="width: 40%">Nama Ayah</td>
                                    <td>: {{ $bukuInduk->nama_ayah ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Pekerjaan Ayah</td>
                                    <td>: {{ $bukuInduk->pekerjaan_ayah ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Nama Ibu</td>
                                    <td>: {{ $bukuInduk->nama_ibu ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Pekerjaan Ibu</td>
                                    <td>: {{ $bukuInduk->pekerjaan_ibu ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Alamat</td>
                                    <td>: {{ $bukuInduk->alamat_orangtua ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">No. HP</td>
                                    <td>: {{ $bukuInduk->no_hp_orangtua ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <!-- Data Kelulusan -->
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-muted">INFORMASI KELULUSAN</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-medium" style="width: 40%">No. Ijazah</td>
                                            <td>: {{ $bukuInduk->no_ijazah ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium">Tanggal Lulus</td>
                                            <td>: {{ $bukuInduk->tanggal_lulus ? \Carbon\Carbon::parse($bukuInduk->tanggal_lulus)->format('d F Y') : '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="form-label fw-medium">Keterangan:</label>
                                        <div class="border rounded p-3 bg-light">
                                            {{ $bukuInduk->keterangan ?? 'Tidak ada keterangan' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Timestamps -->
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bx bx-calendar me-1"></i>
                                Dibuat: {{ $bukuInduk->created_at->format('d F Y H:i') }}
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                <i class="bx bx-time me-1"></i>
                                Diperbarui: {{ $bukuInduk->updated_at->format('d F Y H:i') }}
                            </small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('lembaga.users.buku-induk.index', $lembaga->id) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>Kembali
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('lembaga.users.buku-induk.edit', [$lembaga->id, $bukuInduk->id]) }}" class="btn btn-primary">
                                <i class="bx bx-edit me-1"></i>Edit Data
                            </a>
                            <button class="btn btn-info">
                                <i class="bx bx-printer me-1"></i>Cetak
                            </button>
                        </div>
                    </div>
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
                <p>Apakah Anda yakin ingin menghapus data buku induk untuk siswa <strong id="siswa-name"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="bx bx-error-circle me-2"></i>
                    <strong>Perhatian:</strong> Data yang sudah dihapus tidak dapat dikembalikan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="delete-form" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(id, name) {
    document.getElementById('siswa-name').textContent = name;
    document.getElementById('delete-form').action = `{{ route('lembaga.users.buku-induk.index', $lembaga->id) }}/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush
