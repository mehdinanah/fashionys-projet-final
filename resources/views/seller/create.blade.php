
@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
  <h1 class="text-xl font-bold mb-4">Add Product</h1>
  <form method="post" action="{{ route('seller.products.store') }}" class="bg-white border p-4 grid gap-3">@csrf
    <input name="title" class="border px-3 py-2" placeholder="Title">
    <textarea name="description" class="border px-3 py-2" placeholder="Description"></textarea>
    <select name="category_id" class="border px-3 py-2">
      @foreach($cats as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
    </select>
    <input name="price" class="border px-3 py-2" placeholder="Price" type="number" step="0.01">
    <input name="stock" class="border px-3 py-2" placeholder="Stock" type="number">
    <input name="image" class="border px-3 py-2" placeholder="image filename e.g. product_1.png">
    <button class="btn">Save</button>
  </form>
</div>
@endsection
