<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\CustomerExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerExperienceController extends Controller
{
    public function __construct(private readonly CustomerExperienceService $experience) {}

    public function requestCancellation(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            return redirect()
                ->route('orders.index')
                ->with('error', 'This order is not available for your account.');
        }

        if (! $order->canRequestCancellation()) {
            throw ValidationException::withMessages(['reason' => 'This order is not eligible for a cancellation request.']);
        }
        $validated = $request->validate(['reason' => ['required', 'string', 'min:10', 'max:1000']]);
        $order->cancellationRequest()->create([...$validated, 'user_id' => $request->user()->id]);
        $this->experience->notify($request->user(), 'cancellation', 'Cancellation request received', "We received your request for {$order->order_number}.", route('orders.show', $order));
        $this->experience->activity($request->user(), $request, 'cancellation_requested', "Requested cancellation for {$order->order_number}.");

        return back()->with('success', 'Cancellation request submitted for admin review.');
    }

    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        $deliveredOrder = $request->user()->orders()
            ->where('status', 'delivered')
            ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))
            ->latest('placed_at')->first();

        if (! $deliveredOrder) {
            return redirect()
                ->route('products.show', $product)
                ->with('error', 'Only delivered-order customers can review this product.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['nullable', 'string', 'max:150'],
            'comment' => ['required', 'string', 'min:10', 'max:1500'],
        ]);
        $request->user()->reviews()->updateOrCreate(
            ['product_id' => $product->id],
            [...$validated, 'order_id' => $deliveredOrder->id, 'is_approved' => true]
        );
        $this->experience->activity($request->user(), $request, 'review_saved', "Reviewed {$product->name}.");

        return back()->with('success', 'Your verified purchase review has been saved.');
    }

    public function notifications(Request $request): View
    {
        return view('frontend.notifications.index', ['notifications' => $request->user()->customerNotifications()->latest()->paginate(15)]);
    }

    public function readNotification(Request $request, int $notification): RedirectResponse
    {
        $item = $request->user()->customerNotifications()->findOrFail($notification);
        $item->update(['read_at' => now()]);

        if ($this->isSafeActionUrl($item->action_url)) {
            return redirect($item->action_url);
        }

        return back();
    }

    public function readAllNotifications(Request $request): RedirectResponse
    {
        $request->user()->customerNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function activity(Request $request): View
    {
        return view('frontend.auth.activity', ['activities' => $request->user()->accountActivities()->latest()->paginate(20)]);
    }

    private function isSafeActionUrl(?string $url): bool
    {
        if (! $url) {
            return false;
        }

        return Str::startsWith($url, url('/')) || (Str::startsWith($url, '/') && ! Str::startsWith($url, '//'));
    }
}
