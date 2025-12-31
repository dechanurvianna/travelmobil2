<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Dashboard Admin')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background: #1e3a8a;
            padding-top: 20px;
        }
        .sidebar h4 {
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .sidebar a {
            color: #e5e7eb;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            font-size: 15px;
            transition: 0.2s;
        }
        .sidebar a i {
            width: 22px;
            text-align: center;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        .sidebar a.active {
            background: rgba(255,255,255,0.25);
            color: #fff;
            font-weight: 600;
        }

        /* Content */
        .content {
            margin-left: 240px;
            padding: 25px;
        }

        /* Login khusus */
        .login-card {
            background: #2c2c2c;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            margin-top: 10vh;
            color: #fff;
        }
        .form-control {
            background: #3a3a3a;
            border: 1px solid #555;
            color: #fff;
        }
        .form-control:focus {
            background: #3a3a3a;
            border-color: #007bff;
            box-shadow: none;
        }
        .btn-primary {
            background: #007bff;
            border: none;
        }
    </style>
</head>
<body>

{{-- Sidebar hanya tampil kalau user login --}}
@if(auth()->check())
<div class="sidebar">
    <h4 class="text-center text-white mb-4">🚗 CargoTravel</h4>

    <a href="/admin/dashboard" class="active"><i class="fa fa-home"></i><span class="ms-2">Dashboard</span></a>
    <a href="/admin/hero"><i class="fa fa-car"></i><span class="ms-2">Hero</span></a>
    <a href="/admin/profile"><i class="fa fa-user"></i><span class="ms-2">Profile</span></a>
    <a href="/admin/rental-mobil"><i class="fa fa-book"></i><span class="ms-2">Rental Mobil</span></a>
    <a href="/admin/Hubungi-Kami"><i class="fa fa-money-bill"></i><span class="ms-2">Hubungi Kami</span></a>
    <a href="/admin/daftar-harga"><i class="fa fa-cog"></i><span class="ms-2">Daftar Harga</span></a>
    <a href="/admin/gallery"><i class="fa fa-cog"></i><span class="ms-2">Gallery</span></a>
    <a href="/admin/partner"><i class="fa fa-cog"></i><span class="ms-2">Partner</span></a>
    <a href="/admin/sejarah"><i class="fa fa-cog"></i><span class="ms-2">Sejarah</span></a>
    <a href="/admin/contact-us"><i class="fa fa-cog"></i><span class="ms-2">Contact Us</span></a>
    <a href="/admin/laporan"><i class="fa fa-cog"></i><span class="ms-2">Laporan</span></a>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100 mt-3"><i class="fa fa-sign-out-alt"></i> Logout</button>
    </form>
</div>
@endif

{{-- Content --}}
<div class="{{ auth()->check() ? 'content' : '' }}">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@stack('scripts')
</body>
</html>