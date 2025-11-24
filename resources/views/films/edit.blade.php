@extends('layouts.app')
@section('content')
<h2>Film szerkesztése</h2>
<form method="POST" action="{{ route('films.update',$film) }}">
  @method('PUT')
  @include('films._form', ['film' => $film])
</form>
@endsection
