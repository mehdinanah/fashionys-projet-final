@extends('layouts.app')

@section('content')
    
    {{ dd($receiver) }}

    <h2 class="text-2xl font-bold mb-4">Send Message to {{ $receiver->name }}</h2> 

    <form method="POST" action="{{ route('messages.store', $receiver->id) }}">
        @csrf
        <textarea name="content" class="w-full border rounded px-3 py-2 mb-4" rows="4" placeholder="Type your message..." required></textarea>
        
        <button type="submit" class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600 transition">
            Send
        </button>
    </form>
@endsection
