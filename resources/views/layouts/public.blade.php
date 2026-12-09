
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'LaundryKu - Layanan Laundry')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #263445;
        }

        .navbar {
            background: white;
        }

        .navbar-brand {
            font-weight: 800;
            color: #087e8b !important;
            font-size: 25px;
        }

        .nav-link {
            font-weight: 500;
            color: #344054;
        }

        .nav-link:hover {
            color: #087e8b;
        }

        .btn-laundry {
            background: #087e8b;
            color: white;
            border-radius: 9px;
            padding: 11px 22px;
            font-weight: 600;
        }

        .btn-laundry:hover {
            background: #06636d;
            color: white;
        }

        .hero {
            background: linear-gradient(120deg, #e0f7fa, #effcfb);
            padding: 90px 0;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 800;
            color: #153b50;
        }

        .section-title {
            font-weight: 800;
            color: #153b50;
        }

        .service-card {
            border: none;
            border-radius: 16px;
            transition: .3s;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,.08);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            background: #e0f7fa;
            color: #087e8b;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        footer {
            background: #153b50;
            color: white;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 55px 0;
            }

            .hero h1 {
                font-size: 35px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>
</html>
