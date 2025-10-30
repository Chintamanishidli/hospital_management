@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-xl shadow-lg">
  <h2 class="text-2xl font-semibold text-center mb-6">Admission Details</h2>

  <p><strong>Doctor:</strong> {{ $admission->doctor->name }} ({{ $admission->doctor->department }})</p>
  <p><strong>Patient:</strong> {{ $admission->patient->name }} ({{ $admission->patient->disease }})</p>
  <p><strong>Treatment:</strong> {{ $admission->treatment_details }}</p>

  <h3 class="text-xl font-semibold mt-6 mb-3">Prescriptions</h3>
  <table class="w-full border text-center">
    <thead class="bg-gray-100">
      <tr>
        <th class="border p-2">Medicine Name</th>
        <th class="border p-2">Morning</th>
        <th class="border p-2">Afternoon</th>
        <th class="border p-2">Night</th>
      </tr>
    </thead>
    <tbody>
      @foreach($admission->prescriptions as $pres)
      <tr>
        <td class="border p-2">{{ $pres->medicine_name }}</td>
        <td class="border p-2">{{ $pres->morning ? '✔️' : '❌' }}</td>
        <td class="border p-2">{{ $pres->afternoon ? '✔️' : '❌' }}</td>
        <td class="border p-2">{{ $pres->night ? '✔️' : '❌' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection