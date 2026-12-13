<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Partner;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $dataPath = __DIR__.'/data/legacy_products.json';
        $contents = file_get_contents($dataPath);

        if ($contents === false) {
            throw new RuntimeException("Unable to read legacy product data at {$dataPath}.");
        }

        $products = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);

        foreach ($products as $product) {
            $category = Category::where('name', $product['category'])->firstOrFail();
            $partnerId = null;

            if ($product['partner'] !== '') {
                $partner = Partner::where('name', $product['partner'])->firstOrFail();
                $partnerId = $partner->id;
            }

            $slug = Str::slug($product['name']);

            Product::unguarded(fn () => Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'id' => $product['id'],
                    'category_id' => $category->id,
                    'partner_id' => $partnerId,
                    'name' => $product['name'],
                    'slug' => $slug,
                    'price' => $product['price'],
                    'description' => $product['description'],
                    'image_path' => $product['image'],
                    'icon' => $product['icon'],
                    'is_available' => true,
                ],
            ));
        }
    }
}
