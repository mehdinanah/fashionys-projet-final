
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">🛒 My Cart</h1>

    @if($cart && $cart->items->count() > 0)
        @php $total = 0; @endphp

        <div class="space-y-4 mb-8">
            @foreach($cart->items as $item)
                @if(is_object($item->product))
                    @php $total += $item->product->price * $item->quantity; @endphp
                    <div class="flex justify-between items-center bg-white p-4 shadow rounded">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/' . ($item->product->image ?? 'placeholder.png')) }}" alt="{{ $item->product->title }}" class="w-16 h-16 object-cover rounded">
                            <div>
                                <h2 class="font-bold">{{ $item->product->title }}</h2>
                                <p>${{ number_format($item->product->price, 2) }} × {{ $item->quantity }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            {{-- Update Quantity --}}
                            <form method="POST" action="{{ route('cart.update', $item->id) }}">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-20 border px-2 py-1 rounded">
                                <button class="btn ml-2 bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Update</button>
                            </form>

                            {{-- Remove Item --}}
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 ml-2 hover:underline">Remove</button>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Total + Checkout --}}
        <div class="flex justify-between items-center bg-gray-100 p-4 rounded shadow mb-8">
            <span class="font-bold text-xl">Total: ${{ number_format($total, 2) }}</span>

            @auth
                <a href="{{ route('checkout.index') }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Checkout
                </a>
            @else
                <p>Please <a href="{{ route('login') }}" class="underline text-blue-600">login</a> to proceed with checkout.</p>
            @endauth
        </div>
    @else
        <p>Your cart is empty.</p>
    @endif

    {{-- Wishlist --}}
    <h1 class="text-3xl font-bold mb-6">❤️ My Wishlist</h1>

    @if($wishlist->isEmpty())
        <p>No items in your wishlist.</p>
    @else
        <ul class="space-y-4">
            @foreach ($wishlist as $item)
                @if(is_object($item->product))
                    <li class="border p-4 flex justify-between items-center rounded shadow">
                        <span>{{ $item->product->title }} - ${{ number_format($item->product->price, 2) }}</span>
                        <form method="POST" action="{{ route('wishlist.destroy', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:underline">Remove</button>
                        </form>
                    </li>
                @endif
            @endforeach
        </ul>
    @endif
</div>
@endsection
