<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StorefrontCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_and_gateway_order_use_server_prices(): void
    {
        config([
            'app.storefront_orders_enabled' => true,
            'app.storefront_india_shipping' => 99,
            'services.razorpay.key' => 'synthetic-public-key',
            'services.razorpay.secret' => 'synthetic-test-secret',
        ]);

        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $product = Product::create(['name' => 'Synthetic bottle', 'price' => 1000, 'stock' => 10, 'is_active' => true]);
        $this->postJson('/api/cart/add', ['product_id' => $product->id, 'quantity' => 2])->assertSuccessful();

        $address = [
            'name' => 'Synthetic Customer', 'line' => '1 Test Road', 'city' => 'Gandhidham',
            'state' => 'Gujarat', 'pincode' => '370201', 'phone' => '0000000000',
        ];
        $order = $this->postJson('/api/checkout', ['address' => $address])
            ->assertCreated()->assertJsonPath('data.shipping_amount', '99.00')->json('data.id');

        $this->assertEquals(2099, $user->orders()->findOrFail($order)->total_amount);
        $this->assertSame('IN', $user->orders()->findOrFail($order)->shipping_address['country']);
        $this->assertDatabaseCount('cart_items', 0);

        Http::preventStrayRequests();
        Http::fake(['api.razorpay.com/v1/orders' => Http::response(['id' => 'order_synthetic'])]);
        $this->postJson('/api/payment/create-razorpay-order', ['order_id' => $order])
            ->assertOk()->assertJsonPath('razorpay_order_id', 'order_synthetic');
        $this->postJson('/api/payment/create-razorpay-order', ['order_id' => $order])->assertOk();
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request['amount'] == 209900 && $request['currency'] === 'INR');
    }

    public function test_customer_cannot_start_checkout_when_ordering_is_disabled(): void
    {
        config(['app.storefront_orders_enabled' => false]);
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/checkout')->assertStatus(503);
        $this->assertDatabaseCount('orders', 0);
    }
}
