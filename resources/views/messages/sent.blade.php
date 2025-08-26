@extends('layouts.app')

@section('content')
<h2>📤 Sent Messages</h2>
@foreach($messages as $msg)
    <div>
        To: {{ $msg->receiver->name }} - {{ Str::limit($msg->content, 30) }}
    </div>
@endforeach
@endsection
