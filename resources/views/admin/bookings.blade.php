@extends('layouts.appAdmin')
@section('title', 'Kelola Booking')

@section('content')
    <div class="admin-dashboard-wrapper">

        <!-- Header Halaman Booking Admin -->
        {{-- <section class="admin-welcome-banner">
            <div>
                <span class="badge">Manajemen Reservasi</span>
                <h1>Kelola Booking Pelanggan 🌸</h1>
                <p>Pantau jadwal kedatangan, detail layanan, lokasi, dan status konfirmasi pelanggan (Demo UI tanpa
                    database).</p>
            </div>
            <div class="demo-status-box">
                <span class="demo-pill"><i class="fas fa-info-circle"></i> Demo UI (Statis)</span>
                <a href="/admin/dashboard" class="btn-outline-pink"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
            </div>
        </section> --}}

        <!-- Ringkasan Status Booking -->
        <section class="admin-section">
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Total Booking</span>
                        <h3>6 Pesanan</h3>
                        <small>Data contoh UI</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon warning"><i class="fas fa-hourglass-half"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Menunggu Konfirmasi</span>
                        <h3>2 Pesanan</h3>
                        <small>Perlu dicek jadwalnya</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon popular"><i class="fas fa-thumbs-up"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Dikonfirmasi</span>
                        <h3>2 Pesanan</h3>
                        <small>Siap dilayani</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon success"><i class="fas fa-check-circle"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Selesai</span>
                        <h3>2 Pesanan</h3>
                        <small>Sudah rampung</small>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tabel Pengelolaan Booking (Nama, Layanan, Jadwal, Lokasi, Status, Aksi) -->
        <section class="admin-section">
            <div class="section-heading">
                <h2><i class="fas fa-calendar-alt"></i> Daftar Booking Masuk</h2>
                <span>Kelola jadwal dan status pesanan</span>
            </div>

            <!-- Bar Filter & Pencarian -->
            <div class="booking-toolbar">
                <div class="filter-pills" id="bookingFilterPills">
                    <button type="button" class="filter-pill active" data-filter="all">Semua</button>
                    <button type="button" class="filter-pill" data-filter="pending">Menunggu Konfirmasi</button>
                    <button type="button" class="filter-pill" data-filter="confirmed">Dikonfirmasi</button>
                    <button type="button" class="filter-pill" data-filter="done">Selesai</button>
                </div>

                <div class="search-box-demo">
                    <i class="fas fa-search"></i>
                    <input type="text" id="bookingSearchInput" placeholder="Cari nama, layanan, atau lokasi..."
                        aria-label="Cari booking">
                </div>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="admin-table" id="bookingAdminTable">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Layanan</th>
                                <th>Jadwal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-status="confirmed">
                                <td>
                                    <strong>Nabila Putri</strong><br>
                                    <small class="sub-info">0812-3456-7890</small>
                                </td>
                                <td>Manicure + Cat Eye</td>
                                <td>05 Des 2026<br><small class="sub-info">10:00 WITA</small></td>
                                <td>Studio Utama</td>
                                <td><span class="status-badge confirmed">Dikonfirmasi</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="action-btn confirm" title="Konfirmasi (Demo)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="action-btn done" title="Tandai Selesai (Demo)">
                                            <i class="fas fa-flag-checkered"></i>
                                        </button>
                                        <button type="button" class="action-btn delete" title="Hapus (Demo)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="pending">
                                <td>
                                    <strong>Salsa Rahma</strong><br>
                                    <small class="sub-info">0857-9876-5432</small>
                                </td>
                                <td>Press-On Nails Custom</td>
                                <td>05 Des 2026<br><small class="sub-info">13:30 WITA</small></td>
                                <td>Ambil di Studio</td>
                                <td><span class="status-badge pending">Menunggu Konfirmasi</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="action-btn confirm" title="Konfirmasi (Demo)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="action-btn done" title="Tandai Selesai (Demo)">
                                            <i class="fas fa-flag-checkered"></i>
                                        </button>
                                        <button type="button" class="action-btn delete" title="Hapus (Demo)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="pending">
                                <td>
                                    <strong>Dinda Ayu</strong><br>
                                    <small class="sub-info">0813-2233-4455</small>
                                </td>
                                <td>Nail Extension + French Tip</td>
                                <td>06 Des 2026<br><small class="sub-info">11:00 WITA</small></td>
                                <td>Studio Utama</td>
                                <td><span class="status-badge pending">Menunggu Konfirmasi</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="action-btn confirm" title="Konfirmasi (Demo)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="action-btn done" title="Tandai Selesai (Demo)">
                                            <i class="fas fa-flag-checkered"></i>
                                        </button>
                                        <button type="button" class="action-btn delete" title="Hapus (Demo)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr data-status="done">
                                <td>
                                    <strong>Tiara Maharani</strong><br>
                                    <small class="sub-info">0821-1122-3344</small>
                                </td>
                                <td>Pedicure Polos</td>
                                <td>04 Des 2026<br><small class="sub-info">15:00 WITA</small></td>
                                <td>Studio Utama</td>
                                <td><span class="status-badge done">Selesai</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="action-btn confirm" title="Konfirmasi (Demo)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="action-btn done" title="Tandai Selesai (Demo)">
                                            <i class="fas fa-flag-checkered"></i>
                                        </button>
                                        <button type="button" class="action-btn delete" title="Hapus (Demo)">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                {{-- <p id="bookingEmptyState" class="empty-booking-msg" style="display: none;">
                    <center>Tidak ada data booking yang cocok dengan filter atau pencarian.</center>
                </p> --}}
            </div>
        </section>

    </div>

    <script>
        (function() {
            const filterButtons = document.querySelectorAll('#bookingFilterPills .filter-pill');
            const searchInput = document.getElementById('bookingSearchInput');
            const rows = document.querySelectorAll('#bookingAdminTable tbody tr');
            const emptyState = document.getElementById('bookingEmptyState');

            if (!rows.length) return;

            let activeFilter = 'all';

            function applyFilterAndSearch() {
                const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                rows.forEach(row => {
                    const rowStatus = row.getAttribute('data-status') || '';
                    const rowText = row.textContent.toLowerCase();

                    const matchesStatus = activeFilter === 'all' || rowStatus === activeFilter;
                    const matchesSearch = !keyword || rowText.includes(keyword);

                    if (matchesStatus && matchesSearch) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }

            filterButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    filterButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    activeFilter = this.getAttribute('data-filter') || 'all';
                    applyFilterAndSearch();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilterAndSearch);
            }
        })();
    </script>
@endsection
