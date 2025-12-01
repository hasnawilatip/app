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
    
    /* QR Reader Styling - Force Single Camera Only */
    #qr-reader {
        width: 100% !important;
        max-width: 350px !important;
        margin: 0 auto !important;
        border: 2px solid #007bff !important;
        border-radius: 10px !important;
        overflow: hidden !important;
        position: relative !important;
        height: auto !important;
    }
    
    /* ONLY FIRST VIDEO - HIDE ALL OTHERS */
    #qr-reader video:first-of-type {
        width: 100% !important;
        height: auto !important;
        display: block !important;
        border-radius: 8px !important;
        position: static !important;
        z-index: 1 !important;
    }
    
    /* COMPLETELY HIDE ALL OTHER VIDEOS */
    #qr-reader video:nth-child(n+2) {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        position: absolute !important;
        left: -99999px !important;
        top: -99999px !important;
        width: 0 !important;
        height: 0 !important;
    }
    
    /* HIDE CANVAS VISUALLY but keep it functional */
    #qr-reader canvas {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: auto !important;
        opacity: 0 !important;
        pointer-events: none !important;
        z-index: 0 !important; /* Behind video */
    }
    
    /* Scanner overlay adjustments */
    #qr-reader #qr-shaded-region {
        border-width: 40px !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
    }
    
    /* Hide scanner paused overlay */
    #qr-reader div[style*="Scanner paused"] {
        display: none !important;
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
                <h1 class="mb-0">Ponpes Fajrul Hidayah Al-Ma'arif Batujai</h1>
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
                            ðŸ”Š Test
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
                        <h6 class="mb-0">ðŸ“Š Statistik Hari Ini</h6>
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
                        <h6 class="mb-0">âš¡ Aktivitas Terkini</h6>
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
// ðŸš€ SIMPLE QR SCANNER WITH AUDIO
console.log('ðŸš€ QR Scanner Loading...');

// Global variables
let html5QrcodeScanner = null;
let isScanning = false;
let audioEnabled = localStorage.getItem('gateAudioEnabled') !== 'false';

// Function to aggressively remove duplicates but keep canvas functional
function forceSingleCamera() {
    const qrReader = document.getElementById('qr-reader');
    if (!qrReader) return;
    
    // Get all videos
    const videos = qrReader.querySelectorAll('video');
    console.log('Found videos:', videos.length);
    
    // Keep only the first video, remove all others
    for (let i = 1; i < videos.length; i++) {
        console.log('Removing duplicate video', i);
        videos[i].remove();
    }
    
    // Get all canvases 
    const canvases = qrReader.querySelectorAll('canvas');
    console.log('Found canvases:', canvases.length);
    
    // Keep only first canvas, remove duplicates (but don't remove all)
    for (let i = 1; i < canvases.length; i++) {
        console.log('Removing duplicate canvas', i);
        canvases[i].remove();
    }
    
    // Ensure first video has proper styling
    const firstVideo = qrReader.querySelector('video');
    if (firstVideo) {
        firstVideo.style.width = '100%';
        firstVideo.style.height = 'auto';
        firstVideo.style.display = 'block';
        firstVideo.style.position = 'static';
        firstVideo.style.zIndex = '1';
        console.log('Video styled properly');
    }
    
    // Ensure canvas is invisible but functional
    const firstCanvas = qrReader.querySelector('canvas');
    if (firstCanvas) {
        firstCanvas.style.position = 'absolute';
        firstCanvas.style.top = '0';
        firstCanvas.style.left = '0';
        firstCanvas.style.width = '100%';
        firstCanvas.style.height = 'auto';
        firstCanvas.style.opacity = '0';
        firstCanvas.style.pointerEvents = 'none';
        firstCanvas.style.zIndex = '0';
        console.log('Canvas hidden but functional');
    }
}

// Function to clean up duplicate videos
function cleanupDuplicateVideos() {
    const qrReader = document.getElementById('qr-reader');
    if (qrReader) {
        // Find all video elements
        const videos = qrReader.querySelectorAll('video');
        
        // If more than 1 video, remove extras
        if (videos.length > 1) {
            console.log('Found', videos.length, 'videos, removing duplicates');
            for (let i = 1; i < videos.length; i++) {
                videos[i].remove();
            }
        }
        
        // Also check for multiple canvas elements
        const canvases = qrReader.querySelectorAll('canvas');
        if (canvases.length > 1) {
            console.log('Found', canvases.length, 'canvases, removing duplicates');
            for (let i = 1; i < canvases.length; i++) {
                canvases[i].remove();
            }
        }
    }
}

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
        
        console.log('ðŸ”Š Success beep');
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
        
        console.log('ðŸ”Š Error beep');
    } catch (error) {
        console.warn('Audio error:', error);
    }
}

