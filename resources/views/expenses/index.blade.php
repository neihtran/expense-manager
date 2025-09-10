@extends('layouts.app')
@section('title','Expenses')
@section('content')
<div class="d-flex justify-content-between mb-2">
  <h3>Expenses</h3>
  <div>
    <a href="{{ route('expenses.create') }}" class="btn btn-success btn-sm">Add</a>
    <a href="{{ route('expenses.export') }}" class="btn btn-outline-light btn-sm">Export CSV</a>
  </div>
</div>

<table class="table table-dark table-striped">
  <thead>
    <tr>
      <th>Spent At</th><th>Category</th><th>Amount</th><th>Description</th><th>Attachment</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($expenses as $e)
    <tr>
      <td>{{ $e->spent_at->toDateString() }}</td>
      <td>{{ optional($e->category)->name }}</td>
      <td>{{ number_format($e->amount,2) }}</td>
      <td>{{ Str::limit($e->description,50) }}</td>
      <td>
        @if($e->attachment)
          <a class="btn btn-sm btn-outline-light" href="{{ asset('storage/'.$e->attachment) }}" target="_blank">View</a>
        @endif
      </td>
      <td>
        <a href="{{ route('expenses.edit',$e) }}" class="btn btn-sm btn-primary">Edit</a>
        <form method="POST" action="{{ route('expenses.destroy',$e) }}" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $expenses->links() }}
@endsection
