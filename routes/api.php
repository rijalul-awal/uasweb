<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Protected by OAuth2 Passport)
|--------------------------------------------------------------------------
|
| These routes are protected by Passport's OAuth2 authentication.
| Access requires a valid JWT token with 30-minute expiration.
|
*/

// Test endpoint - requires OAuth2 authentication
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return response()->json([
        'success' => true,
        'user' => $request->user(),
        'token_valid' => true,
        'message' => 'OAuth2 authentication successful'
    ]);
});

// Public endpoint - test without auth
Route::get('/ping', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working',
        'timestamp' => now()->toDateTimeString()
    ]);
});

// Check tokens in database (public for testing)
Route::get('/check-tokens', function () {
    $tokens = \DB::table('oauth_access_tokens')
        ->join('users', 'oauth_access_tokens.user_id', '=', 'users.id')
        ->select(
            'oauth_access_tokens.id as token_id',
            'oauth_access_tokens.user_id',
            'oauth_access_tokens.created_at',
            'oauth_access_tokens.expires_at',
            'users.name',
            'users.email'
        )
        ->orderBy('oauth_access_tokens.created_at', 'desc')
        ->limit(5)
        ->get()
        ->map(function($token) {
            $expires = new DateTime($token->expires_at);
            $now = new DateTime();
            $isActive = $expires > $now;
            
            return [
                'token_id' => substr($token->token_id, 0, 40) . '...',
                'user' => [
                    'id' => $token->user_id,
                    'name' => $token->name,
                    'email' => $token->email
                ],
                'created_at' => $token->created_at,
                'expires_at' => $token->expires_at,
                'status' => $isActive ? 'ACTIVE' : 'EXPIRED',
                'minutes_remaining' => $isActive ? $now->diff($expires)->i : 0
            ];
        });
    
    return response()->json([
        'success' => true,
        'total_tokens' => $tokens->count(),
        'tokens' => $tokens
    ]);
});
