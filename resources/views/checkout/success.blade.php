@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12 text-center">
    <h1 class="text-3xl font-bold text-green-600 mb-4">✅ Payment Successful!</h1>

    @if(isset($order))
        <p class="text-lg mb-4">
            Thank you for your order <strong>#{{ $order->id }}</strong>.<br>
            Status: <strong class="capitalize">{{ $order->status }}</strong><br>
            Total Paid: <strong>${{ number_format($order->total, 2) }}</strong>
        </p>

        <a href="{{ route('orders.track', $order->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Track Order
        </a>
    @else
        <p class="text-gray-700 mb-6">We couldn’t retrieve your order details.</p>
    @endif

    <div class="mt-6">
        <a href="{{ route('home') }}" class="text-blue-500 hover:underline">← Back to Home</a>
    </div>
</div>
@endsection
