<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #1e2a4a 0%, #2d3e5f 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .email-header h1 {
            margin: 10px 0;
            font-size: 24px;
        }
        .email-body {
            padding: 40px 30px;
            color: #333;
        }
        .otp-box {
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            margin: 30px 0;
        }
        .otp-code {
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 8px;
            margin: 10px 0;
        }
        .email-footer {
            background: #f9f9f9;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>🐼 Sleepy Panda</h1>
            <p>Reset Password Request</p>
        </div>
        
        <div class="email-body">
            <h2>Halo,</h2>
            <p>Kami menerima permintaan untuk reset password akun Anda yang terdaftar dengan email: <strong>{{ $email }}</strong></p>
            
            <p>Berikut adalah kode OTP (One Time Password) Anda untuk verifikasi reset password:</p>
            
            <div class="otp-box">
                <div>Kode OTP Anda:</div>
                <div class="otp-code">{{ $otp }}</div>
                <div style="font-size: 14px; margin-top: 10px;">Berlaku selama 15 menit</div>
            </div>
            
            <div class="warning">
                <strong>⚠️ Perhatian:</strong> Jangan bagikan kode OTP ini kepada siapapun. Tim Sleepy Panda tidak akan pernah meminta kode OTP Anda.
            </div>
            
            <p>Jika Anda tidak melakukan permintaan reset password, abaikan email ini. Password Anda tidak akan berubah.</p>
            
            <p>Terima kasih,<br><strong>Tim Sleepy Panda</strong></p>
        </div>
        
        <div class="email-footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p>&copy; 2026 Sleepy Panda. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
