@extends('layouts.main')

@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">Create Contact</div>
  <div class="card-body">
    <form method="POST" action="{{ route('contacts.store') }}">
      @csrf
      <div class="mb-3"><label>Name *</label><input class="form-control" name="name" required></div>
      <div class="mb-3"><label>Phone 1 *</label><input class="form-control" name="phone_number_1" required></div>
      <div class="mb-3"><label>Phone 2</label><input class="form-control" name="phone_number_2"></div>
      <div class="mb-3"><label>Email</label><input type="email" class="form-control" name="email"></div>
      <div class="mb-3"><label>Notes</label><textarea class="form-control" name="notes"></textarea></div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
@endsection