@extends('layouts.app_sneat_blank')

@section('title', 'Unified Gate Scanner')

@section('page-style')
<style>
    /* Clean White Design */
    body {
        background: #f8fafc !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Modern Scanner Header - White Clean */
    .scanner-header { 
        background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
        color: #1e293b;
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 32px;
        text-align: center;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    
    .scanner-header h1 {
        color: #0f172a;
        font-weight: 700;
        font-size: 2.2rem;
    }
    
    .scanner-header p {
        color: #64748b;
        font-size: 1.1rem;
    }
    
    /* Modern Button Styles - Clean White */
    .btn-modern {
        border-radius: 12px;
        padding: 14px 28px;
        font-weight: 600;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        font-size: 1rem;
    }
    
    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }
    
    .btn-success.btn-modern {
        background: #10b981;
        border-color: #10b981;
        color: white;
    }
    
    .btn-success.btn-modern:hover {
        background: #059669;
        border-color: #059669;
    }
    
    .btn-danger.btn-modern {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }
    
    .btn-danger.btn-modern:hover {
        background: #dc2626;
        border-color: #dc2626;
    }
    
    .btn-primary.btn-modern {
        background: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }
    
    .btn-primary.btn-modern:hover {
        background: #2563eb;
        border-color: #2563eb;
    }
    
    /* Audio Control Button */
    .btn-outline-primary.btn-modern {
        background: transparent;
        border-color: #3b82f6;
        color: #3b82f6;
    }
    
    .btn-outline-primary.btn-modern:hover {
        background: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }
    
    .btn-outline-secondary.btn-modern {
        background: transparent;
        border-color: #6b7280;
        color: #6b7280;
    }
    
    .btn-outline-secondary.btn-modern:hover {
        background: #6b7280;
        border-color: #6b7280;
        color: white;
    }
    
    /* Scanner Container - Clean White */
    .scanner-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 24px;
        background: #ffffff;
        border-radius: 16px;
        border: 2px dashed #cbd5e1;
        min-height: 200px;
    }
    
    /* Cards - Clean White Design */
    .card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1;
    }
    
    .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 16px 16px 0 0 !important;
        padding: 20px 24px;
    }
    
    .card-body {
        padding: 24px;
    }
    
    /* Avatar Styles - Clean Colors */
    .avatar-md {
        width: 60px;
        height: 60px;
    }
    
    .bg-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
    }
    
    .bg-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    }
    
    .bg-info {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important;
    }
    
    /* Activity Feed - Clean White */
    .activity-feed {
        max-height: 320px;
        overflow-y: auto;
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    
    .activity-item {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }
    
    .activity-item:hover {
        background: #f8fafc;
    }
    
    .activity-item:last-child {
        border-bottom: none;
    }
    
    /* Stats Cards - Clean Numbers */
    .stat-card {
        text-align: center;
        padding: 24px;
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    
    .stat-number {
        font-size: 2.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
        margin-bottom: 8px;
        display: block;
    }
    
    .stat-number.text-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .stat-number.text-info {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Time Display - Clean White */
    .current-time {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid #e2e8f0;
        color: #1e293b;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1rem;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    
    /* Scan Result - Clean Alerts */
    #scan-result {
        margin-top: 24px;
    }
    
    .alert {
        border: none;
        border-radius: 12px;
        padding: 20px 24px;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    
    .alert-success {
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        color: #065f46;
        border-left: 4px solid #10b981;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        color: #0c4a6e;
        border-left: 4px solid #0ea5e9;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        color: #92400e;
        border-left: 4px solid #f59e0b;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    /* QR Reader Container - Clean White */
    #qr-reader {
        width: 100% !important;
        max-width: 420px !important;
        margin: 0 auto !important;
        border: 3px solid #3b82f6;
        border-radius: 16px;
        overflow: hidden;
        background: #ffffff;
        position: relative;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
    }

    /* Force camera video to display properly */
    #qr-reader video {
        width: 100% !important;
        height: auto !important;
        display: block !important;
        border-radius: 12px;
        background: #f8fafc;
    }

    /* Hide scanner paused overlay */
    #qr-reader > div[style*="Scanner paused"] {
        display: none !important;
    }

    /* Camera preview styling */
    #qr-reader canvas,
    #qr-reader video {
        max-width: 100% !important;
        height: auto !important;
        border-radius: 12px;
    }

    /* Loading Animation */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .bx-spin {
        animation: spin 1s linear infinite;
    }

    /* Camera status indicator - Clean Design */
    .camera-status {
        text-align: center;
        padding: 32px 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        margin: 12px 0;
        border: 2px dashed #cbd5e1;
        color: #64748b;
    }
    
    .camera-status i {
        color: #3b82f6;
        margin-bottom: 12px;
    }
    
    /* Text Colors - Improved Contrast */
    .text-muted {
        color: #64748b !important;
    }
    
    h5, h6 {
        color: #1e293b;
        font-weight: 600;
    }
    
    /* Card Titles */
    .card-body h6 {
        color: #0f172a;
        font-weight: 700;
        font-size: 1.1rem;
    }
    
    /* Custom Scrollbar */
    .activity-feed::-webkit-scrollbar {
        width: 6px;
    }
    
    .activity-feed::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }
    
    .activity-feed::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    
    .activity-feed::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Spacing Improvements */
    .mb-4 {
        margin-bottom: 2rem !important;
    }
    
    .mt-4 {
        margin-top: 2rem !important;
    }
    
    /* Badge Styling */
    .badge {
        border-radius: 6px;
        font-weight: 600;
        padding: 6px 12px;
    }
    
    
    /* Container and Layout Improvements */
    .container-xxl {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        min-height: 100vh;
        padding: 2rem 1rem;
    }
    
    /* Enhanced Card Design */
    .card {
        border-radius: 20px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06) !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1) !important;
    }
    
    /* Scanner Container Enhancement */
    .scanner-container {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 2px solid #e2e8f0;
        border-radius: 20px;
        padding: 2rem;
        margin: 2rem 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .scanner-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #1d4ed8);
    }
    
    /* Statistics Cards Enhancement */
    .stat-card {
        background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
        border: 1px solid #bfdbfe;
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
        margin: 0.5rem 0;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Activity Feed Enhancement */
    .activity-feed {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 1rem;
    }
    
    /* Icon Improvements */
    .bx {
        font-size: 1.2rem;
    }
    
    .fs-3 {
        font-size: 1.8rem !important;
    }
</style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="scanner-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-0">🎯 Ponpes Fajrul Hidayah Al-Ma'arif Batujai</h1>
                <p class="mb-0 mt-2">Sistem Absensi Terpadu untuk Semua Lembaga</p>
            </div>
            <div class="text-end">
                <div id="audio-status-indicator" class="badge bg-primary mb-2">
                    <i class="bx bx-volume-full me-1"></i> Suara Aktif
                </div>
                <div id="currentTime" class="current-time d-block"></div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Scanner Panel -->
        <div class="col-lg-8 col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar-md bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="bx bx-qr-scan text-white fs-3"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">QR Code Scanner</h5>
                            <small class="text-muted">Scan QR code untuk absensi</small>
                        </div>
                    </div>
                    
                    <div class="scanner-container mb-4">
                        <div id="qr-reader"></div>
                        <div id="camera-status" class="camera-status" style="display: none;">
                            <i class="bx bx-camera bx-lg"></i>
                            <p class="mb-0 mt-2">Camera sedang memuat...</p>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button id="start-scan" class="btn btn-success btn-modern me-2" onclick="startScan()">
                            <i class="bx bx-play me-2"></i> Mulai Scan
                        </button>
                        <button id="stop-scan" class="btn btn-danger btn-modern me-2" style="display:none" onclick="stopScan()">
                            <i class="bx bx-stop me-2"></i> Stop Scan
                        </button>
                        <button id="audio-toggle" class="btn btn-outline-primary btn-modern me-2" onclick="toggleAudio()">
                            <i id="audio-icon" class="bx bx-volume-full me-1"></i>
                            <span id="audio-text">Suara ON</span>
                        </button>
                        <button class="btn btn-outline-info btn-modern btn-sm" onclick="testSound()">
                            🔊 Test
                        </button>
                    </div>
                    
                    <div id="scan-result" style="display: none;" class="mt-4"></div>
                </div>
            </div>
        </div>

        <!-- Stats Panel -->
        <div class="col-lg-4 col-12">
            <!-- Statistics -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-md bg-info rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="bx bx-bar-chart text-white fs-3"></i>
                        </div>
                        <h6 class="mb-0">📊 Statistik Hari Ini</h6>
                    </div>
                    
                    <div class="stat-card mb-3">
                        <div class="stat-number" id="total-today">0</div>
                        <small class="text-muted fw-semibold">Total Scan</small>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number text-success" id="masuk-today">0</div>
                                <small class="text-muted fw-semibold">Masuk</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number text-info" id="keluar-today">0</div>
                                <small class="text-muted fw-semibold">Keluar</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-md bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="bx bx-time-five text-white fs-3"></i>
                        </div>
                        <h6 class="mb-0">⚡ Aktivitas Terkini</h6>
                    </div>
                    
                    <div id="activity-feed" class="activity-feed" style="max-height: 320px; overflow-y: auto;">
                        <div class="text-center text-muted py-5">
                            <i class="bx bx-time-five fs-1 mb-3 d-block opacity-50"></i>
                            <p class="mb-0 fw-semibold">Menunggu aktivitas scan...</p>
                            <small class="text-muted">Scanner siap digunakan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
// 🚀 SIMPLE QR SCANNER WITH AUDIO
console.log('🚀 QR Scanner Loading...');

// Global variables
let html5QrcodeScanner = null;
let isScanning = false;
let audioEnabled = localStorage.getItem('gateAudioEnabled') !== 'false';

// Simple audio functions
function playSuccessBeep() {
    if (!audioEnabled) return;
    
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        gainNode.gain.value = 0.2;
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.2);
        
        console.log('🔊 Success beep');
    } catch (error) {
        console.warn('Audio error:', error);
    }
}

