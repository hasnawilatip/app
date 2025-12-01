<?php
/**
 * Direct Print Menu Test
 * Test print menu langsung tanpa melalui Laravel route
 */

echo "<h2>🔧 Direct Print Menu Diagnostic</h2>";

// Check file existence
$printMenuFile = __DIR__ . '/public/qr-print-simple.html';
$fileExists = file_exists($printMenuFile);

echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>📁 File Status</h3>";
echo "<p><strong>Print Menu File:</strong> " . ($fileExists ? "✅ EXISTS" : "❌ MISSING") . "</p>";

if ($fileExists) {
    echo "<p><strong>File Path:</strong> <code>{$printMenuFile}</code></p>";
    echo "<p><strong>File Size:</strong> " . number_format(filesize($printMenuFile)) . " bytes</p>";
    echo "<p><strong>Last Modified:</strong> " . date('Y-m-d H:i:s', filemtime($printMenuFile)) . "</p>";
    
    // Read first few lines to check content
    $content = file_get_contents($printMenuFile, false, null, 0, 500);
    echo "<p><strong>Content Preview:</strong></p>";
    echo "<pre style='background: white; padding: 10px; border-radius: 5px; font-size: 12px; overflow-x: auto;'>";
    echo htmlspecialchars($content) . "...";
    echo "</pre>";
}
echo "</div>";

// Direct access test
echo "<div style='background: #e7f3ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>🔗 Direct Access Test</h3>";

$directUrl = "http://" . $_SERVER['HTTP_HOST'] . "/public/qr-print-simple.html";
echo "<p>Test akses langsung ke file print menu:</p>";
echo "<p><strong>Direct URL:</strong> <a href='{$directUrl}' target='_blank'>{$directUrl}</a></p>";

echo "<div style='margin: 15px 0;'>";
echo "<a href='{$directUrl}' target='_blank' style='background: #007bff; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px;'>";
echo "🖨️ Open Direct Print Menu";
echo "</a>";
echo "</div>";
echo "</div>";

// Laravel route test
echo "<div style='background: #f0fff0; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>🚀 Laravel Route Test</h3>";

$laravelUrl = "http://localhost:8003/lembaga/1/gate-attendance/qr-codes/print-menu";
echo "<p>Test akses melalui Laravel route:</p>";
echo "<p><strong>Laravel URL:</strong> <a href='{$laravelUrl}' target='_blank'>{$laravelUrl}</a></p>";

echo "<div style='margin: 15px 0;'>";
echo "<a href='{$laravelUrl}' target='_blank' style='background: #28a745; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px;'>";
echo "🌐 Open Laravel Print Menu";
echo "</a>";
echo "</div>";
echo "</div>";

// Troubleshooting guide
echo "<div style='background: #fff3cd; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>🔧 Troubleshooting Guide</h3>";
echo "<p><strong>Jika print tidak responsif, coba langkah berikut:</strong></p>";
echo "<ol>";
echo "<li><strong>Check JavaScript Console:</strong> Buka Developer Tools (F12) → Console tab, lihat ada error atau tidak</li>";
echo "<li><strong>Test Direct Access:</strong> Gunakan link 'Direct Print Menu' di atas untuk bypass Laravel</li>";
echo "<li><strong>Check Browser:</strong> Coba browser lain (Chrome, Firefox, Edge)</li>";
echo "<li><strong>Check Data:</strong> Pastikan ada QR data di localStorage</li>";
echo "<li><strong>Disable Extensions:</strong> Matikan browser extensions sementara</li>";
echo "</ol>";

echo "<p><strong>Common Issues:</strong></p>";
echo "<ul>";
echo "<li><strong>JavaScript Error:</strong> Check console untuk error syntax atau runtime</li>";
echo "<li><strong>No Data:</strong> Generate QR codes dulu dari bulk QR page</li>";
echo "<li><strong>Pop-up Blocked:</strong> Allow pop-ups untuk domain ini</li>";
echo "<li><strong>CSS/JS Not Loading:</strong> Check network tab di developer tools</li>";
echo "</ul>";
echo "</div>";

// JavaScript diagnostic
echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>⚡ JavaScript Diagnostic</h3>";
echo "<p>Test JavaScript functions dan event handlers:</p>";

echo "<button onclick='testBasicJS()' style='background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; margin: 5px; cursor: pointer;'>";
echo "Test Basic JS";
echo "</button>";

