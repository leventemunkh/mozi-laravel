@extends('layouts.app')
@section('content')
<h2>Új film</h2>
<form method="POST" action="{{ route('films.store') }}">
  @include('films._form', ['film' => (object)[]])
</form>
@endsection
