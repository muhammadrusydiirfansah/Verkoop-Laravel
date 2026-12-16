<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\OrganizationMember;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Schedule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $statistics = [
            [
                'label' => 'Produk tersedia',
                'value' => Product::query()->where('is_available', true)->count(),
                'icon' => 'bi-box-seam',
            ],
            [
                'label' => 'Kategori aktif',
                'value' => Category::query()->where('is_active', true)->count(),
                'icon' => 'bi-grid',
            ],
            [
                'label' => 'Mitra aktif',
                'value' => Partner::query()->where('is_active', true)->count(),
                'icon' => 'bi-people',
            ],
            [
                'label' => 'Banner terbit',
                'value' => Banner::query()->where('is_published', true)->count(),
                'icon' => 'bi-images',
            ],
            [
                'label' => 'Anggota aktif',
                'value' => OrganizationMember::query()->where('is_active', true)->count(),
                'icon' => 'bi-person-badge',
            ],
            [
                'label' => 'Jadwal aktif',
                'value' => Schedule::query()->where('is_active', true)->count(),
                'icon' => 'bi-calendar-week',
            ],
        ];

        return view('pages.admin.dashboard', compact('statistics'));
    }
}
