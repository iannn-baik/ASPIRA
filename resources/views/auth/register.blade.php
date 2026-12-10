<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | ASPIRA</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
<<<<<<< HEAD
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            color: #1e293b;
        }

        .container {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(30, 64, 175, 0.09);
        }

        .left-panel {
            background: linear-gradient(145deg, #1746a2, #2563eb);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            margin-bottom: 55px;
        }

        .logo img {
            display: block;
            width: 190px;
            max-width: 100%;
            height: 76px;
            object-fit: contain;
            object-position: left center;
        }

        .logo span {
            color: #bfdbfe;
        }

        .left-panel h1 {
            font-size: 31px;
            line-height: 1.4;
            margin-bottom: 18px;
        }

        .left-panel p {
            font-size: 14px;
            line-height: 1.9;
            color: #dbeafe;
        }

        .left-footer {
            margin-top: 65px;
            font-size: 12px;
            color: #bfdbfe;
        }

        .right-panel {
            padding: 45px 50px;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #64748b;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
            color: #334155;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dbe2ed;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            background: #fff;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-group input::placeholder {
            color: #a0aaba;
        }

        .error-box {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .error-box ul {
            padding-left: 18px;
        }

        .btn-submit {
            width: 100%;
            border: none;
            padding: 13px;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: #64748b;
        }

        .login-link a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 750px) {
            body {
                padding: 20px 14px;
            }

            .container {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .left-panel {
                padding: 28px;
            }

            .logo {
                margin-bottom: 22px;
            }

            .left-panel h1 {
                font-size: 23px;
            }

            .left-panel p {
                font-size: 12px;
            }

            .left-footer {
                display: none;
            }

            .right-panel {
                padding: 30px 25px;
            }
        }

        .alert ul { padding-left: 18px; }
        .login-section { padding-top: 40px; padding-bottom: 40px; }
        .form-group { margin-bottom: 18px; }

    </style>
</head>
<body>

<div class="login-wrapper">


    <div class="left-panel">
        <div class="logo"><img src="{{ asset('images/aspira-logo.webp') }}" alt="Logo ASPIRA"></div>

    <main class="login-section">
        <div class="login-card">


            <div class="mobile-brand">
                <img src="{{ asset('images/aspira-logo.webp') }}" alt="Logo ASPIRA" class="auth-aspira-logo-mobile">
            </div>

            <div class="welcome-text">
                <span class="subtitle">BUAT AKUN BARU</span>
                <h2>Daftar ke ASPIRA</h2>
                <p>Lengkapi data berikut untuk mendaftar ke layanan ASPIRA.</p>
            </div>

            @if ($errors->any())
                <div class="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                           value="{{ old('nama_lengkap') }}"
                           placeholder="Masukkan nama lengkap" required autofocus>
                </div>

                <div class="form-group">
                    <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
                    <input type="text" id="nim" name="nim"
                           value="{{ old('nim') }}"
                           placeholder="Masukkan NIM" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label for="fakultas">Fakultas</label>
                    <input type="text" id="fakultas" name="fakultas"
                           value="{{ old('fakultas') }}"
                           placeholder="Masukkan fakultas" required>
                </div>

                <div class="form-group">
                    <label for="program_studi">Program Studi</label>
                    <input type="text" id="program_studi" name="program_studi"
                           value="{{ old('program_studi') }}"
                           placeholder="Masukkan program studi" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="login-button">
                    Daftar Sekarang
                    <span></span>
                </button>
            </form>

            <div class="register-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>

            <div class="register-link">
                <a href="{{ route('beranda') }}"> Kembali ke beranda</a>
            </div>

            <div class="login-footer">
                ASPIRA · Layanan Aspirasi dan Pengaduan Mahasiswa
            </div>

        </div>
    </main>

</div>

</body>
</html>
