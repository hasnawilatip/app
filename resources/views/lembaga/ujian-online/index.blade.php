@extends('layouts.app_sneat_lembaga')

@section('title', 'Ujian Online')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Daftar Ujian Online</h4>
                    <a href="{{ route('lembaga.ujian-online.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Ujian
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Success message akan ditampilkan via SweetAlert -->

                    <!-- Filter Section -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form method="GET" action="{{ route('lembaga.ujian-online.index', ['lembaga' => $lembaga->id]) }}">
                                <div class="input-group">
                                    <select name="status" class="form-control">
                                        <option value="">Semua Status</option>
                                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="submit">Filter</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Table Section -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Durasi</th>
                                    <th>Total Soal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ujianOnlines as $ujian)
                                <tr>
                                    <td>
                                        <strong>{{ $ujian->judul }}</strong>
                                        @if($ujian->deskripsi)
                                            <br><small class="text-muted">{{ Str::limit($ujian->deskripsi, 60) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $ujian->tanggal_mulai->format('d/m/Y H:i') }}</td>
                                    <td>{{ $ujian->tanggal_selesai->format('d/m/Y H:i') }}</td>
                                    <td>{{ $ujian->durasi_menit }} menit</td>
                                    <td>{{ $ujian->total_soal }} soal</td>
                                    <td>
                                        @if($ujian->status == 'draft')
                                            <span class="badge badge-secondary">Draft</span>
                                        @elseif($ujian->status == 'aktif')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-dark">Selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('lembaga.ujian-online.show', ['lembaga' => $lembaga->id, 'ujian_online' => $ujian->id]) }}" 
                                               class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('lembaga.ujian-online.edit', ['lembaga' => $lembaga->id, 'ujian_online' => $ujian->id]) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            @if($ujian->status == 'draft')
                                                <form method="POST" action="{{ route('lembaga.ujian-online.activate', ['lembaga' => $lembaga->id, 'id' => $ujian->id]) }}" 
                                                      style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                </form>
                                            @elseif($ujian->status == 'aktif')
                                                <form method="POST" action="{{ route('lembaga.ujian-online.deactivate', ['lembaga' => $lembaga->id, 'id' => $ujian->id]) }}" 
                                                      style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-secondary btn-sm">
                                                        <i class="fas fa-stop"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form method="POST" action="{{ route('lembaga.ujian-online.destroy', ['lembaga' => $lembaga->id, 'ujian_online' => $ujian->id]) }}" 
                                                  style="display: inline;" 
                                                  onsubmit="return confirm('Yakin ingin menghapus ujian ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada ujian online</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $ujianOnlines->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
