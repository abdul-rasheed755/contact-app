@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">Edit Contact</div>
  <div class="card-body">
    <form method="POST" action="{{ route('contacts.update', $contact->id) }}">
      @csrf @method('PUT')
      <div class="mb-3"><label>Name *</label><input class="form-control" name="name" value="{{ $contact->name }}" required></div>
      <div class="mb-3"><label>Phone 1 *</label><input class="form-control" name="phone_number_1" value="{{ $contact->phone_number_1 }}" required></div>
      <div class="mb-3"><label>Phone 2</label><input class="form-control" name="phone_number_2" value="{{ $contact->phone_number_2 }}"></div>
      <div class="mb-3"><label>Email</label><input type="email" class="form-control" name="email" value="{{ $contact->email }}"></div>
      <div class="mb-3"><label>Notes</label><textarea class="form-control" name="notes">{{ $contact->notes }}</textarea></div>
      <button class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
@endsection