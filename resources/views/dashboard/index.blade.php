@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<style>
    /* DASHBOARD LAUNDRYKU */
    .dashboard-wrapper {
        color: #26364b;
    }

    .dashboard-hero {
        background: linear-gradient(120deg, #142b50, #205b96);
        border-radius: 18px;
        padding: 28px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .dashboard-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 30px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -45px;
        top: -65px;
    }

    .dashboard-hero h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .dashboard-hero p {
        color: #d7e6f7;
        margin-bottom: 0;
    }

    .dashboard-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,.14);
        color: white;
        padding: 9px 15px;
        border-radius: 30px;
        font-size: 13px;
        margin-top: 18px;
    }

    .dashboard-section-title {
        font-weight: 700;
        color: #18365d;
        margin-bottom: 5px;
    }

    .dashboard-section-subtitle {
        color: #8491a3;
        font-size: 13px;
    }

    /* KARTU STATISTIK */
    .dashboard-stat {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 21px;
        height: 100%;
        transition: all .25s ease;
        box-shadow: 0 4px 15px rgba(25, 48, 80, .04);
    }

    .dashboard-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 9px 24px rgba(25, 48, 80, .09);
    }

    .dashboard-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 13px;
        font-size: 23px;
    }

    .stat-blue {
        background: #eaf2ff;
        color: #2563eb;
    }

    .stat-green {
        background: #e7f8ef;
        color: #159957;
    }

    .stat-orange {
        background: #fff3df;
        color: #e28a16;
    }

    .stat-purple {
        background: #f1eaff;
        color: #8053cf;
    }

    .dashboard-stat-label {
        color: #7b8798;
        font-size: 13px;
        font-weight: 600;
    }

    .dashboard-stat-number {
        font-size: 29px;
        font-weight: 750;
        color: #18365d;
        margin: 13px 0 5px;
        line-height: 1.2;
    }

    .dashboard-stat-description {
        font-size: 12px;
        color: #98a2b1;
    }

    /* KARTU UMUM */
    .dashboard-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 23px;
        box-shadow: 0 4px 15px rgba(25, 48, 80, .04);
        margin-bottom: 22px;
    }

    /* PROFIL USAHA */
    .business-logo {
        width: 135px;
        height: 135px;
        object-fit: contain;
        border-radius: 15px;
        padding: 10px;
        background: #f7f9fc;
        border: 1px solid #edf0f5;
    }

    .business-placeholder {
        width: 135px;
        height: 135px;
        background: #eaf2ff;
        color: #205b96;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 55px;
        margin: auto;
    }

    .business-info {
        font-size: 13px;
        color: #66758a;
        margin-bottom: 5px;
    }

    .business-value {
        color: #26364b;
        font-weight: 600;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    /* AKSES CEPAT */
    .quick-menu {
        display: block;
        text-decoration: none;
        background: #f9fbfe;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 18px;
        height: 100%;
        transition: all .2s ease;
    }

    .quick-menu:hover {
        background: #edf5ff;
        border-color: #cbdcf3;
        transform: translateY(-3px);
    }

    .quick-menu-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 21px;
        margin-bottom: 13px;
    }

    .quick-menu-title {
        font-weight: 700;
        color: #263d5c;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .quick-menu-description {
        color: #8995a6;
        font-size: 11px;
    }

    /* TABEL TRANSAKSI */
    .dashboard-table thead th {
        background: #f5f8fc;
        color: #617189;
        font-size: 12px;
        font-weight: 700;
        padding: 14px;
        border-bottom: 0;
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        padding: 14px;
        font-size: 13px;
        color: #526176;
        border-color: #f0f2f6;
    }

    .dashboard-table tbody tr:hover {
        background: #f9fbfe;
    }

    .transaction-code {
        color: #205b96;
        font-weight: 700;
    }

    .dashboard-empty {
        padding: 38px 15px;
        text-align: center;
    }

    .dashboard-empty i {
        font-size: 43px;
        color: #b8c6d8;
    }

    .dashboard-empty h6 {
        font-weight: 700;
        color: #42536b;
        margin-top: 12px;
    }

    .dashboard-footer {
        background: #edf4fc;
        color: #205b96;
        border-radius: 12px;
        padding: 15px;
        text-align: center;
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .dashboard-hero {
            padding: 22px 18px;
        }

        .dashboard-hero h3 {
            font-size: 21px;
        }

        .dashboard-stat {
            padding: 16px;
        }

        .dashboard-stat-number {
            font-size: 24px;
        }

        .dashboard-card {
            padding: 17px;
        }
    }
