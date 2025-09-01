@extends('app')
@section('content')
<form method="GET" action="{{ route('contacts.index') }}" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="Search by name" value="{{ request('search') }}">
    <button class="btn btn-primary">Search</button>
</form>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>
    @foreach($contacts as $c)
    <tr>
        <td>{{ $c->id }}</td>
        <td>{{ $c->name }}</td>
        <td>{{ $c->phone_number_1 }}</td>
        <td>
            <a href="{{ route('contacts.show',$c) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('contacts.edit',$c) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('contacts.destroy',$c) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete contact?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
{{ $contacts->links() }}
@endsection