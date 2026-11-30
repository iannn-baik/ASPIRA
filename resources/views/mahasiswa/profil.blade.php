<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa | ASPIRA</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            margin-top: 25px;
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #245b8f;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: bold;
        }
        .profile-header h2 {
            margin-bottom: 7px;
        }
        .profile-header p {
            color: #888;
        }
        .profile-details {
            margin-top: 20px;
        }
        .profile-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            padding: 18px 0;
            border-bottom: 1px solid #eee;
        }
        .profile-row span {
            color: #777;
        }
        .edit-button {
            display: inline-block;
            background: #245b8f;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 7px;
            margin-top: 25px;
        }
        @media(max-width: 600px) {
            .profile-row {
                grid-template-columns: 1fr;
                gap: 8px;
            }
        }
    </style>
</head>
<body>

<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-logo">A</div>
            <div>
                <h2>ASPIRA</h2>
                <small>Aspirasi Mahasiswa</small>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>
        <nav>
            <a href="{{ route('beranda') }}" class="menu">
                <span>⌂</span> Beranda
            </a>
            <a href="{{ route('mahasiswa.dashboard') }}" class="menu">
                <span>▦</span> Dashboard
            </a>
            <a href="{{ route('laporan.create') }}" class="menu">
                <span>＋</span> Buat Laporan
            </a>

            <a href="{{ route('laporan.index') }}" class="menu">
                <span>▤</span> Riwayat Laporan
            </a>

            <a href="{{ route('faq') }}" class="menu">
                <span>◉</span> Informasi
            </a>
        </nav>

        <div class="menu-label">AKUN</div>
        <nav>
            <a href="{{ route('mahasiswa.profil') }}" class="menu active">
                <span>♙</span> Profil Saya
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="help-box">
                <strong>Butuh bantuan?</strong>
                <p>Hubungi layanan bantuan ASPIRA.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout" type="submit">↪ Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <button class="hamburger" onclick="toggleSidebar()">☰</button>

            <div class="breadcrumb">
                Halaman / <strong>Profil Saya</strong>
            </div>

            <div class="user-info">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ auth()->user()->nama_lengkap }}</strong>
                    <small>Mahasiswa</small>
                </div>
            </div>
        </header>

        <section class="content">
            <div class="welcome">
                <div>
                    <p class="eyebrow">AKUN MAHASISWA</p>
                    <h1>Profil Saya</h1>
                    <p>Informasi identitas akun mahasiswa ASPIRA.</p>
                </div>
                <div class="welcome-icon">♙</div>
            </div>

            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                    </div>

                    <div>
                        <h2>{{ auth()->user()->nama_lengkap }}</h2>
                        <p>Mahasiswa ASPIRA</p>
                    </div>
                </div>

                <div class="profile-details">
                    <div class="profile-row">
                        <span>ID Akun</span>
                        <strong>{{ auth()->user()->id_akun }}</strong>
                    </div>

                    <div class="profile-row">
                        <span>NIM</span>
                        <strong>{{ auth()->user()->nim ?? '-' }}</strong>
                    </div>

                    <div class="profile-row">
                        <span>Nama Lengkap</span>
                        <strong>{{ auth()->user()->nama_lengkap }}</strong>
                    </div>

                    <div class="profile-row">
                        <span>Email</span>
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>

                    <div class="profile-row">
                        <span>Fakultas</span>
                        <strong>{{ auth()->user()->fakultas ?? '-' }}</strong>
                    </div>

                    <div class="profile-row">
                        <span>Program Studi</span>
                        <strong>{{ auth()->user()->program_studi ?? '-' }}</strong>
                    </div>

                </div>

                <!-- <a href="{{ route('mahasiswa.profil.edit') }}" class="edit-button">
                    ✎ Lengkapi / Edit Profil
                </a> -->
            </div>

            <footer>
                © {{ date('Y') }} ASPIRA — Layanan Aspirasi dan Pengaduan Mahasiswa
            </footer>
        </section>
    </main>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
}
</script>

</body>
</html>