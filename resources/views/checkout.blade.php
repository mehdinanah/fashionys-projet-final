<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <h1>Checkout Page</h1>

    @if(Session::has('success'))
        <p style="color:green">{{ Session::get('success') }}</p>
    @endif

    <form id="payment-form">
        @csrf
        <button id="checkout-button" type="button">Pay $20</button>
    </form>

    <script>
        const stripe = Stripe("{{ config('services.stripe.key') }}");

        const checkoutButton = document.getElementById("checkout-button");

        checkoutButton.addEventListener("click", function(e) {
            e.preventDefault();

            stripe.redirectToCheckout({
                lineItems: [{
                    price: "price_1Hh1YZ2eZvKYlo2CjRh4xx6Z", 
                    quantity: 1
                }],
                mode: "payment",
                successUrl: "{{ url('/checkout/success') }}",
                cancelUrl: "{{ url('/checkout/cancel') }}"
            }).then(function (result) {
                if (result.error) {
                    alert(result.error.message);
                }
            });
        });
    </script>
</body>
</html>
