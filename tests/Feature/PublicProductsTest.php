<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_searches_and_filters_products_by_category(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('products.index', [
            'search' => 'Kocek',
            'category' => 'makanan-ringan',
        ]));

        $response->assertOk()
            ->assertViewIs('pages.products.index')
            ->assertSee('Tahu Kocek')
            ->assertDontSee('Pop Mie')
            ->assertSee('value="makanan-ringan" selected', false);
    }

    public function test_catalog_paginates_products_and_keeps_search_and_category_filters(): void
    {
        $this->seed(DatabaseSeeder::class);
        $category = Category::where('slug', 'alat-tulis')->firstOrFail();

        foreach (range(1, 26) as $number) {
            Product::create([
                'category_id' => $category->id,
                'name' => "Test Item {$number}",
                'slug' => "test-item-{$number}",
                'price' => 1000,
                'is_available' => true,
            ]);
        }

        $response = $this->get(route('products.index', [
            'search' => 'Test Item',
            'category' => $category->slug,
            'page' => 2,
        ]));

        $response->assertOk()
            ->assertSee('Test Item 25')
            ->assertSee('Test Item 26')
            ->assertDontSee('Test Item 1</h3>', false)
            ->assertSee('search=Test%20Item', false)
            ->assertSee('category=alat-tulis', false);

        $this->assertSame(2, substr_count($response->getContent(), 'class="product-card"'));
    }

    public function test_product_detail_shows_eloquent_data_and_same_category_recommendations(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::where('slug', 'tahu-kocek')->firstOrFail();

        $response = $this->get(route('products.show', $product));

        $response->assertOk()
            ->assertViewIs('pages.products.show')
            ->assertSee('Tahu Kocek')
            ->assertSee('Jingga-Food')
            ->assertSee(asset($product->image_path), false)
            ->assertSee('Chitato Lite')
            ->assertDontSee('Pop Mie');
    }

    public function test_unavailable_products_are_not_publicly_accessible(): void
    {
        $this->seed(DatabaseSeeder::class);
        $product = Product::where('slug', 'tahu-kocek')->firstOrFail();
        $product->update(['is_available' => false]);

        $this->get(route('products.show', $product))->assertNotFound();

        $this->get(route('products.index', ['search' => 'Tahu Kocek']))
            ->assertOk()
            ->assertSee('Produk yang kamu cari tidak ditemukan.');
    }
}
