@extends('layouts.appAdmin')
@section('title', 'Dashboard')

@section('content')
    <div class="admin-dashboard-wrapper">

        <!-- Header Sambutan Dashboard -->
        <section class="admin-welcome-banner">
            <div>
                <span class="badge">Dashboard Pemilik Usaha</span>
                <h1>Selamat Datang, Owner 🌸</h1>
                <p>Pantau jadwal reservasi, layanan terpopuler, dan kelola seluruh konten website Aulia's Blossom Nails.</p>
            </div>

        </section>

        <!-- 1. DASHBOARD RINGKASAN (Sesuai Slide PPT) -->
        <section id="ringkasan" class="admin-section">
            <div class="section-heading">
                <h2><i class="fas fa-chart-pie"></i> Dashboard Ringkasan</h2>
                <span>Statistik operasional hari ini</span>
            </div>

            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fas fa-calendar-day"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Booking Hari Ini</span>
                        <h3>4 Pesanan</h3>
                        <small>Jadwal aktif studio</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon warning"><i class="fas fa-hourglass-half"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Menunggu Konfirmasi</span>
                        <h3>2 Pesanan</h3>
                        <small>Perlu cek jadwal WA</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon success"><i class="fas fa-check-circle"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Selesai</span>
                        <h3>18 Set</h3>
                        <small>Bulan ini</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon popular"><i class="fas fa-crown"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Terpopuler</span>
                        <h3>Cat Eye + Gel</h3>
                        <small>Paling banyak diminati</small>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. TABEL BOOKING TERBARU (Sesuai Slide PPT: Nama, Layanan, Jadwal, Lokasi, Status) -->
        <section id="booking-terbaru" class="admin-section">
            <div class="section-heading">
                <h2><i class="fas fa-table"></i> Tabel Booking Terbaru</h2>
                <span>Daftar reservasi pelanggan masuk</span>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nama Pelanggan</th>
                                <th>Layanan</th>
                                <th>Jadwal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Nabila Putri</strong></td>
                                <td>Manicure + Cat Eye</td>
                                <td>05 Des 2026 • 10:00</td>
                                <td>Studio Utama</td>
                                <td><span class="status-badge confirmed">Dikonfirmasi</span></td>
                            </tr>
                            <tr>
                                <td><strong>Salsa Rahma</strong></td>
                                <td>Press-On Nails Custom</td>
                                <td>05 Des 2026 • 13:30</td>
                                <td>Ambil di Studio</td>
                                <td><span class="status-badge pending">Menunggu Konfirmasi</span></td>
                            </tr>
                            <tr>
                                <td><strong>Dinda Ayu</strong></td>
                                <td>Nail Extension + French Tip</td>
                                <td>06 Des 2026 • 11:00</td>
                                <td>Studio Utama</td>
                                <td><span class="status-badge pending">Menunggu Konfirmasi</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tiara Maharani</strong></td>
                                <td>Pedicure Polos</td>
                                <td>04 Des 2026 • 15:00</td>
                                <td>Studio Utama</td>
                                <td><span class="status-badge done">Selesai</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 3. MENU PENGELOLAAN (Sesuai Slide PPT: Layanan & Harga, Galeri, Booking, Profil & Jadwal) -->
        <section id="menu-pengelolaan" class="admin-section">
            <div class="section-heading">
                <h2><i class="fas fa-sliders-h"></i> Menu Pengelolaan</h2>
                <span>Atur konten dan operasional website</span>
            </div>

            <div class="manage-grid">
                <div class="manage-card">
                    <div class="manage-icon"><i class="fas fa-tags"></i></div>
                    <h3>Layanan & Harga</h3>
                    <p>Tambah, ubah, atau perbarui daftar harga Nail Buffet, Extension, dan Nail Art.</p>
                    <a href="/pricelist" class="manage-link">Lihat Halaman Pricelist <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="manage-card">
                    <div class="manage-icon"><i class="fas fa-images"></i></div>
                    <h3>Galeri</h3>
                    <p>Unggah hasil foto karya nail art terbaru atau rapikan koleksi portofolio studio.</p>
                    <a href="/gallery" class="manage-link">Lihat Halaman Galeri <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="manage-card">
                    <div class="manage-icon"><i class="fas fa-calendar-check"></i></div>
                    <h3>Booking</h3>
                    <p>Pantau jadwal kedatangan pelanggan dan kelola status konfirmasi reservasi.</p>
                    <a href="/booking" class="manage-link">Lihat Form Booking <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="manage-card">
                    <div class="manage-icon"><i class="fas fa-store"></i></div>
                    <h3>Profil & Jadwal</h3>
                    <p>Perbarui profil owner, jam operasional studio, serta titik lokasi Google Maps.</p>
                    <a href="/location" class="manage-link">Lihat Profil & Lokasi <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
