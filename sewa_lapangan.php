<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportArena - Sewa Lapangan Mudah & Cepat</title>
    
    <style>
        /* Reset & Base Styles */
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

        /* 1. HERO SECTION & 4. MEDIA VISUAL (CSS Background) */
        .hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), 
                              url('https://images.unsplash.com/photo-1544698310-74ea9d1c8258?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 80vh;
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
        }
        .hero-content {
            max-width: 800px;
            color: #ffffff;
        }
        /* 1. HEADLINE */
        .hero-content h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }
        /* 2. SUBHEADLINE */
        .hero-content p {
            font-size: 1.2rem;
            color: #e5e7eb;
            margin-bottom: 30px;
        }
        /* 6. CALL TO ACTION (CTA) */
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

        /* 3. ITEM PRODUK (Grid Layout) */
        .section-container {
            max-w: 1100px;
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
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .product-info {
            padding: 24px;
        }
        .product-info h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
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
        
        /* Input & Button Styles di Produk */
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
        .btn-booking:hover {
            background-color: #1d4ed8;
        }

        /* 5. TESTIMONI */
        .bg-alt {
            background-color: #f3f4f6;
        }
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

        /* 7. FOOTER */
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
        .footer-col a:hover {
            color: white;
        }
        .copyright {
            text-align: center;
            padding-top: 30px;
            font-size: 0.85rem;
            color: #4b5563;
        }
    </style>
</head>
<body>

    <header class="hero">
        <div class="hero-content">
            <h1>Booking Lapangan Olahraga Pilihanmu Tanpa Ribet!</h1>
            <p>Temukan lapangan futsal, badminton, dan basket terbaik di sekitarmu dengan fasilitas premium dan harga terjangkau.</p>
            <a href="#produk" class="btn-cta">Pesan Lapangan Sekarang</a>
        </div>
    </header>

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
                            <button class="btn-booking" onclick="pesanLapangan('Lapangan Futsal Vinyl', 150000, 'durasi-futsal')">Sewa</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="product-card">
                <img src="https://tshirtbar.id/wp-content/uploads/2020/09/Sukamuljo_and_Gideon_at_the_2018_Asian_Games_mens_team_semi-final-700x434.jpg" alt="Lapangan Badminton" class="product-img">
                <div class="product-info">
                    <h3>Lapangan Badminton </h3>
                    <p>Tersedia 4 lapangan karpet Yonex asli dengan pencahayaan maksimal dan tidak silau.</p>
                    <div class="product-meta">
                        <span class="price">Rp 50.000/Jam</span>
                        <div>
                            <input type="number" class="duration-input" value="1" min="1" id="durasi-badminton">
                            <button class="btn-booking" onclick="pesanLapangan('Lapangan Badminton Karpet', 60000, 'durasi-badminton')">Sewa</button>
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
                            <button class="btn-booking" onclick="pesanLapangan('Lapangan Basket Indoor', 200000, 'durasi-basket')">Sewa</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <p>Alamat: Jl. sukodono,graha asri sidoarjo</p>
                <p>WhatsApp: +62 861-6064-569</p>
                <p>Email: info@bitasa.com</p>
            </div>
            <div class="footer-col">
                <h4>Media Sosial</h4>
                <a href="#">Instagram</a>
                <a href="#">Whatsapp</a>
                <a href="#">TikTok</a>
            </div>
            <div class="footer-col">
                <h4>Jam Operasional</h4>
                <p>Setiap Hari: 06.00 - 00.00 WIB</p>
            </div>
        </div>
        <div class="copyright">
            <p>Copyright &copy; 2026 GetSkill</p>
        </div>
    </footer>

    <script>
        function pesanLapangan(namaLapangan, hargaPerJam, inputId) {
            // Ambil jumlah jam dari input box masing-masing lapangan
            const durasi = document.getElementById(inputId).value;
            
            // Validasi input minimal 1 jam
            if (durasi < 1) {
                alert("Durasi penyewaan minimal 1 jam!");
                return;
            }

            // Hitung total harga menggunakan JavaScript matematika dasar
            const totalHarga = hargaPerJam * durasi;
            
            // Format angka total harga ke format Rupiah Indonesia rupiah biasa
            const totalFormatted = new Intl.NumberFormat('id-ID').format(totalHarga);

            // Membuat teks pesan untuk dikirim ke WhatsApp
            const nomorWA = "+628616064569"; // Ganti dengan nomor WA aslimu
            const textPesan = `Halo Admin, saya ingin menyewa lapangan berikut:%0A%0A` +
                              `- Lapangan: ${namaLapangan}%0A` +
                              `- Durasi: ${durasi} Jam%0A` +
                              `- Total Biaya: Rp ${totalFormatted}%0A%0A` +
                              `Mohon info ketersediaan jadwalnya ya. Terima kasih!`;

            // Redirect ke Link WhatsApp
            window.open(`https://wa.me/${nomorWA}?text=${textPesan}`, '_blank');
        }
    </script>
</body>
</html>