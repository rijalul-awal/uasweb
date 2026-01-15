<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Sleepy Panda</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #2c3548;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            padding: 20px;
        }
        .otp-container {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            padding: 40px 30px;
            width: 100%;
            max-width: 360px;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-container img {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }
        .otp-title {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            text-align: center;
        }
        .subtitle {
            color: rgba(255, 255, 255, 0.65);
            font-size: 12px;
            margin-bottom: 25px;
            line-height: 1.5;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .input-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            font-size: 16px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 8px;
            padding: 13px 15px 13px 45px;
            font-size: 14px;
            width: 100%;
            text-align: left;
            letter-spacing: 2px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.3);
            outline: none;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.3);
            letter-spacing: normal;
        }
        .btn-verify {
            background: #20b2aa;
            border: none;
            color: #ffffff;
            padding: 13px;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            margin-top: 20px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-verify:hover {
            background: #1a9991;
        }
        .alert {
            background: rgba(255, 59, 48, 0.2);
            border: 1px solid rgba(255, 59, 48, 0.3);
            color: #ff6b6b;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .alert-success {
            background: rgba(52, 199, 89, 0.2);
            border: 1px solid rgba(52, 199, 89, 0.3);
            color: #5dd39e;
        }
            background: rgba(255, 59, 48, 0.2);
            border: 1px solid rgba(255, 59, 48, 0.3);
            color: #ff6b6b;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: rgba(52, 199, 89, 0.2);
            border: 1px solid rgba(52, 199, 89, 0.3);
            color: #5dd39e;
        }
    </style>
</head>
<body>
    <div class="otp-container">
        <div class="logo-container">
            <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda Logo">
            <h1 class="brand-name">Verifikasi OTP</h1>
            <p class="subtitle">Masukkan kode OTP yang telah<br>dikirim ke email Anda</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('otp_display'))
            <div class="alert alert-success" style="background: rgba(255, 193, 7, 0.2); border: 2px solid #ffc107; color: #ffd54f; font-size: 16px; font-weight: 600; text-align: center; padding: 20px;">
                <div style="font-size: 12px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">
                    @if(session('email_sent'))
                        📧 OTP juga dikirim ke email Anda
                    @else
                        ⚠️ OTP Anda (Email belum dikonfigurasi)
                    @endif
                </div>
                <div style="font-size: 32px; letter-spacing: 8px; font-family: 'Courier New', monospace;">
                    {{ session('otp_display') }}
                </div>
                <div style="font-size: 11px; margin-top: 10px; opacity: 0.8;">Berlaku 15 menit</div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('verify.otp') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">
            
            <div class="mb-3">
                <label for="otp" class="form-label">🔢 Kode OTP (6 digit)</label>
                <input type="text" class="form-control" id="otp" name="otp" 
                       placeholder="000000" maxlength="6" pattern="[0-9]{6}" required>
            </div>

            <button type="submit" class="btn btn-verify">Verifikasi</button>
        </form>

        <div class="back-link">
            <a href="{{ route('forgot.password.form') }}">← Kirim ulang OTP</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const otpInput = document.getElementById('otp');
        
        // Only allow numbers
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>
