<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_primary_image_stays_primary_while_admin_adds_gallery_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->product(['image' => 'products/existing-primary.jpg']);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            ...$this->productData($product),
            'gallery_images' => [
                1 => UploadedFile::fake()->image('front.jpg'),
                3 => UploadedFile::fake()->image('detail.jpg'),
            ],
        ])->assertRedirect(route('admin.products.edit'));

        $product->refresh();

        $this->assertSame('products/existing-primary.jpg', $product->image);
        $this->assertSame([1, 3], $product->galleryImages()->pluck('slot')->all());
        Storage::disk('public')->assertExists($product->galleryImages()->where('slot', 1)->value('path'));
    }

    public function test_admin_can_replace_and_remove_gallery_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->product();
        $oldPath = UploadedFile::fake()->image('old.jpg')->store('products/gallery', 'public');
        $product->galleryImages()->create(['slot' => 1, 'path' => $oldPath]);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            ...$this->productData($product),
            'gallery_images' => [2 => UploadedFile::fake()->image('new.jpg')],
            'remove_gallery' => [1],
        ])->assertRedirect(route('admin.products.edit'));

        Storage::disk('public')->assertMissing($oldPath);
        $this->assertDatabaseMissing('product_images', ['product_id' => $product->id, 'slot' => 1]);
        $this->assertDatabaseHas('product_images', ['product_id' => $product->id, 'slot' => 2]);
    }

    public function test_gallery_accepts_no_more_than_five_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->product();

        $images = [];
        foreach (range(1, 6) as $slot) {
            $images[$slot] = UploadedFile::fake()->image("gallery-{$slot}.jpg");
        }

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            ...$this->productData($product),
            'gallery_images' => $images,
        ])->assertSessionHasErrors('gallery_images');
    }

    public function test_product_upload_rejects_svg_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $product = $this->product();

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            ...$this->productData($product),
            'image' => UploadedFile::fake()->create('unsafe.svg', 2, 'image/svg+xml'),
        ])->assertSessionHasErrors('image');
    }

    public function test_product_details_show_primary_and_gallery_images(): void
    {
        $product = $this->product(['image' => 'products/primary.jpg']);
        $product->galleryImages()->createMany([
            ['slot' => 1, 'path' => 'products/gallery/one.jpg'],
            ['slot' => 2, 'path' => 'products/gallery/two.jpg'],
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('data-product-gallery', false)
            ->assertSee('1 / 3')
            ->assertSee(asset('storage/products/primary.jpg'), false)
            ->assertSee(asset('storage/products/gallery/two.jpg'), false);
    }

    private function product(array $attributes = []): Product
    {
        return Product::query()->create(array_merge([
            'category_name' => 'Fashion',
            'name' => 'Gallery Product',
            'slug' => 'gallery-product-'.fake()->unique()->numerify('###'),
            'short_description' => 'Gallery product',
            'description' => 'Gallery product',
            'sku' => 'GAL-'.fake()->unique()->numerify('###'),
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

    private function productData(Product $product): array
    {
        return [
            'name' => $product->name,
            'category_name' => $product->category_name,
            'sku' => $product->sku,
            'brand' => $product->brand,
            'short_description' => $product->short_description,
            'description' => $product->description,
            'stock_quantity' => $product->stock_quantity,
            'price' => $product->price,
            'old_price' => $product->old_price,
            'rating' => $product->rating,
            'sort_order' => $product->sort_order,
            'status' => 1,
        ];
    }
}
