<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan Berat',
                'description' => 'Menyediakan berbagai pilihan makanan lezat dengan cita rasa yang beragam, cocok untuk memenuhi kebutuhan sehari-hari.',
                'image_path' => 'assets/images/kategori/Kategori_Makanan_Berat.jpg',
                'icon' => 'bi-egg-fried',
            ],
            [
                'name' => 'Makanan Ringan',
                'description' => 'Menawarkan berbagai pilihan rasa dan jenis, mulai dari keripik, biskuit, wafer, cocok untuk membersamai waktu santai.',
                'image_path' => 'assets/images/kategori/Kategori_Makanan_Ringan.jpg',
                'icon' => 'bi-cookie',
            ],
            [
                'name' => 'Minuman',
                'description' => 'Menawarkan berbagai pilihan dengan aneka rasa dan varian, ada yang dingin juga untuk memenuhi dahaga.',
                'image_path' => 'assets/images/kategori/Kategori_Minuman.jpg',
                'icon' => 'bi-cup-straw',
            ],
            [
                'name' => 'Alat Tulis',
                'description' => 'Perlengkapan tulis dan lainnya, seperti buku, pensil, dan juga ada perlengkapan lainnya untuk kegiatan belajar.',
                'image_path' => 'assets/images/kategori/Kategori_Alat_Tulis.jpg',
                'icon' => 'bi-pencil',
            ],
        ];

        foreach ($categories as $index => $category) {
            $category['slug'] = Str::slug($category['name']);
            $category['sort_order'] = $index + 1;
            $category['is_active'] = true;

            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
