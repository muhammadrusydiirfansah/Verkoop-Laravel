@extends('layouts.public')

@section('title', $product->name.' | Detail Produk Verkoop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/detail.css') }}">
@endpush

@section('content')
    <section class="detail-section">
        <div class="detail-hero">
            <h1>Detail Produk</h1>
            <div class="detail-container">
                <a class="detail-back" href="{{ route('products.index') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Kembali
                </a>
            </div>
        </div>

        <div class="detail-content">
            <div class="detail-container">
                <article class="detail-product-card">
                    <div class="detail-product-image">
                        @if ($product->image_path)
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                        @else
                            <i class="bi {{ $product->icon ?: 'bi-box-seam' }}" aria-hidden="true"></i>
                        @endif
                    </div>

                    <div class="detail-product-information">
                        <span class="detail-product-status {{ $product->partner ? 'partner' : '' }}">
                            {{ $product->partner ? 'Produk Mitra' : 'Produk Kantin' }}
                        </span>
                        <h2>{{ $product->name }}</h2>
                        <p class="detail-product-price">Rp. {{ number_format($product->price, 0, ',', '.') }}</p>
                        @if ($product->description)
                            <p class="detail-product-description">{{ $product->description }}</p>
                        @endif

                        @if ($product->partner)
                            <div class="detail-partner">
                                <span>Mitra</span>
                                <strong>{{ $product->partner->name }}</strong>
                            </div>
                        @endif
                    </div>
                </article>

                <div class="related-heading">
                    <h2>Produk Lainnya</h2>
                    <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">
                        Lihat Selengkapnya <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>

                @if ($relatedProducts->isNotEmpty())
                    <div class="related-grid">
                        @foreach ($relatedProducts as $relatedProduct)
                            <article class="related-card">
                                <a
                                    class="related-image"
                                    href="{{ route('products.show', $relatedProduct) }}"
                                    aria-label="Lihat {{ $relatedProduct->name }}">
                                    @if ($relatedProduct->image_path)
                                        <img src="{{ asset($relatedProduct->image_path) }}" alt="{{ $relatedProduct->name }}" loading="lazy">
                                    @else
                                        <i class="bi {{ $relatedProduct->icon ?: 'bi-box-seam' }}" aria-hidden="true"></i>
                                    @endif
                                </a>
                                <div class="related-information">
                                    <div class="related-name-row">
                                        <h3>{{ $relatedProduct->name }}</h3>
                                        <i class="bi {{ $relatedProduct->icon ?: 'bi-box-seam' }}" aria-hidden="true"></i>
                                    </div>
                                    <p>Rp. {{ number_format($relatedProduct->price, 0, ',', '.') }}</p>
                                    <a class="related-detail-button" href="{{ route('products.show', $relatedProduct) }}">
                                        Lihat Detail
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p>Belum ada produk lain dalam kategori ini.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
