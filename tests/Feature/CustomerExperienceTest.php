<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_manage_saved_addresses_but_not_another_customers_address(): void
    {
        $customer = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($customer)->post(route('addresses.store'), $this->addressData())->assertRedirect();
        $address = $customer->addresses()->firstOrFail();

        $this->assertTrue($address->is_default);
        $this->actingAs($other)
            ->put(route('addresses.update', $address), $this->addressData(['label' => 'Other']))
            ->assertRedirect(route('addresses.index'))
            ->assertSessionHas('error', 'This address is not available for your account.');
        $this->actingAs($customer)->delete(route('addresses.destroy', $address))->assertRedirect();
        $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
    }

    public function test_checkout_can_save_delivery_address_and_creates_customer_notification(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();

        $this->actingAs($customer)->withSession(['cart' => [$product->id => 1]])->post(route('checkout.store'), [
            'customer_name' => $customer->name,
            'email' => $customer->email,
            'phone' => '01700000000',
            'address' => '123 Test Road',
            'city' => 'Dhaka',
            'postal_code' => '1200',
            'payment_method' => 'cash_on_delivery',
            'save_address' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('addresses', ['user_id' => $customer->id, 'address' => '123 Test Road']);
        $this->assertDatabaseHas('customer_notifications', ['user_id' => $customer->id, 'type' => 'order']);
        $this->assertDatabaseHas('account_activities', ['user_id' => $customer->id, 'type' => 'order_placed']);
    }

    public function test_customer_can_request_cancellation_and_admin_can_approve_it(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->product(['stock_quantity' => 3]);
        $order = $this->order($customer);
        $order->items()->create([
            'product_id' => $product->id, 'product_name' => $product->name, 'product_slug' => $product->slug,
            'sku' => $product->sku, 'unit_price' => $product->price, 'quantity' => 2, 'subtotal' => 120,
        ]);

        $this->actingAs($customer)->post(route('orders.cancellation-request', $order), [
            'reason' => 'I ordered this product by mistake.',
        ])->assertRedirect();
        $this->actingAs($customer)->post(route('orders.cancellation-request', $order), [
            'reason' => 'This duplicate request must not be accepted.',
        ])->assertSessionHasErrors('reason');

        $this->actingAs($admin)->patch(route('admin.orders.cancellation.resolve', $order), [
            'decision' => 'approved', 'admin_note' => 'Approved before dispatch.',
        ])->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('order_cancellation_requests', ['order_id' => $order->id, 'status' => 'approved']);
    }

    public function test_customer_is_redirected_from_another_customers_cancellation_request(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = $this->order($owner);

        $this->actingAs($other)
            ->post(route('orders.cancellation-request', $order), [
                'reason' => 'I should not be able to cancel this order.',
            ])
            ->assertRedirect(route('orders.index'))
            ->assertSessionHas('error', 'This order is not available for your account.');

        $this->assertDatabaseMissing('order_cancellation_requests', ['order_id' => $order->id]);
    }

    public function test_only_delivered_order_customer_can_leave_verified_review(): void
    {
        $customer = User::factory()->create();
        $other = User::factory()->create();
        $product = $this->product();
        $order = $this->order($customer, ['status' => 'delivered']);
        $order->items()->create([
            'product_id' => $product->id, 'product_name' => $product->name, 'product_slug' => $product->slug,
            'sku' => $product->sku, 'unit_price' => $product->price, 'quantity' => 1, 'subtotal' => 60,
        ]);
        $review = ['rating' => 5, 'title' => 'Excellent', 'comment' => 'A genuinely excellent premium product.'];

        $this->actingAs($other)
            ->post(route('products.reviews.store', $product), $review)
            ->assertRedirect(route('products.show', $product))
            ->assertSessionHas('error', 'Only delivered-order customers can review this product.');
        $this->actingAs($customer)->post(route('products.reviews.store', $product), $review)->assertRedirect();
        $this->assertDatabaseHas('product_reviews', ['user_id' => $customer->id, 'product_id' => $product->id, 'rating' => 5]);
    }

    public function test_notifications_and_account_activity_are_private(): void
    {
        $customer = User::factory()->create();
        $other = User::factory()->create();
        $notification = $customer->customerNotifications()->create([
            'type' => 'order', 'title' => 'Order update', 'message' => 'Your order moved forward.',
        ]);
        $customer->accountActivities()->create(['type' => 'signed_in', 'description' => 'Signed in.']);

        $this->actingAs($customer)->get(route('notifications.index'))->assertOk()->assertSee('Order update');
        $this->actingAs($other)->get(route('notifications.read', $notification))->assertNotFound();
        $this->actingAs($customer)->get(route('account-activity.index'))->assertOk()->assertSee('Signed in.');
    }

    public function test_notification_action_url_does_not_redirect_to_external_sites(): void
    {
        $customer = User::factory()->create();
        $notification = $customer->customerNotifications()->create([
            'type' => 'security',
            'title' => 'Security notice',
            'message' => 'External action URLs are ignored.',
            'action_url' => 'https://example.com/phishing',
        ]);

        $this->actingAs($customer)
            ->from(route('notifications.index'))
            ->get(route('notifications.read', $notification))
            ->assertRedirect(route('notifications.index'));
    }

    private function addressData(array $attributes = []): array
    {
        return array_merge([
            'label' => 'Home', 'recipient_name' => 'Test Customer', 'phone' => '01700000000',
            'address' => '123 Test Road', 'city' => 'Dhaka', 'postal_code' => '1200',
        ], $attributes);
    }

    private function product(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'category_name' => 'Fashion', 'name' => 'Premium Product', 'slug' => 'premium-product',
            'sku' => 'PREM-001', 'stock_quantity' => 10, 'brand' => 'Zyvora', 'featured' => false,
            'price' => 60, 'old_price' => 75, 'rating' => 4.5, 'is_trending' => false, 'status' => true, 'sort_order' => 1,
        ], $attributes));
    }

    private function order(User $user, array $attributes = []): Order
    {
        return Order::query()->create(array_merge([
            'user_id' => $user->id, 'order_number' => 'ZYV-'.strtoupper(fake()->unique()->bothify('###???')),
            'customer_name' => $user->name, 'email' => $user->email, 'phone' => '01700000000',
            'address' => 'Test Address', 'city' => 'Dhaka', 'subtotal' => 120, 'shipping_amount' => 0, 'total' => 120,
            'payment_method' => 'cash_on_delivery', 'payment_status' => 'pending', 'status' => 'pending', 'placed_at' => now(),
        ], $attributes));
    }
}
