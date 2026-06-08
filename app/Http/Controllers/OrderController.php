<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('frontend.orders.index', [
            'orders' => $request->user()
                ->orders()
                ->withCount('items')
                ->latest('placed_at')
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfNotOwner($request, $order)) {
            return $redirect;
        }

        return view('frontend.orders.show', [
            'order' => $order->load(['items', 'cancellationRequest']),
        ]);
    }

    public function confirmation(Request $request, Order $order): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfNotOwner($request, $order)) {
            return $redirect;
        }

        return view('frontend.orders.confirmation', [
            'order' => $order->load('items'),
        ]);
    }

    private function redirectIfNotOwner(Request $request, Order $order): ?RedirectResponse
    {
        if ($order->user_id === $request->user()->id) {
            return null;
        }

        return redirect()
            ->route('orders.index')
            ->with('error', 'This order is not available for your account.');
    }
}
