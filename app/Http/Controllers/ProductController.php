<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const IMAGE_RULES = [
        'nullable',
        'file',
        'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/bmp,image/svg+xml,image/avif,image/tiff,image/x-icon,image/vnd.microsoft.icon',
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
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->status, 404);

        return view('frontend.products.show', [
            'product' => $product,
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
        ]);
    }

    public function edit(): View
    {
        return view('admin.products.edit', [
            'products' => Product::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'products.*.name' => ['required', 'string', 'max:255'],
            'products.*.category_name' => ['required', 'string', 'max:255'],
            'products.*.sku' => ['nullable', 'string', 'max:255'],
            'products.*.brand' => ['nullable', 'string', 'max:255'],
            'products.*.short_description' => ['nullable', 'string', 'max:255'],
            'products.*.description' => ['nullable', 'string', 'max:2000'],
            'products.*.stock_quantity' => ['required', 'integer', 'min:0'],
            'products.*.price' => ['required', 'numeric', 'min:0'],
            'products.*.old_price' => ['nullable', 'numeric', 'min:0'],
            'products.*.rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'products.*.sort_order' => ['required', 'integer', 'min:0'],
            'products.*.featured' => ['nullable', 'boolean'],
            'products.*.is_trending' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => self::IMAGE_RULES,
        ]);

        foreach ($validated['products'] as $productId => $productData) {
            $product = Product::query()->findOrFail($productId);

            $product->fill([
                'name' => $productData['name'],
                'category_name' => $productData['category_name'],
                'sku' => $productData['sku'] ?? null,
                'brand' => $productData['brand'] ?? null,
                'short_description' => $productData['short_description'] ?? null,
                'description' => $productData['description'] ?? null,
                'stock_quantity' => $productData['stock_quantity'],
                'price' => $productData['price'],
                'old_price' => $productData['old_price'] ?? null,
                'rating' => $productData['rating'],
                'sort_order' => $productData['sort_order'],
                'featured' => (bool) ($productData['featured'] ?? false),
                'is_trending' => (bool) ($productData['is_trending'] ?? false),
            ]);

            if ($request->hasFile("images.$productId")) {
                if ($product->hasLocalImage()) {
                    Storage::disk('public')->delete($product->image);
                }

                $product->image = $request->file("images.$productId")->store('products', 'public');
            }

            $product->save();
        }

        return back()->with('success', 'Products updated successfully.');
    }
}
