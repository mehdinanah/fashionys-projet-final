
@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
  <div class="flex justify-between items-center">
    <h1 class="text-xl font-bold">My Products</h1>
    <a class="btn" href="{{ route('seller.products.create') }}">Add Product</a>
  </div>
  <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 mt-4">
    @foreach($items as $p)
      <div class="bg-white border p-4 text-center">
        <img src="/images/{{ $p->image }}" class="w-full h-48 object-contain mb-2">
        <div class="font-medium">{{ $p->title }}</div>
        <div class="text-sm mt-1">${{ $p->price }} · {{ $p->stock }} in stock</div>
        <div class="text-xs mt-1">Approved: {{ $p->approved ? 'Yes' : 'No' }}</div>
        <div class="flex justify-center gap-2 mt-2">
          <a class="btn" href="{{ route('seller.products.edit',$p) }}">Edit</a>
          <form method="post" action="{{ route('seller.products.destroy',$p) }}">@csrf @method('DELETE')<button class="btn-accent">Delete</button></form>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-6">{{ $items->links() }}</div>
</div>
@endsection
<form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
    @csrf
    <select name="status" onchange="this.form.submit()">
        <option {{ $order->status=='Pending'?'selected':'' }}>Pending</option>
        <option {{ $order->status=='Processing'?'selected':'' }}>Processing</option>
        <option {{ $order->status=='Shipped'?'selected':'' }}>Shipped</option>
        <option {{ $order->status=='Delivered'?'selected':'' }}>Delivered</option>
        <option {{ $order->status=='Cancelled'?'selected':'' }}>Cancelled</option>
    </select>
</form>
