@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                @php
                    $role = $role ?? request('role');
                    $roleInfo = [
                        'superadmin' => [
                            'title' => 'Login Super Admin',
                            'description' => 'Akses penuh ke seluruh sistem',
                            'icon' => 'bx-crown',
                            'color' => 'danger'
                        ],
                        'yayasan' => [
                            'title' => 'Login Admin Yayasan',
                            'description' => 'Manajemen data yayasan',
                            'icon' => 'bx-buildings',
                            'color' => 'primary'
                        ],
                        'lembaga' => [
                            'title' => 'Login Admin Lembaga',
                            'description' => 'Manajemen data lembaga',
                            'icon' => 'bx-school',
                            'color' => 'success'
                        ],
                        'wali' => [
                            'title' => 'Login Wali Murid',
                            'description' => 'Portal informasi siswa',
                            'icon' => 'bx-user-check',
                            'color' => 'warning'
                        ],
                        'siswa' => [
                            'title' => 'Login Siswa',
                            'description' => 'Portal pembelajaran siswa',
                            'icon' => 'bx-user',
                            'color' => 'info'
                        ]
                    ];
                    $currentRole = $roleInfo[$role] ?? null;
                @endphp
                
                <div class="card-header text-center">
                    @if($currentRole)
                        <div class="login-role-header mb-3">
                            <div class="role-icon bg-{{ $currentRole['color'] }} text-white mx-auto mb-3">
                                <i class="bx {{ $currentRole['icon'] }}"></i>
                            </div>
                            <h4 class="mb-2">{{ $currentRole['title'] }}</h4>
                            <p class="text-muted mb-0">{{ $currentRole['description'] }}</p>
                        </div>
                    @else
                        <h4>{{ __('Login') }}</h4>
                    @endif
                </div>

                <div class="card-body">
                    @if($currentRole)
                        <div class="alert alert-{{ $currentRole['color'] }} alert-dismissible fade show" role="alert">
                            <i class="bx {{ $currentRole['icon'] }} me-2"></i>
                            <strong>Portal {{ $currentRole['title'] }}</strong>
                            <br><small>Masukkan kredensial yang sesuai dengan akses {{ strtolower(str_replace('Login ', '', $currentRole['title'])) }}</small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        @if($role)
                            <input type="hidden" name="role" value="{{ $role }}">
                        @endif

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-{{ $currentRole['color'] ?? 'primary' }}">
                                    <i class="bx bx-log-in me-2"></i>
                                    @if($currentRole)
                                        {{ $currentRole['title'] }}
                                    @else
                                        {{ __('Login') }}
                                    @endif
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        
                        @if($currentRole)
                        <hr>
                        <div class="row">
                            <div class="col-md-8 offset-md-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bx bx-refresh me-1"></i>
                                        Ganti Akses
                                    </a>
                                    <a href="{{ route('homepage') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bx bx-home me-1"></i>
                                        Kembali ke Beranda
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
