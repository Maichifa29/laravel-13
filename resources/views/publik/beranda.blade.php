
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryKu - Layanan Laundry Terpercaya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #253047;
        }

        .navbar {
            background: #ffffff;
        }

        .navbar-brand {
            color: #087ea4;
            font-weight: bold;
            font-size: 25px;
        }

        .hero {
            background: linear-gradient(120deg, #087ea4, #21b6c9);
            color: white;
            padding: 100px 0;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: bold;
        }

        .section-title {
            color: #087ea4;
            font-weight: bold;
        }

        .service-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-price {
            color: #087ea4;
            font-size: 23px;
            font-weight: bold;
        }

        .about-section {
            background: #f1f9fc;
        }

        footer {
            background: #123447;
            color: white;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#beranda">
                LaundryKu
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- BERANDA -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1>Selamat Datang di LaundryKu</h1>

                    <p class="lead mt-3">
                        Solusi praktis untuk kebutuhan laundry Anda.
                        Pakaian bersih, wangi, dan terawat dengan layanan
                        yang mudah dan terpercaya.
                    </p>

                    <a href="#layanan" class="btn btn-light btn-lg mt-3">
                        Lihat Layanan
                    </a>
                </div>

                <div class="col-lg-5 text-center mt-4 mt-lg-0">
                    <div style="font-size: 130px;">🧺</div>
                    <h3>Laundry Bersih dan Wangi</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- LAYANAN -->
    <section class="py-5" id="layanan">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Layanan Kami</h2>
                <p class="text-muted">
                    Pilihan layanan laundry yang tersedia di LaundryKu.
                </p>
            </div>

            <div class="row g-4">

                @forelse($layanans as $layanan)
                    <div class="col-md-6 col-lg-4">
                        <div class="card service-card h-100">
                            <div class="card-body p-4 text-center">

                                <div style="font-size: 45px;">🧺</div>

                                <h5 class="fw-bold mt-3">
                                    {{ $layanan->nama_layanan }}
                                </h5>

                                <p class="service-price mt-3">
                                    Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                                </p>

                                <p class="text-muted mb-0">
                                    Estimasi:
                                    {{ $layanan->estimasi }} hari
                                </p>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Belum ada layanan yang tersedia.
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section class="about-section py-5" id="tentang">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 text-center">
                    <div style="font-size: 120px;">👕</div>
                </div>

                <div class="col-lg-8">
                    <h2 class="section-title mb-3">Tentang LaundryKu</h2>

                    <p>
                        LaundryKu merupakan layanan laundry yang membantu
                        memenuhi kebutuhan perawatan pakaian Anda.
                    </p>

                    <p>
                        Kami berkomitmen memberikan pelayanan yang baik,
                        menjaga kebersihan pakaian, dan memberikan informasi
                        harga layanan secara jelas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="py-5" id="kontak">
        <div class="container text-center">
            <h2 class="section-title">Hubungi Kami</h2>

            <p class="text-muted mt-3">
                Ingin mengetahui informasi lebih lanjut mengenai layanan
                LaundryKu? Silakan hubungi tempat usaha kami.
            </p>

            <p class="fw-bold">
                LaundryKu - Sistem Informasi Laundry
            </p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-4">
        <div class="container text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} LaundryKu.
                Semua Hak Dilindungi.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>
