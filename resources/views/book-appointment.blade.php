@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-8">

  @if(session('success'))
  <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">
    {{ session('success') }}
  </div>
  @endif

  <h1 class="text-2xl font-bold text-center text-blue-700 mb-6">Book an Appointment</h1>

  <form action="{{ route('appointments.store') }}" method="POST" class="space-y-5">
    @csrf

    <div>
      <label class="block text-gray-700 font-medium mb-1">Full Name</label>
      <input type="text" name="name" value="{{ old('name') }}" required
        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>



    <div>
      <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
      <input type="text" name="phone" value="{{ old('phone') }}" required
        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>



    <div>
      <label class="block text-gray-700 font-medium mb-1">Preferred Date</label>
      <input type="date" name="date" required
        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>

    <div>
      <label class="block text-gray-700 font-medium mb-1">Preferred Time</label>
      <input type="time" name="time" required
        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
    </div>

    <div class="text-center">
      <button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200">
        Book Appointment
      </button>
    </div>
  </form>
</div>
@endsection