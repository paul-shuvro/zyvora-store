<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSection;
use App\Models\HomepageSection;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeroSectionController extends Controller
{
    private const IMAGE_RULES = [
        'nullable',
        'file',
        'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/avif',
        'max:4096',
    ];

    public function home(): View
    {
        return view('frontend.home', [
            'heroSection' => HeroSection::query()->first() ?? new HeroSection,
            'categories' => Category::query()
                ->where('status', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'trendingProducts' => Product::query()
                ->where('status', true)
                ->where('is_trending', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(20)
                ->get(),
            'homepageProductSections' => HomepageSection::query()
                ->whereIn('slug', ['best-sellers', 'new-arrivals'])
                ->where('status', true)
                ->with([
                    'products' => fn ($query) => $query->where('products.status', true),
                ])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->keyBy('slug'),
            'metaTitle' => 'Zyvora - Premium Online Shopping',
            'metaDescription' => 'Shop Zyvora for curated fashion, electronics, beauty, sport, home, lifestyle, and kit products with secure checkout.',
        ]);
    }

    public function edit(): View
    {
        return view('admin.hero.edit', [
            'heroSection' => HeroSection::query()->first() ?? new HeroSection,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'main_image' => self::IMAGE_RULES,
            'electronics_image' => self::IMAGE_RULES,
            'fashion_image' => self::IMAGE_RULES,
        ]);

        $heroSection = HeroSection::query()->first() ?? new HeroSection;

        foreach (array_keys($validated) as $field) {
            if (! $request->hasFile($field)) {
                continue;
            }

            if ($heroSection->{$field}) {
                Storage::disk('public')->delete($heroSection->{$field});
            }

            $heroSection->{$field} = $request->file($field)->store('hero-sections', 'public');
        }

        $heroSection->save();

        return back()->with('success', 'Hero section images updated successfully.');
    }
}
