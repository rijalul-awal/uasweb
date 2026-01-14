<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sleepy Panda</title>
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
        .reset-container {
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
        .reset-title {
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
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.3);
            outline: none;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }
        .btn-reset {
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
        .btn-reset:hover {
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
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="logo-container">
            <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda Logo">
            <h2 class="reset-title">Reset Password</h2>
            <p class="subtitle">Buat password baru untuk akun Anda</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('reset.password') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">
            
            <div class="form-group">
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" class="form-control" name="password" 
                           placeholder="Password Baru (minimal 8 karakter)" required>
                </div>
            </div>
            <div class="form-group">
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" class="form-control" name="password_confirmation" 
                           placeholder="Konfirmasi Password" required>
                </div>
            </div>
            <button type="submit" class="btn-reset">Reset Password</button>
        </form>
    </div>
</body>
</html>
