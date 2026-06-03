<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegacySlugRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_category_slugs_redirect_to_current_slugs(): void
    {
        $this->get('/categories/electronics')->assertRedirect('/categories/electronic');
        $this->get('/categories/sports')->assertRedirect('/categories/sport');
        $this->get('/categories/kits')->assertRedirect('/categories/kit');
    }

    public function test_legacy_product_slug_prefixes_redirect_to_current_prefixes(): void
    {
        Product::query()->create([
            'category_name' => 'Electronic',
            'name' => 'Wireless Headphones',
            'slug' => 'electronic-wireless-headphones',
            'short_description' => 'Test product',
            'description' => 'Test product',
            'sku' => 'TEST-ELEC-001',
            'stock_quantity' => 10,
            'brand' => 'Zyvora',
            'featured' => false,
            'price' => 99.99,
            'old_price' => 129.99,
            'rating' => 4.5,
            'is_trending' => false,
            'status' => true,
            'sort_order' => 1,
        ]);

        $this->get('/products/electronics-wireless-headphones')
            ->assertRedirect(route('products.show', 'electronic-wireless-headphones'));
    }
}
