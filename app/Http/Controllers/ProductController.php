<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('approved', true);

        // فلترة بالبحث في العنوان
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // فلترة بالفئة (category)
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // فلترة حسب السعر (min, max منفصلين)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // جلب المنتجات مع ترقيم الصفحات مع الحفاظ على بارامترات البحث (query string)
        $products = $query->paginate(12)->withQueryString();

        // جلب جميع الفئات
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        //
        abort_unless($product->approved, 404);

        return view('products.show', compact('product'));
    }
}
