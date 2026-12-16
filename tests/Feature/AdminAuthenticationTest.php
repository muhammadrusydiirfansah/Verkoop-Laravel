<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Department;
use App\Models\OrganizationMember;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Role;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_is_available_and_redirects_authenticated_users(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk()
            ->assertViewIs('auth.admin-login')
            ->assertSee('Masuk ke Dashboard')
            ->assertSee('name="_token"', false);

        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_valid_login_regenerates_the_session_and_opens_dashboard(): void
    {
        $admin = $this->createAdmin();
        $previousSessionId = session()->getId();

        $response = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'test-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_invalid_credentials_are_rejected_with_a_generic_error(): void
    {
        $this->createAdmin();

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'admin@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors([
                'email' => 'Email atau kata sandi tidak valid, atau akun tidak memiliki akses aktif.',
            ]);

        $this->assertGuest();
    }

    public function test_inactive_users_cannot_login_or_open_the_dashboard(): void
    {
        $admin = $this->createAdmin(['is_active' => false]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $admin->email,
                'password' => 'test-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_the_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_shows_only_active_and_available_records(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create([
            'name' => 'Kategori aktif',
            'slug' => 'kategori-aktif',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $inactiveCategory = Category::create([
            'name' => 'Kategori nonaktif',
            'slug' => 'kategori-nonaktif',
            'is_active' => false,
        ]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Produk tersedia',
            'slug' => 'produk-tersedia',
            'price' => 1000,
            'is_available' => true,
        ]);
        Product::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Produk tidak tersedia',
            'slug' => 'produk-tidak-tersedia',
            'price' => 1000,
            'is_available' => false,
        ]);
        Partner::create(['name' => 'Mitra aktif', 'slug' => 'mitra-aktif', 'is_active' => true]);
        Partner::create(['name' => 'Mitra nonaktif', 'slug' => 'mitra-nonaktif', 'is_active' => false]);
        Banner::create([
            'slug' => 'banner-published',
            'title' => 'Banner published',
            'image_path' => 'assets/images/banner/Higenis_sehat.jpg',
            'is_published' => true,
        ]);
        Banner::create([
            'slug' => 'banner-draft',
            'title' => 'Banner draft',
            'image_path' => 'assets/images/banner/Higenis_sehat.jpg',
            'is_published' => false,
        ]);
        OrganizationMember::create([
            'slug' => 'anggota-aktif',
            'name' => 'Anggota aktif',
            'position' => 'Anggota',
            'is_active' => true,
        ]);
        OrganizationMember::create([
            'slug' => 'anggota-nonaktif',
            'name' => 'Anggota nonaktif',
            'position' => 'Anggota',
            'is_active' => false,
        ]);
        Schedule::create([
            'day' => 'Senin',
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'is_active' => true,
        ]);
        Schedule::create([
            'day' => 'Selasa',
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('pages.admin.dashboard')
            ->assertSee('Produk tersedia')
            ->assertSee('Kategori aktif')
            ->assertSee('Mitra aktif')
            ->assertSee('Banner terbit')
            ->assertSee('Anggota aktif')
            ->assertSee('Jadwal aktif')
            ->assertSee('>1</strong>', false);
    }

    public function test_super_admin_can_open_the_dashboard(): void
    {
        $superAdmin = $this->createAdmin([], 'super_admin');

        $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_user_without_a_valid_role_is_logged_out_of_admin_routes(): void
    {
        $userWithoutRole = (new User)->forceFill([
            'id' => 999,
            'name' => 'Roleless user',
            'email' => 'roleless@example.test',
            'is_active' => true,
            'role_id' => null,
        ]);

        $this->actingAs($userWithoutRole)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('status');

        $this->assertGuest();
    }

    public function test_admin_is_forbidden_from_super_admin_only_routes(): void
    {
        Route::middleware(['auth', 'role:super_admin'])
            ->get('/_test/super-admin-only', fn () => response()->noContent());

        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get('/_test/super-admin-only')
            ->assertForbidden();

        $superAdmin = $this->createAdmin([], 'super_admin');

        $this->actingAs($superAdmin)
            ->get('/_test/super-admin-only')
            ->assertNoContent();
    }

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('status');

        $this->assertGuest();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    private function createAdmin(array $attributes = [], string $roleName = 'admin'): User
    {
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['label' => $roleName === 'super_admin' ? 'Super Admin' : 'Admin'],
        );

        return User::factory()->create(array_merge([
            'role_id' => $role->id,
            'password' => 'test-password',
        ], $attributes));
    }
}
