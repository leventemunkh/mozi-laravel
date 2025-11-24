@extends('layouts.app')
@section('content')
<h2>Kapcsolat</h2>
<form method="POST" action="{{ route('kapcsolat.store') }}" class="mt-3">
  @csrf
  <div class="mb-3">
    <label class="form-label">Név</label>
    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label">E-mail</label>
    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label">Tárgy</label>
    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
    @error('subject')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label">Üzenet</label>
    <textarea name="body" rows="5" class="form-control" required>{{ old('body') }}</textarea>
    @error('body')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <button class="btn btn-primary">Küldés</button>
</form>
@endsection
