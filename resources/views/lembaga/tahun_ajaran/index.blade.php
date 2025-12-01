@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Tahun Ajaran - {{ $lembaga->nama }}</h5>
        <a href="{{ route('lembaga.academic.tahun-ajaran.create', ['lembaga' => request()->route('lembaga')]) }}" class="btn btn-primary">Tambah Tahun Ajaran</a>
    </div>
    <div class="card-body">
        @if($tahunAjaranList->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tahun</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tahunAjaranList as $index => $tahunAjaran)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tahunAjaran->nama }}</td>
                    <td>{{ $tahunAjaran->tanggal_mulai->format('d/m/Y') }}</td>
                    <td>{{ $tahunAjaran->tanggal_selesai->format('d/m/Y') }}</td>
                    <td>
                        @if($tahunAjaran->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('lembaga.academic.tahun-ajaran.show', ['lembaga' => request()->route('lembaga'), 'tahun_ajaran' => $tahunAjaran->id]) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('lembaga.academic.tahun-ajaran.edit', ['lembaga' => request()->route('lembaga'), 'tahun_ajaran' => $tahunAjaran->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('lembaga.academic.tahun-ajaran.destroy', ['lembaga' => request()->route('lembaga'), 'tahun_ajaran' => $tahunAjaran->id]) }}" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus tahun ajaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info">
            <i class="bx bx-info-circle"></i>
            Belum ada data tahun ajaran. <a href="{{ route('lembaga.academic.tahun-ajaran.create', ['lembaga' => request()->route('lembaga')]) }}">Tambah tahun ajaran pertama</a>.
        </div>
        @endif
    </div>
</div>
@endsection
