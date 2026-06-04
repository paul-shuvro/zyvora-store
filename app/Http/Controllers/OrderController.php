<?php

namespace App\Http\Controllers;

use App\Models\Order;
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

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOwner($request, $order);

        return view('frontend.orders.show', [
            'order' => $order->load(['items', 'cancellationRequest']),
        ]);
    }

    public function confirmation(Request $request, Order $order): View
    {
        $this->authorizeOwner($request, $order);

        return view('frontend.orders.confirmation', [
            'order' => $order->load('items'),
        ]);
    }

    private function authorizeOwner(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 403);
    }
}
