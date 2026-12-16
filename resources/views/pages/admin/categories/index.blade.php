@extends('layouts.admin')

@section('title', 'Kategori | Admin Verkoop')
@section('navbar-title', 'Kategori')
@section('breadcrumb', 'Kategori')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-categories.css') }}">
@endpush

@section('content')
    <section class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">KATALOG PRODUK</span>
            <h1>Manajemen Kategori</h1>
            <p>Atur kategori yang digunakan pada homepage dan katalog produk.</p>
        </div>
        <a class="admin-button admin-button-primary" href="{{ route('admin.categories.create') }}">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Kategori
        </a>
    </section>

    <section class="category-panel">
        <form class="category-filters" method="GET" action="{{ route('admin.categories.index') }}">
            <label class="category-search">
                <span class="sr-only">Cari nama kategori</span>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    maxlength="100"
                    placeholder="Cari nama kategori"
                    autocomplete="off">
            </label>

            <label class="category-status-filter">
                <span class="sr-only">Filter status kategori</span>
                <select name="status">
                    <option value="">Semua status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </select>
            </label>

            <button class="admin-button admin-button-secondary" type="submit">Terapkan</button>
            @if (request()->filled('search') || request()->filled('status'))
                <a class="category-reset-link" href="{{ route('admin.categories.index') }}">Reset filter</a>
            @endif
        </form>

        @if ($categories->isEmpty())
            <div class="category-empty-state">
                <span class="category-empty-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
                @if (request()->filled('search') || request()->filled('status'))
                    <h2>Kategori tidak ditemukan</h2>
                    <p>Coba ubah kata pencarian atau filter status.</p>
                    <a href="{{ route('admin.categories.index') }}">Hapus filter</a>
                @else
                    <h2>Belum ada kategori</h2>
                    <p>Tambahkan kategori agar produk dapat dikelompokkan di katalog Verkoop.</p>
                    <a class="admin-button admin-button-primary" href="{{ route('admin.categories.create') }}">
                        Tambah Kategori
                    </a>
                @endif
            </div>
        @else
            <div class="category-table-wrap">
                <table class="category-table">
                    <thead>
                        <tr>
                            <th scope="col">Kategori</th>
                            <th scope="col">Produk</th>
                            <th scope="col">Urutan</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td data-label="Kategori">
                                    <div class="category-identity">
                                        @if ($category->admin_image_url)
                                            <img
                                                class="category-thumbnail"
                                                src="{{ $category->admin_image_url }}"
                                                alt="{{ $category->name }}"
                                                loading="lazy">
                                        @else
                                            <span class="category-thumbnail category-thumbnail-placeholder" aria-hidden="true">
                                                <i class="bi {{ $category->icon ?: 'bi-grid' }}"></i>
                                            </span>
                                        @endif
                                        <span class="category-name-copy">
                                            <strong>{{ $category->name }}</strong>
                                            <small>{{ $category->slug }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Produk">{{ number_format($category->products_count) }}</td>
                                <td data-label="Urutan">{{ $category->sort_order }}</td>
                                <td data-label="Status">
                                    <span class="category-status {{ $category->is_active ? 'is-active' : 'is-inactive' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td data-label="Aksi">
                                    <div class="category-row-actions">
                                        <a
                                            class="category-icon-action"
                                            href="{{ route('admin.categories.edit', $category) }}"
                                            aria-label="Edit kategori {{ $category->name }}"
                                            title="Edit kategori">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.categories.status', $category) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                class="category-icon-action"
                                                type="submit"
                                                aria-label="{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }} kategori {{ $category->name }}"
                                                title="{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="bi {{ $category->is_active ? 'bi-eye-slash' : 'bi-eye' }}" aria-hidden="true"></i>
                                            </button>
                                        </form>

                                        @if ($category->products_count === 0)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.categories.destroy', $category) }}"
                                                data-confirm="Hapus kategori {{ $category->name }}? Tindakan ini tidak dapat dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="category-icon-action is-danger"
                                                    type="submit"
                                                    aria-label="Hapus kategori {{ $category->name }}"
                                                    title="Hapus kategori">
                                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button
                                                class="category-icon-action is-disabled"
                                                type="button"
                                                aria-label="Kategori {{ $category->name }} masih digunakan oleh produk; nonaktifkan untuk menyembunyikannya"
                                                title="Kategori masih digunakan oleh produk. Nonaktifkan jika tidak ingin menampilkannya."
                                                disabled>
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="category-pagination">
                <span>
                    Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }}
                    dari {{ $categories->total() }} kategori
                </span>
                {{ $categories->onEachSide(1)->links() }}
            </div>
        @endif
    </section>
@endsection
