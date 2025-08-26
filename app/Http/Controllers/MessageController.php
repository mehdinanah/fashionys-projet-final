<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    
    public function inbox()
    {
        $messages = Message::where('receiver_id', Auth::id())->latest()->get();
        return view('messages.inbox', compact('messages'));
    }

    
    public function sent()
    {
        $messages = Message::where('sender_id', Auth::id())->latest()->get();
        return view('messages.sent', compact('messages'));
    }

    
    public function show($id)
    {
        $message = Message::findOrFail($id);

        
        if ($message->receiver_id == Auth::id()) {
            $message->update(['read_status' => true]);
        }

        return view('messages.show', compact('message'));
    }
    

    
    public function create(User $receiver)
    {
        return view('messages.create', compact('receiver'));
    }

    
    public function store(Request $request, User $receiver)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $receiver->id,
            'content' => $request->content,
        ]);

        return redirect()->route('messages.sent')->with('success', 'Message sent successfully!');
    }
}
