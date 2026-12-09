
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryKu - Sistem Informasi Laundry</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f7f8fc;
            color: #20243a;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            height: 76px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            color: #6655d9;
        }

        .logo span {
            color: #252943;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            color: #666b80;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #6655d9;
        }

        .nav-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn {
            padding: 12px 21px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
            transition: .2s;
            cursor: pointer;
        }

        .btn-outline {
            border: 1px solid #6655d9;
            color: #6655d9;
        }

        .btn-primary {
            background: #6655d9;
            color: white;
            border: 1px solid #6655d9;
            box-shadow: 0 5px 15px rgba(102,85,217,.2);
        }

        .btn-primary:hover {
            background: #5140c1;
        }

        .hero {
            padding: 75px 7%;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 50px;
            align-items: center;
            background: linear-gradient(120deg, #f3f1ff, #ffffff);
        }

        .hero-label {
            display: inline-block;
            background: #e8e4ff;
            color: #6655d9;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 23px;
        }

        .hero h1 {
            font-size: clamp(35px, 4.5vw, 55px);
            line-height: 1.2;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #6655d9;
        }

        .hero p {
            color: #777c91;
            font-size: 15px;
            line-height: 1.9;
            max-width: 520px;
            margin-bottom: 28px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .hero-image {
            background: white;
            border-radius: 25px;
            padding: 25px;
            box-shadow: 0 15px 45px rgba(55,45,120,.1);
        }

        .laundry-illustration {
            min-height: 290px;
            background: linear-gradient(145deg, #e7e3ff, #f7f5ff);
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 125px;
        }

        .image-caption {
            text-align: center;
            padding-top: 20px;
        }

        .image-caption h3 {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .image-caption p {
            font-size: 12px;
            color: #888;
        }

        .section {
            padding: 65px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-heading small {
            color: #6655d9;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-heading h2 {
            font-size: 29px;
            margin: 12px 0;
        }

        .section-heading p {
            color: #888da0;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: -25px;
            position: relative;
            z-index: 2;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 8px 25px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #efedff;
            display: grid;
            place-items: center;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .stat-card h3 {
            font-size: 25px;
            margin-bottom: 6px;
        }

        .stat-card p {
            color: #9296a7;
            font-size: 12px;
        }

        .services {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .service-card {
            background: white;
            padding: 30px;
            border-radius: 17px;
            border: 1px solid #eeeefa;
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(70,60,150,.08);
        }

        .service-icon {
            width: 58px;
            height: 58px;
            border-radius: 15px;
            background: #efedff;
            display: grid;
            place-items: center;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            margin-bottom: 12px;
            font-size: 18px;
        }

        .service-card p {
            color: #85899b;
            font-size: 13px;
            line-height: 1.8;
        }

        .price-section {
            background: #f0efff;
        }

        .prices {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .price-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            text-align: center;
            border: 1px solid #e8e5ff;
        }

        .price-card.featured {
            border: 2px solid #6655d9;
            transform: translateY(-8px);
        }

        .price-card h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .price {
            color: #6655d9;
            font-size: 27px;
            font-weight: 800;
            margin: 15px 0;
        }

        .price small {
            font-size: 12px;
            color: #888;
            font-weight: 500;
        }

        .price-card p {
            color: #85899b;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            text-align: center;
        }

        .step-number {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #6655d9;
            color: white;
            font-size: 20px;
            font-weight: 800;
            display: grid;
            place-items: center;
            margin: 0 auto 18px;
        }

        .step h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .step p {
            font-size: 12px;
            color: #888da0;
            line-height: 1.7;
        }

        .cta {
            margin: 20px 7% 70px;
            padding: 50px 25px;
            background: linear-gradient(120deg, #6655d9, #8878f0);
            border-radius: 22px;
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-size: 29px;
            margin-bottom: 12px;
        }

        .cta p {
            font-size: 14px;
            opacity: .85;
            margin-bottom: 25px;
        }

        .btn-white {
            background: white;
            color: #6655d9;
        }

        footer {
            padding: 28px 7%;
            background: white;
            text-align: center;
            color: #888da0;
            font-size: 12px;
        }

        @media(max-width: 850px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .services, .prices {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps {
                grid-template-columns: repeat(2, 1fr);
                row-gap: 35px;
            }

            .nav-links {
                display: none;
            }
        }

        @media(max-width: 550px) {
            .navbar {
                padding: 0 5%;
            }

            .nav-actions .btn-outline {
                display: none;
            }

            .hero, .section {
                padding: 45px 5%;
            }

            .stats {
                margin: 0 5%;
                grid-template-columns: repeat(2, 1fr);
            }

            .services, .prices {
                grid-template-columns: 1fr;
            }

            .steps {
                grid-template-columns: 1fr 1fr;
            }

            .price-card.featured {
                transform: none;
            }

            .cta {
                margin: 15px 5% 45px;
            }

            .hero h1 {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">Laundry<span>Ku.</span></div>

        <div class="nav-links">
            <a href="#home">Beranda</a>
            <a href="#layanan">Layanan</a>
            <a href="#harga">Harga</a>
            <a href="#proses">Cara Kerja</a>
        </div>

        <div class="nav-actions">
            <a href="#harga" class="btn btn-outline">Lihat Harga</a>
            <a href="#pesan" class="btn btn-primary">Pesan Sekarang</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero" id="home">
        <div>
            <span class="hero-label">✨ SOLUSI LAUNDRY MODERN</span>

            <h1>
                Pakaian Bersih,<br>
                Waktu Lebih <span>Berharga.</span>
            </h1>

            <p>
                LaundryKu hadir untuk membantu Anda merawat pakaian
                dengan layanan laundry profesional, cepat, bersih,
                dan terpercaya. Nikmati kemudahan mencuci tanpa repot.
            </p>

            <div class="hero-buttons">
                <a href="#pesan" class="btn btn-primary">
                    Mulai Pesanan →
                </a>

                <a href="#layanan" class="btn btn-outline">
                    Pelajari Layanan
                </a>
            </div>
        </div>

        <div class="hero-image">
            <div class="laundry-illustration">🧺</div>
            <div class="image-caption">
                <h3>Fresh Clothes, Happy Life!</h3>
                <p>Pakaian bersih dan wangi setiap hari.</p>
            </div>
        </div>
    </section>

    <!-- STATISTIK -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <h3>250+</h3>
            <p>Pelanggan Terdaftar</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🧺</div>
            <h3>1.250+</h3>
            <p>Pesanan Selesai</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <h3>4.9/5</h3>
            <p>Kepuasan Pelanggan</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🚚</div>
            <h3>24 Jam</h3>
            <p>Layanan Express</p>
        </div>
    </div>

    <!-- LAYANAN -->
    <section class="section" id="layanan">
        <div class="section-heading">
            <small>Layanan Kami</small>
            <h2>Pilih Layanan Laundry</h2>
            <p>Berbagai pilihan layanan untuk kebutuhan pakaian Anda.</p>
        </div>

        <div class="services">
            <div class="service-card">
                <div class="service-icon">👕</div>
                <h3>Cuci Komplit</h3>
                <p>Layanan mencuci, mengeringkan, menyetrika,
                   dan melipat pakaian hingga siap digunakan.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">⚡</div>
                <h3>Laundry Express</h3>
                <p>Layanan laundry cepat untuk Anda yang
                   membutuhkan pakaian bersih dalam waktu singkat.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">🧥</div>
                <h3>Dry Cleaning</h3>
                <p>Perawatan khusus untuk pakaian tertentu
                   agar tetap bersih dan terjaga kualitasnya.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">🛏️</div>
                <h3>Cuci Bed Cover</h3>
                <p>Membersihkan bed cover, selimut, dan perlengkapan
                   tidur agar lebih nyaman digunakan.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">👟</div>
                <h3>Cuci Sepatu</h3>
                <p>Perawatan sepatu agar tetap bersih,
                   terawat, dan nyaman digunakan.</p>
            </div>

            <div class="service-card">
                <div class="service-icon">🚚</div>
                <h3>Antar Jemput</h3>
                <p>Kemudahan pengambilan dan pengantaran
                   pakaian langsung ke lokasi pelanggan.</p>
            </div>
        </div>
    </section>

    <!-- HARGA -->
    <section class="section price-section" id="harga">
        <div class="section-heading">
            <small>Daftar Harga</small>
            <h2>Harga Layanan Laundry</h2>
            <p>Harga terjangkau dengan kualitas terbaik.</p>
        </div>

        <div class="prices">
            <div class="price-card">
                <h3>Cuci Komplit</h3>
                <div class="price">Rp7.000 <small>/ Kg</small></div>
                <p>Cuci, kering, setrika, dan lipat.</p>
                <a href="#pesan" class="btn btn-outline">Pilih Layanan</a>
            </div>

            <div class="price-card featured">
                <h3>Express</h3>
                <div class="price">Rp12.000 <small>/ Kg</small></div>
                <p>Layanan cepat dan praktis.</p>
                <a href="#pesan" class="btn btn-primary">Pilih Layanan</a>
            </div>

            <div class="price-card">
                <h3>Cuci Setrika</h3>
                <div class="price">Rp5.000 <small>/ Kg</small></div>
                <p>Pakaian bersih dan rapi.</p>
                <a href="#pesan" class="btn btn-outline">Pilih Layanan</a>
            </div>
        </div>

        <p style="text-align:center; font-size:11px; color:#888; margin-top:22px;">
            *Harga di atas merupakan contoh dan dapat disesuaikan dengan tarif usaha laundry.
        </p>
    </section>

    <!-- PROSES -->
    <section class="section" id="proses">
        <div class="section-heading">
            <small>Cara Kerja</small>
            <h2>Bagaimana Cara Memesan?</h2>
            <p>Empat langkah mudah untuk menggunakan layanan kami.</p>
        </div>

        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Pilih Layanan</h3>
                <p>Tentukan jenis layanan laundry yang Anda butuhkan.</p>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <h3>Serahkan Pakaian</h3>
                <p>Antarkan pakaian atau gunakan layanan antar jemput.</p>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <h3>Proses Laundry</h3>
                <p>Pakaian diproses oleh petugas laundry kami.</p>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <h3>Pakaian Selesai</h3>
                <p>Ambil pakaian bersih dan nikmati hasilnya.</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta" id="pesan">
        <h2>Siap Menikmati Pakaian Bersih?</h2>
        <p>Percayakan kebutuhan laundry Anda kepada LaundryKu.</p>
        <a href="#home" class="btn btn-white">Mulai Sekarang →</a>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>© {{ date('Y') }} LaundryKu. Sistem Informasi Manajemen Laundry.</p>
        <p style="margin-top:8px;">Dibuat menggunakan Laravel 13</p>
    </footer>

</body>
</html>
