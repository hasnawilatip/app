<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Siswa Baru - {{ $lembaga->nama }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- BoxIcons -->
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
        }
        .form-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }
        .step-indicator {
            margin-bottom: 30px;
        }
        .step {
            display: inline-block;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            color: #6c757d;
            line-height: 40px;
            text-align: center;
            margin-right: 10px;
            font-weight: bold;
        }
        .step.active {
            background-color: #007bff;
            color: white;
        }
        .step.completed {
            background-color: #28a745;
            color: white;
        }
        .form-step {
            display: none;
        }
        .form-step.active {
            display: block;
        }
        .file-upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .file-upload-area:hover {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        .file-upload-area.dragover {
            border-color: #007bff;
            background-color: #f8f9ff;
        }
        .required-field {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <!-- Alert Messages -->
    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bx bx-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bx bx-error-circle"></i> <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Pendaftaran Siswa Baru</h1>
                    <h2 class="h3 mb-3">{{ $lembaga->nama }}</h2>
                    <p class="lead">Bergabunglah dengan kami untuk masa depan pendidikan yang lebih baik</p>
                    
                    <!-- Info Cards -->
                    <div class="row mt-5">
                        <div class="col-md-4">
                            <div class="card bg-white bg-opacity-10 border-0 text-white">
                                <div class="card-body">
                                    <i class="bx bx-time-five display-6 mb-2"></i>
                                    <h5>Pendaftaran Mudah</h5>
                                    <p class="small">Proses pendaftaran online yang cepat dan mudah</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-white bg-opacity-10 border-0 text-white">
                                <div class="card-body">
                                    <i class="bx bx-check-shield display-6 mb-2"></i>
                                    <h5>Data Aman</h5>
                                    <p class="small">Keamanan data pribadi terjamin</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-white bg-opacity-10 border-0 text-white">
                                <div class="card-body">
                                    <i class="bx bx-support display-6 mb-2"></i>
                                    <h5>Dukungan 24/7</h5>
                                    <p class="small">Tim dukungan siap membantu Anda</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Section -->
    <section class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <!-- Step Indicator -->
                            <div class="step-indicator text-center">
                                <span class="step active" id="step-1">1</span>
                                <span class="step" id="step-2">2</span>
                                <span class="step" id="step-3">3</span>
                                <span class="step" id="step-4">4</span>
                            </div>

                            <!-- Form -->
                            <form id="registrationForm" action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="lembaga_id" value="{{ $lembaga->id }}">

                                <!-- Step 1: Data Pribadi -->
                                <div class="form-step active" id="form-step-1">
                                    <h4 class="mb-4 text-center">Data Pribadi Calon Siswa</h4>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Nama lengkap sesuai dokumen" required>
                                                @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nik" class="form-label">NIK <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik" maxlength="16" value="{{ old('nik') }}" placeholder="16 digit NIK" required>
                                                @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                <div class="form-text">16 digit Nomor Induk Kependudukan</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota/Kabupaten lahir" required>
                                                @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="required-field">*</span></label>
                                                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                                                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="required-field">*</span></label>
                                                <select class="form-control @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value="L" {{ old('jenis_kelamin')=='L'?'selected':'' }}>Laki-laki</option>
                                                    <option value="P" {{ old('jenis_kelamin')=='P'?'selected':'' }}>Perempuan</option>
                                                </select>
                                                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="kelas_tujuan" class="form-label">Kelas Tujuan <span class="required-field">*</span></label>
                                                <select class="form-control @error('kelas_tujuan') is-invalid @enderror" id="kelas_tujuan" name="kelas_tujuan" required>
                                                    <option value="">Pilih Kelas Tujuan</option>
                                                    <option value="Kelas 1" {{ old('kelas_tujuan')=='Kelas 1'?'selected':'' }}>Kelas 1</option>
                                                    <option value="Kelas 2" {{ old('kelas_tujuan')=='Kelas 2'?'selected':'' }}>Kelas 2</option>
                                                    <option value="Kelas 3" {{ old('kelas_tujuan')=='Kelas 3'?'selected':'' }}>Kelas 3</option>
                                                    <option value="Kelas 4" {{ old('kelas_tujuan')=='Kelas 4'?'selected':'' }}>Kelas 4</option>
                                                    <option value="Kelas 5" {{ old('kelas_tujuan')=='Kelas 5'?'selected':'' }}>Kelas 5</option>
                                                    <option value="Kelas 6" {{ old('kelas_tujuan')=='Kelas 6'?'selected':'' }}>Kelas 6</option>
                                                </select>
                                                @error('kelas_tujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="alamat" class="form-label">Alamat Lengkap <span class="required-field">*</span></label>
                                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap sesuai KK" required>{{ old('alamat') }}</textarea>
                                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <!-- Step 2: Data Kontak -->
                                <div class="form-step" id="form-step-2">
                                    <h4 class="mb-4 text-center">Data Kontak</h4>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="no_hp" class="form-label">Nomor HP/WhatsApp <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
                                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                <div class="form-text">Gunakan format: 08xxxxxxxxxx</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Alamat email aktif">
                                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                <div class="form-text">Opsional, untuk komunikasi resmi</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 3: Data Orang Tua -->
                                <div class="form-step" id="form-step-3">
                                    <h4 class="mb-4 text-center">Data Orang Tua/Wali</h4>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-primary">Data Ayah</h6>
                                            <div class="mb-3">
                                                <label for="nama_ayah" class="form-label">Nama Ayah <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('nama_ayah') is-invalid @enderror" id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah') }}" placeholder="Nama ayah kandung" required>
                                                @error('nama_ayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('pekerjaan_ayah') is-invalid @enderror" id="pekerjaan_ayah" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}" placeholder="Pekerjaan ayah" required>
                                                @error('pekerjaan_ayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-primary">Data Ibu</h6>
                                            <div class="mb-3">
                                                <label for="nama_ibu" class="form-label">Nama Ibu <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu') }}" placeholder="Nama ibu kandung" required>
                                                @error('nama_ibu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="mb-3">
                                                <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu <span class="required-field">*</span></label>
                                                <input type="text" class="form-control @error('pekerjaan_ibu') is-invalid @enderror" id="pekerjaan_ibu" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}" placeholder="Pekerjaan ibu" required>
                                                @error('pekerjaan_ibu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                                                <input type="text" class="form-control @error('asal_sekolah') is-invalid @enderror" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}" placeholder="Nama sekolah sebelumnya">
                                                @error('asal_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                <div class="form-text">Sekolah sebelumnya (jika ada)</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nilai_rata_rata" class="form-label">Nilai Rata-rata</label>
                                                <input type="number" class="form-control @error('nilai_rata_rata') is-invalid @enderror" id="nilai_rata_rata" name="nilai_rata_rata" min="0" max="100" step="0.1" value="{{ old('nilai_rata_rata') }}" placeholder="Contoh: 85.5">
                                                @error('nilai_rata_rata')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                <div class="form-text">Nilai rata-rata ijazah (jika ada)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 4: Upload Dokumen -->
                                <div class="form-step" id="form-step-4">
                                    <h4 class="mb-4 text-center">Upload Dokumen</h4>
                                    <p class="text-muted text-center mb-4">Upload dokumen pendukung (format: JPG, PNG, PDF)</p>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-4">
                                                <label class="form-label">Foto Siswa</label>
                                                <div class="file-upload-area" onclick="document.getElementById('foto_siswa').click()">
                                                    <i class="bx bx-image display-6 text-muted"></i>
                                                    <p class="mb-0">Klik untuk upload foto</p>
                                                    <small class="text-muted">JPG, PNG (max 2MB)</small>
                                                </div>
                                                <input type="file" id="foto_siswa" name="foto_siswa" accept="image/*" style="display: none;">
                                                <div id="foto_siswa_preview" class="mt-2"></div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label">Kartu Keluarga</label>
                                                <div class="file-upload-area" onclick="document.getElementById('file_kartu_keluarga').click()">
                                                    <i class="bx bx-file display-6 text-muted"></i>
                                                    <p class="mb-0">Klik untuk upload KK</p>
                                                    <small class="text-muted">PDF, JPG, PNG (max 5MB)</small>
                                                </div>
                                                <input type="file" id="file_kartu_keluarga" name="file_kartu_keluarga" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                                                <div id="file_kartu_keluarga_preview" class="mt-2"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-4">
                                                <label class="form-label">Akte Kelahiran</label>
                                                <div class="file-upload-area" onclick="document.getElementById('file_akte_lahir').click()">
                                                    <i class="bx bx-file display-6 text-muted"></i>
                                                    <p class="mb-0">Klik untuk upload Akte</p>
                                                    <small class="text-muted">PDF, JPG, PNG (max 5MB)</small>
                                                </div>
                                                <input type="file" id="file_akte_lahir" name="file_akte_lahir" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                                                <div id="file_akte_lahir_preview" class="mt-2"></div>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label">Ijazah (jika ada)</label>
                                                <div class="file-upload-area" onclick="document.getElementById('file_ijazah').click()">
                                                    <i class="bx bx-file display-6 text-muted"></i>
                                                    <p class="mb-0">Klik untuk upload Ijazah</p>
                                                    <small class="text-muted">PDF, JPG, PNG (max 5MB)</small>
                                                </div>
                                                <input type="file" id="file_ijazah" name="file_ijazah" accept=".pdf,.jpg,.jpeg,.png" style="display: none;">
                                                <div id="file_ijazah_preview" class="mt-2"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-info">
                                        <i class="bx bx-info-circle"></i>
                                        <strong>Informasi:</strong> Dokumen yang diupload akan diverifikasi oleh pihak sekolah. Pastikan dokumen yang diupload jelas dan dapat dibaca.
                                    </div>
                                </div>

                                <!-- Navigation Buttons -->
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeStep(-1)" style="display: none;">
                                        <i class="bx bx-chevron-left"></i> Sebelumnya
                                    </button>
                                    <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">
                                        Selanjutnya <i class="bx bx-chevron-right"></i>
                                    </button>
                                    <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                                        <i class="bx bx-check"></i> Daftar Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let currentStep = 1;
        const totalSteps = 4;

        function changeStep(direction) {
            // Validate current step before proceeding
            if (direction > 0 && !validateStep(currentStep)) {
                return;
            }

            // Hide current step
            document.getElementById(`form-step-${currentStep}`).classList.remove('active');
            document.getElementById(`step-${currentStep}`).classList.remove('active');
            if (direction > 0) {
                document.getElementById(`step-${currentStep}`).classList.add('completed');
            } else {
                document.getElementById(`step-${currentStep}`).classList.remove('completed');
            }

            // Update current step
            currentStep += direction;

            // Show new step
            document.getElementById(`form-step-${currentStep}`).classList.add('active');
            document.getElementById(`step-${currentStep}`).classList.add('active');

            // Update buttons
            updateButtons();
        }

        function updateButtons() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            if (currentStep === 1) {
                prevBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'inline-block';
            }

            if (currentStep === totalSteps) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-block';
            } else {
                nextBtn.style.display = 'inline-block';
                submitBtn.style.display = 'none';
            }
        }

        function validateStep(step) {
            const currentStepElement = document.getElementById(`form-step-${step}`);
            const requiredFields = currentStepElement.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                alert('Mohon lengkapi semua field yang wajib diisi (bertanda *)');
            }

            return isValid;
        }

        // File upload preview
        function setupFilePreview(inputId, previewId) {
            document.getElementById(inputId).addEventListener('change', function(e) {
                const file = e.target.files[0];
                const previewDiv = document.getElementById(previewId);
                
                if (file) {
                    const fileName = file.name;
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);
                    
                    previewDiv.innerHTML = `
                        <div class="alert alert-success">
                            <i class="bx bx-check-circle"></i> 
                            ${fileName} (${fileSize} MB)
                        </div>
                    `;
                } else {
                    previewDiv.innerHTML = '';
                }
            });
        }

        // Setup file previews
        setupFilePreview('foto_siswa', 'foto_siswa_preview');
        setupFilePreview('file_kartu_keluarga', 'file_kartu_keluarga_preview');
        setupFilePreview('file_akte_lahir', 'file_akte_lahir_preview');
        setupFilePreview('file_ijazah', 'file_ijazah_preview');

        // NIK validation
        document.getElementById('nik').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 16) {
                value = value.substring(0, 16);
            }
            e.target.value = value;
        });

        // Phone number validation
        document.getElementById('no_hp').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });

        // Form submission
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate all steps
            let allValid = true;
            for (let i = 1; i <= totalSteps; i++) {
                if (!validateStep(i)) {
                    allValid = false;
                    break;
                }
            }

            if (allValid) {
                // Show loading
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Memproses...';
                submitBtn.disabled = true;

                // Submit form
                this.submit();
            }
        });
    </script>
</body>
</html>
