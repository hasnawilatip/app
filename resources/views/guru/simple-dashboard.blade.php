@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ $title }}</div>

                <div class="card-body">
                    <div class="alert alert-success">
                        <h4>Selamat Datang, {{ $user->name }}!</h4>
                        <p>Anda berhasil login sebagai Guru.</p>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Profil</h5>
                                    <p class="card-text">
                                        <strong>Email:</strong> {{ $user->email }}<br>
                                        <strong>Status:</strong> Guru
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Menu Guru</h5>
                                    <div class="list-group">
                                        <a href="#" class="list-group-item list-group-item-action">Manage Nilai</a>
                                        <a href="#" class="list-group-item list-group-item-action">Absensi Siswa</a>
                                        <a href="#" class="list-group-item list-group-item-action">Jadwal Mengajar</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Statistik</h5>
                                    <p class="card-text">
                                        Dashboard guru sederhana telah berhasil dimuat.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                           class="btn btn-danger">
                            Logout
                        </a>
                        
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
