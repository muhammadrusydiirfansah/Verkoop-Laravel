<form class="category-form" action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="category-form-grid">
        <label class="category-field">
            <span>Nama kategori <b aria-hidden="true">*</b></span>
            <input
                id="category-name"
                name="name"
                type="text"
                value="{{ old('name', $category->name) }}"
                maxlength="100"
                autocomplete="off"
                required
                aria-describedby="category-name-help @error('name') category-name-error @enderror">
            <small id="category-name-help">Maksimal 100 karakter.</small>
            @error('name')
                <small class="category-field-error" id="category-name-error">{{ $message }}</small>
            @enderror
        </label>

        <label class="category-field">
            <span>Slug <b aria-hidden="true">*</b></span>
            <input
                id="category-slug"
                name="slug"
                type="text"
                value="{{ old('slug', $category->slug) }}"
                maxlength="120"
                autocomplete="off"
                required
                aria-describedby="category-slug-help @error('slug') category-slug-error @enderror">
            <small id="category-slug-help">Dibuat dari nama dan dapat disesuaikan.</small>
            @error('slug')
                <small class="category-field-error" id="category-slug-error">{{ $message }}</small>
            @enderror
        </label>

        <label class="category-field category-field-full">
            <span>Deskripsi</span>
            <textarea
                name="description"
                rows="4"
                aria-describedby="@error('description') category-description-error @enderror">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <small class="category-field-error" id="category-description-error">{{ $message }}</small>
            @enderror
        </label>

        <div class="category-field category-field-full">
            <label for="category-image">Gambar kategori</label>
            @if ($imageUrl)
                <div class="category-current-image">
                    <img src="{{ $imageUrl }}" alt="{{ $category->name }}" loading="lazy">
                    <span>Gambar saat ini. Biarkan kosong untuk tetap menggunakannya.</span>
                </div>
            @endif
            <input
                id="category-image"
                name="image"
                type="file"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                aria-describedby="category-image-help @error('image') category-image-error @enderror">
            <small id="category-image-help">JPG, JPEG, PNG, atau WebP; maksimal 2 MB.</small>
            @error('image')
                <small class="category-field-error" id="category-image-error">{{ $message }}</small>
            @enderror
        </div>

        <label class="category-field">
            <span>Ikon</span>
            <input
                name="icon"
                type="text"
                value="{{ old('icon', $category->icon) }}"
                maxlength="80"
                placeholder="Contoh: bi-egg-fried"
                aria-describedby="category-icon-help @error('icon') category-icon-error @enderror">
            <small id="category-icon-help">Nama kelas ikon, maksimal 80 karakter.</small>
            @error('icon')
                <small class="category-field-error" id="category-icon-error">{{ $message }}</small>
            @enderror
        </label>

        <label class="category-field">
            <span>Urutan tampil <b aria-hidden="true">*</b></span>
            <input
                name="sort_order"
                type="number"
                min="0"
                max="65535"
                step="1"
                value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                required
                aria-describedby="category-order-help @error('sort_order') category-order-error @enderror">
            <small id="category-order-help">Angka lebih kecil ditampilkan lebih dahulu.</small>
            @error('sort_order')
                <small class="category-field-error" id="category-order-error">{{ $message }}</small>
            @enderror
        </label>

        <div class="category-field category-field-full">
            <span>Status</span>
            <label class="category-checkbox">
                <input type="hidden" name="is_active" value="0">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked((bool) old('is_active', $category->is_active ?? true))>
                <span>Aktif dan tampil pada homepage serta katalog publik</span>
            </label>
            @error('is_active')
                <small class="category-field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="category-form-actions">
        <a class="admin-button admin-button-secondary" href="{{ route('admin.categories.index') }}">Batal</a>
        <button class="admin-button admin-button-primary" type="submit">
            <i class="bi bi-check2" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>

@push('scripts')
    <script src="{{ asset('assets/js/admin-category-form.js') }}" defer></script>
@endpush
