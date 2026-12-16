
<section class="category-section">

    <div class="category-container">

        <!-- Heading -->
        <div class="category-heading" data-aos="fade-up">
            <h2>{{ $homeInformation->get('categories-intro')?->title ?? 'Kategori Produk' }}</h2>
            <p>{{ $homeInformation->get('categories-intro')?->content ?? 'Temukan berbagai pilihan produk unggulan Verkoop HMJ Kesehatan yang tersedia dalam beragam kategori, mulai dari makanan, minuman, snack, hingga alat tulis untuk memenuhi kebutuhan sehari-hari.' }}</p>
        </div>

        <!-- Category Cards -->
        <div class="category-list" data-aos="fade-up">

            @forelse ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-card">
                    @if ($category->public_image_path)
                        <img
                            src="{{ asset($category->public_image_path) }}"
                            alt="{{ $category->name }}"
                            class="category-card-img">
                    @else
                        <span class="category-card-placeholder" aria-hidden="true">
                            <i class="bi {{ $category->icon ?: 'bi-grid' }}"></i>
                        </span>
                    @endif
                    <div class="category-card-content">
                        <div class="category-title">
                            <h3>{{ $category->name }}</h3>
                            @if ($category->icon)
                                <i class="bi {{ $category->icon }}"></i>
                            @endif
                        </div>
                        @if ($category->description)
                            <p>{{ $category->description }}</p>
                        @endif
                    </div>
                </a>
            @empty
                <p class="category-empty" role="status">Kategori produk belum tersedia.</p>
            @endforelse

        </div>

        <!-- Button -->
        <div class="category-footer" data-aos="fade-up">
            <a href="{{ route('products.index') }}" class="category-more">
                Lihat Selengkapnya
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

    </div>

</section>