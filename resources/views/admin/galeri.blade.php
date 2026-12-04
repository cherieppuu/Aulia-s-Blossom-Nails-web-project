@extends('layouts.appAdmin')
@section('title', 'Kelola Galeri')

@section('content')
    <div class="admin-dashboard-wrapper">

        <!-- Tombol Tambah Foto Full Lebar Sampai Kanan -->
        <div class="pricelist-top-button-bar">
            <a href="#" class="btn-add-category-full" onclick="return false;">
                <i class="fas fa-plus"></i> Tambah Foto Galeri
            </a>
        </div>

        <!-- Ringkasan Galeri -->
        <section class="admin-section">
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon"><i class="fas fa-images"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Total Foto</span>
                        <h3>20 Foto</h3>
                        <small>img/galeri/1.png – 20.png</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon popular"><i class="fas fa-arrows-alt-v"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Layout Tall</span>
                        <h3>2 Foto</h3>
                        <small>Foto #2 & #6</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon warning"><i class="fas fa-arrows-alt-h"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Layout Wide</span>
                        <h3>1 Foto</h3>
                        <small>Foto #4</small>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-icon success"><i class="fas fa-eye"></i></div>
                    <div class="summary-detail">
                        <span class="summary-label">Status Tampil</span>
                        <h3>Aktif</h3>
                        <small>Tampil di galeri client</small>
                    </div>
                </div>
            </div>
        </section>

        <!-- Daftar Koleksi Galeri Admin -->
        <section class="admin-section">
            <div class="section-heading">
                <h2><i class="fas fa-photo-video"></i> Koleksi Galeri Nail Art</h2>
                <span>Kelola foto, ukuran grid, dan status tampil di web client</span>
            </div>

            <div class="booking-toolbar">
                <div class="filter-pills" id="galleryFilterPills">
                    <button type="button" class="filter-pill active" data-gallery-grid="all">Semua (20)</button>
                    <button type="button" class="filter-pill" data-gallery-grid="normal">Normal</button>
                    <button type="button" class="filter-pill" data-gallery-grid="tall">Tall</button>
                    <button type="button" class="filter-pill" data-gallery-grid="wide">Wide</button>
                </div>

                <div class="search-box-demo">
                    <i class="fas fa-search"></i>
                    <input type="text" id="gallerySearchInput" placeholder="Cari judul, nomor foto, atau grid..."
                        aria-label="Cari galeri">
                </div>
            </div>

            @php
                $galleryItems = [
                    ['file' => '1.png', 'title' => 'Nail Art 1', 'grid' => 'normal'],
                    ['file' => '2.png', 'title' => 'Nail Art 2', 'grid' => 'tall'],
                    ['file' => '3.png', 'title' => 'Nail Art 3', 'grid' => 'normal'],
                    ['file' => '4.png', 'title' => 'Nail Art 4', 'grid' => 'wide'],
                    ['file' => '5.png', 'title' => 'Nail Art 5', 'grid' => 'normal'],
                    ['file' => '6.png', 'title' => 'Nail Art 6', 'grid' => 'tall'],
                    ['file' => '7.png', 'title' => 'Nail Art 7', 'grid' => 'normal'],
                    ['file' => '8.png', 'title' => 'Nail Art 8', 'grid' => 'normal'],
                    ['file' => '9.png', 'title' => 'Nail Art 9', 'grid' => 'normal'],
                    ['file' => '10.png', 'title' => 'Nail Art 10', 'grid' => 'normal'],
                    ['file' => '11.png', 'title' => 'Nail Art 11', 'grid' => 'normal'],
                    ['file' => '12.png', 'title' => 'Nail Art 12', 'grid' => 'normal'],
                    ['file' => '13.png', 'title' => 'Nail Art 13', 'grid' => 'normal'],
                    ['file' => '14.png', 'title' => 'Nail Art 14', 'grid' => 'normal'],
                    ['file' => '15.png', 'title' => 'Nail Art 15', 'grid' => 'normal'],
                    ['file' => '16.png', 'title' => 'Nail Art 16', 'grid' => 'normal'],
                    ['file' => '17.png', 'title' => 'Nail Art 17', 'grid' => 'normal'],
                    ['file' => '18.png', 'title' => 'Nail Art 18', 'grid' => 'normal'],
                    ['file' => '19.png', 'title' => 'Nail Art 19', 'grid' => 'normal'],
                    ['file' => '20.png', 'title' => 'Nail Art 20', 'grid' => 'normal'],
                ];
            @endphp

            <div class="admin-gallery-grid" id="adminGalleryGrid">
                @foreach ($galleryItems as $item)
                    <div class="admin-gallery-card" data-gallery-grid="{{ $item['grid'] }}">
                        <div class="admin-gallery-photo-box">
                            <img src="{{ asset('img/galeri/' . $item['file']) }}" alt="{{ $item['title'] }}" loading="lazy">
                            <span class="gallery-grid-tag {{ $item['grid'] }}">{{ strtoupper($item['grid']) }}</span>
                        </div>
                        <div class="admin-gallery-body">
                            <div class="admin-gallery-meta">
                                <strong>{{ $item['title'] }}</strong>
                                <small class="sub-info">{{ $item['file'] }}</small>
                            </div>
                            <span class="sub-info">img/galeri/{{ $item['file'] }}</span>
                            <div class="admin-gallery-footer">
                                <span class="status-badge confirmed">Tampil</span>
                                <div class="action-buttons">
                                    <button type="button" class="action-btn confirm" title="Edit (Demo)">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <button type="button" class="action-btn delete" title="Hapus (Demo)">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p id="galleryEmptyState" class="empty-booking-msg" style="display: none;">
                Tidak ada foto galeri yang cocok dengan filter atau pencarian.
            </p>
        </section>

    </div>

    <script>
        (function() {
            const pills = document.querySelectorAll('#galleryFilterPills .filter-pill');
            const searchInput = document.getElementById('gallerySearchInput');
            const cards = document.querySelectorAll('#adminGalleryGrid .admin-gallery-card');
            const emptyState = document.getElementById('galleryEmptyState');

            if (!cards.length) return;

            let activeGrid = 'all';

            function applyGalleryFilter() {
                const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach(card => {
                    const gridType = card.getAttribute('data-gallery-grid') || '';
                    const text = card.textContent.toLowerCase();
                    const matchGrid = activeGrid === 'all' || gridType === activeGrid;
                    const matchSearch = !keyword || text.includes(keyword);

                    if (matchGrid && matchSearch) {
                        card.style.display = '';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }

            pills.forEach(pill => {
                pill.addEventListener('click', function() {
                    pills.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    activeGrid = this.getAttribute('data-gallery-grid') || 'all';
                    applyGalleryFilter();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyGalleryFilter);
            }
        })();
    </script>
@endsection
