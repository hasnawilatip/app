@extends('layouts.homepage')

@section('title', $lembaga->nama . ' - ' . config('app.name'))
@section('description', 'Profil lengkap ' . $lembaga->nama . ' - ' . $lembagaStats['jenjang']['name'])

@section('content')
<!-- Breadcrumb -->
<section class="py-4 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('homepage') }}" class="text-decoration-none">Beranda</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('homepage') }}#lembaga" class="text-decoration-none">Lembaga</a>
                </li>
                <li class="breadcrumb-item active">{{ $lembaga->nama }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Lembaga Header -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-3">
                    <h1 class="fw-bold me-3 mb-0">{{ $lembaga->nama }}</h1>
                    <span class="badge bg-{{ $lembagaStats['jenjang']['color'] }} fs-6 px-3 py-2">
                        {{ $lembagaStats['jenjang']['level'] }}
                    </span>
                </div>
                <p class="lead text-muted mb-4">{{ $lembagaStats['jenjang']['name'] }}</p>
                
                <!-- Quick Stats -->
                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h4 class="fw-bold text-primary mb-1">{{ $lembagaStats['total_siswa'] }}</h4>
                            <small class="text-muted">Total Siswa</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h4 class="fw-bold text-success mb-1">{{ $lembagaStats['total_guru'] }}</h4>
                            <small class="text-muted">Guru & Staff</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h4 class="fw-bold text-info mb-1">{{ $lembagaStats['total_kelas'] }}</h4>
                            <small class="text-muted">Total Kelas</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h4 class="fw-bold text-warning mb-1">
                                {{ $lembagaStats['total_kelas'] > 0 ? round($lembagaStats['total_siswa'] / $lembagaStats['total_kelas']) : 0 }}
                            </h4>
                            <small class="text-muted">Rata-rata/Kelas</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 text-lg-end">
                <div class="bg-light rounded-3 p-4">
                    <h5 class="fw-bold mb-3">Informasi Kontak</h5>
                    @if(config('app.alamat'))
                        <p class="mb-2">
                            <i class="bx bx-map text-primary me-2"></i>
                            {{ config('app.alamat') }}
                        </p>
                    @endif
                    @if(config('app.telepon'))
                        <p class="mb-2">
                            <i class="bx bx-phone text-success me-2"></i>
                            {{ config('app.telepon') }}
                        </p>
                    @endif
                    @if(config('app.email'))
                        <p class="mb-0">
                            <i class="bx bx-envelope text-info me-2"></i>
                            {{ config('app.email') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kelas Information -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-4">Struktur Kelas</h2>
        
        @if(count($kelasData) > 0)
            <div class="row g-4">
                @foreach($kelasData as $kelas)
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 h-100">
                            <div class="card-body text-center p-4">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 60px; height: 60px;">
                                    <i class="bx bx-home text-primary" style="font-size: 1.5rem;"></i>
                                </div>
                                <h5 class="fw-bold mb-2">{{ $kelas['nama'] }}</h5>
                                @if($kelas['tingkat'])
                                    <p class="text-muted mb-3">Tingkat {{ $kelas['tingkat'] }}</p>
                                @endif
                                <div class="bg-light rounded-2 p-3">
                                    <h4 class="fw-bold text-primary mb-1">{{ $kelas['jumlah_siswa'] }}</h4>
                                    <small class="text-muted">Siswa</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bx bx-home display-1 text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada data kelas</h4>
                <p class="text-muted">Data kelas akan segera ditampilkan</p>
            </div>
        @endif
    </div>
</section>

<!-- Achievements Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Prestasi & Pencapaian</h2>
                
                @if(count($achievements) > 0)
                    @foreach($achievements as $achievement)
                        <div class="achievement-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $achievement['title'] }}</h6>
                                    <small class="text-muted">{{ date('d F Y', strtotime($achievement['date'])) }}</small>
                                </div>
                                <i class="bx bx-trophy text-warning" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-trophy display-4 text-muted mb-3"></i>
                        <p class="text-muted">Prestasi akan segera ditampilkan</p>
                    </div>
                @endif
            </div>
            
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Fasilitas</h2>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-2">
                            <i class="bx bx-book text-primary me-3" style="font-size: 1.5rem;"></i>
                            <span>Perpustakaan</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-2">
                            <i class="bx bx-desktop text-info me-3" style="font-size: 1.5rem;"></i>
                            <span>Lab Komputer</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-2">
                            <i class="bx bx-football text-success me-3" style="font-size: 1.5rem;"></i>
                            <span>Lapangan Olahraga</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-2">
                            <i class="bx bx-home-heart text-warning me-3" style="font-size: 1.5rem;"></i>
                            <span>Mushola</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-2">
                            <i class="bx bx-food-menu text-danger me-3" style="font-size: 1.5rem;"></i>
                            <span>Kantin Sehat</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-2">
                            <i class="bx bx-health text-secondary me-3" style="font-size: 1.5rem;"></i>
                            <span>UKS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Tertarik Bergabung?</h2>
        <p class="lead mb-4">
            Daftarkan putra-putri Anda untuk mendapatkan pendidikan terbaik di {{ $lembaga->nama }}
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            @if(config('app.telepon'))
                <a href="tel:{{ config('app.telepon') }}" class="btn btn-warning btn-lg">
                    <i class="bx bx-phone me-2"></i>Hubungi Kami
                </a>
            @endif
            <a href="{{ route('homepage') }}" class="btn btn-outline-light btn-lg">
                <i class="bx bx-arrow-back me-2"></i>Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Add fade-in animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all cards and achievement items
    document.querySelectorAll('.card, .achievement-item').forEach(element => {
        if (!element.style.opacity) {
            element.style.opacity = '0';
            element.style.transform = 'translateY(20px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(element);
        }
    });
</script>
@endpush
