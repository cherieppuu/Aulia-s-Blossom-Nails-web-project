@extends('layouts.appAdmin')
@section('title', 'Kelola Layanan & Harga')

@section('content')
    <div class="admin-dashboard-wrapper">

        <!-- Tombol Tambah Kategori Full Lebar Sampai Kanan -->
        <div class="pricelist-top-button-bar">
            <a href="#" class="btn-add-category-full" onclick="return false;">
                <i class="fas fa-folder-plus"></i> Tambah Kategori
            </a>
        </div>

        <!-- Toolbar Filter & Pencarian Khusus Pricelist -->
        <section class="admin-section">
            <div class="section-heading">
                <h2><i class="fas fa-tags"></i> Daftar Layanan per Kategori</h2>
                <span>Pilih kategori atau ketik kata kunci pencarian</span>
            </div>

            <div class="booking-toolbar">
                <div class="filter-pills" id="pricelistCategoryPills">
                    <button type="button" class="filter-pill active" data-category="all">Semua Kategori</button>
                    <button type="button" class="filter-pill" data-category="Base Price">Base Price</button>
                    <button type="button" class="filter-pill" data-category="Nail Extension">Nail Extension</button>
                    <button type="button" class="filter-pill" data-category="Basic Design">Basic Design</button>
                    <button type="button" class="filter-pill" data-category="Art & Decoration">Art & Decoration</button>
                </div>

                <div class="search-box-demo">
                    <i class="fas fa-search"></i>
                    <input type="text" id="pricelistSearchInput" placeholder="Cari layanan, sub-kategori, atau harga..."
                        aria-label="Cari layanan dan harga">
                </div>
            </div>

            <div class="pricelist-categories-stack" id="pricelistCategoriesStack">

                <!-- 1. TABEL KATEGORI: BASE PRICE -->
                <div class="category-table-block" data-category-block="Base Price">
                    <div class="category-block-header">
                        <div class="category-block-title">
                            <i class="fas fa-hands"></i>
                            <h3>Base Price</h3>
                        </div>
                        <div class="category-header-actions">
                            <span class="category-item-count">5 Item</span>
                            <a href="#" class="btn-subcat-add" onclick="return false;">
                                <i class="fas fa-plus"></i> Sub-Kategori
                            </a>
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="admin-table pricelist-cat-table">
                                <thead>
                                    <tr>
                                        <th>Item Layanan</th>
                                        <th>Sub-Kategori</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Pedicure / Nails Kaki Polos</strong></td>
                                        <td>Polos / Base</td>
                                        <td>Rp40.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Manicure / Nails Tangan Polos</strong></td>
                                        <td>Polos / Base</td>
                                        <td>Rp50.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Manicure + Overlay</strong></td>
                                        <td>Overlay</td>
                                        <td>Rp55.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Press-On Nails Polos</strong></td>
                                        <td>Press-On</td>
                                        <td>Rp50.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Press-On Nails + Overlay</strong></td>
                                        <td>Press-On</td>
                                        <td>Rp55.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 2. TABEL KATEGORI: NAIL EXTENSION -->
                <div class="category-table-block" data-category-block="Nail Extension">
                    <div class="category-block-header">
                        <div class="category-block-title">
                            <i class="fas fa-arrows-alt-v"></i>
                            <h3>Nail Extension</h3>
                        </div>
                        <div class="category-header-actions">
                            <span class="category-item-count">4 Item</span>
                            <a href="#" class="btn-subcat-add" onclick="return false;">
                                <i class="fas fa-plus"></i> Sub-Kategori
                            </a>
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="admin-table pricelist-cat-table">
                                <thead>
                                    <tr>
                                        <th>Item Layanan</th>
                                        <th>Sub-Kategori</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Short</strong></td>
                                        <td>Ukuran Extension</td>
                                        <td>+Rp20.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Medium</strong></td>
                                        <td>Ukuran Extension</td>
                                        <td>+Rp25.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Long</strong></td>
                                        <td>Ukuran Extension</td>
                                        <td>+Rp30.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Extra Long</strong></td>
                                        <td>Ukuran Extension</td>
                                        <td>+Rp35.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 3. TABEL KATEGORI: BASIC DESIGN -->
                <div class="category-table-block" data-category-block="Basic Design">
                    <div class="category-block-header">
                        <div class="category-block-title">
                            <i class="fas fa-paint-brush"></i>
                            <h3>Basic Design</h3>
                        </div>
                        <div class="category-header-actions">
                            <span class="category-item-count">6 Item</span>
                            <a href="#" class="btn-subcat-add" onclick="return false;">
                                <i class="fas fa-plus"></i> Sub-Kategori
                            </a>
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="admin-table pricelist-cat-table">
                                <thead>
                                    <tr>
                                        <th>Item Layanan</th>
                                        <th>Sub-Kategori</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Glitter / Sticker</strong></td>
                                        <td>Aksen Ringan</td>
                                        <td>+Rp5.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Mix 2 Colors</strong></td>
                                        <td>Kombinasi Warna</td>
                                        <td>+Rp5.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Mix 3 Colors or More</strong></td>
                                        <td>Kombinasi Warna</td>
                                        <td>+Rp10.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Chrome / Pearl / Cat Eye</strong></td>
                                        <td>Efek Gel</td>
                                        <td>+Rp10.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>French Tip / Ombre</strong></td>
                                        <td>Gaya Kuku</td>
                                        <td>+Rp10.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Aura Nails / Marble</strong></td>
                                        <td>Efek Gel</td>
                                        <td>+Rp10.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 4. TABEL KATEGORI: ART & DECORATION -->
                <div class="category-table-block" data-category-block="Art & Decoration">
                    <div class="category-block-header">
                        <div class="category-block-title">
                            <i class="fas fa-gem"></i>
                            <h3>Art & Decoration</h3>
                        </div>
                        <div class="category-header-actions">
                            <span class="category-item-count">8 Item</span>
                            <a href="#" class="btn-subcat-add" onclick="return false;">
                                <i class="fas fa-plus"></i> Sub-Kategori
                            </a>
                        </div>
                    </div>

                    <div class="table-card">
                        <div class="table-responsive">
                            <table class="admin-table pricelist-cat-table">
                                <thead>
                                    <tr>
                                        <th>Item Layanan</th>
                                        <th>Sub-Kategori</th>
                                        <th>Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Simple Drawing</strong></td>
                                        <td>Hand Drawing</td>
                                        <td>+Rp10.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Medium Drawing</strong></td>
                                        <td>Hand Drawing</td>
                                        <td>+Rp15.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Detailed Drawing</strong></td>
                                        <td>Hand Drawing</td>
                                        <td>+Rp20.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Rhinestone / Pearl / Beads</strong></td>
                                        <td>Aksesori Kecil</td>
                                        <td>+Rp5.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Small Charm</strong></td>
                                        <td>Charm</td>
                                        <td>+Rp5.000–10.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Large Charm</strong></td>
                                        <td>Charm</td>
                                        <td>+Rp10.000–15.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>3D Gel Simple / Medium</strong></td>
                                        <td>3D Gel</td>
                                        <td>+Rp10K – 15K</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>3D Gel Detailed</strong></td>
                                        <td>3D Gel</td>
                                        <td>+Rp20.000–30.000</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button type="button" class="action-btn confirm" title="Edit (Demo)"><i
                                                        class="fas fa-pen"></i></button>
                                                <button type="button" class="action-btn delete" title="Hapus (Demo)"><i
                                                        class="fas fa-trash-alt"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <p id="pricelistEmptyState" class="empty-booking-msg" style="display: none;">
                Tidak ada layanan yang cocok dengan kategori atau kata kunci pencarian.
            </p>
        </section>

    </div>

    <script>
        (function() {
            const pills = document.querySelectorAll('#pricelistCategoryPills .filter-pill');
            const searchInput = document.getElementById('pricelistSearchInput');
            const blocks = document.querySelectorAll('#pricelistCategoriesStack .category-table-block');
            const emptyState = document.getElementById('pricelistEmptyState');

            if (!blocks.length) return;

            let activeCategory = 'all';

            function applyFilterAndSearch() {
                const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let anyBlockVisible = false;

                blocks.forEach(block => {
                    const blockCat = block.getAttribute('data-category-block') || '';
                    const categoryMatches = activeCategory === 'all' || blockCat === activeCategory;

                    if (!categoryMatches) {
                        block.style.display = 'none';
                        return;
                    }

                    const rows = block.querySelectorAll('tbody tr');
                    let matchingRowsInBlock = 0;

                    rows.forEach(row => {
                        const rowText = row.textContent.toLowerCase();
                        const matchesSearch = !keyword || rowText.includes(keyword);
                        row.style.display = matchesSearch ? '' : 'none';
                        if (matchesSearch) matchingRowsInBlock++;
                    });

                    const countBadge = block.querySelector('.category-item-count');
                    if (countBadge) {
                        countBadge.textContent = `${matchingRowsInBlock} Item`;
                    }

                    if (matchingRowsInBlock > 0) {
                        block.style.display = '';
                        anyBlockVisible = true;
                    } else {
                        block.style.display = 'none';
                    }
                });

                if (emptyState) {
                    emptyState.style.display = anyBlockVisible ? 'none' : 'block';
                }
            }

            pills.forEach(pill => {
                pill.addEventListener('click', function() {
                    pills.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    activeCategory = this.getAttribute('data-category') || 'all';
                    applyFilterAndSearch();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilterAndSearch);
            }
        })();
    </script>
@endsection
