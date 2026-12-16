<section class="hero-banner">

    <div class="hero-container">

        <div class="hero-description">

            <div class="hero-badges">
                @forelse ($heroBadges as $badge)
                    <span>
                        @if ($badge->icon)
                            <i class="bi {{ $badge->icon }}"></i>
                        @endif
                        {{ $badge->label }}
                    </span>
                @empty
                    <span><i class="bi bi-shop"></i>Kantin KWU HMJ Kesehatan</span>
                    <span><i class="bi bi-patch-check"></i>Program Kerja Resmi HMJ Kesehatan</span>
                @endforelse
            </div>

            <h1>
                {{ $heroTitleFirstLine }}
                @if ($heroTitleSecondLine)
                    <br>{{ $heroTitleSecondLine }}
                @endif
            </h1>

            <p>
                {{ $homeInformation->get('home-hero')?->content ?? 'Verkoop HMJ Kesehatan merupakan salah satu program kerja yang berada di bawah naungan Himpunan Mahasiswa Jurusan (HMJ) Kesehatan. Program kerja ini bertujuan untuk memberikan motivasi dan pengalaman kepada mahasiswa dalam mengembangkan potensi diri di bidang kewirausahaan.' }}
                <span class="hero-background-badge">
                    @if ($homeInformation->get('home-hero-background-label')?->icon)
                        <i class="bi {{ $homeInformation->get('home-hero-background-label')->icon }}"></i>
                    @endif
                    {{ $homeInformation->get('home-hero-background-label')?->label ?? 'Latar Belakang' }}
                </span>
            </p>

            <div class="hero-buttons">
                <a href="#tentang" class="hero-button">
                    Tentang Kami
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <a href="{{ route('consignment.index') }}" class="hero-button">
                    <i class="bi bi-journal-text"></i>
                    Alur Penitipan
                </a>
            </div>

        </div>

        <div class="hero-showcase">

            <div class="showcase-card">

                @forelse ($banners as $banner)
                    <div class="showcase-slide {{ $loop->first ? 'active' : '' }}">
                        @if ($banner->public_image_path)
                            <img
                                src="{{ asset($banner->public_image_path) }}"
                                alt="{{ $banner->image_alt ?: $banner->title }}"
                                class="showcase-image">
                        @else
                            <div class="showcase-image showcase-image-placeholder" aria-hidden="true">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif

                        <div class="showcase-content">
                            @if ($banner->badge)
                                <span class="showcase-badge">
                                    <i class="bi bi-shield-check"></i>
                                    {{ $banner->badge }}
                                </span>
                            @endif

                            <h2>{{ $banner->title }}</h2>

                            @if ($banner->description)
                                <p>{{ $banner->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="showcase-slide active">
                        <div class="showcase-image showcase-image-placeholder" aria-hidden="true">
                            <i class="bi bi-shop-window"></i>
                        </div>
                        <div class="showcase-content">
                            <span class="showcase-badge"><i class="bi bi-shop"></i>Verkoop</span>
                            <h2>Informasi banner belum tersedia</h2>
                        </div>
                    </div>
                @endforelse

                <button class="showcase-arrow prev" type="button" aria-label="Slide sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <button class="showcase-arrow next" type="button" aria-label="Slide berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>

            </div>

            <div class="showcase-indicators">
                @forelse ($banners as $banner)
                    <button class="{{ $loop->first ? 'active' : '' }}" type="button" aria-label="Slide {{ $loop->iteration }}"></button>
                @empty
                    <button class="active" type="button" aria-label="Slide 1"></button>
                @endforelse
            </div>

        </div>

    </div>

    @if ($statistics->isNotEmpty())
        <div class="hero-statistics" data-aos="fade-up">
            @foreach ($statistics as $statistic)
                <div class="stat-item">
                    <div class="stat-icon">
                        @if ($statistic->icon)
                            <i class="bi {{ $statistic->icon }}"></i>
                        @endif
                    </div>
                    <div>
                        <h3>{{ $statistic->homepage_display_value }}</h3>
                        <p>{{ $statistic->label }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</section>