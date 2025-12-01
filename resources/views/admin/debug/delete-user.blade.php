<!DOCTYPE html>
<html>
<head>
    <title>Debug Delete User - Test User Web Delete</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; }
        .debug-box { 
            border: 1px solid #ddd; 
            padding: 20px; 
            margin: 15px 0; 
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .info { color: #007bff; }
        .warning { color: #ffc107; }
        #log { 
            background: #f8f9fa; 
            padding: 15px; 
            height: 300px; 
            overflow-y: scroll; 
            font-family: monospace;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button { 
            padding: 10px 20px; 
            margin: 5px; 
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-danger { background: #dc3545; color: white; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-success { background: #28a745; color: white; }
        
        .user-info { background: #e7f3ff; }
        .controls { background: #fff3cd; }
        .log-container { background: #f8f9fa; }
        
        h1 { color: #333; }
        h3 { color: #555; margin-top: 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Laravel Debug - Delete User Issue</h1>
        
        <div class="debug-box user-info">
            <h3>👤 Target User Information</h3>
            <p><strong>Name:</strong> Test User Web Delete</p>
            <p><strong>Email:</strong> testwebdelete@example.com</p>
            <p><strong>Phone:</strong> 081234567891</p>
            <p><strong>Expected User ID:</strong> 234</p>
            <p><strong>Issue:</strong> Cannot be deleted from admin interface</p>
            <p><strong>CSRF Token:</strong> <code>{{ substr(csrf_token(), 0, 20) }}...</code></p>
        </div>
        
        <div class="debug-box controls">
            <h3>🛠️ Debug Test Controls</h3>
            <button id="test-csrf" class="btn-info">1. Test CSRF Token</button>
            <button id="check-user" class="btn-info">2. Check User Exists</button>
            <button id="test-route" class="btn-info">3. Test Delete Route</button>
            <button id="test-ajax" class="btn-warning">4. Test AJAX Delete</button>
            <button id="simulate-click" class="btn-warning">5. Simulate Delete Click</button>
            <button id="actual-delete" class="btn-danger">⚠️ ACTUAL DELETE</button>
        </div>
        
        <div class="debug-box log-container">
            <h3>📋 Debug Log Output</h3>
            <div id="log"></div>
            <button onclick="document.getElementById('log').innerHTML=''" class="btn-info" style="margin-top: 10px;">Clear Log</button>
        </div>
        
        <div class="debug-box">
            <h3>📝 Back to Admin</h3>
            <a href="{{ route('admin.users.index') }}" class="btn-success">← Back to User Management</a>
            <a href="{{ route('admin.dashboard') }}" class="btn-info">← Back to Dashboard</a>
        </div>
    </div>
    
    <script>
        function log(message, type = 'info') {
            const logDiv = document.getElementById('log');
            const timestamp = new Date().toLocaleTimeString();
            const className = type === 'error' ? 'error' : type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info';
            logDiv.innerHTML += `<div class="${className}">[${timestamp}] ${message}</div>`;
            logDiv.scrollTop = logDiv.scrollHeight;
        }
        
        // 1. Test CSRF Token
        document.getElementById('test-csrf').addEventListener('click', function() {
            log('🔍 Testing CSRF Token availability...');
            
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            if (csrfMeta && csrfMeta.content) {
                log('✅ CSRF Token found: ' + csrfMeta.content.substring(0, 20) + '...', 'success');
                log('📏 Token length: ' + csrfMeta.content.length + ' characters', 'info');
            } else {
                log('❌ CSRF Token not found!', 'error');
            }
        });
        
        // 2. Check User Exists
        document.getElementById('check-user').addEventListener('click', function() {
            log('🔍 Checking if user exists...');
            
            fetch('/admin/users/234', {
                method: 'GET',
                headers: {
                    'Accept': 'text/html,application/json',
                }
            })
            .then(response => {
                log(`📡 GET /admin/users/234: ${response.status} ${response.statusText}`, response.ok ? 'success' : 'error');
                
                if (response.ok) {
                    log('✅ User exists and is accessible', 'success');
                } else if (response.status === 404) {
                    log('❌ User not found (404)', 'error');
                } else if (response.status === 403) {
                    log('❌ Access forbidden (403)', 'error');
                } else {
                    log(`❌ Unexpected response: ${response.status}`, 'error');
                }
            })
            .catch(error => {
                log('❌ Error checking user: ' + error.message, 'error');
            });
        });
        
        // 3. Test Delete Route
        document.getElementById('test-route').addEventListener('click', function() {
            log('🔍 Testing delete route with HEAD request...');
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            
            fetch('/admin/users/234', {
                method: 'HEAD',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => {
                log(`📡 HEAD /admin/users/234: ${response.status}`, response.ok ? 'success' : 'warning');
                
                if (response.ok) {
                    log('✅ Route is accessible', 'success');
                } else {
                    log('⚠️ Route may have restrictions', 'warning');
                }
            })
            .catch(error => {
                log('❌ Route test error: ' + error.message, 'error');
            });
        });
        
        // 4. Test AJAX Delete
        document.getElementById('test-ajax').addEventListener('click', function() {
            log('🔍 Testing AJAX DELETE request...');
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            
            fetch('/admin/users/234', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                log(`📡 DELETE Response: ${response.status} ${response.statusText}`, response.ok ? 'success' : 'error');
                
                if (response.redirected) {
                    log(`🔄 Redirected to: ${response.url}`, 'info');
                }
                
                const contentType = response.headers.get('content-type');
                log(`📄 Content-Type: ${contentType}`, 'info');
                
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    return response.text();
                }
            })
            .then(data => {
                if (typeof data === 'object') {
                    log('📝 JSON Response: ' + JSON.stringify(data, null, 2), 'info');
                } else {
                    log('📝 Text Response (first 200 chars): ' + data.substring(0, 200) + '...', 'info');
                }
            })
            .catch(error => {
                log('❌ AJAX DELETE Error: ' + error.message, 'error');
            });
        });
        
        // 5. Simulate Delete Click
        document.getElementById('simulate-click').addEventListener('click', function() {
            log('🎬 Simulating exact delete button click behavior...');
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            
            // Ask for confirmation just like the real UI
            const confirmed = confirm('Apakah Anda yakin ingin menghapus user "Test User Web Delete"?\\n\\nTindakan ini tidak dapat dibatalkan!');
            if (!confirmed) {
                log('❌ User cancelled confirmation dialog', 'warning');
                return;
            }
            
            log('✅ User confirmed deletion', 'success');
            log('🔨 Creating form exactly as UI does...', 'info');
            
            // Create form exactly like the UI
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/users/234';
            form.style.display = 'none';
            
            // CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
            
            // Method override
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            log('✅ Form structure created', 'success');
            log(`📝 Action: ${form.action}`, 'info');
            log(`📝 Method: ${form.method}`, 'info');
            log(`📝 CSRF: ${csrfInput.value.substring(0, 20)}...`, 'info');
            log(`📝 Override: ${methodInput.value}`, 'info');
            
            document.body.appendChild(form);
            log('✅ Form added to DOM', 'success');
            
            // Simulate the submission but don't actually do it
            log('⚠️ Form ready to submit, but stopping here for safety', 'warning');
            log('💡 Use "ACTUAL DELETE" if you want to really submit', 'info');
            
            // Show what would happen
            log('🔮 If submitted, form would POST to: ' + form.action, 'info');
            log('🔮 With _method=DELETE and _token=' + csrfToken.substring(0, 10) + '...', 'info');
            
            // Cleanup
            setTimeout(() => {
                if (document.body.contains(form)) {
                    document.body.removeChild(form);
                    log('🗑️ Test form removed', 'info');
                }
            }, 3000);
        });
        
        // 6. Actual Delete
        document.getElementById('actual-delete').addEventListener('click', function() {
            const warning = '🚨 DANGER ZONE 🚨\\n\\n' +
                          'This will ACTUALLY delete the user:\\n\\n' +
                          'Name: Test User Web Delete\\n' +
                          'Email: testwebdelete@example.com\\n' +
                          'ID: 234\\n\\n' +
                          '⚠️ THIS ACTION CANNOT BE UNDONE!\\n\\n' +
                          'Are you absolutely sure?';
            
            if (!confirm(warning)) {
                log('❌ Actual deletion cancelled', 'warning');
                return;
            }
            
            const finalWarning = '🚨 FINAL CONFIRMATION 🚨\\n\\n' +
                               'User will be permanently deleted from database!\\n\\n' +
                               'Type "DELETE" in the next prompt to confirm.';
            
            const confirmText = prompt(finalWarning + '\\n\\nType DELETE to confirm:');
            if (confirmText !== 'DELETE') {
                log('❌ Final confirmation failed. User must type "DELETE"', 'error');
                return;
            }
            
            log('🚨 PERFORMING ACTUAL DELETION - NO TURNING BACK!', 'error');
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/users/234';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            log('💥 SUBMITTING DELETE FORM NOW...', 'error');
            
            document.body.appendChild(form);
            form.submit();
        });
        
        // Initialize
        log('🚀 Laravel Debug Tool Loaded');
        log('🎯 Target: Test User Web Delete (ID: 234)');
        log('🔑 CSRF Token: {{ substr(csrf_token(), 0, 20) }}...');
        log('📍 Base URL: {{ url("/") }}');
        log('👤 Current User: {{ auth()->user()->name ?? "Not authenticated" }}');
        log('💡 Follow the numbered steps to diagnose the deletion issue');
    </script>
</body>
</html>
