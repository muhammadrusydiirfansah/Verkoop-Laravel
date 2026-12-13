@extends('layouts.public')

@section('title', 'Alur Penitipan | Verkoop')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/alur.css') }}">
@endpush

@section('content')
    <section class="flow-section">
        <div class="flow-hero">
            <div class="flow-container">
                <h1>{{ $introduction?->title ?? 'Alur Penitipan' }}</h1>
                <p>
                    {{ $introduction?->content ?? 'Panduan lengkap dan transparan bagi mahasiswa atau mitra umum yang ingin menitipkan produk kuliner maupun merchandise di Kantin Verkoop HMJ Kesehatan.' }}
                </p>
            </div>
        </div>

        <div class="flow-content">
            <div class="flow-container">
                <div class="flow-list">
                    @forelse ($steps as $step)
                        <article class="flow-card">
                            <div class="flow-icon">
                                <i class="bi {{ $step->icon ?: 'bi-check-circle' }}" aria-hidden="true"></i>
                            </div>

                            <div class="flow-information">
                                @if ($step->label)
                                    <span class="flow-label">{{ $step->label }}</span>
                                @endif
                                @if ($step->title)
                                    <h2>{{ $step->title }}</h2>
                                @endif
                                @if ($step->content)
                                    <p>{{ $step->content }}</p>
                                @endif
                            </div>

                            @if ($step->image_path || $step->slug === 'consignment-step-2')
                                <div class="flow-qr">
                                    <img
                                        src="{{ asset($step->image_path ?: 'assets/images/alur/qr-code.png') }}"
                                        alt="QR code {{ $step->title ?: 'formulir penitipan produk' }}"
                                        loading="lazy">
                                </div>
                            @endif
                        </article>
                    @empty
                        <p class="flow-empty" role="status">Informasi alur penitipan belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="criteria-section">
        <div class="criteria-container">
            @if ($criteriaHeading)
                <div class="criteria-heading">
                    <span class="criteria-label">
                        @if ($criteriaHeading->icon)
                            <i class="bi {{ $criteriaHeading->icon }}" aria-hidden="true"></i>
                        @endif
                        {{ $criteriaHeading->label }}
                    </span>
                    <h2>{{ $criteriaHeading->title }}</h2>
                </div>
            @endif

            <div class="criteria-list">
                @forelse ($criteria as $criterion)
                    <article class="criteria-card">
                        <p>{{ $criterion->content }}</p>
                    </article>
                @empty
                    <p class="criteria-empty" role="status">Kriteria produk belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
