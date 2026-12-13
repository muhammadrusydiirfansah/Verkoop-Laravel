<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\HomeStatistic;
use App\Models\Product;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerkoopDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_import_the_legacy_records_without_admin_placeholders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('roles', 2);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('partners', 8);
        $this->assertDatabaseCount('products', 40);
        $this->assertDatabaseCount('banners', 3);
        $this->assertDatabaseCount('organization_members', 8);
        $this->assertDatabaseCount('schedules', 5);
        $this->assertDatabaseCount('officers', 8);
        $this->assertDatabaseCount('departments', 6);
        $this->assertDatabaseCount('schedule_officer', 22);
        $this->assertDatabaseCount('department_schedule', 10);
        $this->assertDatabaseCount('website_informations', 34);
        $this->assertDatabaseCount('home_statistics', 4);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseHas('banners', [
            'slug' => 'higienis-sehat',
            'image_alt' => 'Suasana Kantin Verkoop',
        ]);
    }

    public function test_every_product_is_seeded_with_its_legacy_values_and_existing_image(): void
    {
        $this->seed(DatabaseSeeder::class);
        $legacyProducts = json_decode(
            file_get_contents(database_path('seeders/data/legacy_products.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        foreach ($legacyProducts as $legacy) {
            $product = Product::with(['category', 'partner'])->findOrFail($legacy['id']);

            $this->assertSame($legacy['name'], $product->name);
            $this->assertSame($legacy['price'], $product->price);
            $this->assertSame($legacy['category'], $product->category->name);
            $this->assertSame($legacy['partner'] ?: null, $product->partner?->name);
            $this->assertSame($legacy['description'], $product->description);
            $this->assertSame($legacy['image'], $product->image_path);
            $this->assertFileExists(base_path('legacy/'.$legacy['image']));
        }
    }

    public function test_product_user_and_schedule_relationships_resolve(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::whereKey(2)->firstOrFail();
        $this->assertSame('Makanan Ringan', $product->category->name);
        $this->assertSame('Jingga-Food', $product->partner->name);

        $monday = Schedule::where('day', 'Senin')->firstOrFail();
        $this->assertCount(3, $monday->officers);
        $this->assertSame(['KWU', 'LITBANG'], $monday->departments->pluck('name')->all());

        $admin = User::factory()->create();
        $this->assertSame('admin', $admin->role->name);
        $this->assertSame(2, Role::count());
    }

    public function test_home_statistics_resolve_product_and_partner_counts_from_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame('40', HomeStatistic::where('slug', 'product-count')->firstOrFail()->display_value);
        $this->assertSame('8', HomeStatistic::where('slug', 'partner-count')->firstOrFail()->display_value);
        $this->assertSame('100%', HomeStatistic::where('slug', 'hygiene-claim')->firstOrFail()->display_value);
    }

    public function test_reseeding_does_not_overwrite_admin_edits_or_duplicate_legacy_rows(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::whereKey(1)->firstOrFail();
        $product->update(['description' => 'Updated by an admin']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Updated by an admin', $product->fresh()->description);
        $this->assertDatabaseCount('products', 40);
        $this->assertDatabaseCount('partners', 8);
    }

    public function test_category_cannot_be_deleted_while_products_reference_it(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->expectException(QueryException::class);

        Category::where('name', 'Makanan Berat')->firstOrFail()->delete();
    }

    public function test_deleting_a_partner_preserves_its_products(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::whereKey(2)->firstOrFail();
        $partner = $product->partner;

        $partner->delete();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'partner_id' => null,
        ]);
    }
}
