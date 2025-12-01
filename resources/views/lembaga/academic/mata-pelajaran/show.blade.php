@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Mata Pelajaran</h5>
                <div>
                    <a href="{{ route('lembaga.academic.mata-pelajaran.edit', [$lembaga->id, $mataPelajaran->id]) }}" class="btn btn-warning btn-sm">
                        <i class="bx bx-edit"></i> Edit
                    </a>
                    <a href="{{ route('lembaga.academic.mata-pelajaran.index', $lembaga->id) }}" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="200">Nama Mata Pelajaran:</td>
                                <td>{{ $mataPelajaran->nama }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kode:</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $mataPelajaran->kode }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tingkat:</td>
                                <td>{{ $lembaga->tingkat_names[$mataPelajaran->tingkat] ?? "Tingkat {$mataPelajaran->tingkat}" }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kelompok:</td>
                                <td>
                                    @if($mataPelajaran->kelompok == 'Wajib')
                                        <span class="badge bg-primary">{{ $mataPelajaran->kelompok }}</span>
                                    @elseif($mataPelajaran->kelompok == 'Pilihan')
                                        <span class="badge bg-warning">{{ $mataPelajaran->kelompok }}</span>
                                    @else
                                        <span class="badge bg-info">{{ $mataPelajaran->kelompok }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status:</td>
                                <td>
                                    @if($mataPelajaran->status)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Lembaga:</td>
                                <td>{{ $mataPelajaran->lembaga->nama_lengkap }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="200">Dibuat pada:</td>
                                <td>{{ $mataPelajaran->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Terakhir diupdate:</td>
                                <td>{{ $mataPelajaran->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
