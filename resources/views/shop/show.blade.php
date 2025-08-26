{{-- resources/views/shop/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 grid md:grid-cols-2 gap-8">
  <img src="{{ asset('images/' . $product->image) }}" 
       alt="{{ $product->title }}" 
       class="w-full h-[420px] object-contain bg-white border p-6" />

  <div>
    <h1 class="text-2xl font-bold">{{ $product->title }}</h1>
    <p class="mt-2 text-gray-700">{{ $product->description }}</p>
    <p class="mt-4 text-xl font-extrabold">${{ number_format($product->price, 2) }}</p>

    <div class="flex gap-2 mt-4">
      {{-- Add to Cart --}}
      @auth
      <form method="POST" action="{{ route('cart.store') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <button type="submit" 
                class="btn bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
          Add to Cart
        </button>
      </form>
      @else
      <a href="{{ route('login') }}" 
         class="btn bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        Login to add to cart
      </a>
      @endauth

      {{-- Add to Wishlist --}}
      @auth
      <form method="POST" action="{{ route('wishlist.toggle', $product->id) }}">
        @csrf
        <button type="submit" 
                class="btn btn-accent bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600 transition">
          Add to Wishlist
        </button>
      </form>
      @endauth
    </div>
  </div>
</div>
@endsection
