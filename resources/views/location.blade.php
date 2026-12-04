@extends('layouts.app')
@section('title', 'Location')

@section('content')

<!-- Hero Section Location -->
    <section class="location-hero">
        <span class="badge">Find Our Studio</span>
        <h1>Lokasi & Jam Operasional</h1>
        <p>Kunjungi studio kami untuk mendapatkan perawatan kuku terbaik dengan suasana yang nyaman ✨</p>
    </section>

    <!-- Konten Utama Location -->
    <section class="location-container">

        <!-- Sisi Kiri: Informasi Alamat & Jam Buka -->
        <div class="location-info-card">
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h3>Alamat Studio</h3>
                    <p>Jl. Contoh Alamat No. 123, Kota Anda <br><span class="note-update">(Titik lokasi akurat akan segera diperbarui)</span></p>
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-clock"></i>
                <div>
                    <h3>Jam Operasional</h3>
                    <p>Senin – Sabtu: 09.00 - 18.00 WIB <br>Minggu: Berdasarkan Perjanjian (By Appointment)</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <h3>Kontak & Reservasi</h3>
                    <p>WhatsApp: 0812-3456-7890 <br>Instagram: @auliasblossomnails</p>
                </div>
            </div>

            <!-- Tombol Navigasi Maps (Opsional untuk nanti) -->
            <a href="https://maps.google.com" target="_blank" class="btn-maps">
                <i class="fas fa-directions"></i> Buka di Google Maps
            </a>
        </div>

        <!-- Sisi Kanan: Ilustrasi / Placeholder Peta Estetik (Cocok untuk kondisi titik belum pasti) -->
        <div class="location-map-card">
            <div class="map-placeholder">
                <div class="map-content-center">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3>Peta Lokasi Studio</h3>
                    <p>Peta interaktif akan segera disematkan setelah titik koordinat final ditentukan.</p>
                    <span class="map-badge">Aulia’s Blossom Nails Studio</span>
                </div>
            </div>
        </div>

    </section>

@endsection
