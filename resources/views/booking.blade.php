@extends('layouts.app')
@section('title', 'Booking')

@section('content')

    <!-- Hero Section Booking -->
    <section class="booking-hero">
        <span class="badge">Book Your Appointment</span>
        <h1>Jadwalkan Perawatan Kukumu</h1>
        <p>Isi formulir di bawah ini untuk memesan jadwal layanan atau konsultasi desain impianmu! ✨</p>
    </section>

    <!-- Form Booking Container -->
    <section class="booking-container">
        <div class="booking-card">
            <form id="bookingForm" onsubmit="sendToWhatsApp(event)">

                <!-- Nama Pemesan -->
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" id="name" placeholder="Masukkan nama kamu..." required>
                </div>

                <!-- Nomor WhatsApp -->
                <div class="form-group">
                    <label for="phone"><i class="fas fa-phone"></i> Nomor WhatsApp</label>
                    <input type="tel" id="phone" placeholder="Contoh: 081234567890" required>
                </div>

                <!-- Pilihan Layanan -->
                <div class="form-group">
                    <label for="service"><i class="fas fa-hand-sparkles"></i> Pilih Layanan / Paket</label>
                    <select id="service" required>
                        <option value="" disabled selected>-- Pilih Layanan --</option>
                        <option value="Pedicure Polos (Rp40K)">Pedicure / Nails Kaki Polos (Rp40.000)</option>
                        <option value="Manicure Polos (Rp50K)">Manicure / Nails Tangan Polos (Rp50.000)</option>
                        <option value="Manicure + Overlay (Rp55K)">Manicure + Overlay (Rp55.000)</option>
                        <option value="Press-On Nails Custom (Rp50K+)">Press-On Nails Custom (Start Rp50.000)</option>
                        <option value="Nail Extension + Art">Nail Extension & Custom Art (Konsultasi)</option>
                        <option value="Lainnya / Request Desain Sendiri">Lainnya / Request Desain Sendiri</option>
                    </select>
                </div>

                <!-- Tanggal & Jam -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="date"><i class="fas fa-calendar-alt"></i> Tanggal Kedatangan</label>
                        <input type="date" id="date" required>
                    </div>
                    <div class="form-group">
                        <label for="time"><i class="fas fa-clock"></i> Jam Perawatan</label>
                        <input type="time" id="time" required>
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div class="form-group">
                    <label for="notes"><i class="fas fa-comment-dots"></i> Catatan / Request Desain (Opsional)</label>
                    <textarea id="notes" rows="3" placeholder="Sebutkan jika ada request warna, cat eye, chrome, atau kirim referensi nanti via WhatsApp..."></textarea>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn-whatsapp">
                    <i class="fab fa-whatsapp"></i> Kirim Pesanan via WhatsApp
                </button>

            </form>
        </div>
    </section>

    <!-- Script JavaScript Sederhana untuk Format ke WhatsApp -->
    <script>
        function sendToWhatsApp(event) {
            event.preventDefault(); // Mencegah halaman reload

            // Ambil nilai dari form
            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const service = document.getElementById('service').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const notes = document.getElementById('notes').value;

            // Nomor WhatsApp tujuan (Ganti dengan nomor pemilik toko, misal: 628xxxxxxxxxx)
            const adminPhone = "6281234567890";

            // Susun format teks pesan
            const message = `Halo Aulia's Blossom Nails, saya ingin melakukan booking/reservasi:%0A%0A` +
                            `*Nama:* ${name}%0A` +
                            `*No. WhatsApp:* ${phone}%0A` +
                            `*Layanan:* ${service}%0A` +
                            `*Tanggal:* ${date}%0A` +
                            `*Jam:* ${time}%0A` +
                            `*Catatan:* ${notes ? notes : 'Tidak ada'}%0A%0A` +
                            `Mohon konfirmasinya ya, terima kasih! ♡`;

            // Buka link WhatsApp
            window.open(`https://wa.me/${adminPhone}?text=${message}`, '_blank');
        }
    </script>

@endsection
