<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\HomeStatistic;
use App\Models\OrganizationMember;
use App\Models\Partner;
use App\Models\Product;
use App\Models\WebsiteInformation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_active_published_database_content(): void
    {
        Banner::create([
            'slug' => 'database-banner',
            'title' => 'Banner dari database',
            'description' => 'Deskripsi banner dari database.',
            'image_path' => 'assets/images/banner/Higenis_sehat.jpg',
            'image_alt' => 'Banner database',
            'sort_order' => 1,
            'is_published' => true,
        ]);
        Banner::create([
            'slug' => 'hidden-banner',
            'title' => 'Banner draft rahasia',
            'image_path' => 'assets/images/banner/Higenis_sehat.jpg',
            'is_published' => false,
        ]);

        Category::create([
            'name' => 'Kategori Database',
            'slug' => 'kategori-database',
            'description' => 'Deskripsi kategori.',
            'image_path' => 'assets/images/kategori/Kategori_Makanan_Berat.jpg',
            'icon' => 'bi-egg-fried',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        Category::create([
            'name' => 'Kategori nonaktif',
            'slug' => 'kategori-nonaktif',
            'is_active' => false,
        ]);
        $category = Category::where('slug', 'kategori-database')->firstOrFail();
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk tersedia',
            'slug' => 'produk-tersedia',
            'price' => 1000,
            'is_available' => true,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk tidak tersedia',
            'slug' => 'produk-tidak-tersedia',
            'price' => 1000,
            'is_available' => false,
        ]);

        OrganizationMember::create([
            'slug' => 'koordinator-database',
            'name' => 'Koordinator Database',
            'position' => 'Koordinator',
            'photo_path' => 'assets/images/../../.env',
            'sort_order' => 1,
            'is_coordinator' => true,
            'is_active' => true,
        ]);
        OrganizationMember::create([
            'slug' => 'anggota-nonaktif',
            'name' => 'Anggota nonaktif',
            'position' => 'Anggota',
            'is_active' => false,
        ]);
        OrganizationMember::create([
            'slug' => 'anggota-database',
            'name' => 'Anggota Database',
            'position' => 'Anggota aktif',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Partner::create([
            'name' => 'Mitra Aktif Database',
            'slug' => 'mitra-aktif-database',
            'logo_path' => 'assets/images/../../.env',
            'is_active' => true,
        ]);
        Partner::create([
            'name' => 'Mitra nonaktif',
            'slug' => 'mitra-nonaktif',
            'is_active' => false,
        ]);

        HomeStatistic::create([
            'slug' => 'database-statistic',
            'label' => 'Statistik Database',
            'value' => 'Nilai Dinamis',
            'source_type' => 'manual',
            'sort_order' => 1,
            'is_published' => true,
        ]);
        HomeStatistic::create([
            'slug' => 'available-products',
            'label' => 'Produk tersedia',
            'source_type' => 'products_count',
            'sort_order' => 2,
            'is_published' => true,
        ]);
        HomeStatistic::create([
            'slug' => 'active-partners',
            'label' => 'Mitra aktif',
            'source_type' => 'partners_count',
            'sort_order' => 3,
            'is_published' => true,
        ]);
        HomeStatistic::create([
            'slug' => 'hidden-statistic',
            'label' => 'Statistik draft',
            'value' => 'Tidak tampil',
            'source_type' => 'manual',
            'is_published' => false,
        ]);

        WebsiteInformation::create([
            'slug' => 'home-hero',
            'section' => 'home',
            'title' => 'Kantin Verkoop, Data Langsung',
            'content' => 'Konten homepage dari database.',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'about-intro',
            'section' => 'about',
            'title' => 'Tentang Database',
            'content' => 'Informasi terbit dari database.',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'site-brand',
            'section' => 'site',
            'label' => 'Verkoop Uji',
            'title' => 'Kantin Database',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'site-operating-hours',
            'section' => 'site',
            'content' => 'Jam database',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'site-location',
            'section' => 'site',
            'content' => 'Lokasi database',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'categories-intro',
            'section' => 'categories',
            'title' => 'Kategori dari database',
            'content' => 'Deskripsi kategori dari database.',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'organization-intro',
            'section' => 'organization',
            'title' => 'Organisasi dari database',
            'content' => 'Pengantar organisasi dari database.',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'partners-cta',
            'section' => 'partners',
            'label' => 'Mitra database',
            'title' => 'CTA mitra dari database',
            'content' => 'Deskripsi CTA mitra.',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'footer-description',
            'section' => 'footer',
            'content' => 'Deskripsi footer dari database.',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'footer-copyright',
            'section' => 'footer',
            'content' => 'Hak cipta database.',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'contact-instagram',
            'section' => 'contact',
            'label' => 'Instagram Verkoop',
            'icon' => 'bi-instagram',
            'url' => 'https://example.test/verkoop',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'contact-whatsapp',
            'section' => 'contact',
            'label' => 'WhatsApp Verkoop',
            'icon' => 'bi-whatsapp',
            'url' => 'https://wa.me/6285336199693',
            'is_published' => true,
        ]);
        WebsiteInformation::create([
            'slug' => 'contact-email',
            'section' => 'contact',
            'label' => 'Tidak boleh muncul',
            'url' => 'javascript:alert(1)',
            'is_published' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertViewIs('pages.home')
            ->assertSee('Banner dari database')
            ->assertSee('Konten homepage dari database.')
            ->assertSee('Tentang Database')
            ->assertSee('Kategori dari database')
            ->assertSee('Kategori Database')
            ->assertSee('Organisasi dari database')
            ->assertSee(route('products.index', ['category' => 'kategori-database']), false)
            ->assertSee('Koordinator Database')
            ->assertSee('Anggota Database')
            ->assertSee('Mitra Aktif Database')
            ->assertSee('CTA mitra dari database')
            ->assertSee('Deskripsi footer dari database.')
            ->assertSee('Hak cipta database.')
            ->assertSee('Nilai Dinamis')
            ->assertSee('<h3>1</h3>', false)
            ->assertSee('Jam database')
            ->assertSee('Lokasi database')
            ->assertSee('Verkoop Uji')
            ->assertSee('href="https://example.test/verkoop"', false)
            ->assertSee('href="https://wa.me/6285336199693"', false)
            ->assertDontSee('Banner draft rahasia')
            ->assertDontSee('Kategori nonaktif')
            ->assertDontSee('Anggota nonaktif')
            ->assertDontSee('Mitra nonaktif')
            ->assertDontSee('Statistik draft')
            ->assertDontSee('assets/images/../../.env')
            ->assertDontSee('javascript:alert(1)');
    }

    public function test_homepage_keeps_safe_empty_states_when_database_content_is_missing(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('id="banner"', false)
            ->assertSee('Informasi banner belum tersedia')
            ->assertSee('Kategori produk belum tersedia.')
            ->assertSee('Informasi struktur organisasi belum tersedia.')
            ->assertSee('Informasi mitra belum tersedia.')
            ->assertDontSee('class="hero-statistics"', false);
    }
}
