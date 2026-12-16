<form class="partner-form" action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="partner-form-grid">
        <label class="partner-field">
            <span>Nama mitra <b aria-hidden="true">*</b></span>
            <input
                id="partner-name"
                name="name"
                type="text"
                value="{{ old('name', $partner->name) }}"
                maxlength="150"
                autocomplete="organization"
                required
                aria-describedby="partner-name-help @error('name') partner-name-error @enderror">
            <small id="partner-name-help">Maksimal 150 karakter.</small>
            @error('name')
                <small class="partner-field-error" id="partner-name-error">{{ $message }}</small>
            @enderror
        </label>

        <label class="partner-field">
            <span>Slug <b aria-hidden="true">*</b></span>
            <input
                id="partner-slug"
                name="slug"
                type="text"
                value="{{ old('slug', $partner->slug) }}"
                maxlength="170"
                autocomplete="off"
                required
                aria-describedby="partner-slug-help @error('slug') partner-slug-error @enderror">
            <small id="partner-slug-help">Dibuat dari nama dan dapat disesuaikan.</small>
            @error('slug')
                <small class="partner-field-error" id="partner-slug-error">{{ $message }}</small>
            @enderror
        </label>

        <label class="partner-field partner-field-full">
            <span>Deskripsi</span>
            <textarea
                name="description"
                rows="4"
                aria-describedby="partner-description-help @error('description') partner-description-error @enderror">{{ old('description', $partner->description) }}</textarea>
            <small id="partner-description-help">Disimpan sebagai teks biasa dan ditampilkan dengan escaping Blade.</small>
            @error('description')
                <small class="partner-field-error" id="partner-description-error">{{ $message }}</small>
            @enderror
        </label>

        <div class="partner-field partner-field-full">
            <label for="partner-logo-file">Logo mitra</label>
            @if ($logoUrl)
                <div class="partner-current-logo">
                    <img src="{{ $logoUrl }}" alt="{{ $partner->name }}" loading="lazy">
                    <span>Logo saat ini. Biarkan kosong untuk tetap menggunakannya.</span>
                </div>
            @endif
            <input
                id="partner-logo-file"
                name="logo"
                type="file"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                aria-describedby="partner-logo-help @error('logo') partner-logo-error @enderror">
            <small id="partner-logo-help">JPG, JPEG, PNG, atau WebP; maksimal 2 MB.</small>
            @error('logo')
                <small class="partner-field-error" id="partner-logo-error">{{ $message }}</small>
            @enderror
        </div>

        <label class="partner-field">
            <span>Kontak</span>
            <input
                name="contact"
                type="text"
                value="{{ old('contact', $partner->contact) }}"
                maxlength="255"
                autocomplete="off"
                aria-describedby="partner-contact-help @error('contact') partner-contact-error @enderror">
            <small id="partner-contact-help">Maksimal 255 karakter.</small>
            @error('contact')
                <small class="partner-field-error" id="partner-contact-error">{{ $message }}</small>
            @enderror
        </label>

        <label class="partner-field">
            <span>Website</span>
            <input
                name="url"
                type="url"
                value="{{ old('url', $partner->url) }}"
                maxlength="255"
                placeholder="https://contoh.com"
                autocomplete="url"
                aria-describedby="partner-url-help @error('url') partner-url-error @enderror">
            <small id="partner-url-help">Alamat website harus menggunakan HTTP atau HTTPS.</small>
            @error('url')
                <small class="partner-field-error" id="partner-url-error">{{ $message }}</small>
            @enderror
        </label>

        <div class="partner-field partner-field-full">
            <span>Status</span>
            <label class="partner-checkbox">
                <select name="is_active" required>
                    <option value="1" @selected((string) old('is_active', (int) ($partner->is_active ?? true)) === '1')>Aktif</option>
                    <option value="0" @selected((string) old('is_active', (int) ($partner->is_active ?? true)) === '0')>Nonaktif</option>
                </select>
                <span>Mitra nonaktif tidak ditampilkan pada homepage publik.</span>
            </label>
            @error('is_active')
                <small class="partner-field-error">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="partner-form-actions">
        <a class="admin-button admin-button-secondary" href="{{ route('admin.partners.index') }}">Batal</a>
        <button class="admin-button admin-button-primary" type="submit">
            <i class="bi bi-check2" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
