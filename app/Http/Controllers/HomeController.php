<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        
        $featured = Product::where('approved', true)->latest()->take(4)->get();

        
        $latest = Product::where('approved', true)->latest()->take(8)->get();

        
        return view('home', compact('featured', 'latest'));
    }
}
