@extends('layouts.app')
@section('content')
<h3>{{ $expense->exists ? 'Edit' : 'Add' }} Expense</h3>
<form method="POST" enctype="multipart/form-data" action="{{ $expense->exists ? route('expenses.update',$expense) : route('expenses.store') }}">
  @csrf
  @if($expense->exists) @method('PUT') @endif
  <div class="mb-2">
    <label>Amount</label>
    <input type="number" step="0.01" name="amount" value="{{ old('amount',$expense->amount) }}" class="form-control">
  </div>
  <div class="mb-2">
    <label>Category</label>
    <select name="category_id" class="form-control">
      <option value="">--</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" {{ old('category_id',$expense->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->type }})</option>
      @endforeach
    </select>
  </div>
  <div class="mb-2">
    <label>Spent at</label>
    <input type="date" name="spent_at" value="{{ old('spent_at', $expense->spent_at ? $expense->spent_at->toDateString() : now()->toDateString()) }}" class="form-control">
  </div>
  <div class="mb-2">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description',$expense->description) }}</textarea>
  </div>
  <div class="mb-2">
    <label>Attachment</label>
    <input type="file" name="attachment" class="form-control">
    @if($expense->attachment)
      <a href="{{ asset('storage/'.$expense->attachment) }}" target="_blank">Existing file</a>
    @endif
  </div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
