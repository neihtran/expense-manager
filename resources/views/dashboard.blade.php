@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card bg-secondary text-light mb-3 p-3">
      <h5>Tháng này bạn đã chi</h5>
      <h2>{{ number_format($monthlyTotal,2) }}</h2>
    </div>

    <div class="card p-3 mb-3 bg-secondary">
      <h6>Chi theo danh mục</h6>
      <ul class="list-group bg-transparent">
        @foreach($byCategory as $b)
          <li class="list-group-item bg-dark text-light d-flex justify-content-between">
            <div>{{ optional($b->category)->name ?? 'Khác' }}</div>
            <div>{{ number_format($b->total,2) }}</div>
          </li>
        @endforeach
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3 bg-secondary">
      <h6>Xu hướng 6 tháng</h6>
      <canvas id="lineChart"></canvas>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('lineChart').getContext('2d');
new Chart(ctx, {
    type:'bar',
    data:{
        labels: {!! json_encode($months->toArray()) !!},
        datasets:[{
            label:'Chi (VND)',
            data: {!! json_encode($monthlyData->toArray()) !!}
        }]
    },
    options:{responsive:true, maintainAspectRatio:false}
});
</script>
@endpush
