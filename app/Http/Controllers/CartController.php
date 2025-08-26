<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
        public function index()
    {
        $cart = Auth::check()
            ? Cart::with('items.product')->firstOrCreate(['user_id' => auth()->id()])
            : null;

        $wishlist = Auth::check()
            ? Wishlist::where('user_id', auth()->id())->with('product')->get()
            : collect();

        return view('cart.index', compact('cart', 'wishlist'));
    }

    
    public function store(Request $request)

    {
          
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to add items to your cart.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        Log::info('🛒 Add to cart', [
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'quantity' => $quantity
        ]);

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        $item = $cart->items()->where('product_id', $productId)->first();

        if ($item) {
            $item->increment('quantity', $quantity);
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }

        return redirect()->route('cart.index')->with('success', '✅ Product added to cart.');
    }

    
    public function update(Request $request, CartItem $item)
    {
        $this->authorize('update', $item);

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $item->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', '✏️ Cart updated successfully.');
    }

    
    public function destroy(CartItem $item)
    {
        $this->authorize('delete', $item);

        $item->delete();

        return back()->with('success', '🗑️ Product removed from cart.');
    }
}
