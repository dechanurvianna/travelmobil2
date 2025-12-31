<nav class="navbar">
    <div class="logo">CarGo <span class="light">Travel</span></div>

    <div class="menu">
        <a href="/">Home</a>
        <a href="{{ url('/') }}#profile">Profile</a>
        <a href="{{ url('/') }}#harga">Daftar Harga</a>

        <!-- Sudah benar dan bisa diklik -->
        <a href="{{ route('sejarah') }}">Sejarah</a>

        <a href="{{ route('contact.index') }}" class="contact">Contact</a>
    </div>
</nav>

<style>
/* smooth scroll */
html {
    scroll-behavior: smooth;
}

.navbar {
    width: 100%;
    padding: 15px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #ffffff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.navbar .logo {
    font-size: 1.6rem;
    font-weight: 700;
    color: #007bff;
}

.navbar .light {
    color: #333;
    font-weight: 400;
}

.navbar .menu {
    display: flex;
    gap: 30px;
}

.navbar .menu a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: 0.2s;
}

.navbar .menu a:hover {
    color: #007bff;
}

.navbar .menu .contact {
    padding: 8px 16px;
    background: #ff3b3b;
    color: #fff !important;
    border-radius: 6px;
    font-weight: 600;
}

.navbar .menu .contact:hover {
    background: #d62828;
}

/* supaya navbar tidak nutup section saat scroll */
section {
    scroll-margin-top: 90px;
}
</style>
