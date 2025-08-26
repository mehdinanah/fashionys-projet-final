<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $customers = User::where('role', 'customer')->count();
        $sellers = User::where('role', 'seller')->count();
        $products = Product::count();
        $orders = Order::count();

        $income = Order::where('status', 'paid')->sum('total');

        $revenue = Order::where('status', 'delivered')
                        ->with('product')
                        ->get()
                        ->sum(function ($order) {
                            return $order->product->price * $order->quantity;
                        });

        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
                                ->groupBy('status')
                                ->pluck('count', 'status');

        $pendingProducts = Product::where('approved', false)->latest()->get();

        return view('admin.dashboard', compact(
            'customers', 'sellers', 'products', 'orders', 'income', 'revenue', 'ordersByStatus', 'pendingProducts'
        ));
    }

    public function approve(Product $product)
    {
        $product->update(['approved' => true]);
        return back();
    }

    public function banSeller(User $user)
    {
        $user->delete();
        return back();
    }
}
