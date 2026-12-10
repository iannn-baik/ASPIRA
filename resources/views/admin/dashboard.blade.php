<<<<<<< HEAD
@extends('layouts.public')
@section('title', 'Dashboard Admin')
@section('content')
<section class="page-head">
    <div class="container narrow">
        <span class="label">ADMIN</span>
        <h1>Kelola laporan masuk</h1>
        <p>@foreach($status as $s) {{ $s->nama_status }}: <strong>{{ $s->laporan_count }}</strong> &nbsp; @endforeach</p>
    </div>
</section>
<section class="section form-section">
    <div class="container narrow">
        <form method="GET" class="list-toolbar">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul">
            <select name="status">
                <option value="">Semua status</option>
                @foreach($status as $s)
                    <option value="{{ $s->id_status }}" @selected(request('status') == $s->id_status)>{{ $s->nama_status }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Filter</button>
        </form>
        <div class="report-list single">
            @forelse($laporan as $item)
                <article class="report-card">
                    <div class="report-top">
                        <span class="tag">{{ $item->jenis->nama_jenis ?? 'Laporan' }}</span>
                        <span class="status status-{{ strtolower($item->status->nama_status) }}">{{ $item->status->nama_status }}</span>
                    </div>
                    <h3><a href="{{ route('admin.laporan.show', $item) }}">{{ $item->judul }}</a></h3>
                    <small>{{ $item->kategori->nama_kategori ?? '-' }} · {{ $item->tanggal_laporan?->format('d M Y, H:i') }}</small>
                </article>
            @empty
                <div class="empty"><strong>Belum ada laporan</strong></div>
            @endforelse
        </div>
        <div class="pagination-wrap">{{ $laporan->links() }}</div>
    </div>
</section>
=======
@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
<div class="head">
    <h1>Halo, {{ auth()->user()->nama_lengkap }}</h1>
    <p>Kelola dan tindaklanjuti laporan mahasiswa.</p>
</div>

<div class="stats">
    <div class="stat"><small>Total Laporan</small><b>{{ $status->sum('laporan_count') }}</b></div>
    @foreach($status as $s)
        <div class="stat s-{{ strtolower($s->nama_status) }}"><small>{{ $s->nama_status }}</small><b>{{ $s->laporan_count }}</b></div>
    @endforeach
</div>

<div class="card">
    <form method="GET" class="filter">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul laporan...">
        <select name="status">
            <option value="">Semua status</option>
            @foreach($status as $s)
                <option value="{{ $s->id_status }}" @selected(request('status') == $s->id_status)>{{ $s->nama_status }}</option>
            @endforeach
        </select>
        <button class="btn">Filter</button>
        @if(request()->hasAny(['q','status']))<a href="{{ route('admin.dashboard') }}" class="btn light">Reset</a>@endif
    </form>

    <div class="tbl">
    <table>
        <thead><tr><th>Laporan</th><th>Jenis</th><th>Tanggal</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($laporan as $item)
            <tr>
                <td>
                    <a class="jd" href="{{ route('admin.laporan.show', $item) }}">{{ \Illuminate\Support\Str::limit($item->judul, 50) }}</a><br>
                    <small>{{ $item->kategori->nama_kategori ?? '-' }}</small>
                </td>
                <td>{{ $item->jenis->nama_jenis ?? '-' }}</td>
                <td><small>{{ $item->tanggal_laporan?->format('d M Y') }}</small></td>
                <td><span class="badge {{ strtolower($item->status->nama_status) }}">{{ $item->status->nama_status }}</span></td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty">Tidak ada laporan yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="pg">{{ $laporan->links() }}</div>
</div>
>>>>>>> e741339 (udah ngantuk aku)
@endsection
