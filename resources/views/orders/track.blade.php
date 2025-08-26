{{-- resources/views/orders/track.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-8 py-10">
    <h1 class="text-3xl font-bold mb-6">Order Tracking</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Order #{{ $order->id }}</h2>
        <p><strong>Name:</strong> {{ $order->fullname }}</p>
        <p><strong>Address:</strong> {{ $order->address }}</p>
        <p><strong>Phone:</strong> {{ $order->phone }}</p>
        <p><strong>Total:</strong> ${{ number_format($order->total, 2) }}</p>

        <div class="mt-6">
            <h3 class="text-lg font-bold mb-2">Status:</h3>

            <div class="flex items-center space-x-6">
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                        {{ in_array($order->status, ['pending', 'processing', 'shipped', 'delivered']) ? 'bg-green-500 text-white' : 'bg-gray-300' }}">
                        1
                    </div>
                    <span class="mt-2">Pending</span>
                </div>

                <div class="w-20 h-1 bg-gray-300"></div>

                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                        {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-green-500 text-white' : 'bg-gray-300' }}">
                        2
                    </div>
                    <span class="mt-2">Processing</span>
                </div>

                <div class="w-20 h-1 bg-gray-300"></div>

                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                        {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-green-500 text-white' : 'bg-gray-300' }}">
                        3
                    </div>
                    <span class="mt-2">Shipped</span>
                </div>

                <div class="w-20 h-1 bg-gray-300"></div>

                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center 
                        {{ $order->status == 'delivered' ? 'bg-green-500 text-white' : 'bg-gray-300' }}">
                        4
                    </div>
                    <span class="mt-2">Delivered</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
