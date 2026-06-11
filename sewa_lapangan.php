<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportArena - Sewa Lapangan Mudah & Cepat</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f9fafb;
            color: #1f2937;
            line-height: 1.6;
        }
 
        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background-color: rgba(17, 24, 39, 0.92);
            backdrop-filter: blur(8px);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .navbar-logo {
            color: #22c55e;
            font-size: 1.4rem;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -0.5px;
        }
        .navbar-logo span {
            color: white;
        }
        .navbar-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .btn-nav {
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-nav-login {
            background: transparent;
            color: #e5e7eb;
            border: 1.5px solid rgba(255,255,255,0.3);
        }
        .btn-nav-login:hover {
            border-color: white;
            color: white;
        }
        .btn-nav-register {
            background: #22c55e;
            color: white;
        }
        .btn-nav-register:hover {
            background: #16a34a;
        }
 
        /* User info when logged in */
        .user-info {
            display: none;
            align-items: center;
            gap: 12px;
            color: white;
        }
        .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #22c55e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: white;
        }
        .user-name {
            font-size: 0.9rem;
            color: #e5e7eb;
        }
        .btn-logout {
            background: transparent;
            color: #9ca3af;
            border: 1px solid rgba(255,255,255,0.15);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.82rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-logout:hover {
            color: #f87171;
            border-color: #f87171;
        }
 
        /* ===== MODAL OVERLAY ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 200;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-box {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            padding: 36px 32px;
            position: relative;
            animation: modalIn 0.25s ease;
        }
        @keyframes modalIn {
            from { opacity: 0; transform: translateY(-16px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-close {
            position: absolute;
            top: 16px;
            right: 20px;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #9ca3af;
            line-height: 1;
        }
        .modal-close:hover { color: #1f2937; }
 
        .modal-logo {
            text-align: center;
            margin-bottom: 6px;
        }
        .modal-logo span {
            font-size: 1.6rem;
            font-weight: 800;
            color: #22c55e;
        }
        .modal-logo span b {
            color: #111827;
        }
        .modal-title {
            text-align: center;
            font-size: 1.3rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }
        .modal-subtitle {
            text-align: center;
            font-size: 0.88rem;
            color: #6b7280;
            margin-bottom: 28px;
        }
 
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #1f2937;
            transition: border 0.2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
        }
        .form-group input.error {
            border-color: #ef4444;
        }
        .form-error {
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 4px;
            display: none;
        }
 
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #22c55e;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: #16a34a; }
        .btn-submit:disabled {
            background: #86efac;
            cursor: not-allowed;
        }
 
        .modal-switch {
            text-align: center;
            margin-top: 20px;
            font-size: 0.88rem;
            color: #6b7280;
        }
        .modal-switch a {
            color: #16a34a;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .modal-switch a:hover { text-decoration: underline; }
 
        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 16px;
            display: none;
        }
        .alert-danger {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 16px;
            display: none;
        }
 
        /* ===== HERO ===== */
        .hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), 
                              url('https://images.unsplash.com/photo-1544698310-74ea9d1c8258?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
            padding-top: 64px;
        }
        .hero-content {
            max-width: 800px;
            color: #ffffff;
        }
        .hero-content h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }
        .hero-content p {
            font-size: 1.2rem;
            color: #e5e7eb;
            margin-bottom: 30px;
        }
        .btn-cta {
            display: inline-block;
            background-color: #22c55e;
            color: white;
            font-weight: bold;
            padding: 12px 32px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .btn-cta:hover {
            background-color: #16a34a;
            transform: translateY(-2px);
        }
 
        /* ===== PRODUK ===== */
        .section-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        .section-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 10px;
            color: #111827;
        }
        .section-subtitle {
            text-align: center;
            color: #4b5563;
            margin-bottom: 40px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #f3f4f6;
            transition: transform 0.3s ease;
        }
        .product-card:hover { transform: translateY(-5px); }
        .product-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .product-info {
            padding: 24px;
        }
        .product-info h3 { font-size: 1.3rem; margin-bottom: 10px; }
        .product-info p {
            color: #6b7280;
            font-size: 0.95rem;
            margin-bottom: 20px;
            height: 65px;
            overflow: hidden;
        }
        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .price {
            color: #16a34a;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .duration-input {
            width: 60px;
            padding: 5px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            text-align: center;
            margin-right: 8px;
        }
        .btn-booking {
            background-color: #2563eb;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background 0.2s;
            border: none;
            cursor: pointer;
        }
        .btn-booking:hover { background-color: #1d4ed8; }
 
        /* ===== TESTIMONI ===== */
        .bg-alt { background-color: #f3f4f6; }
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        .testimonial-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .testimonial-text {
            font-style: italic;
            color: #4b5563;
            margin-bottom: 15px;
        }
        .testimonial-author {
            font-weight: bold;
            color: #111827;
            font-size: 0.9rem;
        }
 
        /* ===== FOOTER ===== */
        footer {
            background-color: #111827;
            color: #9ca3af;
            padding: 60px 20px 20px 20px;
        }
        .footer-grid {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            border-bottom: 1px solid #1f2937;
            padding-bottom: 40px;
        }
        .footer-col h4 {
            color: white;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        .footer-col p, .footer-col a {
            font-size: 0.9rem;
            margin-bottom: 10px;
            display: block;
            color: #9ca3af;
            text-decoration: none;
        }
        .footer-col a:hover { color: white; }
        .copyright {
            text-align: center;
            padding-top: 30px;
            font-size: 0.85rem;
            color: #4b5563;
        }
 
        @media (max-width: 600px) {
            .navbar { padding: 0 16px; }
            .navbar-logo { font-size: 1.1rem; }
            .hero-content h1 { font-size: 2rem; }
            .modal-box { padding: 28px 20px; }
        }
    </style>
</head>
<body>
 
    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <a href="#" class="navbar-logo">Sport<span>Arena</span></a>
 
        <!-- Tombol Login/Daftar (tampil saat belum login) -->
        <div class="navbar-actions" id="auth-buttons">
            <button class="btn-nav btn-nav-login" onclick="bukaModal('login')">Masuk</button>
            <button class="btn-nav btn-nav-register" onclick="bukaModal('register')">Daftar</button>
        </div>
 
        <!-- Info user (tampil setelah login) -->
        <div class="user-info" id="user-info">
            <div class="user-avatar" id="user-avatar">A</div>
            <span class="user-name" id="user-display-name">User</span>
            <button class="btn-logout" onclick="logout()">Keluar</button>
        </div>
    </nav>
 
    <!-- ===== MODAL LOGIN ===== -->
    <div class="modal-overlay" id="modal-login">
        <div class="modal-box">
            <button class="modal-close" onclick="tutupModal('login')">&times;</button>
            <div class="modal-logo"><span>Sport<b>Arena</b></span></div>
            <h2 class="modal-title">Selamat Datang Kembali!</h2>
            <p class="modal-subtitle">Masuk untuk melanjutkan booking lapangan</p>
 
            <div class="alert-danger" id="login-error"></div>
            <div class="alert-success" id="login-success"></div>
 
            <div class="form-group">
                <label for="login-email">Email</label>
                <input type="email" id="login-email" placeholder="nama@email.com">
                <p class="form-error" id="err-login-email">Email tidak valid.</p>
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password" id="login-password" placeholder="Masukkan password">
                <p class="form-error" id="err-login-password">Password wajib diisi.</p>
            </div>
 
            <button class="btn-submit" onclick="prosesLogin()">Masuk</button>
 
            <div class="modal-switch">
                Belum punya akun? <a onclick="gantiModal('login','register')">Daftar sekarang</a>
            </div>
        </div>
    </div>
 
    <!-- ===== MODAL DAFTAR ===== -->
    <div class="modal-overlay" id="modal-register">
        <div class="modal-box">
            <button class="modal-close" onclick="tutupModal('register')">&times;</button>
            <div class="modal-logo"><span>Sport<b>Arena</b></span></div>
            <h2 class="modal-title">Buat Akun Baru</h2>
            <p class="modal-subtitle">Daftar gratis dan mulai booking lapangan impianmu</p>
 
            <div class="alert-danger" id="register-error"></div>
            <div class="alert-success" id="register-success"></div>
 
            <div class="form-group">
                <label for="reg-name">Nama Lengkap</label>
                <input type="text" id="reg-name" placeholder="Nama kamu">
                <p class="form-error" id="err-reg-name">Nama wajib diisi.</p>
            </div>
            <div class="form-group">
                <label for="reg-email">Email</label>
                <input type="email" id="reg-email" placeholder="nama@email.com">
                <p class="form-error" id="err-reg-email">Masukkan email yang valid.</p>
            </div>
            <div class="form-group">
                <label for="reg-phone">No. WhatsApp</label>
                <input type="tel" id="reg-phone" placeholder="08xxxxxxxxxx">
                <p class="form-error" id="err-reg-phone">Nomor WA wajib diisi.</p>
            </div>
            <div class="form-group">
                <label for="reg-password">Password</label>
                <input type="password" id="reg-password" placeholder="Min. 6 karakter">
                <p class="form-error" id="err-reg-password">Password minimal 6 karakter.</p>
            </div>
            <div class="form-group">
                <label for="reg-confirm">Konfirmasi Password</label>
                <input type="password" id="reg-confirm" placeholder="Ulangi password">
                <p class="form-error" id="err-reg-confirm">Password tidak cocok.</p>
            </div>
 
            <button class="btn-submit" onclick="prosesDaftar()">Buat Akun</button>
 
            <div class="modal-switch">
                Sudah punya akun? <a onclick="gantiModal('register','login')">Masuk di sini</a>
            </div>
        </div>
    </div>
 
    <!-- ===== HERO ===== -->
    <header class="hero">
        <div class="hero-content">
            <h1>Booking Lapangan Olahraga Pilihanmu Tanpa Ribet!</h1>
            <p>Temukan lapangan futsal, badminton, dan basket terbaik di sekitarmu dengan fasilitas premium dan harga terjangkau.</p>
            <a href="#produk" class="btn-cta">Pesan Lapangan Sekarang</a>
        </div>
    </header>
 
    <!-- ===== PRODUK ===== -->
    <section id="produk" class="section-container">
        <h2 class="section-title">Pilihan Lapangan Terbaik</h2>
        <p class="section-subtitle">Tentukan durasi bermain Anda untuk menghitung total biaya sewa secara instan</p>
 
        <div class="product-grid">
            <div class="product-card">
                <img src="https://cdn-dam.kompas.id/images/2026/02/05/cc6e567555006d46d6a54f315b5ac285-FAK_8833.jpg" alt="Lapangan Futsal" class="product-img">
                <div class="product-info">
                    <h3>Lapangan Futsal</h3>
                    <p>Merapat dengan standar turnamen, empuk, dan tidak licin. Cocok untuk main malam bersama tim.</p>
                    <div class="product-meta">
                        <span class="price">Rp 100.000/Jam</span>
                        <div>
                            <input type="number" class="duration-input" value="1" min="1" id="durasi-futsal">   
                            <button class="btn-booking" onclick="pesanLapangan('Lapangan Futsal Vinyl', 100000, 'durasi-futsal')">Sewa</button>
                        </div>
                    </div>
                </div>
            </div>
 
            <div class="product-card">
                <img src="https://tshirtbar.id/wp-content/uploads/2020/09/Sukamuljo_and_Gideon_at_the_2018_Asian_Games_mens_team_semi-final-700x434.jpg" alt="Lapangan Badminton" class="product-img">
                <div class="product-info">
                    <h3>Lapangan Badminton</h3>
                    <p>Tersedia 4 lapangan karpet Yonex asli dengan pencahayaan maksimal dan tidak silau.</p>
                    <div class="product-meta">
                        <span class="price">Rp 50.000/Jam</span>
                        <div>
                            <input type="number" class="duration-input" value="1" min="1" id="durasi-badminton">
                            <button class="btn-booking" onclick="pesanLapangan('Lapangan Badminton Karpet', 50000, 'durasi-badminton')">Sewa</button>
                        </div>
                    </div>
                </div>
            </div>
 
            <div class="product-card">
                <img src="https://img.antarafoto.com/cache/1200x800/2023/08/04/timnas-basket-indonesia-menang-atas-timnas-uae-17kg0-dom.jpg" alt="Lapangan Basket" class="product-img">
                <div class="product-info">
                    <h3>Lapangan Basket Indoor</h3>
                    <p>Lapangan kayu (wooden floor) standar regulasi dengan ring profesional yang kokoh.</p>
                    <div class="product-meta">
                        <span class="price">Rp 100.000/Jam</span>
                        <div>
                            <input type="number" class="duration-input" value="1" min="1" id="durasi-basket">
                            <button class="btn-booking" onclick="pesanLapangan('Lapangan Basket Indoor', 100000, 'durasi-basket')">Sewa</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
 
    <!-- ===== TESTIMONI ===== -->
    <section class="bg-alt">
        <div class="section-container">
            <h2 class="section-title">Apa Kata Mereka?</h2>
            <p class="section-subtitle">Ulasan jujur dari pelanggan setia kami</p>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">"Lapangannya bagus banget, karpet badmintonnya bersih dan penerangannya pas. Proses booking lewat website juga cepat!"</p>
                    <p class="testimonial-author">- Budi, Komunitas Badminton</p>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"Paling suka main futsal di sini karena parkirannya luas dan kamar mandinya bersih. Pelayanannya ramah!"</p>
                    <p class="testimonial-author">- Andi, Futsal Player</p>
                </div>
            </div>
        </div>
    </section>
 
    <!-- ===== FOOTER ===== -->
    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <p>Alamat: Jl. Sukodono, Graha Asri Sidoarjo</p>
                <p>WhatsApp: +62 861-6064-569</p>
                <p>Email: info@bitasa.com</p>
            </div>
            <div class="footer-col">
                <h4>Media Sosial</h4>
                <a href="#">Instagram</a>
                <a href="#">WhatsApp</a>
                <a href="#">TikTok</a>
            </div>
            <div class="footer-col">
                <h4>Jam Operasional</h4>
                <p>Setiap Hari: 06.00 - 00.00 WIB</p>
            </div>
        </div>
        <div class="copyright">
            <p>Copyright &copy; 2026 SportArena</p>
        </div>
    </footer>
 
    <script>
        /* ===== javascript ====== */

        /* ===== MODAL LOGIC ===== */
        function bukaModal(tipe) {
            document.getElementById('modal-' + tipe).classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function tutupModal(tipe) {
            document.getElementById('modal-' + tipe).classList.remove('active');
            document.body.style.overflow = '';
            resetForm(tipe);
        }
        function gantiModal(dari, ke) {
            tutupModal(dari);
            setTimeout(() => bukaModal(ke), 150);
        }
 
        // Tutup modal klik di luar
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    const id = this.id.replace('modal-', '');
                    tutupModal(id);
                }
            });
        });
 
        function resetForm(tipe) {
            if (tipe === 'login') {
                document.getElementById('login-email').value = '';
                document.getElementById('login-password').value = '';
                sembunyikanError(['login-email','login-password']);
                sembunyikanAlert('login-error');
                sembunyikanAlert('login-success');
            } else {
                ['reg-name','reg-email','reg-phone','reg-password','reg-confirm'].forEach(id => {
                    document.getElementById(id).value = '';
                });
                sembunyikanError(['reg-name','reg-email','reg-phone','reg-password','reg-confirm']);
                sembunyikanAlert('register-error');
                sembunyikanAlert('register-success');
            }
        }
 
        function sembunyikanError(ids) {
            ids.forEach(id => {
                const input = document.getElementById(id);
                const err   = document.getElementById('err-' + id);
                if (input) input.classList.remove('error');
                if (err)   err.style.display = 'none';
            });
        }
        function tampilkanAlert(id, pesan) {
            const el = document.getElementById(id);
            el.textContent = pesan;
            el.style.display = 'block';
        }
        function sembunyikanAlert(id) {
            const el = document.getElementById(id);
            el.style.display = 'none';
        }
 
        /* ===== SIMPLE IN-MEMORY AUTH ===== */
        // Simpan akun terdaftar di memory (bisa diganti localStorage/backend)
        let akunTerdaftar = [];
        let userAktif = null;
 
        function prosesLogin() {
            const email    = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;
            let valid = true;
 
            sembunyikanError(['login-email','login-password']);
            sembunyikanAlert('login-error');
 
            if (!email || !/\S+@\S+\.\S+/.test(email)) {
                document.getElementById('login-email').classList.add('error');
                document.getElementById('err-login-email').style.display = 'block';
                valid = false;
            }
            if (!password) {
                document.getElementById('login-password').classList.add('error');
                document.getElementById('err-login-password').style.display = 'block';
                valid = false;
            }
            if (!valid) return;
 
            const akun = akunTerdaftar.find(a => a.email === email && a.password === password);
            if (!akun) {
                tampilkanAlert('login-error', 'Email atau password salah. Silakan coba lagi.');
                return;
            }
 
            userAktif = akun;
            tampilkanAlert('login-success', 'Login berhasil! Selamat datang, ' + akun.nama + ' 👋');
            setTimeout(() => {
                tutupModal('login');
                updateNavbar();
            }, 1200);
        }
 
        function prosesDaftar() {
            const nama     = document.getElementById('reg-name').value.trim();
            const email    = document.getElementById('reg-email').value.trim();
            const phone    = document.getElementById('reg-phone').value.trim();
            const password = document.getElementById('reg-password').value;
            const confirm  = document.getElementById('reg-confirm').value;
            let valid = true;
 
            sembunyikanError(['reg-name','reg-email','reg-phone','reg-password','reg-confirm']);
            sembunyikanAlert('register-error');
 
            if (!nama) {
                document.getElementById('reg-name').classList.add('error');
                document.getElementById('err-reg-name').style.display = 'block';
                valid = false;
            }
            if (!email || !/\S+@\S+\.\S+/.test(email)) {
                document.getElementById('reg-email').classList.add('error');
                document.getElementById('err-reg-email').style.display = 'block';
                valid = false;
            }
            if (!phone) {
                document.getElementById('reg-phone').classList.add('error');
                document.getElementById('err-reg-phone').style.display = 'block';
                valid = false;
            }
            if (!password || password.length < 6) {
                document.getElementById('reg-password').classList.add('error');
                document.getElementById('err-reg-password').style.display = 'block';
                valid = false;
            }
            if (password !== confirm) {
                document.getElementById('reg-confirm').classList.add('error');
                document.getElementById('err-reg-confirm').style.display = 'block';
                valid = false;
            }
            if (!valid) return;
 
            if (akunTerdaftar.find(a => a.email === email)) {
                tampilkanAlert('register-error', 'Email ini sudah terdaftar. Silakan login.');
                return;
            }
 
            akunTerdaftar.push({ nama, email, phone, password });
            tampilkanAlert('register-success', 'Akun berhasil dibuat! Silakan login sekarang.');
            setTimeout(() => gantiModal('register', 'login'), 1500);
        }
 
        function logout() {
            userAktif = null;
            updateNavbar();
        }
 
        function updateNavbar() {
            const authBtns = document.getElementById('auth-buttons');
            const userInfo = document.getElementById('user-info');
            if (userAktif) {
                authBtns.style.display = 'none';
                userInfo.style.display = 'flex';
                document.getElementById('user-display-name').textContent = userAktif.nama;
                document.getElementById('user-avatar').textContent = userAktif.nama.charAt(0).toUpperCase();
            } else {
                authBtns.style.display = 'flex';
                userInfo.style.display = 'none';
            }
        }
 
        /* ===== BOOKING ===== */
        function pesanLapangan(namaLapangan, hargaPerJam, inputId) {
            if (!userAktif) {
                bukaModal('login');
                return;
            }
            const durasi = document.getElementById(inputId).value;
            if (durasi < 1) {
                alert("Durasi penyewaan minimal 1 jam!");
                return;
            }
            const totalHarga = hargaPerJam * durasi;
            const totalFormatted = new Intl.NumberFormat('id-ID').format(totalHarga);
            const nomorWA = "+628616064569";
            const textPesan = `Halo Admin, saya ingin menyewa lapangan berikut:%0A%0A` +
                              `- Nama: ${userAktif.nama}%0A` +
                              `- Lapangan: ${namaLapangan}%0A` +
                              `- Durasi: ${durasi} Jam%0A` +
                              `- Total Biaya: Rp ${totalFormatted}%0A%0A` +
                              `Mohon info ketersediaan jadwalnya ya. Terima kasih!`;
            window.open(`https://wa.me/${nomorWA}?text=${textPesan}`, '_blank');
        }
 
        /* ===== ESCAPE KEY ===== */
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ['login','register'].forEach(t => tutupModal(t));
            }
        });
    </script>
</body>
</html>
 