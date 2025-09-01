<!DOCTYPE html>
<html>
<head>
    <title>Phonebook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('contacts.index') }}">Phonebook</a>
    <a class="btn btn-primary ms-2" href="{{ route('contacts.index') }}">Home</a>
    <a class="btn btn-success ms-2" href="{{ route('contacts.create') }}">Create Contact</a>
    <a class="btn btn-warning ms-2" href="{{ route('contacts.export') }}">Export CSV</a>
  </div>
</nav>
<div class="container mt-4">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>