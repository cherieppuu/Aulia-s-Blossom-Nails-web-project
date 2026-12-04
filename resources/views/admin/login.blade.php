<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aulia's Blossom Nails - Login Admin</title>
    <!-- Menggunakan file CSS utama yang sama -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Font Awesome untuk Ikon Media Sosial & Navigasi -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>


<body class="admin-body">

    <!-- Konten Utama Login Admin -->
    <main class="admin-login-container">
        <div class="admin-login-card">
            <div class="admin-login-header">

                <span class="badge">Aulia's Blossom Nails</span>
                <h1>Login Admin</h1>
                <p>Halaman masuk khusus pemilik untuk mengelola data usaha</p>
            </div>

            <!-- Form Login (Demo UI Statis -> mengarah ke /admin) -->
            <form action="/admin" method="GET" class="admin-login-form">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username atau Email</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username admin..."
                        required>
                </div>

                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Kata Sandi</label>
                    <div class="password-input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi..."
                            required>
                        <button type="button" class="toggle-password" id="togglePasswordBtn"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="login-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <span class="demo-note">Demo UI</span>
                </div>

                <button type="submit" class="btn admin-login-btn">

                    <i class="fas fa-sign-in-alt"></i> <a href="/admin/dashboard"
                        style="text-decoration:none; color:inherit;">
                        Masuk ke Dashboard</a>
                </button>
            </form>

            <div class="admin-login-footer">
                <a href="/"><i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama</a>
            </div>
        </div>
    </main>

    <script>
        (function() {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');

            if (!toggleBtn || !passwordInput) return;

            toggleBtn.addEventListener('click', function() {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleBtn.innerHTML = isPassword ?
                    '<i class="fas fa-eye-slash"></i>' :
                    '<i class="fas fa-eye"></i>';
            });
        })();
    </script>

</body>

</html>
