<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the homepage trending products.
     */
    public function run(): void
    {
        $products = [
            [
                'category_name' => 'Sports',
                'name' => 'Premium Running Shoes',
                'slug' => 'premium-running-shoes',
                'price' => 120.00,
                'old_price' => 150.00,
                'rating' => 4.5,
                'sort_order' => 1,
            ],
            [
                'category_name' => 'Electronics',
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'price' => 85.00,
                'old_price' => 100.00,
                'rating' => 4.0,
                'sort_order' => 2,
            ],
            [
                'category_name' => 'Accessories',
                'name' => 'Modern Smart Watch',
                'slug' => 'modern-smart-watch',
                'price' => 199.00,
                'old_price' => 220.00,
                'rating' => 4.6,
                'sort_order' => 3,
            ],
            [
                'category_name' => 'Fashion',
                'name' => 'Premium Fashion Hoodie',
                'slug' => 'premium-fashion-hoodie',
                'price' => 60.00,
                'old_price' => 80.00,
                'rating' => 4.1,
                'sort_order' => 4,
            ],
            [
                'category_name' => 'Beauty',
                'name' => 'Luxury Beauty Kit',
                'slug' => 'luxury-beauty-kit',
                'price' => 95.00,
                'old_price' => 120.00,
                'rating' => 4.7,
                'sort_order' => 5,
            ],
            [
                'category_name' => 'Home Living',
                'name' => 'Modern Bedroom Lamp',
                'slug' => 'modern-bedroom-lamp',
                'price' => 140.00,
                'old_price' => 160.00,
                'rating' => 4.2,
                'sort_order' => 6,
            ],
            [
                'category_name' => 'Lifestyle',
                'name' => 'Premium Travel Backpack',
                'slug' => 'premium-travel-backpack',
                'price' => 75.00,
                'old_price' => 95.00,
                'rating' => 4.8,
                'sort_order' => 7,
            ],
            [
                'category_name' => 'Accessories',
                'name' => 'Stylish Sunglasses',
                'slug' => 'stylish-sunglasses',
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
