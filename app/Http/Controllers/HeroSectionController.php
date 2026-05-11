<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeroSectionController extends Controller
{
    public function home(): View
    {
        return view('frontend.home', [
            'heroSection' => HeroSection::query()->first() ?? new HeroSection(),
            'categories' => Category::query()
                ->where('status', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function edit(): View
    {
        return view('admin.hero.edit', [
            'heroSection' => HeroSection::query()->first() ?? new HeroSection(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'electronics_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fashion_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $heroSection = HeroSection::query()->first() ?? new HeroSection();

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
