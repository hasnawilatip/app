@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Naik Kelas</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#naikKelasModal">
                    <i class="bx bx-upload me-1"></i>
                    Proses Naik Kelas
                </button>
            </div>
            <div class="card-body">
                @if(isset($tahunAjaranAktif))
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-2"></i>
                        Tahun Ajaran Aktif: <strong>{{ $tahunAjaranAktif->nama }}</strong>
                    </div>
                @endif

                @if(isset($kelasData) && $kelasData->count() > 0)
                    @foreach($kelasData as $tingkat => $kelasList)
                        <div class="mb-4">
                            <h6 class="mb-3">
                                <span class="badge bg-primary me-2">{{ $lembaga->tingkat_names[$tingkat] ?? "Tingkat $tingkat" }}</span>
                                <span class="text-muted">({{ $kelasList->count() }} kelas)</span>
                            </h6>
                            
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Nama Kelas</th>
                                            <th>Jumlah Siswa</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($kelasList as $kelas)
                                            <tr>
                                                <td>{{ $kelas->nama }}</td>
                                                <td>
                                                    <span class="badge bg-info">{{ $kelas->siswa->count() }} siswa</span>
                                                </td>
                                                <td>{{ $kelas->tahunAjaran->nama ?? '-' }}</td>
                                                <td>
                                                    @if($kelas->status)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-danger">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="prosesNaikKelas({{ $kelas->id }})">
                                                        <i class="bx bx-upload"></i> Naik Kelas
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-trending-up bx-lg text-muted"></i>
                        </div>
                        <h6 class="mb-1">Belum ada data kelas</h6>
                        <p class="text-muted mb-4">Silakan tambahkan data kelas terlebih dahulu</p>
                        <a href="{{ route('lembaga.academic.kelas.index', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus"></i> Kelola Kelas
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Naik Kelas -->
<div class="modal fade" id="naikKelasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Proses Naik Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bx bx-error-circle me-2"></i>
                    <strong>Peringatan!</strong> Fitur ini akan memindahkan semua siswa ke tingkat yang lebih tinggi. Pastikan data sudah benar sebelum melanjutkan.
                </div>
                
                <p>Apakah Anda yakin ingin memproses naik kelas untuk semua siswa?</p>
                
                <div class="form-group mb-3">
                    <label class="form-label">Tahun Ajaran Tujuan</label>
                    <select class="form-select" id="tahunAjaranTujuan">
                        <option value="">Pilih Tahun Ajaran</option>
                        <!-- Options will be populated -->
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="konfirmasiNaikKelas()">Proses Naik Kelas</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function prosesNaikKelas(kelasId) {
    if (confirm('Yakin ingin memproses naik kelas untuk kelas ini?')) {
        // Implementation for individual class promotion
        alert('Fitur sedang dalam pengembangan');
    }
}

function konfirmasiNaikKelas() {
    const tahunAjaran = document.getElementById('tahunAjaranTujuan').value;
    if (!tahunAjaran) {
        alert('Silakan pilih tahun ajaran tujuan');
        return;
    }
    
    // Implementation for bulk class promotion
    alert('Fitur sedang dalam pengembangan');
    $('#naikKelasModal').modal('hide');
}
</script>
@endpush
@endsection
