@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6"> My Wishlist</h1>

    <ul>
        @forelse ($wishlist as $item)
            @if ($item->product)
                <li class="border p-4 flex justify-between items-center rounded mb-2 shadow">
                    <span>{{ $item->product->title }} - <strong>${{ number_format($item->product->price, 2) }}</strong></span>

                    <form method="POST" action="{{ route('wishlist.destroy', $item->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:text-red-800 font-semibold"> Remove</button>
                    </form>
                </li>
            @else
                <li class="text-red-500">hada lmontaj ghauer mawjod</li>
            @endif
        @empty
            <li class="text-gray-600 italic">No  in wishlist</li>
        @endforelse
    </ul>
</div>
@endsection
