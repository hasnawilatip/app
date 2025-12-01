@extends('layouts.app_sneat_lembaga')

@section('title', 'Management Soal Ujian')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Management Soal: {{ $ujianOnline->judul }}</h4>
                    <div>
                        <a href="{{ route('lembaga.ujian-online.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                           class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Alert Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('import_errors'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>Peringatan Import:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach(session('import_errors') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="btn-group me-2" role="group">
                                <a href="{{ route('lembaga.ujian-online.soal.create', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Tambah Soal Baru
                                </a>
                            </div>
                            
                            <div class="btn-group me-2" role="group">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                                    <i class="fas fa-upload"></i> Import Soal
                                </button>
                                <a href="{{ route('lembaga.ujian-online.soal.template', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                                   class="btn btn-outline-success">
                                    <i class="fas fa-download"></i> Download Template
                                </a>
                            </div>
                            
                            @if($soalList->count() > 1)
                            <button type="button" class="btn btn-warning" onclick="toggleReorder()">
                                <i class="fas fa-sort"></i> <span id="reorderText">Atur Urutan</span>
                            </button>
                            @endif
                        </div>
                    </div>

                    <!-- Info Bar -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Total Soal:</strong> {{ $soalList->count() }}/{{ $ujianOnline->total_soal }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Total Nilai:</strong> {{ $soalList->sum('bobot_nilai') }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Status Ujian:</strong> 
                                        <span class="badge bg-{{ $ujianOnline->status == 'published' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($ujianOnline->status) }}
                                        </span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Progress:</strong> 
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ $ujianOnline->total_soal > 0 ? ($soalList->count() / $ujianOnline->total_soal) * 100 : 0 }}%">
                                                {{ $ujianOnline->total_soal > 0 ? round(($soalList->count() / $ujianOnline->total_soal) * 100) : 0 }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Soal -->
                    @if($soalList->count() > 0)
                        <div id="soalContainer">
                            @foreach($soalList as $index => $soal)
                                <div class="card mb-3 soal-item" data-soal-id="{{ $soal->id }}">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="reorder-handle me-3" style="display: none; cursor: move;">
                                                <i class="fas fa-grip-vertical"></i>
                                            </div>
                                            <h6 class="mb-0">
                                                Soal #{{ $index + 1 }} 
                                                <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $soal->tipe_soal)) }}</span>
                                                <span class="badge bg-info">{{ $soal->bobot_nilai }} Poin</span>
                                            </h6>
                                        </div>
                                        <div class="action-buttons">
                                            <a href="{{ route('lembaga.ujian-online.soal.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soal->id]) }}" 
                                               class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('lembaga.ujian-online.soal.edit', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soal->id]) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" 
                                                  action="{{ route('lembaga.ujian-online.soal.destroy', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id, 'soal' => $soal->id]) }}" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong>Pertanyaan:</strong><br>
                                            <div class="border p-2 bg-light rounded">
                                                {!! nl2br(e($soal->pertanyaan)) !!}
                                            </div>
                                        </div>

                                        @if($soal->tipe_soal == 'pilihan_ganda' && $soal->pilihan_jawaban)
                                            <div class="mb-3">
                                                <strong>Pilihan Jawaban:</strong>
                                                <div class="row">
                                                    @foreach($soal->pilihan_jawaban as $key => $pilihan)
                                                        <div class="col-md-6 mb-2">
                                                            <div class="border p-2 rounded {{ $soal->jawaban_benar == $key ? 'bg-success bg-opacity-10 border-success' : '' }}">
                                                                <strong>{{ chr(65 + $key) }}.</strong> {{ $pilihan }}
                                                                @if($soal->jawaban_benar == $key)
                                                                    <i class="fas fa-check text-success ms-2"></i>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @elseif($soal->tipe_soal == 'benar_salah')
                                            <div class="mb-3">
                                                <strong>Jawaban Benar:</strong>
                                                <span class="badge bg-success">{{ $soal->jawaban_benar == '0' ? 'Benar' : 'Salah' }}</span>
                                            </div>
                                        @else
                                            <div class="mb-3">
                                                <strong>Kunci Jawaban:</strong><br>
                                                <div class="border p-2 bg-success bg-opacity-10 rounded">
                                                    {{ $soal->jawaban_benar }}
                                                </div>
                                            </div>
                                        @endif

                                        @if($soal->penjelasan)
                                            <div class="mb-3">
                                                <strong>Penjelasan:</strong><br>
                                                <div class="border p-2 bg-info bg-opacity-10 rounded">
                                                    {!! nl2br(e($soal->penjelasan)) !!}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Reorder Save Button -->
                        <div id="reorderActions" style="display: none;" class="text-center mt-3">
                            <button type="button" class="btn btn-success" onclick="saveReorder()">
                                <i class="fas fa-save"></i> Simpan Urutan
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="cancelReorder()">
                                <i class="fas fa-times"></i> Batal
                            </button>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-question-circle fa-5x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada soal</h5>
                            <p class="text-muted">Mulai dengan menambah soal baru atau import dari file CSV.</p>
                            <div class="mt-3">
                                <a href="{{ route('lembaga.ujian-online.soal.create', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                                   class="btn btn-primary me-2">
                                    <i class="fas fa-plus"></i> Tambah Soal Pertama
                                </a>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                                    <i class="fas fa-upload"></i> Import Soal
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('lembaga.ujian-online.soal.import', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" 
                  enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Soal dari CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File CSV</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".csv,.txt" required>
                        <div class="form-text">
                            File harus berformat CSV. <a href="{{ route('lembaga.ujian-online.soal.template', ['lembaga' => $lembaga->id, 'ujian_online' => $ujianOnline->id]) }}" target="_blank">Download template</a> untuk format yang benar.
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Format CSV yang didukung:</strong>
                        <ul class="mb-0 mt-2">
                            <li><strong>Pilihan Ganda:</strong> Isi kolom pilihan A-D, jawaban benar berupa A/B/C/D</li>
                            <li><strong>Essay:</strong> Kosongkan kolom pilihan, isi jawaban benar dengan kunci jawaban</li>
                            <li><strong>Benar/Salah:</strong> Jawaban benar berupa "Benar"/"Salah" atau "B"/"S"</li>
                            <li><strong>Isian Singkat:</strong> Kosongkan kolom pilihan, isi jawaban benar</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload"></i> Import Soal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
let sortable = null;
let isReordering = false;

function toggleReorder() {
    if (!isReordering) {
        startReorder();
    } else {
        cancelReorder();
    }
}

function startReorder() {
    isReordering = true;
    document.getElementById('reorderText').textContent = 'Batal Urutan';
    document.getElementById('reorderActions').style.display = 'block';
    
    // Show reorder handles
    document.querySelectorAll('.reorder-handle').forEach(el => {
        el.style.display = 'block';
    });
    
    // Hide action buttons
    document.querySelectorAll('.action-buttons').forEach(el => {
        el.style.display = 'none';
    });
    
    // Initialize sortable
    const container = document.getElementById('soalContainer');
    sortable = Sortable.create(container, {
        handle: '.reorder-handle',
        animation: 150,
        ghostClass: 'sortable-ghost'
    });
}

function cancelReorder() {
    isReordering = false;
    document.getElementById('reorderText').textContent = 'Atur Urutan';
    document.getElementById('reorderActions').style.display = 'none';
    
    // Hide reorder handles
    document.querySelectorAll('.reorder-handle').forEach(el => {
        el.style.display = 'none';
    });
    
    // Show action buttons
    document.querySelectorAll('.action-buttons').forEach(el => {
        el.style.display = 'block';
    });
    
    // Destroy sortable
    if (sortable) {
        sortable.destroy();
        sortable = null;
    }
    
    // Reload page to restore original order
    window.location.reload();
}

function saveReorder() {
    const soalIds = [];
    document.querySelectorAll('.soal-item').forEach(el => {
        soalIds.push(el.getAttribute('data-soal-id'));
    });
    
    fetch('{{ route("lembaga.ujian-online.soal.reorder", ["lembaga" => $lembaga->id, "ujian_online" => $ujianOnline->id]) }}', {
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
        if (data.message) {
            alert('Urutan soal berhasil disimpan!');
            window.location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan urutan!');
    });
}
</script>

<style>
.sortable-ghost {
    opacity: 0.5;
}

.soal-item {
    transition: all 0.3s ease;
}

.reorder-handle:hover {
    color: #007bff;
}
</style>
@endpush
