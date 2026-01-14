<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sleepy Panda</title>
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
            padding: 20px 0;
        }
        .register-container {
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
        .btn-register {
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
        }
        .btn-register:hover {
            background: #1a9991;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
        }
        .login-link a {
            color: #20b2aa;
            text-decoration: none;
        }
        .alert {
            background: rgba(255, 59, 48, 0.2);
            border: 1px solid rgba(255, 59, 48, 0.3);
            color: #ff6b6b;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        .error-message.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo-container">
            <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda Logo">
            <p class="subtitle">Daftar menggunakan email yang valid</p>
        </div>

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" id="registerForm">
            @csrf
            <div class="form-group">
                <div class="input-wrapper">
                    <span class="input-icon">✉️</span>
                    <input type="email" class="form-control" name="email" id="emailInput"
                           placeholder="Email" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="form-group">
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" class="form-control" name="password" id="passwordInput"
                           placeholder="Password" required>
                </div>
            </div>
            <div class="forgot-link">
                <a href="{{ route('forgot.password.form') }}">Lupa password?</a>
            </div>
            <div class="form-group" style="display:none;">
                <input type="text" class="form-control" name="name" value="User" required>
                <input type="password" class="form-control" name="password_confirmation" id="passwordConfirmation" required>
            </div>
            <button type="submit" class="btn-register" id="registerButton" disabled>Daftar</button>
        </form>

        <script>
            const emailInput = document.getElementById('emailInput');
            const passwordInput = document.getElementById('passwordInput');
            const passwordConfirmation = document.getElementById('passwordConfirmation');
            const registerButton = document.getElementById('registerButton');
            const registerForm = document.getElementById('registerForm');

            function validateForm() {
                const email = emailInput.value.trim();
                const password = passwordInput.value;

                // Validasi email tidak boleh kosong
                if (!email || !password) {
                    registerButton.disabled = true;
                    registerButton.style.opacity = '0.5';
                    registerButton.style.cursor = 'not-allowed';
                    return;
                }

                // Validasi email harus format valid
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    registerButton.disabled = true;
                    registerButton.style.opacity = '0.5';
                    registerButton.style.cursor = 'not-allowed';
                    return;
                }

                // Validasi domain tidak boleh @ganteng.com
                if (email.endsWith('@ganteng.com')) {
                    registerButton.disabled = true;
                    registerButton.style.opacity = '0.5';
                    registerButton.style.cursor = 'not-allowed';
                    return;
                }

                // Validasi password minimal 8 karakter
                if (password.length < 8) {
                    registerButton.disabled = true;
                    registerButton.style.opacity = '0.5';
                    registerButton.style.cursor = 'not-allowed';
                    return;
                }

                // Semua validasi lolos, aktifkan tombol
                registerButton.disabled = false;
                registerButton.style.opacity = '1';
                registerButton.style.cursor = 'pointer';
            }

            // Sync password confirmation dengan password
            passwordInput.addEventListener('input', function() {
                passwordConfirmation.value = this.value;
                validateForm();
            });

            emailInput.addEventListener('input', validateForm);
            emailInput.addEventListener('blur', validateForm);

            // Validasi saat form disubmit
            registerForm.addEventListener('submit', function(e) {
                const email = emailInput.value.trim();
                const password = passwordInput.value;

                if (email.endsWith('@ganteng.com')) {
                    e.preventDefault();
                    alert('username/password incorrect');
                    return false;
                }

                if (password.length < 8) {
                    e.preventDefault();
                    alert('username/password incorrect');
                    return false;
                }
            });

            // Initial validation
            validateForm();
        </script>

        <div class="login-link">
            Sudah memiliki akun? <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>
    </div>
</body>
</html>
