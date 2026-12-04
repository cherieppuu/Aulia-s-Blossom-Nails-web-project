@extends('layouts.app')
@section('title', 'Pricelist')

@section('content')



    <!-- Hero Section Pricelist -->
    <section class="pricelist-hero">
        <span class="badge">Nail Buffet — Create Your Own Set</span>
        <h1>Daftar Harga & Layanan</h1>
        <p>Pilih basis kuku, padukan warnamu, dan tambahkan desain favoritmu sesuai gaya dan budget! ✨</p>
        <div class="price-range-badge">Kisaran Harga Paket: <strong>Rp40.000 – Rp200.000</strong></div>
    </section>

    <!-- Konten Utama Pricelist (Grid Kategori) -->
    <section class="pricelist-container">

        <!-- 1. Base Price -->
        <div class="price-card-category">
            <div class="category-header">
                <i class="fas fa-hand-sparkles"></i>
                <h3>Base Price</h3>
            </div>
            <ul class="price-list-items">
                <li><span>Pedicure / Nails Kaki Polos</span> <strong>Rp40.000</strong></li>
                <li><span>Manicure / Nails Tangan Polos</span> <strong>Rp50.000</strong></li>
                <li><span>Manicure + Overlay</span> <strong>Rp55.000</strong></li>
                <li><span>Press-On Nails Polos</span> <strong>Rp50.000</strong></li>
                <li><span>Press-On Nails + Overlay</span> <strong>Rp55.000</strong></li>
            </ul>
        </div>

        <!-- 2. Nail Extension -->
        <div class="price-card-category">
            <div class="category-header">
                <i class="fas fa-arrows-alt-v"></i>
                <h3>Nail Extension</h3>
            </div>
            <ul class="price-list-items">
                <li><span>Short</span> <strong>+Rp20.000</strong></li>
                <li><span>Medium</span> <strong>+Rp25.000</strong></li>
                <li><span>Long</span> <strong>+Rp30.000</strong></li>
                <li><span>Extra Long</span> <strong>+Rp35.000</strong></li>
            </ul>
        </div>

        <!-- 3. Basic Design -->
        <div class="price-card-category">
            <div class="category-header">
                <i class="fas fa-paint-brush"></i>
                <h3>Basic Design</h3>
            </div>
            <ul class="price-list-items">
                <li><span>Glitter / Sticker</span> <strong>+Rp5.000</strong></li>
                <li><span>Mix 2 Colors</span> <strong>+Rp5.000</strong></li>
                <li><span>Mix 3 Colors or More</span> <strong>+Rp10.000</strong></li>
                <li><span>Chrome / Pearl / Cat Eye</span> <strong>+Rp10.000</strong></li>
                <li><span>French Tip / Ombre</span> <strong>+Rp10.000</strong></li>
                <li><span>Aura Nails / Marble</span> <strong>+Rp10.000</strong></li>
            </ul>
        </div>

        <!-- 4. Art & Decoration -->
        <div class="price-card-category">
            <div class="category-header">
                <i class="fas fa-gem"></i>
                <h3>Art & Decoration</h3>
            </div>
            <ul class="price-list-items">
                <li><span>Simple Drawing</span> <strong>+Rp10.000</strong></li>
                <li><span>Medium Drawing</span> <strong>+Rp15.000</strong></li>
                <li><span>Detailed Drawing</span> <strong>+Rp20.000</strong></li>
                <li><span>Rhinestone / Pearl / Beads</span> <strong>+Rp5.000</strong></li>
                <li><span>Small Charm</span> <strong>+Rp5.000–10.000</strong></li>
                <li><span>Large Charm</span> <strong>+Rp10.000–15.000</strong></li>
                <li><span>3D Gel Simple / Medium</span> <strong>+Rp10K – 15K</strong></li>
                <li><span>3D Gel Detailed</span> <strong>+Rp20.000–30.000</strong></li>
            </ul>
        </div>

    </section>

    <!-- Special Info: Press-On Nails Kit -->
    <section class="presson-info-box">
        <div class="info-content">
            <h3><i class="fas fa-gift"></i> Press-On Nails Set (Custom Design)</h3>
            <p>Setiap pembelian Press-On Nails sudah termasuk perlengkapan lengkap (Tanpa tambahan biaya extension):</p>
            <div class="kit-items">
                <span><i class="fas fa-check"></i> Liquid Glue</span>
                <span><i class="fas fa-check"></i> Glue Tabs</span>
                <span><i class="fas fa-check"></i> Cuticle Pusher</span>
                <span><i class="fas fa-check"></i> Nail File</span>
            </div>
        </div>
    </section>

    <!-- Tombol Booking CTA -->
    <div class="cta-booking-section">
        <p>Sudah tahu model kuku impianmu? Yuk, konsultasikan dan jadwalkan sekarang!</p>
        <a href="booking.html" class="btn">Booking Appointment Sekarang</a>
    </div>



@endsection
