<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Officer;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'day' => 'Senin',
                'officers' => ['Hasanah Nur Ana', 'Kumara Hendy W.', 'Shafira Maharani A.'],
                'departments' => ['KWU', 'LITBANG'],
            ],
            [
                'day' => 'Selasa',
                'officers' => ['Kumara Hendy W.', 'Shafira Maharani A.', 'Danisha Kahfi Chilla', 'Laili Nur Qomari F. Z.'],
                'departments' => ['KWU', 'BPH'],
            ],
            [
                'day' => 'Rabu',
                'officers' => ['Dwi Novita', 'Fanisa Riski Ayu W.', 'Jingga Adelia Nabila', 'Danisha Kahfi Chilla'],
                'departments' => ['KWU', 'Infokom'],
            ],
            [
                'day' => 'Kamis',
                'officers' => [
                    'Hasanah Nur Ana',
                    'Fanisa Riski Ayu W.',
                    'Jingga Adelia Nabila',
                    'Laili Nur Qomari F. Z.',
                    'Danisha Kahfi Chilla',
                    'Kumara Hendy W.',
                ],
                'departments' => ['KWU', 'Sosmas'],
            ],
            [
                'day' => 'Jumat',
                'officers' => [
                    'Hasanah Nur Ana',
                    'Fanisa Riski Ayu W.',
                    'Jingga Adelia Nabila',
                    'Laili Nur Qomari F. Z.',
                    'Shafira Maharani A.',
                ],
                'departments' => ['KWU', 'SDM'],
            ],
        ];

        foreach ($entries as $scheduleIndex => $entry) {
            $schedule = Schedule::firstOrCreate(
                ['day' => $entry['day'], 'start_time' => '07:00:00'],
                [
                    'day' => $entry['day'],
                    'start_time' => '07:00:00',
                    'end_time' => '15:00:00',
                    'sort_order' => $scheduleIndex + 1,
                    'is_active' => true,
                ],
            );

            foreach ($entry['officers'] as $officerIndex => $name) {
                $officer = Officer::firstOrCreate(['name' => $name], ['name' => $name]);

                $schedule->officers()->syncWithoutDetaching([
                    $officer->id => ['sort_order' => $officerIndex + 1],
                ]);
            }

            foreach ($entry['departments'] as $departmentIndex => $name) {
                $slug = Str::slug($name);
                $department = Department::firstOrCreate(
                    ['slug' => $slug],
                    ['name' => $name, 'slug' => $slug],
                );

                $schedule->departments()->syncWithoutDetaching([
                    $department->id => ['sort_order' => $departmentIndex + 1],
                ]);
            }
        }
    }
}
