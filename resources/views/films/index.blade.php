@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Filmek</h2>
  <a class="btn btn-success" href="{{ route('films.create') }}">Új film</a>
</div>

<table class="table table-striped">
  <thead>
    <tr>
      <th>#</th><th>Cím</th><th>Év</th><th>Hossz (perc)</th><th></th>
    </tr>
  </thead>
  <tbody>
    @foreach($films as $film)
      <tr>
        <td>{{ $film->id }}</td>
        <td>{{ $film->cim }}</td>
        <td>{{ $film->ev }}</td>
        <td>{{ $film->hossz }}</td>
        <td class="text-end">
          <a class="btn btn-sm btn-primary" href="{{ route('films.edit',$film) }}">Szerk.</a>
          <form action="{{ route('films.destroy',$film) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Biztos?')">Törlés</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $films->links() }}
@endsection
