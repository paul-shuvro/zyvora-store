<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the homepage products.
     */
    public function run(): void
    {
        $products = [
            [
                'category_name' => 'Sports',
                'name' => 'Premium Running Shoes',
                'slug' => 'premium-running-shoes',
                'image' => null,
                'short_description' => 'Lightweight running shoes built for daily comfort.',
                'description' => 'Premium Running Shoes are designed for active lifestyles with breathable materials, cushioned support, and a sleek modern profile for everyday performance.',
                'sku' => 'ZYV-SHOE-001',
                'stock_quantity' => 24,
                'brand' => 'Zyvora',
                'featured' => true,
                'price' => 120.00,
                'old_price' => 150.00,
                'rating' => 4.5,
                'sort_order' => 1,
            ],
            [
                'category_name' => 'Electronics',
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'image' => null,
                'short_description' => 'Wireless headphones with immersive everyday sound.',
                'description' => 'Wireless Headphones deliver balanced audio, comfortable ear cushioning, and a clean wireless experience for work, travel, and entertainment.',
                'sku' => 'ZYV-AUD-002',
                'stock_quantity' => 18,
                'brand' => 'Zyvora Sound',
                'featured' => true,
                'price' => 85.00,
                'old_price' => 100.00,
                'rating' => 4.0,
                'sort_order' => 2,
            ],
            [
                'category_name' => 'Accessories',
                'name' => 'Modern Smart Watch',
                'slug' => 'modern-smart-watch',
                'image' => null,
                'short_description' => 'Smart wearable designed for daily productivity.',
                'description' => 'Modern Smart Watch combines a polished design with practical lifestyle tracking, notifications, and all-day comfort.',
                'sku' => 'ZYV-WATCH-003',
                'stock_quantity' => 15,
                'brand' => 'Zyvora Tech',
                'featured' => true,
                'price' => 199.00,
                'old_price' => 220.00,
                'rating' => 4.6,
                'sort_order' => 3,
            ],
            [
                'category_name' => 'Fashion',
                'name' => 'Premium Fashion Hoodie',
                'slug' => 'premium-fashion-hoodie',
                'image' => null,
                'short_description' => 'Soft premium hoodie for clean everyday style.',
                'description' => 'Premium Fashion Hoodie brings together soft fabric, a relaxed fit, and modern styling for a versatile wardrobe essential.',
                'sku' => 'ZYV-FASH-004',
                'stock_quantity' => 32,
                'brand' => 'Zyvora Wear',
                'featured' => false,
                'price' => 60.00,
                'old_price' => 80.00,
                'rating' => 4.1,
                'sort_order' => 4,
            ],
            [
                'category_name' => 'Beauty',
                'name' => 'Luxury Beauty Kit',
                'slug' => 'luxury-beauty-kit',
                'image' => null,
                'short_description' => 'Curated beauty essentials for a polished routine.',
                'description' => 'Luxury Beauty Kit includes carefully selected beauty essentials made for a refined self-care routine and a premium gifting experience.',
                'sku' => 'ZYV-BEAUTY-005',
                'stock_quantity' => 20,
                'brand' => 'Zyvora Beauty',
                'featured' => false,
                'price' => 95.00,
                'old_price' => 120.00,
                'rating' => 4.7,
                'sort_order' => 5,
            ],
            [
                'category_name' => 'Home Living',
                'name' => 'Modern Bedroom Lamp',
                'slug' => 'modern-bedroom-lamp',
                'image' => null,
                'short_description' => 'Minimal bedroom lamp with warm ambient lighting.',
                'description' => 'Modern Bedroom Lamp adds soft, warm lighting to your space with a clean shape that works beautifully with contemporary home decor.',
                'sku' => 'ZYV-HOME-006',
                'stock_quantity' => 12,
                'brand' => 'Zyvora Home',
                'featured' => false,
                'price' => 140.00,
                'old_price' => 160.00,
                'rating' => 4.2,
                'sort_order' => 6,
            ],
            [
                'category_name' => 'Lifestyle',
                'name' => 'Premium Travel Backpack',
                'slug' => 'premium-travel-backpack',
                'image' => null,
                'short_description' => 'Durable backpack made for daily travel.',
                'description' => 'Premium Travel Backpack offers smart storage, sturdy construction, and a refined look for commutes, short trips, and everyday carry.',
                'sku' => 'ZYV-BAG-007',
                'stock_quantity' => 28,
                'brand' => 'Zyvora Travel',
                'featured' => true,
                'price' => 75.00,
                'old_price' => 95.00,
                'rating' => 4.8,
                'sort_order' => 7,
            ],
            [
                'category_name' => 'Accessories',
                'name' => 'Stylish Sunglasses',
                'slug' => 'stylish-sunglasses',
                'image' => null,
                'short_description' => 'Sleek sunglasses with a premium fashion finish.',
                'description' => 'Stylish Sunglasses complete your outfit with a clean silhouette, lightweight feel, and everyday sun protection.',
                'sku' => 'ZYV-ACC-008',
                'stock_quantity' => 40,
                'brand' => 'Zyvora Style',
                'featured' => false,
                'price' => 45.00,
                'old_price' => 65.00,
                'rating' => 4.9,
                'sort_order' => 8,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                $product + [
                    'is_trending' => true,
                    'status' => true,
                ],
            );
        }
    }
}