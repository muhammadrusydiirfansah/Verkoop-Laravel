<header class="main-header">
    <div class="header-info">
        <div class="header-info-container">
            <div class="info-item">
                <i class="bi bi-clock"></i>
                <span>Senin – Jumat | 07.00 – 15.00 WIB</span>
            </div>
            <div class="info-item">
                <i class="bi bi-geo-alt-fill"></i>
                <span>Kantin Jurusan Kesehatan, Politeknik Negeri Jember</span>
            </div>
        </div>
    </div>

    <div class="header-container">
        <a class="brand" href="{{ route('home') }}">
            <img alt="Logo Verkoop" class="logo-light"
                src="{{ asset('assets/images/logoputih.png') }}">
            <img alt="Logo Verkoop" class="logo-dark" src="{{ asset('assets/images/logo.png') }}">
            <div class="brand-teks">
                <span class="brand-name">Verkoop</span>
                <span class="brand-tagline">Kantin Jurusan Kesehatan</span>
            </div>
        </a>

        <button class="nav-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="main-navigation"
            aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        <nav class="main-nav" id="main-navigation">
            <ul>
                <li>
                    <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ url('/jadwal-penjaga') }}" @if (request()->is('jadwal-penjaga')) aria-current="page" @endif>
                        Jadwal Penjaga
                    </a>
                </li>
                <li>
                    <a href="{{ url('/produk') }}" @if (request()->is('produk', 'produk/*')) aria-current="page" @endif>
                        Produk
                    </a>
                </li>
                <li>
                    <a href="{{ url('/alur-penitipan') }}" @if (request()->is('alur-penitipan')) aria-current="page" @endif>
                        Alur Penitipan Produk
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>