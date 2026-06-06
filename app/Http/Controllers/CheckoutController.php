<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Services\CustomerExperienceService;
use App\Services\SslCommerzService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly SslCommerzService $sslCommerz,
        private readonly CustomerExperienceService $experience,
    ) {}

    public function create(Request $request): View|RedirectResponse
    {
        $items = $this->cartItems($request);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Add products before checkout.');
        }

        $subtotal = $items->sum('subtotal');
        $shipping = $this->shippingAmount($subtotal);

        return view('frontend.checkout.create', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'user' => $request->user(),
            'onlinePaymentAvailable' => $this->sslCommerz->isConfigured(),
            'addresses' => $request->user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', 'in:cash_on_delivery,sslcommerz'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        if ($validated['payment_method'] === 'sslcommerz' && ! $this->sslCommerz->isConfigured()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Online payment is temporarily unavailable. Please choose Cash on Delivery.',
            ]);
        }

        $cart = $this->cart($request);

        if ($cart === []) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($cart, $request, $validated): Order {
            $products = Product::query()
                ->whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'One or more products are no longer available.',
                ]);
            }

            $items = collect($cart)->map(function (int $quantity, int|string $productId) use ($products) {
                $product = $products->get((int) $productId);

                if (! $product->status || $product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "{$product->name} does not have enough stock for this order.",
                    ]);
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => (float) $product->price * $quantity,
                ];
            });

            $subtotal = $items->sum('subtotal');
            $shipping = $this->shippingAmount($subtotal);
            $coupon = $this->couponFor($validated['coupon_code'] ?? null, $subtotal);
            $discount = $coupon?->discountFor($subtotal) ?? 0.0;

            $order = Order::query()->create([
                ...collect($validated)->except('save_address', 'coupon_code')->all(),
                'user_id' => $request->user()->id,
                'order_number' => $this->orderNumber(),
                'subtotal' => $subtotal,
                'shipping_amount' => $shipping,
                'coupon_code' => $coupon?->code,
                'discount_amount' => $discount,
                'total' => max(0, $subtotal - $discount) + $shipping,
                'payment_status' => 'pending',
                'status' => 'pending',
                'placed_at' => now(),
            ]);

            if ($coupon) {
                $coupon->increment('used_count');
            }

            foreach ($items as $item) {
                $product = $item['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_slug' => $product->slug,
                    'sku' => $product->sku,
                    'image' => $product->image,
                    'unit_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement('stock_quantity', $item['quantity']);
            }

            return $order;
        });

        $request->session()->forget('cart');

        if ($request->boolean('save_address')) {
            $request->user()->addresses()->firstOrCreate([
                'recipient_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'] ?? null,
            ], [
                'label' => 'Saved from checkout',
                'is_default' => ! $request->user()->addresses()->exists(),
            ]);
        }

        $this->experience->notify(
            $request->user(),
            'order',
            'Order placed successfully',
            "Your order {$order->order_number} has been recorded.",
            route('orders.show', $order),
        );
        $this->experience->activity($request->user(), $request, 'order_placed', "Placed order {$order->order_number}.");

        if ($order->payment_method === 'sslcommerz') {
            $transaction = $order->paymentTransactions()->create([
                'gateway' => 'sslcommerz',
                'transaction_id' => 'ZYVPAY-'.Str::upper(Str::random(20)),
                'amount' => $order->total,
                'currency' => config('services.sslcommerz.currency'),
                'status' => 'initiated',
            ]);

            try {
                return redirect()->away($this->sslCommerz->initiate($order, $transaction));
            } catch (\RuntimeException $exception) {
                $transaction->update([
                    'status' => 'failed',
                    'gateway_response' => ['message' => $exception->getMessage()],
                ]);

                return redirect()
                    ->route('payments.result', $order)
                    ->with('error', 'Your order is saved, but the online payment session could not start. You can retry safely.');
            }
        }

        return redirect()
            ->route('orders.confirmation', $order)
            ->with('success', 'Your order has been placed successfully.');
    }

    private function cartItems(Request $request): Collection
    {
        $cart = $this->cart($request);
        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(function (int $quantity, int|string $productId) use ($products) {
                $product = $products->get((int) $productId);

                if (! $product || ! $product->status || $product->stock_quantity <= 0) {
                    return null;
                }

                $quantity = min($quantity, $product->stock_quantity);

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => (float) $product->price * $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    private function cart(Request $request): array
    {
        return collect($request->session()->get('cart', []))
            ->mapWithKeys(fn ($quantity, $productId) => [(int) $productId => max(0, (int) $quantity)])
            ->filter(fn (int $quantity) => $quantity > 0)
            ->all();
    }

    private function shippingAmount(float $subtotal): float
    {
        return $subtotal >= 100 ? 0.0 : 10.0;
    }

    private function couponFor(?string $code, float $subtotal): ?Coupon
    {
        if (! $code) {
            return null;
        }

        $coupon = Coupon::query()->where('code', strtoupper(trim($code)))->first();

        if (! $coupon || ! $coupon->isAvailableFor($subtotal)) {
            throw ValidationException::withMessages([
                'coupon_code' => 'This coupon is not available for this order.',
            ]);
        }

        return $coupon;
    }

    private function orderNumber(): string
    {
        do {
            $number = 'ZYV-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }
}
