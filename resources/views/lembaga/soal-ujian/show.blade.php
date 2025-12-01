@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Soal - ' . $ujianOnline->judul)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Detail Soal #{{ $soalUjian->urutan }}</h4>
                        <div>
                            <a href="{{ route('lembaga.ujian-online.soal.edit', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soalUjian->id]) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="bx bx-edit"></i> Edit
                            </a>
                            <a href="{{ route('lembaga.ujian-online.soal.index', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                               class="btn btn-secondary btn-sm">
                                <i class="bx bx-arrow-back"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <strong>Ujian:</strong> {{ $ujianOnline->judul }}
                        </small>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Pertanyaan -->
                            <div class="mb-4">
                                <h5 class="text-primary">Pertanyaan:</h5>
                                <div class="border rounded p-3 bg-light">
                                    <p class="mb-0 fs-6">{{ $soalUjian->pertanyaan }}</p>
                                </div>
                            </div>

                            <!-- Gambar (jika ada) -->
                            @if($soalUjian->gambar)
                                <div class="mb-4">
                                    <h6 class="text-secondary">Gambar Pendukung:</h6>
                                    <div class="border rounded p-3">
                                        <img src="{{ Storage::url($soalUjian->gambar) }}" alt="Gambar Soal" class="img-fluid rounded">
                                    </div>
                                </div>
                            @endif

                            <!-- Jawaban berdasarkan tipe soal -->
                            @if($soalUjian->tipe_soal === 'pilihan_ganda')
                                <div class="mb-4">
                                    <h6 class="text-secondary">Pilihan Jawaban:</h6>
                                    <div class="border rounded p-3">
                                        @foreach($soalUjian->getPilihanJawabanFormatted() as $index => $pilihan)
                                            <div class="mb-2 d-flex align-items-center">
                                                <span class="badge {{ $soalUjian->jawaban_benar == $index ? 'bg-success' : 'bg-secondary' }} me-2">
                                                    {{ $pilihan['key'] }}
                                                </span>
                                                <span class="{{ $soalUjian->jawaban_benar == $index ? 'fw-bold text-success' : '' }}">
                                                    {{ $pilihan['text'] }}
                                                    @if($soalUjian->jawaban_benar == $index)
                                                        <i class="bx bx-check-circle text-success ms-1"></i>
                                                    @endif
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-success">
                                            <i class="bx bx-check-circle"></i> 
                                            Jawaban benar: <strong>{{ $soalUjian->getJawabanBenarFormatted() }}</strong>
                                        </small>
                                    </div>
                                </div>
                            @elseif($soalUjian->tipe_soal === 'benar_salah')
                                <div class="mb-4">
                                    <h6 class="text-secondary">Tipe: Benar/Salah</h6>
                                    <div class="border rounded p-3">
                                        <div class="d-flex align-items-center">
                                            <span class="badge {{ $soalUjian->jawaban_benar === 'benar' ? 'bg-success' : 'bg-secondary' }} me-2">
                                                Benar
                                            </span>
                                            <span class="badge {{ $soalUjian->jawaban_benar === 'salah' ? 'bg-danger' : 'bg-secondary' }} me-2">
                                                Salah
                                            </span>
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-success">
                                                <i class="bx bx-check-circle"></i> 
                                                Jawaban benar: <strong>{{ ucfirst($soalUjian->jawaban_benar) }}</strong>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @elseif($soalUjian->tipe_soal === 'essay')
                                <div class="mb-4">
                                    <h6 class="text-secondary">Tipe: Essay</h6>
                                    @if($soalUjian->jawaban_benar)
                                        <div class="mb-3">
                                            <h6 class="text-secondary">Kunci Jawaban/Pedoman Penilaian:</h6>
                                            <div class="border rounded p-3 bg-light">
                                                <p class="mb-0">{{ $soalUjian->jawaban_benar }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="bx bx-info-circle"></i> 
                                            Tidak ada kunci jawaban yang ditentukan. Penilaian akan dilakukan secara manual.
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Penjelasan -->
                            @if($soalUjian->penjelasan)
                                <div class="mb-4">
                                    <h6 class="text-secondary">Penjelasan/Pembahasan:</h6>
                                    <div class="border rounded p-3 bg-info bg-opacity-10">
                                        <p class="mb-0">{{ $soalUjian->penjelasan }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <!-- Info Soal -->
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-title">Informasi Soal</h6>
                                    <div class="mb-2">
                                        <strong>Urutan:</strong><br>
                                        <span class="badge bg-primary">#{{ $soalUjian->urutan }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Tipe Soal:</strong><br>
                                        @if($soalUjian->tipe_soal == 'pilihan_ganda')
                                            <span class="badge bg-success">Pilihan Ganda</span>
                                        @elseif($soalUjian->tipe_soal == 'essay')
                                            <span class="badge bg-info">Essay</span>
                                        @else
                                            <span class="badge bg-warning">Benar/Salah</span>
                                        @endif
                                    </div>
                                    <div class="mb-2">
                                        <strong>Bobot Nilai:</strong><br>
                                        <span class="fs-5 fw-bold text-primary">{{ $soalUjian->bobot_nilai }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Status:</strong><br>
                                        @if($soalUjian->status)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Non-aktif</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Info Ujian -->
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-title">Info Ujian</h6>
                                    <small class="text-muted">
                                        <strong>Judul:</strong> {{ $ujianOnline->judul }}<br>
                                        <strong>Total Soal:</strong> {{ $ujianOnline->getTotalSoalTersedia() }}/{{ $ujianOnline->total_soal }}<br>
                                        <strong>Durasi:</strong> {{ $ujianOnline->durasi_menit }} menit<br>
                                        <strong>Status:</strong> 
                                        <span class="badge bg-{{ $ujianOnline->status == 'published' ? 'success' : ($ujianOnline->status == 'draft' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($ujianOnline->status) }}
                                        </span>
                                    </small>
                                </div>
                            </div>

                            <!-- Timestamp -->
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Timeline</h6>
                                    <small class="text-muted">
                                        <strong>Dibuat:</strong><br>
                                        {{ $soalUjian->created_at->format('d M Y H:i') }}
                                        <br><br>
                                        <strong>Terakhir diupdate:</strong><br>
                                        {{ $soalUjian->updated_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                        <a href="{{ route('lembaga.ujian-online.soal.index', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                           class="btn btn-secondary">
                            <i class="bx bx-list-ul"></i> Daftar Soal
                        </a>
                        <div>
                            <a href="{{ route('lembaga.ujian-online.soal.edit', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soalUjian->id]) }}" 
                               class="btn btn-warning">
                                <i class="bx bx-edit"></i> Edit Soal
                            </a>
                            <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                <i class="bx bx-trash"></i> Hapus Soal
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
                <p>Apakah Anda yakin ingin menghapus soal ini?</p>
                <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('lembaga.ujian-online.soal.destroy', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soalUjian->id]) }}" 
                      style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete() {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}
</script>
@endpush
@endsection
