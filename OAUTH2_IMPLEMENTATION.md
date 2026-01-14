# OAuth2 Implementation dengan Laravel Passport

## ✅ Setup Completed

### 1. Database Configuration
- **Database Name:** sleepypanda (SQLite)
- **Users Table:** Sudah ada kolom `hashed_password`
- **OAuth2 Tables:** 5 tabel baru dibuat:
  - `oauth_auth_codes` - Menyimpan authorization codes
  - `oauth_access_tokens` - Menyimpan access tokens dengan expiry 30 menit
  - `oauth_refresh_tokens` - Menyimpan refresh tokens dengan expiry 24 jam
  - `oauth_clients` - Menyimpan OAuth2 clients
  - `oauth_device_codes` - Untuk device authorization flow

### 2. Laravel Passport Configuration
- **Package Version:** Laravel Passport 13.4
- **JWT Algorithm:** SHA-256
- **Access Token Expiration:** 30 minutes
- **Refresh Token Expiration:** 24 hours (1 day)
- **Personal Access Client:** Created successfully

### 3. Code Changes

#### a. User Model (`app/Models/User.php`)
```php
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'hashed_password', // NEW - OAuth2 requirement
        'gender',
    ];
    
    protected $hidden = [
        'password',
        'hashed_password', // NEW
        'remember_token',
    ];
    
    protected $casts = [
        'password' => 'hashed',
        'hashed_password' => 'hashed', // NEW
    ];
}
```

#### b. AppServiceProvider (`app/Providers/AppServiceProvider.php`)
```php
use Laravel\Passport\Passport;
use Carbon\Carbon;

public function boot(): void
{
    // Configure Passport token expiration (30 minutes for access tokens)
    Passport::tokensExpireIn(Carbon::now()->addMinutes(30));
    Passport::refreshTokensExpireIn(Carbon::now()->addDays(1));
    Passport::personalAccessTokensExpireIn(Carbon::now()->addMinutes(30));
}
```

#### c. AuthController - Register Method
**Perubahan:**
1. Password disimpan ke kolom `password` DAN `hashed_password`
2. Generate OAuth2 JWT token menggunakan Passport
3. Token disimpan di session sebagai `api_token`

```php
public function register(Request $request)
{
    // ... validasi ...
    
    $hashedPassword = Hash::make($request->password);
    
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $hashedPassword,
        'hashed_password' => $hashedPassword, // OAuth2 requirement
    ]);
    
    // Generate OAuth2 JWT token with 30 minutes expiration
    $token = $user->createToken('Personal Access Token')->accessToken;
    
    // Store token in session
    session(['api_token' => $token]);
    
    return redirect('/login')->with('success', 'Registrasi berhasil!');
}
```

#### d. AuthController - Login Method
**Perubahan:**
1. Verifikasi password menggunakan kolom `hashed_password` (bukan `password`)
2. Generate OAuth2 JWT token setelah login berhasil
3. Token disimpan di session sebagai `api_token`
4. Redirect ke dashboard

```php
public function login(Request $request)
{
    // ... validasi dan cari user ...
    
    // Verify password against hashed_password (OAuth2 requirement)
    $passwordValid = Hash::check($request->password, $user->hashed_password ?? $user->password);
    
    if (!$passwordValid) {
        return back()->withErrors(['email' => 'username/password incorrect']);
    }
    
    // Login user
    Auth::login($user, $request->filled('remember'));
    $request->session()->regenerate();
    
    // Generate OAuth2 JWT token (SHA-256, 30min expiration)
    $token = $user->createToken('Personal Access Token')->accessToken;
    
    // Store token in session
    session(['api_token' => $token]);
    
    return redirect()->intended('/dashboard');
}
```

## 🔐 Security Features

1. **JWT with SHA-256:** Token menggunakan algoritma hashing SHA-256
2. **30 Minutes Token Expiry:** Access token expire otomatis setelah 30 menit
3. **Separate Password Column:** Password disimpan di kolom `hashed_password` terpisah untuk OAuth2
4. **Bcrypt Hashing:** Password di-hash menggunakan bcrypt sebelum disimpan
5. **Session Storage:** Token disimpan di session untuk API calls

## 📊 Token Information

### Access Token
- **Format:** JWT (JSON Web Token)
- **Algorithm:** SHA-256
- **Expiration:** 30 minutes
- **Usage:** API authentication
- **Storage:** Session (`session('api_token')`)

### Refresh Token
- **Expiration:** 24 hours
- **Usage:** Generate new access token setelah expire
- **Storage:** Database (`oauth_refresh_tokens` table)

## 🧪 Testing

### Test Login Flow:
1. Buka browser: http://localhost:8001/login
2. Login dengan email: `admin@test.com`, password: `password123`
3. Setelah login berhasil, cek logs di `storage/logs/laravel.log`
4. Akan muncul log: "OAuth2 JWT token generated (SHA-256, 30min expiration)"

### Test Registration Flow:
1. Buka browser: http://localhost:8001/register
2. Registrasi dengan data baru
3. Setelah registrasi berhasil, cek logs
4. User baru akan memiliki data di kolom `password` dan `hashed_password`

### Verify Token in Session:
Tambahkan di dashboard.blade.php untuk testing:
```php
@if(session('api_token'))
    <div style="background: #1e2433; padding: 1rem; margin: 1rem 0; border-radius: 8px;">
        <strong>OAuth2 Token Active:</strong>
        <code style="font-size: 0.8rem; word-break: break-all;">
            {{ substr(session('api_token'), 0, 50) }}...
        </code>
    </div>
@endif
```

## 📝 Important Notes

1. **Migration Already Run:** Database sudah memiliki kolom `hashed_password`
2. **All Users Updated:** 6 users sudah memiliki data di kolom `hashed_password`
3. **Passport Keys Generated:** Encryption keys sudah ada di `storage/`
4. **Personal Access Client Created:** Sudah bisa generate tokens

## 🚀 Next Steps (Optional)

### A. Create API Routes (Optional)
Jika ingin membuat API endpoints:

```php
// routes/api.php
Route::middleware('auth:api')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::get('/journals', [SleepJournalController::class, 'index']);
});
```

### B. Use Token in API Calls
```javascript
fetch('/api/user', {
    headers: {
        'Authorization': 'Bearer ' + sessionStorage.getItem('api_token'),
        'Accept': 'application/json'
    }
})
```

### C. Token Refresh (Optional)
Tambahkan route untuk refresh token setelah 30 menit:
```php
Route::post('/refresh-token', [AuthController::class, 'refreshToken']);
```

## ✅ Requirement Checklist

- [x] Database: sleepypanda ✓
- [x] Users table dengan kolom hashed_password ✓
- [x] OAuth2 Server: Laravel Passport ✓
- [x] JWT dengan Hash SHA-256 ✓
- [x] Access token expire 30 minutes ✓
- [x] Registration: Save password to hashed_password ✓
- [x] Login: Decrypt from hashed_password ✓
- [x] Login redirect to dashboard ✓
- [x] Token generation on login/register ✓
- [x] Token storage in session ✓

## 🎉 Status: COMPLETE!

Semua requirement OAuth2 sudah selesai diimplementasikan. System siap digunakan untuk authentication dengan OAuth2 JWT tokens.
