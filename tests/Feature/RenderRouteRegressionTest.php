<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RenderRouteRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_open_existing_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $this->actingAs($admin);

        foreach (['banners', 'inventory', 'analytics', 'activity-logs', 'management', 'pricing'] as $page) {
            $this->get(route('admin.'.$page))->assertOk()->assertViewIs('admin.'.$page);
        }
    }

    public function test_admin_management_is_reserved_for_super_admins(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'admin_level' => 'manager', 'is_active' => true]));
        $this->get(route('admin.management'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_payment_uses_the_existing_order_total(): void
    {
        config(['services.razorpay.key' => 'test-key', 'services.razorpay.secret' => 'synthetic-secret']);
        Http::preventStrayRequests();
        Http::fake(['api.razorpay.com/v1/orders' => Http::response(['id' => 'order_synthetic'])]);
        $customer = User::factory()->create();
        $order = $customer->orders()->create(['total_amount' => 1099, 'status' => 'pending']);

        $this->actingAs($customer)->get(route('payment', ['id' => $order->id]))->assertOk();
        $this->postJson('/api/payment/create-razorpay-order', ['order_id' => $order->id])
            ->assertOk()->assertJsonPath('razorpay_order_id', 'order_synthetic');
        Http::assertSent(fn ($request) => $request['amount'] === 109900 && $request['currency'] === 'INR');
    }
}
