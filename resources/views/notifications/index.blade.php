@extends('layouts.app')
@section('content')
<h3>Notifications</h3>
<ul class="list-group">
@foreach($notes as $n)
  <li class="list-group-item d-flex justify-content-between align-items-center bg-dark text-light">
    <div>
      <strong>{{ $n->title }}</strong><br>
      <small>{{ $n->message }}</small>
    </div>
    <div>
      @if(!$n->is_read)
      <form method="POST" action="{{ route('notifications.read',$n) }}">
        @csrf
        <button class="btn btn-sm btn-outline-light">Mark read</button>
      </form>
      @endif
    </div>
  </li>
@endforeach
</ul>
{{ $notes->links() }}
@endsection
