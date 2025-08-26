@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4"> Edit Product</h1>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $product->title) }}" class="border w-full p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="border w-full p-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="border w-full p-2">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Category</label>
            <select name="category_id" class="border w-full p-2">
                <option value="">-- Choose Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Image</label>
            <input type="file" name="image" class="border w-full p-2">

            @if($product->image)
                <div class="mt-2">
                    <p class="text-sm text-gray-500">Current Image:</p>
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" class="w-32">
                </div>
            @endif
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded"> Save</button>
    </form>
</div>
@endsection
