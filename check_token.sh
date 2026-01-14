#!/bin/bash

echo "================================================"
echo "🔍 CEK OAUTH2 TOKEN - SLEEPY PANDA"
echo "================================================"
echo ""

# Cek token terbaru di database
echo "📊 TOKEN DI DATABASE:"
echo "================================================"
php artisan tinker --execute="
\$tokens = DB::table('oauth_access_tokens')
    ->join('users', 'oauth_access_tokens.user_id', '=', 'users.id')
    ->select('oauth_access_tokens.*', 'users.email', 'users.name')
    ->orderBy('oauth_access_tokens.created_at', 'desc')
    ->limit(5)
    ->get();

echo 'Total tokens: ' . \$tokens->count() . PHP_EOL . PHP_EOL;

foreach(\$tokens as \$token) {
    echo '━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━' . PHP_EOL;
    echo '👤 User: ' . \$token->name . ' (' . \$token->email . ')' . PHP_EOL;
    echo '🆔 Token ID: ' . substr(\$token->id, 0, 40) . '...' . PHP_EOL;
    echo '📅 Created: ' . \$token->created_at . PHP_EOL;
    echo '⏰ Expires: ' . \$token->expires_at . PHP_EOL;
    
    \$expires = new DateTime(\$token->expires_at);
    \$now = new DateTime();
    
    if (\$expires > \$now) {
        \$diff = \$now->diff(\$expires);
        echo '✅ Status: ACTIVE (expires in ' . \$diff->format('%i') . ' minutes)' . PHP_EOL;
    } else {
        echo '❌ Status: EXPIRED' . PHP_EOL;
    }
    echo PHP_EOL;
}
"

echo ""
echo "================================================"
echo "💡 CARA CEK SAAT LOGIN:"
echo "================================================"
echo "1. Buka terminal baru"
echo "2. Jalankan: tail -f storage/logs/laravel.log"
echo "3. Login di browser"
echo "4. Lihat log muncul real-time!"
echo ""
echo "================================================"
echo "🧪 TEST API ENDPOINT:"
echo "================================================"
echo "curl http://127.0.0.1:8001/api/ping"
echo ""
