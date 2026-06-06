<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\NewsletterSubscription;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndBusinessPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_pages_render_with_dynamic_meta(): void
    {
        $this->get(route('pages.show', 'privacy'))
            ->assertOk()
            ->assertSee('<title>Privacy Policy | Zyvora</title>', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('Privacy Policy');
    }

    public function test_newsletter_subscription_is_stored_once(): void
    {
        $this->post(route('newsletter.store'), [
            'email' => 'SHOPPER@EXAMPLE.COM',
            'source' => 'homepage',
        ])->assertRedirect();

        $this->post(route('newsletter.store'), [
            'email' => 'shopper@example.com',
            'source' => 'homepage',
        ])->assertRedirect();

        $this->assertSame(1, NewsletterSubscription::query()->count());
        $this->assertDatabaseHas('newsletter_subscriptions', [
            'email' => 'shopper@example.com',
            'source' => 'homepage',
        ]);
    }

    public function test_sitemap_includes_public_store_urls(): void
    {
        $category = Category::query()->create([
            'name' => 'Fashion',
            'slug' => 'fashion',
            'product_count' => 1,
            'status' => true,
            'sort_order' => 1,
        ]);
        $product = $this->product();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('home'), false)
            ->assertSee(route('pages.show', 'about'), false)
            ->assertSee(route('categories.show', $category), false)
            ->assertSee(route('products.show', $product), false);
    }

    public function test_product_page_outputs_product_specific_seo(): void
    {
        $product = $this->product([
            'name' => 'Premium Test Jacket',
            'slug' => 'premium-test-jacket',
            'short_description' => 'A sharp premium jacket for Zyvora shoppers.',
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('<title>Premium Test Jacket | Zyvora</title>', false)
            ->assertSee('A sharp premium jacket for Zyvora shoppers.', false)
            ->assertSee('property="og:image"', false);
    }

    private function product(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'category_name' => 'Fashion',
            'name' => 'Test Product',
            'slug' => 'test-product',
            'short_description' => 'Test product description.',
            'description' => 'Detailed product description.',
            'sku' => 'SEO-001',
            'stock_quantity' => 10,
            'brand' => 'Zyvora',
            'featured' => true,
            'price' => 99,
            'old_price' => 129,
            'rating' => 4.5,
            'is_trending' => true,
            'status' => true,
            'sort_order' => 1,
        ], $attributes));
    }
}
