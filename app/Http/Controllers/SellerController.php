<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    //
    public function index()
    {
        $items = auth()->user()->products()->latest()->paginate(20);
        return view('seller.index', compact('items'));
    }

    // 
    public function create()
    {
        $cats = Category::all();
        return view('seller.create', compact('cats'));
    }

    // 
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'required|string', 
            'description' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        $data['approved'] = false; 

        Product::create($data);

        return redirect()->route('seller.products.index')->with('success', 'Product created successfully and awaiting approval.');
    }


    public function edit(Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $cats = Category::all();
        return view('seller.edit', compact('product', 'cats'));
    }

    // 
    public function update(Request $request, Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'required|string',
            'description' => 'nullable|string',
        ]);

        $product->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Product updated successfully.');
    }

    // 
    public function destroy(Product $product)
    {
        abort_if($product->user_id !== auth()->id(), 403);

        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }
}
