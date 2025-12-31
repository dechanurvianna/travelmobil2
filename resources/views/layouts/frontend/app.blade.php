<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarGoTravel</title>

    {{-- CSS LANGSUNG DI SINI --}}
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
        }

        main {
            min-height: 70vh;
        }

        /* NAVBAR */
        nav {
            width: 100%;
            padding: 15px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        /* LOGO warna biru */
        nav .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #007bff; /* biru jelas */
            letter-spacing: 0.5px;
        }

        /* MENU */
        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: .2s;
        }

        nav ul li a:hover {
            color: #007bff;
        }

        /* FOOTER */
        footer {
            background: #111827;
            color: white;
            text-align: center;
            padding: 25px 0;
            margin-top: 40px;
        }

        footer p {
            font-size: 14px;
            opacity: .8;
        }
    </style>

    @stack('styles') {{-- untuk CSS tambahan dari halaman --}}
</head>

<body>

    @include('layouts.frontend.navbar')

    <main>
        @yield('content')
    </main>

    @include('layouts.frontend.footer')

</body>
</html>
