@extends('layouts.app_sneat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Profil Lembaga</h5>
                    <a href="{{ route('profile.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i>Buat Profil Baru
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($profiles->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NSM</th>
                                        <th>NPSN</th>
                                        <th>Nama Lembaga</th>
                                        <th>Email</th>
                                        <th>No HP</th>
                                        <th>Nama Kepala</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($profiles as $key => $profile)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $profile->nsm }}</td>
                                        <td>{{ $profile->npsn }}</td>
                                        <td>{{ $profile->namalembaga }}</td>
                                        <td>{{ $profile->email }}</td>
                                        <td>{{ $profile->nohp }}</td>
                                        <td>{{ $profile->namakepala }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('profile.show', $profile->id) }}">
                                                        <i class="bx bx-show me-1"></i> Lihat Detail
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('profile.edit', $profile->id) }}">
                                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                                    </a>
                                                    <form action="{{ route('profile.destroy', $profile->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus profil ini?')">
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
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-folder-open display-1 text-muted"></i>
                            <h5 class="mt-3">Belum ada profil lembaga</h5>
                            <p class="text-muted">Silakan buat profil lembaga terlebih dahulu.</p>
                            <a href="{{ route('profile.create') }}" class="btn btn-primary">
                                <i class="bx bx-plus me-1"></i>Buat Profil Baru
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection