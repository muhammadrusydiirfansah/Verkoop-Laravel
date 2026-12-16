<section class="structure-section">

    <div class="structure-container">

        <!-- Heading -->
        <div class="structure-heading" data-aos="fade-up">
            <h2>{{ $homeInformation->get('organization-intro')?->title ?? 'Struktur Organisasi' }}</h2>
            <p>{{ $homeInformation->get('organization-intro')?->content ?? 'Dikelola secara berdedikasi oleh Departemen Kewirausahaan (KWU) Himpunan Mahasiswa Jurusan Kesehatan Politeknik Negeri Jember.' }}</p>
        </div>

        @if ($coordinator)
            <div class="coordinator-card" data-aos="fade-up">
                <div class="coordinator-image">
                    @if ($coordinator->public_image_path)
                        <img src="{{ asset($coordinator->public_image_path) }}" alt="{{ $coordinator->name }}">
                    @else
                        <span class="structure-image-placeholder" aria-hidden="true"><i class="bi bi-person"></i></span>
                    @endif
                </div>
                <div class="coordinator-info">
                    <h3>{{ $coordinator->name }}</h3>
                    <h4>{{ $coordinator->position }}</h4>
                    @if ($coordinator->description)
                        <p>{{ $coordinator->description }}</p>
                    @endif
                </div>
            </div>
        @endif

        @if ($coordinator || $members->isNotEmpty())
            <div class="members-container">
                @foreach ($members as $member)
                    <div class="member-card" data-aos="fade-up">
                        <div class="member-image">
                            @if ($member->public_image_path)
                                <img src="{{ asset($member->public_image_path) }}" alt="{{ $member->name }}">
                            @else
                                <span class="structure-image-placeholder" aria-hidden="true"><i class="bi bi-person"></i></span>
                            @endif
                        </div>
                        <div class="member-info">
                            <h3>{{ $member->name }}</h3>
                            <p>{{ $member->position }}</p>
                        </div>
                    </div>
                @endforeach

                <div class="join-card" data-aos="fade-up">
                    <h3>{{ $homeInformation->get('organization-join-cta')?->title ?? 'Ingin Menjadi Mitra Verkoop?' }}</h3>
                    <a href="{{ route('consignment.index') }}" class="join-button">
                        <i class="bi {{ $homeInformation->get('organization-join-cta')?->icon ?? 'bi-journal-text' }}"></i>
                        {{ $homeInformation->get('organization-join-cta')?->label ?? 'Alur Penitipan' }}
                    </a>
                </div>
            </div>
        @else
            <p class="structure-empty" role="status">Informasi struktur organisasi belum tersedia.</p>
        @endif

    </div>
</section>