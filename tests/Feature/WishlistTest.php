<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_saving_product(): void
    {
        $product = $this->product();

        $this->post(route('wishlist.store', $product))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_save_product_only_once_and_see_header_count(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $product = $this->product();

        $this->actingAs($customer)->post(route('wishlist.store', $product))->assertRedirect();
        $this->actingAs($customer)->post(route('wishlist.store', $product))->assertRedirect();

        $this->assertDatabaseCount('wishlists', 1);

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('header-wishlist-count', false)
            ->assertSee('bi-heart-fill', false);
    }

    public function test_customer_wishlist_is_private(): void
    {
        $owner = User::factory()->create(['is_admin' => false]);
        $otherCustomer = User::factory()->create(['is_admin' => false]);
        $product = $this->product();
        $owner->wishlistProducts()->attach($product);

        $this->actingAs($otherCustomer)
            ->get(route('wishlist.index'))
            ->assertOk()
            ->assertDontSee($product->name);
    }

    public function test_customer_can_remove_product_from_wishlist(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $product = $this->product();
        $customer->wishlistProducts()->attach($product);

        $this->actingAs($customer)
            ->delete(route('wishlist.destroy', $product))
            ->assertRedirect();

        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_customer_can_move_available_wishlist_product_to_cart(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $product = $this->product(['stock_quantity' => 3]);
        $customer->wishlistProducts()->attach($product);

        $this->actingAs($customer)
            ->post(route('wishlist.move-to-cart', $product))
            ->assertRedirect()
            ->assertSessionHas('cart', [$product->id => 1]);

        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_unavailable_product_stays_in_wishlist_when_move_to_cart_fails(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);
        $product = $this->product(['stock_quantity' => 0]);
        $customer->wishlistProducts()->attach($product);

        $this->actingAs($customer)
            ->post(route('wishlist.move-to-cart', $product))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_admin_is_redirected_from_customer_wishlist(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('wishlist.index'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_product_details_always_receives_safe_wishlist_state(): void
    {
        $product = $this->product();
        $customer = User::factory()->create(['is_admin' => false]);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Add to Wishlist');

        $this->actingAs($admin)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Add to Wishlist');

        $customer->wishlistProducts()->attach($product);

        $this->actingAs($customer)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Saved to Wishlist');
    }

    private function product(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'category_name' => 'Fashion',
            'name' => 'Wishlist Premium Product',
            'slug' => 'wishlist-premium-product-'.fake()->unique()->numerify('###'),
            'short_description' => 'Premium wishlist product',
            'description' => 'Premium wishlist product',
            'sku' => 'WISH-'.fake()->unique()->numerify('###'),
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
}
