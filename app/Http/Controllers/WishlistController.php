<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // 
    public function index()
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
                    ->with('product')  
                    ->get();

        return view('wishlist.index', compact('wishlist'));
    }

    // 
    public function store($productId)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $productId,
        ]);

        return back()->with('success', 'Product added to wishlist');
    }
public function toggle($productId)
{
    $wishlist = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->first();

    if ($wishlist) {
        $wishlist->delete();
        return back()->with('success', 'Product removed from wishlist');
    } else {
        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $productId,
        ]);
        return back()->with('success', 'Product added to wishlist');
    }
}

    // 
    public function destroy($id)
    {
        $wishlist = Wishlist::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->first();

        if ($wishlist) {
            $wishlist->delete();
            return back()->with('success', 'Product removed from wishlist');
        }

        return back()->with('error', 'Item not found in wishlist');
    }
}
