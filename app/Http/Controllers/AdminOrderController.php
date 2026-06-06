<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CustomerExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function __construct(private readonly CustomerExperienceService $experience) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = trim((string) $request->query('status'));

        $orders = Order::query()
            ->withCount('items')
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('placed_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'search', 'status'));
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items', 'user', 'paymentTransactions', 'cancellationRequest']),
        ]);
    }

    public function invoice(Order $order): View
    {
        return view('admin.orders.invoice', [
            'order' => $order->load(['items', 'user']),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
            'payment_status' => ['required', Rule::in(Order::PAYMENT_STATUSES)],
        ]);

        if ($order->payment_method === 'sslcommerz' && $validated['payment_status'] !== $order->payment_status) {
            throw ValidationException::withMessages([
                'payment_status' => 'Online payment status is controlled by verified gateway notifications.',
            ]);
        }

        DB::transaction(function () use ($order, $validated): void {
            $order->load('items.product');

            if ($order->status !== 'cancelled' && $validated['status'] === 'cancelled') {
                foreach ($order->items as $item) {
                    $item->product?->increment('stock_quantity', $item->quantity);
                }
            }

            if ($order->status === 'cancelled' && $validated['status'] !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product && $item->product->stock_quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'status' => "Not enough stock to reopen {$item->product_name}.",
                        ]);
                    }
                }

                foreach ($order->items as $item) {
                    $item->product?->decrement('stock_quantity', $item->quantity);
                }
            }

            $order->update($validated);
        });

        if ($order->user && $order->wasChanged('status')) {
            $this->experience->notify($order->user, 'order_status', 'Order status updated', "{$order->order_number} is now {$order->status}.", route('orders.show', $order));
        }

        return back()->with('success', 'Order status updated successfully.');
    }

    public function resolveCancellation(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $cancellation = $order->cancellationRequest()->where('status', 'pending')->firstOrFail();

        if ($validated['decision'] === 'approved') {
            DB::transaction(function () use ($order): void {
                $order->load('items.product');
                if ($order->status !== 'cancelled') {
                    foreach ($order->items as $item) {
                        $item->product?->increment('stock_quantity', $item->quantity);
                    }
                    $order->update(['status' => 'cancelled']);
                }
            });
        }

        $cancellation->update([
            'status' => $validated['decision'],
            'admin_note' => $validated['admin_note'] ?? null,
            'resolved_at' => now(),
        ]);

        if ($order->user) {
            $this->experience->notify($order->user, 'cancellation', 'Cancellation request '.$validated['decision'], "Your cancellation request for {$order->order_number} was {$validated['decision']}.", route('orders.show', $order));
        }

        return back()->with('success', 'Cancellation request resolved.');
    }
}
