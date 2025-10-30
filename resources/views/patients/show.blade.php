@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Patient Details</h2>

  <p><strong>Name:</strong> {{ $patient->name }}</p>
  <p><strong>Age:</strong> {{ $patient->age }}</p>
  <p><strong>Address:</strong> {{ $patient->address }}</p>
  <p><strong>Contact:</strong> {{ $patient->contact }}</p>

  <a href="{{ route('patients.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection