<div class="text-center">
  <h2 class="text-3xl font-semibold mb-3">
    Centres Of <span class="text-blue-600">Excellence</span>
  </h2>
  <p class="text-gray-700 mb-8">
    Combining the best specialists and equipment to provide you nothing short of the best in healthcare.
  </p>


  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" @click="selected = name">
    @foreach ([
    'Cardiology', 'Neurology', 'Orthopedics', 'Pediatrics',
    'Oncology', 'Gastroenterology', 'Nephrology & Urology'
    ] as $speciality)

    <div class="bg-white shadow-md rounded-lg p-4 flex items-center justify-center">
      <span class="font-medium text-gray-800">{{ $speciality }}</span>
    </div>
    @endforeach
  </div>
</div>