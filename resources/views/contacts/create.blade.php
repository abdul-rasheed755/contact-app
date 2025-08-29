@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">Create Contact</div>
  <div class="card-body">
    <form method="POST" action="{{ route('contacts.store') }}">
      @csrf

      <div class="mb-3">
        <label>Name *</label>
        <input class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label>Phone 1 *</label>
        <input class="form-control @error('phone_number_1') is-invalid @enderror" name="phone_number_1" value="{{ old('phone_number_1') }}" required>
        @error('phone_number_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label>Phone 2</label>
        <input class="form-control @error('phone_number_2') is-invalid @enderror" name="phone_number_2" value="{{ old('phone_number_2') }}">
        @error('phone_number_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label>Notes</label>
        <textarea class="form-control" name="notes">{{ old('notes') }}</textarea>
      </div>

      <button class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
@endsection