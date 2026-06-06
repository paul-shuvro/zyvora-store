<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStoreManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_reports_customers_reviews_and_invoice(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $product = $this->product(['stock_quantity' => 3]);
        $order = $this->order($customer);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_slug' => $product->slug,
            'unit_price' => 60,
            'quantity' => 2,
            'subtotal' => 120,
        ]);
        ProductReview::query()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'rating' => 5,
            'comment' => 'Excellent product quality.',
            'is_approved' => false,
        ]);

        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Top Selling Products');
        $this->actingAs($admin)->get(route('admin.customers.index'))->assertOk()->assertSee($customer->email);
        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk()->assertSee('Excellent product quality.');
        $this->actingAs($admin)->get(route('admin.orders.invoice', $order))->assertOk()->assertSee($order->order_number);
    }

    public function test_admin_can_create_coupon_and_customer_checkout_uses_it(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $product = $this->product(['price' => 100, 'stock_quantity' => 5]);

        $this->actingAs($admin)->post(route('admin.coupons.store'), [
            'code' => 'SAVE10',
            'type' => 'fixed',
            'value' => 10,
            'minimum_order_amount' => 50,
            'status' => 1,
        ])->assertRedirect();

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Customer',
                'email' => 'customer@example.com',
                'phone' => '01700000000',
                'address' => 'Test address',
                'city' => 'Dhaka',
                'coupon_code' => 'SAVE10',
                'payment_method' => 'cash_on_delivery',
            ])
            ->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('SAVE10', $order->coupon_code);
        $this->assertSame('10.00', $order->discount_amount);
        $this->assertSame('90.00', $order->total);
        $this->assertSame(1, Coupon::query()->where('code', 'SAVE10')->firstOrFail()->used_count);
    }

    private function product(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'category_name' => 'Fashion',
            'name' => 'Report Product',
            'slug' => 'report-product',
            'stock_quantity' => 10,
            'price' => 60,
            'rating' => 4.5,
            'featured' => false,
            'is_trending' => false,
            'status' => true,
            'sort_order' => 1,
        ], $attributes));
    }

    private function order(User $user): Order
    {
        return Order::query()->create([
            'user_id' => $user->id,
            'order_number' => 'ZYV-REPORT-001',
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '01700000000',
            'address' => 'Test address',
            'city' => 'Dhaka',
            'subtotal' => 120,
            'shipping_amount' => 0,
            'total' => 120,
            'payment_method' => 'cash_on_delivery',
            'payment_status' => 'pending',
            'status' => 'delivered',
            'placed_at' => now(),
        ]);
    }
}
