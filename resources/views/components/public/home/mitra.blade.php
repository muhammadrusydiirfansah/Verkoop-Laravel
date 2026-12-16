<section class="partner-section" data-aos="fade">

    <div class="partner-container">

        <div class="partner-content">

            <div class="partner-text">

                <span class="partner-label">
                    <i class="bi {{ $homeInformation->get('partners-cta')?->icon ?? 'bi-megaphone' }}"></i>
                    {{ $homeInformation->get('partners-cta')?->label ?? 'Peluang Wirausaha Mahasiswa' }}
                </span>

                <h2>
                    {{ $homeInformation->get('partners-cta')?->title ?? 'Mari Menjadi Mitra Kantin Verkoop, Titipkan Produk Anda di Sini!' }}
                </h2>

                <p>
                    {{ $homeInformation->get('partners-cta')?->content ?? 'Kami membuka kemitraan konsinyasi bagi seluruh mahasiswa dan civitas akademika Jurusan Kesehatan Polije, maupun masyarakat umum dengan alur seleksi yang mudah, higienis, serta laporan penjualan transparan.' }}
                </p>

                <div class="partner-list" aria-label="Mitra aktif Verkoop">
                    @forelse ($partners as $partner)
                        <div class="partner-chip">
                            @if ($partner->public_image_path)
                                <img src="{{ asset($partner->public_image_path) }}" alt="" class="partner-logo">
                            @else
                                <span class="partner-logo-fallback" aria-hidden="true">
                                    <i class="bi bi-shop"></i>
                                </span>
                            @endif
                            <span>{{ $partner->name }}</span>
                        </div>
                    @empty
                        <p class="partner-empty" role="status">Informasi mitra belum tersedia.</p>
                    @endforelse
                </div>

            </div>

            <a href="{{ route('consignment.index') }}" class="partner-button">

                <i class="bi bi-journal-text"></i>

                <span>Alur Penitipan</span>

            </a>

        </div>

    </div>

</section>