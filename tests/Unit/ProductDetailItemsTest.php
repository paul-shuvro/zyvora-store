<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductDetailItemsTest extends TestCase
{
    public function test_product_details_are_parsed_from_description(): void
    {
        $product = new Product([
            'description' => 'Intro text. Product Details: Team Style: Argentina-Inspired Edition Player Number: 10 Material: Premium Breathable Polyester Ideal For: Football Fans & Sports Enthusiasts',
        ]);

        $this->assertSame([
            [
                'label' => 'Team Style',
                'value' => 'Argentina-Inspired Edition',
            ],
            [
                'label' => 'Player Number',
                'value' => '10',
            ],
            [
                'label' => 'Material',
                'value' => 'Premium Breathable Polyester',
            ],
            [
                'label' => 'Ideal For',
                'value' => 'Football Fans & Sports Enthusiasts',
            ],
        ], $product->detailItems());
    }

    public function test_description_without_product_details_returns_no_items(): void
    {
        $product = new Product([
            'description' => 'Regular product paragraph without structured details.',
        ]);

        $this->assertSame([], $product->detailItems());
    }

    public function test_description_intro_is_split_before_product_details(): void
    {
        $product = new Product([
            'description' => 'Stand out with this exclusive football jersey. Product Details: Team Style: Argentina-Inspired Edition Player Number: 10',
        ]);

        $this->assertSame('Stand out with this exclusive football jersey.', $product->descriptionIntro());
    }

    public function test_regular_description_is_used_as_intro(): void
    {
        $product = new Product([
            'description' => 'Regular product paragraph without structured details.',
        ]);

        $this->assertSame('Regular product paragraph without structured details.', $product->descriptionIntro());
    }

    public function test_multiline_product_details_keep_each_label_as_separate_item(): void
    {
        $product = new Product([
            'description' => "Take on every trail with confidence.\n\nProduct Details:\nCategory: Outdoor Hiking Shoes\nMaterial: Premium Durable Mesh & Synthetic Upper\nSole Type: High-Traction Rubber Outsole\nFeature: Anti-Slip Grip Technology\nComfort: Cushioned Insole & Shock Absorption\nSupport: Reinforced Ankle Stability\nClosure Type: Secure Lace-Up Design\nWater Resistance: Splash Resistant\nUsage: Hiking, Trekking, Camping & Trail Running\nTerrain: Mountain, Forest & Rocky Trails\nFit Type: Comfortable Athletic Fit\nAvailable Sizes: 39-45\nColor: Black & Orange\nStyle: Adventure & Outdoor Performance\nIdeal For: Hikers, Trekkers & Outdoor Enthusiasts",
        ]);

        $this->assertSame([
            [
                'label' => 'Category',
                'value' => 'Outdoor Hiking Shoes',
            ],
            [
                'label' => 'Material',
                'value' => 'Premium Durable Mesh & Synthetic Upper',
            ],
            [
                'label' => 'Sole Type',
                'value' => 'High-Traction Rubber Outsole',
            ],
            [
                'label' => 'Feature',
                'value' => 'Anti-Slip Grip Technology',
            ],
            [
                'label' => 'Comfort',
                'value' => 'Cushioned Insole & Shock Absorption',
            ],
            [
                'label' => 'Support',
                'value' => 'Reinforced Ankle Stability',
            ],
            [
                'label' => 'Closure Type',
                'value' => 'Secure Lace-Up Design',
            ],
            [
                'label' => 'Water Resistance',
                'value' => 'Splash Resistant',
            ],
            [
                'label' => 'Usage',
                'value' => 'Hiking, Trekking, Camping & Trail Running',
            ],
            [
                'label' => 'Terrain',
                'value' => 'Mountain, Forest & Rocky Trails',
            ],
            [
                'label' => 'Fit Type',
                'value' => 'Comfortable Athletic Fit',
            ],
            [
                'label' => 'Available Sizes',
                'value' => '39-45',
            ],
            [
                'label' => 'Color',
                'value' => 'Black & Orange',
            ],
            [
                'label' => 'Style',
                'value' => 'Adventure & Outdoor Performance',
            ],
            [
                'label' => 'Ideal For',
                'value' => 'Hikers, Trekkers & Outdoor Enthusiasts',
            ],
        ], $product->detailItems());
    }
}
