<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            PartnerSeeder::class,
            ProductSeeder::class,
            BannerSeeder::class,
            OrganizationMemberSeeder::class,
            ScheduleSeeder::class,
            WebsiteInformationSeeder::class,
            HomeStatisticSeeder::class,
        ]);
    }
}
