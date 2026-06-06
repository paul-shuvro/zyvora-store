<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const IMAGE_RULES = [
        'nullable',
        'file',
        'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/avif',
        'max:4096',
    ];

    public function index(): View
    {
        return view('frontend.products.index', [
            'products' => Product::query()
                ->where('status', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(12),
            'metaTitle' => 'Products | Zyvora',
            'metaDescription' => 'Browse Zyvora products across fashion, electronics, beauty, sport, home, lifestyle, and kits.',
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->status, 404);

        $customer = auth()->check() && ! auth()->user()->is_admin
            ? auth()->user()
            : null;
        $product->load(['approvedReviews.user', 'galleryImages']);

        return view('frontend.products.show', [
            'product' => $product,
            'metaTitle' => $product->name.' | Zyvora',
            'metaDescription' => $product->short_description ?: str($product->description ?: "Shop {$product->name} from Zyvora.")->limit(155)->toString(),
            'metaImage' => $product->imageUrl() ?: asset('assets/images/zyvora-logo.png'),
            'isWishlisted' => $customer?->wishlistProducts()->whereKey($product->id)->exists() ?? false,
            'displayRating' => $product->approvedReviews->isNotEmpty()
                ? $product->approvedReviews->avg('rating')
                : $product->rating,
            'detailItems' => $product->detailItems(),
            'descriptionIntro' => $product->descriptionIntro(),
            'galleryImages' => collect([$product->imageUrl()])
                ->merge($product->galleryImages->map->imageUrl())
                ->filter()
                ->values(),
            'canReview' => $customer?->orders()
                ->where('status', 'delivered')
                ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))
                ->exists() ?? false,
            'customerReview' => $customer?->reviews()->where('product_id', $product->id)->first(),
            'relatedProducts' => Product::query()
                ->where('status', true)
                ->where('id', '!=', $product->id)
                ->where('category_name', $product->category_name)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(4)
                ->get(),
        ]);
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q'));

        $products = Product::query()
            ->where('status', true)
            ->when($query !== '', function ($productQuery) use ($query) {
                $productQuery->where(function ($searchQuery) use ($query) {
                    $searchQuery
                        ->where('name', 'like', "%{$query}%")
                        ->orWhere('category_name', 'like', "%{$query}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.products.search', [
            'query' => $query,
            'products' => $products,
            'metaTitle' => $query !== '' ? "Search results for {$query} | Zyvora" : 'Search Products | Zyvora',
            'metaDescription' => 'Search Zyvora products by name or category and find premium picks quickly.',
        ]);
    }

    public function edit(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $category = trim((string) $request->query('category'));

        return view('admin.products.edit', [
            'products' => Product::query()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($searchQuery) use ($search) {
                        $searchQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%");
                    });
                })
                ->when($category !== '', fn ($query) => $query->where('category_name', $category))
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'categories' => Product::query()
                ->whereNotNull('category_name')
                ->distinct()
                ->orderBy('category_name')
                ->pluck('category_name'),
            'search' => $search,
            'selectedCategory' => $category,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'price' => 0,
                'rating' => 5,
                'stock_quantity' => 0,
                'sort_order' => 0,
                'status' => true,
            ]),
            'formTitle' => 'Create Product',
            'formAction' => route('admin.products.store'),
            'formMethod' => 'POST',
            'gallerySlots' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->productRules());
        $product = new Product($this->productData($validated));
        $product->slug = $this->uniqueSlug($validated['name']);

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();
        $this->syncGalleryImages($request, $product);

        return redirect()
            ->route('admin.products.edit')
            ->with('success', 'Product created successfully.');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'formTitle' => 'Edit Product',
            'formAction' => route('admin.products.update', $product),
            'formMethod' => 'PUT',
            'gallerySlots' => $product->galleryImages()->get()->keyBy('slot'),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate($this->productRules($product));
        $product->fill($this->productData($validated));

        if ($request->hasFile('image')) {
            if ($product->hasLocalImage()) {
                Storage::disk('public')->delete($product->image);
            }

            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();
        $this->syncGalleryImages($request, $product);

        return redirect()
            ->route('admin.products.edit')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->hasLocalImage()) {
            Storage::disk('public')->delete($product->image);
        }

        Storage::disk('public')->delete($product->galleryImages()->pluck('path')->all());
        $product->delete();

        return redirect()
            ->route('admin.products.edit')
            ->with('success', 'Product deleted successfully.');
    }

    private function productRules(?Product $product = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product?->id)],
            'brand' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'old_price' => ['nullable', 'numeric', 'min:0'],
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'featured' => ['nullable', 'boolean'],
            'is_trending' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
            'image' => self::IMAGE_RULES,
            'gallery_images' => ['nullable', 'array', 'max:5'],
            'gallery_images.*' => self::IMAGE_RULES,
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['integer', 'between:1,5'],
        ];
    }

    private function productData(array $validated): array
    {
        return [
            'name' => $validated['name'],
            'category_name' => $validated['category_name'],
            'sku' => $validated['sku'] ?? null,
            'brand' => $validated['brand'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'price' => $validated['price'],
            'old_price' => $validated['old_price'] ?? null,
            'rating' => $validated['rating'],
            'sort_order' => $validated['sort_order'],
            'featured' => (bool) ($validated['featured'] ?? false),
            'is_trending' => (bool) ($validated['is_trending'] ?? false),
            'status' => (bool) ($validated['status'] ?? false),
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name) ?: 'product';
        $slug = $baseSlug;
        $counter = 2;

        while (Product::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function syncGalleryImages(Request $request, Product $product): void
    {
        $removeSlots = collect($request->input('remove_gallery', []))
            ->map(fn ($slot) => (int) $slot)
            ->filter(fn (int $slot) => $slot >= 1 && $slot <= 5);

        foreach ($removeSlots as $slot) {
            $image = $product->galleryImages()->where('slot', $slot)->first();

            if ($image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        foreach (range(1, 5) as $slot) {
            if (! $request->hasFile("gallery_images.{$slot}")) {
                continue;
            }

            $existing = $product->galleryImages()->where('slot', $slot)->first();

            if ($existing) {
                Storage::disk('public')->delete($existing->path);
            }

            $path = $request->file("gallery_images.{$slot}")->store('products/gallery', 'public');

            $product->galleryImages()->updateOrCreate(
                ['slot' => $slot],
                ['path' => $path],
            );
        }
    }
}
