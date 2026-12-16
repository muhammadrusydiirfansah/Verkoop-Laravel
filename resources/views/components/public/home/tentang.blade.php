@php
    $identityContent = $homeInformation->get('about-identity')?->content
        ?? 'Verkoop diambil dari bahasa Belanda yang memiliki arti "penjualan". Verkoop HMJ Kesehatan adalah sebuah ruang yang difungsikan sebagai wadah kegiatan transaksi jual beli. Verkoop HMJ Kesehatan merupakan salah satu program kerja di bawah naungan HMJ Kesehatan yang bertujuan untuk memberikan motivasi, pengalaman, serta menumbuhkan jiwa kewirausahaan.';
    $activityContent = $homeInformation->get('about-activities')?->content
        ?? 'Verkoop HMJ Kesehatan berkaitan dengan aktivitas transaksi jual beli antara pembeli dan penjual, serta kerja sama antara penjual dan mitra. Seluruh aktivitas transaksi dilakukan oleh individu atau kelompok yang menawarkan produk melalui pertukaran barang atau jasa dengan sejumlah uang, dan saling menguntungkan bagi setiap pihak yang terlibat.';
    $identityHighlight = '"penjualan"';
    $activityHighlight = 'saling menguntungkan';
@endphp

<section class="about-section">

    <div class="about-container">

        <!-- Heading -->
        <div class="about-heading" data-aos="fade-up">
            <h2>{{ $homeInformation->get('about-intro')?->title ?? 'Tentang Kami' }}</h2>
            <p>{{ $homeInformation->get('about-intro')?->content ?? 'Mengenal lebih dekat identitas, aktivitas, serta peran Verkoop HMJ Kesehatan sebagai wadah pengembangan kewirausahaan mahasiswa Jurusan Kesehatan Politeknik Negeri Jember.' }}</p>
        </div>

        <!-- About Cards -->
        <div class="about-content">

            <!-- Card Identitas -->
            <div class="about-card" data-aos="fade-right">

                <div class="about-icon">
                    <i class="bi {{ $homeInformation->get('about-identity')?->icon ?? 'bi-shop' }}"></i>
                </div>

                <span class="about-label">{{ $homeInformation->get('about-identity')?->label ?? 'IDENTITAS' }}</span>

                <h3>{{ $homeInformation->get('about-identity')?->title ?? 'Arti “Verkoop”' }}</h3>

                <p>
                    @if (str_starts_with($identityContent, 'Verkoop') && str_contains($identityContent, $identityHighlight))
                        <strong>Verkoop</strong>{{ \Illuminate\Support\Str::before(\Illuminate\Support\Str::after($identityContent, 'Verkoop'), $identityHighlight) }}<span class="text-red">{{ $identityHighlight }}</span>{{ \Illuminate\Support\Str::after($identityContent, $identityHighlight) }}
                    @else
                        {{ $identityContent }}
                    @endif
                </p>

            </div>

            <!-- Card Aktivitas -->
            <div class="about-card" data-aos="fade-left">

                <div class="about-icon">
                    <i class="bi {{ $homeInformation->get('about-activities')?->icon ?? 'bi-bag' }}"></i>
                </div>

                <span class="about-label">{{ $homeInformation->get('about-activities')?->label ?? 'AKTIVITAS' }}</span>

                <h3>{{ $homeInformation->get('about-activities')?->title ?? 'Aktivitas dan Kemitraan' }}</h3>

                <p>
                    @if (str_contains($activityContent, $activityHighlight))
                        {{ \Illuminate\Support\Str::before($activityContent, $activityHighlight) }}<span class="text-blue">{{ $activityHighlight }}</span>{{ \Illuminate\Support\Str::after($activityContent, $activityHighlight) }}
                    @else
                        {{ $activityContent }}
                    @endif
                </p>

            </div>

        </div>
    </div>
</section>