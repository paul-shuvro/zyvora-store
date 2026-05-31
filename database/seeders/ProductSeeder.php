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
        $bestSellerSlugs = [
            'modern-smart-watch',
            'premium-running-shoes',
            'wireless-headphones',
            'stylish-sunglasses',
        ];

        $newArrivalSlugs = [
            'premium-fashion-hoodie',
            'luxury-beauty-kit',
            'modern-bedroom-lamp',
            'premium-travel-backpack',
        ];

        $products = [
            [
                'category_name' => 'Sports',
                'name' => 'Premium Running Shoes',
                'slug' => 'premium-running-shoes',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=900',
                'price' => 120.00,
                'old_price' => 150.00,
                'rating' => 4.5,
                'sort_order' => 1,
            ],
            [
                'category_name' => 'Electronics',
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=900',
                'price' => 85.00,
                'old_price' => 100.00,
                'rating' => 4.0,
                'sort_order' => 2,
            ],
            [
                'category_name' => 'Accessories',
                'name' => 'Modern Smart Watch',
                'slug' => 'modern-smart-watch',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=900',
                'price' => 199.00,
                'old_price' => 220.00,
                'rating' => 4.6,
                'sort_order' => 3,
            ],
            [
                'category_name' => 'Fashion',
                'name' => 'Premium Fashion Hoodie',
                'slug' => 'premium-fashion-hoodie',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=900',
                'price' => 60.00,
                'old_price' => 80.00,
                'rating' => 4.1,
                'sort_order' => 4,
            ],
            [
                'category_name' => 'Beauty',
                'name' => 'Luxury Beauty Kit',
                'slug' => 'luxury-beauty-kit',
                'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=900',
                'price' => 95.00,
                'old_price' => 120.00,
                'rating' => 4.7,
                'sort_order' => 5,
            ],
            [
                'category_name' => 'Home Living',
                'name' => 'Modern Bedroom Lamp',
                'slug' => 'modern-bedroom-lamp',
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=900',
                'price' => 140.00,
                'old_price' => 160.00,
                'rating' => 4.2,
                'sort_order' => 6,
            ],
            [
                'category_name' => 'Lifestyle',
                'name' => 'Premium Travel Backpack',
                'slug' => 'premium-travel-backpack',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=900',
                'price' => 75.00,
                'old_price' => 95.00,
                'rating' => 4.8,
                'sort_order' => 7,
            ],
            [
                'category_name' => 'Accessories',
                'name' => 'Stylish Sunglasses',
                'slug' => 'stylish-sunglasses',
                'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=900',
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
                    'is_best_seller' => in_array($product['slug'], $bestSellerSlugs, true),
                    'is_new_arrival' => in_array($product['slug'], $newArrivalSlugs, true),
                    'status' => true,
                ],
            );
        }
    }
}
