<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class PartnerManagementTest extends TestCase
{
    use RefreshDatabase;

    private string $testPublicPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testPublicPath = storage_path('framework/testing/partner-public-'.Str::uuid());
        File::ensureDirectoryExists($this->testPublicPath);
        $this->app->usePublicPath($this->testPublicPath);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->testPublicPath);

        parent::tearDown();
    }

    public function test_guest_cannot_open_partner_management(): void
    {
        $this->get(route('admin.partners.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_inactive_admin_cannot_open_partner_management(): void
    {
        $this->actingAs($this->makeUser('admin', false));

        $this->get(route('admin.partners.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_partner_list_and_product_counts(): void
    {
        $this->actingAs($this->makeUser());
        $partner = $this->makePartner();
        $this->makeProduct($partner);

        $this->get(route('admin.partners.index'))
            ->assertOk()
            ->assertViewIs('pages.admin.partners.index')
            ->assertSee($partner->name)
            ->assertSee($partner->slug)
            ->assertSee('data-label="Produk">1</td>', false)
            ->assertSee('data-confirm=', false)
            ->assertSee('name="_token"', false);
    }

    public function test_super_admin_can_view_partner_list(): void
    {
        $this->actingAs($this->makeUser('super_admin'));

        $this->get(route('admin.partners.index'))->assertOk();
    }

    public function test_admin_can_create_partner_and_generate_missing_slug(): void
    {
        $this->actingAs($this->makeUser());

        $this->post(route('admin.partners.store'), $this->validPartnerData([
            'name' => 'Mitra Makanan Sehat',
            'slug' => '',
        ]))
            ->assertRedirect(route('admin.partners.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('partners', [
            'name' => 'Mitra Makanan Sehat',
            'slug' => 'mitra-makanan-sehat',
            'is_active' => true,
        ]);
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        $this->actingAs($this->makeUser());
        $this->makePartner(['slug' => 'mitra-terpakai']);

        $this->from(route('admin.partners.create'))
            ->post(route('admin.partners.store'), $this->validPartnerData([
                'slug' => 'mitra-terpakai',
            ]))
            ->assertRedirect(route('admin.partners.create'))
            ->assertSessionHasErrors('slug');
    }

    public function test_admin_can_edit_partner_and_keep_existing_optional_values(): void
    {
        $this->actingAs($this->makeUser());
        $partner = $this->makePartner([
            'name' => 'Nama Awal',
            'slug' => 'nama-awal',
            'description' => 'Deskripsi lama',
            'contact' => 'kontak@mitra.test',
            'url' => 'https://mitra.test',
            'logo_path' => 'assets/images/mitra/logo-lama.png',
        ]);

        $data = $this->validPartnerData([
            'name' => 'Nama Diperbarui',
            'slug' => 'nama-awal',
        ]);
        unset($data['description'], $data['contact'], $data['url']);

        $this->put(route('admin.partners.update', $partner), $data)
            ->assertRedirect(route('admin.partners.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('partners', [
            'id' => $partner->id,
            'name' => 'Nama Diperbarui',
            'slug' => 'nama-awal',
            'description' => 'Deskripsi lama',
            'contact' => 'kontak@mitra.test',
            'url' => 'https://mitra.test',
            'logo_path' => 'assets/images/mitra/logo-lama.png',
        ]);
    }

    public function test_partner_edit_accepts_its_current_slug_and_rejects_another_partners_slug(): void
    {
        $this->actingAs($this->makeUser());
        $partner = $this->makePartner(['slug' => 'mitra-satu']);
        $this->makePartner(['slug' => 'mitra-dua']);

        $this->from(route('admin.partners.edit', $partner))
            ->put(route('admin.partners.update', $partner), $this->validPartnerData([
                'name' => $partner->name,
                'slug' => 'mitra-dua',
            ]))
            ->assertRedirect(route('admin.partners.edit', $partner))
            ->assertSessionHasErrors('slug');

        $this->put(route('admin.partners.update', $partner), $this->validPartnerData([
            'name' => $partner->name,
            'slug' => 'mitra-satu',
        ]))->assertRedirect(route('admin.partners.index'));

        $this->assertDatabaseHas('partners', [
            'id' => $partner->id,
            'slug' => 'mitra-satu',
        ]);
    }

    public function test_valid_logo_upload_is_stored_with_random_name_and_retained_without_replacement(): void
    {
        $this->actingAs($this->makeUser());

        $this->post(route('admin.partners.store'), $this->validPartnerData([
            'logo' => UploadedFile::fake()->image('mitra.png')->size(64),
        ]))->assertRedirect(route('admin.partners.index'));

        $partner = Partner::query()->firstOrFail();
        $logoPath = $partner->logo_path;

        $this->assertStringStartsWith('assets/images/mitra/uploads/', $logoPath);
        $this->assertMatchesRegularExpression(
            '/assets\/images\/mitra\/uploads\/[0-9a-f-]{36}\.png/',
            $logoPath,
        );
        $this->assertFileExists(public_path($logoPath));

        $this->put(route('admin.partners.update', $partner), $this->validPartnerData([
            'name' => 'Mitra Diperbarui',
            'slug' => $partner->slug,
        ]))->assertRedirect(route('admin.partners.index'));

        $this->assertSame($logoPath, $partner->fresh()->logo_path);
        $this->assertFileExists(public_path($logoPath));
    }

    public function test_replacing_a_shared_logo_does_not_remove_the_other_partners_file(): void
    {
        $this->actingAs($this->makeUser());
        $this->post(route('admin.partners.store'), $this->validPartnerData([
            'logo' => UploadedFile::fake()->image('mitra.png')->size(64),
        ]))->assertRedirect(route('admin.partners.index'));

        $partner = Partner::query()->firstOrFail();
        $sharedLogoPath = $partner->logo_path;
        $this->makePartner([
            'name' => 'Mitra Kedua',
            'slug' => 'mitra-kedua',
            'logo_path' => $sharedLogoPath,
        ]);

        $this->put(route('admin.partners.update', $partner), $this->validPartnerData([
            'name' => $partner->name,
            'slug' => $partner->slug,
            'logo' => UploadedFile::fake()->image('pengganti.webp')->size(64),
        ]))->assertRedirect(route('admin.partners.index'));

        $this->assertNotSame($sharedLogoPath, $partner->fresh()->logo_path);
        $this->assertFileExists(public_path($sharedLogoPath));
    }

    public function test_unsupported_and_oversized_logos_are_rejected(): void
    {
        $this->actingAs($this->makeUser());

        $this->from(route('admin.partners.create'))
            ->post(route('admin.partners.store'), $this->validPartnerData([
                'logo' => UploadedFile::fake()->image('mitra.gif'),
            ]))
            ->assertRedirect(route('admin.partners.create'))
            ->assertSessionHasErrors('logo');

        $this->from(route('admin.partners.create'))
            ->post(route('admin.partners.store'), $this->validPartnerData([
                'logo' => UploadedFile::fake()->image('besar.png')->size(2049),
            ]))
            ->assertRedirect(route('admin.partners.create'))
            ->assertSessionHasErrors('logo');
    }

    public function test_partner_website_must_use_http_or_https(): void
    {
        $this->actingAs($this->makeUser());

        foreach (['https://mitra.test', 'http://mitra.test'] as $url) {
            $this->post(route('admin.partners.store'), $this->validPartnerData([
                'name' => 'Mitra '.parse_url($url, PHP_URL_SCHEME),
                'slug' => 'mitra-'.parse_url($url, PHP_URL_SCHEME),
                'url' => $url,
            ]))->assertRedirect(route('admin.partners.index'));
        }

        $this->from(route('admin.partners.create'))
            ->post(route('admin.partners.store'), $this->validPartnerData([
                'url' => 'ftp://mitra.test',
            ]))
            ->assertRedirect(route('admin.partners.create'))
            ->assertSessionHasErrors('url');
    }

    public function test_description_validation_respects_the_text_column_byte_limit(): void
    {
        $this->actingAs($this->makeUser());

        $this->from(route('admin.partners.create'))
            ->post(route('admin.partners.store'), $this->validPartnerData([
                'description' => str_repeat('é', 32768),
            ]))
            ->assertRedirect(route('admin.partners.create'))
            ->assertSessionHasErrors('description');
    }

    public function test_partner_status_must_be_a_boolean_value(): void
    {
        $this->actingAs($this->makeUser());

        $this->from(route('admin.partners.create'))
            ->post(route('admin.partners.store'), $this->validPartnerData([
                'is_active' => 'unexpected',
            ]))
            ->assertRedirect(route('admin.partners.create'))
            ->assertSessionHasErrors('is_active');
    }

    public function test_malformed_array_values_are_rejected_without_processing_them_as_strings(): void
    {
        $this->actingAs($this->makeUser());

        $this->from(route('admin.partners.create'))
            ->post(route('admin.partners.store'), $this->validPartnerData([
                'slug' => ['unexpected'],
                'description' => ['unexpected'],
                'url' => ['unexpected'],
            ]))
            ->assertRedirect(route('admin.partners.create'))
            ->assertSessionHasErrors(['slug', 'description', 'url']);
    }

    public function test_admin_can_activate_and_deactivate_a_partner(): void
    {
        $this->actingAs($this->makeUser());
        $partner = $this->makePartner(['is_active' => false]);

        $this->patch(route('admin.partners.status', $partner))
            ->assertRedirect(route('admin.partners.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('partners', ['id' => $partner->id, 'is_active' => true]);

        $this->patch(route('admin.partners.status', $partner))
            ->assertRedirect(route('admin.partners.index'));
        $this->assertDatabaseHas('partners', ['id' => $partner->id, 'is_active' => false]);
    }

    public function test_partner_search_matches_name(): void
    {
        $this->actingAs($this->makeUser());
        $this->makePartner(['name' => 'Mitra Pangan', 'slug' => 'mitra-pangan']);
        $this->makePartner(['name' => 'Mitra Minuman', 'slug' => 'mitra-minuman']);

        $this->get(route('admin.partners.index', ['search' => 'Pangan']))
            ->assertOk()
            ->assertSee('Mitra Pangan')
            ->assertDontSee('Mitra Minuman');
    }

    public function test_partner_status_filter_selects_active_or_inactive_records(): void
    {
        $this->actingAs($this->makeUser());
        $this->makePartner(['name' => 'Mitra Aktif', 'slug' => 'mitra-aktif', 'is_active' => true]);
        $this->makePartner(['name' => 'Mitra Nonaktif', 'slug' => 'mitra-nonaktif', 'is_active' => false]);

        $this->get(route('admin.partners.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Mitra Nonaktif')
            ->assertDontSee('Mitra Aktif');
    }

    public function test_partner_list_paginates_and_preserves_filters(): void
    {
        $this->actingAs($this->makeUser());

        foreach (range(1, 13) as $number) {
            $this->makePartner([
                'name' => "Mitra {$number}",
                'slug' => "mitra-{$number}",
            ]);
        }

        $this->get(route('admin.partners.index', [
            'search' => 'Mitra',
            'status' => 'active',
        ]))
            ->assertOk()
            ->assertViewHas('partners', fn ($partners) => $partners->count() === 12)
            ->assertSee('search=Mitra', false)
            ->assertSee('status=active', false)
            ->assertSee('Menampilkan 1–12')
            ->assertSee('dari 13 mitra')
            ->assertSee('page=2', false);
    }

    public function test_active_partners_are_shown_on_homepage_with_a_logo_fallback(): void
    {
        $activePartner = $this->makePartner([
            'name' => 'Mitra Terlihat',
            'slug' => 'mitra-terlihat',
            'is_active' => true,
        ]);
        $this->makePartner([
            'name' => 'Mitra Tersembunyi',
            'slug' => 'mitra-tersembunyi',
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($activePartner->name)
            ->assertSee('partner-logo-fallback', false)
            ->assertDontSee('Mitra Tersembunyi');
    }

    public function test_products_remain_public_when_their_partner_is_inactive(): void
    {
        $partner = $this->makePartner([
            'name' => 'Mitra Nonaktif',
            'slug' => 'mitra-nonaktif',
            'is_active' => false,
        ]);
        $product = $this->makeProduct($partner);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee($product->name);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($partner->name)
            ->assertSee('Produk Mitra');
    }

    public function test_deleting_partner_preserves_products_and_nulls_their_partner_relation(): void
    {
        $this->actingAs($this->makeUser());
        $partner = $this->makePartner();
        $product = $this->makeProduct($partner);

        $this->get(route('admin.partners.index'))
            ->assertOk()
            ->assertSee('akan tetap ada, tetapi hubungannya dengan mitra ini akan dilepas', false);

        $this->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect(route('admin.partners.index'))
            ->assertSessionHas('status', fn (string $message) => str_contains($message, 'relasi mitranya dilepas'));

        $this->assertDatabaseMissing('partners', ['id' => $partner->id]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'partner_id' => null,
        ]);
        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('Produk Kantin')
            ->assertDontSee($partner->name);
    }

    public function test_partner_without_products_can_be_deleted_after_confirmation_markup_is_rendered(): void
    {
        $this->actingAs($this->makeUser());
        $partner = $this->makePartner();

        $this->get(route('admin.partners.index'))
            ->assertOk()
            ->assertSee("Hapus mitra {$partner->name}? Tindakan ini tidak dapat dibatalkan.", false);

        $this->delete(route('admin.partners.destroy', $partner))
            ->assertRedirect(route('admin.partners.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('partners', ['id' => $partner->id]);
    }

    private function makeUser(string $roleName = 'admin', bool $active = true): User
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['label' => $roleName === 'super_admin' ? 'Super Admin' : 'Admin'],
        );

        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => $active,
        ]);
    }

    private function makePartner(array $attributes = []): Partner
    {
        static $sequence = 0;
        $sequence++;

        return Partner::query()->create(array_merge([
            'name' => "Mitra Uji {$sequence}",
            'slug' => "mitra-uji-{$sequence}",
            'is_active' => true,
        ], $attributes));
    }

    private function makeProduct(?Partner $partner = null): Product
    {
        static $sequence = 0;
        $sequence++;
        $category = Category::query()->create([
            'name' => "Kategori Produk {$sequence}",
            'slug' => "kategori-produk-{$sequence}",
            'sort_order' => $sequence,
            'is_active' => true,
        ]);

        return Product::query()->create([
            'category_id' => $category->id,
            'partner_id' => $partner?->id,
            'name' => "Produk Mitra {$sequence}",
            'slug' => "produk-mitra-{$sequence}",
            'price' => 1000,
            'is_available' => true,
        ]);
    }

    private function validPartnerData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Mitra Baru',
            'slug' => 'mitra-baru',
            'description' => 'Deskripsi mitra.',
            'contact' => 'kontak@mitra.test',
            'url' => 'https://mitra.test',
            'is_active' => '1',
        ], $overrides);
    }
}
