<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda</title>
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
        .welcome-container {
            background: rgba(255, 255, 255, 0.03);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 50px 40px;
            width: 100%;
            max-width: 420px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }
        .logo-container {
            margin-bottom: 20px;
        }
        .logo-container img {
            width: 180px;
            height: auto;
        }
        .brand-name {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
            margin-top: 15px;
            margin-bottom: 80px;
            letter-spacing: 1px;
        }
        .subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 30px;
            padding: 0 20px;
        }
        .btn-masuk {
            background: #20b2aa;
            border: none;
            color: #ffffff;
            padding: 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 17px;
            width: 100%;
            margin-bottom: 18px;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }
        .btn-masuk:hover {
            background: #1a9991;
            color: #ffffff;
        }
        .btn-daftar {
            background: #ffffff;
            border: none;
            color: #20b2aa;
            padding: 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 17px;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }
        .btn-daftar:hover {
            background: #f0f0f0;
            color: #20b2aa;
        }
        .form-container {
            display: none;
            margin-top: 30px;
        }
        .form-container.active {
            display: block;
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
        .btn-submit {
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
        .btn-submit:hover {
            background: #1a9991;
        }
        .btn-back {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            padding: 10px;
            border-radius: 8px;
            font-weight: 400;
            width: 100%;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-back:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .initial-buttons {
            display: block;
        }
        .initial-buttons.hidden {
            display: none;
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
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="logo-container">
            <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda Logo">
        </div>
        <h1 class="brand-name">Sleepy Panda</h1>
        <p class="subtitle">Mulai dengan masuk atau mendaftar untuk melihat analisa tidur mu</p>
        
        <div class="initial-buttons" id="initialButtons">
            <button class="btn-masuk" onclick="showLoginForm()">Masuk</button>
            <button class="btn-daftar" onclick="showRegisterForm()">Daftar</button>
        </div>

        <!-- Login Form -->
        <div class="form-container" id="loginForm">
            @if($errors->any())
                <div class="alert">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="hidden" name="from_welcome" value="1">
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">✉️</span>
                        <input type="email" class="form-control" name="email" 
                               placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" class="form-control" name="password" 
                               placeholder="Password" required>
                    </div>
                </div>
                <div class="forgot-link">
                    <a href="{{ route('forgot.password.form') }}">Lupa password?</a>
                </div>
                <button type="submit" class="btn-submit">Masuk</button>
                <button type="button" class="btn-back" onclick="hideForm()">Kembali</button>
            </form>
        </div>

        <!-- Register Form -->
        <div class="form-container" id="registerForm">
            @if($errors->any())
                <div class="alert">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" id="welcomeRegisterForm">
                @csrf
                <input type="hidden" name="from_welcome" value="1">
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">✉️</span>
                        <input type="email" class="form-control" name="email" id="welcomeEmailInput"
                               placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" class="form-control" name="password" id="welcomePasswordInput"
                               placeholder="Password" required>
                    </div>
                </div>
                <div class="forgot-link">
                    <a href="{{ route('forgot.password.form') }}">Lupa password?</a>
                </div>
                <div class="form-group" style="display:none;">
                    <input type="text" class="form-control" name="name" value="User" required>
                    <input type="password" class="form-control" name="password_confirmation" id="welcomePasswordConfirmation" required>
                </div>
                <button type="submit" class="btn-submit" id="welcomeRegisterButton" disabled>Daftar</button>
                <button type="button" class="btn-back" onclick="hideForm()">Kembali</button>
            </form>
        </div>
    </div>

    <script>
        function showLoginForm() {
            document.getElementById('initialButtons').classList.add('hidden');
            document.getElementById('loginForm').classList.add('active');
            document.querySelector('.subtitle').textContent = 'Masuk menggunakan akun yang sudah kamu daftarkan';
        }

        function showRegisterForm() {
            document.getElementById('initialButtons').classList.add('hidden');
            document.getElementById('registerForm').classList.add('active');
            document.querySelector('.subtitle').textContent = 'Daftar menggunakan email yang valid';
            validateWelcomeRegisterForm(); // Validate immediately when form shows
        }

        function hideForm() {
            document.getElementById('initialButtons').classList.remove('hidden');
            document.getElementById('loginForm').classList.remove('active');
            document.getElementById('registerForm').classList.remove('active');
            document.querySelector('.subtitle').textContent = 'Mulai dengan masuk atau mendaftar untuk melihat analisa tidur mu';
        }

        // Validation for welcome page register form
        const welcomeEmailInput = document.getElementById('welcomeEmailInput');
        const welcomePasswordInput = document.getElementById('welcomePasswordInput');
        const welcomePasswordConfirmation = document.getElementById('welcomePasswordConfirmation');
        const welcomeRegisterButton = document.getElementById('welcomeRegisterButton');
        const welcomeRegisterForm = document.getElementById('welcomeRegisterForm');

        function validateWelcomeRegisterForm() {
            const email = welcomeEmailInput.value.trim();
            const password = welcomePasswordInput.value;

            // Validasi email tidak boleh kosong
            if (!email || !password) {
                welcomeRegisterButton.disabled = true;
                welcomeRegisterButton.style.opacity = '0.5';
                welcomeRegisterButton.style.cursor = 'not-allowed';
                return;
            }

            // Validasi email harus format valid
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                welcomeRegisterButton.disabled = true;
                welcomeRegisterButton.style.opacity = '0.5';
                welcomeRegisterButton.style.cursor = 'not-allowed';
                return;
            }

            // Validasi domain tidak boleh @ganteng.com
            if (email.endsWith('@ganteng.com')) {
                welcomeRegisterButton.disabled = true;
                welcomeRegisterButton.style.opacity = '0.5';
                welcomeRegisterButton.style.cursor = 'not-allowed';
                return;
            }

            // Validasi password minimal 8 karakter
            if (password.length < 8) {
                welcomeRegisterButton.disabled = true;
                welcomeRegisterButton.style.opacity = '0.5';
                welcomeRegisterButton.style.cursor = 'not-allowed';
                return;
            }

            // Semua validasi lolos, aktifkan tombol
            welcomeRegisterButton.disabled = false;
            welcomeRegisterButton.style.opacity = '1';
            welcomeRegisterButton.style.cursor = 'pointer';
        }

        // Sync password confirmation dengan password
        welcomePasswordInput.addEventListener('input', function() {
            welcomePasswordConfirmation.value = this.value;
            validateWelcomeRegisterForm();
        });

        welcomeEmailInput.addEventListener('input', validateWelcomeRegisterForm);
        welcomeEmailInput.addEventListener('blur', validateWelcomeRegisterForm);

        // Validasi saat form disubmit
        welcomeRegisterForm.addEventListener('submit', function(e) {
            const email = welcomeEmailInput.value.trim();
            const password = welcomePasswordInput.value;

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

        // Auto show form if there are errors from submission
        @if($errors->any() && old('from_welcome') == '1')
            // Deteksi apakah ini dari login atau register berdasarkan URL
            @php
                $currentUrl = url()->current();
                $isFromLogin = request()->route()->getName() == null; // Welcome page
            @endphp
            
            document.addEventListener('DOMContentLoaded', function() {
                // Cek apakah ada field 'password_confirmation' di old input (indikasi register form)
                const hasPasswordConfirmation = {{ old('password_confirmation') ? 'true' : 'false' }};
                
                if (hasPasswordConfirmation || '{{ request()->url() }}'.includes('register')) {
                    // Ini dari register form
                    showRegisterForm();
                } else {
                    // Ini dari login form
                    showLoginForm();
                }
            });
        @endif
    </script>
</body>
</html>
