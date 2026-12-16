<header class="main-header">
    <div class="header-info">
        <div class="header-info-container">
            <div class="info-item">
                <i class="bi bi-clock"></i>
                <span>{{ isset($homeInformation) ? ($homeInformation->get('site-operating-hours')?->content ?? 'Senin – Jumat | 07.00 – 15.00 WIB') : 'Senin – Jumat | 07.00 – 15.00 WIB' }}</span>
            </div>
            <div class="info-item">
                <i class="bi bi-geo-alt-fill"></i>
                <span>{{ isset($homeInformation) ? ($homeInformation->get('site-location')?->content ?? 'Kantin Jurusan Kesehatan, Politeknik Negeri Jember') : 'Kantin Jurusan Kesehatan, Politeknik Negeri Jember' }}</span>
            </div>
        </div>
    </div>

    <div class="header-container">
        <a class="brand" href="{{ route('home') }}">
            <img alt="Logo Verkoop" class="logo-light"
                src="{{ asset('assets/images/logoputih.png') }}">
            <img alt="Logo Verkoop" class="logo-dark" src="{{ asset('assets/images/logo.png') }}">
            <div class="brand-teks">
                <span class="brand-name">{{ isset($homeInformation) ? ($homeInformation->get('site-brand')?->label ?? 'Verkoop') : 'Verkoop' }}</span>
                <span class="brand-tagline">{{ isset($homeInformation) ? ($homeInformation->get('site-brand')?->title ?? 'Kantin Jurusan Kesehatan') : 'Kantin Jurusan Kesehatan' }}</span>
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
                    <a href="{{ route('schedules.index') }}" @if (request()->routeIs('schedules.index')) aria-current="page" @endif>
                        Jadwal Penjaga
                    </a>
                </li>
                <li>
                    <a href="{{ route('products.index') }}" @if (request()->routeIs('products.*')) aria-current="page" @endif>
                        Produk
                    </a>
                </li>
                <li>
                    <a href="{{ route('consignment.index') }}" @if (request()->routeIs('consignment.index')) aria-current="page" @endif>
                        Alur Penitipan Produk
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>