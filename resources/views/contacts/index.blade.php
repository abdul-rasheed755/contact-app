@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <form method="GET" action="{{ route('contacts.index') }}" class="d-flex">
    <input type="text" name="q" class="form-control me-2" value="{{ $q ?? '' }}" placeholder="Search name">
    <button class="btn btn-outline-success">Search</button>
  </form>
  <a href="{{ route('contacts.export') }}" class="btn btn-outline-secondary">Export CSV</a>
</div>

<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Actions</th></tr></thead>
  <tbody>
    @forelse($contacts as $c)
      <tr>
        <td>{{ $c->id }}</td>
        <td>{{ $c->name }}</td>
        <td>{{ $c->phone_number_1 }}</td>
        <td>
          <a href="{{ route('contacts.show', $c->id) }}" class="btn btn-sm btn-info">View</a>
          <a href="{{ route('contacts.edit', $c->id) }}" class="btn btn-sm btn-warning">Edit</a>
          <form method="POST" action="{{ route('contacts.destroy', $c->id) }}" class="d-inline" onsubmit="return confirm('Delete this contact?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="4">No contacts found</td></tr>
    @endforelse
  </tbody>
</table>

{{ $contacts->links() }}
@endsection