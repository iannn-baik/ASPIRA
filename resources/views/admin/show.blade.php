@extends('layouts.public')
@section('title', 'Detail Laporan')
@section('content')
<section class="section form-section">
    <div class="container narrow">
        <p><a href="{{ route('admin.dashboard') }}">← Kembali</a></p>
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="alert">{{ $errors->first() }}</div> @endif

        <article class="report-card">
            <h3>{{ $laporan->judul }}</h3>
            <small>
                Pelapor: {{ $laporan->anonim ? 'Anonim' : $laporan->akun->nama_lengkap.' ('.$laporan->akun->nim.')' }}
                · {{ $laporan->kategori->nama_kategori ?? '-' }}
                · {{ $laporan->instansi->nama_instansi ?? '-' }}
                · {{ $laporan->lokasi_kejadian }}, {{ $laporan->tanggal_kejadian?->format('d M Y') }}
            </small>
            <p style="white-space:pre-line">{{ $laporan->isi_laporan }}</p>
            @foreach($laporan->lampiran as $file)
                <p><a href="{{ asset('storage/'.$file->path_file) }}" target="_blank">{{ $file->nama_file }}</a></p>
            @endforeach
        </article>

        @foreach($laporan->tanggapan as $t)
            <article class="report-card"><small>{{ $t->akun->nama_lengkap }}</small><p>{{ $t->isi_tanggapan }}</p></article>
        @endforeach

        <form method="POST" action="{{ route('admin.laporan.update', $laporan) }}" class="report-card">
            @csrf @method('PUT')
            <label>Status</label>
            <select name="id_status">
                @foreach($status as $s)
                    <option value="{{ $s->id_status }}" @selected($laporan->id_status == $s->id_status)>{{ $s->nama_status }}</option>
                @endforeach
            </select>
            <label>Tanggapan (opsional)</label>
            <textarea name="isi_tanggapan" rows="4" style="width:100%">{{ old('isi_tanggapan') }}</textarea>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</section>
@endsection
