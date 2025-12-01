@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Jadwal Pelajaran</h5>
                <a href="{{ route('lembaga.academic.jadwal-pelajaran.create', ['lembaga' => $lembaga->id]) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    Tambah Jadwal
                </a>
            </div>
            <div class="card-body">
                @if(isset($jadwalGrouped) && $jadwalGrouped->count() > 0)
                    @foreach($hariUrutan as $hari)
                        @if(isset($jadwalGrouped[$hari]))
                        <div class="mb-4">
                            <h6 class="mb-3">
                                <span class="badge bg-primary me-2">{{ $hari }}</span>
                                <span class="text-muted">({{ $jadwalGrouped[$hari]->count() }} jadwal)</span>
                            </h6>
                            
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Jam</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Kelas</th>
                                            <th>Guru</th>
                                            <th>Ruang</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($jadwalGrouped[$hari] as $jadwal)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - 
                                                        {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                                    </span>
                                                </td>
                                                <td>{{ $jadwal->mataPelajaran->nama ?? '-' }}</td>
                                                <td>{{ $jadwal->kelas->nama ?? '-' }}</td>
                                                <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                                                <td>{{ $jadwal->ruang_kelas ?? '-' }}</td>
                                                <td>
                                                    @if($jadwal->status)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-danger">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                            <i class="bx bx-dots-vertical-rounded"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="{{ route('lembaga.academic.jadwal-pelajaran.show', [$lembaga->id, $jadwal->id]) }}">
                                                                <i class="bx bx-show me-1"></i> Detail
                                                            </a>
                                                            <a class="dropdown-item" href="{{ route('lembaga.academic.jadwal-pelajaran.edit', [$lembaga->id, $jadwal->id]) }}">
                                                                <i class="bx bx-edit me-1"></i> Edit
                                                            </a>
                                                            <div class="dropdown-divider"></div>
                                                            <form action="{{ route('lembaga.academic.jadwal-pelajaran.destroy', [$lembaga->id, $jadwal->id]) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                                    <i class="bx bx-trash me-1"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-calendar bx-lg text-muted"></i>
                        </div>
                        <h6 class="mb-1">Belum ada jadwal pelajaran</h6>
                        <p class="text-muted mb-4">Mulai dengan menambahkan jadwal pelajaran pertama</p>
                        <a href="{{ route('lembaga.academic.jadwal-pelajaran.create', $lembaga->id) }}" class="btn btn-primary">
                            <i class="bx bx-plus"></i> Tambah Jadwal
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
