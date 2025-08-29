<!Doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Phonebook</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{ route('contacts.index') }}">Phonebook</a>
    <div>
      <a class="btn btn-outline-primary" href="{{ route('contacts.index') }}">Home</a>
      <a class="btn btn-primary" href="{{ route('contacts.create') }}">Create Contact</a>
    </div>
  </div>
</nav>
<div class="container mt-4">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>