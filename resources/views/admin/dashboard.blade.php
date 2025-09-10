@extends('admin.layout')

@section('title','Dashboard')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Dashboard</h2>

    <div class="grid grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-lg font-semibold">Total Users</h3>
            <p class="text-2xl">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-lg font-semibold">Expenses This Month</h3>
            <p class="text-2xl">{{ number_format($totalExpensesMonth,0,',','.') }} VND</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <h3 class="text-lg font-semibold">Popular Category</h3>
            <p class="text-2xl">{{ $popularCategory->name ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="bg-white mt-6 p-6 rounded shadow">
        <h3 class="text-lg font-semibold mb-4">Expenses by Category</h3>
        <canvas id="expensesChart"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('expensesChart');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Expenses',
                    data: {!! json_encode($chartData) !!},
                    backgroundColor: ['#f87171','#60a5fa','#34d399','#fbbf24','#a78bfa']
                }]
            }
        });
    </script>
@endsection
