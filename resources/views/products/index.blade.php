@extends('layouts.app')

@section('content')
<div class="container mx-auto px-8 py-10">
    <h1 class="text-3xl font-bold mb-6">Our Collection</h1>

    {{-- Search / Filter Form --}}
    <form method="GET" action="{{ route('products.index') }}" class="mb-6 flex flex-wrap gap-4">
        <input type="text" name="search" placeholder="🔍 Search..." value="{{ request('search') }}" 
               class="border rounded px-3 py-2 flex-grow min-w-[200px]" />

        <select name="category" class="border rounded px-3 py-2">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" 
               class="border rounded px-3 py-2 w-24" />
        <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" 
               class="border rounded px-3 py-2 w-24" />

        <button type="submit" class="bg-red-400 text-white px-4 py-2 rounded hover:bg-red-900 transition">Filter</button>
    </form>

    {{-- Products Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach ($products as $product)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden flex flex-col">
                {{-- ✅ Use correct path for images stored in public/images/produts/ --}}
               <img src="/images/{{ $product->image }}" alt="{{ $product->title }}" class="w-full h-60 object-cover">

                <div class="p-4 flex flex-col flex-grow">
                    <h2 class="font-bold text-lg">{{ $product->title }}</h2>
                    <p class="text-gray-600 mb-4">${{ $product->price }}</p>

                    <div class="mt-auto flex space-x-2">
                        <form method="POST" action="{{ route('wishlist.toggle', $product->id) }}">
                            @csrf
                            <button type="submit" 
                                class="bg-pink-500 px-3 py-1 text-white rounded hover:bg-pink-600 transition">Wishlist</button>
                        </form>

                        <form method="POST" action="{{ route('cart.store', $product->id) }}">
                            @csrf
                            <button type="submit" 
                                class="bg-green-500 px-3 py-1 text-white rounded hover:bg-green-600 transition">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
