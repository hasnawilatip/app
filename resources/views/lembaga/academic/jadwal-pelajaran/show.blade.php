@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Jadwal Pelajaran</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('lembaga.academic.jadwal-pelajaran.edit', [$lembaga->id, $jadwal->id]) }}" class="btn btn-warning">
                        <i class="bx bx-edit me-1"></i>
                        Edit
                    </a>
                    <a href="{{ route('lembaga.academic.jadwal-pelajaran.index', $lembaga->id) }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">Kelas:</td>
                                <td>{{ $jadwal->kelas->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Mata Pelajaran:</td>
                                <td>{{ $jadwal->mataPelajaran->full_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Guru:</td>
                                <td>                                                <strong>{{ $jadwal->guru->nama ?? 'Belum ditetapkan' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Hari:</td>
                                <td>
                                    <span class="badge bg-primary">{{ $jadwal->hari }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">Jam Mulai:</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $jadwal->jam_mulai ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') : '-' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jam Selesai:</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $jadwal->jam_selesai ? \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') : '-' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Ruang Kelas:</td>
                                <td>{{ $jadwal->ruang_kelas ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status:</td>
                                <td>
                                    @if($jadwal->status)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">Dibuat:</td>
                                <td>{{ $jadwal->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Diupdate:</td>
                                <td>{{ $jadwal->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('lembaga.academic.jadwal-pelajaran.edit', [$lembaga->id, $jadwal->id]) }}" class="btn btn-warning">
                                <i class="bx bx-edit me-1"></i>
                                Edit Jadwal
                            </a>
                            <form action="{{ route('lembaga.academic.jadwal-pelajaran.destroy', [$lembaga->id, $jadwal->id]) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    <i class="bx bx-trash me-1"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
