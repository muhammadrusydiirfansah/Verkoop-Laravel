<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Jingga-Food',
            'Ibu Sri Utami',
            'Ibu Faiqori',
            'Ibu Surya',
            'Bapak Yudi',
            'Kak Memey',
            'Ibu Endang Sisyati',
            'Aynun',
        ];

        foreach ($names as $name) {
            $slug = Str::slug($name);

            Partner::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'slug' => $slug, 'is_active' => true],
            );
        }
    }
}
