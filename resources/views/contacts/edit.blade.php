@extends('app')

@section('content')
<h3>Edit Contact</h3>

@if ($errors->any())
  <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
          @endforeach
      </ul>
  </div>
@endif

<form action="{{ route('contacts.update', $contact) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $contact->name) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone Number 1 *</label>
        <input type="text" name="phone_number_1" class="form-control" value="{{ old('phone_number_1', $contact->phone_number_1) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone Number 2</label>
        <input type="text" name="phone_number_2" class="form-control" value="{{ old('phone_number_2', $contact->phone_number_2) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control">{{ old('notes', $contact->notes) }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection