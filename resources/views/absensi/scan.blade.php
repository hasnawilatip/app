<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scan QR Code Absensi</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- QR Code Scanner -->
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .scanner-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .header h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
        
        #qr-reader {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .scanner-section {
            padding: 2rem;
            text-align: center;
        }
        
        .btn-scan {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        
        .btn-scan:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }
        
        .result-section {
            padding: 2rem;
            text-align: center;
            display: none;
        }
        
        .success-icon {
            color: #28a745;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .error-icon {
            color: #dc3545;
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .manual-input {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .form-floating .form-control {
            border-radius: 10px;
        }
        
        .camera-permission {
            padding: 2rem;
            text-align: center;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .header {
                padding: 1.5rem;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="scanner-container">
                    <!-- Header -->
                    <div class="header">
                        <i class="fas fa-qrcode fa-2x mb-3"></i>
                        <h1>Absensi QR Code</h1>
                        <p>Scan QR Code untuk melakukan absensi</p>
                    </div>
                    
                    <!-- QR Scanner Section -->
                    <div class="scanner-section" id="scanner-section">
                        <div id="qr-reader"></div>
                        <div class="mt-3">
                            <button class="btn btn-scan" id="start-scan">
                                <i class="fas fa-camera me-2"></i>Mulai Scan
                            </button>
                            <button class="btn btn-danger" id="stop-scan" style="display: none;">
                                <i class="fas fa-stop me-2"></i>Berhenti
                            </button>
                        </div>
                        
                        <!-- Manual Input Alternative -->
                        <div class="manual-input">
                            <h6 class="text-muted mb-3">
                                <i class="fas fa-keyboard me-2"></i>Atau masukkan kode manual:
                            </h6>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="manual-code" placeholder="Masukkan kode QR">
                                <label for="manual-code">Kode QR</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-select" id="siswa-select">
                                    <option value="">Pilih Siswa</option>
                                    <!-- Options will be loaded dynamically -->
                                </select>
                                <label for="siswa-select">Pilih Siswa</label>
                            </div>
                            <button class="btn btn-outline-primary" id="manual-submit">
                                <i class="fas fa-check me-2"></i>Submit Manual
                            </button>
                        </div>
                    </div>
                    
                    <!-- Camera Permission -->
                    <div class="camera-permission" id="camera-permission" style="display: none;">
                        <i class="fas fa-camera-slash fa-3x mb-3"></i>
                        <h5>Izin Kamera Diperlukan</h5>
                        <p>Untuk menggunakan scanner QR Code, aplikasi memerlukan akses kamera. Silakan izinkan akses kamera di browser Anda.</p>
                        <button class="btn btn-scan" id="retry-camera">
                            <i class="fas fa-redo me-2"></i>Coba Lagi
                        </button>
                    </div>
                    
                    <!-- Result Section -->
                    <div class="result-section" id="result-section">
                        <div id="success-result" style="display: none;">
                            <i class="fas fa-check-circle success-icon"></i>
                            <h4 class="text-success">Absensi Berhasil!</h4>
                            <div id="success-details"></div>
                            <button class="btn btn-scan mt-3" id="scan-again">
                                <i class="fas fa-redo me-2"></i>Scan Lagi
                            </button>
                        </div>
                        
                        <div id="error-result" style="display: none;">
                            <i class="fas fa-exclamation-circle error-icon"></i>
                            <h4 class="text-danger">Absensi Gagal!</h4>
                            <div id="error-details"></div>
                            <button class="btn btn-scan mt-3" id="try-again">
                                <i class="fas fa-redo me-2"></i>Coba Lagi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let html5QrcodeScanner = null;
        let isScanning = false;
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadSiswaOptions();
            setupEventListeners();
            
            // Auto-decode if code is provided in URL
            const urlParams = new URLSearchParams(window.location.search);
            const code = urlParams.get('code') || '{{ $code ?? "" }}';
            if (code && code.trim() !== '') {
                document.getElementById('manual-code').value = code;
                // Auto-process if it looks like JSON QR data
                if (code.startsWith('{') && code.endsWith('}')) {
                    processQrCode(code);
                }
            }
        });
        
        function setupEventListeners() {
            document.getElementById('start-scan').addEventListener('click', startScanning);
            document.getElementById('stop-scan').addEventListener('click', stopScanning);
            document.getElementById('manual-submit').addEventListener('click', submitManual);
            document.getElementById('retry-camera').addEventListener('click', startScanning);
            document.getElementById('scan-again').addEventListener('click', resetScanner);
            document.getElementById('try-again').addEventListener('click', resetScanner);
        }
        
        function loadSiswaOptions() {
            // Load siswa list for manual selection
            fetch('/api/siswa-list', {
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById('siswa-select');
                data.forEach(siswa => {
                    const option = document.createElement('option');
                    option.value = siswa.id;
                    option.textContent = `${siswa.nama} - ${siswa.nis}`;
                    select.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading siswa:', error));
        }
        
        function startScanning() {
            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                rememberLastUsedCamera: true,
                supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
            };
            
            html5QrcodeScanner = new Html5Qrcode("qr-reader");
            
            Html5Qrcode.getCameras()
                .then(devices => {
                    if (devices && devices.length) {
                        const cameraId = devices[devices.length - 1].id; // Use back camera if available
                        
                        html5QrcodeScanner.start(
                            cameraId,
                            config,
                            onScanSuccess,
                            onScanError
                        ).then(() => {
                            isScanning = true;
                            document.getElementById('start-scan').style.display = 'none';
                            document.getElementById('stop-scan').style.display = 'inline-block';
                            document.getElementById('camera-permission').style.display = 'none';
                        }).catch(err => {
                            console.error("Unable to start scanning:", err);
                            showCameraPermission();
                        });
                    } else {
                        showError('Tidak ada kamera yang terdeteksi.');
                    }
                })
                .catch(err => {
                    console.error("Error getting cameras:", err);
                    showCameraPermission();
                });
        }
        
        function stopScanning() {
            if (html5QrcodeScanner && isScanning) {
                html5QrcodeScanner.stop()
                    .then(() => {
                        isScanning = false;
                        document.getElementById('start-scan').style.display = 'inline-block';
                        document.getElementById('stop-scan').style.display = 'none';
                        html5QrcodeScanner.clear();
                    })
                    .catch(err => console.error("Error stopping scanner:", err));
            }
        }
        
        function onScanSuccess(decodedText, decodedResult) {
            stopScanning();
            processQrCode(decodedText);
        }
        
        function onScanError(error) {
            // Handle scan errors silently
        }
        
        function submitManual() {
            const code = document.getElementById('manual-code').value;
            const siswaId = document.getElementById('siswa-select').value;
            
            if (!code) {
                showError('Silakan masukkan kode QR atau pilih siswa.');
                return;
            }
            
            processQrCode(code, siswaId);
        }
        
        function processQrCode(qrData, siswaId = null) {
            const payload = {
                qr_data: qrData,
                siswa_id: siswaId
            };
            
            // Get location if available
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        payload.latitude = position.coords.latitude;
                        payload.longitude = position.coords.longitude;
                        sendAbsensiRequest(payload);
                    },
                    () => {
                        sendAbsensiRequest(payload);
                    }
                );
            } else {
                sendAbsensiRequest(payload);
            }
        }
        
        function sendAbsensiRequest(payload) {
            fetch('/absensi/scan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess(data);
                } else {
                    showError(data.message || 'Terjadi kesalahan saat absensi.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Terjadi kesalahan koneksi. Silakan coba lagi.');
            });
        }
        
        function showSuccess(data) {
            document.getElementById('scanner-section').style.display = 'none';
            document.getElementById('camera-permission').style.display = 'none';
            document.getElementById('result-section').style.display = 'block';
            document.getElementById('success-result').style.display = 'block';
            document.getElementById('error-result').style.display = 'none';
            
            const details = `
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title">${data.siswa.nama}</h6>
                        <p class="card-text">
                            <small class="text-muted">
                                NIS: ${data.siswa.nis}<br>
                                Kelas: ${data.session.kelas}<br>
                                Mata Pelajaran: ${data.session.mata_pelajaran}<br>
                                Waktu: ${new Date().toLocaleString('id-ID')}
                            </small>
                        </p>
                    </div>
                </div>
            `;
            
            document.getElementById('success-details').innerHTML = details;
        }
        
        function showError(message) {
            document.getElementById('scanner-section').style.display = 'none';
            document.getElementById('camera-permission').style.display = 'none';
            document.getElementById('result-section').style.display = 'block';
            document.getElementById('success-result').style.display = 'none';
            document.getElementById('error-result').style.display = 'block';
            
            document.getElementById('error-details').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    ${message}
                </div>
            `;
        }
        
        function showCameraPermission() {
            document.getElementById('scanner-section').style.display = 'none';
            document.getElementById('camera-permission').style.display = 'block';
            document.getElementById('result-section').style.display = 'none';
        }
        
        function resetScanner() {
            document.getElementById('scanner-section').style.display = 'block';
            document.getElementById('camera-permission').style.display = 'none';
            document.getElementById('result-section').style.display = 'none';
            document.getElementById('manual-code').value = '';
            document.getElementById('siswa-select').value = '';
        }
    </script>
</body>
</html>
