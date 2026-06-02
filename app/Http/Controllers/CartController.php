<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->cart($request);
        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = collect($cart)
            ->map(function (int $quantity, int|string $productId) use ($products) {
                $product = $products->get((int) $productId);

                if (! $product) {
                    return null;
                }

                $quantity = min($quantity, max(0, (int) $product->stock_quantity));

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => (float) $product->price * $quantity,
                ];
            })
            ->filter(fn ($item) => $item && $item['quantity'] > 0)
            ->values();

        if ($items->count() !== count($cart)) {
            $request->session()->put('cart', $items->mapWithKeys(fn ($item) => [
                $item['product']->id => $item['quantity'],
            ])->all());
        }

        $total = $items->sum('subtotal');

        return view('frontend.cart.index', compact('items', 'total'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        if ($product->stock_quantity <= 0) {
            return back()->with('error', 'This product is currently out of stock.');
        }

        $cart = $this->cart($request);
        $currentQuantity = $cart[$product->id] ?? 0;

        if ($currentQuantity >= $product->stock_quantity) {
            return back()->with('error', 'You already added the maximum available stock for this product.');
        }

        $cart[$product->id] = $currentQuantity + 1;
        $request->session()->put('cart', $cart);

        return back()->with('success', "{$product->name} added to cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->cart($request);

        if (! array_key_exists($product->id, $cart)) {
            return redirect()->route('cart.index')->with('error', 'This product is not in your cart.');
        }

        if ($product->stock_quantity <= 0) {
            unset($cart[$product->id]);
            $request->session()->put('cart', $cart);

            return redirect()->route('cart.index')->with('error', 'This product is now out of stock and was removed from your cart.');
        }

        $quantity = min((int) $validated['quantity'], (int) $product->stock_quantity);
        $cart[$product->id] = $quantity;
        $request->session()->put('cart', $cart);

        if ($quantity < (int) $validated['quantity']) {
            return redirect()->route('cart.index')->with('error', 'Quantity adjusted to available stock.');
        }

        return redirect()->route('cart.index')->with('success', 'Cart quantity updated.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $this->cart($request);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', "{$product->name} removed from cart.");
    }

    private function cart(Request $request): array
    {
        return collect($request->session()->get('cart', []))
            ->mapWithKeys(fn ($quantity, $productId) => [(int) $productId => max(0, (int) $quantity)])
            ->filter(fn (int $quantity) => $quantity > 0)
            ->all();
    }
}
