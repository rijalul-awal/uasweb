# Admin Website - Sleepy Panda 🐼

Website admin dengan sistem autentikasi lengkap menggunakan Laravel dan Bootstrap.

## ✨ Fitur

### A. Login
Sistem login dengan validasi:
1. ✅ Username dan password tidak boleh kosong
2. ✅ Validasi domain email - domain `@ganteng.com` akan ditolak dengan pesan "username/password incorrect"
3. ✅ Password minimal 8 karakter - kurang dari 8 karakter akan menampilkan "username/password incorrect"
4. ✅ Redirect ke halaman forgot password jika lupa password

### B. Registrasi
Sistem registrasi dengan validasi real-time:
1. ✅ Username dan password tidak boleh kosong
2. ✅ Validasi domain email - domain `@ganteng.com` akan menonaktifkan tombol daftar dan menampilkan pesan "username/password incorrect"
3. ✅ Password minimal 8 karakter - kurang dari 8 karakter akan menonaktifkan tombol daftar
4. ✅ Tombol daftar hanya aktif jika semua validasi terpenuhi

### C. Forgot Password
Sistem reset password dengan OTP via email:
1. ✅ Fitur SMTP untuk mengirim password dan OTP via email
2. ✅ Validasi email tidak boleh kosong dengan pesan "email tidak boleh kosong"
3. ✅ Validasi format email yang salah dengan pesan "Email Anda Salah"
4. ✅ OTP 6 digit dikirim ke email
5. ✅ OTP berlaku selama 15 menit
6. ✅ Email template profesional dengan desain responsif

## 🚀 Instalasi

### 1. Clone atau Setup Project
```bash
cd /Users/rijalulawalahmad/uasweb
```

### 2. Install Dependencies PHP
```bash
composer install
```

### 3. Install Dependencies Node.js
```bash
npm install
```

### 4. Setup Environment
File `.env` sudah dikonfigurasi. Untuk konfigurasi SMTP email, edit bagian berikut di `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Sleepy Panda"
```

**Catatan untuk Gmail:**
- Gunakan App Password, bukan password biasa
- Cara membuat App Password: https://support.google.com/accounts/answer/185833

### 5. Generate Application Key
```bash
php artisan key:generate
```

### 6. Jalankan Migration
```bash
php artisan migrate
```

### 7. Build Assets
```bash
npm run build
```

Atau untuk development:
```bash
npm run dev
```

### 8. Jalankan Server
```bash
php artisan serve
```

Website akan berjalan di: `http://localhost:8000`

## 📁 Struktur Project

```
├── app/
│   └── Http/
│       └── Controllers/
│           └── AuthController.php       # Controller utama untuk autentikasi
├── database/
│   └── migrations/
│       └── 2026_01_13_033007_add_otp_to_password_reset_tokens_table.php
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   │   ├── login.blade.php         # Halaman login
│   │   │   ├── register.blade.php      # Halaman registrasi
│   │   │   ├── forgot-password.blade.php # Halaman forgot password
│   │   │   ├── verify-otp.blade.php    # Halaman verifikasi OTP
│   │   │   └── reset-password.blade.php # Halaman reset password
│   │   ├── emails/
│   │   │   └── forgot-password.blade.php # Template email OTP
│   │   └── dashboard.blade.php         # Halaman dashboard
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
└── routes/
    └── web.php                          # Route definitions
```

## 🔗 Routes

### Public Routes (Guest)
- `GET /login` - Halaman login
- `POST /login` - Proses login
- `GET /register` - Halaman registrasi
- `POST /register` - Proses registrasi
- `GET /forgot-password` - Halaman forgot password
- `POST /forgot-password` - Kirim OTP ke email
- `GET /verify-otp` - Halaman verifikasi OTP
- `POST /verify-otp` - Proses verifikasi OTP
- `GET /reset-password` - Halaman reset password
- `POST /reset-password` - Proses reset password

### Protected Routes (Authenticated)
- `GET /dashboard` - Dashboard admin
- `POST /logout` - Logout

## 🎨 Design

Website menggunakan design modern dengan:
- ✨ Dark theme dengan gradient background
- 🎨 Bootstrap 5 untuk komponen UI
- 🐼 Logo Sleepy Panda yang cute
- 📱 Responsive design
- ✅ Real-time validation dengan JavaScript
- 🌈 Smooth transitions dan animations

## 🧪 Testing

### Test Case Login
1. ✅ Coba login dengan email `test@ganteng.com` → Akan muncul pesan "username/password incorrect"
2. ✅ Coba login dengan password kurang dari 8 karakter → Akan muncul pesan "username/password incorrect"
3. ✅ Login berhasil dengan email valid dan password 8+ karakter

### Test Case Registrasi
1. ✅ Coba daftar dengan email `test@ganteng.com` → Tombol daftar nonaktif dan muncul pesan error
2. ✅ Coba daftar dengan password kurang dari 8 karakter → Tombol daftar nonaktif dan muncul pesan error
3. ✅ Registrasi berhasil dengan email valid dan password 8+ karakter

### Test Case Forgot Password
1. ✅ Submit dengan email kosong → Muncul pesan "email tidak boleh kosong"
2. ✅ Submit dengan email format salah → Muncul pesan "Email Anda Salah"
3. ✅ Submit dengan email yang tidak terdaftar → Muncul pesan "Email Anda Salah"
4. ✅ Submit dengan email valid → OTP dikirim ke email

## 🔧 Konfigurasi SMTP

### Gmail
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-digit-app-password
MAIL_ENCRYPTION=tls
```

### Mailtrap (untuk testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

### Testing dengan Log (default)
```env
MAIL_MAILER=log
```
Email akan disimpan di `storage/logs/laravel.log`

## 📝 Catatan Penting

1. **Email OTP berlaku 15 menit** - Setelah itu harus request ulang
2. **Validasi real-time** - Form akan langsung memberikan feedback saat user mengetik
3. **Tombol disable** - Di halaman registrasi, tombol daftar hanya aktif jika semua validasi terpenuhi
4. **Session management** - Menggunakan database session untuk keamanan lebih baik
5. **Password hashing** - Password di-hash menggunakan bcrypt

## 🛡️ Security Features

- ✅ CSRF Protection
- ✅ Password Hashing (Bcrypt)
- ✅ Input Validation
- ✅ Email Verification
- ✅ Session Management
- ✅ OTP Expiration (15 menit)
- ✅ Domain Email Blacklist

## 📧 Support

Untuk pertanyaan atau dukungan, silakan hubungi tim Sleepy Panda.

---

**Dibuat dengan ❤️ menggunakan Laravel & Bootstrap**
