@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4"> Product Management</h1>
    <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ New Product</a>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-200">
                <th>Image</th>
                <th>Title</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr class="border">
                <td><img src="{{ asset('storage/'.$product->image) }}" class="w-16" alt="Product Image"></td>
                <td>{{ $product->title }}</td>
                <td>{{ $product->price }} DH</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td class="flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 text-white px-2 py-1 rounded"> Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf 
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-2 py-1 rounded"> Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection
