@extends('layouts.app')
@section('content')
<h3>{{ $category->exists ? 'Edit' : 'Add' }} Category</h3>
<form method="POST" action="{{ $category->exists ? route('categories.update',$category) : route('categories.store') }}">
  @csrf
  @if($category->exists) @method('PUT') @endif
  <div class="mb-2">
    <label>Name</label>
    <input name="name" class="form-control" value="{{ old('name',$category->name) }}">
  </div>
  <div class="mb-2">
    <label>Type</label>
    <select name="type" class="form-control">
      <option value="expense" {{ old('type',$category->type)=='expense'?'selected':'' }}>Expense</option>
      <option value="income" {{ old('type',$category->type)=='income'?'selected':'' }}>Income</option>
    </select>
  </div>
  <div class="form-check mb-2">
    <input type="checkbox" name="is_default" value="1" class="form-check-input" {{ old('is_default',$category->is_default) ? 'checked' : '' }}>
    <label class="form-check-label">Default (system)</label>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
