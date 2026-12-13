@extends('layouts.public')

@section('title', 'Produk | Verkoop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/produk.css') }}">
@endpush

@section('content')
    <section class="product-section">
        <div class="product-hero">
            <div class="product-container">
                <h1>Produk</h1>

                <form class="product-controls" method="GET" action="{{ route('products.index') }}">
                    <div class="product-search">
                        <button type="submit" aria-label="Cari produk">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </button>
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama produk"
                            autocomplete="off"
                            aria-label="Cari nama produk">
                    </div>

                    <label class="product-filter">
                        <select name="category" aria-label="Filter kategori produk" onchange="this.form.submit()">
                            <option value="">Semua Produk</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <i class="bi bi-sliders" aria-hidden="true"></i>
                    </label>
                </form>
            </div>
        </div>

        <div class="product-content">
            <div class="product-container">
                @if ($products->isNotEmpty())
                    <div class="product-grid">
                        @foreach ($products as $product)
                            <article class="product-card">
                                <div class="product-image">
                                    @if ($product->image_path)
                                        <img
                                            src="{{ asset($product->image_path) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy">
                                    @else
                                        <div class="product-image-placeholder">
                                            <i class="bi {{ $product->icon ?: 'bi-box-seam' }}" aria-hidden="true"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="product-information">
                                    <div class="product-name-row">
                                        <h3>{{ $product->name }}</h3>
                                        <i class="bi {{ $product->icon ?: 'bi-box-seam' }} product-category-icon" aria-hidden="true"></i>
                                    </div>
                                    <p class="product-price">Rp. {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <a class="product-detail-button" href="{{ route('products.show', $product) }}">
                                        Lihat Detail
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{ $products->onEachSide(2)->links('components.public.products.pagination') }}
                @else
                    <p class="product-empty" role="status">Produk yang kamu cari tidak ditemukan.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
