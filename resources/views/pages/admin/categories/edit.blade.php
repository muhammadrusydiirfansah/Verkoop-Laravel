@extends('layouts.admin')

@section('title', 'Edit Kategori | Admin Verkoop')
@section('navbar-title', 'Edit Kategori')
@section('breadcrumb-items')
    <a href="{{ route('admin.categories.index') }}">Kategori</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span aria-current="page">Edit</span>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-categories.css') }}">
@endpush

@section('content')
    <section class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">KATALOG PRODUK</span>
            <h1>Edit Kategori</h1>
            <p>Perbarui informasi kategori {{ $category->name }}.</p>
        </div>
    </section>

    @include('pages.admin.categories._form', [
        'category' => $category,
        'imageUrl' => $imageUrl,
        'formAction' => route('admin.categories.update', $category),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
