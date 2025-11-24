@extends('layouts.app')

@section('content')
<div class="hero mb-4">
  <div class="container">
    <h1 class="display-5">Üdv a Mozi portálon</h1>
    <p class="lead">Válogatott magyar filmek, országos mozik, előadások és statisztikák egy helyen.</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Adatbázis</h5>
        <p class="card-text">Böngéssz a filmek között, és nézd meg az előadások bevételeit.</p>
        <a href="{{ route('films.index') }}" class="btn btn-primary">Filmek (CRUD)</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Diagram</h5>
        <p class="card-text">Városok szerinti bevételek toplistája.</p>
        <a href="{{ route('diagram.index') }}" class="btn btn-primary">Megnyitás</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Kapcsolat</h5>
        <p class="card-text">Kérdésed van? Írj üzenetet! (Mentés az adatbázisba.)</p>
        <a href="{{ route('kapcsolat.create') }}" class="btn btn-primary">Üzenet küldése</a>
      </div>
    </div>
  </div>
</div>
@endsection
