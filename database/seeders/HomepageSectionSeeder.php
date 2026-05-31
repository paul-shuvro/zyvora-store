<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use App\Models\Product;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    /**
     * Seed homepage product sections and their product order.
     */
    public function run(): void
    {
        $sections = [
            [
                'slug' => 'best-sellers',
                'name' => 'Best Sellers',
                'subtitle' => 'Customer Favorites',
                'title' => 'Best Sellers',
                'description' => 'Explore top-selling products loved by Zyvora shoppers.',
                'button_text' => 'View Best Sellers',
                'css_class' => 'zyvora-best-sellers',
                'sort_order' => 1,
                'products' => [
                    'modern-smart-watch',
                    'premium-running-shoes',
                    'wireless-headphones',
                    'stylish-sunglasses',
                ],
            ],
            [
                'slug' => 'new-arrivals',
                'name' => 'New Arrivals',
                'subtitle' => 'Fresh Drops',
                'title' => 'New Arrivals',
                'description' => 'Explore the latest products newly added to Zyvora.',
                'button_text' => 'View New Arrivals',
                'css_class' => 'zyvora-new-arrivals',
                'sort_order' => 2,
                'products' => [
                    'premium-fashion-hoodie',
                    'luxury-beauty-kit',
                    'premium-travel-backpack',
                    'modern-bedroom-lamp',
                ],
            ],
        ];

        foreach ($sections as $sectionData) {
            $productSlugs = $sectionData['products'];
            unset($sectionData['products']);

            $section = HomepageSection::query()->updateOrCreate(
                ['slug' => $sectionData['slug']],
                $sectionData + ['status' => true],
            );

            $products = Product::query()
                ->whereIn('slug', $productSlugs)
                ->get()
                ->keyBy('slug');

            $syncData = [];

            foreach ($productSlugs as $index => $slug) {
                $product = $products->get($slug);

                if (! $product) {
                    continue;
                }

                $syncData[$product->id] = ['sort_order' => $index + 1];
            }

            $section->products()->sync($syncData);
        }
    }
}
