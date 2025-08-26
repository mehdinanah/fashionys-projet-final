@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">My Wishlist</h1>
<ul>
 

  @forelse ($wishlist as $item)
    <li class="border p-2 flex justify-between">
        <span>{{ $item->product->title }} - ${{ number_format($item->product->price, 2) }}</span>
        <form method="POST" action="{{ route('wishlist.destroy', $item->id) }}">
            @csrf
            @method('DELETE')
            <button class="text-red-500">Remove</button>
        </form>
    </li>
@empty
    <p>No in wishlist</p>
@endforelse 


</ul>

<h2 class="text-2xl font-bold mt-8 mb-4">My Orders</h2>
<table class="table-auto w-full border-collapse border border-gray-300">
    <thead>
        <tr class="bg-gray-200">
            <th class="border border-gray-300 px-4 py-2">ID</th>
            <th class="border border-gray-300 px-4 py-2">Product</th>
            <th class="border border-gray-300 px-4 py-2">Qty</th>
            <th class="border border-gray-300 px-4 py-2">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
            <tr>
                <td class="border border-gray-300 px-4 py-2">#{{ $order->id }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $order->product->title }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $order->status }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
