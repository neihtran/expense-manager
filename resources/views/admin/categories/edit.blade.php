@extends('admin.layout')

@section('title','Edit Category')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Edit Category</h2>

    <form method="POST" action="{{ route('admin.categories.update',$category) }}" class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block">Name</label>
            <input type="text" name="name" value="{{ $category->name }}" class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block">Description</label>
            <textarea name="description" class="w-full border p-2 rounded">{{ $category->description }}</textarea>
        </div>
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
    </form>
@endsection
