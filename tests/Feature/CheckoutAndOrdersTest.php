<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutAndOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_checkout(): void
    {
        $this->get(route('checkout.create'))->assertRedirect(route('login'));
    }

    public function test_customer_can_place_order_and_stock_and_cart_are_updated(): void
    {
        $user = User::factory()->create();
        $product = $this->product(['stock_quantity' => 5, 'price' => 60]);

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), $this->checkoutData());

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('orders.confirmation', $order));
        $response->assertSessionMissing('cart');

        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertSame('120.00', $order->subtotal);
        $this->assertSame('0.00', $order->shipping_amount);
        $this->assertSame('120.00', $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'subtotal' => 120,
        ]);
    }

    public function test_customer_is_redirected_from_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $order = $this->order($owner);

        $this->actingAs($otherCustomer)
            ->get(route('orders.show', $order))
            ->assertRedirect(route('orders.index'))
            ->assertSessionHas('error', 'This order is not available for your account.');
    }

    public function test_admin_can_cancel_order_and_stock_is_restored(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->product(['stock_quantity' => 3]);
        $order = $this->order($customer);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_slug' => $product->slug,
            'sku' => $product->sku,
            'unit_price' => $product->price,
            'quantity' => 2,
            'subtotal' => 120,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), [
                'status' => 'cancelled',
                'payment_status' => 'pending',
            ])
            ->assertRedirect();

        $this->assertSame(5, $product->fresh()->stock_quantity);
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    private function product(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'category_name' => 'Fashion',
            'name' => 'Test Premium Product',
            'slug' => 'test-premium-product',
            'short_description' => 'Test product',
            'description' => 'Test product',
            'sku' => 'TEST-001',
            'stock_quantity' => 10,
            'brand' => 'Zyvora',
            'featured' => false,
            'price' => 60,
            'old_price' => 75,
            'rating' => 4.5,
            'is_trending' => false,
            'status' => true,
            'sort_order' => 1,
        ], $attributes));
    }

    private function order(User $user): Order
    {
        return Order::query()->create([
            'user_id' => $user->id,
            'order_number' => 'ZYV-TEST-'.strtoupper(fake()->unique()->bothify('###???')),
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '01700000000',
            'address' => 'Test Address',
            'city' => 'Dhaka',
            'subtotal' => 120,
            'shipping_amount' => 0,
            'total' => 120,
            'payment_method' => 'cash_on_delivery',
            'payment_status' => 'pending',
            'status' => 'pending',
            'placed_at' => now(),
        ]);
    }

    private function checkoutData(): array
    {
        return [
            'customer_name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '01700000000',
            'address' => '123 Test Road',
            'city' => 'Dhaka',
            'postal_code' => '1200',
            'notes' => 'Call before delivery.',
            'payment_method' => 'cash_on_delivery',
        ];
    }
}
