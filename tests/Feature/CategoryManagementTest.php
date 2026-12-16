<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private string $testPublicPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testPublicPath = storage_path('framework/testing/category-public-'.Str::uuid());
        File::ensureDirectoryExists($this->testPublicPath);
        $this->app->usePublicPath($this->testPublicPath);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->testPublicPath);

        parent::tearDown();
    }

    public function test_guest_cannot_open_category_management(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_categories_and_product_counts(): void
    {
        $this->actingAs($this->makeUser('admin'));
        $category = $this->makeCategory();
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk terkait',
            'slug' => 'produk-terkait',
            'price' => 1000,
        ]);

        $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertViewIs('pages.admin.categories.index')
            ->assertSee($category->name)
            ->assertSee($category->slug)
            ->assertSee('data-label="Produk">1</td>', false)
            ->assertSee('name="_token"', false);
    }

    public function test_super_admin_can_view_categories(): void
    {
        $this->actingAs($this->makeUser('super_admin'));

        $this->get(route('admin.categories.index'))->assertOk();
    }

    public function test_admin_can_create_category_and_generate_missing_slug(): void
    {
        $this->actingAs($this->makeUser());

        $this->post(route('admin.categories.store'), $this->validCategoryData([
            'name' => 'Makanan Cepat Saji',
            'slug' => '',
        ]))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('categories', [
            'name' => 'Makanan Cepat Saji',
            'slug' => 'makanan-cepat-saji',
            'is_active' => true,
        ]);
    }

    public function test_duplicate_slug_and_category_name_are_rejected(): void
    {
        $this->actingAs($this->makeUser());
        $this->makeCategory(['name' => 'Kategori Lama', 'slug' => 'kategori-lama']);

        $this->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), $this->validCategoryData([
                'name' => 'Kategori Baru',
                'slug' => 'kategori-lama',
            ]))
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('slug');

        $this->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), $this->validCategoryData([
                'name' => 'Kategori Lama',
                'slug' => 'kategori-lain',
            ]))
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_edit_category_and_keep_its_existing_slug(): void
    {
        $this->actingAs($this->makeUser());
        $category = $this->makeCategory([
            'name' => 'Nama Awal',
            'slug' => 'nama-awal',
            'image_path' => 'assets/images/kategori/Kategori_Makanan_Berat.jpg',
        ]);

        $this->put(route('admin.categories.update', $category), $this->validCategoryData([
            'name' => 'Nama Diperbarui',
            'slug' => 'nama-awal',
        ]))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Nama Diperbarui',
            'slug' => 'nama-awal',
            'image_path' => 'assets/images/kategori/Kategori_Makanan_Berat.jpg',
        ]);
    }

    public function test_edit_rejects_another_categories_slug_but_allows_a_new_unique_slug(): void
    {
        $this->actingAs($this->makeUser());
        $category = $this->makeCategory(['name' => 'Kategori Satu', 'slug' => 'kategori-satu']);
        $this->makeCategory(['name' => 'Kategori Dua', 'slug' => 'kategori-dua']);

        $this->from(route('admin.categories.edit', $category))
            ->put(route('admin.categories.update', $category), $this->validCategoryData([
                'name' => 'Kategori Satu',
                'slug' => 'kategori-dua',
            ]))
            ->assertRedirect(route('admin.categories.edit', $category))
            ->assertSessionHasErrors('slug');

        $this->put(route('admin.categories.update', $category), $this->validCategoryData([
            'name' => 'Kategori Satu',
            'slug' => 'kategori-satu-baru',
        ]))->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'slug' => 'kategori-satu-baru',
        ]);
    }

    public function test_admin_can_activate_and_deactivate_a_category(): void
    {
        $this->actingAs($this->makeUser());
        $category = $this->makeCategory(['is_active' => false]);

        $this->patch(route('admin.categories.status', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'is_active' => true]);

        $this->patch(route('admin.categories.status', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'is_active' => false]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $this->actingAs($this->makeUser());
        $category = $this->makeCategory();
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk terkait',
            'slug' => 'produk-terkait-delete',
            'price' => 1000,
        ]);

        $this->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors([
                'category' => 'Kategori masih digunakan oleh produk. Nonaktifkan kategori jika tidak ingin menampilkannya.',
            ]);

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('products', ['slug' => 'produk-terkait-delete']);
    }

    public function test_category_without_products_can_be_deleted(): void
    {
        $this->actingAs($this->makeUser());
        $category = $this->makeCategory();

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_search_matches_name(): void
    {
        $this->actingAs($this->makeUser());
        $this->makeCategory(['name' => 'Makanan Berat', 'slug' => 'makanan-berat']);
        $this->makeCategory(['name' => 'Minuman', 'slug' => 'minuman']);

        $this->get(route('admin.categories.index', ['search' => 'Makanan']))
            ->assertOk()
            ->assertSee('Makanan Berat')
            ->assertDontSee('Minuman');
    }

    public function test_category_status_filter_selects_active_or_inactive_records(): void
    {
        $this->actingAs($this->makeUser());
        $this->makeCategory(['name' => 'Kategori Aktif', 'slug' => 'kategori-aktif', 'is_active' => true]);
        $this->makeCategory(['name' => 'Kategori Nonaktif', 'slug' => 'kategori-nonaktif', 'is_active' => false]);

        $this->get(route('admin.categories.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Kategori Nonaktif')
            ->assertDontSee('Kategori Aktif');
    }

    public function test_category_list_paginates_and_keeps_query_parameters(): void
    {
        $this->actingAs($this->makeUser());

        foreach (range(1, 13) as $number) {
            $this->makeCategory([
                'name' => "Kategori {$number}",
                'slug' => "kategori-{$number}",
                'sort_order' => $number,
            ]);
        }

        $response = $this->get(route('admin.categories.index', [
            'search' => 'Kategori',
            'status' => 'active',
        ]));

        $response->assertOk()
            ->assertViewHas('categories', fn ($categories) => $categories->count() === 12)
            ->assertSee('search=Kategori', false)
            ->assertSee('status=active', false)
            ->assertSee('Menampilkan 1–12')
            ->assertSee('dari 13 kategori')
            ->assertSee('page=2', false);
    }

    public function test_valid_category_image_is_stored_safely_and_retained_when_not_replaced(): void
    {
        $this->actingAs($this->makeUser());

        $this->post(route('admin.categories.store'), $this->validCategoryData([
            'image' => UploadedFile::fake()->image('category.png')->size(64),
        ]))->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->firstOrFail();
        $imagePath = $category->image_path;

        $this->assertStringStartsWith('assets/images/kategori/uploads/', $imagePath);
        $this->assertFileExists(public_path($imagePath));

        $this->put(route('admin.categories.update', $category), $this->validCategoryData([
            'name' => 'Kategori Diperbarui',
            'slug' => $category->slug,
        ]))->assertRedirect(route('admin.categories.index'));

        $this->assertSame($imagePath, $category->fresh()->image_path);
        $this->assertFileExists(public_path($imagePath));
    }

    public function test_replacing_a_category_image_does_not_remove_a_shared_image(): void
    {
        $this->actingAs($this->makeUser());
        $this->post(route('admin.categories.store'), $this->validCategoryData([
            'image' => UploadedFile::fake()->image('category.png')->size(64),
        ]))->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->firstOrFail();
        $sharedImagePath = $category->image_path;
        $this->makeCategory([
            'name' => 'Kategori Kedua',
            'slug' => 'kategori-kedua',
            'image_path' => $sharedImagePath,
        ]);

        $this->put(route('admin.categories.update', $category), $this->validCategoryData([
            'name' => $category->name,
            'slug' => $category->slug,
            'image' => UploadedFile::fake()->image('replacement.webp')->size(64),
        ]))->assertRedirect(route('admin.categories.index'));

        $this->assertNotSame($sharedImagePath, $category->fresh()->image_path);
        $this->assertFileExists(public_path($sharedImagePath));
    }

    public function test_category_image_rejects_unsupported_format_and_files_over_two_megabytes(): void
    {
        $this->actingAs($this->makeUser());

        $this->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), $this->validCategoryData([
                'image' => UploadedFile::fake()->image('category.gif'),
            ]))
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('image');

        $this->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), $this->validCategoryData([
                'image' => UploadedFile::fake()->image('large.png')->size(2049),
            ]))
            ->assertRedirect(route('admin.categories.create'))
            ->assertSessionHasErrors('image');
    }

    public function test_active_categories_are_visible_on_homepage_and_catalog_but_inactive_categories_are_not(): void
    {
        $activeCategory = $this->makeCategory([
            'name' => 'Kategori Publik',
            'slug' => 'kategori-publik',
            'is_active' => true,
        ]);
        $inactiveCategory = $this->makeCategory([
            'name' => 'Kategori Tersembunyi',
            'slug' => 'kategori-tersembunyi',
            'is_active' => false,
        ]);
        Product::create([
            'category_id' => $activeCategory->id,
            'name' => 'Produk Publik',
            'slug' => 'produk-publik',
            'price' => 1000,
            'is_available' => true,
        ]);
        $inactiveProduct = Product::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Produk Tersembunyi',
            'slug' => 'produk-tersembunyi',
            'price' => 1000,
            'is_available' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kategori Publik')
            ->assertDontSee('Kategori Tersembunyi')
            ->assertSee(route('products.index', ['category' => $activeCategory->slug]), false);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Kategori Publik')
            ->assertDontSee('Kategori Tersembunyi')
            ->assertSee('Produk Publik')
            ->assertDontSee('Produk Tersembunyi');

        $this->get(route('products.index', ['category' => $activeCategory->slug]))
            ->assertOk()
            ->assertSee('Produk Publik');

        $this->get(route('products.show', $inactiveProduct))
            ->assertNotFound();
    }

    private function makeUser(string $roleName = 'admin'): User
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['label' => $roleName === 'super_admin' ? 'Super Admin' : 'Admin'],
        );

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function makeCategory(array $attributes = []): Category
    {
        static $sequence = 0;
        $sequence++;

        return Category::query()->create(array_merge([
            'name' => "Kategori Uji {$sequence}",
            'slug' => "kategori-uji-{$sequence}",
            'sort_order' => 0,
            'is_active' => true,
        ], $attributes));
    }

    private function validCategoryData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Kategori Baru',
            'slug' => 'kategori-baru',
            'description' => 'Deskripsi kategori.',
            'icon' => 'bi-grid',
            'sort_order' => 1,
            'is_active' => '1',
        ], $overrides);
    }
}
