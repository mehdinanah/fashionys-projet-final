@extends('layouts.app')

@section('content')
<div class="text-center mt-10">
    <h1 class="text-3xl font-bold text-red-600">❌ Payment Canceled</h1>
    <p class="mt-4">You canceled the payment. Try again.</p>
    <a href="{{ route('cart.index') }}" class="bg-blue-500 text-white px-4 py-2 mt-6 inline-block rounded">Back to Cart</a>
</div>
@endsection
