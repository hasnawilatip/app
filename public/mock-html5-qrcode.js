// Mock HTML5 QR Code Library untuk testing offline
// File ini mensimulasikan library Html5Qrcode untuk testing

console.log('📦 Loading Mock Html5Qrcode Library...');

// Mock Html5Qrcode class
class MockHtml5Qrcode {
    constructor(elementId) {
        this.elementId = elementId;
        this.isScanning = false;
        console.log(`🎯 Mock Html5Qrcode created for element: ${elementId}`);
    }
    
    static getCameras() {
        console.log('📷 Mock getCameras called');
        return Promise.resolve([
            { id: 'mock-camera-1', label: 'Mock Front Camera' },
            { id: 'mock-camera-2', label: 'Mock Back Camera' }
        ]);
    }
    
    start(cameraIdOrConfig, config, qrCodeSuccessCallback, qrCodeErrorCallback) {
        console.log('▶️ Mock scanner start called');
        console.log('Camera:', cameraIdOrConfig);
        console.log('Config:', config);
        
        return new Promise((resolve, reject) => {
            setTimeout(() => {
                this.isScanning = true;
                console.log('✅ Mock scanner started');
                resolve();
                
                // Simulate successful scan after 3 seconds
                setTimeout(() => {
                    if (this.isScanning) {
                        const mockQrData = "eyJpZCI6MSwidHlwZSI6Imd1cnUiLCJuYW1lIjoiTW9jayBUZXN0IFVzZXIiLCJ0aW1lc3RhbXAiOjE2OTM1NjAwMDB9";
                        console.log('🎉 Mock QR detected:', mockQrData.substring(0, 30) + '...');
                        qrCodeSuccessCallback(mockQrData, { decodedText: mockQrData });
                    }
                }, 3000);
                
            }, 1000);
        });
    }
    
    stop() {
        console.log('⏹️ Mock scanner stop called');
        return new Promise((resolve) => {
            this.isScanning = false;
            setTimeout(() => {
                console.log('✅ Mock scanner stopped');
                resolve();
            }, 500);
        });
    }
    
    clear() {
        console.log('🧹 Mock scanner clear called');
        this.isScanning = false;
    }
}

// Export to global scope
window.Html5Qrcode = MockHtml5Qrcode;

console.log('✅ Mock Html5Qrcode Library loaded successfully');
