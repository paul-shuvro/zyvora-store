<?php

namespace App\Http\Controllers;

use App\Models\EditorialShowcase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EditorialShowcaseController extends Controller
{
    private const IMAGE_RULES = [
        'nullable',
        'file',
        'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/avif',
        'max:6144',
    ];

    public function edit(): View
    {
        return view('admin.editorial-showcases.edit', [
            'showcases' => EditorialShowcase::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'showcases' => ['required', 'array'],
            'showcases.*.title' => ['required', 'string', 'max:120'],
            'showcases.*.subtitle' => ['nullable', 'string', 'max:120'],
            'showcases.*.description' => ['nullable', 'string', 'max:500'],
            'showcases.*.image_position' => ['nullable', 'string', 'max:80'],
            'showcases.*.button_text' => ['nullable', 'string', 'max:60'],
            'showcases.*.button_url' => ['nullable', 'string', 'max:255'],
            'showcases.*.sort_order' => ['required', 'integer', 'min:0'],
            'showcases.*.status' => ['nullable', 'boolean'],
            'showcases.*.remove_image' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => self::IMAGE_RULES,
        ]);

        foreach ($validated['showcases'] as $showcaseId => $showcaseData) {
            $showcase = EditorialShowcase::query()->findOrFail($showcaseId);

            if (($showcaseData['remove_image'] ?? false) && $showcase->image) {
                Storage::disk('public')->delete($showcase->image);
                $showcase->image = null;
            }

            if ($request->hasFile("images.{$showcaseId}")) {
                if ($showcase->image) {
                    Storage::disk('public')->delete($showcase->image);
                }

                $showcase->image = $request->file("images.{$showcaseId}")->store('editorial-showcases', 'public');
            }

            $showcase->fill([
                'title' => $showcaseData['title'],
                'subtitle' => $showcaseData['subtitle'] ?? null,
                'description' => $showcaseData['description'] ?? null,
                'image_position' => $showcaseData['image_position'] ?: 'center center',
                'button_text' => $showcaseData['button_text'] ?: 'Shop Now',
                'button_url' => $showcaseData['button_url'] ?: '/products',
                'sort_order' => $showcaseData['sort_order'],
                'status' => (bool) ($showcaseData['status'] ?? false),
            ]);

            $showcase->save();
        }

        return back()->with('success', 'Editorial showcase updated successfully.');
    }
}