function playErrorBeep() {
    if (!audioEnabled) return;
    
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 300;
        oscillator.type = 'square';
        gainNode.gain.value = 0.2;
        
        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.4);
        
        console.log('🔊 Error beep');
    } catch (error) {
        console.warn('Audio error:', error);
    }
}

// Toggle audio function
function toggleAudio() {
    audioEnabled = !audioEnabled;
    localStorage.setItem('gateAudioEnabled', audioEnabled.toString());
    updateAudioUI();
    console.log('🔊 Audio:', audioEnabled ? 'ON' : 'OFF');
}

function updateAudioUI() {
    const audioIcon = document.getElementById('audio-icon');
    const audioText = document.getElementById('audio-text');
    const audioButton = document.getElementById('audio-toggle');
    const audioIndicator = document.getElementById('audio-status-indicator');
    
    if (audioIcon && audioText && audioButton) {
        if (audioEnabled) {
            audioIcon.className = 'bx bx-volume-full me-1';
            audioText.textContent = 'Suara ON';
            audioButton.className = 'btn btn-outline-primary btn-modern me-2';
        } else {
            audioIcon.className = 'bx bx-volume-mute me-1';
            audioText.textContent = 'Suara OFF';
            audioButton.className = 'btn btn-outline-secondary btn-modern me-2';
        }
    }
    
    if (audioIndicator) {
        if (audioEnabled) {
            audioIndicator.className = 'badge bg-primary mb-2';
            audioIndicator.innerHTML = '<i class="bx bx-volume-full me-1"></i> Suara Aktif';
        } else {
            audioIndicator.className = 'badge bg-secondary mb-2';
            audioIndicator.innerHTML = '<i class="bx bx-volume-mute me-1"></i> Suara Nonaktif';
        }
    }
}

