
@extends('layouts.public')

@section('title', 'LaundryKu - Premium Laundry Service')

@section('content')

<style>
    :root {
        --navy: #0B1F3A;
        --navy-light: #142F50;
        --sapphire: #1E4F82;
        --blue: #326FA8;
        --ice: #A8C9EA;
        --silver: #DCE5EF;
        --pearl: #F5F8FC;
        --white: #FFFFFF;
        --text: #52647A;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        background: var(--pearl);
        color: var(--navy);
        font-family: 'Segoe UI', sans-serif;
    }

    section {
        scroll-margin-top: 85px;
    }

    /* NAVBAR */
    .navbar-laundry {
        background: rgba(11, 31, 58, .97);
        backdrop-filter: blur(12px);
        padding: 13px 0;
        border-bottom: 1px solid rgba(255,255,255,.12);
    }

    .navbar-brand {
        color: white !important;
        font-size: 22px;
        letter-spacing: .5px;
    }

    .navbar-brand img {
        width: 45px;
        height: 45px;
        object-fit: contain;
        background: white;
        border-radius: 12px;
        padding: 3px;
    }

    .navbar-laundry .nav-link {
        color: #E4EDF8 !important;
        font-size: 14px;
        font-weight: 500;
        transition: .3s;
    }

    .navbar-laundry .nav-link:hover {
        color: var(--ice) !important;
    }

    .navbar-toggler {
        border-color: rgba(255,255,255,.4);
    }

    .navbar-toggler-icon {
        filter: brightness(0) invert(1);
    }

    /* BUTTON */
    .btn-laundry {
        background: linear-gradient(135deg, #A8C9EA, #DCEBFA);
        color: var(--navy);
        border: none;
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 700;
        transition: .3s;
    }

    .btn-laundry:hover {
        background: white;
        color: var(--navy);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,.15);
    }

    .btn-status {
        background: linear-gradient(135deg, #326FA8, #1E4F82);
        color: white !important;
        border-radius: 9px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid rgba(255,255,255,.2);
        transition: .3s;
    }

    .btn-status:hover {
        background: #A8C9EA;
        color: var(--navy) !important;
    }

    /* HERO */
    .hero-premium {
        background:
            radial-gradient(circle at 85% 20%, rgba(168,201,234,.22), transparent 30%),
            linear-gradient(120deg, #091B32, #12365F 60%, #1E4F82);
        color: white;
        padding: 105px 0 100px;
        position: relative;
        overflow: hidden;
    }

    .hero-premium::after {
        content: "";
        position: absolute;
        width: 380px;
        height: 380px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        right: -100px;
        bottom: -220px;
        box-shadow: 0 0 0 35px rgba(255,255,255,.025),
                    0 0 0 70px rgba(255,255,255,.02);
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-label {
        display: inline-block;
        padding: 9px 16px;
        border: 1px solid rgba(168,201,234,.5);
        background: rgba(168,201,234,.12);
        color: #DCEBFA;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1.5px;
    }

    .hero-premium h1 {
        font-size: clamp(36px, 5vw, 57px);
        line-height: 1.17;
        font-weight: 800;
        color: white;
        margin-top: 23px;
    }

    .hero-premium h1 span {
        color: #A8C9EA;
    }

    .hero-description {
        color: #D4E0EF;
        font-size: 17px;
        line-height: 1.9;
        max-width: 520px;
    }

    .hero-logo-card {
        background: rgba(255,255,255,.97);
        border: 1px solid rgba(255,255,255,.5);
        border-radius: 28px;
        padding: 35px;
        max-width: 420px;
        margin: auto;
        box-shadow: 0 25px 65px rgba(0,0,0,.25);
    }

    .hero-logo-card img {
        width: 100%;
        max-width: 290px;
        height: 250px;
        object-fit: contain;
    }

    .hero-logo-card h4 {
        color: var(--navy);
        letter-spacing: 1px;
    }

    .hero-logo-card p {
        color: var(--text);
        font-size: 14px;
    }

    /* SECTION GENERAL */
    .section-premium {
        padding: 85px 0;
    }

    .section-label {
        color: var(--blue);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .section-title {
        color: var(--navy);
        font-weight: 800;
        font-size: clamp(27px, 3vw, 36px);
    }

    .section-description {
        color: var(--text);
        max-width: 650px;
        margin: auto;
        line-height: 1.8;
    }

    .title-line {
        width: 65px;
        height: 4px;
        background: linear-gradient(90deg, #1E4F82, #A8C9EA);
        border-radius: 10px;
        margin: 17px auto;
    }

    /* SERVICE */
    .service-card {
        height: 100%;
        background: white;
        border: 1px solid #E2EAF3;
        border-radius: 19px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(11,31,58,.045);
        transition: .35s;
    }

    .service-card:hover {
        transform: translateY(-8px);
        border-color: var(--ice);
        box-shadow: 0 18px 35px rgba(11,31,58,.11);
    }

    .service-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #E6F0FA, #F4F8FD);
        color: var(--sapphire);
        border-radius: 17px;
        font-size: 29px;
        margin-bottom: 22px;
    }

    .service-card h5 {
        color: var(--navy);
        font-weight: 700;
    }

    .service-card p {
        color: var(--text);
        line-height: 1.8;
        font-size: 14px;
    }

    /* ADVANTAGES */
    .advantages-section {
        background: white;
    }

    .advantage-card {
        height: 100%;
        padding: 28px 18px;
        border: 1px solid #E5ECF4;
        background: #FFFFFF;
        border-radius: 17px;
        transition: .3s;
    }

    .advantage-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(11,31,58,.08);
    }

    .advantage-icon {
        width: 65px;
        height: 65px;
        background: #EAF2FB;
        color: var(--sapphire);
        display: flex;
        justify-content: center;
        align-items: center;
        margin: auto;
        border-radius: 50%;
        font-size: 28px;
    }

    .advantage-card h5 {
        color: var(--navy);
        font-weight: 700;
        margin-top: 20px;
    }

    .advantage-card p {
        color: var(--text);
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* ABOUT */
    .about-section {
        background: linear-gradient(135deg, #EDF4FB, #FFFFFF);
    }

    .about-box {
        max-width: 850px;
        margin: auto;
        padding: 45px;
        background: white;
        border: 1px solid #E0E9F3;
        border-radius: 22px;
        box-shadow: 0 12px 35px rgba(11,31,58,.05);
    }

    .about-box p {
        color: var(--text);
        line-height: 2;
    }

    /* CONTACT */
    .contact-section {
        background: white;
    }

    .contact-card {
        background: var(--pearl);
        border: 1px solid #E2EAF3;
        border-radius: 16px;
        padding: 22px;
        height: 100%;
    }

    .contact-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #E3EEF9;
        color: var(--sapphire);
        font-size: 22px;
        margin: auto auto 13px;
    }

    .contact-card h6 {
        font-weight: 700;
        color: var(--navy);
    }

    .contact-card p {
        color: var(--text);
        font-size: 14px;
        margin-bottom: 0;
    }

    .contact-card a {
        color: var(--sapphire);
        text-decoration: none;
        font-weight: 600;
    }

    /* FOOTER */
    .footer-premium {
        background: linear-gradient(135deg, #091B32, #12365F);
        color: white;
        padding: 45px 0 22px;
        border-top: 3px solid #A8C9EA;
    }

    .footer-logo {
        width: 48px;
        height: 48px;
        background: white;
        padding: 4px;
        border-radius: 12px;
        object-fit: contain;
    }

    .footer-premium p {
        color: #C8D7E8;
    }

    .footer-line {
        border-color: rgba(255,255,255,.2);
        margin: 25px 0;
    }

    @media (max-width: 991px) {
        .navbar-laundry .navbar-nav {
            padding-top: 15px;
            align-items: flex-start !important;
        }

        .navbar-laundry .nav-item {
            margin-bottom: 8px;
        }

        .hero-premium {
            padding: 75px 0;
        }
    }

    @media (max-width: 576px) {
        .hero-premium {
            padding: 60px 0;
        }

        .hero-logo-card {
            padding: 22px;
        }

        .hero-logo-card img {
            height: 190px;
        }

        .section-premium {
            padding: 60px 0;
        }

        .about-box {
            padding: 25px;
        }
    }
</style>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-laundry sticky-top shadow-sm">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <img src="{{ asset('logo-laundryku.png') }}" alt="Logo LaundryKu">
            <span class="fw-bold">LaundryKu</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarLaundry"
                aria-controls="navbarLaundry"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarLaundry">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#layanan">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#keunggulan">Keunggulan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang Kami</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('public.cek-status') }}" class="btn btn-status">
                        <i class="bi bi-search me-1"></i>
                        Cek Status Cucian
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


{{-- HERO --}}
<section class="hero-premium" id="beranda">
    <div class="container hero-content">
        <div class="row align-items-center">

            <div class="col-lg-6 mb-5 mb-lg-0">

                <span class="hero-label">
                    <i class="bi bi-stars me-2"></i>
                    PREMIUM LAUNDRY SERVICE
                </span>

                <h1>
                    Pakaian Bersih,
                    <span>Hari Lebih Istimewa.</span>
                </h1>

                <p class="hero-description mt-4">
                    Nikmati kemudahan perawatan pakaian bersama LaundryKu.
                    Kami hadir memberikan pelayanan laundry yang praktis,
                    bersih, rapi, dan nyaman untuk kebutuhan Anda setiap hari.
                </p>

                <div class="mt-4 d-flex flex-wrap gap-3">
                    <a href="#layanan" class="btn btn-laundry">
                        Jelajahi Layanan
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                    <a href="{{ route('public.cek-status') }}"
                       class="btn btn-outline-light rounded-3 px-4 py-3 fw-semibold">
                        <i class="bi bi-search me-2"></i>
                        Cek Cucian
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4 mt-5">
                    <div>
                        <i class="bi bi-shield-check me-2" style="color:#A8C9EA;"></i>
                        <small class="text-white">Pelayanan Terpercaya</small>
                    </div>

                    <div>
                        <i class="bi bi-stars me-2" style="color:#A8C9EA;"></i>
                        <small class="text-white">Bersih dan Rapi</small>
                    </div>
                </div>

            </div>

            <div class="col-lg-6 text-center">

                <div class="hero-logo-card">
                    <img src="{{ asset('logo-laundryku.png') }}"
                         alt="Logo LaundryKu">

                    <h4 class="fw-bold mt-3">
                        LAUNDRYKU
                    </h4>

                    <p class="mb-0">
                        Fresh Clothes, Better Days.
                    </p>

                    <div class="mt-4">
                        <span class="badge rounded-pill px-3 py-2"
                              style="background:#EAF2FB;color:#163E70;">
                            <i class="bi bi-gem me-1"></i>
                            Premium Care
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>


{{-- LAYANAN --}}
<section class="section-premium" id="layanan">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">OUR SERVICES</span>

            <h2 class="section-title mt-2">
                Pilihan Layanan Laundry
            </h2>

            <div class="title-line"></div>

            <p class="section-description">
                Kami menyediakan layanan perawatan pakaian
                untuk membantu aktivitas Anda menjadi lebih praktis.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-water"></i>
                    </div>

                    <h5>Cuci Reguler</h5>

                    <p>
                        Layanan pencucian pakaian sehari-hari
                        dengan proses yang praktis dan hasil bersih.
                    </p>

                    <span class="text-primary fw-semibold small">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Praktis dan nyaman
                    </span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-wind"></i>
                    </div>

                    <h5>Cuci dan Kering</h5>

                    <p>
                        Pakaian dicuci dan dikeringkan
                        agar lebih mudah digunakan kembali.
                    </p>

                    <span class="text-primary fw-semibold small">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Bersih dan kering
                    </span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h5>Setrika</h5>

                    <p>
                        Layanan penyetrikaan untuk membantu
                        pakaian menjadi lebih rapi dan nyaman.
                    </p>

                    <span class="text-primary fw-semibold small">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Rapi dan siap digunakan
                    </span>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <p class="text-secondary small">
                Informasi layanan dan harga dapat ditanyakan
                langsung kepada LaundryKu.
            </p>
        </div>

    </div>
</section>


{{-- KEUNGGULAN --}}
<section class="section-premium advantages-section" id="keunggulan">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">WHY CHOOSE US</span>

            <h2 class="section-title mt-2">
                Mengapa Memilih LaundryKu?
            </h2>

            <div class="title-line"></div>

            <p class="section-description">
                Kami mengutamakan kenyamanan dan kepuasan
                pelanggan dalam setiap pelayanan.
            </p>
        </div>

        <div class="row g-4 text-center">

            <div class="col-md-6 col-lg-3">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <h5>Tepat Waktu</h5>

                    <p>
                        Pelayanan mengikuti estimasi
                        penyelesaian cucian.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h5>Terpercaya</h5>

                    <p>
                        Cucian pelanggan ditangani
                        dengan penuh perhatian.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h5>Bersih dan Wangi</h5>

                    <p>
                        Mengutamakan kebersihan
                        dan kerapian pakaian.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <h5>Harga Terjangkau</h5>

                    <p>
                        Pilihan layanan yang dapat
                        disesuaikan dengan kebutuhan.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- TENTANG --}}
<section class="section-premium about-section" id="tentang">
    <div class="container">

        <div class="about-box text-center">

            <span class="section-label">ABOUT LAUNDRYKU</span>

            <h2 class="section-title mt-3">
                Tentang LaundryKu
            </h2>

            <div class="title-line"></div>

            <p class="mt-4 mb-0">
                LaundryKu merupakan layanan jasa laundry yang hadir
                untuk membantu masyarakat memenuhi kebutuhan
                pencucian pakaian secara praktis, mudah, dan nyaman.

                Kami berkomitmen memberikan pelayanan terbaik
                kepada setiap pelanggan dengan mengutamakan
                kebersihan, kerapian, dan kenyamanan.
            </p>

        </div>

    </div>
</section>


{{-- KONTAK --}}
<section class="section-premium contact-section" id="kontak">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">GET IN TOUCH</span>

            <h2 class="section-title mt-2">
                Hubungi Kami
            </h2>

            <div class="title-line"></div>

            <p class="section-description">
                Kami siap membantu kebutuhan laundry Anda.
                Silakan hubungi kami melalui informasi berikut.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-md-6 col-lg-4">
                <div class="contact-card text-center">
                    <div class="contact-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>

                    <h6>Nomor Telepon</h6>

                    <p>
                        <a href="tel:082132109764">
                            0821-3210-9764
                        </a>
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="contact-card text-center">
                    <div class="contact-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>

                    <h6>WhatsApp</h6>

                    <p>
                        <a href="https://wa.me/6282132109764"
                           target="_blank"
                           rel="noopener">
                            Hubungi LaundryKu
                        </a>
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="contact-card text-center">
                    <div class="contact-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <h6>Alamat</h6>

                    <p>
                        Jl. Griya Rafada Meteseh Boja
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>


{{-- FOOTER --}}
<footer class="footer-premium">
    <div class="container">

        <div class="text-center">

            <div class="d-flex align-items-center justify-content-center gap-3 mb-3">
                <img src="{{ asset('logo-laundryku.png') }}"
                     alt="Logo LaundryKu"
                     class="footer-logo">

                <h4 class="fw-bold mb-0">
                    LaundryKu
                </h4>
            </div>

            <p class="mb-2">
                Premium Laundry Service
            </p>

            <p class="small">
                Fresh Clothes, Better Days.
            </p>

        </div>

        <hr class="footer-line">

        <div class="text-center">
            <small class="text-white-50">
                &copy; {{ date('Y') }} LaundryKu.
                All Rights Reserved.
            </small>

            <p class="small mt-2 mb-0">
                Created by Maichifa Ayuning Tyas
            </p>
        </div>

    </div>
</footer>

@endsection
