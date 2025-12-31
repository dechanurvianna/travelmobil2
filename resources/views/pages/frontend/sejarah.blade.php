@extends('layouts.frontend.app')

@section('title', 'Sejarah')

@section('content')

<style>
    /* ===== SECTION SEJARAH ===== */
    .sejarah {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 60px 80px;
        gap: 40px;
    }

    .sejarah .text {
        width: 45%;
    }

    .sejarah .text h2 {
        font-size: 32px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .sejarah .text p {
        line-height: 1.6;
        color: #555;
        text-align: justify;
    }

    .sejarah .images {
        width: 50%;
        position: relative;
        min-height: 500px;
    }

    .sejarah .images .img1 {
        width: 330px;
        position: absolute;
        top: 0;
        right: 0;
        border-radius: 12px;
    }

    .sejarah .images .img2 {
        width: 430px;
        position: absolute;
        top: 260px;
        right: 0;
        border-radius: 12px;
    }

    /* ===== FOOTER ===== */
    footer {
        background: #e3e3e3;
        padding: 60px 80px;
        margin-top: 60px;
    }

    footer .footer-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 50px;
        align-items: flex-start;
    }

    footer h3 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    footer p {
        font-size: 14px;
        margin: 4px 0;
        color: #444;
    }

    .footer-social i {
        font-size: 20px;
        margin-right: 12px;
        cursor: pointer;
    }

    /* Post Terbaru */
    .footer-post img {
        width: 110px;
        height: 80px;
        object-fit: cover;
        border-radius: 6px;
        margin-right: 10px;
        margin-bottom: 10px;
    }

    .footer-post {
        display: flex;
        flex-direction: column;
    }

    .footer-post .post-wrapper {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .footer-bottom {
        text-align: center;
        font-size: 12px;
        color: #666;
        margin-top: 40px;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .sejarah {
            flex-direction: column;
            padding: 40px 30px;
        }

        .sejarah .text,
        .sejarah .images {
            width: 100%;
        }

        footer .footer-grid {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .footer-post {
            align-items: center;
        }

        .footer-post .post-wrapper {
            justify-content: center;
        }
    }
</style>


<!-- ======== SECTION SEJARAH ======== -->
<section class="sejarah">

    <div class="text">
        <h2>Sejarah</h2>
        <p>
            Travel mobil bermula dari penggunaan kendaraan kecil sebagai angkutan alternatif
            pada tahun 1950–1970-an, kemudian berkembang menjadi layanan antar–jemput
            antar kota pada era 1980–1990-an dengan munculnya mobil MPV. Terus tumbuh pesat
            pada tahun 2000–2010-an berkat peningkatan infrastruktur jalan dan kenyamanan
            kendaraan, hingga akhirnya memasuki era digital sejak 2015 dengan sistem
            pemesanan online, GPS, dan layanan yang semakin fleksibel serta modern.
        </p>
    </div>

    <div class="images">
        <img class="img1"
             src="https://lh7-us.googleusercontent.com/DuwzplfSHzmhzKSZCv_XLIDSpXYhXCSX0vJQxlkBO9jo_SohUoB5-KpdrOsRd9wqgfNPLLACoODW2HO94TqR1GLhhf5MFkgj15DHVnQRjXGaqHKofgyyYTAlfqU-p4AEFFzluL75hYj5SgR9iH_z530"
             alt="mobil">

        <img class="img2"
             src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSiqr5Cx9IgLziFmyW165qkaBwZaI8flJ00RA&s"
             alt="bus">
    </div>

</section>


<!-- ======== FOOTER MEDIA SOSIAL ======== -->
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
