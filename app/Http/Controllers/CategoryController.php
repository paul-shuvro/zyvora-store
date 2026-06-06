<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    private const IMAGE_RULES = [
        'nullable',
        'file',
        'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/avif',
        'max:4096',
    ];

    public function show(Category $category): View
    {
        $categoryNames = collect([
            $category->name,
            Str::title(str_replace('-', ' ', $category->slug)),
            str_replace('&', '', $category->name),
            str_replace(' & ', ' ', $category->name),
        ])
            ->map(fn (string $name) => trim(preg_replace('/\s+/', ' ', $name)))
            ->unique()
            ->values()
            ->all();

        return view('frontend.categories.show', [
            'category' => $category,
            'metaTitle' => $category->name.' | Zyvora',
            'metaDescription' => "Shop Zyvora {$category->name} products with curated premium picks and secure checkout.",
            'metaImage' => $category->imageUrl() ?: asset('assets/images/zyvora-logo.png'),
            'products' => Product::query()
                ->where('status', true)
                ->whereIn('category_name', $categoryNames)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(12),
        ]);
    }

    public function edit(): View
    {
        return view('admin.categories.edit', [
            'categories' => Category::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'categories' => ['required', 'array'],
            'categories.*.name' => ['required', 'string', 'max:255'],
            'categories.*.product_count' => ['required', 'integer', 'min:0'],
            'categories.*.sort_order' => ['required', 'integer', 'min:0'],
            'categories.*.status' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => self::IMAGE_RULES,
        ]);

        foreach ($validated['categories'] as $categoryId => $categoryData) {
            $category = Category::query()->findOrFail($categoryId);

            $category->fill([
                'name' => $categoryData['name'],
                'product_count' => $categoryData['product_count'],
                'sort_order' => $categoryData['sort_order'],
                'status' => (bool) ($categoryData['status'] ?? false),
            ]);

            if ($request->hasFile("images.$categoryId")) {
                if ($category->hasLocalImage()) {
                    Storage::disk('public')->delete($category->image);
                }

                $category->image = $request->file("images.$categoryId")->store('categories', 'public');
            }

            $category->save();
        }

        return back()->with('success', 'Featured categories updated successfully.');
    }
}
