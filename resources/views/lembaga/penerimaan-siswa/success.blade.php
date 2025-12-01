@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h2 class="mb-4 text-success"><i class="bi bi-check-circle-fill"></i> Pendaftaran Berhasil!</h2>
                    <p class="lead">Terima kasih telah mendaftar. Data Anda telah berhasil dikirim dan akan segera diproses oleh admin sekolah.</p>
                    <a href="/" class="btn btn-primary mt-3">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
