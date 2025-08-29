<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Phonebook</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('contacts.index') }}">Phonebook</a>
    <div class="d-flex">
      <a class="btn btn-outline-primary me-2" href="{{ route('contacts.index') }}">Home</a>
      <a class="btn btn-primary" href="{{ route('contacts.create') }}">Create Contact</a>
    </div>
  </div>
</nav>

<div class="container">
  {{-- Success Message --}}
  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

  {{-- Validation Errors --}}
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Page Content --}}
  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>cd desktop