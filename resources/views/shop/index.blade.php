{{-- resources/views/shop/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

  {{-- 🔍 Filter Form --}}
  <form class="grid md:grid-cols-5 gap-3 bg-white p-4 border rounded" method="get">
    <input name="search" value="{{ request('search') }}" placeholder="Search…" class="px-3 py-2 border rounded">
    <select name="cat" class="px-3 py-2 border rounded">
      <option value="">All Categories</option>
      @foreach($cats as $c)
        <option value="{{ $c->id }}" @selected(request('cat') == $c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
    <input name="min" value="{{ request('min') }}" placeholder="Min $" class="px-3 py-2 border rounded">
    <input name="max" value="{{ request('max') }}" placeholder="Max $" class="px-3 py-2 border rounded">
    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Filter</button>
  </form>

  {{-- 🛍️ Products Grid --}}
  <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 mt-6">
    @foreach($products as $p)
      <div class="bg-white border p-4 text-center rounded shadow hover:shadow-lg transition">
        {{-- 🖼️ Product Image --}}
        <a href="{{ route('shop.show', $p) }}">
          <img src="{{ asset('images/' . $p->image) }}" class="w-full h-56 object-contain mb-3 rounded" alt="{{ $p->title }}">
          <h3 class="font-medium text-lg">{{ $p->title }}</h3>
          <p>Product ID: {{ $p->id }}</p>
          <p class="font-bold text-gray-700 mt-1">${{ number_format($p->price, 2) }}</p>
        </a>

        {{-- ❤️ Wishlist + 🛒 Add to Cart --}}
        <div class="mt-4 flex justify-center gap-2">
          {{-- Wishlist --}}
          <form method="POST" action="{{ route('wishlist.toggle', $p->id) }}">
            @csrf
            <button type="submit" class="bg-pink-500 text-white px-3 py-1 rounded hover:bg-pink-600 transition">Wishlist</button>
          </form>

          {{-- Add to Cart --}}
          @auth
         <form method="POST" action="{{ route('cart.store') }}">
    @csrf
    <input type="hidden" name="product_id" value="{{ $p->id }}"> 
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="bg-green-500 px-3 py-1 text-white rounded hover:bg-green-600 transition">
        Add to Cart
    </button>
</form>

          @endauth
        </div>
      </div>
    @endforeach
  </div>

  {{-- 📄 Pagination --}}
  <div class="mt-6">
    {{ $products->links() }}
  </div>
</div>
@endsection
