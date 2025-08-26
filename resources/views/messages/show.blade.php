@extends('layouts.app')

@section('content')
<h2>Message from {{ $message->sender->name }}</h2>
<p>{{ $message->content }}</p>
@endsection
