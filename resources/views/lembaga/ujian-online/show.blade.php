@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Ujian Online')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detail Ujian Online</h4>
                    <div>
                        <a href="{{ route('lembaga.ujian-online.edit', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('lembaga.ujian-online.index', ['lembaga' => $lembaga->id]) }}" 
                           class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Success message akan ditampilkan via SweetAlert -->

                    <div class="row">
                        <div class="col-md-8">
                            <!-- Info Ujian -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h6 class="mb-0">Informasi Ujian</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Judul Ujian:</strong><br>
                                                <h5 class="text-primary">{{ $ujianOnline->judul }}</h5>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Durasi:</strong><br>
                                                {{ $ujianOnline->durasi_menit }} menit
                                            </div>
                                            <div class="mb-3">
                                                <strong>Total Soal:</strong><br>
                                                {{ $ujianOnline->total_soal }} soal
                                            </div>
                                            <div class="mb-3">
                                                <strong>Nilai Minimum:</strong><br>
                                                {{ $ujianOnline->nilai_minimum ?? 'Tidak ditentukan' }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Tanggal Mulai:</strong><br>
                                                {{ $ujianOnline->tanggal_mulai->format('d M Y H:i') }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Tanggal Selesai:</strong><br>
                                                {{ $ujianOnline->tanggal_selesai->format('d M Y H:i') }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Status:</strong><br>
                                                @if($ujianOnline->status == 'draft')
                                                    <span class="badge bg-secondary">Draft</span>
                                                @elseif($ujianOnline->status == 'published')
                                                    <span class="badge bg-success">Published</span>
                                                @elseif($ujianOnline->status == 'archived')
                                                    <span class="badge bg-dark">Archived</span>
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <strong>Acak Soal:</strong><br>
                                                {{ $ujianOnline->acak_soal ? 'Ya' : 'Tidak' }}
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($ujianOnline->deskripsi)
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <strong>Deskripsi:</strong><br>
                                                    <div class="border p-3 bg-light rounded">
                                                        {{ $ujianOnline->deskripsi }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if($ujianOnline->instruksi)
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <strong>Instruksi:</strong><br>
                                                    <div class="border p-3 bg-info bg-opacity-10 rounded">
                                                        {!! nl2br(e($ujianOnline->instruksi)) !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Soal-soal -->
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">Soal Ujian</h6>
                                    <a href="{{ route('lembaga.ujian-online.soal.index', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-cog"></i> Management Soal
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <div class="border rounded p-3">
                                                <h4 class="text-primary mb-0">{{ $ujianOnline->getTotalSoalTersedia() }}</h4>
                                                <small class="text-muted">Soal Tersedia</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border rounded p-3">
                                                <h4 class="text-warning mb-0">{{ $ujianOnline->total_soal }}</h4>
                                                <small class="text-muted">Target Soal</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border rounded p-3">
                                                <h4 class="text-info mb-0">{{ $ujianOnline->getTotalSoalTersedia() > 0 ? number_format(($ujianOnline->getTotalSoalTersedia() / $ujianOnline->total_soal) * 100, 1) : 0 }}%</h4>
                                                <small class="text-muted">Progress</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($ujianOnline->getTotalSoalTersedia() < $ujianOnline->total_soal)
                                        <div class="alert alert-warning mt-3">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Masih membutuhkan {{ $ujianOnline->total_soal - $ujianOnline->getTotalSoalTersedia() }} soal lagi.
                                            <a href="{{ route('lembaga.ujian-online.soal.index', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                                               class="alert-link">Kelola soal sekarang</a>
                                        </div>
                                    @else
                                        <div class="alert alert-success mt-3">
                                            <i class="fas fa-check-circle"></i>
                                            Ujian sudah siap! Semua soal telah tersedia.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Statistik Peserta -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Statistik Peserta</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-primary mb-0">0</h4>
                                                <small class="text-muted">Total Peserta</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-success mb-0">0</h4>
                                                <small class="text-muted">Sudah Selesai</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-warning mb-0">0</h4>
                                                <small class="text-muted">Sedang Mengerjakan</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-info mb-0">0</h4>
                                                <small class="text-muted">Rata-rata Nilai</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Status Card -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Informasi Ujian</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Tampilkan Hasil:</strong><br>
                                        {{ $ujianOnline->tampilkan_hasil_langsung ? 'Langsung' : 'Setelah selesai' }}
                                    </div>

                                    <div class="mb-3">
                                        <strong>Kelas yang Diizinkan:</strong><br>
                                        @if($ujianOnline->kelas_yang_diizinkan && count($ujianOnline->kelas_yang_diizinkan) > 0)
                                            @foreach($ujianOnline->kelas_yang_diizinkan as $kelasId)
                                                <span class="badge bg-primary me-1 mb-1">
                                                    {{ $kelasNames[$kelasId] ?? 'Kelas ' . $kelasId }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">
                                                <i class="fas fa-users"></i> Semua kelas diizinkan
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <strong>Dibuat:</strong><br>
                                        <small>{{ $ujianOnline->created_at->format('d M Y H:i') }}</small>
                                    </div>

                                    <div class="mb-3">
                                        <strong>Terakhir Update:</strong><br>
                                        <small>{{ $ujianOnline->updated_at->format('d M Y H:i') }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Aksi</h6>
                                </div>
                                <div class="card-body">
                                    <!-- Management Soal Button -->
                                    <a href="{{ route('lembaga.ujian-online.soal.index', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                                       class="btn btn-primary btn-sm w-100 mb-2">
                                        <i class="bx bx-list-ul"></i> Management Soal
                                        <span class="badge bg-light text-dark ms-1">{{ $ujianOnline->getTotalSoalTersedia() }}/{{ $ujianOnline->total_soal }}</span>
                                    </a>

                                    @if($ujianOnline->status == 'draft')
                                        <form method="POST" action="#" 
                                              class="mb-2" onsubmit="return false;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100" disabled>
                                                <i class="fas fa-play"></i> Publish Ujian (Coming Soon)
                                            </button>
                                        </form>
                                    @elseif($ujianOnline->status == 'published')
                                        <form method="POST" action="#" 
                                              class="mb-2" onsubmit="return false;">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-sm w-100" disabled>
                                                <i class="fas fa-archive"></i> Archive Ujian (Coming Soon)
                                            </button>
                                        </form>
                                    @endif

                                    <a href="#" class="btn btn-info btn-sm w-100 mb-2 disabled" onclick="return false;">
                                        <i class="fas fa-chart-bar"></i> Lihat Hasil (Coming Soon)
                                    </a>

                                    <a href="#" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="window.print()">
                                        <i class="fas fa-print"></i> Cetak Soal
                                    </a>

                                    <form method="POST" action="{{ route('lembaga.ujian-online.destroy', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                                          onsubmit="return confirm('Yakin ingin menghapus ujian ini? Data tidak dapat dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm w-100">
                                            <i class="fas fa-trash"></i> Hapus Ujian
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Link Ujian -->
                            @if($ujianOnline->status == 'published')
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Link Ujian</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <label class="form-label">URL Ujian:</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" 
                                                       value="{{ url('/ujian/' . $ujianOnline->id) }}" 
                                                       id="ujianUrl" readonly>
                                                <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            Bagikan link ini kepada siswa untuk mengakses ujian.
                                        </small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyToClipboard() {
    const urlInput = document.getElementById('ujianUrl');
    urlInput.select();
    urlInput.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(urlInput.value);
    
    // Show success message
    const button = event.target;
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i>';
    button.classList.remove('btn-outline-secondary');
    button.classList.add('btn-success');
    
    setTimeout(() => {
        button.innerHTML = originalHtml;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-secondary');
    }, 2000);
}
</script>
@endpush
@endsection
