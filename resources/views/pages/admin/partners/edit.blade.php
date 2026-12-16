@extends('layouts.admin')

@section('title', 'Edit Mitra | Admin Verkoop')
@section('navbar-title', 'Edit Mitra')
@section('breadcrumb-items')
    <a href="{{ route('admin.partners.index') }}">Mitra</a>
    <i class="bi bi-chevron-right" aria-hidden="true"></i>
    <span aria-current="page">Edit</span>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-partners.css') }}">
@endpush

@section('content')
    <section class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">KEMITRAAN VERKOOP</span>
            <h1>Edit Mitra</h1>
            <p>Perbarui informasi {{ $partner->name }}.</p>
        </div>
    </section>

    @include('pages.admin.partners._form', [
        'formAction' => route('admin.partners.update', $partner),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin-partner-form.js') }}" defer></script>
@endpush