// Test sound function
function testSound() {
    if (audioEnabled) {
        playSuccessBeep();
    } else {
        alert('Audio dinonaktifkan');
    }
}

// Start scanning function
function startScan() {
    console.log('🎯 Start scan clicked');
    
    if (isScanning) {
        alert('Scanner sudah aktif');
        return;
    }
    
    const startBtn = document.getElementById('start-scan');
    const stopBtn = document.getElementById('stop-scan');
    
    // Update UI
    if (startBtn) {
        startBtn.innerHTML = '⏳ Mengakses Camera...';
        startBtn.disabled = true;
    }
    
    try {
        // Initialize scanner
        html5QrcodeScanner = new Html5Qrcode("qr-reader");
        
        const config = {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        };
        
        // Start scanning
        html5QrcodeScanner.start(
            { facingMode: "environment" },
            config,
            (decodedText) => {
                console.log('✅ QR detected:', decodedText);
                onScanSuccess(decodedText);
            },
            (error) => {
                // Silent error handling during scan
            }
        ).then(() => {
            console.log('✅ Scanner started');
            isScanning = true;
            
            if (startBtn) {
                startBtn.style.display = 'none';
            }
            if (stopBtn) {
                stopBtn.style.display = 'inline-block';
            }
        }).catch((err) => {
            console.error('❌ Camera error:', err);
            alert('Gagal mengakses camera: ' + err.message);
            
            if (startBtn) {
                startBtn.innerHTML = '<i class="bx bx-play me-2"></i> Mulai Scan';
                startBtn.disabled = false;
            }
        });
        
    } catch (error) {
        console.error('❌ Scanner error:', error);
        alert('Error: ' + error.message);
        
        if (startBtn) {
            startBtn.innerHTML = '<i class="bx bx-play me-2"></i> Mulai Scan';
            startBtn.disabled = false;
        }
    }
}

// Stop scanning function
function stopScan() {
    console.log('🛑 Stop scan clicked');
    
    if (html5QrcodeScanner && isScanning) {
        html5QrcodeScanner.stop().then(() => {
            console.log('✅ Scanner stopped');
            isScanning = false;
            
            const startBtn = document.getElementById('start-scan');
            const stopBtn = document.getElementById('stop-scan');
            
            if (startBtn) {
                startBtn.style.display = 'inline-block';
                startBtn.innerHTML = '<i class="bx bx-play me-2"></i> Mulai Scan';
                startBtn.disabled = false;
            }
            if (stopBtn) {
                stopBtn.style.display = 'none';
            }
        }).catch((err) => {
            console.error('❌ Stop error:', err);
        });
    }
}

