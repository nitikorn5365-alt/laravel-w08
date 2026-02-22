@extends('layouts.app')
@section('content')
<div class="container mx-auto">
  <h1>Top 10 Artists by Track Count (Spotify 2024)</h1>
  <canvas id="myChart" height="200px"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="text/javascript">
  var labels = {{ Js::from($labels) }};
  var datas  = {{ Js::from($data) }};

  const data = {
    labels: labels,
    datasets: [{
      label: 'Number of tracks',
      data: datas,
    }]
  };

  const config = {
    type: 'bar',
    data: data,
    options: {}
  };

  new Chart(document.getElementById('myChart'), config);
</script>
@endsection