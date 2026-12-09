<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | ASPIRA</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<div class="app">

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <img src="{{ asset('images/aspira-logo.webp') }}"
                 alt="ASPIRA"
                 style="width: 145px; height: auto; object-fit: contain;">
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav>
            <a href="{{ route('mahasiswa.dashboard') }}" class="menu active">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('laporan.create') }}" class="menu">
                <span>＋</span> Buat Laporan
            </a>

            <a href="{{ route('laporan.index') }}" class="menu">
                <span>▤</span> Riwayat Laporan
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="help-box">
                <strong>Butuh bantuan?</strong>
                <p>Kunjungi halaman FAQ untuk informasi penggunaan ASPIRA.</p>
                <a href="{{ route('faq') }}">Lihat FAQ →</a>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout" type="submit">
                    ↪ Keluar
                </button>
            </form>
        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <button class="hamburger" onclick="toggleSidebar()">☰</button>

            <div class="breadcrumb">
                Halaman / <strong>Dashboard</strong>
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

                    <h1>
                        Halo, {{ auth()->user()->nama_lengkap }}!
                    </h1>

                    <p>
                        Pantau dan kelola laporan aspirasi maupun pengaduanmu
                        melalui satu halaman.
                    </p>
                </div>

                <div class="welcome-icon">✦</div>
            </div>

            <div class="section-heading">
                <div>
                    <h2>Ringkasan Laporan</h2>
                    <p>Perkembangan seluruh laporan yang kamu kirimkan.</p>
                </div>

                <a href="{{ route('laporan.create') }}" class="primary-button">
                    ＋ Buat Laporan
                </a>
            </div>

            <div class="stats">

                <div class="stat-card">
                    <div class="stat-icon blue">▤</div>
                    <div>
                        <span>Total Laporan</span>
                        <h2>{{ $totalLaporan }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">◷</div>
                    <div>
                        <span>Menunggu</span>
                        <h2>{{ $menunggu }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">↻</div>
                    <div>
                        <span>Diproses</span>
                        <h2>{{ $diproses }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <div>
                        <span>Selesai</span>
                        <h2>{{ $selesai }}</h2>
                    </div>
                </div>

            </div>

            <div class="section-heading report-heading">
                <div>
                    <h2>Laporan Terbaru</h2>
                    <p>Lima laporan terakhir yang kamu kirimkan.</p>
                </div>

                <a href="{{ route('laporan.index') }}" class="text-link">
                    Lihat semua →
                </a>
            </div>

            <div class="report-container">

                @forelse($reports as $report)

                    <div class="report-item">

                        <div class="report-icon">▤</div>

                        <div class="report-detail">
                            <strong>{{ $report->judul }}</strong>

                            <small>
                                {{ $report->jenis->nama_jenis ?? 'Laporan' }}
                                · {{ $report->tanggal_laporan }}
                            </small>
                        </div>

                        <span class="status">
                            {{ $report->status->nama_status ?? 'Belum ada status' }}
                        </span>

                    </div>

                @empty

                    <div class="empty-state">
                        <div>▤</div>
                        <strong>Belum ada laporan</strong>
                        <p>Kamu belum mengirimkan laporan apa pun.</p>

                        <a href="{{ route('laporan.create') }}"
                           class="primary-button">
                            Buat Laporan Pertama
                        </a>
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

</body>
</html>