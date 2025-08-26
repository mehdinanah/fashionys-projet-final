<h2>ich3arat</h2>

<ul>
@foreach($notifications as $notification)
    <li>{{ $notification->data['message'] ?? 'bedon resala' }}</li>
@endforeach
</ul>
