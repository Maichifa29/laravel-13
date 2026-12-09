
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Administrator - LaundryKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #0B1F3A;
            --navy-light: #142F50;
            --sapphire: #1E4F82;
            --blue: #326FA8;
            --ice: #A8C9EA;
            --pearl: #F4F7FC;
            --silver: #DCE5EF;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(168,201,234,.25), transparent 35%),
                linear-gradient(135deg, #08172D, #163E70, #326FA8);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            pointer-events: none;
        }

        body::before {
            width: 350px;
            height: 350px;
            top: -130px;
            right: -100px;
        }

        body::after {
            width: 250px;
            height: 250px;
            bottom: -100px;
            left: -80px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 980px;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0,0,0,.28);
            position: relative;
            z-index: 1;
        }

        /* PANEL KIRI */
        .login-info {
            background: linear-gradient(145deg, var(--navy), var(--sapphire));
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-info::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -120px;
            top: -100px;
        }

        .login-info::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%;
            left: -100px;
            bottom: -100px;
        }

        .brand-logo {
            width: 150px;
            height: 150px;
            background: white;
            border-radius: 25px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            box-shadow: 0 12px 30px rgba(0,0,0,.18);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-info h1 {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: .5px;
            margin-bottom: 12px;
        }

        .login-info p {
            color: #DCEBFA;
            line-height: 1.8;
            font-size: 14px;
            max-width: 350px;
        }

        .info-line {
            width: 65px;
            height: 4px;
            background: var(--ice);
            border-radius: 10px;
            margin: 15px 0 22px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 17px;
            color: #EAF3FC;
            font-size: 14px;
        }

        .feature-item i {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.13);
            border-radius: 10px;
            color: var(--ice);
            font-size: 17px;
        }

        /* PANEL KANAN */
        .login-form-panel {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading .badge-admin {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 30px;
            background: #EAF2FC;
            color: var(--sapphire);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .form-heading h3 {
            color: var(--navy);
            font-weight: 800;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: #718096;
            font-size: 14px;
            margin: 0;
        }

        .form-label {
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-group {
            border: 1px solid var(--silver);
            border-radius: 12px;
            overflow: hidden;
            transition: .25s;
            background: #fff;
        }

        .input-group:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(50,111,168,.10);
        }

        .input-group-text {
            border: none;
            background: #F4F7FC;
            color: var(--sapphire);
            padding-left: 15px;
            padding-right: 13px;
        }

        .input-group .form-control {
            border: none;
            box-shadow: none;
            padding: 13px 12px;
            font-size: 14px;
        }

        .password-toggle {
            border: none;
            background: #F4F7FC;
            color: var(--sapphire);
            padding: 0 15px;
        }

        .remember-label {
            color: #64748B;
            font-size: 13px;
        }

        .form-check-input:checked {
            background-color: var(--sapphire);
            border-color: var(--sapphire);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--sapphire), var(--blue));
            color: white;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .3px;
            box-shadow: 0 8px 18px rgba(30,79,130,.22);
            transition: .25s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, var(--navy), var(--sapphire));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(30,79,130,.3);
        }

        .login-footer {
            border-top: 1px solid #EDF1F6;
            margin-top: 35px;
            padding-top: 20px;
            text-align: center;
            color: #94A3B8;
            font-size: 11px;
            line-height: 1.8;
        }

        .alert {
            border-radius: 11px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .login-info {
                padding: 30px 25px;
                text-align: center;
                align-items: center;
            }

            .brand-logo {
                width: 105px;
                height: 105px;
                margin-bottom: 18px;
            }

            .login-info h1 {
                font-size: 27px;
            }

            .login-info p {
                margin-bottom: 0;
            }

            .info-line {
                margin: 12px auto 15px;
            }

            .feature-item {
                display: none;
            }

            .login-form-panel {
                padding: 35px 25px;
            }

            .form-heading h3 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- PANEL INFORMASI -->
    <div class="login-info">

        <div class="brand-logo">
            <img src="{{ asset('logo-laundryku.png') }}"
                 alt="Logo LaundryKu">
        </div>

        <h1>LaundryKu</h1>

        <div class="info-line"></div>

        <p>
            Sistem Informasi Manajemen Laundry.
            Kelola pelanggan, layanan, transaksi,
            pembayaran, dan operasional laundry
            dengan lebih mudah dan terorganisir.
        </p>

        <div class="feature-item">
            <i class="bi bi-people-fill"></i>
            <span>Manajemen Data Pelanggan</span>
        </div>

        <div class="feature-item">
            <i class="bi bi-receipt-cutoff"></i>
            <span>Pengelolaan Transaksi dan Pembayaran</span>
        </div>

        <div class="feature-item">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Informasi dan Laporan Laundry</span>
        </div>

    </div>

    <!-- PANEL LOGIN -->
    <div class="login-form-panel">

        <div class="form-heading">

            <span class="badge-admin">
                <i class="bi bi-shield-lock-fill me-1"></i>
                AREA ADMINISTRATOR
            </span>

            <h3>Selamat Datang!</h3>

            <p>
                Silakan masuk menggunakan akun administrator Anda.
            </p>

        </div>

        {{-- Pesan berhasil logout --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Pesan kesalahan login --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <!-- USERNAME -->
            <div class="mb-4">

                <label class="form-label">
                    Username Administrator
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person-fill"></i>
                    </span>

                    <input type="text"
                           name="username"
                           class="form-control"
                           value="{{ old('username') }}"
                           placeholder="Masukkan username"
                           autocomplete="username"
                           required
                           autofocus>
                </div>

            </div>

            <!-- PASSWORD -->
            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </span>

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>

                </div>

            </div>

            <!-- INGAT SAYA -->
            <div class="form-check mb-4">

                <input type="checkbox"
                       name="remember"
                       value="1"
                       class="form-check-input"
                       id="remember">

                <label class="form-check-label remember-label"
                       for="remember">
                    Ingat saya
                </label>

            </div>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Masuk ke Dashboard
            </button>

        </form>

        <div class="login-footer">
            &copy; {{ date('Y') }} <strong>LaundryKu</strong>
            <br>
            Sistem Informasi Manajemen Laundry
            <br>
            <i class="bi bi-shield-check me-1"></i>
            Halaman khusus administrator
        </div>

    </div>

</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        }
    });
</script>

</body>
</html>
