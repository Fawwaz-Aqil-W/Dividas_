{{-- filepath: resources/views/admin/helpdesk.blade.php --}}
@extends('layouts.admin')

@section('title', 'Helpdesk Admin')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold text-center">Helpdesk Admin Si Pinjam</h2>

    <!-- Nav Section -->
    <nav class="nav nav-pills flex-row justify-content-center mb-4 sticky-top bg-white py-2" style="z-index:10;">
        <a class="nav-link mx-2" href="#dashboard">Dashboard</a>
        <a class="nav-link mx-2" href="#peminjaman">Kelola Pinjaman</a>
        <a class="nav-link mx-2" href="#rekber">Kelola Rekber</a>
        <a class="nav-link mx-2" href="#laporan">Laporan</a>
    </nav>

    <!-- Dashboard Section -->
    <section id="dashboard" class="mb-5">
        <h4 class="fw-semibold mb-3">Dashboard</h4>
        <p>Halaman utama admin yang menampilkan ringkasan statistik peminjaman, ruangan, dan notifikasi penting. Gunakan dashboard untuk memantau aktivitas sistem secara cepat.</p>
        <ul>
            <li>Lihat total peminjaman, ruangan, dan pengguna aktif.</li>
            <li>Periksa notifikasi atau pemberitahuan penting.</li>
            <li>Akses menu utama ke fitur lain melalui sidebar.</li>
        </ul>
        <img src="{{ asset('images/dashboard.png') }}" class="step-img">
    </section>

    <!-- Peminjaman Section -->
    <section id="peminjaman" class="mb-5">
        <h4 class="fw-semibold mb-3">Kelola Pinjaman</h4>
        <p>Menu <b>Kelola Pinjaman</b> digunakan untuk memproses pengajuan pinjaman dari pengguna.</p>
        <ul>
            <li>Lihat daftar pengajuan pinjaman yang masuk dengan status "pending".</li>
            <li>Setujui atau tolak pengajuan berdasarkan kelengkapan data dan kebijakan.</li>
            <li>Isi alasan penolakan jika pengajuan tidak dapat disetujui.</li>
            <li>Pantau status pinjaman yang sedang berjalan dan yang sudah selesai.</li>
        </ul>
        <img src="{{ asset('images/pinjam.png') }}" class="step-img">
    </section>

    <!-- Rekber Section -->
    <section id="rekber" class="mb-5">
        <h4 class="fw-semibold mb-3">Kelola Rekber</h4>
        <p>Menu <b>Kelola Rekber</b> digunakan untuk memoderasi transaksi antara penjual dan pembeli.</p>
        <ul>
            <li>Verifikasi bukti pembayaran dari pembeli.</li>
            <li>Verifikasi bukti pengiriman dari penjual.</li>
            <li>Lakukan pencairan dana ke penjual setelah pembeli mengonfirmasi penerimaan barang.</li>
            <li>Tangani sengketa atau masalah yang mungkin timbul selama transaksi.</li>
        </ul>
    </section>

    <!-- Laporan Section -->
    <section id="laporan" class="mb-5">
        <h4 class="fw-semibold mb-3">Laporan</h4>
        <p>Menu <b>Laporan</b> digunakan untuk melihat dan mengunduh data pinjaman atau transaksi rekber dalam periode tertentu.</p>
        <ul>
            <li>Pilih rentang tanggal dan jenis laporan (pinjaman/rekber) untuk filter.</li>
            <li>Ekspor laporan ke format PDF atau Excel untuk keperluan administrasi.</li>
        </ul>
        <img src="{{ asset('images/laporan1.png') }}" class="step-img">
    </section>
</div>

@push('scripts')
<script>
    // Smooth scroll for nav links
    document.querySelectorAll('.nav-link[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                window.scrollTo({
                    top: target.offsetTop - 80, // offset for sticky nav
                    behavior: 'smooth'
                });
            }
        });
    });
</script>
@endpush
@endsection