@extends('layouts.app_sneat_lembaga')

@section('title', 'Detail Guru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bx bx-user me-2"></i>
                        Detail Data Guru
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('lembaga.users.guru.edit', [$lembaga->id, $guru->id]) }}" class="btn btn-warning">
                            <i class="bx bx-edit me-1"></i>
                            Edit
                        </a>
                        <a href="{{ route('lembaga.users.guru.index', $lembaga->id) }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Data Personal -->
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Data Personal</h6>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">Nama Lengkap:</td>
                                    <td>{{ $guru->name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Email:</td>
                                    <td>{{ $guru->email }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">No. Telepon:</td>
                                    <td>{{ $guru->guruProfile->phone ?? $guru->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jenis Kelamin:</td>
                                    <td>
                                        @if(($guru->guruProfile->jenis_kelamin ?? $guru->jenis_kelamin) == 'L')
                                            <span class="badge bg-primary">Laki-laki</span>
                                        @elseif(($guru->guruProfile->jenis_kelamin ?? $guru->jenis_kelamin) == 'P')
                                            <span class="badge bg-info">Perempuan</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Alamat:</td>
                                    <td>{{ $guru->guruProfile->alamat ?? $guru->alamat ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        @if($guru->status)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Data Kepegawaian -->
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Data Kepegawaian</h6>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">NIP:</td>
                                    <td>{{ $guru->guruProfile->nip ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">NUPTK:</td>
                                    <td>{{ $guru->guruProfile->nuptk ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jabatan:</td>
                                    <td>{{ $guru->guruProfile->jabatan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status Kepegawaian:</td>
                                    <td>
                                        @if($guru->guruProfile && $guru->guruProfile->status_kepegawaian)
                                            <span class="badge bg-secondary">{{ $guru->guruProfile->status_kepegawaian }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Mulai Tugas:</td>
                                    <td>{{ $guru->guruProfile && $guru->guruProfile->tanggal_mulai_tugas ? $guru->guruProfile->tanggal_mulai_tugas->format('d M Y') : '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Lembaga:</td>
                                    <td>{{ $lembaga->nama }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Mata Pelajaran:</td>
                                    <td>
                                        @if($guru->guruProfile && $guru->guruProfile->jadwalPelajarans->count() > 0)
                                            @php
                                                $mataPelajarans = $guru->guruProfile->jadwalPelajarans->pluck('mataPelajaran.nama')->unique();
                                            @endphp
                                            @foreach($mataPelajarans as $mapel)
                                                <span class="badge bg-primary me-1 mb-1">{{ $mapel }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">Belum ada jadwal mengajar</span>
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
                                    <td>{{ $guru->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Diupdate:</td>
                                    <td>{{ $guru->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('lembaga.users.guru.edit', [$lembaga->id, $guru->id]) }}" class="btn btn-warning">
                                    <i class="bx bx-edit me-1"></i>
                                    Edit Data
                                </a>
                                <form action="{{ route('lembaga.users.guru.destroy', [$lembaga->id, $guru->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data guru ini?')">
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
</div>
@endsection
