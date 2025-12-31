@extends('layouts.frontend.app')

@section('title', 'Pemesanan')

@section('content')

<style>
    .form-wrapper {
        max-width: 650px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .form-wrapper h2 {
        margin-bottom: 20px;
        font-size: 26px;
        font-weight: 600;
    }
    label {
        font-weight: 500;
        margin-bottom: 5px;
        display: block;
    }
    input, select, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    button {
        width: 100%;
        background: #2563eb;
        border: none;
        color: #fff;
        padding: 12px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #1d4ed8;
    }

    .text-error {
        color: red;
        font-size: 14px;
        margin-top: -10px;
        margin-bottom: 10px;
    }
</style>

<div class="form-wrapper">
    <h2>Pemesanan</h2>

    @if ($errors->any())
    <div style="color:red; margin-bottom:15px">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

   <form action="{{ route('pemesanan.store') }}" method="POST">
    @csrf

    <label>Nama:</label>
    <input type="text" name="nama" required>

    <label>WhatsApp:</label>
   <input type="text" name="wa" placeholder="Contoh: 081234567890" required>

    <label>Tanggal Berangkat:</label>
    <input type="date" name="tanggal_berangkat" required>

    <label>Tujuan:</label>
    <input type="text" name="tujuan" required>

    <label>Rute:</label>
    <input type="text" name="rute" required>

    <label>Jumlah Penumpang:</label>
    <input type="number" name="jumlah_penumpang" min="1" required>

    <label>Mobil:</label>
    <input type="text" name="mobil" required>

    <button type="submit">Kirim Booking</button>
</form>

</div>

@endsection
