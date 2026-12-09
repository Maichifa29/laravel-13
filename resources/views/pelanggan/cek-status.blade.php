
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cek Status Cucian - LaundryKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --navy: #0B1F3A;
            --navy-light: #142F50;
            --sapphire: #1E4F82;
            --blue: #326FA8;
            --ice: #A8C9EA;
            --pearl: #F4F7FC;
            --silver: #DCE5EF;
            --text: #52647A;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background:
                radial-gradient(circle at top right, #E1ECF8, transparent 35%),
                var(--pearl);
            color: var(--navy);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar-laundry {
            background: var(--navy);
            padding: 13px 0;
            box-shadow: 0 5px 20px rgba(11,31,58,.12);
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            object-fit: contain;
            background: white;
            padding: 3px;
            border-radius: 10px;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 21px;
        }

        /* HEADER */
        .page-header {
            text-align: center;
            padding: 55px 15px 30px;
        }

        .page-label {
            display: inline-block;
            background: #E4EFFA;
            color: var(--sapphire);
            border-radius: 30px;
            padding: 8px 17px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .page-header h1 {
            font-size: clamp(27px, 4vw, 36px);
            font-weight: 800;
            color: var(--navy);
            margin-top: 17px;
        }

        .page-header p {
            color: var(--text);
            max-width: 500px;
            margin: 12px auto 0;
            line-height: 1.8;
        }

        /* MAIN CARD */
        .main-card {
            background: white;
            border: 1px solid #E3EAF2;
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(11,31,58,.08);
            overflow: hidden;
        }

        .card-heading {
            background: linear-gradient(135deg, #0B1F3A, #1E4F82);
            color: white;
            padding: 25px;
        }

        .card-heading h5 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-heading p {
            color: #D5E4F4;
            font-size: 13px;
            margin: 0;
        }

        .search-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .card-content {
            padding: 30px;
        }

        /* FORM */
        .form-label {
            color: var(--navy);
            font-weight: 650;
            font-size: 14px;
        }

        .form-control {
            border: 1px solid #DCE5EF;
            border-radius: 11px;
            padding: 13px 15px;
            color: var(--navy);
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(50,111,168,.12);
        }

        .input-group-text {
            background: #EDF3FA;
            border-color: #DCE5EF;
            color: var(--sapphire);
            border-radius: 11px 0 0 11px;
        }

        .input-group .form-control {
            border-radius: 0 11px 11px 0;
        }

        .btn-search {
            background: linear-gradient(135deg, #1E4F82, #326FA8);
            color: white;
            border: none;
            border-radius: 11px;
            padding: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-search:hover {
            background: var(--navy);
            color: white;
            transform: translateY(-2px);
        }

        /* RESULT */
        .result-heading {
            color: var(--navy);
            font-weight: 800;
            border-bottom: 1px solid var(--silver);
            padding-bottom: 15px;
        }

        .result-table {
            margin-bottom: 0;
        }

        .result-table td {
            padding: 12px 5px;
            vertical-align: middle;
            font-size: 14px;
        }

        .result-table td:first-child {
            color: var(--text);
            width: 42%;
        }

        .result-table td:last-child {
            color: var(--navy);
            font-weight: 600;
        }

        .status-panel {
            background: linear-gradient(135deg, #EDF4FB, #F8FBFF);
            border: 1px solid #DCE8F5;
            border-radius: 15px;
            padding: 23px;
            text-align: center;
        }

        .status-panel p {
            color: var(--text);
            font-size: 13px;
            margin-bottom: 12px;
        }

        .status-badge {
            display: inline-block;
            background: var(--sapphire);
            color: white;
            border-radius: 30px;
            padding: 10px 22px;
            font-size: 14px;
            font-weight: 700;
        }

        /* FOOTER */
        .back-link {
            color: var(--sapphire);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--navy);
        }

        .page-footer {
            color: #8191A5;
            font-size: 12px;
            text-align: center;
            padding: 30px 15px;
        }

        @media(max-width: 576px) {
            .page-header {
                padding-top: 40px;
            }

            .card-content {
                padding: 22px 18px;
            }

            .result-table td {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-laundry">
    <div class="container">

        <a href="{{ route('public.beranda') }}"
           class="navbar-brand d-flex align-items-center gap-2">

            <img src="{{ asset('logo-laundryku.png') }}"
                 alt="Logo LaundryKu"
                 class="brand-logo">

            LaundryKu
        </a>

        <a href="{{ route('public.beranda') }}"
           class="btn btn-outline-light btn-sm rounded-3">
            <i class="bi bi-house-door me-1"></i>
            Beranda
        </a>

    </div>
</nav>


{{-- HEADER --}}
<div class="page-header">

    <span class="page-label">
        <i class="bi bi-stars me-1"></i>
        CUSTOMER SERVICE
    </span>

    <h1>Cek Status Cucian Anda</h1>

    <p>
        Pantau perkembangan cucian Anda dengan mudah.
        Masukkan kode transaksi dan nomor telepon
        yang terdaftar untuk melihat status terbaru.
    </p>

</div>


{{-- CONTENT --}}
<div class="container pb-5">

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="main-card">

                {{-- CARD HEADER --}}
                <div class="card-heading">

                    <div class="d-flex align-items-center gap-3">

                        <div class="search-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <div>
                            <h5>Pelacakan Cucian</h5>

                            <p>
                                Masukkan informasi transaksi Anda
                            </p>
                        </div>

                    </div>

                </div>


                <div class="card-content">

                    {{-- ERROR --}}
                    @if ($errors->has('cek_status'))
                        <div class="alert alert-danger rounded-3">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            {{ $errors->first('cek_status') }}
                        </div>
                    @endif

                    @if (!$errors->has('cek_status') && $errors->any())
                        <div class="alert alert-danger rounded-3">
                            {{ $errors->first() }}
                        </div>
                    @endif


                    {{-- FORM --}}
                    <form action="{{ route('public.cek-status.cek') }}"
                          method="POST">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label">
                                <i class="bi bi-receipt me-1"></i>
                                Kode Transaksi
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-upc-scan"></i>
                                </span>

                                <input type="text"
                                       name="kode_transaksi"
                                       class="form-control"
                                       value="{{ old('kode_transaksi') }}"
                                       placeholder="Masukkan kode transaksi"
                                       required>

                            </div>

                        </div>


                        <div class="mb-4">

                            <label class="form-label">
                                <i class="bi bi-telephone me-1"></i>
                                Nomor Telepon
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-phone"></i>
                                </span>

                                <input type="text"
                                       name="no_telepon"
                                       class="form-control"
                                       value="{{ old('no_telepon') }}"
                                       placeholder="Masukkan nomor telepon terdaftar"
                                       required>

                            </div>

                        </div>


                        <button type="submit"
                                class="btn btn-search w-100">

                            <i class="bi bi-search me-2"></i>
                            Cek Status Cucian

                        </button>

                    </form>


                    {{-- HASIL TRANSAKSI --}}
                    @isset($transaksi)

                        <hr class="my-4">

                        <h5 class="result-heading mb-3">
                            <i class="bi bi-clipboard-check me-2"></i>
                            Informasi Transaksi
                        </h5>


                        <div class="table-responsive">

                            <table class="table table-borderless result-table">

                                <tr>
                                    <td>Kode Transaksi</td>
                                    <td>
                                        {{ $transaksi->kode_transaksi }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>Nama Pelanggan</td>
                                    <td>
                                        {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>Layanan</td>
                                    <td>
                                        {{ $transaksi->layanan->nama_layanan ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>Tanggal Masuk</td>
                                    <td>
                                        {{ $transaksi->tanggal_masuk ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>Estimasi Selesai</td>
                                    <td>
                                        {{ $transaksi->tanggal_selesai ?? '-' }}
                                    </td>
                                </tr>

                            </table>

                        </div>


                        <div class="status-panel mt-4">

                            <p>
                                <i class="bi bi-info-circle me-1"></i>
                                STATUS CUCIAN SAAT INI
                            </p>

                            <span class="status-badge">
                                <i class="bi bi-arrow-repeat me-1"></i>
                                {{ $transaksi->status_transaksi }}
                            </span>

                        </div>

                    @endisset

                </div>

            </div>


            {{-- KEMBALI --}}
            <div class="text-center mt-4">

                <a href="{{ route('public.beranda') }}"
                   class="back-link">

                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali ke Halaman Utama

                </a>

            </div>

        </div>
    </div>

</div>


{{-- FOOTER --}}
<footer class="page-footer">

    <div class="fw-bold mb-1">
        LaundryKu
    </div>

    <div>
        Fresh Clothes, Better Days.
    </div>

    <div class="mt-2">
        &copy; {{ date('Y') }} LaundryKu. All Rights Reserved.
    </div>

</footer>

</body>
</html>
