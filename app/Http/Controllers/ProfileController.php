<?php

namespace App\Http\Controllers;

use App\Services\CustomerExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly CustomerExperienceService $experience) {}

    public function edit(Request $request): View
    {
        return view('frontend.auth.profile', [
            'user' => $request->user(),
            'avatars' => $request->user()::availableAvatars(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($validated);
        $this->experience->activity($user, $request, 'profile_updated', 'Updated profile information.');

        return back()->with('success', 'Your profile information has been updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);
        $this->experience->activity($request->user(), $request, 'password_updated', 'Updated account password.');

        return back()->with('success', 'Your password has been updated securely.');
    }

    public function updatePicture(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('profilePicture', [
            'profile_image' => [
                'required',
                File::image()->max('3mb')->dimensions(Rule::dimensions()->minWidth(200)->minHeight(200)),
            ],
        ]);

        $user = $request->user();
        $path = $validated['profile_image']->store('profile-pictures', 'public');

        $this->deleteUploadedPicture($user->profile_image);

        $user->update([
            'profile_image' => $path,
            'profile_avatar' => null,
        ]);
        $this->experience->activity($user, $request, 'profile_picture_updated', 'Updated profile picture.');

        return back()->with('success', 'Your profile picture has been updated.');
    }

    public function selectAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validateWithBag('profileAvatar', [
            'profile_avatar' => ['required', Rule::in($user::availableAvatars())],
        ]);

        $this->deleteUploadedPicture($user->profile_image);

        $user->update([
            'profile_image' => null,
            'profile_avatar' => $validated['profile_avatar'],
        ]);
        $this->experience->activity($user, $request, 'avatar_selected', 'Selected a profile avatar.');

        return back()->with('success', 'Your selected avatar is now active.');
    }

    public function removePicture(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->deleteUploadedPicture($user->profile_image);

        $user->update([
            'profile_image' => null,
            'profile_avatar' => null,
        ]);
        $this->experience->activity($user, $request, 'profile_picture_removed', 'Removed profile picture.');

        return back()->with('success', 'Your profile picture has been reset.');
    }

    private function deleteUploadedPicture(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
