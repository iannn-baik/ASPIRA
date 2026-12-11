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
            <tr data-href="{{ route('admin.laporan.show', $item) }}">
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
@endsection
