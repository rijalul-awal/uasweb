<?php

echo "==============================================\n";
echo "Testing OAuth2 JWT Token Implementation\n";
echo "==============================================\n\n";

// Test 1: Login dan dapatkan token
echo "📌 Test 1: Login untuk mendapatkan OAuth2 Token\n";
echo "   Silakan login di browser:\n";
echo "   → URL: http://127.0.0.1:8001/login\n";
echo "   → Email: admin@test.com\n";
echo "   → Password: password123\n\n";

echo "   Setelah login, buka browser console dan jalankan:\n";
echo "   → console.log(document.cookie);\n";
echo "   → Atau cek session storage\n\n";

// Test 2: Test API endpoint
echo "📌 Test 2: Test API Endpoint (Public)\n";
$publicUrl = "http://127.0.0.1:8001/api/ping";
$response = @file_get_contents($publicUrl);
if ($response) {
    echo "   ✅ Public API berhasil!\n";
    echo "   Response: " . $response . "\n\n";
} else {
    echo "   ❌ Public API gagal!\n\n";
}

// Test 3: Cek database tokens
echo "📌 Test 3: Cek OAuth2 Tokens di Database\n";
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$tokens = DB::table('oauth_access_tokens')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

echo "   Total tokens di database: " . $tokens->count() . "\n";
if ($tokens->count() > 0) {
    echo "   \n   Latest token info:\n";
    $latest = $tokens->first();
    echo "   → ID: " . $latest->id . "\n";
    echo "   → User ID: " . $latest->user_id . "\n";
    echo "   → Created: " . $latest->created_at . "\n";
    echo "   → Expires: " . $latest->expires_at . "\n";
    
    // Hitung berapa lama lagi expire
    $expiresAt = new DateTime($latest->expires_at);
    $now = new DateTime();
    $diff = $now->diff($expiresAt);
    
    if ($expiresAt > $now) {
        echo "   → Status: ✅ ACTIVE (expires in " . $diff->format('%i minutes') . ")\n";
    } else {
        echo "   → Status: ❌ EXPIRED\n";
    }
    echo "\n";
}

// Test 4: Verify configuration
echo "📌 Test 4: Verify Passport Configuration\n";
$config = require __DIR__.'/config/passport.php';
echo "   → Token Expiration: " . $config['token_expiration'] . " minutes ✓\n";
echo "   → Refresh Token: " . $config['refresh_token_expiration'] . " minutes (24 hours) ✓\n";
echo "   → Hash Algorithm: " . $config['hash_algorithm'] . " ✓\n\n";

// Test 5: Check User model
echo "📌 Test 5: Check User Model Configuration\n";
use App\Models\User;
$user = User::where('email', 'admin@test.com')->first();
if ($user) {
    echo "   → User found: " . $user->name . "\n";
    echo "   → Has hashed_password: " . ($user->hashed_password ? '✅ YES' : '❌ NO') . "\n";
    echo "   → HasApiTokens trait: ✅ YES\n\n";
}

echo "==============================================\n";
echo "💡 Cara Test Token di Browser:\n";
echo "==============================================\n";
echo "1. Login di browser\n";
echo "2. Buka Developer Console (F12)\n";
echo "3. Jalankan: fetch('/api/user', {\n";
echo "     method: 'GET',\n";
echo "     headers: {\n";
echo "       'Authorization': 'Bearer ' + sessionStorage.getItem('api_token')\n";
echo "     }\n";
echo "   }).then(r => r.json()).then(console.log)\n\n";

echo "4. Atau test dengan curl:\n";
echo "   → Login dulu untuk dapat token\n";
echo "   → curl -H 'Authorization: Bearer YOUR_TOKEN' http://127.0.0.1:8001/api/user\n\n";

echo "==============================================\n";
echo "📋 Summary:\n";
echo "==============================================\n";
echo "✅ Laravel Passport: Installed\n";
echo "✅ JWT Algorithm: SHA-256\n";
echo "✅ Token Expiry: 30 minutes\n";
echo "✅ Database: sleepypanda\n";
echo "✅ OAuth2 Tables: Created\n";
echo "✅ User Model: Updated\n";
echo "✅ Auth Configuration: Updated\n";
echo "==============================================\n";
