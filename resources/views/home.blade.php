@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <div class="text-center">
    <img src="{{ asset('images/hospital.jpg') }}" class="mx-auto rounded-2xl shadow-lg w-1/2">
    <h1 class="text-3xl font-bold mt-4"> Multispeciality Hospital</h1>
    <p class="mt-2 text-gray-600">123 MG Road, Bangalore | +91 9876543210</p>
    <h2 class="text-xl mt-4 font-semibold">Specialties</h2>
    <h2 class="pg-title">" Centres Of " <span class="secondary_txt">Excellence</span></h2>
    <p class="mb-sm-5 mb-2 fw-semibold">
      Combining the best specialists and equipment to provide you nothing short of the best in healthcare.
    </p>
    <div class="row row-cols-2 row-cols-lg-3 g-2 g-lg-4 features list-none">
      <!-- Top 4 items (tight group) -->
      <div class="col">
        <div class="card border-0 p-3  rounded-0 crd-bg">
          <div class="d-flex">
            <img src="https://cdn.apollohospitals.com/campaign/chennai/images/icons/cardiology.webp" alt="" class="img-fluid">
            <div class="fw-bold  ms-sm-3 ms-2 py-3 trip_points text-dark"> Cardiology </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card border-0 p-3  rounded-0 crd-bg">
          <div class="d-flex">
            <img src="https://cdn.apollohospitals.com/campaign/chennai/images/icons/cardiology.webp" alt="" class="img-fluid">
            <div class="fw-bold  ms-sm-3 ms-2 py-3 trip_points text-dark"> Neurology </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card border-0 p-3  rounded-0 crd-bg">
          <div class="d-flex">
            <img src="https://cdn.apollohospitals.com/campaign/chennai/images/icons/cardiology.webp" alt="" class="img-fluid">
            <div class="fw-bold  ms-sm-3 ms-2 py-3 trip_points text-dark"> Orthopedics </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card border-0 p-3  rounded-0 crd-bg">
          <div class="d-flex">
            <img src="https://cdn.apollohospitals.com/campaign/chennai/images/icons/cardiology.webp" alt="" class="img-fluid">
            <div class="fw-bold  ms-sm-3 ms-2 py-3 trip_points text-dark"> Pediatrics </div>
          </div>
        </div>
      </div>



      <div class="col">
        <div class="card border-0 p-3  rounded-0 crd-bg">
          <div class="d-flex">
            <img src="https://cdn.apollohospitals.com/campaign/chennai/images/icons/cardiology.webp" alt="" class="img-fluid">
            <div class="fw-bold  ms-sm-3 ms-2 py-3 trip_points text-dark"> Oncology </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card border-0 p-3  rounded-0 crd-bg">
          <div class="d-flex">
            <img src="https://cdn.apollohospitals.com/campaign/chennai/images/icons/cardiology.webp" alt="" class="img-fluid">
            <div class="fw-bold  ms-sm-3 ms-2 py-3 trip_points text-dark"> Gastroenterology </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card border-0 p-3  rounded-0 crd-bg">
          <div class="d-flex">
            <img src="https://cdn.apollohospitals.com/campaign/chennai/images/icons/cardiology.webp" alt="" class="img-fluid">
            <div class="fw-bold  ms-sm-3 ms-2 py-3 trip_points text-dark"> Nephrology & Urology </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection