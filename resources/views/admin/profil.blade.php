@extends('layouts.appAdmin')
@section('title', 'Kelola Profil')

@section('content')
    <div class="admin-dashboard-wrapper">

        <!-- Tombol Simpan / Reset Full Lebar Sampai Kanan -->
        <div class="pricelist-top-button-bar">
            <button type="submit" form="adminProfileForm" class="btn-add-category-full">
                <i class="fas fa-save"></i> Simpan Perubahan Profil & Jadwal
            </button>
        </div>

        <div class="profile-admin-layout">

            <!-- Kolom Kiri: Form Edit Profil, Jadwal & Sosial Media -->
            <div class="profile-form-column">
                <form id="adminProfileForm" class="profile-edit-stack">

                    <!-- 1. Profil Studio & Alamat -->
                    <div class="management-panel-card">
                        <div class="panel-top">
                            <div class="panel-title-wrap">
                                <div class="manage-icon"><i class="fas fa-store"></i></div>
                                <div>
                                    <h3>Profil & Alamat Studio</h3>
                                    <p>Perbarui nama usaha, alamat studio, dan catatan titik lokasi.</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="studioNameInput"><i class="fas fa-spa"></i> Nama Studio</label>
                            <input type="text" id="studioNameInput" value="Aulia's Blossom Nails" required>
                        </div>

                        <div class="form-group">
                            <label for="studioAddressInput"><i class="fas fa-map-marker-alt"></i> Alamat Studio</label>
                            <input type="text" id="studioAddressInput" value="Jl. Contoh Alamat No. 123, Kota Anda"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="studioLocationNoteInput"><i class="fas fa-info-circle"></i> Catatan Titik
                                Lokasi</label>
                            <input type="text" id="studioLocationNoteInput"
                                value="(Titik lokasi akurat akan segera diperbarui)">
                        </div>

                        <div class="form-group">
                            <label for="studioMapsUrlInput"><i class="fas fa-link"></i> Link Google Maps</label>
                            <input type="text" id="studioMapsUrlInput" value="https://maps.google.com">
                        </div>
                    </div>

                    <!-- 2. Jam Operasional -->
                    <div class="management-panel-card">
                        <div class="panel-top">
                            <div class="panel-title-wrap">
                                <div class="manage-icon"><i class="fas fa-clock"></i></div>
                                <div>
                                    <h3>Jam Operasional</h3>
                                    <p>Atur jadwal buka studio pada hari kerja dan akhir pekan.</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="weekdayHoursInput"><i class="fas fa-calendar-week"></i> Jadwal Reguler (Senin –
                                Sabtu)</label>
                            <input type="text" id="weekdayHoursInput" value="Senin - Sabtu: 09.00 - 18.00 WIB" required>
                        </div>

                        <div class="form-group">
                            <label for="weekendHoursInput"><i class="fas fa-calendar-day"></i> Jadwal Minggu / Akhir
                                Pekan</label>
                            <input type="text" id="weekendHoursInput"
                                value="Minggu: Berdasarkan Perjanjian (By Appointment)" required>
                        </div>
                    </div>

                    <!-- 3. Sosial Media & Kontak -->
                    <div class="management-panel-card">
                        <div class="panel-top">
                            <div class="panel-title-wrap">
                                <div class="manage-icon"><i class="fas fa-share-alt"></i></div>
                                <div>
                                    <h3>Sosial Media & Kontak Reservasi</h3>
                                    <p>Kelola nomor WhatsApp dan akun sosial media studio.</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="waNumberInput"><i class="fab fa-whatsapp"></i> WhatsApp</label>
                                <input type="text" id="waNumberInput" value="0812-3456-7890" required>
                            </div>

                            <div class="form-group">
                                <label for="instagramInput"><i class="fab fa-instagram"></i> Instagram</label>
                                <input type="text" id="instagramInput" value="@auliasblossomnals" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="tiktokInput"><i class="fab fa-tiktok"></i> TikTok</label>
                                <input type="text" id="tiktokInput" value="@auliasblossomnals">
                            </div>

                            <div class="form-group">
                                <label for="mapsPinLabelInput"><i class="fas fa-map-pin"></i> Label Pin Peta</label>
                                <input type="text" id="mapsPinLabelInput" value="Aulia's Blossom Nails Studio">
                            </div>
                        </div>

                        <div id="profileSaveAlert" class="profile-save-alert" style="display: none;">
                            <i class="fas fa-check-circle"></i> Perubahan berhasil diterapkan di preview (Demo UI statis).
                        </div>
                    </div>

                </form>
            </div>

            <!-- Kolom Kanan: Preview Tampilan ala Page Client (/location) -->
            <div class="profile-preview-column">
                <div class="section-heading">
                    <h2><i class="fas fa-eye"></i> Preview Tampilan Client</h2>
                    <span>Mengacu ke /location</span>
                </div>

                <div class="client-location-preview-card">
                    <div class="preview-info-block">
                        <div class="preview-block-head">
                            <i class="fas fa-map-marker-alt"></i>
                            <h4>Alamat Studio</h4>
                        </div>
                        <p id="previewAddress">Jl. Contoh Alamat No. 123, Kota Anda</p>
                        <small id="previewLocationNote">(Titik lokasi akurat akan segera diperbarui)</small>
                    </div>

                    <div class="preview-info-block">
                        <div class="preview-block-head">
                            <i class="fas fa-clock"></i>
                            <h4>Jam Operasional</h4>
                        </div>
                        <p id="previewWeekdayHours">Senin - Sabtu: 09.00 - 18.00 WIB</p>
                        <small id="previewWeekendHours">Minggu: Berdasarkan Perjanjian (By Appointment)</small>
                    </div>

                    <div class="preview-info-block">
                        <div class="preview-block-head">
                            <i class="fas fa-phone-alt"></i>
                            <h4>Kontak & Reservasi</h4>
                        </div>
                        <p>WhatsApp: <span id="previewWa">0812-3456-7890</span></p>
                        <p>Instagram: <span id="previewIg">@auliasblossomnals</span></p>
                        <small>TikTok: <span id="previewTiktok">@auliasblossomnals</span></small>
                    </div>

                    <a href="/location" class="btn-preview-maps" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-external-link-alt"></i> Lihat Halaman Location Client
                    </a>
                </div>

                <div class="preview-map-box">
                    <i class="fas fa-map-marked-alt"></i>
                    <h4 id="previewStudioTitle">Aulia's Blossom Nails</h4>
                    <p>Peta interaktif akan segera disematkan setelah titik koordinat final ditentukan.</p>
                    <span class="preview-pin-pill" id="previewPinLabel">Aulia's Blossom Nails Studio</span>
                </div>
            </div>

        </div>

    </div>

    <script>
        (function() {
            const form = document.getElementById('adminProfileForm');
            const alertBox = document.getElementById('profileSaveAlert');

            if (!form) return;

            function syncPreview() {
                const nameVal = document.getElementById('studioNameInput').value.trim() || "Aulia's Blossom Nails";
                const addressVal = document.getElementById('studioAddressInput').value.trim() || '-';
                const noteVal = document.getElementById('studioLocationNoteInput').value.trim();
                const weekdayVal = document.getElementById('weekdayHoursInput').value.trim() || '-';
                const weekendVal = document.getElementById('weekendHoursInput').value.trim() || '-';
                const waVal = document.getElementById('waNumberInput').value.trim() || '-';
                const igVal = document.getElementById('instagramInput').value.trim() || '-';
                const tiktokVal = document.getElementById('tiktokInput').value.trim() || '-';
                const pinVal = document.getElementById('mapsPinLabelInput').value.trim() || nameVal;

                document.getElementById('previewStudioTitle').textContent = nameVal;
                document.getElementById('previewAddress').textContent = addressVal;
                document.getElementById('previewLocationNote').textContent = noteVal;
                document.getElementById('previewWeekdayHours').textContent = weekdayVal;
                document.getElementById('previewWeekendHours').textContent = weekendVal;
                document.getElementById('previewWa').textContent = waVal;
                document.getElementById('previewIg').textContent = igVal;
                document.getElementById('previewTiktok').textContent = tiktokVal;
                document.getElementById('previewPinLabel').textContent = pinVal;
            }

            form.addEventListener('input', syncPreview);

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                syncPreview();
                if (alertBox) {
                    alertBox.style.display = 'flex';
                }
            });
        })();
    </script>
@endsection
