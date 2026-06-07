<?php

namespace App\Http\Controllers;

use App\Models\AnnouncementMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementMessageController extends Controller
{
    public function edit(): View
    {
        return view('admin.announcements.edit', [
            'announcements' => AnnouncementMessage::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'announcements' => ['nullable', 'array'],
            'announcements.*.message' => ['required', 'string', 'max:255'],
            'announcements.*.sort_order' => ['required', 'integer', 'min:0'],
            'announcements.*.status' => ['nullable', 'boolean'],
            'announcements.*.delete' => ['nullable', 'boolean'],
            'new_message' => ['nullable', 'string', 'max:255'],
            'new_sort_order' => ['nullable', 'integer', 'min:0'],
            'new_status' => ['nullable', 'boolean'],
        ]);

        foreach ($validated['announcements'] ?? [] as $announcementId => $announcementData) {
            $announcement = AnnouncementMessage::query()->findOrFail($announcementId);

            if ($announcementData['delete'] ?? false) {
                $announcement->delete();
                continue;
            }

            $announcement->fill([
                'message' => $announcementData['message'],
                'sort_order' => $announcementData['sort_order'],
                'status' => (bool) ($announcementData['status'] ?? false),
            ]);
            $announcement->save();
        }

        if (! empty($validated['new_message'])) {
            AnnouncementMessage::query()->create([
                'message' => $validated['new_message'],
                'sort_order' => $validated['new_sort_order'] ?? 0,
                'status' => (bool) ($validated['new_status'] ?? true),
            ]);
        }

        return back()->with('success', 'Announcement bar updated successfully.');
    }
}
