@extends('layouts.public')

@section('title', 'FAQ')

@section('content')
<section class="page-head head-orange">
    <div class="container narrow">
        <span class="label">FAQ</span>
        <h1>Pertanyaan yang sering diajukan</h1>
        <p>Jawaban seputar cara memakai ASPIRA.</p>
    </div>
</section>

<section class="section">
    <div class="container narrow">
        <details class="faq f-blue" open>
            <summary>Apakah saya harus masuk untuk melihat halaman ASPIRA?</summary>
            <p>Beranda, statistik, dan laporan publik bisa dilihat tanpa akun. Masuk atau daftar diperlukan saat laporan dikirim. Isian formulir disimpan sementara dan dipulihkan setelah kamu masuk.</p>
        </details>
        <details class="faq f-green">
            <summary>Apakah identitas saya bisa disembunyikan?</summary>
            <p>Bisa. Centang Anonim saat membuat laporan. Namamu tidak ditampilkan di halaman publik maupun di halaman admin.</p>
        </details>
        <details class="faq f-purple">
            <summary>Bagaimana cara memantau laporan saya?</summary>
            <p>Setelah masuk, buka Dashboard atau Riwayat Laporan. Status dan tanggapan admin ditampilkan di sana.</p>
        </details>
        <details class="faq f-pink">
            <summary>Apa arti status laporan?</summary>
            <p>Menunggu berarti laporan baru masuk. Diproses berarti sedang ditangani admin. Selesai berarti sudah ditindaklanjuti. Ditolak berarti laporan tidak dapat diproses, dan alasannya bisa dibaca di tanggapan admin.</p>
        </details>
        <details class="faq f-orange">
            <summary>Lampiran apa saja yang bisa diunggah?</summary>
            <p>Maksimal 3 file berformat JPG, PNG, atau PDF, masing-masing paling besar 2 MB.</p>
        </details>
        <details class="faq f-blue">
            <summary>Apa bedanya pengaduan, aspirasi, dan permintaan informasi?</summary>
            <p>Pengaduan untuk keluhan atau masalah. Aspirasi untuk saran dan masukan. Permintaan informasi untuk menanyakan informasi layanan kampus.</p>
        </details>
    </div>
</section>
@endsection
