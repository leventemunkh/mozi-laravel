<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name','Mozi Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">Mozi</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Főoldal</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('diagram.index') }}">Diagram</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('kapcsolat.create') }}">Kapcsolat</a></li>
        @auth
            <li class="nav-item"><a class="nav-link" href="{{ route('uzenetek.index') }}">Üzenetek</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('films.index') }}">Filmek (CRUD)</a></li>
            @can('admin')
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.index') }}">Admin</a></li>
            @endcan
        @endauth
      </ul>
      <ul class="navbar-nav ms-auto">
        @auth
          <li class="nav-item"><span class="navbar-text me-2">Szia, {{ auth()->user()->name }}</span></li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Kijelentkezés</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Bejelentkezés</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Regisztráció</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<main class="container">
    @if(session('ok'))
        <div class="alert alert-success mt-3">{{ session('ok') }}</div>
    @endif
    @yield('content')
</main>

<footer class="footer text-center text-muted">
  <div class="container">
    <small>&copy; {{ date('Y') }} Mozi – Free responsive theme via Bootstrap CDN</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
