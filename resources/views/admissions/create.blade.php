@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-2xl shadow-lg">
  <h2 class="text-2xl font-semibold mb-6 text-center">New Admission & Prescription</h2>

  <form action="{{ route('admissions.store') }}" method="POST">
    @csrf

    {{-- Doctor --}}
    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-2">Select Doctor</label>
      <select name="doctor_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200">
        @foreach($doctors as $doctor)
        <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->department }})</option>
        @endforeach
      </select>
    </div>

    {{-- Patient --}}
    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-2">Select Patient</label>
      <select name="patient_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200">
        @foreach($patients as $patient)
        <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->disease }})</option>
        @endforeach
      </select>
    </div>

    {{-- Treatment details --}}
    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-2">Treatment Details</label>
      <textarea name="treatment_details" rows="3"
        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
        placeholder="Enter treatment description..."></textarea>
    </div>

    {{-- Medicines Section --}}
    <div class="mb-6">
      <h3 class="text-xl font-semibold mb-3">Prescribed Medicines</h3>

      <table class="w-full border text-center" id="medicineTable">
        <thead class="bg-gray-100">
          <tr>
            <th class="border p-2">Medicine Name</th>
            <th class="border p-2">Morning</th>
            <th class="border p-2">Afternoon</th>
            <th class="border p-2">Night</th>
            <th class="border p-2">Action</th>
          </tr>
        </thead>
        <tbody id="medicineBody">
          <tr>
            <td class="border p-2">
              <input type="text" name="medicines[0][medicine_name]" class="w-full border-gray-300 rounded-md" required>
            </td>
            <td class="border p-2"><input type="checkbox" name="medicines[0][morning]" value="1"></td>
            <td class="border p-2"><input type="checkbox" name="medicines[0][afternoon]" value="1"></td>
            <td class="border p-2"><input type="checkbox" name="medicines[0][night]" value="1"></td>
            <td class="border p-2">
              <button type="button" class="bg-red-500 text-white px-2 py-1 rounded-md" onclick="removeRow(this)">X</button>
            </td>
          </tr>
        </tbody>
      </table>

      <button type="button" id="addRowBtn"
        class="mt-3 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg">
        + Add Medicine
      </button>
    </div>

    {{-- Submit --}}
    <div class="text-center">
      <button type="submit"
        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg">
        Save Admission
      </button>
    </div>
  </form>
</div>

{{-- JS for Dynamic Medicine Rows --}}
<script>
  let medicineIndex = 1;

  document.getElementById('addRowBtn').addEventListener('click', function() {
    const tableBody = document.getElementById('medicineBody');
    const newRow = document.createElement('tr');

    newRow.innerHTML = `
            <td class="border p-2">
                <input type="text" name="medicines[${medicineIndex}][medicine_name]" class="w-full border-gray-300 rounded-md" required>
            </td>
            <td class="border p-2"><input type="checkbox" name="medicines[${medicineIndex}][morning]" value="1"></td>
            <td class="border p-2"><input type="checkbox" name="medicines[${medicineIndex}][afternoon]" value="1"></td>
            <td class="border p-2"><input type="checkbox" name="medicines[${medicineIndex}][night]" value="1"></td>
            <td class="border p-2">
                <button type="button" class="bg-red-500 text-white px-2 py-1 rounded-md" onclick="removeRow(this)">X</button>
            </td>
        `;
    tableBody.appendChild(newRow);
    medicineIndex++;
  });

  function removeRow(button) {
    button.closest('tr').remove();
  }
</script>
@endsection