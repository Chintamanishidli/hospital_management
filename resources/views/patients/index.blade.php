@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Patients List</h2>

  @if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <a href="{{ route('patients.create') }}" class="btn btn-primary mb-3">Add New Patient</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Patient Name</th>
        <th>Age</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($patients as $patient)
      <tr>
        <td>{{ $patient->id }}</td>
        <td>{{ $patient->name }}</td>
        <td>{{ $patient->age }}</td>
        <td>{{ $patient->address }}</td>
        <td>{{ $patient->contact }}</td>
        <td>
          <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-info btn-sm">View</a>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{ $patients->links() }}
</div>
@endsection