@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Pendaftaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Pendaftaran Siswa Baru</h4>
                    <a href="{{ route('lembaga.penerimaan-siswa.index', ['lembaga' => $lembaga->id]) }}" 
                       class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <!-- Status Card -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">Status Pendaftaran</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Status:</strong><br>
                                            @if($pendaftaran->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($pendaftaran->status == 'diterima')
                                                <span class="badge bg-success">Diterima</span>
                                            @elseif($pendaftaran->status == 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-info">Menunggu Daftar Ulang</span>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Tanggal Daftar:</strong><br>
                                            {{ $pendaftaran->tanggal_daftar->format('d M Y H:i') }}
                                        </div>
                                    </div>
                                    @if($pendaftaran->tanggal_verifikasi)
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <strong>Tanggal Verifikasi:</strong><br>
                                                {{ $pendaftaran->tanggal_verifikasi->format('d M Y H:i') }}
                                            </div>
                                        </div>
                                    @endif
                                    @if($pendaftaran->catatan)
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <strong>Catatan:</strong><br>
                                                {{ $pendaftaran->catatan }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Data Siswa -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">Data Calon Siswa</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Nama Lengkap:</strong><br>
                                                {{ $pendaftaran->nama_lengkap }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>NIK:</strong><br>
                                                {{ $pendaftaran->nik }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Tempat, Tanggal Lahir:</strong><br>
                                                {{ $pendaftaran->tempat_lahir }}, {{ $pendaftaran->tanggal_lahir->format('d M Y') }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Jenis Kelamin:</strong><br>
                                                {{ $pendaftaran->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>No. HP:</strong><br>
                                                {{ $pendaftaran->no_hp }}
                                            </div>
                                            @if($pendaftaran->email)
                                                <div class="mb-3">
                                                    <strong>Email:</strong><br>
                                                    {{ $pendaftaran->email }}
                                                </div>
                                            @endif
                                            <div class="mb-3">
                                                <strong>Kelas Tujuan:</strong><br>
                                                {{ $pendaftaran->kelas_tujuan }}
                                            </div>
                                            @if($pendaftaran->nilai_rata_rata)
                                                <div class="mb-3">
                                                    <strong>Nilai Rata-rata:</strong><br>
                                                    {{ $pendaftaran->nilai_rata_rata }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <strong>Alamat:</strong><br>
                                                {{ $pendaftaran->alamat }}
                                            </div>
                                            @if($pendaftaran->asal_sekolah)
                                                <div class="mb-3">
                                                    <strong>Asal Sekolah:</strong><br>
                                                    {{ $pendaftaran->asal_sekolah }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Orang Tua -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">Data Orang Tua</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-primary">Data Ayah</h6>
                                            <div class="mb-3">
                                                <strong>Nama:</strong><br>
                                                {{ $pendaftaran->nama_ayah }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Pekerjaan:</strong><br>
                                                {{ $pendaftaran->pekerjaan_ayah }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-primary">Data Ibu</h6>
                                            <div class="mb-3">
                                                <strong>Nama:</strong><br>
                                                {{ $pendaftaran->nama_ibu }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Pekerjaan:</strong><br>
                                                {{ $pendaftaran->pekerjaan_ibu }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Dokumen -->
                            @if($pendaftaran->foto_siswa || $pendaftaran->dokumen_pendukung)
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($pendaftaran->foto_siswa)
                                            <div class="mb-3">
                                                <strong>Foto Siswa:</strong><br>
                                                <img src="{{ Storage::url($pendaftaran->foto_siswa) }}" 
                                                     alt="Foto Siswa" 
                                                     class="img-thumbnail" 
                                                     style="max-width: 200px;">
                                            </div>
                                        @endif
                                        
                                        @if($pendaftaran->dokumen_pendukung && count($pendaftaran->dokumen_pendukung) > 0)
                                            <div class="mb-3">
                                                <strong>Dokumen Pendukung:</strong><br>
                                                @foreach($pendaftaran->dokumen_pendukung as $index => $dokumen)
                                                    <a href="{{ Storage::url($dokumen) }}" 
                                                       target="_blank" 
                                                       class="btn btn-outline-primary btn-sm me-2 mb-2">
                                                        <i class="fas fa-file"></i> Dokumen {{ $index + 1 }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <!-- Verifikasi -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Verifikasi Pendaftaran</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('lembaga.penerimaan-siswa.verifikasi', ['lembaga' => $lembaga->id, 'id' => $pendaftaran->id]) }}" 
                                          method="POST">
                                        @csrf
                                        
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-control" id="status" name="status" required>
                                                <option value="pending" {{ $pendaftaran->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="diterima" {{ $pendaftaran->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                                <option value="ditolak" {{ $pendaftaran->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                <option value="menunggu_daftar_ulang" {{ $pendaftaran->status == 'menunggu_daftar_ulang' ? 'selected' : '' }}>Menunggu Daftar Ulang</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="catatan" class="form-label">Catatan</label>
                                            <textarea class="form-control" id="catatan" name="catatan" rows="4" 
                                                      placeholder="Catatan verifikasi...">{{ $pendaftaran->catatan }}</textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-save"></i> Update Status
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Informasi Tambahan -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Informasi</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>ID Pendaftaran:</strong><br>
                                        <small>{{ $pendaftaran->id }}</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <strong>Umur:</strong><br>
                                        {{ $pendaftaran->tanggal_lahir->age }} tahun
                                    </div>

                                    <div class="mb-3">
                                        <strong>Terakhir Update:</strong><br>
                                        <small>{{ $pendaftaran->updated_at->format('d M Y H:i') }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Aksi</h6>
                                </div>
                                <div class="card-body">
                                    <a href="#" class="btn btn-info btn-sm w-100 mb-2" onclick="window.print()">
                                        <i class="fas fa-print"></i> Cetak Detail
                                    </a>
                                    
                                    @if($pendaftaran->status_pendaftaran == 'diterima')
                                        <button type="button" class="btn btn-success btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#daftarSiswaModal">
                                            <i class="fas fa-user-plus"></i> Daftarkan ke Siswa
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Daftarkan ke Siswa -->
<div class="modal fade" id="daftarSiswaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Daftarkan ke Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Siswa {{ $pendaftaran->nama_lengkap }} akan didaftarkan ke sistem siswa dan buku induk.
                </div>
                
                <form action="{{ route('lembaga.penerimaan-siswa.daftar-siswa', ['lembaga' => $lembaga->id, 'id' => $pendaftaran->id]) }}" method="POST" id="daftarSiswaForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Kelas</label>
                        <select class="form-select" name="kelas_id" required>
                            <option value="">Pilih Kelas</option>
                            @if(isset($kelasList))
                                @foreach($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tahun Masuk</label>
                        <input type="number" class="form-control" name="tahun_masuk" 
                               value="{{ date('Y') }}" min="2020" max="{{ date('Y') + 1 }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" name="catatan" rows="3" 
                                  placeholder="Catatan tambahan..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="daftarSiswaForm" class="btn btn-success">
                    <i class="fas fa-user-plus me-1"></i>Daftarkan ke Siswa
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Simple form submission with loading state
document.getElementById('daftarSiswaForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Memproses...';
    submitBtn.disabled = true;
    
    // Allow form to submit normally
    // The loading state will be cleared when page reloads
});
</script>
@endpush

@endsection
