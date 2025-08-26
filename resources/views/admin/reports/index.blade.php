@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📊 Admin Reports</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-center bg-light shadow">
                <div class="card-body">
                    <h5>👥 Users</h5>
                    <h3>{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-light shadow">
                <div class="card-body">
                    <h5>📦 Products</h5>
                    <h3>{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-light shadow">
                <div class="card-body">
                    <h5>🛒 Orders</h5>
                    <h3>{{ $totalOrders }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center bg-light shadow">
                <div class="card-body">
                    <h5>💰 Revenue</h5>
                    <h3>{{ number_format($totalRevenue, 2) }} AED</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
