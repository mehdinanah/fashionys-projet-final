
@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
  <h1 class="text-xl font-bold mb-4">Edit Product</h1>
  <form method="post" action="{{ route('seller.products.update',$product) }}" class="bg-white border p-4 grid gap-3">@csrf @method('PUT')
    <input name="title" class="border px-3 py-2" value="{{ $product->title }}">
    <textarea name="description" class="border px-3 py-2">{{ $product->description }}</textarea>
    <select name="category_id" class="border px-3 py-2">
      @foreach($cats as $c)<option value="{{ $c->id }}" @selected($product->category_id==$c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <input name="price" class="border px-3 py-2" value="{{ $product->price }}" type="number" step="0.01">
    <input name="stock" class="border px-3 py-2" value="{{ $product->stock }}" type="number">
    <input name="image" class="border px-3 py-2" value="{{ $product->image }}">
    <button class="btn">Update</button>
  </form>
</div>
@endsection
