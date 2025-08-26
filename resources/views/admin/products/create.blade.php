@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">
        {{ isset($product) ? '✏️ Edit Product' : '➕ Add Product' }}
    </h1>

    <form method="POST" enctype="multipart/form-data" action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        <input type="text" name="title" placeholder="Title" value="{{ $product->title ?? '' }}" class="border w-full mb-2 p-2">

        <textarea name="description" placeholder="Description" class="border w-full mb-2 p-2">{{ $product->description ?? '' }}</textarea>

        <input type="number" step="0.01" name="price" placeholder="Price" value="{{ $product->price ?? '' }}" class="border w-full mb-2 p-2">

        <select name="category_id" class="border w-full mb-2 p-2">
            <option value="">-- Choose Category --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (isset($product) && $product->category_id == $cat->id) ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <input type="file" name="image" class="border w-full mb-2 p-2">

        @if(isset($product) && $product->image)
            <img src="{{ asset('storage/'.$product->image) }}" class="w-32 mb-2" alt="Product Image">
        @endif

        <button class="bg-blue-600 text-white px-4 py-2 rounded">💾 Save</button>
    </form>
</div>
@endsection
