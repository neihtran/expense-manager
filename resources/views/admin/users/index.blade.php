@extends('layouts.app')

@section('content')
<h1>Quản lý user</h1>
<table>
<thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
<tbody>
@foreach($users as $user)
<tr>
  <td>{{ $user->id }}</td>
  <td>{{ $user->name }}</td>
  <td>{{ $user->email }}</td>
  <td>{{ $user->getRoleNames()->implode(', ') }}</td>
  <td>{{ $user->status ?? 'active' }}</td>
  <td>
    <a href="{{ route('admin.users.edit', $user) }}">Sửa</a>
    <form action="{{ route('admin.users.block', $user) }}" method="POST" style="display:inline">@csrf<button>Khóa</button></form>
    <form action="{{ route('admin.users.resetPassword', $user) }}" method="POST" style="display:inline">@csrf<button>Reset PW</button></form>
  </td>
</tr>
@endforeach
</tbody>
</table>
{{ $users->links() }}
@endsection