// Toggle audio function
function toggleAudio() {
    audioEnabled = !audioEnabled;
    localStorage.setItem('gateAudioEnabled', audioEnabled.toString());
    updateAudioUI();
    console.log('ðŸ”Š Audio:', audioEnabled ? 'ON' : 'OFF');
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

// Fix video styling function
function fixVideoStyling() {
    console.log('🔧 Fixing video styling...');
    
    const qrReader = document.getElementById('qr-reader');
    if (!qrReader) {
        console.warn('QR reader not found');
        return;
    }
    
    // Force QR reader container styling
    qrReader.style.cssText = `
        width: 100% !important;
        max-width: 400px !important;
        margin: 0 auto !important;
        border: 3px solid #007bff !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        position: relative !important;
    `;
    
    // Fix video element
    const video = qrReader.querySelector('video');
    if (video) {
        video.style.cssText = `
            width: 100% !important;
            max-width: 400px !important;
            min-width: 300px !important;
            height: auto !important;
            min-height: 200px !important;
            display: block !important;
            border-radius: 8px !important;
        `;
        
        // Force video attributes
        video.removeAttribute('width');
        video.removeAttribute('height');
        video.setAttribute('style', video.style.cssText);
        
        console.log('✅ Video element fixed - Current style:', video.style.cssText);
    } else {
        console.warn('Video element not found');
    }
    
    // Fix canvas element
    const canvas = qrReader.querySelector('canvas');
    if (canvas) {
        canvas.style.cssText = `
            width: 100% !important;
            max-width: 400px !important;
            min-width: 300px !important;
            height: auto !important;
            min-height: 200px !important;
            display: block !important;
        `;
        
        // Force canvas attributes
        canvas.removeAttribute('width');
        canvas.removeAttribute('height');
        canvas.setAttribute('style', canvas.style.cssText);
        
        console.log('✅ Canvas element fixed');
    }
    
    // Hide scanner paused overlay
    const pausedOverlay = qrReader.querySelector('div[style*="Scanner paused"]');
    if (pausedOverlay) {
        pausedOverlay.style.display = 'none !important';
        console.log('✅ Paused overlay hidden');
    }
    
    // Hide any other overlay divs that might block the video
    const overlays = qrReader.querySelectorAll('div');
    overlays.forEach(overlay => {
        if (overlay.innerText && overlay.innerText.includes('Scanner paused')) {
            overlay.style.display = 'none !important';
        }
    });
    
    console.log('✅ Video styling force fixed');
}

// Start scanning function
function startScan() {
    console.log('Start scan clicked');
    
    if (isScanning) {
        alert('Scanner sudah aktif');
        return;
    }
    
    const startBtn = document.getElementById('start-scan');
    const stopBtn = document.getElementById('stop-scan');
    
    // Update UI
    if (startBtn) {
        startBtn.innerHTML = 'â³ Mengakses Camera...';
        startBtn.disabled = true;
    }
    
    try {
        // Initialize scanner directly
        html5QrcodeScanner = new Html5Qrcode("qr-reader");
        
        const config = {
            fps: 15, // Increased FPS for better detection
            qrbox: function(viewfinderWidth, viewfinderHeight) {
                // Make qrbox size more generous for easier scanning
                let minEdgePercentage = 0.8; // Increased from 0.7
                let minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
                let qrboxSize = Math.floor(minEdgeSize * minEdgePercentage);
                return {
                    width: Math.max(qrboxSize, 150), // Reduced minimum for easier detection
                    height: Math.max(qrboxSize, 150)
                };
            },
            aspectRatio: 1.0,
            videoConstraints: {
                width: { min: 320, ideal: 640, max: 1280 },
                height: { min: 240, ideal: 480, max: 720 },
                facingMode: "environment"
            },
            // Add more detection options
            experimentalFeatures: {
                useBarCodeDetectorIfSupported: true
            },
            rememberLastUsedCamera: true
        };
        
        // Start scanning
        html5QrcodeScanner.start(
            { facingMode: "environment" },
            config,
            (decodedText) => {
                console.log('🎯 QR DETECTED:', decodedText);
                console.log('📄 QR Length:', decodedText.length);
                console.log('📋 QR Preview:', decodedText.substring(0, 100) + '...');
                playSuccessBeep();
                onScanSuccess(decodedText);
            },
            (error) => {
                // Only log significant errors, not scanning noise
                if (error && !error.includes('NotFoundException')) {
                    console.warn('⚠️ QR Error:', error);
                }
            }
        ).then(() => {
            console.log('Scanner started');
            isScanning = true;
            
            if (startBtn) {
                startBtn.style.display = 'none';
            }
            if (stopBtn) {
                stopBtn.style.display = 'inline-block';
            }
            
            // Clean up duplicates and fix styling immediately after start
            setTimeout(() => {
                forceSingleCamera();
                fixVideoStyling();
            }, 100);
            
            // Multiple attempts to fix styling with increasing delays
            setTimeout(() => {
                forceSingleCamera();
                fixVideoStyling();
            }, 500);
            
            setTimeout(() => {
                forceSingleCamera();
                fixVideoStyling();
            }, 1000);
            
            setTimeout(() => {
                forceSingleCamera();
                fixVideoStyling();
            }, 2000);
            
            // Continuous monitoring for first 10 seconds
            const monitorInterval = setInterval(() => {
                forceSingleCamera(); // Force single camera every check
                
                const video = document.querySelector('#qr-reader video');
                if (video && (video.style.width === '0px' || video.clientWidth < 100)) {
                    console.log('Video still too small, fixing...');
                    fixVideoStyling();
                }
            }, 1000);
            
            // Stop monitoring after 10 seconds
            setTimeout(() => {
                clearInterval(monitorInterval);
                console.log('✅ Video monitoring stopped');
            }, 10000);
            
        }).catch((err) => {
            console.error('âŒ Camera error:', err);
            alert('Gagal mengakses camera: ' + err.message);
            
            if (startBtn) {
                startBtn.innerHTML = '<i class="bx bx-play me-2"></i> Mulai Scan';
                startBtn.disabled = false;
            }
        });
        
    } catch (error) {
        console.error('âŒ Scanner error:', error);
        alert('Error: ' + error.message);
        
        if (startBtn) {
            startBtn.innerHTML = '<i class="bx bx-play me-2"></i> Mulai Scan';
            startBtn.disabled = false;
        }
    }
}

// Stop scanning function
function stopScan() {
    console.log('ðŸ›‘ Stop scan clicked');
    
    if (html5QrcodeScanner && isScanning) {
        html5QrcodeScanner.stop().then(() => {
            console.log('âœ… Scanner stopped');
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
            console.error('âŒ Stop error:', err);
        });
    }
}

// Handle successful scan
function onScanSuccess(decodedText) {
    console.log('ï¿½ QR Code scanned:', decodedText);
    
    try {
        const qrData = JSON.parse(decodedText);
        const displayName = qrData.nama || 'Unknown';
        
        // Show processing message
        const resultDiv = document.getElementById('scan-result');
        if (resultDiv) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
                <div class="alert alert-info">
                    <h6>â³ Memproses QR Code...</h6>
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
                    <h6>âš ï¸ QR Code Tidak Dikenal</h6>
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
                        <h6>âœ… Absensi Berhasil!</h6>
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
                        <h6>âŒ Gagal Absensi</h6>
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
                    <h6>ðŸ”¥ Error Sistem</h6>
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
    
    // Set up MutationObserver to watch for video element changes
    const qrReader = document.getElementById('qr-reader');
    if (qrReader) {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    // Video or canvas added - force single camera immediately
                    setTimeout(() => {
                        forceSingleCamera();
                        fixVideoStyling();
                    }, 50);
                }
                if (mutation.type === 'attributes' && mutation.target.tagName === 'VIDEO') {
                    // Video attributes changed
                    setTimeout(() => {
                        forceSingleCamera();
                        fixVideoStyling();
                    }, 50);
                }
            });
        });
        
        observer.observe(qrReader, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['style', 'width', 'height']
        });
        
        console.log('✅ Video observer set up');
    }
    
    console.log('✅ Scanner ready');
});

console.log('âœ… Script loaded');
</script>
@endsection
