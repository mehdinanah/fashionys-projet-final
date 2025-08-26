<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Wishlist;
use App\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use App\Mail\OrderStatusUpdated;
use App\Notifications\OrderStatusNotification;

class OrderController extends Controller
{
    // 
    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];

        foreach ($cart as $pid => $item) {
            // 
            if (!isset($item['qty']) || !isset($item['price']) || !isset($item['title'])) {
                return back()->with('error', "Invalid cart item data for product ID $pid.");
            }

            $lineItems[] = [
                'price_data' => [
                    'currency' => config('services.stripe.currency', 'usd'),
                    'product_data' => ['name' => $item['title']],
                    'unit_amount' => (int) ($item['price'] * 100),
                ],
                'quantity' => $item['qty'],
            ];
        }

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('cart.index'),
            'line_items' => $lineItems,
        ]);

        //
        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'pending',
            'stripe_session' => $session->id,
            'total' => CartController::total(),
        ]);

        foreach ($cart as $pid => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $pid,
                'qty' => $item['qty'],
                'price' => $item['price'],
            ]);
        }

        return redirect($session->url);
    }

    // 
    public function success(Request $request)
    {
        $order = Order::where('stripe_session', $request->session_id)->firstOrFail();
        $order->update(['status' => 'paid']);
        session()->forget('cart');

        return view('checkout.success', compact('order'));
    }

    //
    public function track(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        return view('orders.track', compact('order'));
    }

    //
    public function tracking()
    {
        $orders = Auth::user()->orders()->latest()->get();

        $wishlist = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('orders.tracking', compact('orders', 'wishlist'));
    }

    // 
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();

        $wishlist = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('orders.index', compact('orders', 'wishlist'));
    }

    // 
    public function updateStatus(Request $request, Order $order)
    {
        $user = Auth::user();

        abort_unless($user->role === 'seller' || $user->role === 'admin', 403);

        $order->update(['status' => $request->status]);

        Mail::to($order->user->email)->send(new OrderStatusUpdated($order));
        $order->user->notify(new OrderStatusNotification($order));

        return back()->with('success', 'Order status updated & customer notified');
    }
}
