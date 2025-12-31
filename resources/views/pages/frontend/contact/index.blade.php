@extends('layouts.frontend.app')

@section('title', 'Hubungi Kami')

@section('content')

{{-- ======================= CSS KHUSUS CONTACT ======================= --}}
<style>
    .contact-container {
        background: #E8F3FF;
        padding: 60px 20px;
    }

    .contact-card {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .contact-card input,
    .contact-card textarea {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #d0d7e2;
        font-size: 15px;
        outline: none;
    }

    .contact-btn {
        background: #2563eb;
        color: white;
        padding: 10px 22px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 16px;
        transition: 0.2s;
    }

    .contact-btn:hover {
        background: #1e4ec9;
    }

    .contact-info-box {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .contact-icon {
        background: #2563eb;
        padding: 12px;
        color: white;
        border-radius: 50%;
        font-size: 18px;
    }

    @media (max-width: 768px) {
        .contact-card {
            grid-template-columns: 1fr;
        }
    }

    /* FOOTER */
    .footer {
        background: #8f8989;
        padding: 50px 0;
        font-family: Arial;
    }
</style>
{{-- ======================= END CSS ======================= --}}

<!-- ======================= CONTACT SECTION ======================= -->
<div class="contact-container">
    <div class="contact-card">

        <div>

            <form action="#" method="POST">
                @csrf

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <input type="email" name="email" placeholder="Email">
                    <input type="text" name="name" placeholder="Name">
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <input type="text" name="subject" placeholder="Subject">
                    <input type="text" name="number" placeholder="Number">
                </div>

                <textarea name="message" rows="5" placeholder="Message"></textarea>

                <button type="submit" class="contact-btn mt-4">
                    Kirim
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 12l12-8v16L6 12z" />
                    </svg>
                </button>
            </form>
        </div>

        <div>
            <h1 class="text-2xl font-semibold mb-4">Hubungi Kami</h1>

            <div class="space-y-4">

                <div class="contact-info-box">
                    <div class="contact-icon">📞</div>
                    <p>087812466539</p>
                </div>

                <div class="contact-info-box">
                    <div class="contact-icon">✉️</div>
                    <p>CarGoTravel123@gmail.com</p>
                </div>

                <div class="contact-info-box">
                    <div class="contact-icon">📍</div>
                    <p>Jl. Gatot Subroto No. 45, Bandung, Jawa Barat</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ======================= FOOTER ======================= -->
<footer class="footer">
    <div style="max-width:1200px; margin:auto; display:flex; gap:60px; justify-content:space-between;">

        {{-- COL 1 --}}
        <div style="width:25%;">
            <img src="/path-logo.png" style="width:120px; margin-bottom:15px">

            <p style="font-size:14px; color:#555;">
                ©2025 CarGo Travel All Rights Reserved.<br>
                Published by<br>
                www.CarGoTravel.com
            </p>

            <div style="margin-top:15px; display:flex; gap:10px;">
                <span style="padding:8px; background:#ddd; border-radius:50%; color:#000;">F</span>
                <span style="padding:8px; background:#ddd; border-radius:50%; color:#000;">T</span>
                <span style="padding:8px; background:#ddd; border-radius:50%; color:#000;">I</span>
                <span style="padding:8px; background:#ddd; border-radius:50%; color:#000;">L</span>
            </div>
        </div>

        {{-- COL 2 --}}
        <div style="width:25%;">
            <h4 style="margin-bottom:12px;">Kontak</h4>

            <p>📞 Phone 1 : 087823451257</p>
            <p>📞 Phone 2 : 082234157698</p>
            <p>👨‍💼 Admin 1 : 087823451257</p>
            <p>👨‍💼 Admin 2 : 082234157698</p>
            <p>✉️ DewiIkhtiarni@gmail.com</p>
        </div>

        {{-- COL 3 --}}
        <div style="width:25%;">
            <h4 style="margin-bottom:12px;">Alamat</h4>
            <p>📍 Jl. Gatot Subroto No. 45, Bandung, Jawa Barat</p>
        </div>

        {{-- COL 4 --}}
        <div style="width:25%;">
            <h4 style="margin-bottom:12px;">Post Terbaru</h4>

            <img src="https://cdn.rri.co.id/berita/Banjarmasin/o/1712882382033-IMG_4385/3301zppfv1jeh07.jpeg" style="width:120px; border-radius:6px; margin-bottom:10px;">
            <img src="https://eltranstravel.com/wp-content/uploads/2021/08/travel-semarang-penjaringan.jpg" style="width:120px; border-radius:6px;">
        </div>

    </div>

    <div style="text-align:center; padding-top:30px; font-size:12px; color:#777;">
        Design and Developed by Uideck Built with Lindy UI Kit. Distributed by ThemeWagon
    </div>
</footer>


@endsection
