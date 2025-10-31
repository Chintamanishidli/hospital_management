<!-- resources/views/partials/departments.blade.php -->
<section class="bg-white py-12"
  x-data="{
            selected: 'Cardiology',
            departments: {
              'Cardiology': {
                image: '{{ asset('images/cardiology.jpg') }}',
                desc: 'Our Cardiology Department provides advanced cardiac diagnostics, treatments, and surgeries, ensuring healthy hearts and better lives.'
              },
              'Neurology': {
                image: '{{ asset('images/neurology.jpg') }}',
                desc: 'Our Neurology Department specializes in treating disorders of the brain, spinal cord, and nerves with advanced neuroimaging technology.'
              },
              'Orthopedics': {
                image: '{{ asset('images/orthopedics.jpg') }}',
                desc: 'The Orthopedics Department focuses on bone, joint, and muscle health, providing expert surgical and rehabilitation care.'
              },
              'Pediatrics': {
                image: '{{ asset('images/pediatrics.jpg') }}',
                desc: 'Our Pediatrics team ensures your child’s health and development through compassionate and comprehensive medical care.'
              },
              'Oncology': {
                image: '{{ asset('images/oncology.jpg') }}',
                desc: 'The Oncology Department provides cancer diagnosis, therapy, and care with advanced radiation and chemotherapy facilities.'
              },
              'Gastroenterology': {
                image: '{{ asset('images/gastroenterology.jpg') }}',
                desc: 'We specialize in digestive system disorders with expert gastroenterologists and endoscopic diagnostic equipment.'
              },
              'Nephrology & Urology': {
                image: '{{ asset('images/urology.jpg') }}',
                desc: 'Our Nephrology & Urology Department provides complete care for kidneys and urinary tract, including dialysis and surgeries.'
              }
            }
         }">

  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-start">

    <!-- Left side: Department list -->
    <div>
      <h2 class="text-3xl font-bold text-blue-700 mb-6">Our Departments</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <template x-for="(info, name) in departments" :key="name">
          <div @click="selected = name"
            class="cursor-pointer bg-white border-2 rounded-lg p-4 text-center font-semibold transition-all"
            :class="selected === name ? 'border-blue-600 text-blue-700 bg-blue-50' : 'border-gray-200 hover:border-blue-400 hover:bg-gray-50'">
            <span x-text="name"></span>
          </div>
        </template>
      </div>
    </div>

    <!-- Right side: Dynamic image + description -->
    <div class="bg-blue-50 p-6 rounded-lg shadow-lg">
      <template x-if="departments[selected]">
        <div>
          <img :src="departments[selected].image" alt="Department Image" class="rounded-lg shadow-md mb-4 w-full h-64 object-cover">
          <h3 class="text-2xl font-semibold text-blue-700 mb-3" x-text="selected"></h3>
          <p class="text-gray-700 leading-relaxed" x-text="departments[selected].desc"></p>
        </div>
      </template>
    </div>

  </div>
</section>