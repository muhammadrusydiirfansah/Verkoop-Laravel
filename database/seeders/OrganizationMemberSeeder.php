<?php

namespace Database\Seeders;

use App\Models\OrganizationMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrganizationMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Shafira Maharani A.',
                'position' => 'Koordinator Departemen Kewirausahaan',
                'description' => 'Dikelola secara berdedikasi oleh Departemen Kewirausahaan (KWU) Himpunan Mahasiswa Jurusan Kesehatan Politeknik Negeri Jember.',
                'photo_path' => 'assets/images/struktur/struktur2.png',
                'is_coordinator' => true,
            ],
            [
                'name' => 'Fanisa Riski Ayu W.',
                'position' => 'Co. Program Verkoop',
                'photo_path' => 'assets/images/struktur/struktur1.png',
            ],
            [
                'name' => 'Hasanah Nur Ana',
                'position' => 'Anggota Dept. Kewirausahaan',
                'photo_path' => 'assets/images/struktur/struktur3.png',
            ],
            [
                'name' => 'Dwi Novita',
                'position' => 'Anggota Dept. Kewirausahaan',
                'photo_path' => 'assets/images/struktur/struktur4.png',
            ],
            [
                'name' => 'Kumara Hendy W.',
                'position' => 'Anggota Dept. Kewirausahaan',
                'photo_path' => 'assets/images/struktur/struktur5.png',
            ],
            [
                'name' => 'Laili Nur Qomari F.Z.',
                'position' => 'Anggota Dept. Kewirausahaan',
                'photo_path' => 'assets/images/struktur/struktur6.png',
            ],
            [
                'name' => 'Danisha Kahfi Chilla',
                'position' => 'Anggota Dept. Kewirausahaan',
                'photo_path' => 'assets/images/struktur/struktur7.png',
            ],
            [
                'name' => 'Jingga Adelia N.',
                'position' => 'Anggota Dept. Kewirausahaan',
                'photo_path' => 'assets/images/struktur/struktur8.png',
            ],
        ];

        foreach ($members as $index => $member) {
            $member['slug'] = Str::slug($member['name']);
            $member['sort_order'] = $index + 1;
            $member['is_coordinator'] ??= false;
            $member['is_active'] = true;

            OrganizationMember::firstOrCreate(['slug' => $member['slug']], $member);
        }
    }
}
