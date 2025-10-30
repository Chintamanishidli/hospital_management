@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">
  <div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl font-bold">Patient — {{ $patient->name }} (ID: {{ $patient->id }})</h2>
    <p class="text-sm text-gray-600">Phone: {{ $patient->phone }} | DOB: {{ optional($patient->dob)->format('d M Y') }}</p>
    <p class="mt-2">{{ $patient->address }}</p>
  </div>

  <div>
    <h3 class="text-lg font-semibold mb-2">Admissions & Treatments</h3>

    @foreach($patient->admissions as $admission)
    <div class="bg-white p-4 rounded shadow mb-3">
      <div class="flex justify-between items-start">
        <div>
          <div class="text-sm text-gray-600">Admission ID: {{ $admission->id }}</div>
          <div class="font-medium">Department: {{ optional($admission->department)->name ?? 'N/A' }}</div>
          <div>Doctor: {{ optional($admission->doctor)->name ?? 'N/A' }}</div>
          <div>Admitted: {{ optional($admission->admitted_date)?->format('d M Y') ?? '-' }} — Discharged: {{ optional($admission->discharge_date)?->format('d M Y') ?? '-' }}</div>
          <div class="text-sm">Total Bill: ₹ {{ number_format($admission->total_bill,2) }}</div>
        </div>
      </div>

      <div class="mt-3">
        <h4 class="font-semibold">Prescriptions</h4>

        @foreach($admission->prescriptions as $pres)
        <div class="border rounded p-3 mt-2">
          <div class="text-sm text-gray-600">Prescribed by: {{ optional($pres->doctor)->name ?? 'N/A' }} • {{ $pres->created_at->format('d M Y') }}</div>

          <table class="w-full mt-2 text-sm">
            <thead>
              <tr>
                <th class="text-left">Medicine</th>
                <th>Dose</th>
                <th>Instruction</th>
                <th class="text-center">Morning</th>
                <th class="text-center">Afternoon</th>
                <th class="text-center">Night</th>
                <th>Days</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pres->items as $item)
              <tr class="border-t">
                <td class="py-1">{{ $item->medicine_name }}</td>
                <td class="text-center">{{ $item->dose }}</td>
                <td class="text-center">{{ $item->instruction }}</td>
                <td class="text-center">{!! $item->morning ? '&#10003;' : '-' !!}</td>
                <td class="text-center">{!! $item->afternoon ? '&#10003;' : '-' !!}</td>
                <td class="text-center">{!! $item->night ? '&#10003;' : '-' !!}</td>
                <td class="text-center">{{ $item->duration_days }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>

        </div>
        @endforeach
      </div>

    </div>
    @endforeach
  </div>
</div>
@endsection