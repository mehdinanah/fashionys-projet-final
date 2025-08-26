
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-8 py-10">
    <h1 class="text-3xl font-bold mb-6">Checkout</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        {{-- Customer Info + Stripe Payment --}}
        <form method="POST" action="{{ route('checkout.store') }}" id="payment-form" class="bg-white shadow-lg rounded-lg p-6 space-y-4">
            @csrf
            <h2 class="text-xl font-semibold mb-4">Customer Information</h2>

            <div>
                <label class="block font-medium mb-1">Full Name</label>
                <input type="text" name="fullname" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block font-medium mb-1">Address</label>
                <textarea name="address" rows="3" class="w-full border rounded px-3 py-2" required></textarea>
            </div>

            <div>
                <label class="block font-medium mb-1">Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-3 py-2" required>
            </div>

            {{-- Stripe Card --}}
            <div>
                <label class="block font-medium mb-1">Card Information</label>
                <div id="card-element" class="border rounded p-3"></div>
                <div id="card-errors" class="text-red-500 mt-2"></div>
            </div>

            <button id="submit" class="bg-pink-500 text-white px-6 py-2 rounded hover:bg-pink-600 transition">
                Pay ${{ number_format($total, 2) }}
            </button>
        </form>

        {{-- Order Summary --}}
        <div class="bg-gray-50 shadow-lg rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Order Summary</h2>

            <div class="space-y-4">
                @foreach ($cart as $item)
                    <div class="flex justify-between items-center border-b pb-2">
                        <div class="flex items-center space-x-4">
                            @if(!empty($item['image']))
                                <img src="{{ ('images/product/' . $item['image']) }}" alt="{{ $item['title'] ?? $item['name'] }}" class="w-16 h-16 object-cover rounded">
                            @else
                                <div class="w-16 h-16 bg-gray-200 flex items-center justify-center text-gray-500 rounded">
                                    No Image
                                </div>
                            @endif
                            <div>
                                <h3 class="font-bold">{{ $item['title'] ?? $item['name'] }}</h3>
                                <p>${{ number_format($item['price'], 2) }} x {{ $item['quantity'] }}</p>
                            </div>
                        </div>
                        <span class="font-semibold">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-between items-center text-lg font-bold">
                <span>Total:</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>
        </div>

    </div>
</div>

{{-- Stripe JS --}}
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe("{{ $stripeKey }}");
    const elements = stripe.elements();
    const card = elements.create("card");
    card.mount("#card-element");

    const form = document.getElementById("payment-form");
    const submitButton = document.getElementById("submit");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const {token, error} = await stripe.createToken(card);

        if (error) {
            document.getElementById("card-errors").textContent = error.message;
        } else {
            // Append token to form and submit
            let hiddenInput = document.createElement("input");
            hiddenInput.setAttribute("type", "hidden");
            hiddenInput.setAttribute("name", "stripeToken");
            hiddenInput.setAttribute("value", token.id);
            form.appendChild(hiddenInput);

            form.submit();
        }
    });
</script>
@endsection
