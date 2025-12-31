@extends('layouts.frontend.app')

@push('styles')
<style>
    /* ====================== HERO SECTION ====================== */
    .hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 80px 10%;
        background: #f5f7fa;
        min-height: 80vh;
    }

    .hero-text {
        max-width: 500px;
    }

    .hero-text h1 {
        font-size: 3.5rem;
        font-weight: 700;
        color: #222;
    }

    .hero-text p {
        margin: 20px 0;
        font-size: 1.1rem;
        line-height: 1.6;
        color: #555;
    }

    .btn-order {
        padding: 12px 28px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        cursor: pointer;
        transition: .3s;
    }

    .btn-order:hover {
        background: #0056b3;
    }

    .hero-image img {
        width: 480px;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
        100% { transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .hero {
            flex-direction: column;
            text-align: center;
        }
        .hero-image img {
            width: 300px;
            margin-top: 20px;
        }
    }

    /* ====================== RENTAL SECTION ====================== */
    .section-rental {
        padding: 80px 10%;
        background: #ffffff;
    }

    .content-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 60px;
        max-width: 1200px;
        margin: auto;
    }

    .cars {
    position: relative;
    width: 400px;
    height: 320px; /* PENTING: kasih tinggi */
}


    .car {
        width: 100%;
        object-fit: contain;
    }

    .car-top {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 2;
    }

    .car-bottom {
    width: 85%;
    position: absolute;
    top: 140px; /* NAIK */
    left: 20px;
    width: 90%;
    opacity: 0.9;
}


    .text-content {
        max-width: 550px;
    }

    .text-content h2 {
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: #1a1a1a;
    }

    .text-content p {
        font-size: 0.95rem;
        color: #555;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .btn-blue {
        display: inline-block;
        padding: 12px 26px;
        background: #007bff;
        color: white;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        transition: .3s;
    }

    .btn-blue:hover {
        background: #0056b3;
    }

    @media (max-width: 900px) {
        .content-wrapper {
            flex-direction: column;
            text-align: center;
        }

        .cars {
            width: 280px;
             height: 260px;
        }

        .car-bottom {
            top: 120px;
            left: 10px;
        }

        .text-content {
            margin-top: 100px;
        }
    }

    /* ====================== TRIPS SECTION ====================== */
    .trips-section {
        background: #e9f3ff;
        padding: 60px 80px;
        border-radius: 10px;
        margin: 40px auto 80px auto;
    }

    .trips-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 50px;
    }

    .trips-image img {
        width: 360px;
        border-radius: 10px;
    }

    .trips-text h2 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .trips-options {
        display: flex;
        align-items: center;
        background: white;
        padding: 18px 25px;
        border-radius: 8px;
        margin-top: 25px;
        gap: 40px;
        font-size: 14px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .trips-options div {
        text-align: center;
    }

    .btn-primary {
        background: #1f6feb;
        color: white;
        border: none;
        padding: 8px 22px;
        border-radius: 5px;
        margin-top: 20px;
        cursor: pointer;
    }

    /* ====================== CONTACT SECTION ====================== */
    .contact-section {
        background: #ffffff;
        padding: 60px 80px;
        margin: 20px auto 80px auto;
        border-radius: 10px;
    }

    .contact-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a2142;
        margin-bottom: 10px;
    }

    .contact-subtitle {
        font-size: 18px;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .contact-desc {
        max-width: 620px;
        color: #555;
        font-size: 14px;
        line-height: 1.6;
    }

   /* SEWA MOBIL */
    .section-title {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        color: #1a2142;
        margin-top: 60px;
        margin-bottom: 6px;
    }

    .section-subtitle {
        text-align: center;
        font-size: 14px;
        color: #555;
        margin-bottom: 40px;
    }

    .cars-container {
        display: flex;
        justify-content: center;
        gap: 30px;
        padding: 20px 40px;
        flex-wrap: wrap;
    }

    .car-card {
        width: 290px;
        background: #fff;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        border: 1px solid #e4e7ff;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }

    .car-card img {
        width: 180px;
        height: auto;
        margin-bottom: 10px;
    }

    .car-name {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #1a2142;
    }

    .car-rating {
        color: #ffb400;
        font-size: 16px;
        margin-bottom: 10px;
    }

    .car-price-title {
        font-size: 14px;
        text-align: left;
        margin-bottom: -8px;
        color: #333;
    }

    .car-price {
        font-size: 22px;
        font-weight: 700;
        text-align: left;
        margin: 10px 0 18px 0;
    }

    .car-trip {
        display: flex;
        justify-content: space-between;
        background: #f4f4f4;
        padding: 10px 14px;
        border-radius: 6px;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-sewa {
        display: block;
        background: #2b6ef2;
        color: #fff;
        border-radius: 30px;
        padding: 10px 0;
        margin-top: 15px;
        font-weight: 600;
        transition: 0.2s;
        text-decoration: none;
    }

    .btn-sewa:hover {
        background: #1d54c7;
    }

    /* ====================== PARTNERS ====================== */
.partners-section {
    background: #eeeeee;
    padding: 40px;
    margin-top: 60px;
    border-radius: 10px;
}

.partners-title {
    text-align: center;
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #1a2142;
}

.partners-wrapper {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}

.partner-card {
    background: #fff;
    width: 200px;
    height: 100px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}

.partner-card img {
    max-width: 150px;
    max-height: 70px;
    object-fit: contain;
}

/* ====================== FOOTER ====================== */
.footer {
    background: #eaeaea; /* abu-abu */
    padding: 60px 40px 30px 40px;
    margin-top: 60px;
}

.footer h4 {
    font-size: 16px;
    font-weight: 700;
    color: #1a2142;
}

.footer p {
    font-size: 14px;
    color: #444;
    line-height: 1.6;
}

.footer span {
    cursor: pointer;
}
</style>
@endpush


@section('content')

{{-- ====================== HERO ====================== --}}
<section class="hero">
    @if($heroes->count() > 0)
        @foreach($heroes as $hero)
            <div class="hero-text">
                <h1>{{ $hero->title }}</h1>
                <p>{{ $hero->description ?? 'Selamat datang di CarGoTravel.' }}</p>
            </div>

            <div class="hero-image">
                @if($hero->photo)
                    <img src="{{ asset('storage/'.$hero->photo) }}" alt="{{ $hero->title }}">
                @else
                    <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjWXnnU86dbGE-LdaO-3ltTMLzeIvpI2iIEOrxkJVPUMpVj1K5ZImN1cLS2DOTO1QQdxteLk9mZZYkgAbldc6bW8q6vILwUfEWmIT0PgXZWsfYRqzw2oP2mYkviRlur_yy9V_xXuUXETfgW_QGKVIPMt65fxK_OZxtYesUz-RdHxG_wMGpOU1U_Oestf_4/s1238/mobil%20travel%20door%20to%20door.jpg" alt="Mobil Travel">
                @endif
            </div>
        @endforeach
    @else
        <div class="hero-text">
            <h1>CarGoTravel.</h1>
            <p>
                "Layanan travel dan sewa mobil terpercaya untuk perjalanan bisnis, keluarga, dan wisata.
                Kami menyediakan armada yang nyaman, driver berpengalaman, serta pelayanan terbaik."
            </p>
        </div>

        <div class="hero-image">
            <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjWXnnU86dbGE-LdaO-3ltTMLzeIvpI2iIEOrxkJVPUMpVj1K5ZImN1cLS2DOTO1QQdxteLk9mZZYkgAbldc6bW8q6vILwUfEWmIT0PgXZWsfYRqzw2oP2mYkviRlur_yy9V_xXuUXETfgW_QGKVIPMt65fxK_OZxtYesUz-RdHxG_wMGpOU1U_Oestf_4/s1238/mobil%20travel%20door%20to%20door.jpg" alt="Mobil Travel">
        </div>
    @endif
</section>


{{-- ====================== PROFILE ====================== --}}
<section id="profile">
    <div class="content-wrapper">

        <div class="cars">
            <img src="https://statik.tempo.co/data/2021/08/09/id_1041394/1041394_720.jpg" class="car car-top" alt="">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRVHg8Kp3U40aawoUhYhRSKsqtjtyMiD_vig&s" class="car car-bottom" alt="">
        </div>

        <div class="text-content">
            <h2>Jasa Rental/Sewa Mobil Harian Terdekat di Bandung</h2>
            <p>
                Menyewakan berbagai macam pilihan mobil harian, bulanan & kontrak. Unit bersih, nyaman dan selalu di-maintenance.
            </p>
            <p>
                Tim kami siap memberikan pelayanan terbaik untuk perjalanan wisata, dinas, hingga kebutuhan personal.
            </p>

        </div>

    </div>
</section>


{{-- ====================== RENTAL ====================== --}}
<section class="trips-section">
    <div class="trips-container">

        <div class="trips-image">
            <img src="https://auto2000.co.id/mobil-baru-toyota/_next/image?url=https%3A%2F%2Ftsoimageprod.azureedge.net%2Fstatic-content%2Fprod%2F360degview%2FAGYA_2023%2FExterior_360%2Fagya_gray.png&w=1920&q=75" alt="Mobil">
        </div>

        <div class="trips-text">
            <h2>Rental Populer Hari Ini</h2>
            <p>Booking sekarang juga dan dapatkan harga spesial!</p>

            <div class="trips-options">
                <div>
                    <img src="https://png.pngtree.com/png-vector/20190507/ourmid/pngtree-vector-car-icon-png-image_1024782.jpg" width="28">
                    <p><strong>Rental Mobil</strong><br>Lepas Kunci</p>
                </div>

                <div>
                    <img src="https://png.pngtree.com/png-vector/20190507/ourmid/pngtree-vector-car-icon-png-image_1024782.jpg" width="28">
                    <p><strong>Rental Mobil</strong><br>& Supir</p>
                </div>
            </div>

            <a href="{{ route('mobil.index') }}" class="btn-primary" style="display:inline-block;">
    Lihat Mobil
</a>

        </div>

    </div>
</section>


{{-- ====================== CONTACT ====================== --}}
<section class="contact-section">
    <h2 class="contact-title">Hubungi Kami Sekarang!!</h2>
    <p class="contact-subtitle">Sewa Mobil Harian Bandung</p>

    <p class="contact-desc">
        Hubungi admin kami untuk mendapatkan informasi lebih lengkap dan
        diskusikan kebutuhan mobil Anda bersama kami.
    </p>

    <!-- ======================= SEWA MOBIL DI BAWAH CONTACT ======================= -->
    <section id="harga">
<h2 class="section-title">Sewa Mobil Aman & Nyaman</h2>
<p class="section-subtitle">"Temani perjalanan terbaik Anda, dari harian hingga wisata."</p>

<div class="cars-container">

    {{-- CARD 1 --}}
    <div class="car-card">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRVHg8Kp3U40aawoUhYhRSKsqtjtyMiD_vig&s" alt="Avanza">
        <div class="car-name">AVANZA</div>
        <div class="car-rating">★★★★★</div>

        <p class="car-price-title">Harga</p>
        <div class="car-price">350K/Hari</div>

        <div class="car-trip"><span>Supir dalam kota</span><span>200K</span></div>
        <div class="car-trip"><span>Supir luar kota</span><span>250K</span></div>

        <a class="btn-sewa" href="{{ route('sewa.index') }}">
            >>SEWA MOBIL
    </a>
</button>

    </div>

    {{-- CARD 2 --}}
    <div class="car-card">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQWJndJ81aKecx6QsThHXKm288E_JuIM-exXg&s" alt="Brio">
        <div class="car-name">BRIO</div>
        <div class="car-rating">★★★★★</div>

        <p class="car-price-title">Harga</p>
        <div class="car-price">350K/Hari</div>

        <div class="car-trip"><span>Supir dalam kota</span><span>200K</span></div>
        <div class="car-trip"><span>Supir luar kota</span><span>250K</span></div>

      <a class="btn-sewa" href="{{ route('sewa.index') }}">
            >>SEWA MOBIL
    </a>
</button>

    </div>

    {{-- CARD 3 --}}
    <div class="car-card">
        <img src="https://dsoodysseusstprod.blob.core.windows.net/strapi-media/assets/360_Daihatsu_Gran_Max_Blind_Van_07_6fee6c1d9b.png" alt="BlindVan">
        <div class="car-name">BLINDVAN</div>
        <div class="car-rating">★★★★★</div>

        <p class="car-price-title">Harga</p>
        <div class="car-price">350K/Hari</div>

        <div class="car-trip"><span>Supir dalam kota</span><span>200K</span></div>
        <div class="car-trip"><span>Supir luar kota</span><span>250K</span></div>

        <a class="btn-sewa" href="{{ route('sewa.index') }}">
            >>SEWA MOBIL
    </a>
</section>
</button>

    </div>

</div>

{{-- ======================= GALLERY ======================= --}}
    <div style="
    max-width:1200px;
    margin:auto;
    background:#f0f0f0;              /* WARNA ABU-ABU */
    border-radius:10px;
    padding:40px;
    margin-top:60px;
">

    <h2 style="
        text-align:center;
        font-size:24px;
        font-weight:700;
        margin-bottom:20px;
        color:#1a2142;
    ">
        GALLERY
    </h2>

    <div style="
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:20px;
">
            {{-- Foto contoh --}}
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjWOq0kn58Kh8_GKauqlS9Z2em13_EjZ4Zjg&s" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRL8MaIBm4bRYALwU2HMMqMl1jq7kR7YLxlzQ&s" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTTVLQfnth_R8u1YNZAJg-UZ6zlbfsLiUbrDA&s" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">
            <img src="https://www.acc.co.id/api/download/rte%2Farticle%2Fckeditor%2Fimage-doc-1756809965912-0.webp" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">
            <img src="https://www.mobilsuzukilombok.com/wp-content/uploads/2021/04/Blindvan-1OKE.jpg" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">

            <img src="https://dealermobilhondabanjarmasin.com/wp-content/uploads/2018/09/All-New-brio-Banjarmasin.png" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">
            <img src="https://blog.ibid.astra.co.id/_next/image?url=https%3A%2F%2Fimages-dev.ibid.astra.co.id%2Fcms-image%2F2025-02-17%2F6_6_mobil_travel_f73561e858.webp&w=3840&q=75" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">
            <img src="https://auto2000.co.id/berita-dan-tips/_next/image?url=https%3A%2F%2Fastradigitaldigiroomuat.blob.core.windows.net%2Fstorage-uat-001%2Fmobil-offroad.jpg&w=3840&q=75" style="width:100%; height:170px; object-fit:cover; border-radius:8px; border:2px solid #ddd;">
        </div>
    </div>

    <div class="partners-wrapper">

        <div class="partner-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRJ40gRfs6ayo-qwis5F6oB4ALWqBit9Lib8g&s" alt="Partner 1">
        </div>

        <div class="partner-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQDEoEqxbuf7crHev1PuuvVtyrlkrsuRpTDMQ&s" alt="Partner 2">
        </div>

        <div class="partner-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQKpYYR2bTKgZS33_7-eWkkdOHMtRfLIu50qg&s" alt="Partner 3">
        </div>

        <div class="partner-card">
            <img src="https://jayawangitrans.com/upload/post/besar/travel-banyuwangi-semarang-88296.jpg" alt="Partner 4">
        </div>

    </div>

    <!-- ======== FOOTER MEDIA SOSIAL ======== -->
<footer class="footer">
    <div style="max-width:1200px; margin:auto; display:flex; gap:60px; justify-content:space-between;">

        {{-- COL 1 --}}
        <div style="width:25%;">
            <img src="/path-logo.png" style="width:120px; margin-bottom:15px">

            <p style="font-size:14px; color:#a1a0a0;">
                ©2025 CarGo Travel All Rights Reserved.<br>
                Published by<br>
                www.CarGoTravel.com
            </p>

            <div style="margin-top:15px; display:flex; gap:10px;">

    <a href="#" title="Facebook">
        <img src="https://i.pinimg.com/474x/25/ea/59/25ea5941311b06c6cec08f99bf5d72a5.jpg?nii=t"
             alt="Facebook"
             style="width:36px;height:36px;">
    </a>

    <a href="#" title="Twitter">
        <img src="https://i.pinimg.com/736x/39/8c/25/398c25a4436e5b8ca72f141084cdc66e.jpg"
             alt="Twitter"
             style="width:36px;height:36px;">
    </a>

    <a href="#" title="Instagram">
        <img src="https://img.freepik.com/psd-premium/logo-aplikasi-instagram_23-2151544088.jpg"
             alt="Instagram"
             style="width:36px;height:36px;">
    </a>

    <a href="#" title="LinkedIn">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733561.png"
             alt="LinkedIn"
             style="width:36px;height:36px;">
    </a>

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

</section>

@endsection
