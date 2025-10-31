<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Appointments</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

  <div class="max-w-6xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold text-blue-700 mb-6 text-center">All Booked Appointments</h2>

    @if($appointments->isEmpty())
    <p class="text-center text-gray-500">No appointments booked yet.</p>
    @else
    <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
      <thead class="bg-blue-600 text-white">
        <tr>
          <th class="py-3 px-4 text-left">#</th>
          <th class="py-3 px-4 text-left">Name</th>
          <th class="py-3 px-4 text-left">Phone</th>
          <th class="py-3 px-4 text-left">Date</th>
          <th class="py-3 px-4 text-left">Time</th>
          <th class="py-3 px-4 text-left">Booked At</th>
        </tr>
      </thead>
      <tbody>
        @foreach($appointments as $index => $appointment)
        <tr class="border-b hover:bg-gray-50">
          <td class="py-2 px-4">{{ $index + 1 }}</td>
          <td class="py-2 px-4">{{ $appointment->name }}</td>
          <td class="py-2 px-4">{{ $appointment->phone }}</td>
          <td class="py-2 px-4">{{ $appointment->date }}</td>
          <td class="py-2 px-4">{{ $appointment->time }}</td>
          <td class="py-2 px-4">{{ $appointment->created_at->format('Y-m-d H:i') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    @endif
  </div>

</body>

</html>