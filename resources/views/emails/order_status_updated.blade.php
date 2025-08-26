<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; direction: ltr; text-align: left;">
    <h2>Hello {{ $order->user->name }}</h2>
    <p>Your order number <strong>#{{ $order->id }}</strong> has been updated.</p>
    <p>New status: <strong>{{ $order->status }}</strong></p>

    <h3>Order Details:</h3>
    <ul>
        @foreach($order->items as $item)
            <li>{{ $item->product->title }} (x{{ $item->quantity }}) - {{ number_format($item->price, 2) }} AED</li>
        @endforeach
    </ul>

    <p>Thank you for shopping with us 💙</p>
</body>
</html>
