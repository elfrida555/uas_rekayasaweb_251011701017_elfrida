
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AsetKampus - Sistem Informasi Inventaris Kampus</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F8F1DF;
            color: #493B2A;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            width: 100%;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #FFFDF7;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 15px rgba(73, 59, 42, 0.06);
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            color: #493B2A;
        }

        .logo span {
            color: #B89562;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            font-size: 13px;
            font-weight: 500;
            color: #78664E;
            transition: .3s;
        }

        .nav-menu a:hover {
            color: #B89562;
        }

        .nav-login {
            background: #B89562;
            color: white !important;
            padding: 10px 22px;
            border-radius: 8px;
        }

        .hero {
            padding: 85px 8%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 55px;
        }

        .hero-label {
            display: inline-block;
            background: #EFE2C7;
            color: #947347;
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 45px;
            line-height: 1.3;
            margin-bottom: 20px;
            color: #493B2A;
        }

        .hero h1 span {
            color: #B89562;
        }

        .hero p {
            color: #78664E;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 30px;
            max-width: 520px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-block;
            background: #B89562;
            color: white;
            padding: 13px 25px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-primary:hover {
            background: #967448;
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: inline-block;
            border: 1px solid #B89562;
            color: #947347;
            padding: 13px 25px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-secondary:hover {
            background: #EFE2C7;
        }

        .hero-image {
            width: 100%;
            height: 390px;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(73, 59, 42, 0.13);
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .section {
            padding: 75px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-title span {
            color: #B89562;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-title h2 {
            font-size: 30px;
            margin-top: 10px;
            color: #493B2A;
        }

        .section-title p {
            font-size: 13px;
            color: #78664E;
            margin-top: 10px;
            line-height: 1.8;
        }

        .about {
            background: #FFFDF7;
        }

        .about-content {
            max-width: 900px;
            margin: auto;
            text-align: center;
        }

        .about-content p {
            font-size: 14px;
            line-height: 2;
            color: #78664E;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .service-card {
            background: #FFFDF7;
            padding: 30px 25px;
            border-radius: 15px;
            border: 1px solid #EFE5D2;
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(73, 59, 42, 0.08);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            background: #EFE2C7;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .service-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .service-card p {
            color: #78664E;
            font-size: 12px;
            line-height: 1.9;
        }

        .advantages {
            background: #EFE2C7;
        }

        .advantages-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .advantage-item {
            text-align: center;
            padding: 20px;
        }

        .advantage-item h3 {
            font-size: 16px;
            margin: 12px 0;
        }

        .advantage-item p {
            color: #78664E;
            font-size: 12px;
            line-height: 1.8;
        }

        .advantage-item .service-icon {
            margin: auto;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            background: #FFFDF7;
            padding: 28px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #EFE5D2;
        }

        .step-number {
            width: 42px;
            height: 42px;
            background: #B89562;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin: 0 auto 17px;
        }

        .step-card h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .step-card p {
            color: #78664E;
            font-size: 12px;
            line-height: 1.8;
        }

        .login-section {
            background: #FFFDF7;
        }

        .login-grid {
            max-width: 750px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .login-card {
            background: #F8F1DF;
            border: 1px solid #E9D8B5;
            border-radius: 17px;
            padding: 35px 25px;
            text-align: center;
            transition: .3s;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(73, 59, 42, 0.08);
        }

        .login-card .service-icon {
            margin: 0 auto 18px;
        }

        .login-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .login-card p {
            font-size: 12px;
            color: #78664E;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .login-card a {
            display: inline-block;
            background: #B89562;
            color: white;
            padding: 11px 25px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .login-card a:hover {
            background: #967448;
        }

        .contact {
            text-align: center;
        }

        .contact-box {
            max-width: 750px;
            margin: auto;
            background: #FFFDF7;
            padding: 35px;
            border-radius: 16px;
            border: 1px solid #EFE5D2;
        }

        .contact-box h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .contact-box p {
            font-size: 13px;
            color: #78664E;
            line-height: 1.9;
        }

        footer {
            background: #493B2A;
            color: #F8F1DF;
            padding: 25px 8%;
            text-align: center;
            font-size: 12px;
        }

        footer span {
            color: #D9BC8D;
        }

        @media (max-width: 900px) {
            .navbar {
                padding: 16px 5%;
            }

            .nav-menu {
                gap: 15px;
            }

            .hero {
                padding: 60px 6%;
                gap: 30px;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero-image {
                height: 330px;
            }

            .section {
                padding: 60px 6%;
            }
        }

        @media (max-width: 650px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 13px;
            }

            .nav-menu a {
                font-size: 11px;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 50px 6%;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-image {
                height: 270px;
            }

            .services-grid,
            .advantages-grid,
            .steps-grid,
            .login-grid {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="#beranda" class="logo">Aset<span>Kampus.</span></a>

        <div class="nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Layanan</a>
            <a href="#kontak">Kontak</a>
            <a href="#login" class="nav-login">Login</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div>
            <span class="hero-label">SISTEM INFORMASI KAMPUS</span>

            <h1>
                Pengelolaan Aset Kampus Menjadi Lebih
                <span>Mudah dan Teratur</span>
            </h1>

            <p>
                AsetKampus merupakan sistem informasi untuk membantu pengelolaan
                inventaris dan peminjaman aset kampus secara lebih praktis,
                terstruktur, dan efisien.
            </p>

            <div class="hero-buttons">
                <a href="#login" class="btn-primary">Mulai Sekarang</a>
                <a href="#tentang" class="btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
        </div>

        <div class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=85"
                alt="Peralatan komputer dan perlengkapan kerja"
            >
        </div>
    </section>

    <!-- TENTANG -->
    <section class="section about" id="tentang">
        <div class="section-title">
            <span>Tentang Kami</span>
            <h2>Mengenal AsetKampus</h2>
        </div>

        <div class="about-content">
            <p>
                AsetKampus adalah sistem informasi berbasis web yang dirancang
                untuk mendukung pengelolaan inventaris dan peminjaman aset
                di lingkungan kampus. Sistem ini membantu admin dalam mencatat
                data aset, mengelola kategori dan lokasi, memantau peminjaman,
                serta mencatat kegiatan perawatan aset. Pengguna juga dapat
                melihat daftar aset dan mengajukan peminjaman melalui satu
                platform yang mudah digunakan.
            </p>
        </div>
    </section>

    <!-- LAYANAN -->
    <section class="section" id="layanan">
        <div class="section-title">
            <span>Layanan Sistem</span>
            <h2>Fitur Utama AsetKampus</h2>
            <p>Berbagai fasilitas untuk membantu pengelolaan aset kampus.</p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">💻</div>
                <h3>Inventaris Aset</h3>
                <p>
                    Mengelola informasi aset kampus, mulai dari kode aset,
                    nama, kategori, lokasi, kondisi, hingga status ketersediaan.
                </p>
            </div>

            <div class="service-card">
                <div class="service-icon">📋</div>
                <h3>Peminjaman Aset</h3>
                <p>
                    Memudahkan pengguna dalam mengajukan peminjaman aset
                    dan membantu admin melakukan persetujuan.
                </p>
            </div>

            <div class="service-card">
                <div class="service-icon">🔧</div>
                <h3>Perawatan Aset</h3>
                <p>
                    Mencatat riwayat perawatan serta perubahan kondisi
                    aset agar informasi tetap terpantau.
                </p>
            </div>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="section advantages">
        <div class="section-title">
            <span>Keunggulan</span>
            <h2>Mengapa Menggunakan AsetKampus?</h2>
        </div>

        <div class="advantages-grid">
            <div class="advantage-item">
                <div class="service-icon">⚡</div>
                <h3>Lebih Praktis</h3>
                <p>
                    Informasi aset dan peminjaman dapat dikelola
                    melalui satu sistem.
                </p>
            </div>

            <div class="advantage-item">
                <div class="service-icon">📁</div>
                <h3>Data Terstruktur</h3>
                <p>
                    Data inventaris tersimpan secara terorganisir
                    sehingga lebih mudah ditemukan.
                </p>
            </div>

            <div class="advantage-item">
                <div class="service-icon">🔍</div>
                <h3>Mudah Dipantau</h3>
                <p>
                    Status aset, peminjaman, dan perawatan
                    dapat dipantau dengan lebih mudah.
                </p>
            </div>
        </div>
    </section>

    <!-- CARA KERJA -->
    <section class="section">
        <div class="section-title">
            <span>Cara Penggunaan</span>
            <h2>Bagaimana AsetKampus Bekerja?</h2>
            <p>Langkah sederhana untuk menggunakan sistem.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Login ke Sistem</h3>
                <p>
                    Admin dan pengguna masuk menggunakan akun
                    sesuai dengan hak akses masing-masing.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Kelola dan Ajukan</h3>
                <p>
                    Admin mengelola data aset, sedangkan pengguna
                    dapat melihat aset dan mengajukan peminjaman.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Pantau Informasi</h3>
                <p>
                    Pengguna dapat melihat riwayat peminjaman,
                    sementara admin memantau pengelolaan aset.
                </p>
            </div>
        </div>
    </section>

    <!-- LOGIN -->
    <section class="section login-section" id="login">
        <div class="section-title">
            <span>Mulai Menggunakan</span>
            <h2>Masuk ke AsetKampus</h2>
            <p>Pilih jenis akun untuk melanjutkan ke sistem.</p>
        </div>

        <div class="login-grid">
            <div class="login-card">
                <div class="service-icon">👨‍💼</div>
                <h3>Login Admin</h3>
                <p>
                    Akses khusus admin untuk mengelola data inventaris,
                    kategori, lokasi, peminjaman, dan perawatan aset.
                </p>
                <a href="/login/admin">Masuk sebagai Admin</a>
            </div>

            <div class="login-card">
                <div class="service-icon">👤</div>
                <h3>Login Pengguna</h3>
                <p>
                    Akses untuk pengguna agar dapat melihat daftar aset,
                    mengajukan peminjaman, dan melihat riwayat.
                </p>
                <a href="/login/peminjam">Masuk sebagai Pengguna</a>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="section contact" id="kontak">
        <div class="section-title">
            <span>Kontak</span>
            <h2>Hubungi Kami</h2>
            <p>
                Kami siap membantu jika terdapat pertanyaan
                mengenai penggunaan sistem AsetKampus.
            </p>
        </div>

        <div class="contact-box">
            <h3>AsetKampus</h3>
            <p>
                Sistem Informasi Inventaris dan Peminjaman Aset Kampus.
            </p>
            <p>
                <strong>Administrator:</strong> Pengelola AsetKampus
            </p>
            <p>
                <strong>Layanan:</strong> Informasi inventaris dan peminjaman aset kampus.
            </p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>
            &copy; 2026 <span>AsetKampus</span>.
            Sistem Informasi Inventaris dan Peminjaman Aset Kampus.
        </p>
    </footer>

</body>
</html>
