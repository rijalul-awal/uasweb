<!DOCTYPE html>
<html>
<head>
    <title>OAuth2 Token Checker - Sleepy Panda</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: #1a1d2e; 
            color: #e5e7eb; 
            font-family: 'Courier New', monospace;
            padding: 2rem;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            text-align: center;
        }
        .card {
            background: #2c3548;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .success { color: #10b981; }
        .error { color: #ef4444; }
        .warning { color: #f59e0b; }
        .info { color: #3b82f6; }
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            margin: 0.5rem 0.5rem 0.5rem 0;
        }
        button:hover { opacity: 0.9; }
        pre {
            background: #1a1d2e;
            padding: 1rem;
            border-radius: 6px;
            overflow-x: auto;
            margin-top: 0.5rem;
        }
        .token-display {
            background: #1a1d2e;
            padding: 1rem;
            border-radius: 6px;
            word-break: break-all;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }
        h3 { margin-bottom: 1rem; color: #667eea; }
        .status-active { color: #10b981; font-weight: bold; }
        .status-expired { color: #ef4444; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 OAuth2 Token Checker</h1>
            <p>Sleepy Panda - JWT Token Verification</p>
        </div>

        <div class="card">
            <h3>📊 Database Token Status</h3>
            <button onclick="checkDatabase()">🔄 Refresh Database Tokens</button>
            <div id="dbResult"></div>
        </div>

        <div class="card">
            <h3>🧪 Test API Endpoints</h3>
            <button onclick="testPublicAPI()">Test Public API (/api/ping)</button>
            <button onclick="testProtectedAPI()">Test Protected API (/api/user)</button>
            <div id="apiResult"></div>
        </div>

        <div class="card">
            <h3>🔑 Session Token</h3>
            <button onclick="checkSessionToken()">Check Session Token</button>
            <button onclick="clearToken()">Clear Token</button>
            <div id="sessionResult"></div>
        </div>

        <div class="card">
            <h3>📝 Instructions</h3>
            <ol style="line-height: 1.8; margin-left: 1.5rem;">
                <li>Login di <a href="/login" style="color: #667eea;">/login</a> untuk generate token</li>
                <li>Klik "Check Session Token" untuk lihat token di session</li>
                <li>Klik "Refresh Database Tokens" untuk lihat tokens di database</li>
                <li>Test API endpoints dengan token yang ter-generate</li>
            </ol>
        </div>
    </div>

    <script>
        async function checkDatabase() {
            const result = document.getElementById('dbResult');
            result.innerHTML = '<p class="info">⏳ Loading database tokens...</p>';
            
            try {
                const response = await fetch('/api/check-tokens');
                const data = await response.json();
                
                if (data.success) {
                    let html = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
                    result.innerHTML = html;
                } else {
                    result.innerHTML = '<p class="warning">⚠️ No tokens found or API error</p>';
                }
            } catch (error) {
                result.innerHTML = '<p class="error">❌ Error: ' + error.message + '</p>';
            }
        }

        async function testPublicAPI() {
            const result = document.getElementById('apiResult');
            result.innerHTML = '<p class="info">⏳ Testing public API...</p>';
            
            try {
                const response = await fetch('/api/ping');
                const data = await response.json();
                result.innerHTML = '<p class="success">✅ Public API Success!</p><pre>' + JSON.stringify(data, null, 2) + '</pre>';
            } catch (error) {
                result.innerHTML = '<p class="error">❌ Error: ' + error.message + '</p>';
            }
        }

        async function testProtectedAPI() {
            const result = document.getElementById('apiResult');
            const token = sessionStorage.getItem('api_token');
            
            if (!token) {
                result.innerHTML = '<p class="error">❌ No token found! Please login first.</p>';
                return;
            }
            
            result.innerHTML = '<p class="info">⏳ Testing protected API with token...</p>';
            
            try {
                const response = await fetch('/api/user', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                
                if (response.ok) {
                    result.innerHTML = '<p class="success">✅ Protected API Success! Token is valid.</p><pre>' + JSON.stringify(data, null, 2) + '</pre>';
                } else {
                    result.innerHTML = '<p class="error">❌ Authentication Failed!</p><pre>' + JSON.stringify(data, null, 2) + '</pre>';
                }
            } catch (error) {
                result.innerHTML = '<p class="error">❌ Error: ' + error.message + '</p>';
            }
        }

        function checkSessionToken() {
            const result = document.getElementById('sessionResult');
            const token = sessionStorage.getItem('api_token');
            
            if (token) {
                result.innerHTML = `
                    <p class="success">✅ Token found in session!</p>
                    <div class="token-display">
                        <strong>Token (first 100 chars):</strong><br>
                        ${token.substring(0, 100)}...
                        <br><br>
                        <strong>Length:</strong> ${token.length} characters
                    </div>
                `;
            } else {
                result.innerHTML = '<p class="warning">⚠️ No token in session. Please login first.</p>';
            }
        }

        function clearToken() {
            sessionStorage.removeItem('api_token');
            document.getElementById('sessionResult').innerHTML = '<p class="success">✅ Token cleared from session</p>';
        }

        // Auto-check on page load
        window.onload = function() {
            checkSessionToken();
        };
    </script>
</body>
</html>
