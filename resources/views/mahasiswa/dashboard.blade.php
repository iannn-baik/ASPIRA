<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | ASPIRA</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
</head>
<body>

<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/aspira-logo.webp') }}" alt="Logo ASPIRA" class="brand-logo-img">
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav>
            <a href="{{ route('mahasiswa.dashboard') }}" class="menu active">
                Dashboard
            </a>


        </nav>

        <div class="menu-label">AKUN</div>
        <nav>
            <a href="{{ route('mahasiswa.profil') }}" class="menu">
                Profil Saya
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="help-box">
                <strong>Butuh bantuan?</strong>
                <p>Hubungi layanan bantuan ASPIRA.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout" type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <button class="hamburger" onclick="toggleSidebar()"><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/></svg></button>
            <div class="breadcrumb">Halaman / <strong>Dashboard</strong></div>

            <a href="{{ route('beranda') }}" class="primary-button">Ke Beranda</a>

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
            @php
                $laporanQuery = \App\Models\Laporan::where(
                    'id_akun',
                    auth()->user()->id_akun
                );

                $totalLaporan = (clone $laporanQuery)->count();

                $menunggu = (clone $laporanQuery)
                    ->whereHas('status', fn($q) =>
                        $q->where('nama_status', 'Menunggu')
                    )->count();

                $diproses = (clone $laporanQuery)
                    ->whereHas('status', fn($q) =>
                        $q->where('nama_status', 'Diproses')
                    )->count();

                $selesai = (clone $laporanQuery)
                    ->whereHas('status', fn($q) =>
                        $q->where('nama_status', 'Selesai')
                    )->count();

                $reports = \App\Models\Laporan::with(['status', 'jenis'])
                    ->where('id_akun', auth()->user()->id_akun)
                    ->latest('tanggal_laporan')
                    ->take(5)
                    ->get();
            @endphp

            <div class="welcome">
                <div>
                    <p class="eyebrow">DASHBOARD MAHASISWA</p>
                    <h1>Halo, {{ auth()->user()->nama_lengkap }}!</h1>
                    <p>Laporan yang kamu kirim dan statusnya ada di halaman ini.</p>
                </div>
            </div>

            <div class="section-heading">
                <div>
                    <h2>Ringkasan Laporan</h2>
                    <p>Jumlah laporanmu berdasarkan status.</p>
                </div>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div>
                        <span>Total Laporan</span>
                        <h2>{{ $totalLaporan }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <span>Menunggu</span>
                        <h2>{{ $menunggu }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <span>Diproses</span>
                        <h2>{{ $diproses }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <span>Selesai</span>
                        <h2>{{ $selesai }}</h2>
                    </div>
                </div>
            </div>

            <div class="section-heading report-heading">
                <div>
                    <h2>Laporan Terbaru</h2>
                    <p>Daftar laporan yang sudah kamu kirimkan.</p>
                </div>
                <a href="{{ route('laporan.index') }}" class="text-link">
                    Lihat semua
                </a>
            </div>

            <div class="report-container">
                @forelse($reports as $report)
                    <div class="report-item">

                        <div class="report-detail">
                            <strong>{{ $report->judul }}</strong>
                            <small>
                                {{ $report->jenis->nama_jenis ?? 'Laporan' }}
                                · {{ \Illuminate\Support\Carbon::parse($report->tanggal_laporan)->translatedFormat('d M Y') }}
                            </small>
                        </div>

                        <span class="status">
                            {{ $report->status->nama_status ?? 'Belum ada status' }}
                        </span>
                    </div>
                @empty
                    <div class="empty-state">
                        <strong>Belum ada laporan</strong>
                        <p>Kamu belum mengirimkan laporan apa pun.</p>
                    </div>
                @endforelse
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

@include('layouts.partials.motion')
</body>
</html>