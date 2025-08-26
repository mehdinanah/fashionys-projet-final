{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
  <h1 class="text-3xl font-bold mb-6">📊 Admin Dashboard</h1>

  {{-- الإحصائيات العامة --}}
  <div class="grid md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white border p-4 text-center">
      <div class="text-sm">👤 Customers</div>
      <div class="text-2xl font-bold text-indigo-600">{{ $customers }}</div>
    </div>
    <div class="bg-white border p-4 text-center">
      <div class="text-sm">🛒 Products</div>
      <div class="text-2xl font-bold text-purple-600">{{ $products }}</div>
    </div>
    <div class="bg-white border p-4 text-center">
      <div class="text-sm">📦 Orders</div>
      <div class="text-2xl font-bold text-blue-600">{{ $orders }}</div>
    </div>
    <div class="bg-white border p-4 text-center">
      <div class="text-sm">💵 Revenue</div>
      <div class="text-2xl font-bold text-green-600">${{ number_format($revenue ?? $income, 2) }}</div>
    </div>
  </div>

  {{-- المنتجات المعلقة --}}
  <h2 class="font-bold mb-4">Pending Products (Approve)</h2>
  <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-4 mb-10">
    @forelse($pendingProducts as $p)
      <div class="bg-white border p-3 text-center">
        <img src="/images/{{ $p->image }}" alt="{{ $p->title }}" class="w-full h-40 object-contain mb-2">
        <div class="font-medium">{{ $p->title }}</div>
        <form method="post" action="{{ route('admin.products.approve', $p) }}">
          @csrf
          <button class="btn mt-2 bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Approve</button>
        </form>
      </div>
    @empty
      <p>No pending products.</p>
    @endforelse
  </div>

  {{-- الإحصائيات المفصلة --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 shadow rounded">
      <h2 class="text-lg font-semibold">🕒 Pending Orders</h2>
      <p class="text-2xl font-bold text-yellow-500">{{ $pendingOrders ?? 0 }}</p>
    </div>
    <div class="bg-white p-6 shadow rounded">
      <h2 class="text-lg font-semibold">✅ Completed Orders</h2>
      <p class="text-2xl font-bold text-green-600">{{ $completedOrders ?? 0 }}</p>
    </div>
    <div class="bg-white p-6 shadow rounded">
      <h2 class="text-lg font-semibold">👥 Total Users</h2>
      <p class="text-2xl font-bold text-pink-600">{{ $totalUsers ?? $customers }}</p>
    </div>
  </div>

  {{-- عدد الطلبات حسب الحالة --}}
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-bold mb-4">📋 Orders by Status</h2>
    <table class="table-auto w-full">
      <thead>
        <tr class="bg-gray-200 text-left">
          <th class="px-4 py-2">Status</th>
          <th class="px-4 py-2">Count</th>
        </tr>
      </thead>
      <tbody>
        @foreach($ordersByStatus as $status => $count)
          <tr class="border-t">
            <td class="px-4 py-2">{{ ucfirst($status) }}</td>
            <td class="px-4 py-2">{{ $count }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
