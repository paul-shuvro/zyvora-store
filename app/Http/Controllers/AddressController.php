<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Services\CustomerExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function __construct(private readonly CustomerExperienceService $experience) {}

    public function index(Request $request): View
    {
        return view('frontend.addresses.index', ['addresses' => $request->user()->addresses()->latest()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        DB::transaction(function () use ($request, &$validated): void {
            if (($validated['is_default'] ?? false) || ! $request->user()->addresses()->exists()) {
                $request->user()->addresses()->update(['is_default' => false]);
                $validated['is_default'] = true;
            }
            $request->user()->addresses()->create($validated);
        });
        $this->experience->activity($request->user(), $request, 'address_added', 'Added a saved shipping address.');

        return back()->with('success', 'Shipping address saved.');
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        if ($redirect = $this->redirectIfNotOwner($request, $address)) {
            return $redirect;
        }

        $validated = $request->validate($this->rules());
        DB::transaction(function () use ($request, $address, $validated): void {
            if ($validated['is_default'] ?? false) {
                $request->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }
            $address->update($validated);
        });
        $this->experience->activity($request->user(), $request, 'address_updated', 'Updated a saved shipping address.');

        return back()->with('success', 'Shipping address updated.');
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        if ($redirect = $this->redirectIfNotOwner($request, $address)) {
            return $redirect;
        }

        $wasDefault = $address->is_default;
        $address->delete();
        if ($wasDefault) {
            $request->user()->addresses()->latest()->first()?->update(['is_default' => true]);
        }
        $this->experience->activity($request->user(), $request, 'address_removed', 'Removed a saved shipping address.');

        return back()->with('success', 'Shipping address removed.');
    }

    private function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:50'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }

    private function redirectIfNotOwner(Request $request, Address $address): ?RedirectResponse
    {
        if ($address->user_id === $request->user()->id) {
            return null;
        }

        return redirect()
            ->route('addresses.index')
            ->with('error', 'This address is not available for your account.');
    }
}
