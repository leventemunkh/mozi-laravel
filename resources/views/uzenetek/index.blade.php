@extends('layouts.app')
@section('content')
<h2>Beérkezett üzenetek</h2>
<table class="table table-striped">
  <thead><tr><th>Küldő</th><th>E-mail</th><th>Tárgy</th><th>Beküldve</th></tr></thead>
  <tbody>
  @foreach($msgs as $m)
    <tr>
      <td>{{ $m->name }}</td>
      <td>{{ $m->email }}</td>
      <td>{{ $m->subject }}</td>
      <td>{{ $m->created_at }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $msgs->links() }}
@endsection
