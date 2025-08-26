@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Order Tracking</h1>

    @if($orders->isEmpty())
        <p>No orders found.</p>
    @else
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">Order ID</th>
                    <th class="border border-gray-300 p-2">Date</th>
                    <th class="border border-gray-300 p-2">Status</th>
                    <th class="border border-gray-300 p-2">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                <tr>
                    <td class="border border-gray-300 p-2">{{ $order->id }}</td>
                    <td class="border border-gray-300 p-2">{{ $order->created_at->format('Y-m-d') }}</td>
                    <td class="border border-gray-300 p-2">{{ $order->status }}</td>
                    <td class="border border-gray-300 p-2">${{ number_format($order->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
