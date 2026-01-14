# Konfigurasi SMTP Email untuk Forgot Password

## Pilihan 1: Gmail (Recommended untuk Production)

1. Login ke akun Gmail Anda
2. Aktifkan 2-Step Verification
3. Buat App Password:
   - Pergi ke: https://myaccount.google.com/apppasswords
   - Pilih "Mail" dan device "Other"
   - Copy 16-digit password yang dihasilkan

4. Update file `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-16-digit-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Sleepy Panda"
```

## Pilihan 2: Mailtrap (Recommended untuk Testing)

1. Daftar di https://mailtrap.io (gratis)
2. Buat inbox baru
3. Copy kredensial SMTP

4. Update file `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@sleepypanda.com
MAIL_FROM_NAME="Sleepy Panda"
```

## Pilihan 3: Log (untuk Development)

Jika hanya ingin testing tanpa email sungguhan:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@sleepypanda.com
MAIL_FROM_NAME="Sleepy Panda"
```

Email akan disimpan di: `storage/logs/laravel.log`

## Testing Email

Setelah konfigurasi, test dengan:

```bash
php artisan tinker
```

Kemudian jalankan:
```php
Mail::raw('Test email', function($message) {
    $message->to('test@example.com')->subject('Test');
});
```

## Troubleshooting

### Error: "Connection could not be established"
- Pastikan firewall tidak memblokir port 587
- Cek username dan password sudah benar
- Untuk Gmail, pastikan sudah menggunakan App Password

### Error: "Authentication failed"
- Untuk Gmail: Pastikan menggunakan App Password, bukan password biasa
- Cek kembali MAIL_USERNAME dan MAIL_PASSWORD di .env

### Email tidak terkirim tapi tidak ada error
- Cek queue: `php artisan queue:work`
- Cek log: `tail -f storage/logs/laravel.log`

## Setelah Konfigurasi

1. Clear config cache:
```bash
php artisan config:clear
php artisan cache:clear
```

2. Restart server:
```bash
php artisan serve
```

3. Test fitur forgot password di browser
