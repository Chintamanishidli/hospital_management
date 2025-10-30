@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Add New Patient</h2>

  <form action="{{ route('patients.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Name:</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Age:</label>
      <input type="number" name="age" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Address:</label>
      <textarea name="address" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label>Contact:</label>
      <input type="text" name="contact" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Save</button>
  </form>
</div>
@endsection