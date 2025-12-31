@extends('layouts.frontend.app')

@section('title', 'Pemesanan Berhasil')

@section('content')

<style>
    .success-wrapper {
        max-width: 600px;
        margin: 80px auto;
        background: #ffffff;
        padding: 50px 30px;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        text-align: center;
    }

    .success-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: #dcfce7;
        color: #16a34a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
    }

    .success-wrapper h1 {
        font-size: 28px;
        font-weight: 700;
        color: #15803d;
        margin-bottom: 10px;
    }

    .success-wrapper p {
        font-size: 16px;
        color: #4b5563;
        margin-bottom: 30px;
    }

    .btn-home {
        display: inline-block;
        background: #2563eb;
        color: #ffffff;
        padding: 12px 30px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-home:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
    }
</style>

<div class="success-wrapper">
    <div class="success-icon">✓</div>

    <h1>Pemesanan Berhasil</h1>

    <p>
        Terima kasih, pesanan kamu sudah kami terima.
    </p>

    <a href="{{ route('home') }}" class="btn-home">
        Kembali ke Beranda
    </a>
</div>

@endsection
