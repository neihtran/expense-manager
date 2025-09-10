@extends('layouts.app')
@section('content')
<h3>Savings</h3>
<table class="table table-dark">
<thead><tr><th>Goal</th><th>Target</th><th>Current</th><th>Deadline</th><th>Progress</th></tr></thead>
<tbody>
  @foreach($savings as $s)
  <tr>
    <td>{{ $s->goal_name }}</td>
    <td>{{ number_format($s->target_amount,2) }}</td>
    <td>{{ number_format($s->current_amount,2) }}</td>
    <td>{{ $s->deadline? $s->deadline->toDateString() : '-' }}</td>
    <td>{{ round($s->progressPercent(),2) }}%</td>
  </tr>
  @endforeach
</tbody>
</table>
{{ $savings->links() }}
@endsection
