<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- BoxIcons -->
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    
    <style>
        .success-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .success-icon {
            font-size: 5rem;
            color: #28a745;
            animation: bounceIn 1s ease-out;
        }
        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            height: 100%;
            width: 2px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #28a745;
        }
        .timeline-item.pending::before {
            background: #ffc107;
        }
        .timeline-item.future::before {
            background: #dee2e6;
        }
    </style>
</head>
<body>
    <section class="success-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="success-card">
                        <div class="card-body p-5 text-center">
                            <!-- Success Icon -->
                            <div class="mb-4">
                                <i class="bx bx-check-circle success-icon"></i>
                            </div>
                            
                            <!-- Success Message -->
                            <h1 class="h3 text-success mb-3">Pendaftaran Berhasil!</h1>
                            <p class="lead text-muted mb-4">Terima kasih telah mendaftar. Data Anda telah kami terima dan akan segera diproses.</p>
                            
                            @if(session('pendaftaran_id'))
                                <div class="alert alert-info mb-4">
                                    <strong>Nomor Pendaftaran Anda:</strong> 
                                    <span class="badge bg-primary fs-6">#{{ str_pad(session('pendaftaran_id'), 6, '0', STR_PAD_LEFT) }}</span>
                                    <br><small class="text-muted">Simpan nomor ini untuk referensi</small>
                                </div>
                            @endif
                            
                            <!-- Process Timeline -->
                            <div class="row mt-5">
                                <div class="col-md-6">
                                    <h5 class="text-start mb-3">Proses Selanjutnya:</h5>
                                    <div class="timeline text-start">
                                        <div class="timeline-item">
                                            <h6 class="mb-1">Pendaftaran Diterima</h6>
                                            <small class="text-muted">Data pendaftaran telah kami terima</small>
                                        </div>
                                        <div class="timeline-item pending">
                                            <h6 class="mb-1">Verifikasi Dokumen</h6>
                                            <small class="text-muted">Tim kami akan memverifikasi dokumen Anda (1-3 hari kerja)</small>
                                        </div>
                                        <div class="timeline-item future">
                                            <h6 class="mb-1">Pemberitahuan Hasil</h6>
                                            <small class="text-muted">Kami akan menghubungi Anda dengan hasil verifikasi</small>
                                        </div>
                                        <div class="timeline-item future">
                                            <h6 class="mb-1">Daftar Ulang</h6>
                                            <small class="text-muted">Jika diterima, silakan lakukan daftar ulang</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-start mb-3">Informasi Kontak:</h5>
                                    <div class="card bg-light">
                                        <div class="card-body text-start">
                                            <div class="mb-2">
                                                <i class="bx bx-phone text-primary"></i>
                                                <strong> Telepon:</strong><br>
                                                <small class="text-muted">021-123-4567</small>
                                            </div>
                                            <div class="mb-2">
                                                <i class="bx bx-envelope text-primary"></i>
                                                <strong> Email:</strong><br>
                                                <small class="text-muted">pendaftaran@sekolah.com</small>
                                            </div>
                                            <div class="mb-2">
                                                <i class="bx bxl-whatsapp text-success"></i>
                                                <strong> WhatsApp:</strong><br>
                                                <small class="text-muted">0812-3456-7890</small>
                                            </div>
                                            <div>
                                                <i class="bx bx-time text-info"></i>
                                                <strong> Jam Operasional:</strong><br>
                                                <small class="text-muted">Senin - Jumat: 08:00 - 16:00</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Important Notes -->
                            <div class="alert alert-warning mt-4">
                                <h6><i class="bx bx-info-circle"></i> Catatan Penting:</h6>
                                <ul class="text-start mb-0">
                                    <li>Pastikan nomor telepon/WhatsApp Anda aktif untuk komunikasi lebih lanjut</li>
                                    <li>Cek email secara berkala untuk update status pendaftaran</li>
                                    <li>Jika ada pertanyaan, silakan hubungi kami melalui kontak yang tersedia</li>
                                    <li>Proses verifikasi membutuhkan waktu maksimal 3 hari kerja</li>
                                </ul>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-outline-primary me-2">
                                    <i class="bx bx-arrow-back"></i> Kembali
                                </a>
                                <a href="{{ url('/') }}" class="btn btn-primary">
                                    <i class="bx bx-home"></i> Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
