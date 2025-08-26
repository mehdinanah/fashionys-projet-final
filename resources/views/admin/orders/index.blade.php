@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-8 py-10">
    <h1 class="text-3xl font-bold mb-6">law7at ta7akom idara-talabat</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="py-3 px-4 text-left">#</th>
                <th class="py-3 px-4 text-left">isem zabon</th>
                <th class="py-3 px-4 text-left">lmajmo3</th>
                <th class="py-3 px-4 text-left">L7ala</th>
                <th class="py-3 px-4 text-left">tarikh</th>
                <th class="py-3 px-4 text-left">ijra2at</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="border-b">
                <td class="py-3 px-4">{{ $order->id }}</td>
                <td class="py-3 px-4">{{ $order->user->name }}</td>
                <td class="py-3 px-4">{{ $order->total }} dirhm</td>
                <td class="py-3 px-4">
                    <span class="px-3 py-1 rounded 
                        @if($order->status == 'pending') bg-yellow-200 text-yellow-800 
                        @elseif($order->status == 'processing') bg-blue-200 text-blue-800
                        @elseif($order->status == 'shipped') bg-purple-200 text-purple-800
                        @elseif($order->status == 'delivered') bg-green-200 text-green-800
                        @else bg-red-200 text-red-800 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="py-3 px-4">{{ $order->created_at->format('Y-m-d') }}</td>
                <td class="py-3 px-4">
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="flex space-x-2">
                        @csrf
                        <select name="status" class="border rounded px-2 py-1" onchange="this.form.submit()">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
