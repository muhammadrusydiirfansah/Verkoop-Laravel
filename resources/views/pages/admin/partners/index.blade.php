@extends('layouts.admin')

@section('title', 'Mitra | Admin Verkoop')
@section('navbar-title', 'Mitra')
@section('breadcrumb', 'Mitra')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-partners.css') }}">
@endpush

@section('content')
    <section class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">KEMITRAAN VERKOOP</span>
            <h1>Manajemen Mitra</h1>
            <p>Kelola informasi mitra dan produk yang terhubung dengannya.</p>
        </div>
        <a class="admin-button admin-button-primary" href="{{ route('admin.partners.create') }}">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Mitra
        </a>
    </section>

    <section class="partner-panel">
        <form class="partner-filters" method="GET" action="{{ route('admin.partners.index') }}">
            <label class="partner-search">
                <span class="partner-sr-only">Cari nama mitra</span>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    maxlength="100"
                    placeholder="Cari nama mitra"
                    autocomplete="off">
            </label>

            <label class="partner-status-filter">
                <span class="partner-sr-only">Filter status mitra</span>
                <select name="status">
                    <option value="">Semua status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </select>
            </label>

            <button class="admin-button admin-button-secondary" type="submit">Terapkan</button>
            @if (request()->filled('search') || request()->filled('status'))
                <a class="partner-reset-link" href="{{ route('admin.partners.index') }}">Reset filter</a>
            @endif
        </form>

        @if ($partners->isEmpty())
            <div class="partner-empty-state">
                <span class="partner-empty-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                @if (request()->filled('search') || request()->filled('status'))
                    <h2>Mitra tidak ditemukan</h2>
                    <p>Coba ubah kata pencarian atau filter status.</p>
                    <a href="{{ route('admin.partners.index') }}">Hapus filter</a>
                @else
                    <h2>Belum ada mitra</h2>
                    <p>Tambahkan informasi mitra untuk ditampilkan pada homepage Verkoop.</p>
                    <a class="admin-button admin-button-primary" href="{{ route('admin.partners.create') }}">
                        Tambah Mitra
                    </a>
                @endif
            </div>
        @else
            <div class="partner-table-wrap">
                <table class="partner-table">
                    <thead>
                        <tr>
                            <th scope="col">Mitra</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Kontak &amp; Website</th>
                            <th scope="col">Produk</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="partner-sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($partners as $partner)
                            @php
                                $confirmMessage = $partner->products_count > 0
                                    ? "Hapus mitra {$partner->name}? {$partner->products_count} produk akan tetap ada, tetapi hubungannya dengan mitra ini akan dilepas."
                                    : "Hapus mitra {$partner->name}? Tindakan ini tidak dapat dibatalkan.";
                            @endphp
                            <tr>
                                <td data-label="Mitra">
                                    <div class="partner-identity">
                                        @if ($partner->admin_logo_url)
                                            <img
                                                class="partner-logo"
                                                src="{{ $partner->admin_logo_url }}"
                                                alt="{{ $partner->name }}"
                                                loading="lazy">
                                        @else
                                            <span class="partner-logo partner-logo-placeholder" aria-hidden="true">
                                                <i class="bi bi-shop"></i>
                                            </span>
                                        @endif
                                        <span class="partner-name-copy">
                                            <strong>{{ $partner->name }}</strong>
                                            <small>{{ $partner->slug }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Deskripsi">
                                    <span class="partner-description">
                                        {{ $partner->description ? \Illuminate\Support\Str::limit($partner->description, 90) : '—' }}
                                    </span>
                                </td>
                                <td data-label="Kontak &amp; Website">
                                    <div class="partner-contact">
                                        <span>{{ $partner->contact ?: 'Kontak belum diisi' }}</span>
                                        @if ($partner->admin_website_url)
                                            <a href="{{ $partner->admin_website_url }}" target="_blank" rel="noopener noreferrer">
                                                {{ \Illuminate\Support\Str::limit($partner->url, 34) }}
                                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                            </a>
                                        @elseif ($partner->url)
                                            <span class="partner-invalid-url">Website tidak valid</span>
                                        @else
                                            <span>Website belum diisi</span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Produk">{{ number_format($partner->products_count) }}</td>
                                <td data-label="Status">
                                    <span class="partner-status {{ $partner->is_active ? 'is-active' : 'is-inactive' }}">
                                        {{ $partner->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td data-label="Aksi">
                                    <div class="partner-row-actions">
                                        <a
                                            class="partner-icon-action"
                                            href="{{ route('admin.partners.edit', $partner) }}"
                                            aria-label="Edit mitra {{ $partner->name }}"
                                            title="Edit mitra">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.partners.status', $partner) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                class="partner-icon-action"
                                                type="submit"
                                                aria-label="{{ $partner->is_active ? 'Nonaktifkan' : 'Aktifkan' }} mitra {{ $partner->name }}"
                                                title="{{ $partner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="bi {{ $partner->is_active ? 'bi-eye-slash' : 'bi-eye' }}" aria-hidden="true"></i>
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.partners.destroy', $partner) }}"
                                            data-confirm="{{ $confirmMessage }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="partner-icon-action is-danger"
                                                type="submit"
                                                aria-label="Hapus mitra {{ $partner->name }}"
                                                title="Hapus mitra">
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="partner-pagination">
                <span>
                    Menampilkan {{ $partners->firstItem() }}–{{ $partners->lastItem() }}
                    dari {{ $partners->total() }} mitra
                </span>
                {{ $partners->onEachSide(1)->links() }}
            </div>
        @endif
    </section>
@endsection
