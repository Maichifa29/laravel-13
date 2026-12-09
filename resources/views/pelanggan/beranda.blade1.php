
@extends('layouts.public')

@section('title', 'LaundryKu - Solusi Laundry Anda')

@section('content')

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg shadow-sm sticky-top">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="/">
    <img src="{{ asset('logo-laundryku.png') }}"
         alt="Logo LaundryKu"
         style="width: 45px; height: 45px; object-fit: contain;"
         class="me-2">

    <span class="fw-bold">LaundryKu</span>
</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarLaundry">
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
    <a href="{{ route('public.cek-status') }}"
   class="btn btn-info text-white">
    <i class="bi bi-search"></i>
    Cek Status Cucian
</a>
</li>

            </ul>

        </div>
    </div>
</nav>


{{-- HERO --}}
<section class="hero" id="beranda">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 mb-4 mb-lg-0">

                <span class="badge bg-info-subtle text-info mb-3 p-2">
                    Layanan Laundry Profesional
                </span>

                <h1>
                    Pakaian Bersih,
                    <span style="color:#087e8b;">
                        Hidup Lebih Praktis!
                    </span>
                </h1>

                <p class="text-secondary fs-5 mt-3">
                    Tidak perlu repot mencuci pakaian.
                    Percayakan kebutuhan laundry Anda kepada LaundryKu.
                    Bersih, wangi, dan praktis.
                </p>

                <div class="mt-4 d-flex flex-wrap gap-3">

                    <a href="#layanan" class="btn btn-laundry">
                        Lihat Layanan
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

            <div class="col-lg-6 text-center">

                <div class="p-4 bg-white rounded-4 shadow-sm">

    <img src="{{ asset('logo-laundryku.png') }}"
         alt="Logo LaundryKu"
         width="500"
         class="mb-2">

    <h4 class="fw-bold mt-3">
        LaundryKu
    </h4>

    <p class="text-secondary">
        Solusi mudah untuk pakaian bersih setiap hari.
    </p>

</div>

            </div>

        </div>

    </div>
</section>


{{-- LAYANAN --}}
<section class="py-5" id="layanan">
    <div class="container">

        <div class="text-center mb-5">

            <span class="text-info fw-semibold">
                LAYANAN KAMI
            </span>

            <h2 class="section-title mt-2">
                Pilihan Layanan Laundry
            </h2>

            <p class="text-secondary">
                Berbagai layanan untuk memenuhi kebutuhan cucian Anda.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card service-card shadow-sm p-4">

                    <div class="service-icon mb-3">
                        <i class="bi bi-water"></i>
                    </div>

                    <h5 class="fw-bold">Cuci Reguler</h5>

                    <p class="text-secondary">
                        Layanan pencucian pakaian sehari-hari
                        dengan hasil bersih dan wangi.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card shadow-sm p-4">

                    <div class="service-icon mb-3">
                        <i class="bi bi-wind"></i>
                    </div>

                    <h5 class="fw-bold">Cuci dan Kering</h5>

                    <p class="text-secondary">
                        Pakaian dicuci dan dikeringkan
                        agar siap untuk digunakan kembali.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card service-card shadow-sm p-4">

                    <div class="service-icon mb-3">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h5 class="fw-bold">Setrika</h5>

                    <p class="text-secondary">
                        Layanan penyetrikaan agar pakaian
                        lebih rapi dan nyaman digunakan.
                    </p>

                </div>
            </div>

        </div>

        <div class="text-center mt-4">
            <p class="text-secondary small">
                Daftar layanan dan harga lengkap dapat dilihat
                melalui informasi layanan LaundryKu.
            </p>
        </div>

    </div>
</section>


{{-- KEUNGGULAN --}}
<section class="py-5 bg-white" id="keunggulan">
    <div class="container">

        <div class="text-center mb-5">

            <span class="text-info fw-semibold">
                MENGAPA LAUNDRYKU?
            </span>

            <h2 class="section-title mt-2">
                Pelayanan Terbaik untuk Anda
            </h2>

        </div>

        <div class="row g-4 text-center">

            <div class="col-md-3">
                <i class="bi bi-clock-history fs-1 text-info"></i>
                <h5 class="fw-bold mt-3">Tepat Waktu</h5>
                <p class="text-secondary">
                    Pelayanan sesuai estimasi penyelesaian.
                </p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-shield-check fs-1 text-info"></i>
                <h5 class="fw-bold mt-3">Terpercaya</h5>
                <p class="text-secondary">
                    Cucian ditangani dengan baik.
                </p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-stars fs-1 text-info"></i>
                <h5 class="fw-bold mt-3">Bersih dan Wangi</h5>
                <p class="text-secondary">
                    Menjaga kebersihan dan kerapian pakaian.
                </p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-wallet2 fs-1 text-info"></i>
                <h5 class="fw-bold mt-3">Harga Terjangkau</h5>
                <p class="text-secondary">
                    Pilihan layanan sesuai kebutuhan.
                </p>
            </div>

        </div>

    </div>
</section>

{{-- TENTANG --}}
<section class="py-5 bg-white" id="tentang">
    <div class="container text-center">

        <h2 class="section-title">
            Tentang LaundryKu
        </h2>

        <p class="text-secondary mx-auto mt-3"
           style="max-width:750px;">

            LaundryKu merupakan layanan jasa laundry yang hadir
            untuk membantu masyarakat memenuhi kebutuhan
            pencucian pakaian secara praktis, mudah, dan nyaman.

            Kami berkomitmen memberikan pelayanan terbaik
            kepada setiap pelanggan.

        </p>

    </div>
</section>


{{-- KONTAK --}}
<section class="py-5" id="kontak">
    <div class="container text-center">

        <h2 class="section-title">
            Hubungi Kami
        </h2>

        <p class="text-secondary">
            Kami siap membantu kebutuhan laundry Anda.
        </p>

        <div class="mt-4">

            <p>
                <i class="bi bi-telephone-fill text-info"></i>
                082132109764
            </p>

            <p>
                <i class="bi bi-geo-alt-fill text-info"></i>
                Alamat: Jl. Griya Rafada Meteseh Boja
            </p>

        </div>

    </div>
</section>


{{-- FOOTER --}}
<footer class="py-4">

    <div class="container text-center">

        <h4 class="fw-bold">
            <i class="bi bi-droplet-fill"></i> LaundryKu
        </h4>

        <p class="mb-2">
            Sistem Informasi Laundry
        </p>

        <hr>

        <small>
            &copy; {{ date('Y') }} LaundryKu.
            All Rights Reserved. Created By Maichifa Ayuning Tyas
        </small>

    </div>

</footer>

@endsection
