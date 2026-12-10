@extends('layouts.admin')
@section('title', 'Detail Laporan')
@section('content')
<p style="margin-bottom:14px"><a href="{{ route('admin.dashboard') }}" style="color:var(--primary)">← Kembali ke daftar</a></p>

<div class="grid">
    <div>
        <div class="card">
            <div style="margin-bottom:10px">
                <span class="badge {{ strtolower($laporan->status->nama_status) }}">{{ $laporan->status->nama_status }}</span>
                <span class="chip">{{ $laporan->jenis->nama_jenis ?? '-' }}</span>
            </div>
            <h2 style="margin-bottom:16px">{{ $laporan->judul }}</h2>
            <dl class="meta">
                <dt>Pelapor</dt><dd>{{ $laporan->anonim ? 'Anonim' : $laporan->akun->nama_lengkap.' ('.$laporan->akun->nim.')' }}</dd>
                <dt>Kategori</dt><dd>{{ $laporan->kategori->nama_kategori ?? '-' }}</dd>
                <dt>Instansi tujuan</dt><dd>{{ $laporan->instansi->nama_instansi ?? '-' }}</dd>
                <dt>Lokasi</dt><dd>{{ $laporan->lokasi_kejadian ?: '-' }}</dd>
                <dt>Tgl kejadian</dt><dd>{{ $laporan->tanggal_kejadian?->format('d M Y') ?? '-' }}</dd>
                <dt>Dikirim</dt><dd>{{ $laporan->tanggal_laporan?->format('d M Y, H:i') }}</dd>
            </dl>
            <p class="isi">{{ $laporan->isi_laporan }}</p>
            @if($laporan->lampiran->count())
                <div style="margin-top:16px">
                    @foreach($laporan->lampiran as $file)
                        <a class="btn light" style="margin:0 6px 6px 0" href="{{ asset('storage/'.$file->path_file) }}" target="_blank">📎 {{ $file->nama_file }}</a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card">
            <b>Tanggapan ({{ $laporan->tanggapan->count() }})</b>
            @forelse($laporan->tanggapan as $t)
                <div class="cmt">
                    <small>{{ $t->akun->nama_lengkap ?? 'Admin' }} · {{ $t->tanggal_tanggapan ? \Carbon\Carbon::parse($t->tanggal_tanggapan)->format('d M Y, H:i') : '-' }}</small>
                    <p style="white-space:pre-line">{{ $t->isi_tanggapan }}</p>
                </div>
            @empty
                <p style="color:var(--muted);margin-top:8px">Belum ada tanggapan.</p>
            @endforelse
        </div>
    </div>

    <form method="POST" action="{{ route('admin.laporan.update', $laporan) }}" class="card">
        @csrf @method('PUT')
        <b>Tindak lanjut</b>
        <label>Status</label>
        <select name="id_status" style="width:100%">
            @foreach($status as $s)
                <option value="{{ $s->id_status }}" @selected($laporan->id_status == $s->id_status)>{{ $s->nama_status }}</option>
            @endforeach
        </select>
        <label>Tanggapan <small style="font-weight:normal;color:var(--muted)">(opsional)</small></label>
        <textarea name="isi_tanggapan" rows="5" placeholder="Tulis tanggapan untuk pelapor...">{{ old('isi_tanggapan') }}</textarea>
        <button class="btn" style="width:100%;margin-top:14px">Simpan</button>
    </form>
</div>
@endsection
