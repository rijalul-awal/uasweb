# 🎉 PETUNJUK PENGGUNAAN - Admin Website Sleepy Panda

## ✅ Status: SELESAI!

Semua fitur telah berhasil diimplementasikan sesuai requirement.

## 🚀 Server Sudah Berjalan

Server Laravel sudah aktif di: **http://localhost:8000**

## 👤 Kredensial Login Test

Gunakan kredensial berikut untuk testing:

**User 1:**
- Email: `admin@test.com`
- Password: `password123`

**User 2:**
- Email: `john@example.com`  
- Password: `password123`

## 📋 Testing Checklist

### ✅ Test Login

1. **Test dengan field kosong:**
   - Buka: http://localhost:8000/login
   - Submit tanpa isi → Akan muncul validasi

2. **Test dengan domain @ganteng.com:**
   - Email: `test@ganteng.com`
   - Password: `password123`
   - Submit → Akan muncul pesan "username/password incorrect"

3. **Test dengan password kurang dari 8 karakter:**
   - Email: `admin@test.com`
   - Password: `test123` (7 karakter)
   - Submit → Akan muncul pesan "username/password incorrect"

4. **Test login berhasil:**
   - Email: `admin@test.com`
   - Password: `password123`
   - Submit → Akan masuk ke dashboard

### ✅ Test Registrasi

1. **Test dengan field kosong:**
   - Buka: http://localhost:8000/register
   - Perhatikan tombol "Daftar" nonaktif

2. **Test dengan domain @ganteng.com:**
   - Nama: `Test User`
   - Email: `test@ganteng.com`
   - Password: `password123`
   - Konfirmasi: `password123`
   - Perhatikan: Tombol "Daftar" tetap nonaktif, muncul pesan error

3. **Test dengan password kurang dari 8 karakter:**
   - Nama: `Test User`
   - Email: `newuser@gmail.com`
   - Password: `test12` (6 karakter)
   - Konfirmasi: `test12`
   - Perhatikan: Tombol "Daftar" tetap nonaktif, muncul pesan error

4. **Test registrasi berhasil:**
   - Nama: `New User`
   - Email: `newuser@gmail.com`
   - Password: `password123`
   - Konfirmasi: `password123`
   - Tombol "Daftar" akan aktif
   - Submit → Akan otomatis login dan masuk ke dashboard

### ✅ Test Forgot Password

#### Untuk testing dengan Log (tanpa email sungguhan):

1. **Test dengan email kosong:**
   - Buka: http://localhost:8000/forgot-password
   - Klik "Reset Password" tanpa isi email
   - Akan muncul pesan "email tidak boleh kosong"

2. **Test dengan format email salah:**
   - Email: `testwrong`
   - Submit → Akan muncul pesan "Email Anda Salah"

3. **Test dengan email tidak terdaftar:**
   - Email: `notexist@gmail.com`
   - Submit → Akan muncul pesan "Email Anda Salah"

4. **Test dengan email terdaftar:**
   - Email: `admin@test.com`
   - Submit → OTP akan dikirim (cek di log)
   - OTP bisa dilihat di: `storage/logs/laravel.log`

5. **Cek OTP di log:**
   ```bash
   tail -50 storage/logs/laravel.log
   ```
   Cari kode OTP 6 digit di email content

6. **Verifikasi OTP:**
   - Masukkan 6 digit OTP yang didapat dari log
   - Submit → Jika benar, akan ke halaman reset password

7. **Reset Password:**
   - Password Baru: `newpassword123` (min 8 karakter)
   - Konfirmasi: `newpassword123`
   - Submit → Password berhasil direset

8. **Test login dengan password baru:**
   - Email: `admin@test.com`
   - Password: `newpassword123`
   - Submit → Berhasil login

#### Untuk testing dengan Email Sungguhan (Gmail/Mailtrap):

1. **Setup SMTP terlebih dahulu** (lihat SMTP_CONFIG.md)

2. **Edit file .env:**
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

3. **Clear cache:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

4. **Restart server:**
   ```bash
   # Stop server (Ctrl+C)
   php artisan serve
   ```

5. **Test forgot password:**
   - Email: `admin@test.com`
   - Submit → OTP akan dikirim ke email sungguhan
   - Cek inbox email
   - Masukkan OTP 6 digit
   - Reset password

## 🎨 Fitur yang Sudah Diimplementasikan

### ✅ Login
- [x] Validasi field tidak boleh kosong
- [x] Validasi domain email (@ganteng.com ditolak)
- [x] Validasi password minimal 8 karakter
- [x] Link ke forgot password
- [x] Real-time validation dengan JavaScript
- [x] Session management
- [x] Remember me functionality

