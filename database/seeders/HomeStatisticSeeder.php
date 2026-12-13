<?php

namespace Database\Seeders;

use App\Models\HomeStatistic;
use Illuminate\Database\Seeder;

class HomeStatisticSeeder extends Seeder
{
    public function run(): void
    {
        $statistics = [
            [
                'slug' => 'product-count',
                'label' => 'Menu Segar & ATK',
                'value' => null,
                'source_type' => 'products_count',
                'icon' => 'bi-shop-window',
            ],
            [
                'slug' => 'partner-count',
                'label' => 'Mitra Konsinyasi',
                'value' => null,
                'source_type' => 'partners_count',
                'icon' => 'bi-people',
            ],
            [
                'slug' => 'hygiene-claim',
                'label' => 'Halal & Higienis',
                'value' => '100%',
                'source_type' => 'manual',
                'icon' => 'bi-shield-plus',
            ],
            [
                'slug' => 'digital-payment',
                'label' => 'Pembayaran Digital',
                'value' => 'QRIS',
                'source_type' => 'manual',
                'icon' => 'bi-cash-stack',
            ],
        ];

        foreach ($statistics as $index => $statistic) {
            $statistic['sort_order'] = $index + 1;
            $statistic['is_published'] = true;

            HomeStatistic::firstOrCreate(['slug' => $statistic['slug']], $statistic);
        }
    }
}
