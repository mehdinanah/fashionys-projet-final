<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ config('app.name') }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --dark: #111827;
      --accent: #ec407a;
    }
    .btn {
      padding: .5rem 1rem;
      border-radius: .25rem;
      background: var(--dark);
      color: #fff;
    }
    .btn-accent {
      background: var(--accent);
      color: #fff;
    }
    .nav {
      background: var(--dark);
      color: #fff;
    }
  </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

  {{-- Navigation Bar --}}
<nav class="bg-black text-white px-8 py-4 flex justify-between items-center shadow-md">
  {{-- Logo --}}
  <a href="{{ route('home') }}" class="text-2xl font-bold tracking-wide">Fashionys</a>

  {{-- Links --}}
  <ul class="flex space-x-8 font-medium items-center">
    <li><a href="{{ route('shop.index') }}" class="hover:text-pink-400 transition">Shop</a></li>

    <li>
      <a href="{{ route('wishlist.index') }}" class="hover:text-pink-400 transition relative">
        Wishlist
        @if(isset($wishlistCount) && $wishlistCount > 0)
          <span class="absolute -top-2 -right-4 bg-pink-600 text-xs rounded-full px-2 py-0.5">{{ $wishlistCount }}</span>
        @endif
      </a>
    </li>

    <li><a href="{{ route('cart.index') }}" class="hover:text-pink-400 transition">Cart</a></li>

    @auth
      <li>
        <a href="{{ route('checkout.index') }}" class="hover:text-pink-400 transition">Checkout</a>
      </li>
    @endauth

    <li><a href="{{ route('orders.index') }}" class="hover:text-pink-400 transition">Order Tracking</a></li>
  </ul>

  {{-- Right side: User info / Notifications --}}
  <div class="flex items-center space-x-6">
    @auth
      {{-- Username --}}
      <span class="text-gray-300">{{ auth()->user()->name }}</span>

      {{-- Notifications --}}
      <div class="relative">
        <a href="{{ route('notifications.index') }}" class="text-xl relative text-white" id="notifDropdown" aria-haspopup="true">
          🔔
          @if(auth()->user()->unreadNotifications->count() > 0)
            <span class="absolute -top-1 -right-2 bg-red-600 text-xs rounded-full px-1">
              {{ auth()->user()->unreadNotifications->count() }}
            </span>
          @endif
        </a>
      </div>

      {{-- Admin Dashboard --}}
      @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="ml-4 text-sm font-medium hover:text-pink-400 transition">
           Admin Dashboard
        </a>
      @endif

      {{-- Logout --}}
      <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <button type="submit" class="ml-6 text-sm hover:text-pink-400 transition">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="bg-pink-500 px-4 py-2 rounded hover:bg-pink-600 transition">Login</a>
    @endauth
  </div>
</nav>


  {{-- Main Content --}}
  <main class="flex-grow max-w-7xl mx-auto w-full px-4 py-8">
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer class="bg-gray-900 text-gray-200 mt-12">
    <div class="max-w-7xl mx-auto grid md:grid-cols-5 gap-6 py-10 px-4">
      <div>
        <h3 class="font-bold mb-2">GET IN TOUCH</h3>
        <p>nanahmehdi@fashionys.com</p>
      </div>
      <div>
        <h3 class="font-bold mb-2">CATEGORIES</h3>
        <p>Women, Men, Accessories…</p>
      </div>
      <div>
        <h3 class="font-bold mb-2">LINKS</h3>
        <p>Shop, Cart, Wishlist</p>
      </div>
      <div>
        <h3 class="font-bold mb-2">HELP</h3>
        <p>FAQs, Returns, Shipping</p>
      </div>
      <div>
        <h3 class="font-bold mb-2">NEWSLETTER</h3>
        <form class="flex" method="POST" action="{{ route('newsletter.subscribe') }}">
          @csrf
          <input type="email" name="email" placeholder="Enter Your Email" required class="px-3 py-2 text-black w-full rounded-l" />
          <button type="submit" class="btn ml-2 rounded-r">Subscribe</button>
        </form>
      </div>
    </div>
    <div class="text-center text-xs py-3 bg-gray-800">NanahMehdi © {{ date('Y') }} Fashionys. All rights reserved.</div>
  </footer>

</body>
</html>