### ✅ Registrasi
- [x] Validasi field tidak boleh kosong
- [x] Validasi domain email (@ganteng.com ditolak)
- [x] Validasi password minimal 8 karakter
- [x] Tombol daftar disabled jika validasi tidak terpenuhi
- [x] Real-time validation dengan JavaScript
- [x] Auto login setelah registrasi
- [x] Konfirmasi password

### ✅ Forgot Password
- [x] Validasi email tidak boleh kosong
- [x] Validasi format email
- [x] Validasi email terdaftar
- [x] Generate OTP 6 digit
- [x] OTP berlaku 15 menit
- [x] Kirim OTP via email dengan SMTP
- [x] Template email profesional
- [x] Verifikasi OTP
- [x] Reset password dengan validasi
- [x] Hapus token setelah reset

### ✅ Design & UX
- [x] Dark theme dengan gradient
- [x] Logo Sleepy Panda
- [x] Bootstrap 5
- [x] Responsive design
- [x] Loading states
- [x] Error messages
- [x] Success messages
- [x] Smooth animations

## 📂 File-file Penting

```
/Users/rijalulawalahmad/uasweb/
├── app/Http/Controllers/AuthController.php    # Controller utama
├── routes/web.php                             # Routes
├── resources/views/
│   ├── auth/
│   │   ├── login.blade.php                   # ✅ Halaman login
│   │   ├── register.blade.php                # ✅ Halaman registrasi
│   │   ├── forgot-password.blade.php         # ✅ Halaman forgot password
│   │   ├── verify-otp.blade.php              # ✅ Halaman verifikasi OTP
│   │   └── reset-password.blade.php          # ✅ Halaman reset password
│   ├── emails/
│   │   └── forgot-password.blade.php         # ✅ Template email OTP
│   └── dashboard.blade.php                   # ✅ Dashboard setelah login
├── database/migrations/
│   └── 2026_01_13_033007_add_otp_to_password_reset_tokens_table.php
├── .env                                       # Konfigurasi environment
├── ADMIN_README.md                           # Dokumentasi lengkap
└── SMTP_CONFIG.md                            # Panduan konfigurasi email
```

## 🔧 Command Berguna

```bash
# Start server
php artisan serve

# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Check routes
php artisan route:list

# Check database
php artisan db:show

# Create new user via tinker
php artisan tinker
>>> User::create(['name' => 'Test', 'email' => 'test@test.com', 'password' => bcrypt('password123')])

# View logs
tail -f storage/logs/laravel.log

# Build frontend assets
npm run dev    # development mode
npm run build  # production build
```

## 📸 Screenshot Fitur

### Login Page
- Logo Sleepy Panda
- Email & Password input
- Validasi real-time
- Link "Lupa password?"
- Link "Daftar"

### Register Page
- Logo Sleepy Panda
- Nama, Email, Password, Konfirmasi Password
- Validasi real-time
- Tombol disabled sampai semua valid
- Pesan error inline

### Forgot Password Page
- Logo Sleepy Panda
- Input email
- Informasi tentang OTP
- Link kembali ke login

### Verify OTP Page
- Logo Sleepy Panda
- Input OTP 6 digit
- Link kirim ulang OTP

### Reset Password Page
- Logo Sleepy Panda
- Password baru & konfirmasi
- Validasi minimal 8 karakter

### Dashboard
- Selamat datang dengan nama user
- Informasi email
- Tombol logout

## 🐛 Troubleshooting

### Server tidak bisa diakses
```bash
# Cek apakah server berjalan
ps aux | grep php

# Kill process jika stuck
killall php

# Start ulang
php artisan serve
```

### Email tidak terkirim
```bash
# Cek konfigurasi di .env
cat .env | grep MAIL

# Clear config cache
php artisan config:clear

# Cek log
tail -f storage/logs/laravel.log
```

### Database error
```bash
# Run migration
php artisan migrate

# Reset database
php artisan migrate:fresh --seed
```

## ✨ Selesai!

Semua fitur sudah berhasil diimplementasikan:
- ✅ Login dengan validasi lengkap
- ✅ Registrasi dengan validasi real-time
- ✅ Forgot Password dengan OTP via email
- ✅ Design modern dengan Bootstrap
- ✅ Responsive dan user-friendly

Silakan test semua fitur sesuai checklist di atas! 🎉

---

**Developed by: Your Name**  
**Date: January 13, 2026**  
**Framework: Laravel 11 + Bootstrap 5**
