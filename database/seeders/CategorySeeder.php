<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the featured homepage categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'image' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=1200',
                'product_count' => 120,
                'sort_order' => 1,
            ],
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1200',
                'product_count' => 85,
                'sort_order' => 2,
            ],
            [
                'name' => 'Beauty',
                'slug' => 'beauty',
                'image' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=1200',
                'product_count' => 50,
                'sort_order' => 3,
            ],
            [
                'name' => 'Sports',
                'slug' => 'sports',
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1200',
                'product_count' => 90,
                'sort_order' => 4,
            ],
            [
                'name' => 'Kits',
                'slug' => 'kits',
                'image' => null,
                'product_count' => 50,
                'sort_order' => 7,
                'status' => false,
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1200',
                'product_count' => 75,
                'sort_order' => 5,
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1200',
                'product_count' => 110,
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['status' => ($category['status'] ?? true)],
            );
        }
    }
}