</style>

<div class="container-fluid px-0 dashboard-wrapper">

    {{-- HEADER DASHBOARD --}}
    <div class="dashboard-hero">

        <div class="position-relative" style="z-index: 1;">

            <div class="mb-2">
                <span class="small text-white-50">
                    <i class="bi bi-stars me-1"></i>
                    SISTEM INFORMASI MANAJEMEN LAUNDRY
                </span>
            </div>

            <h3>
                Selamat Datang di LaundryKu!
            </h3>

            <p>
                Kelola operasional laundry dengan lebih mudah,
                cepat, dan terorganisir.
            </p>

            <div class="dashboard-date">
                <i class="bi bi-calendar-event"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </div>

        </div>

    </div>


    {{-- PROFIL USAHA --}}
    @if($pengaturan)

    <div class="dashboard-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

            <div>
                <h5 class="dashboard-section-title">
                    <i class="bi bi-building me-2 text-primary"></i>
                    Profil Usaha
                </h5>

                <div class="dashboard-section-subtitle">
                    Informasi identitas dan kontak usaha laundry.
                </div>
            </div>

            <a href="{{ route('pengaturan.index') }}"
               class="btn btn-outline-primary btn-sm mt-2">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Profil
            </a>

        </div>

        <div class="row align-items-center g-4">

            {{-- LOGO --}}
            <div class="col-md-3 text-center">

                @if($pengaturan->logo && file_exists(public_path('storage/' . $pengaturan->logo)))

                    <img src="{{ asset('storage/' . $pengaturan->logo) }}"
                         alt="Logo {{ $pengaturan->nama_usaha }}"
                         class="business-logo">

                @else

                    <div class="business-placeholder">
                        <i class="bi bi-droplet-half"></i>
                    </div>

                @endif

                <div class="small text-secondary mt-2">
                    Logo Usaha
                </div>

            </div>

            {{-- INFORMASI USAHA --}}
            <div class="col-md-9">

                <h4 class="fw-bold mb-2" style="color:#18365d;">
                    {{ $pengaturan->nama_usaha ?? 'LaundryKu' }}
                </h4>

                <p class="text-secondary mb-3">
                    {{ $pengaturan->deskripsi ?? 'Sistem Informasi Manajemen Laundry' }}
                </p>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="business-info">
                            <i class="bi bi-telephone-fill text-primary me-2"></i>
                            Nomor Telepon
                        </div>

                        <div class="business-value">
                            {{ $pengaturan->no_telepon ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="business-info">
                            <i class="bi bi-envelope-fill text-primary me-2"></i>
                            Email Usaha
                        </div>

                        <div class="business-value">
                            {{ $pengaturan->email ?? '-' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="business-info">
                            <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                            Alamat Usaha
                        </div>

                        <div class="business-value">
                            {{ $pengaturan->alamat ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    @endif


    {{-- JUDUL STATISTIK --}}
    <div class="mb-3">

        <h5 class="dashboard-section-title">
            <i class="bi bi-grid-1x2-fill me-2 text-primary"></i>
            Ringkasan Operasional
        </h5>

        <div class="dashboard-section-subtitle">
            Pantau perkembangan usaha laundry Anda bulan ini.
        </div>

    </div>


    {{-- KARTU STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL PELANGGAN --}}
        <div class="col-12 col-sm-6 col-xl-3">

            <div class="dashboard-stat">

                <div class="d-flex justify-content-between align-items-center">

                    <span class="dashboard-stat-label">
                        Total Pelanggan
                    </span>

                    <div class="dashboard-stat-icon stat-blue">
                        <i class="bi bi-people-fill"></i>
                    </div>

                </div>

                <div class="dashboard-stat-number">
                    {{ number_format($totalPelanggan, 0, ',', '.') }}
                </div>

                <div class="dashboard-stat-description">
                    <i class="bi bi-person-check me-1"></i>
                    Pelanggan terdaftar
                </div>

            </div>

        </div>


        {{-- TOTAL TRANSAKSI --}}
        <div class="col-12 col-sm-6 col-xl-3">

            <div class="dashboard-stat">

                <div class="d-flex justify-content-between align-items-center">

                    <span class="dashboard-stat-label">
                        Total Transaksi
                    </span>

                    <div class="dashboard-stat-icon stat-green">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>

                </div>

                <div class="dashboard-stat-number">
                    {{ number_format($totalTransaksi, 0, ',', '.') }}
                </div>

                <div class="dashboard-stat-description">
                    <i class="bi bi-calendar-check me-1"></i>
                    Pesanan masuk bulan ini
                </div>

            </div>

        </div>


        {{-- PESANAN DIPROSES --}}
        <div class="col-12 col-sm-6 col-xl-3">

            <div class="dashboard-stat">

                <div class="d-flex justify-content-between align-items-center">

                    <span class="dashboard-stat-label">
                        Pesanan Dalam Proses
                    </span>

                    <div class="dashboard-stat-icon stat-orange">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                </div>

                <div class="dashboard-stat-number">
                    {{ number_format($sedangDiproses, 0, ',', '.') }}
                </div>

                <div class="dashboard-stat-description">
                    <i class="bi bi-hourglass-split me-1"></i>
                    Pesanan yang masih dikerjakan
                </div>

            </div>

        </div>


        {{-- PENDAPATAN --}}
        <div class="col-12 col-sm-6 col-xl-3">

            <div class="dashboard-stat">

                <div class="d-flex justify-content-between align-items-center">

                    <span class="dashboard-stat-label">
                        Total Pendapatan
                    </span>

                    <div class="dashboard-stat-icon stat-purple">
                        <i class="bi bi-wallet2"></i>
                    </div>

                </div>

                <div class="dashboard-stat-number" style="font-size:23px;">
                    Rp {{ number_format($pendapatan, 0, ',', '.') }}
                </div>

                <div class="dashboard-stat-description">
                    <i class="bi bi-cash-stack me-1"></i>
                    Pendapatan bulan ini
                </div>

            </div>

        </div>

    </div>


    {{-- AKSES CEPAT --}}
    <div class="dashboard-card">

        <div class="mb-4">

            <h5 class="dashboard-section-title">
                <i class="bi bi-lightning-charge-fill me-2 text-warning"></i>
                Akses Cepat
            </h5>

            <div class="dashboard-section-subtitle">
                Pilih menu berikut untuk mengelola operasional laundry.
            </div>

        </div>

        <div class="row g-3">

            {{-- PELANGGAN --}}
            <div class="col-6 col-md-3">

                <a href="{{ route('pelanggan.index') }}" class="quick-menu">

                    <div class="quick-menu-icon stat-blue">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div class="quick-menu-title">
                        Data Pelanggan
                    </div>

                    <div class="quick-menu-description">
                        Kelola data pelanggan
                    </div>

                </a>

            </div>


            {{-- LAYANAN --}}
            <div class="col-6 col-md-3">

                <a href="{{ route('layanan.index') }}" class="quick-menu">

                    <div class="quick-menu-icon stat-green">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>

                    <div class="quick-menu-title">
                        Data Layanan
                    </div>

                    <div class="quick-menu-description">
                        Kelola jenis layanan
                    </div>

                </a>

            </div>


            {{-- TRANSAKSI --}}
            <div class="col-6 col-md-3">

                <a href="{{ route('transaksi.create') }}" class="quick-menu">

                    <div class="quick-menu-icon stat-orange">
                        <i class="bi bi-plus-circle-fill"></i>
                    </div>

                    <div class="quick-menu-title">
                        Transaksi Baru
                    </div>

                    <div class="quick-menu-description">
                        Catat pesanan laundry
                    </div>

                </a>

            </div>


            {{-- PEMBAYARAN --}}
            <div class="col-6 col-md-3">

                <a href="{{ route('pembayaran.index') }}" class="quick-menu">

                    <div class="quick-menu-icon stat-purple">
                        <i class="bi bi-wallet-fill"></i>
                    </div>

                    <div class="quick-menu-title">
                        Pembayaran
                    </div>

                    <div class="quick-menu-description">
                        Kelola pembayaran
                    </div>

                </a>

            </div>

        </div>

    </div>


    {{-- TRANSAKSI TERBARU --}}
    <div class="dashboard-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

            <div>

                <h5 class="dashboard-section-title">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    Aktivitas Transaksi Terbaru
                </h5>

                <div class="dashboard-section-subtitle">
                    Lima transaksi terakhir yang tercatat dalam sistem.
                </div>

            </div>

            <a href="{{ route('transaksi.create') }}"
               class="btn btn-primary btn-sm mt-3 mt-md-0">

                <i class="bi bi-plus-circle me-1"></i>
                Tambah Pesanan

            </a>

        </div>


        <div class="table-responsive">

            <table class="table dashboard-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis Layanan</th>
                        <th>Total Harga</th>
                        <th>Status Pesanan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transaksiTerbaru as $index => $item)

                        @php
                            $status = strtolower(trim($item->status ?? ''));

                            if (in_array($status, ['selesai', 'diambil'])) {
                                $badge = 'bg-success-subtle text-success-emphasis';
                                $statusIcon = 'bi-check-circle-fill';
                            } elseif (in_array($status, ['diproses', 'proses', 'sedang diproses', 'dalam proses'])) {
                                $badge = 'bg-warning-subtle text-warning-emphasis';
                                $statusIcon = 'bi-arrow-repeat';
                            } elseif (in_array($status, ['menunggu', 'pending'])) {
                                $badge = 'bg-info-subtle text-info-emphasis';
                                $statusIcon = 'bi-hourglass-split';
                            } else {
                                $badge = 'bg-secondary-subtle text-secondary-emphasis';
                                $statusIcon = 'bi-info-circle';
                            }
                        @endphp

                        <tr>

                            <td>
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <span class="transaction-code">
                                    {{ $item->kode_transaksi }}
                                </span>
                            </td>

                            <td>
                                <i class="bi bi-person-circle text-secondary me-1"></i>
                                {{ $item->nama_pelanggan ?? '-' }}
                            </td>

                            <td>
                                {{ $item->nama_layanan ?? '-' }}
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format((float) $item->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge rounded-pill {{ $badge }} px-3 py-2">
                                    <i class="bi {{ $statusIcon }} me-1"></i>
                                    {{ $item->status ?? 'Belum ditentukan' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="dashboard-empty">

                                    <i class="bi bi-receipt"></i>

                                    <h6>Belum Ada Transaksi</h6>

                                    <p class="text-secondary small mb-3">
                                        Data transaksi akan muncul di sini
                                        setelah pesanan baru ditambahkan.
                                    </p>

                                    <a href="{{ route('transaksi.create') }}"
                                       class="btn btn-primary btn-sm">

                                        <i class="bi bi-plus-circle me-1"></i>
                                        Buat Transaksi Pertama

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="text-end mt-4">

            <a href="{{ route('transaksi.index') }}"
               class="text-decoration-none fw-semibold small">

                Lihat Semua Transaksi
                <i class="bi bi-arrow-right ms-1"></i>

            </a>

        </div>

    </div>


    {{-- FOOTER DASHBOARD --}}
    <div class="dashboard-footer mb-3">

        <i class="bi bi-droplet-fill me-2"></i>
        LaundryKu — Bersih, Rapi, dan Terpercaya.

    </div>

</div>

@endsection