// Handle successful scan
function onScanSuccess(decodedText) {
    console.log('� QR Code scanned:', decodedText);
    
    try {
        const qrData = JSON.parse(decodedText);
        const displayName = qrData.nama || 'Unknown';
        
        // Show processing message
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="alert alert-info">
                    <h6>⏳ Memproses QR Code...</h6>
                    <p><strong>Nama:</strong> ${displayName}</p>
                </div>
            `;
        }
        
        // Process attendance
        processAttendance(decodedText, displayName);
        
    } catch (error) {
        console.error('QR parse error:', error);
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="alert alert-warning">
                    <h6>⚠️ QR Code Tidak Dikenal</h6>
                    <p>${decodedText}</p>
                </div>
            `;
        }
    }
    
    // Auto stop after 2 seconds
    setTimeout(() => {
        stopScan();
    }, 2000);
}

// Process attendance
async function processAttendance(qrCode, displayName) {
    try {
        const response = await fetch('/unified-gate/scan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ qr_code: qrCode })
        });
        
        const result = await response.json();
        const resultDiv = document.getElementById('scan-result');
        
        if (result.success) {
            playSuccessBeep();
            
            if (resultDiv) {
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <h6>✅ Absensi Berhasil!</h6>
                        <p><strong>Nama:</strong> ${displayName}</p>
                        <small>Waktu: ${new Date().toLocaleString('id-ID')}</small>
                    </div>
                `;
            }
        } else {
            playErrorBeep();
            
            if (resultDiv) {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <h6>❌ Gagal Absensi</h6>
                        <p><strong>Nama:</strong> ${displayName}</p>
                        <p><strong>Error:</strong> ${result.message}</p>
                        <small>Waktu: ${new Date().toLocaleString('id-ID')}</small>
                    </div>
                `;
            }
        }
        
    } catch (error) {
        console.error('API error:', error);
        playErrorBeep();
        
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <h6>🔥 Error Sistem</h6>
                    <p><strong>Error:</strong> Gagal terhubung ke server</p>
                </div>
            `;
        }
    }
}

// Update time
function updateTime() {
    const timeElement = document.getElementById('currentTime');
    if (timeElement) {
        const now = new Date();
        timeElement.innerHTML = '<i class="bx bx-time me-1"></i> ' + now.toLocaleTimeString('id-ID');
    }
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM Ready');
    
    // Initialize audio UI
    updateAudioUI();
    
    // Start time updates
    updateTime();
    setInterval(updateTime, 1000);
    
    console.log('✅ Scanner ready');
});

console.log('✅ Script loaded');
</script>
@endsection
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOM loaded, initializing audio UI...');
    updateAudioUI();
    console.log('✅ Audio UI initialized');
    
    // Add event listeners to buttons as backup
    const startBtn = document.getElementById('start-scan');
    const stopBtn = document.getElementById('stop-scan');
    const audioBtn = document.getElementById('audio-toggle');
    
    if (startBtn) {
        console.log('✅ Start button found, adding event listener');
        startBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('🎯 Start button clicked via event listener');
            handleStartScan();
        });
    }
    
    if (stopBtn) {
        console.log('✅ Stop button found, adding event listener');
        stopBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('🛑 Stop button clicked via event listener');
            stopScanning();
        });
    }
    
    if (audioBtn) {
        console.log('✅ Audio button found, adding event listener');
        audioBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('🔊 Audio button clicked via event listener');
            toggleAudio();
        });
    }
});

// Audio control functions
function toggleAudio() {
    audioEnabled = !audioEnabled;
    localStorage.setItem('gateAudioEnabled', audioEnabled.toString()); // Save to localStorage
    updateAudioUI();
    
    if (audioEnabled) {
        console.log('🔊 Audio notifications enabled');
        // Don't test sound automatically to avoid AudioContext errors
    } else {
        console.log('🔇 Audio notifications disabled');
    }
}

function updateAudioUI() {
    const audioIcon = document.getElementById('audio-icon');
    const audioText = document.getElementById('audio-text');
    const audioButton = document.getElementById('audio-toggle');
    const audioIndicator = document.getElementById('audio-status-indicator');
    
    if (audioIcon && audioText && audioButton) {
        if (audioEnabled) {
            audioIcon.className = 'bx bx-volume-full me-1';
            audioText.textContent = 'Suara ON';
            audioButton.className = 'btn btn-outline-primary btn-modern';
        } else {
            audioIcon.className = 'bx bx-volume-mute me-1';
            audioText.textContent = 'Suara OFF';
            audioButton.className = 'btn btn-outline-secondary btn-modern';
        }
    }
    
    if (audioIndicator) {
        if (audioEnabled) {
            audioIndicator.className = 'badge bg-primary mb-2';
            audioIndicator.innerHTML = '<i class="bx bx-volume-full me-1"></i> Suara Aktif';
        } else {
            audioIndicator.className = 'badge bg-secondary mb-2';
            audioIndicator.innerHTML = '<i class="bx bx-volume-mute me-1"></i> Suara Nonaktif';
        }
    }
}

// Test function for debugging
function testButton() {
    alert('🧪 TEST BUTTON WORKS! JavaScript is working properly!');
    console.log('✅ testButton executed successfully');
}

// Debug function to check button status
function debugButtons() {
    console.log('🔍 Button Debug:');
    console.log('Start button:', document.getElementById('start-scan'));
    console.log('Stop button:', document.getElementById('stop-scan'));
    console.log('Audio button:', document.getElementById('audio-toggle'));
    console.log('isScanning:', isScanning);
    console.log('audioEnabled:', audioEnabled);
}

// Start scanning function with real camera
function handleStartScan() {
    console.log('🎯 START SCAN WORKS! Initializing camera...');
    
    // Update button UI
    const startBtn = document.getElementById('start-scan');
    const stopBtn = document.getElementById('stop-scan');
    const cameraStatus = document.getElementById('camera-status');
    
    if (startBtn) {
        startBtn.innerHTML = '⏳ Mengakses Camera...';
        startBtn.disabled = true;
    }
    
    // Show camera status
    if (cameraStatus) {
        cameraStatus.style.display = 'block';
        cameraStatus.innerHTML = '<i class="bx bx-camera bx-lg bx-spin"></i><p class="mb-0 mt-2">Mengakses camera...</p>';
    }
    
    try {
        // Check if library is loaded
        if (typeof Html5Qrcode === 'undefined') {
            throw new Error('HTML5-QrCode library tidak dimuat');
        }
        
        // Clear any existing scanner
        if (html5QrcodeScanner) {
            try {
                html5QrcodeScanner.stop();
            } catch (e) {
                console.log('Previous scanner stopped');
            }
        }
        
        // Initialize new scanner
        html5QrcodeScanner = new Html5Qrcode("qr-reader");
        
        // Camera configuration
        const cameraConfig = {
            fps: 10,
            qrbox: function(viewfinderWidth, viewfinderHeight) {
                const minEdgePercentage = 0.7;
                const minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
                const qrboxSize = Math.floor(minEdgeSize * minEdgePercentage);
                return {
                    width: qrboxSize,
                    height: qrboxSize
                };
            },
            aspectRatio: 1.0,
            formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE]
        };
        
        console.log('📱 Starting camera with config:', cameraConfig);
        
        // Start scanning with back camera first
        html5QrcodeScanner.start(
            { facingMode: "environment" }, // Back camera
            cameraConfig,
            (decodedText, decodedResult) => {
                // QR Code detected successfully
                console.log('✅ QR Code detected:', decodedText);
                onQrCodeSuccess(decodedText);
            },
            (errorMessage) => {
                // Scanning errors (normal during scanning)
                // console.log('📷 Scanning...', errorMessage);
            }
        ).then(() => {
            console.log('✅ Camera started successfully');
            isScanning = true;
            
            // Hide camera status
            if (cameraStatus) {
                cameraStatus.style.display = 'none';
            }
            
            // Update UI
            if (startBtn) {
                startBtn.style.display = 'none';
            }
            if (stopBtn) {
                stopBtn.style.display = 'inline-block';
            }
            
            // Force refresh qr-reader styling
            const qrReader = document.getElementById('qr-reader');
            if (qrReader) {
                qrReader.style.width = '100%';
                qrReader.style.maxWidth = '400px';
                qrReader.style.margin = '0 auto';
                qrReader.style.border = '3px solid #007bff';
                qrReader.style.borderRadius = '12px';
                qrReader.style.overflow = 'hidden';
                
                // Force video element styling
                setTimeout(() => {
                    const video = qrReader.querySelector('video');
                    const canvas = qrReader.querySelector('canvas');
                    
                    if (video) {
                        video.style.width = '100%';
                        video.style.height = 'auto';
                        video.style.display = 'block';
                        video.style.borderRadius = '8px';
                        console.log('✅ Video element styled');
                    }
                    
                    if (canvas) {
                        canvas.style.width = '100%';
                        canvas.style.height = 'auto';
                        console.log('✅ Canvas element styled');
                    }
                    
                    // Hide any scanner paused overlay
                    const pausedOverlay = qrReader.querySelector('div[style*="Scanner paused"]');
                    if (pausedOverlay) {
                        pausedOverlay.style.display = 'none';
                        console.log('✅ Paused overlay hidden');
                    }
                    
                }, 500);
            }
            
        }).catch(err => {
            console.error('❌ Camera start error:', err);
            
            // Try front camera if back camera fails
            if (err.message.includes('NotFoundError') || err.message.includes('environment')) {
                console.log('🔄 Trying front camera...');
                
                if (cameraStatus) {
                    cameraStatus.innerHTML = '<i class="bx bx-camera bx-lg bx-spin"></i><p class="mb-0 mt-2">Mencoba front camera...</p>';
                }
                
                html5QrcodeScanner.start(
                    { facingMode: "user" }, // Front camera
                    cameraConfig,
                    (decodedText, decodedResult) => {
                        console.log('✅ QR Code detected:', decodedText);
                        onQrCodeSuccess(decodedText);
                    },
                    (errorMessage) => {
                        // console.log('📷 Front camera scanning...', errorMessage);
                    }
                ).then(() => {
                    console.log('✅ Front camera started successfully');
                    isScanning = true;
                    
                    if (cameraStatus) {
                        cameraStatus.style.display = 'none';
                    }
                    
                    if (startBtn) {
                        startBtn.style.display = 'none';
                    }
                    if (stopBtn) {
                        stopBtn.style.display = 'inline-block';
                    }
                    
                }).catch(frontErr => {
                    console.error('❌ Front camera also failed:', frontErr);
                    handleCameraError(frontErr, startBtn, cameraStatus);
                });
                
            } else {
                handleCameraError(err, startBtn, cameraStatus);
            }
        });
        
    } catch (error) {
        console.error('❌ Scanner initialization error:', error);
        handleCameraError(error, startBtn, cameraStatus);
    }
}

// Handle camera errors
function handleCameraError(err, startBtn, cameraStatus) {
    let errorMsg = 'Gagal mengakses camera: ' + err.message;
    
    if (err.name === 'NotAllowedError') {
        errorMsg = '⚠️ Akses camera ditolak!\n\nSilakan:\n1. Refresh halaman\n2. Klik "Allow/Izinkan" saat browser minta izin camera\n3. Pastikan tidak ada aplikasi lain yang menggunakan camera';
    } else if (err.name === 'NotFoundError') {
        errorMsg = '📷 Camera tidak ditemukan!\n\nPastikan:\n1. Camera/webcam terhubung dengan benar\n2. Driver camera sudah terinstall\n3. Camera tidak digunakan aplikasi lain';
    } else if (err.name === 'NotSupportedError') {
        errorMsg = '❌ Browser tidak mendukung camera!\n\nGunakan browser modern:\n- Chrome 60+\n- Firefox 55+\n- Safari 11+';
    }
    
    alert(errorMsg);
    
    if (cameraStatus) {
        cameraStatus.style.display = 'block';
        cameraStatus.innerHTML = '<i class="bx bx-error text-danger bx-lg"></i><p class="mb-0 mt-2 text-danger">Gagal mengakses camera</p>';
    }
    
    // Reset button
    if (startBtn) {
        startBtn.innerHTML = '<i class="bx bx-play me-2"></i> Mulai Scan';
        startBtn.disabled = false;
    }
}

// Stop scanning function
function stopScanning() {
    console.log('🛑 STOP SCAN requested');
    
    if (html5QrcodeScanner && isScanning) {
        html5QrcodeScanner.stop().then(() => {
            console.log('✅ Camera stopped successfully');
            isScanning = false;
            
            // Update UI
            const startBtn = document.getElementById('start-scan');
            const stopBtn = document.getElementById('stop-scan');
            
            if (startBtn) {
                startBtn.style.display = 'inline-block';
                startBtn.innerHTML = '<i class="bx bx-play me-2"></i> Mulai Scan';
                startBtn.disabled = false;
            }
            if (stopBtn) {
                stopBtn.style.display = 'none';
            }
            
        }).catch(err => {
            console.error('❌ Error stopping camera:', err);
            alert('Error stopping camera: ' + err.message);
        });
    } else {
        alert('🛑 Scanner tidak aktif');
    }
}

// Audio notification functions
function playSuccessSound() {
    if (!audioEnabled) {
        console.log('🔇 Audio disabled, skipping success sound');
        return;
    }
    
    try {
        // Create AudioContext with user gesture handling
        if (typeof window.audioContext === 'undefined') {
            window.audioContext = new (window.AudioContext || window.webkitAudioContext)();
        }
        
        const audioContext = window.audioContext;
        
        // Resume AudioContext if suspended (required by browsers)
        if (audioContext.state === 'suspended') {
            audioContext.resume();
        }
        
        // Create success tone sequence (happy melody)
        const frequencies = [659.25, 783.99, 880.00]; // E5, G5, A5
        const duration = 0.15;
        
        frequencies.forEach((freq, index) => {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.setValueAtTime(freq, audioContext.currentTime);
            oscillator.type = 'sine';
            
            const startTime = audioContext.currentTime + (index * duration);
            gainNode.gain.setValueAtTime(0.3, startTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, startTime + duration);
            
            oscillator.start(startTime);
            oscillator.stop(startTime + duration);
        });
        
        console.log('🔊 Success melody played');
    } catch (error) {
        console.warn('🔇 Could not play success sound:', error);
        playFallbackSound();
    }
}

function playErrorSound() {
    if (!audioEnabled) {
        console.log('🔇 Audio disabled, skipping error sound');
        return;
    }
    
    try {
        // Create AudioContext with user gesture handling
        if (typeof window.audioContext === 'undefined') {
            window.audioContext = new (window.AudioContext || window.webkitAudioContext)();
        }
        
        const audioContext = window.audioContext;
        
        // Resume AudioContext if suspended
        if (audioContext.state === 'suspended') {
            audioContext.resume();
        }
        
        // Create error tone (descending beeps)
        const frequencies = [400, 300]; // Lower pitches
        const duration = 0.25;
        
        frequencies.forEach((freq, index) => {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.setValueAtTime(freq, audioContext.currentTime);
            oscillator.type = 'square'; // Harsher sound for errors
            
            const startTime = audioContext.currentTime + (index * duration);
            gainNode.gain.setValueAtTime(0.2, startTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, startTime + duration);
            
            oscillator.start(startTime);
            oscillator.stop(startTime + duration);
        });
        
        console.log('🔊 Error sound played');
    } catch (error) {
        console.warn('🔇 Could not play error sound:', error);
    }
}

function playFallbackSound() {
    // Simple fallback sound
    try {
        console.log('🔊 Playing fallback beep');
    } catch (e) {
        console.log('🔊 Audio fallback attempted');
    }
}

// Handle successful QR code detection
function onQrCodeSuccess(decodedText) {
    console.log('📱 QR Code berhasil di-scan:', decodedText);
    
    try {
        // Parse QR code data
        const qrData = JSON.parse(decodedText);
        
        // Format display information
        const displayName = qrData.nama || 'Unknown';
        const displayNumber = qrData.number || '---';
        const displayType = qrData.type === 'siswa' ? 'Siswa' : 
                           qrData.type === 'guru' ? 'Guru' : 
                           qrData.type === 'staff' ? 'Staff' : 'Unknown';
        const lembagaName = qrData.lembaga === 1 ? 'SD Al-Ma\'arif' :
                           qrData.lembaga === 2 ? 'SMP Al-Ma\'arif' :
                           qrData.lembaga === 3 ? 'SMA Al-Ma\'arif' : 'Unknown';
        
        // Show scan result
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="alert alert-info">
                    <h6>⏳ Memproses QR Code...</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Nama:</strong> ${displayName}</p>
                            <p class="mb-1"><strong>Nomor:</strong> ${displayNumber}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Role:</strong> ${displayType}</p>
                            <p class="mb-1"><strong>Lembaga:</strong> ${lembagaName}</p>
                        </div>
                    </div>
                    <small class="text-muted">Memproses absensi...</small>
                </div>
            `;
        }
        
        // Send to API for attendance processing
        processAttendance(decodedText, {
            nama: displayName,
            number: displayNumber,
            type: displayType,
            lembaga: lembagaName
        });
        
    } catch (error) {
        console.error('Error parsing QR code:', error);
        
        // Fallback for non-JSON QR codes
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="alert alert-warning">
                    <h6>⚠️ QR Code Terdeteksi (Format Tidak Dikenal)</h6>
                    <p class="mb-2"><strong>Data:</strong> ${decodedText}</p>
                    <small class="text-muted">Waktu: ${new Date().toLocaleString('id-ID')}</small>
                </div>
            `;
        }
        
        // Add to activity feed
        addToActivityFeed('QR Scan', decodedText);
    }
    
    // Auto-stop scanning after successful scan (optional)
    setTimeout(() => {
        stopScanning();
    }, 3000);
}

// Process attendance via API
async function processAttendance(qrCode, displayInfo) {
    try {
        const response = await fetch('/unified-gate/scan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                qr_code: qrCode
            })
        });
        
        const result = await response.json();
        
        // Update scan result display
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            if (result.success) {
                // Play success sound
                playSuccessSound();
                
                resultDiv.innerHTML = `
                    <div class="alert alert-success">
                        <h6>✅ Absensi Berhasil!</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Nama:</strong> ${displayInfo.nama}</p>
                                <p class="mb-1"><strong>Nomor:</strong> ${displayInfo.number}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Role:</strong> ${displayInfo.type}</p>
                                <p class="mb-1"><strong>Status:</strong> ${result.attendance?.status || 'Tercatat'}</p>
                            </div>
                        </div>
                        <small class="text-success">Waktu: ${new Date().toLocaleString('id-ID')}</small>
                    </div>
                `;
                
                // Add to activity feed with success status
                addToActivityFeed('Absensi Berhasil', `${displayInfo.nama} (${displayInfo.number}) - ${displayInfo.type}`);
                
            } else {
                // Play error sound
                playErrorSound();
                
                resultDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <h6>❌ Gagal Absensi</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Nama:</strong> ${displayInfo.nama}</p>
                                <p class="mb-1"><strong>Nomor:</strong> ${displayInfo.number}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Error:</strong> ${result.message}</p>
                            </div>
                        </div>
                        <small class="text-danger">Waktu: ${new Date().toLocaleString('id-ID')}</small>
                    </div>
                `;
                
                // Add to activity feed with error status
                addToActivityFeed('Absensi Gagal', `${displayInfo.nama} - ${result.message}`);
            }
            }
        }
        
        // Update statistics after processing
        updateStatistics();
        
    } catch (error) {
        console.error('Error processing attendance:', error);
        
        // Show error in result div
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <h6>🔥 Error Sistem</h6>
                    <p class="mb-1"><strong>Nama:</strong> ${displayInfo.nama}</p>
                    <p class="mb-1"><strong>Error:</strong> Gagal terhubung ke server</p>
                    <small class="text-danger">Waktu: ${new Date().toLocaleString('id-ID')}</small>
                </div>
            `;
        }
        
        addToActivityFeed('Error Sistem', `${displayInfo.nama} - Koneksi gagal`);
    }
}

// Update statistics from server
async function updateStatistics() {
    try {
        const response = await fetch('/unified-gate/stats');
        const result = await response.json();
        
        if (result.success) {
            // Calculate totals across all lembaga
            let totalScans = 0;
            let totalOnTime = 0; 
            let totalNormal = 0;
            
            Object.values(result.data).forEach(stats => {
                totalScans += stats.total_attendance;
                totalOnTime += stats.on_time;
                totalNormal += stats.normal;
            });
            
            // Update display
            document.getElementById('total-today').textContent = totalScans;
            document.getElementById('masuk-today').textContent = totalOnTime;
            document.getElementById('keluar-today').textContent = totalNormal;
            
            console.log('📊 Statistics updated:', { totalScans, totalOnTime, totalNormal });
        }
    } catch (error) {
        console.error('Error updating statistics:', error);
    }
}

// Add activity to feed
function addToActivityFeed(action, data) {
    const activityFeed = document.getElementById('activity-feed');
    if (activityFeed) {
        const timestamp = new Date().toLocaleTimeString('id-ID');
        const activityItem = `
            <div class="activity-item">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="bx bx-check text-white"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${action}</h6>
                        <p class="mb-0 text-muted small">${data}</p>
                        <small class="text-muted">${timestamp}</small>
                    </div>
                </div>
            </div>
        `;
        
        // Remove "waiting" message if exists
        const waitingMsg = activityFeed.querySelector('.text-center');
        if (waitingMsg) {
            waitingMsg.remove();
        }
        
        // Add new activity at top
        activityFeed.insertAdjacentHTML('afterbegin', activityItem);
        
        // Keep only last 5 activities
        const activities = activityFeed.querySelectorAll('.activity-item');
        if (activities.length > 5) {
            activities[activities.length - 1].remove();
        }
    }
}

// Time update function
function updateCurrentTime() {
    const timeElement = document.getElementById('currentTime');
    if (timeElement) {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID');
        timeElement.innerHTML = '<i class="bx bx-time me-1"></i> ' + timeString;
    }
}

// Check camera permissions
function checkCameraPermissions() {
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        console.log('✅ Camera API supported');
        return true;
    } else {
        console.warn('⚠️ Camera API not supported');
        return false;
    }
}

// Make functions global for onclick
window.testButton = testButton;
window.handleStartScan = handleStartScan;
window.stopScanning = stopScanning;

// DOM ready handler
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM Ready - Camera QR Scanner initialized');
    
    // Load initial statistics
    updateStatistics();
    
    // Set up periodic statistics refresh (every 30 seconds)
    setInterval(updateStatistics, 30000);
    
    // Check camera support
    if (!checkCameraPermissions()) {
        alert('Browser tidak mendukung akses camera. Gunakan browser modern seperti Chrome, Firefox, atau Safari.');
        return;
    }
    
    // Check HTML5-QrCode library
    if (typeof Html5Qrcode === 'undefined') {
        console.error('❌ HTML5-QrCode library not loaded');
        alert('Library QR Scanner tidak dimuat. Periksa koneksi internet.');
        return;
    } else {
        console.log('✅ HTML5-QrCode library loaded successfully');
    }
    
    // Check button existence
    const startBtn = document.getElementById('start-scan');
    const stopBtn = document.getElementById('stop-scan');
    const testBtn = document.getElementById('test-btn');
    const qrReader = document.getElementById('qr-reader');
    
    if (startBtn) {
        console.log('✅ Start button found');
    } else {
        console.error('❌ Start button NOT found');
    }
    
    if (stopBtn) {
        console.log('✅ Stop button found');
    } else {
        console.error('❌ Stop button NOT found');
    }
    
    if (qrReader) {
        console.log('✅ QR Reader container found');
    } else {
        console.error('❌ QR Reader container NOT found');
    }
    
    // Start time updates
    updateCurrentTime();
    setInterval(updateCurrentTime, 1000);
    
    console.log('✅ Camera QR Scanner initialization completed');
});

// Global error handler
window.addEventListener('error', function(e) {
    console.error('🚨 GLOBAL ERROR:', e.message, 'Line:', e.lineno);
});

// Handle camera permission requests
window.addEventListener('load', function() {
    // Pre-request camera permissions for better UX
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        console.log('🎥 Camera permissions check ready');
    }
});

console.log('✅ CAMERA QR SCANNER SCRIPT LOADED COMPLETELY');
</script>
@endsection
