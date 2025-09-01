@extends('app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">{{ $contact->name }}</h5>
    <p><strong>Phone 1:</strong> {{ $contact->phone_number_1 }}</p>
    <p><strong>Phone 2:</strong> {{ $contact->phone_number_2 }}</p>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Notes:</strong> {{ $contact->notes }}</p>
  </div>
</div>
@endsection