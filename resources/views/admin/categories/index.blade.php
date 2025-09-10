@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between">
  <h3>Categories</h3>
  <a href="{{ route('categories.create') }}" class="btn btn-success btn-sm">Add</a>
</div>
<table class="table table-dark mt-2">
  <thead><tr><th>Name</th><th>Type</th><th>Owner</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($categories as $c)
    <tr>
      <td>{{ $c->name }}</td>
      <td>{{ $c->type }}</td>
      <td>{{ $c->user_id ? 'User' : 'System' }}</td>
      <td>
        <a href="{{ route('categories.edit',$c) }}" class="btn btn-sm btn-primary">Edit</a>
        <form method="POST" action="{{ route('categories.destroy',$c) }}" style="display:inline">@csrf @method('DELETE')<button onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Del</button></form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $categories->links() }}
@endsection
