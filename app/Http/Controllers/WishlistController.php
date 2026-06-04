<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        return view('frontend.wishlist.index', [
            'products' => $request->user()
                ->wishlistProducts()
                ->latest('wishlists.created_at')
                ->paginate(12),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $request->user()->wishlistProducts()->syncWithoutDetaching([$product->id]);

        return back()->with('success', "{$product->name} saved to your wishlist.");
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $request->user()->wishlistProducts()->detach($product->id);

        return back()->with('success', "{$product->name} removed from your wishlist.");
    }

    public function moveToCart(Request $request, Product $product): RedirectResponse
    {
        if (! $product->status || $product->stock_quantity <= 0) {
            return back()->with('error', 'This product is currently unavailable and cannot be added to cart.');
        }

        $cart = collect($request->session()->get('cart', []))
            ->mapWithKeys(fn ($quantity, $productId) => [(int) $productId => max(0, (int) $quantity)])
            ->filter(fn (int $quantity) => $quantity > 0)
            ->all();

        $currentQuantity = $cart[$product->id] ?? 0;

        if ($currentQuantity >= $product->stock_quantity) {
            return back()->with('error', 'Your cart already contains the maximum available quantity.');
        }

        $cart[$product->id] = $currentQuantity + 1;
        $request->session()->put('cart', $cart);
        $request->user()->wishlistProducts()->detach($product->id);

        return back()->with('success', "{$product->name} moved to your cart.");
    }
}
