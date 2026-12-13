<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'slug' => 'higienis-sehat',
                'badge' => 'Higienis & Sehat',
                'title' => 'Etalase Kantin Mandiri & Menu Pilihan',
                'description' => 'Sajian favorit mahasiswa seperti Tahu Kocek, Dimsum lembut, kudapan lezat, dan aneka roti segar setiap hari kuliah.',
                'image_path' => 'assets/images/banner/Higenis_sehat.jpg',
                'image_alt' => 'Suasana Kantin Verkoop',
            ],
            [
                'slug' => 'kantin-verkoop',
                'badge' => 'Kantin Verkoop',
                'title' => 'Tempat Belanja Praktis Mahasiswa',
                'description' => 'Nikmati berbagai pilihan makanan dan kebutuhan mahasiswa dengan mudah di Kantin Verkoop.',
                'image_path' => 'assets/images/banner/Kantin_verkoop.jpg',
                'image_alt' => 'Suasana Kantin',
            ],
            [
                'slug' => 'produk-pilihan',
                'badge' => 'Produk Pilihan',
                'title' => 'Beragam Produk untuk Kebutuhanmu',
                'description' => 'Temukan berbagai pilihan makanan ringan, minuman, dan kebutuhan lainnya.',
                'image_path' => 'assets/images/banner/Produk_pilihan.jpg',
                'image_alt' => 'Produk Kantin Verkoop',
            ],
        ];

        foreach ($banners as $index => $banner) {
            $banner['sort_order'] = $index + 1;
            $banner['is_published'] = true;

            $storedBanner = Banner::firstOrCreate(['slug' => $banner['slug']], $banner);

            if ($storedBanner->image_alt === null) {
                $storedBanner->image_alt = $banner['image_alt'];
                $storedBanner->save();
            }
        }
    }
}
