@extends('layouts.app_sneat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Profil Lembaga</h5>
                    <div>
                        <a href="{{ route('profile.edit', $profile->id) }}" class="btn btn-warning">
                            <i class="bx bx-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="text-muted">Data Lembaga</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="200"><strong>NSM</strong></td>
                                    <td>: {{ $profile->nsm }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NPSN</strong></td>
                                    <td>: {{ $profile->npsn }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Lembaga</strong></td>
                                    <td>: {{ $profile->namalembaga }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>: {{ $profile->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No HP</strong></td>
                                    <td>: {{ $profile->nohp }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td>: {{ $profile->alamatlembaga }}</td>
                                </tr>
                            </table>

                            <hr>
                            <h6 class="text-muted">Data Kepala Lembaga</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="200"><strong>Nama Kepala</strong></td>
                                    <td>: {{ $profile->namakepala }}</td>
                                </tr>
                                <tr>
                                    <td><strong>HP Kepala</strong></td>
                                    <td>: {{ $profile->hpkepala }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat Kepala</strong></td>
                                    <td>: {{ $profile->alamatkepala }}</td>
                                </tr>
                                @if($profile->cv)
                                <tr>
                                    <td><strong>CV</strong></td>
                                    <td>: <a href="{{ asset('storage/' . $profile->cv) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-download me-1"></i>Download CV
                                    </a></td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted">Foto Lembaga</h6>
                            @if($profile->foto)
                                <img src="{{ asset('storage/' . $profile->foto) }}" alt="Foto Lembaga" class="img-fluid rounded">
                            @else
                                <div class="bg-light rounded p-4 text-center">
                                    <i class="bx bx-image display-1 text-muted"></i>
                                    <p class="text-muted mt-2">Tidak ada foto</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