echo "<button onclick='testLocalStorage()' style='background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; margin: 5px; cursor: pointer;'>";
echo "Test localStorage";
echo "</button>";

echo "<button onclick='testPrintFunction()' style='background: #ffc107; color: #212529; padding: 10px 15px; border: none; border-radius: 5px; margin: 5px; cursor: pointer;'>";
echo "Test Print Function";
echo "</button>";

echo "<div id='jsResult' style='background: white; padding: 15px; border-radius: 5px; margin: 10px 0; min-height: 50px;'>";
echo "<em>Click buttons above to run JavaScript tests...</em>";
echo "</div>";
echo "</div>";

?>

<script>
function testBasicJS() {
    const result = document.getElementById('jsResult');
    
    try {
        // Test basic JavaScript
        const testObj = {
            timestamp: new Date().toISOString(),
            random: Math.random(),
            test: 'JavaScript works!'
        };
        
        result.innerHTML = `
            <strong>✅ Basic JavaScript Test Passed!</strong><br>
            Timestamp: ${testObj.timestamp}<br>
            Random: ${testObj.random}<br>
            Message: ${testObj.test}<br>
            <br>
            <em>JavaScript execution is working correctly.</em>
        `;
        
    } catch (error) {
        result.innerHTML = `
            <strong>❌ Basic JavaScript Test Failed!</strong><br>
            Error: ${error.message}<br>
            <br>
            <em>There's a JavaScript execution issue.</em>
        `;
    }
}

function testLocalStorage() {
    const result = document.getElementById('jsResult');
    
    try {
        // Test localStorage
        const testData = {
            test: 'localStorage works',
            timestamp: new Date().toISOString(),
            number: 12345
        };
        
        localStorage.setItem('jsTest', JSON.stringify(testData));
        const retrieved = JSON.parse(localStorage.getItem('jsTest'));
        
        const hasQRData = localStorage.getItem('qrPrintData') !== null;
        
        result.innerHTML = `
            <strong>✅ localStorage Test Passed!</strong><br>
            Test Data Stored: ${JSON.stringify(testData)}<br>
            Test Data Retrieved: ${JSON.stringify(retrieved)}<br>
            QR Print Data Present: ${hasQRData ? '✅ Yes' : '❌ No'}<br>
            Total Items: ${localStorage.length}<br>
            <br>
            <em>localStorage is working correctly.</em>
        `;
        
        // Clean up
        localStorage.removeItem('jsTest');
        
    } catch (error) {
        result.innerHTML = `
            <strong>❌ localStorage Test Failed!</strong><br>
            Error: ${error.message}<br>
            <br>
            <em>localStorage is not working or disabled.</em>
        `;
    }
}

function testPrintFunction() {
    const result = document.getElementById('jsResult');
    
    try {
        // Test print function availability
        const printAvailable = typeof window.print === 'function';
        
        if (printAvailable) {
            result.innerHTML = `
                <strong>✅ Print Function Test Started!</strong><br>
                Print Function Available: ✅ Yes<br>
                Browser: ${navigator.userAgent.split(' ').slice(-1)[0]}<br>
                <br>
                <em>Print dialog should open (check for popup blocker)...</em><br>
                <br>
                <small>If print dialog doesn't open, check browser settings and popup blockers.</small>
            `;
            
            // Trigger print with small delay
            setTimeout(() => {
                window.print();
            }, 1000);
            
        } else {
            result.innerHTML = `
                <strong>❌ Print Function Not Available!</strong><br>
                This browser doesn't support window.print()<br>
                Browser: ${navigator.userAgent}<br>
                <br>
                <em>Try a different browser (Chrome, Firefox, Safari).</em>
            `;
        }
        
    } catch (error) {
        result.innerHTML = `
            <strong>❌ Print Function Test Failed!</strong><br>
            Error: ${error.message}<br>
            <br>
            <em>Print function test encountered an error.</em>
        `;
    }
}

// Auto-run diagnostic on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Print Menu Diagnostic loaded');
    
    // Show current environment info
    const envInfo = {
        userAgent: navigator.userAgent,
        localStorage: typeof(Storage) !== "undefined",
        printSupport: typeof window.print === 'function',
        url: window.location.href
    };
    
    console.log('Environment Info:', envInfo);
});
</script>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

code {
    background: #e9ecef;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

button:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}
</style>
