@extends('layouts.admin')

@section('content')
<h2>Order Details #{{ $order->id }}</h2>
<p>Customer: {{ $order->user->name }}</p>
<p>Status: {{ $order->status }}</p>

<form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
  @csrf
  <select name="status">
    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
  </select>
  <button type="submit">Update</button>
</form>

<h3>Products:</h3>
<ul>
  @foreach($order->items as $item)
    <li>{{ $item->product->title }} (x{{ $item->quantity }}) - {{ $item->price }} AED</li>
  @endforeach
</ul>
@endsection
