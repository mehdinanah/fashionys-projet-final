<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders     = Order::count();
        $pendingOrders   = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();

        $totalProducts   = Product::count();
        $totalUsers      = User::where('role', 'user')->count();
        $totalSellers    = User::where('role', 'seller')->count();

        $revenue         = Order::where('status', 'delivered')->sum('total_price');

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalProducts',
            'totalUsers',
            'totalSellers',
            'revenue'
        ));
    }
}
