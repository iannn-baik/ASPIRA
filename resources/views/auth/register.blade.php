<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | ASPIRA</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
</head>
<body>

<div class="login-wrapper">

    <section class="illustration">
        <div class="brand">
            <img src="{{ asset('images/aspira-logo.webp') }}" alt="Logo ASPIRA" class="auth-aspira-logo">
        </div>

        <div class="illustration-content">
            <div class="illustration-circle">
                <div class="illustration-card">
                    <div class="mini-lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div class="mini-status">Laporan terkirim</div>
                </div>
            </div>

            <h1>Mulai dari satu akun.</h1>
            <p>Daftar untuk mengirim laporan dan memantau statusnya.</p>
        </div>

        <div class="illustration-footer">
            © 2026 ASPIRA Universitas Lampung
        </div>
    </section>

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
                    @if ($errors->count() > 1)
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    @else
                        {{ $errors->first() }}
                    @endif
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap" required autofocus>
                </div>
                <div class="form-group">
                    <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label for="fakultas">Fakultas</label>
                    <input type="text" id="fakultas" name="fakultas" value="{{ old('fakultas') }}" placeholder="Masukkan fakultas" required>
                </div>
                <div class="form-group">
                    <label for="program_studi">Program Studi</label>
                    <input type="text" id="program_studi" name="program_studi" value="{{ old('program_studi') }}" placeholder="Masukkan program studi" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="login-button">Daftar Sekarang</button>
            </form>

            <div class="register-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>

            <div class="register-link">
                <a href="{{ route('beranda') }}">Kembali ke beranda</a>
            </div>

            <div class="login-footer">
                ASPIRA · Layanan Aspirasi dan Pengaduan Mahasiswa
            </div>

        </div>
    </main>

</div>

@include('layouts.partials.motion')
</body>
</html>
