@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">Contact Details</div>
  <div class="card-body">
    <h5>{{ $contact->name }}</h5>
    <p><strong>Phone 1:</strong> {{ $contact->phone_number_1 }}</p>
    <p><strong>Phone 2:</strong> {{ $contact->phone_number_2 ?? '-' }}</p>
    <p><strong>Email:</strong> {{ $contact->email ?? '-' }}</p>
    <p><strong>Notes:</strong> {{ $contact->notes ?? '-' }}</p>
    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Back</a>
  </div>
</div>
@endsection