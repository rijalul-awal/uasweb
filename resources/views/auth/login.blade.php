<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sleepy Panda</title>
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
        .login-container {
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
        .subtitle {
            color: rgba(255, 255, 255, 0.75);
            font-size: 13px;
            margin-bottom: 25px;
            line-height: 1.4;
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
        .forgot-link {
            text-align: right;
            margin-top: 8px;
            margin-bottom: 20px;
        }
        .forgot-link a {
            color: #20b2aa;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-login {
            background: #20b2aa;
            border: none;
            color: #ffffff;
            padding: 13px;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 10px;
        }
        .btn-login:hover {
            background: #1a9991;
        }
        .btn-register {
            background: #ffffff;
            border: none;
            color: #20b2aa;
            padding: 13px;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        .btn-register:hover {
            background: #f0f0f0;
            color: #20b2aa;
        }
        .register-link {
            text-align: center;
            margin-top: 15px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
        }
        .register-link a {
            color: #20b2aa;
            text-decoration: none;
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
    <div class="login-container">
        <div class="logo-container">
            <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda Logo">
            <p class="subtitle">Masuk menggunakan akun yang sudah kamu daftarkan</p>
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

        <form action="{{ route('login') }}" method="POST" id="loginForm" autocomplete="off">
            @csrf
            <input type="hidden" name="prevent_autofill" value="true">
            <div class="form-group">
                <div class="input-wrapper">
                    <span class="input-icon">✉️</span>
                    <input type="email" class="form-control" name="email" id="emailInput"
                           placeholder="Email" value="{{ old('email') }}" required 
                           autocomplete="email">
                </div>
            </div>
            <div class="form-group">
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" class="form-control" name="password" id="passwordInput"
                           placeholder="Password" required 
                           autocomplete="off">
                </div>
                <small id="passwordError" style="color: #ff6b6b; font-size: 12px; display: none; margin-top: 5px;">Password harus lebih dari 8 karakter</small>
                <small id="passwordInfo" style="color: #20b2aa; font-size: 12px; margin-top: 5px; display: block;">Ketik password Anda secara manual (jangan pakai autofill)</small>
            </div>
            <div class="forgot-link">
                <a href="{{ route('forgot.password.form') }}">Lupa password?</a>
            </div>
            <button type="submit" class="btn-login" id="loginButton">Masuk</button>
        </form>
        
        <script>
            // Disable autofill lebih agresif
            document.getElementById('passwordInput').setAttribute('autocomplete', 'new-password');
            
            // Clear field saat page load
            window.addEventListener('load', function() {
                document.getElementById('passwordInput').value = '';
                document.getElementById('emailInput').value = '';
            });
            
            // Validasi form sebelum submit
            document.getElementById('loginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('emailInput').value;
                const password = document.getElementById('passwordInput').value;
                const errorDiv = document.getElementById('passwordError');
                
                console.log('=== FORM SUBMIT ===');
                console.log('Email:', email);
                console.log('Password length:', password.length);
                console.log('Password value:', password);
                console.log('Chrome autofill detected?', document.getElementById('passwordInput').matches(':-webkit-autofill'));
                
                // Validasi: Password harus lebih dari 8 karakter
                if (password.length < 8) {
                    errorDiv.style.display = 'block';
                    console.log('BLOCKED: Password < 8 characters');
                    alert('Password harus lebih dari 8 karakter!');
                    return false;
                }
                
                errorDiv.style.display = 'none';
                console.log('Form validation passed, submitting...');
                
                // Submit form
                this.submit();
            });
            
            // Real-time validation saat user mengetik
            document.getElementById('passwordInput').addEventListener('input', function() {
                const errorDiv = document.getElementById('passwordError');
                const infoDiv = document.getElementById('passwordInfo');
                
                if (this.value.length > 0) {
                    infoDiv.style.display = 'none';
                    if (this.value.length < 8) {
                        errorDiv.style.display = 'block';
                    } else {
                        errorDiv.style.display = 'none';
                    }
                } else {
                    infoDiv.style.display = 'block';
                    errorDiv.style.display = 'none';
                }
            });
        </script>

        <a href="{{ route('register.form') }}" class="btn-register">Daftar</a>

        <div class="register-link">
            Belum memiliki akun? <a href="{{ route('register.form') }}">Daftar sekarang</a>
        </div>
    </div>
</body>
</html>
