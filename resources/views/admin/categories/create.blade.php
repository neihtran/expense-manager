@extends('admin.layout')

@section('title','Create Category')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Create Category</h2>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        <div>
            <label class="block">Name</label>
            <input type="text" name="name" class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block">Description</label>
            <textarea name="description" class="w-full border p-2 rounded"></textarea>
        </div>
        <button class="px-4 py-2 bg-green-600 text-white rounded">Save</button>
    </form>
@endsection
