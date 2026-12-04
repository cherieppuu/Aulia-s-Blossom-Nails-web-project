<header class="admin-header">
    <div class="admin-logo">
        <i class="fas fa-spa"></i>
        <div class="admin-brand-text">
            <span>Aulia's Blossom Nails</span>
            <small>Admin Panel</small>
        </div>
    </div>

    <!-- Tombol Burger (Muncul di HP / Tablet) -->
    <button type="button" class="admin-burger" id="adminBurgerBtn" aria-label="Buka Menu Admin" aria-expanded="false">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Menu Navigasi + Tombol Web Client -->
    <div class="admin-menu-wrapper" id="adminMenuWrapper">
        <nav class="admin-nav" aria-label="Navigasi Utama Admin">
            <ul class="admin-nav-links">
                <li>
                    <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard*') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i> <span>Ringkasan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/booking" class="{{ request()->is('admin/booking*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i> <span>Booking</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/pengelolaan" class="{{ request()->is('admin/pengelolaan*') ? 'active' : '' }}">
                        <i class="fas fa-sliders-h"></i> <span>Kelola Layanan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/galeri"
                        class="{{ request()->is('admin/galeri*', 'admin/galleri*') ? 'active' : '' }}">
                        <i class="fas fa-images"></i> <span>Kelola Galeri</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/profil"
                        class="{{ request()->is('admin/profil*', 'admin/profile*') ? 'active' : '' }}">
                        <i class="fas fa-store"></i> <span>Kelola Profil</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="admin-actions">
            <a href="/" class="btn-client-view" target="_blank" rel="noopener noreferrer">
                <i class="fas fa-external-link-alt"></i> <span>Web Client</span>
            </a>
        </div>
    </div>
</header>

<script>
    (function() {
        const burgerBtn = document.getElementById('adminBurgerBtn');
        const menuWrapper = document.getElementById('adminMenuWrapper');

        if (!burgerBtn || !menuWrapper) return;

        function setMenuState(isOpen) {
            menuWrapper.classList.toggle('show', isOpen);
            burgerBtn.setAttribute('aria-expanded', String(isOpen));
            burgerBtn.innerHTML = isOpen ?
                '<i class="fas fa-times"></i>' :
                '<i class="fas fa-bars"></i>';
        }

        burgerBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            const isOpen = !menuWrapper.classList.contains('show');
            setMenuState(isOpen);
        });

        // Tutup menu otomatis saat salah satu link diklik di layar kecil
        menuWrapper.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 1024) {
                    setMenuState(false);
                }
            });
        });

        // Tutup menu saat klik di luar navbar pada layar kecil
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 1024 && menuWrapper.classList.contains('show')) {
                if (!e.target.closest('.admin-header')) {
                    setMenuState(false);
                }
            }
        });

        // Reset state dropdown saat resize ke desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                menuWrapper.classList.remove('show');
                burgerBtn.setAttribute('aria-expanded', 'false');
                burgerBtn.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });
    })();
</script>
