@extends('layouts.app')
@section('content')
<h2>Bevétel városonként (Top 10)</h2>
<canvas id="chart" height="120"></canvas>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const ctx = document.getElementById('chart');
  const chart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: @json($labels),
      datasets: [{
        label: 'Összbevétel (Ft)',
        data: @json($values)
      }]
    }
  });
});
</script>
@endpush
