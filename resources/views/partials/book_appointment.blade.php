<!-- ===== Book Appointment Section ===== -->
<section class="bg-blue-50 py-10 mt-10">
  <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-8">
    <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Book an Appointment</h2>

    @if (session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
      {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
      {{ session('error') }}
    </div>
    @endif


    <form action="{{ route('appointment.store') }}" method="POST" class="space-y-5">
      @csrf

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Full Name</label>
          <input type="text" name="name" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-400" required>
        </div>



        <div>
          <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
          <input type="text" name="phone" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-400" required>
        </div>


        <div>
          <label class="block text-gray-700 font-medium mb-1">Preferred Date</label>
          <input type="date" name="date" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-400" required>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Preferred Time</label>
          <input type="time" name="time" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-400" required>
        </div>
      </div>

      <div class="text-center mt-6">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition duration-200">
          Book Appointment
        </button>
      </div>
    </form>
  </div>
</section>