@extends('layouts.admin')

@section('title', 'Tambah Mitra | Admin Verkoop')
@section('navbar-title', 'Tambah Mitra')
@section('breadcrumb-items')
    <a href="{{ route('admin.partners.index') }}">Mitra</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span aria-current="page">Tambah</span>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-partners.css') }}">
@endpush

@section('content')
    <section class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">KEMITRAAN VERKOOP</span>
            <h1>Tambah Mitra</h1>
            <p>Lengkapi informasi mitra yang akan dikelola Verkoop.</p>
        </div>
    </section>

    @include('pages.admin.partners._form', [
        'formAction' => route('admin.partners.store'),
        'formMethod' => 'POST',
        'submitLabel' => 'Simpan Mitra',
    ])
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin-partner-form.js') }}" defer></script>
@endpush
