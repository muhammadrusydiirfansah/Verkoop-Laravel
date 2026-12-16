@php
    $footerBrand = isset($homeInformation) ? $homeInformation->get('site-brand') : null;
    $footerDescription = isset($homeInformation)
        ? ($homeInformation->get('footer-description')?->content ?? 'Program Kantin Jurusan Kesehatan Politeknik Negeri Jember, Menyediakan informasi produk, mitra, dan layanan Verkoop untuk memudahkan mahasiswa dan mitra mendapatkan informasi yang dibutuhkan.')
        : 'Program Kantin Jurusan Kesehatan Politeknik Negeri Jember, Menyediakan informasi produk, mitra, dan layanan Verkoop untuk memudahkan mahasiswa dan mitra mendapatkan informasi yang dibutuhkan.';
    $footerCopyright = isset($homeInformation)
        ? ($homeInformation->get('footer-copyright')?->content ?? 'All rights reserved')
        : 'All rights reserved';
    $footerContacts = isset($homepageContacts)
        ? $homepageContacts->reject(fn ($contact) => $contact->slug === 'contact-whatsapp')
        : collect();
@endphp

<footer class="main-footer">
    <div class="footer-container">
        <div class="footer-brand">
            <a class="brand" href="{{ route('home') }}">
                <img alt="Logo Verkoop" src="{{ asset('assets/images/logo.png') }}">
                <div class="brand-text">
                    <span class="brand-name">{{ $footerBrand?->label ?? 'Verkoop' }}</span>
                    <span class="brand-tagline">{{ $footerBrand?->title ?? 'Kantin Jurusan Kesehatan' }}</span>
                </div>
            </a>
            <p>{{ $footerDescription }}</p>
        </div>

        <div class="footer-navigation">
            <div class="footer-nav-column">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('home') }}#tentang">Tentang Kami</a>
                <a href="{{ route('home') }}#kategori">Kategori Produk</a>
                <a href="{{ route('home') }}#struktur">Struktur Organisasi</a>
            </div>
            <div class="footer-nav-column">
                <a href="{{ route('schedules.index') }}">Jadwal Penjaga</a>
                <a href="{{ route('products.index') }}">Produk</a>
                <a href="{{ route('consignment.index') }}">Alur Penitipan Produk</a>
            </div>
        </div>

        <div class="footer-contact">
            @forelse ($footerContacts as $contact)
                <a href="{{ $contact->public_url }}" @if (str_starts_with($contact->public_url, 'https://')) target="_blank" rel="noopener noreferrer" @endif>
                    @if ($contact->icon)
                        <i class="bi {{ $contact->icon }}"></i>
                    @endif
                    <span>{{ $contact->label }}</span>
                </a>
            @empty
                <a href="https://www.youtube.com/@hmjkesehatanpolije2026" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-youtube"></i>
                    <span>@hmjkesehatanpolije2026</span>
                </a>
                <a href="https://www.tiktok.com/@hmjkesehatan.polije" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-tiktok"></i>
                    <span>@hmjkesehatan.polije</span>
                </a>
                <a href="https://www.instagram.com/kwu.hmjkesehatan/" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-instagram"></i>
                    <span>@kwu.hmjkesehatan</span>
                </a>
                <a href="mailto:hmj.kesehatan@polije.ac.id">
                    <i class="bi bi-envelope"></i>
                    <span>hmj.kesehatan@polije.ac.id</span>
                </a>
            @endforelse
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 &middot; {{ $footerBrand?->label ?? 'Verkoop' }} &middot; {{ $footerCopyright }}</p>
    </div>
</footer>