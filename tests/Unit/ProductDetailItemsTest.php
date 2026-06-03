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
}
