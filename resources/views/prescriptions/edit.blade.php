@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">

  <h2 class="text-2xl font-semibold">Prescription #{{ $prescription->id }}</h2>

  @if(session('success'))
  <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-2">
    {{ session('success') }}
  </div>
  @endif

  {{-- Add Medicine Form --}}
  <form action="{{ route('prescriptions.addMedicine', $prescription->id) }}" method="POST" class="bg-white p-4 rounded shadow">
    @csrf
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="block text-sm">Medicine Name</label>
        <input type="text" name="medicine_name" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block text-sm">Dose</label>
        <input type="text" name="dose" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-sm">Instruction</label>
        <input type="text" name="instruction" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-sm">Duration (Days)</label>
        <input type="number" name="duration_days" class="w-full border rounded p-2">
      </div>
    </div>

    <div class="flex gap-4 mt-3">
      <label><input type="checkbox" name="morning"> Morning</label>
      <label><input type="checkbox" name="afternoon"> Afternoon</label>
      <label><input type="checkbox" name="night"> Night</label>
    </div>

    <button class="mt-3 bg-blue-600 text-white px-4 py-2 rounded">Add Medicine</button>
  </form>

  {{-- Medicine Table --}}
  <div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-2">Prescribed Medicines</h3>
    <table class="w-full text-sm">
      <thead>
        <tr class="border-b">
          <th class="text-left">Name</th>
          <th>Dose</th>
          <th>Instruction</th>
          <th>M</th>
          <th>A</th>
          <th>N</th>
          <th>Days</th>
        </tr>
      </thead>
      <tbody>
        @foreach($prescription->items as $item)
        <tr class="border-b">
          <td>{{ $item->medicine_name }}</td>
          <td>{{ $item->dose }}</td>
          <td>{{ $item->instruction }}</td>
          <td class="text-center">{!! $item->morning ? '&#10003;' : '-' !!}</td>
          <td class="text-center">{!! $item->afternoon ? '&#10003;' : '-' !!}</td>
          <td class="text-center">{!! $item->night ? '&#10003;' : '-' !!}</td>
          <td>{{ $item->duration_days }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection