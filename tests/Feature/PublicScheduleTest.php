<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\WebsiteInformation;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_page_renders_active_rosters_and_database_introduction(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('schedules.index'));

        $response->assertOk()
            ->assertViewIs('pages.schedule')
            ->assertSee('Jadwal Penjaga')
            ->assertSee('Hasanah Nur Ana')
            ->assertSee('07.00 – 15.00 WIB')
            ->assertSee('Kantin Verkoop Jurusan Kesehatan dikelola')
            ->assertSee('LITBANG');

        $this->assertSame(6, substr_count($response->getContent(), '<tr>'));
    }

    public function test_schedule_search_and_day_filter_narrow_results_and_keep_form_values(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('schedules.index', [
            'search' => 'Jingga',
            'day' => 'Rabu',
        ]));

        $response->assertOk()
            ->assertSee('Jingga Adelia Nabila')
            ->assertSee('value="Rabu" selected', false)
            ->assertSee('value="Jingga"', false)
            ->assertDontSee('Senin</td>', false)
            ->assertDontSee('Hasanah Nur Ana');

        $this->assertSame(2, substr_count($response->getContent(), '<tr>'));
    }

    public function test_schedule_search_returns_accessible_empty_state_when_no_roster_matches(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('schedules.index', [
            'search' => 'Nama tidak ada',
            'day' => 'Senin',
        ]))
            ->assertOk()
            ->assertSee('Jadwal penjaga tidak ditemukan.')
            ->assertDontSee('<table', false);
    }

    public function test_inactive_schedules_are_not_publicly_listed(): void
    {
        $this->seed(DatabaseSeeder::class);
        Schedule::where('day', 'Senin')->update(['is_active' => false]);

        $this->get(route('schedules.index'))
            ->assertOk()
            ->assertDontSee('Senin</td>', false)
            ->assertSee('Selasa');
    }

    public function test_consignment_page_uses_published_information_and_the_qr_asset(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('consignment.index'))
            ->assertOk()
            ->assertViewIs('pages.consignment')
            ->assertSee('Panduan lengkap dan transparan')
            ->assertSee('Tahap 1 : Menghubungi Koordinator')
            ->assertSee('Kriteria Produk')
            ->assertSee('kemasan yang bersih, rapi')
            ->assertSee(asset('assets/images/alur/qr-code.png'), false);

        $this->assertFileExists(public_path('assets/images/alur/qr-code.png'));
    }

    public function test_consignment_information_is_escaped_in_blade(): void
    {
        $this->seed(DatabaseSeeder::class);
        WebsiteInformation::where('slug', 'consignment-step-1')
            ->update(['content' => '<script>alert(1)</script>']);

        $this->get(route('consignment.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
