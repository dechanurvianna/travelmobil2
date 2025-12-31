@extends('layouts.frontend.app')

@section('title', 'sewa')

@push('styles')
<style>
    .booking-container {
        max-width: 700px;
        margin: 40px auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        text-align: center;
    }

    .booking-container img {
        width: 280px;
        margin-bottom: 20px;
        border-radius: 10px;
    }

    .form-group {
        text-align: left;
        margin-top: 15px;
    }

    input, select {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-top: 5px;
        font-size: 15px;
    }

    .btn-submit {
        margin-top: 25px;
        background: #1a73e8;
        color: white;
        border: none;
        padding: 15px;
        width: 100%;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #1458ad;
    }
</style>
@endpush

@section('content')

<div class="booking-container">

    {{-- GAMBAR PAKAI LINK GOOGLE --}}
    <img
        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRVHg8Kp3U40aawoUhYhRSKsqtjtyMiD_vig&s"
        alt=" Mobil Sewa "
    >

    {{-- HARGA SEDERHANA --}}
    <h2>Harga: 400k / hari</h2>

    <p>Supir Dalam Kota: 200k</p>
    <p>Supir Luar Kota: 250k</p>

    <h3 style="margin-top: 30px; text-align:left;">Pemesanan</h3>

    <form action="{{ route('sewa.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>No Whatsapp</label>
            <input type="text" name="wa" required>
        </div>

        <div class="form-group">
            <label>Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" required>
        </div>

        <div class="form-group">
            <label>Tujuan</label>
            <input type="text" name="rute" required>
        </div>

        <div class="form-group">
            <label>Jumlah Penumpang</label>
            <select name="penumpang" required>
                <option value="">Pilih</option>
                <option>1 Orang</option>
                <option>2 Orang</option>
                <option>3 Orang</option>
                <option>4 Orang</option>
                <option>5 Orang</option>
                <option>6 Orang</option>
            </select>
        </div>

        <div class="form-group">
            <label>Durasi Sewa</label>
            <select name="durasi" required>
                <option value="">Pilih</option>
                <option>12 Jam</option>
                <option>24 Jam</option>
                <option>2 Hari</option>
                <option>3 Hari</option>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Supir</label>
            <select name="supir" required>
                <option value="">Pilih</option>
                <option>Dalam Kota</option>
                <option>Luar Kota</option>
            </select>
        </div>

       <button type="submit" class="btn-submit">
        >> SEWA SEKARANG
    </button>
    </form>
</div>

@endsection
