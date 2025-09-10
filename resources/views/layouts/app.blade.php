<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title','Expense Manager')</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-dark text-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom mb-3">
  <div class="container">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Expense Manager</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('expenses.index') }}">Expenses</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('savings.index') }}">Savings</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('notifications.index') }}">Notifications</a></li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item"><span class="nav-link">Hi, {{ auth()->user()->name }}</span></li>
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light">Logout</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
