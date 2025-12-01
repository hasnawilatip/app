@extends('layouts.app_sneat_lembaga')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Semester - {{ $lembaga->nama }}</h5>
        <a href="{{ route('lembaga.academic.semester.create', ['lembaga' => request()->route('lembaga')]) }}" class="btn btn-primary">Tambah Semester</a>
    </div>
    <div class="card-body">
        @if($semesterList->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tahun Ajaran</th>
                    <th>Semester</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($semesterList as $index => $semester)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $semester->tahunAjaran->nama }}</td>
                    <td>{{ $semester->nama }}</td>
                    <td>{{ $semester->tanggal_mulai->format('d/m/Y') }}</td>
                    <td>{{ $semester->tanggal_selesai->format('d/m/Y') }}</td>
                    <td>
                        @if($semester->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('lembaga.academic.semester.show', ['lembaga' => request()->route('lembaga'), 'semester' => $semester->id]) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('lembaga.academic.semester.edit', ['lembaga' => request()->route('lembaga'), 'semester' => $semester->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('lembaga.academic.semester.destroy', ['lembaga' => request()->route('lembaga'), 'semester' => $semester->id]) }}" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus semester ini?')">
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
            Belum ada data semester. <a href="{{ route('lembaga.academic.semester.create', ['lembaga' => request()->route('lembaga')]) }}">Tambah semester pertama</a>.
        </div>
        @endif
    </div>
</div>
@endsection
