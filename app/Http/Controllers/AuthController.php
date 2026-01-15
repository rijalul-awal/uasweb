<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuthController extends Controller
{
    // FORCE LOGOUT - Hapus SEMUA session tanpa middleware
    public function forceLogout(Request $request)
    {
        \Log::info('======================================');
        \Log::info('FORCE LOGOUT CALLED');
        \Log::info('Time: ' . now());
        \Log::info('Request from: ' . $request->url());
        
        if (Auth::check()) {
            \Log::info('User was logged in: ' . Auth::user()->email);
            Auth::logout();
        } else {
            \Log::info('No user logged in');
        }
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        \Log::info('All sessions cleared!');
        \Log::info('Redirecting to login...');
        \Log::info('======================================');
        
        return redirect('/login')->with('success', 'Silakan login untuk melanjutkan.');
    }
    
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login dengan validasi
    public function login(Request $request)
    {
        // FORCE LOGOUT dulu - Pastikan tidak ada session lama
        if (Auth::check()) {
            \Log::info('User was logged in, forcing logout...');
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        
        // LOG: Input yang diterima
        \Log::info('====================================');
        \Log::info('=== LOGIN ATTEMPT DETECTED ===');
        \Log::info('Time: ' . now());
        \Log::info('Email: ' . $request->email);
        \Log::info('Password (actual): ' . $request->password);
        \Log::info('Password Length: ' . strlen($request->password ?? ''));
        \Log::info('IP Address: ' . $request->ip());
        \Log::info('Method: ' . $request->method());
        \Log::info('====================================');
        
        // Validasi 1: Username dan password tidak boleh kosong
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ], [
            'email.required' => 'Username/email tidak boleh kosong',
            'email.email' => 'username/password incorrect',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'username/password incorrect',
        ]);

        if ($validator->fails()) {
            \Log::info('❌ REJECTED: Validation failed');
            \Log::info('Errors: ' . json_encode($validator->errors()->toArray()));
            return back()->withErrors($validator)->withInput($request->only('email'));
        }

        // Validasi 2: Domain email - tidak boleh @ganteng.com
        $email = $request->email;
        if (str_ends_with($email, '@ganteng.com')) {
            \Log::info('❌ REJECTED: @ganteng.com domain');
            return back()->withErrors(['email' => 'username/password incorrect'])->withInput($request->only('email'));
        }

        // Cek apakah user ada di database
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            \Log::info('❌ REJECTED: User not found in database');
            \Log::info('Email searched: ' . $request->email);
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->withInput($request->only('email'));
        }
        
        \Log::info('✓ User found in database');
        \Log::info('  - User ID: ' . $user->id);
        \Log::info('  - User Email: ' . $user->email);
        \Log::info('  - User Name: ' . $user->name);

        // Validasi 3: Verify password against hashed_password (OAuth2 requirement)
        \Log::info('Verifying password against hashed_password column (OAuth2)...');
        
        // Check hashed_password column for OAuth2
        $passwordValid = Hash::check($request->password, $user->hashed_password ?? $user->password);
        
        if (!$passwordValid) {
            \Log::info('❌❌❌ AUTH FAILED - PASSWORD INCORRECT ❌❌❌');
            \Log::info('Password does not match hashed_password in database');
            \Log::info('====================================');
            
            return back()->withErrors([
                'email' => 'username/password incorrect',
            ])->withInput($request->only('email'));
        }
        
        // Password valid - proceed with login
        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();
        
        // Generate OAuth2 JWT token (SHA-256, 30min expiration)
        $token = $user->createToken('Personal Access Token')->accessToken;
        \Log::info('OAuth2 JWT token generated (SHA-256, 30min expiration)');
        
        // Store token in session
        session(['api_token' => $token]);
        
        \Log::info('✓✓✓ LOGIN SUCCESS - User authenticated via OAuth2 ✓✓✓');
        \Log::info('Redirecting to dashboard...');
        \Log::info('====================================');
        
        return redirect()->intended('/dashboard');
    }

    // Menampilkan halaman registrasi
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses registrasi dengan validasi
    public function register(Request $request)
    {
        // Validasi 1: Username dan password tidak boleh kosong
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Username/email tidak boleh kosong',
            'email.email' => 'username/password incorrect',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password tidak boleh kosong',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Validasi 2: Domain email - tidak boleh @ganteng.com
        $email = $request->email;
        if (str_ends_with($email, '@ganteng.com')) {
            return back()->withErrors(['email' => 'username/password incorrect'])->withInput();
        }

        // Validasi 3: Password harus lebih dari 8 karakter
        if (strlen($request->password) < 8) {
            return back()->withErrors(['password' => 'username/password incorrect'])->withInput();
        }

        // Create user
        \Log::info('====================================');
        \Log::info('=== REGISTER NEW USER ===');
        \Log::info('Name: ' . $request->name);
        \Log::info('Email: ' . $request->email);
        
        $hashedPassword = Hash::make($request->password);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $hashedPassword,
            'hashed_password' => $hashedPassword, // OAuth2 requirement
        ]);

        \Log::info('User created successfully - ID: ' . $user->id);
        
        // Generate OAuth2 JWT token with 30 minutes expiration
        $token = $user->createToken('Personal Access Token')->accessToken;
        \Log::info('OAuth2 JWT token generated (SHA-256, 30min expiration)');
        
        // Store token in session
        session(['api_token' => $token]);
        
        \Log::info('Redirecting to login page (NOT auto-login)');
        \Log::info('====================================');

        // TIDAK AUTO LOGIN - redirect ke login page
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
    }

    // Menampilkan halaman forgot password
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Proses forgot password - mengirim OTP via email
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ], [
            'email.required' => 'email tidak boleh kosong',
            'email.email' => 'Email Anda Salah',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Cek apakah email terdaftar
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'Email Anda Salah'])->withInput();
        }

        // Generate OTP (6 digit)
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Generate token
        $token = Str::random(64);

        // Simpan token dan OTP ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'otp' => $otp,
                'otp_expires_at' => Carbon::now()->addMinutes(15),
                'created_at' => Carbon::now()
            ]
        );

        // Kirim email dengan OTP (jika SMTP sudah dikonfigurasi)
        $mailConfigured = env('MAIL_USERNAME') && env('MAIL_USERNAME') !== 'your-email@gmail.com';
        $emailSent = false;
        $emailError = null;
        
        \Log::info('=== FORGOT PASSWORD - SEND OTP ===');
        \Log::info('Mail configured: ' . ($mailConfigured ? 'YES' : 'NO'));
        \Log::info('MAIL_USERNAME: ' . env('MAIL_USERNAME'));
        \Log::info('Target email: ' . $request->email);
        \Log::info('OTP: ' . $otp);
        
        if ($mailConfigured) {
            try {
                \Log::info('Attempting to send email...');
                Mail::send('emails.forgot-password', ['otp' => $otp, 'email' => $request->email], function($message) use ($request) {
                    $message->to($request->email);
                    $message->subject('Reset Password - OTP Verification');
                });
                $emailSent = true;
                \Log::info('✅ Email sent successfully!');
            } catch (\Exception $e) {
                $emailError = $e->getMessage();
                \Log::error('❌ Email failed: ' . $emailError);
                \Log::error('Stack trace: ' . $e->getTraceAsString());
            }
        }

        // Selalu tampilkan OTP di layar (untuk development/backup)
        $message = $emailSent 
            ? '✅ OTP telah dikirim ke email Anda: ' . $request->email 
            : '⚠️ MODE TESTING - Email belum dikonfigurasi';
        
        if ($emailError) {
            $message = '⚠️ Gagal kirim email: ' . $emailError;
        }
        
        \Log::info('Final message: ' . $message);
        \Log::info('===================================');

        return redirect()->route('verify.otp.form')->with([
            'success' => $message,
            'email' => $request->email,
            'otp_display' => $otp,  // Selalu tampilkan OTP di layar
            'email_sent' => $emailSent
        ]);
    }

    // Menampilkan form verifikasi OTP
    public function showVerifyOtpForm()
    {
        return view('auth.verify-otp');
    }

    // Proses verifikasi OTP
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Cek OTP di database
        $resetData = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$resetData) {
            return back()->withErrors(['otp' => 'OTP tidak valid'])->withInput();
        }

        // Cek apakah OTP expired
        if (Carbon::parse($resetData->otp_expires_at)->isPast()) {
            return back()->withErrors(['otp' => 'OTP telah kadaluarsa'])->withInput();
        }

        // OTP valid, redirect ke halaman reset password
        return redirect()->route('reset.password.form')->with([
            'email' => $request->email,
            'success' => 'OTP berhasil diverifikasi'
        ]);
    }

    // Menampilkan form reset password
    public function showResetPasswordForm()
    {
        return view('auth.reset-password');
    }

    // Proses reset password
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Update password user
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan']);
        }

        $user->password = Hash::make($request->password);
        $user->hashed_password = Hash::make($request->password);
        $user->save();

        // Hapus token reset
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Anda telah logout. Silakan login kembali.');
    }

    // Dashboard (contoh halaman setelah login)
    public function dashboard()
    {
        // Get statistics
        $totalUsers = User::count();
        $totalMaleUsers = User::where('gender', 'male')->count();
        $totalFemaleUsers = User::where('gender', 'female')->count();
        
        // Calculate average sleep time (in hours and minutes)
        $avgSleepMinutes = DB::table('sleep_journals')
            ->avg('duration_minutes');
        
        $avgTime = number_format($avgSleepMinutes / 60, 2);
        
        // Get daily chart data by gender (last 7 days)
        $dailyDataFemale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw('date(sleep_date) as date'),
                DB::raw('AVG(duration_minutes) as avg_minutes')
            )
            ->where('users.gender', 'female')
            ->where('sleep_date', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $dailyDataMale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw('date(sleep_date) as date'),
                DB::raw('AVG(duration_minutes) as avg_minutes')
            )
            ->where('users.gender', 'male')
            ->where('sleep_date', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Get weekly chart data by gender (last 4 weeks)
        $weeklyDataFemale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw("strftime('%Y-%W', sleep_date) as week"),
                DB::raw('AVG(duration_minutes) as avg_minutes')
            )
            ->where('users.gender', 'female')
            ->where('sleep_date', '>=', Carbon::now()->subWeeks(4))
            ->groupBy('week')
            ->orderBy('week')
            ->get();
            
        $weeklyDataMale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw("strftime('%Y-%W', sleep_date) as week"),
                DB::raw('AVG(duration_minutes) as avg_minutes')
            )
            ->where('users.gender', 'male')
            ->where('sleep_date', '>=', Carbon::now()->subWeeks(4))
            ->groupBy('week')
            ->orderBy('week')
            ->get();
        
        // Get monthly chart data by gender (last 10 months)
        $monthlyDataFemale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw("strftime('%Y-%m', sleep_date) as month"),
                DB::raw('AVG(duration_minutes) as avg_minutes')
            )
            ->where('users.gender', 'female')
            ->where('sleep_date', '>=', Carbon::now()->subMonths(10))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
            
        $monthlyDataMale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw("strftime('%Y-%m', sleep_date) as month"),
                DB::raw('AVG(duration_minutes) as avg_minutes')
            )
            ->where('users.gender', 'male')
            ->where('sleep_date', '>=', Carbon::now()->subMonths(10))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Get average sleep time line chart data by gender (last 7 days)
        $avgSleepFemale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw('date(sleep_date) as date'),
                DB::raw('AVG(duration_minutes) / 60 as avg_hours')
            )
            ->where('users.gender', 'female')
            ->where('sleep_date', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $avgSleepMale = DB::table('sleep_journals')
            ->join('users', 'sleep_journals.user_id', '=', 'users.id')
            ->select(
                DB::raw('date(sleep_date) as date'),
                DB::raw('AVG(duration_minutes) / 60 as avg_hours')
            )
            ->where('users.gender', 'male')
            ->where('sleep_date', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return view('dashboard', compact(
            'totalUsers',
            'totalMaleUsers', 
            'totalFemaleUsers',
            'avgTime',
            'dailyDataFemale',
            'dailyDataMale',
            'weeklyDataFemale',
            'weeklyDataMale',
            'monthlyDataFemale',
            'monthlyDataMale',
            'avgSleepFemale',
            'avgSleepMale'
        ));
    }
}
