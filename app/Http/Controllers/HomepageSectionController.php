<?php

namespace App\Http\Controllers;

use App\Models\HomepageSection;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomepageSectionController extends Controller
{
    public function edit(): View
    {
        return view('admin.homepage-sections.edit', [
            'sections' => HomepageSection::query()
                ->with('products')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'products' => Product::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.subtitle' => ['nullable', 'string', 'max:255'],
            'sections.*.title' => ['required', 'string', 'max:255'],
            'sections.*.description' => ['nullable', 'string', 'max:500'],
            'sections.*.button_text' => ['nullable', 'string', 'max:255'],
            'sections.*.sort_order' => ['required', 'integer', 'min:0'],
            'sections.*.status' => ['nullable', 'boolean'],
            'products' => ['nullable', 'array'],
            'products.*' => ['nullable', 'array'],
            'products.*.*' => ['integer', 'exists:products,id'],
            'product_orders' => ['nullable', 'array'],
            'product_orders.*' => ['nullable', 'array'],
            'product_orders.*.*' => ['nullable', 'integer', 'min:0'],
        ]);

        foreach ($validated['sections'] as $sectionId => $sectionData) {
            $section = HomepageSection::query()->findOrFail($sectionId);

            $section->fill([
                'subtitle' => $sectionData['subtitle'] ?? null,
                'title' => $sectionData['title'],
                'description' => $sectionData['description'] ?? null,
                'button_text' => $sectionData['button_text'] ?? null,
                'sort_order' => $sectionData['sort_order'],
                'status' => (bool) ($sectionData['status'] ?? false),
            ]);
            $section->save();

            $selectedProductIds = $validated['products'][$sectionId] ?? [];
            $syncData = [];

            foreach ($selectedProductIds as $productId) {
                $syncData[$productId] = [
                    'sort_order' => (int) ($validated['product_orders'][$sectionId][$productId] ?? 0),
                ];
            }

            $section->products()->sync($syncData);
        }

        return back()->with('success', 'Homepage sections updated successfully.');
    }
}
