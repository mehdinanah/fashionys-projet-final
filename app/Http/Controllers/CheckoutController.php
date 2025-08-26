<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'salat tasawao9 farigha');
        }

        $total = $cart->items->sum(fn($item) => $item->product->price * $item->quantity);

        return view('checkout.index', [
            'cart' => $cart,
            'total' => $total,
            'stripeKey' => config('services.stripe.key'),
        ]);
    }

    public function store(Request $request)
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'salat tasawo9 farigha');
        }

        $request->validate([
            'fullname' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];
        foreach ($cart->items as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $item->product->title,
                    ],
                    'unit_amount' => $item->product->price * 100,
                ],
                'quantity' => $item->quantity,
            ];
        }

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.index'),
            'metadata' => [
                'fullname' => $request->fullname,
                'address' => $request->address,
                'phone' => $request->phone,
                'user_id' => auth()->id(),
            ],
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        if (!$sessionId) {
            return redirect()->route('checkout.index')->with('error', 'jalsat daf3 ghayer saliha');
        }

        Stripe::setApiKey(config('services.stripe.secret'));
        $session = StripeSession::retrieve($sessionId);

        if ($session->payment_status !== 'paid') {
            return redirect()->route('checkout.index')->with('error', 'daf3 lam ya tim bi najah');
        }

        $fullname = $session->metadata->fullname ?? 'N/A';
        $address = $session->metadata->address ?? 'N/A';
        $phone = $session->metadata->phone ?? 'N/A';
        $userId = $session->metadata->user_id ?? null;

        
        $order = Order::create([
            'user_id' => $userId,
            'fullname' => $fullname,
            'address' => $address,
            'phone' => $phone,
            'total' => $session->amount_total / 100,
            'status' => 'paid',
            'stripe_session' => $session->id,
        ]);

        // حذف محتوى السلة
        $cart = Cart::where('user_id', $userId)->first();
        if ($cart) {
            $cart->items()->delete();
        }

        Session::flash('success', 'tama daf3 bi najah!');

        return view('checkout.success', compact('order'));
    }

    public function cancel()
    {
        return redirect()->route('checkout.index')->with('error', 'tama ilhja2 daf3');
    }
}
