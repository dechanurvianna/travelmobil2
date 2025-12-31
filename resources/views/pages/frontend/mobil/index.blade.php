@extends('layouts.frontend.app')

@section('title', 'Daftar-Mobil')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #1a73e8;
            color: white;
            padding: 20px 40px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
        }

        .card-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .info {
            font-size: 14px;
            color: #555;
            margin-bottom: 6px;
        }

        .price {
            font-size: 16px;
            font-weight: bold;
            color: #1a73e8;
            margin-top: 10px;
        }

        .btn-detail {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 15px;
            background: #1a73e8;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-detail:hover {
            background: #1259b0;
        }
    </style>
</head>
<body>

    <div class="header">Daftar Mobil Travel</div>

    <div class="container">
        <div class="grid">
            <!-- Contoh Card Mobil -->
            <div class="card">
                <img src="https://auto2000.co.id/berita-dan-tips/_next/image?url=https%3A%2F%2Fastradigitaldigiroomuat.blob.core.windows.net%2Fstorage-uat-001%2Fjenis-mobil-avanza-dan-harganya.jpg&w=3840&q=75" alt="Mobil" />
                <div class="card-body">
                    <div class="card-title">Avanza</div>
                    <div class="info">Kapasitas: 12 Penumpang</div>
                    <div class="info">Rental Mobil : Lepas Kunci</div>
                    <div class="info">Bahan Bakar: Solar</div>
                    <div class="price">Rp 1.500.000 / Trip</div>
                     <a href="{{ route('pemesanan.create') }}" class="btn-detail">Booking</a>
                </div>
            </div>

            <div class="card">
                <img src="https://auto2000.co.id/berita-dan-tips/_next/image?url=https%3A%2F%2Fastradigitaldigiroomuat.blob.core.windows.net%2Fstorage-uat-001%2Fmobil-kecil-untuk-4-orang.jpg&w=3840&q=75" alt="Mobil" />
                <div class="card-body">
                    <div class="card-title">Toyota Avanza</div>
                    <div class="info">Kapasitas: 6 Penumpang</div>
                    <div class="info">Rental Mobil & Supir</div>
                    <div class="info">Bahan Bakar: Bensin</div>
                    <div class="price">Rp 750.000 / Trip</div>
                     <a href="{{ route('pemesanan.create') }}" class="btn-detail">Booking</a>
                </div>
            </div>
        </div>
    </div>
@endsection
