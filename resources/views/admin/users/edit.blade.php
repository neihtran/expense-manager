@extends('admin.layout')

@section('title','Edit User')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Edit User</h2>

    <form method="POST" action="{{ route('admin.users.update',$user) }}" class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block">Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="w-full border p-2 rounded">
        </div>
        <div>
            <label class="block">Role</label>
            <select name="role" class="w-full border p-2 rounded">
                <option value="user" {{ $user->role==='user'?'selected':'' }}>User</option>
                <option value="admin" {{ $user->role==='admin'?'selected':'' }}>Admin</option>
            </select>
        </div>
        <div>
            <label class="block">Status</label>
            <select name="status" class="w-full border p-2 rounded">
                <option value="active" {{ $user->status==='active'?'selected':'' }}>Active</option>
                <option value="blocked" {{ $user->status==='blocked'?'selected':'' }}>Blocked</option>
            </select>
        </div>
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
    </form>
@endsection
