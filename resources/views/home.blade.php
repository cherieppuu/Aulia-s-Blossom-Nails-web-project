@extends('layouts.app')
@section('title', 'Aulia\'s Blossom Nails - Home')

@section('content')

    <!-- Hero / Main Home Section -->
    <section id="home" class="hero">
        <div class="hero-container">
            <!-- Sisi Kiri: Tentang Owner & Profil Singkat -->
            <div class="owner-info">
                <span class="badge">Welcome to Our Beauty Studio</span>
                <h1>Sentuhan Cantik & Elegansi untuk Kuku Anda</h1>
                <p>
                    <strong>Aulia’s Blossom Nails</strong> adalah studio perawatan dan <em>nail art</em> yang dikelola secara mandiri oleh <strong>Chintya Aulia Rahmi</strong>. Kami menghadirkan pelayanan berkualitas tinggi mulai dari pembersihan, kerapian kuku, hingga berbagai variasi desain kuku (gel polish & aksesori) yang disesuaikan dengan impian Anda.
                </p>
                <div class="owner-socials">
                    <span>Ikuti Kami:</span>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
                <a href="#booking" class="btn">Reservasi Sekarang</a>
            </div>

            <!-- Sisi Kanan: Tempat Foto Owner -->
            <div class="owner-photo-container">
                <div class="photo-frame">
                    <!-- Ganti 'owner-photo.jpg' dengan file foto owner Anda -->
                    <img src="{{ asset('img/sample_orang.jpg') }}" alt="Foto Chintya Aulia Rahmi - Owner Aulia's Blossom Nails">
                </div>
            </div>
        </div>
    </section>

    <!-- REKOMENDASI FITUR TAMBAHAN 1: Highlights Layanan Utama -->
    <section class="services-preview">
        <h2>Layanan Keunggulan Kami</h2>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-hand-sparkles"></i>
                <h3>Nail Care & Prep</h3>
                <p>Pembersihan dan pemotongan kuku secara higienis dan rapi sebelum tahap pewarnaan.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-paint-brush"></i>
                <h3>Custom Nail Art</h3>
                <p>Konsultasi desain impian dengan beragam aksesori kuku dan variasi warna pilihan.</p>
            </div>
            <div class="service-card">
                <i class="fas fa-gem"></i>
                <h3>Gel Polish Finishing</h3>
                <p>Pewarnaan berbahan gel tahan lama dengan hasil akhir mengilap dan elegan.</p>
            </div>
        </div>
    </section>

    <!-- REKOMENDASI FITUR TAMBAHAN 2: Alur Pelayanan (Tahapan) -->
    <section class="workflow">
        <h2>3 Langkah Mudah Berperawatan</h2>
        <div class="workflow-steps">
            <div class="step">
                <div class="step-number">1</div>
                <h4>Konsultasi & Booking</h4>
                <p>Pilih jadwal dan diskusikan model kuku yang Anda inginkan secara cepat.</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h4>Persiapan Kuku</h4>
                <p>Pembersihan dan penataan kuku secara teliti demi kenyamanan maksimal.</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h4>Finishing & Art</h4>
                <p>Pemberian warna dan hiasan hingga tampil sempurna dan tahan lama.</p>
            </div>
        </div>
    </section>

@endsection
