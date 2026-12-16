@extends('layouts.public')

@section('title', ($homeInformation->get('site-brand')?->label ?? 'Verkoop').' | '.($homeInformation->get('site-brand')?->title ?? 'Kantin Jurusan Kesehatan'))
@section('html-class', 'home-page')
@section('body-class', 'home-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/banner.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/tentang.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/kategori.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/struktur.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mitra.css') }}">
@endpush

@section('content')
    <div id="banner">
        @include('components.public.home.banner')
    </div>

    <div id="tentang">
        @include('components.public.home.tentang')
    </div>

    <div id="kategori">
        @include('components.public.home.kategori')
    </div>

    <div id="struktur">
        @include('components.public.home.struktur')
    </div>

    <div id="mitra">
        @include('components.public.home.mitra')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/banner.js') }}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('assets/js/index.js') }}"></script>
@endpush
