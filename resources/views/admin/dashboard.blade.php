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
@endsection
