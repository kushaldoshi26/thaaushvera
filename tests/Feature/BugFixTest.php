<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BugFixTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $level = 'super', string $role = 'super_admin'): User
    {
        return User::create(['name' => 'Admin', 'email' => 'a' . uniqid() . '@example.com', 'password' => 'secret123', 'role' => $role, 'admin_level' => $level, 'is_active' => true]);
    }

    private function product(array $extra = []): Product
    {
        return Product::create($extra + ['name' => 'Ashvattha Classic', 'description' => 'Drops', 'price' => 100, 'stock' => 5, 'track_inventory' => true, 'is_active' => true]);
    }

    // ── Coupons ──────────────────────────────────────────────────────────────

    public function test_coupon_validation_and_toggle(): void
    {
        $admin = $this->admin();
        $base = ['code' => 'BIG', 'type' => 'percentage', 'value' => 500];

        $this->actingAs($admin)->postJson('/api/admin/coupons', $base)->assertStatus(422)->assertJsonValidationErrors('value');
        $this->actingAs($admin)->postJson('/api/admin/coupons', ['value' => 10] + $base)->assertCreated();

        $coupon = Coupon::first();
        $this->actingAs($admin)->putJson("/api/admin/coupons/{$coupon->id}", ['type' => 'bogus'])->assertStatus(422);
        $this->actingAs($admin)->putJson("/api/admin/coupons/{$coupon->id}", ['value' => 500])->assertStatus(422);
        $this->actingAs($admin)->putJson("/api/admin/coupons/{$coupon->id}", ['type' => 'fixed', 'value' => 500])->assertOk();
        $this->assertEquals(500, $coupon->fresh()->value);

        // Toggle with no body flips the state instead of failing.
        $this->assertTrue($coupon->fresh()->is_active);
        $this->actingAs($admin)->putJson("/api/admin/coupons/{$coupon->id}/toggle")->assertOk();
        $this->assertFalse($coupon->fresh()->is_active);
        $this->actingAs($admin)->putJson("/api/admin/coupons/{$coupon->id}/toggle", ['is_active' => true])->assertOk();
        $this->assertTrue($coupon->fresh()->is_active);
    }

    // ── Hidden products ──────────────────────────────────────────────────────

    public function test_inactive_products_are_hidden_from_public_api(): void
    {
        $shown = $this->product(['name' => 'Shown']);
        $hidden = $this->product(['name' => 'Hidden', 'is_active' => false]);

        $names = collect($this->getJson('/api/products')->assertOk()->json('data'))->pluck('name')->all();
        $this->assertContains('Shown', $names);
        $this->assertNotContains('Hidden', $names);

        $this->getJson("/api/products/{$shown->id}")->assertOk();
        $this->getJson("/api/products/{$hidden->id}")->assertNotFound();

        // The admin can still read and re-activate it.
        $admin = $this->admin();
        $this->actingAs($admin)->getJson("/api/admin/products/{$hidden->id}")->assertOk();
        $this->actingAs($admin)->putJson("/api/admin/products/{$hidden->id}", ['is_active' => true])->assertOk();
        $this->getJson("/api/products/{$hidden->id}")->assertOk();
    }

    // ── Admin creation ───────────────────────────────────────────────────────

    public function test_admin_created_through_management_api_gets_a_level(): void
    {
        $super = $this->admin();
        foreach (['manager' => ['manager', 'admin'], 'support' => ['staff', 'admin'], 'super_admin' => ['super', 'super_admin']] as $role => [$level, $dbRole]) {
            $this->actingAs($super)->postJson('/api/admin/admins', [
                'name' => ucfirst($role), 'email' => "$role@example.com", 'password' => 'long-admin-passphrase-1', 'admin_role' => $role,
            ])->assertCreated();

            $user = User::where('email', "$role@example.com")->first();
            $this->assertSame($level, $user->admin_level);
            $this->assertSame($dbRole, $user->role);
        }

        $manager = User::where('email', 'manager@example.com')->first();
        $this->actingAs($super)->putJson("/api/admin/admins/{$manager->id}", ['admin_role' => 'support'])->assertOk();
        $this->assertSame('staff', $manager->fresh()->admin_level);
    }

    // ── Sales report ─────────────────────────────────────────────────────────

    public function test_sales_report_runs_for_every_period(): void
    {
        $admin = $this->admin();
        foreach (['day', 'week', 'month', 'year'] as $period) {
            $this->actingAs($admin)->getJson("/api/admin/analytics/sales-report?period=$period")->assertOk()->assertJsonPath('period', $period);
        }
    }

    // ── Banners ──────────────────────────────────────────────────────────────

    private function banner(array $extra = []): Banner
    {
        return Banner::create($extra + ['title' => 'Sale', 'image_url' => 'img/hero.webp', 'is_active' => true, 'rotation_time' => 4]);
    }

    public function test_only_live_banners_are_public_and_ordered(): void
    {
        $this->banner(['title' => 'Second', 'display_order' => 2]);
        $this->banner(['title' => 'First', 'display_order' => 1]);
        $this->banner(['title' => 'Off', 'is_active' => false]);
        $this->banner(['title' => 'Future', 'start_date' => now()->addDay()]);
        $this->banner(['title' => 'Past', 'end_date' => now()->subDay()]);
        $this->banner(['title' => 'Window', 'display_order' => 3, 'start_date' => now()->subDay(), 'end_date' => now()->addDay()]);

        $this->assertSame(['First', 'Second', 'Window'], collect($this->getJson('/api/banners')->assertOk()->json('data'))->pluck('title')->all());
        $this->assertSame(['First', 'Second', 'Window'], Banner::live()->pluck('title')->all());
    }

    public function test_home_shows_carousel_only_when_there_are_banners(): void
    {
        $this->get('/')->assertOk()->assertSee('class="hero"', false)->assertDontSee('data-banner-carousel', false);

        $this->banner(['title' => 'Diwali', 'link_url' => '/products', 'rotation_time' => 7]);
        $this->banner(['title' => 'Evil', 'link_url' => 'javascript:alert(1)']);
        $response = $this->get('/')->assertOk();
        $response->assertSee('data-banner-carousel', false)->assertSee('data-seconds="7"', false)->assertDontSee('class="hero"', false);
        $response->assertSee('href="/products"', false)->assertDontSee('javascript:alert', false);
    }

    public function test_admin_can_manage_banners_with_image_upload(): void
    {
        $admin = $this->admin();
        $image = fn () => UploadedFile::fake()->image('b.png', 2400, 900);

        $this->actingAs($admin)->postJson('/api/admin/banners', ['title' => 'No image'])->assertStatus(422);
        $this->actingAs($admin)->postJson('/api/admin/banners', ['title' => 'Bad link', 'image_file' => $image(), 'link_url' => 'javascript:alert(1)'])->assertStatus(422);

        $created = $this->actingAs($admin)->post('/api/admin/banners', [
            'title' => 'Winter', 'image_file' => $image(), 'rotation_time' => 6, 'display_order' => 1, 'is_active' => 1,
            'start_date' => now()->subHour()->toIso8601String(), 'end_date' => now()->addDay()->toIso8601String(),
        ], ['Accept' => 'application/json'])->assertCreated();

        $banner = Banner::findOrFail($created->json('id'));
        $this->assertMatchesRegularExpression('#^media/\d+$#', $banner->image_url);
        $this->get('/' . $banner->image_url)->assertOk();
        $this->assertCount(1, $this->getJson('/api/banners')->json('data'));

        $this->actingAs($admin)->put("/api/admin/banners/{$banner->id}/toggle")->assertOk();
        $this->assertCount(0, $this->getJson('/api/banners')->json('data'));
        $this->actingAs($admin)->putJson("/api/admin/banners/{$banner->id}/toggle")->assertOk();

        // Rejects a bad rotation time and an end before the start.
        $this->actingAs($admin)->putJson("/api/admin/banners/{$banner->id}", ['title' => 'Winter', 'rotation_time' => 1])->assertStatus(422);
        $this->actingAs($admin)->putJson("/api/admin/banners/{$banner->id}", ['title' => 'Winter', 'start_date' => now()->addDay()->toIso8601String(), 'end_date' => now()->toIso8601String()])->assertStatus(422);

        $mediaId = (int) substr($banner->image_url, 6);
        $this->actingAs($admin)->deleteJson("/api/admin/banners/{$banner->id}")->assertOk();
        $this->assertNull(DB::table('media')->find($mediaId));

        // Staff are read-only.
        $staff = $this->admin('staff', 'admin');
        $this->actingAs($staff)->postJson('/api/admin/banners', ['title' => 'x'])->assertForbidden();
    }
}
