<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-4 space-y-6">
            <h1 class="text-2xl font-bold">Admin Panel</h1>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Users</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Categories</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full px-3 py-2 bg-red-600 rounded">Logout</button>
            </form>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
