@extends('layouts.public')

@section('title', 'Beranda')

@php
    $isMahasiswa = auth()->check() && auth()->user()->role === 'mahasiswa';
    $isAdmin     = auth()->check() && auth()->user()->role === 'admin';
    $jenisAktif  = old('id_jenis', optional($jenis->first())->id_jenis);
@endphp

@section('content')

{{-- HEADER BIRU (sama seperti halaman Statistik) --}}
<section class="page-head" id="beranda">
    <div class="container">
        <span class="label">LAPORAN</span>
        <h1>Sampaikan laporan ke kampus</h1>
        <p>Pantau statusnya sampai selesai.</p>
    </div>
</section>

{{-- FORM LAPORAN --}}
<section class="section home-form">
    <div class="container">
        <div class="report-box">
            <div class="report-box-head">Buat laporan</div>
            <form id="formLaporan"
                  action="{{ $isMahasiswa ? route('laporan.store') : route('laporan.lanjut') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id_jenis" id="id_jenis" value="{{ $jenisAktif }}">

                <div class="tabs" role="tablist">
                    @foreach($jenis as $j)
                        <button type="button" class="tab {{ $jenisAktif == $j->id_jenis ? 'active' : '' }}" data-id="{{ $j->id_jenis }}">
                            {{ $j->nama_jenis }}
                        </button>
                    @endforeach
                </div>

                <div class="report-body">
                    @if($jenis->isEmpty())
                        <div class="alert alert-error">Data master belum terisi. Jalankan <code>php artisan db:seed</code>.</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-error">
                            <strong>Periksa kembali isian kamu:</strong>
                            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="notice">
                        Jelaskan apa yang terjadi, di mana, dan kapan agar laporan mudah ditindaklanjuti. <a href="#alur">Lihat alur laporan</a>
                    </div>

                    <div class="form-group">
                        <label for="judul">Judul Laporan <span class="req">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" maxlength="150" placeholder="Ketik Judul Laporan Anda" required>
                    </div>

                    <div class="form-group">
                        <label for="isi_laporan">Isi Laporan <span class="req">*</span></label>
                        <textarea id="isi_laporan" name="isi_laporan" rows="3" placeholder="Ketik Isi Laporan Anda" required>{{ old('isi_laporan') }}</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_kejadian">Tanggal Kejadian <span class="req">*</span></label>
                            <input type="date" id="tanggal_kejadian" name="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}" max="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="lokasi_kejadian">Lokasi Kejadian <span class="req">*</span></label>
                            <input type="text" id="lokasi_kejadian" name="lokasi_kejadian" value="{{ old('lokasi_kejadian') }}" maxlength="150" placeholder="Ketik lokasi kejadian.." required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="id_instansi">Instansi Tujuan</label>
                            <select id="id_instansi" name="id_instansi">
                                <option value="">Pilih instansi tujuan</option>
                                @foreach($instansi as $i)
                                    <option value="{{ $i->id_instansi }}" @selected(old('id_instansi') == $i->id_instansi)>{{ $i->nama_instansi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="id_kategori">Kategori Laporan <span class="req">*</span></label>
                            <select id="id_kategori" name="id_kategori" required>
                                <option value="">Pilih Kategori Laporan</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id_kategori }}" @selected(old('id_kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="report-actions">
                        <div class="report-options">
                            @if($isMahasiswa)
                                <label class="btn btn-outline btn-sm" for="lampiran">Upload Lampiran</label>
                                <input type="file" id="lampiran" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.pdf" hidden>
                                <span class="file-info" id="fileInfo"></span>
                            @endif
                            <label class="check-inline"><input type="checkbox" name="anonim" value="1" @checked(old('anonim'))> Anonim</label>
                        </div>

                        @if($isMahasiswa)
                            <button type="submit" class="btn btn-primary">Kirim Laporan</button>
                        @elseif($isAdmin)
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Buka Dashboard Admin</a>
                        @else
                            <button type="submit" class="btn btn-primary">Masuk untuk Lapor</button>
                        @endif
                    </div>

                    @guest
                        <p class="form-hint">Isian formulir disimpan sementara dan dipulihkan setelah kamu masuk atau mendaftar. Lampiran baru bisa diunggah setelah masuk.</p>
                    @endguest
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ALUR LAPORAN --}}
<section class="alur-section" id="alur">
    <div class="container">
        <div class="alur-intro">
            <div>
                <h2>Alur laporan</h2>
                <p>Status laporanmu bisa dipantau di dashboard.</p>
            </div>
            <a href="{{ route('faq') }}" class="btn btn-outline">Baca FAQ</a>
        </div>
        <ol class="alur-list">
            <li class="alur-item"><span class="alur-no">1</span><h3>Tulis laporan</h3><p>Pilih jenis dan kategori, lalu kirim.</p></li>
            <li class="alur-item"><span class="alur-no">2</span><h3>Diterima</h3><p>Status awal: Menunggu.</p></li>
            <li class="alur-item"><span class="alur-no">3</span><h3>Diperiksa admin</h3><p>Status menjadi Diproses. Admin bisa menulis tanggapan.</p></li>
            <li class="alur-item"><span class="alur-no">4</span><h3>Selesai</h3><p>Status akhir: Selesai atau Ditolak.</p></li>
        </ol>
    </div>
</section>
<script>
    // Tab jenis laporan
    document.querySelectorAll('.tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.tab').forEach(function (t) { t.classList.remove('active'); });
            tab.classList.add('active');
            document.getElementById('id_jenis').value = tab.dataset.id;
        });
    });

    // Info jumlah lampiran
    var lampiran = document.getElementById('lampiran');
    if (lampiran) {
        lampiran.addEventListener('change', function () {
            document.getElementById('fileInfo').textContent = lampiran.files.length ? lampiran.files.length + ' file dipilih' : '';
        });
    }
</script>

@endsection
