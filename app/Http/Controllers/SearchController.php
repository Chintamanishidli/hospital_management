<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;

class SearchController extends Controller
{
  // show search form
  public function index()
  {
    return view('search.index');
  }

  // doctor searching for a patient by name or id or phone
  public function patientSearch(Request $request)
  {
    $q = $request->input('q');
    $patient = Patient::with([
      'admissions.department',
      'admissions.doctor',
      'admissions.prescriptions.items' // load prescription items (tablets)
    ])->where(function ($builder) use ($q) {
      $builder->where('name', 'like', "%{$q}%")
        ->orWhere('id', $q)
        ->orWhere('phone', 'like', "%{$q}%");
    })->first();

    if (!$patient) {
      return back()->with('warning', 'Patient not found.');
    }

    return view('search.patient', compact('patient'));
  }
}
