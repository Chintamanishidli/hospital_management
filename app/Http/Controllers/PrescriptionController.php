<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
  public function create($admissionId)
  {
    $admission = Admission::with('doctor', 'patient')->findOrFail($admissionId);
    return view('prescriptions.create', compact('admission'));
  }

  public function store(Request $request, $admissionId)
  {
    $prescription = Prescription::create([
      'admission_id' => $admissionId,
      'doctor_id' => $request->doctor_id,
      'notes' => $request->notes,
    ]);

    return redirect()->route('prescriptions.edit', $prescription->id)
      ->with('success', 'Prescription created. Add medicines now.');
  }

  public function edit($id)
  {
    $prescription = Prescription::with('items')->findOrFail($id);
    return view('prescriptions.edit', compact('prescription'));
  }

  public function addMedicine(Request $request, $id)
  {
    $request->validate([
      'medicine_name' => 'required|string|max:100',
      'dose' => 'nullable|string|max:50',
      'instruction' => 'nullable|string|max:100',
      'duration_days' => 'nullable|integer|min:1',
    ]);

    PrescriptionItem::create([
      'prescription_id' => $id,
      'medicine_name' => $request->medicine_name,
      'dose' => $request->dose,
      'instruction' => $request->instruction,
      'morning' => $request->has('morning'),
      'afternoon' => $request->has('afternoon'),
      'night' => $request->has('night'),
      'duration_days' => $request->duration_days,
    ]);

    return back()->with('success', 'Medicine added.');
  }
}
