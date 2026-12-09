<!DOCTYPE html>
<html lang="id">

@php
    $pengaturanLogo = \App\Models\Pengaturan::first();

    $namaUsaha = $pengaturanLogo?->nama_usaha ?? 'LaundryKu';

    $logoUsaha = $pengaturanLogo?->logo
        ? asset('storage/' . $pengaturanLogo->logo)
        : null;
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - {{ $namaUsaha }}</title>

    {{-- FAVICON LOGO LAUNDRY --}}
    @if($logoUsaha)
        <link rel="icon" type="image/png"
              href="{{ $logoUsaha }}?v={{ time() }}">
        <link rel="shortcut icon" type="image/png"
              href="{{ $logoUsaha }}?v={{ time() }}">
    @endif

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #172554;
            color: white;
            padding: 20px 15px;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 8px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 20px;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 4px;
        }

        .brand .brand-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: #172554;
            border-radius: 8px;
            font-size: 25px;
        }

        .brand span {
            font-size: 18px;
            font-weight: bold;
        }

        .menu-title {
            font-size: 11px;
            color: #a5b4fc;
            text-transform: uppercase;
            margin: 20px 10px 8px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dbeafe;
            text-decoration: none;
            padding: 11px 12px;
            border-radius: 7px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            padding: 17px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h5 {
            margin: 0;
            font-weight: bold;
            color: #172554;
        }

        .admin-dropdown {
            border: 1px solid #e5e7eb;
            background: white;
            padding: 8px 14px;
            border-radius: 9px;
            color: #172554;
            font-weight: 600;
        }

        .admin-dropdown:hover {
            background: #f1f5f9;
        }

        .dropdown-menu {
            min-width: 210px;
            border-radius: 10px;
        }

        .content {
            padding: 25px;
            flex: 1;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .footer {
            background: white;
            border-top: 1px solid #e5e7eb;
            padding: 15px 25px;
            color: #6b7280;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .brand {
                justify-content: center;
                padding: 10px 0 20px;
            }

            .brand span,
            .menu-title,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 12px 5px;
            }

            .sidebar a i {
                font-size: 21px;
            }

            .main-content {
                margin-left: 70px;
            }

            .content {
                padding: 15px;
            }

            .topbar {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">

            @if($logoUsaha)
                <img src="{{ $logoUsaha }}" alt="Logo {{ $namaUsaha }}">
            @else
                <div class="brand-icon">
                    <i class="bi bi-droplet-fill"></i>
                </div>
            @endif

            <span>{{ $namaUsaha }}</span>

        </div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('pelanggan.index') }}"
           class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Data Pelanggan</span>
        </a>

        <a href="{{ route('layanan.index') }}"
           class="{{ request()->routeIs('layanan.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Data Layanan</span>
        </a>

        <a href="{{ route('transaksi.index') }}"
           class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Transaksi Laundry</span>
        </a>

        <a href="{{ route('pembayaran.index') }}"
           class="{{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i>
            <span>Pembayaran</span>
        </a>

        <div class="menu-title">Laporan dan Pengaturan</div>

        <a href="{{ route('laporan.index') }}"
           class="{{ request()->is('laporan*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan</span>
        </a>

        <a href="{{ route('pengaturan.index') }}"
           class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Pengaturan Aplikasi</span>
        </a>

    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        <header class="topbar">

            <h5>@yield('page-heading', 'Dashboard')</h5>

            {{-- DROPDOWN ADMINISTRATOR --}}
            <div class="dropdown">

                <button class="admin-dropdown dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                    <i class="bi bi-person-circle me-2"></i>

                    {{ Auth::user()->name ?? 'Administrator' }}

                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                    <li>
                        <span class="dropdown-item-text small text-secondary">
                            Akun Administrator
                        </span>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="dropdown-item text-danger">

                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout

                            </button>

                        </form>
                    </li>

                </ul>

            </div>

        </header>

        <section class="content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </section>

        <footer class="footer">
            &copy; {{ date('Y') }} {{ $namaUsaha }}.
            Sistem Informasi Manajemen Laundry.
        </footer>

    </main>

    {{-- BOOTSTRAP JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
