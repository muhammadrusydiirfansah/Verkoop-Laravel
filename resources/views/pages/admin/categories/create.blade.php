@extends('layouts.admin')

@section('title', 'Tambah Kategori | Admin Verkoop')
@section('navbar-title', 'Tambah Kategori')
@section('breadcrumb-items')
    <a href="{{ route('admin.categories.index') }}">Kategori</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span aria-current="page">Tambah</span>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-categories.css') }}">
@endpush

@section('content')
    <section class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">KATALOG PRODUK</span>
            <h1>Tambah Kategori</h1>
            <p>Lengkapi informasi kategori yang akan digunakan pada katalog.</p>
        </div>
    </section>

    @include('pages.admin.categories._form', [
        'category' => $category,
        'imageUrl' => $imageUrl,
        'formAction' => route('admin.categories.store'),
        'formMethod' => 'POST',
        'submitLabel' => 'Simpan Kategori',
    ])
@endsection
