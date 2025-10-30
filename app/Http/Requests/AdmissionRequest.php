<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdmissionRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'patient_id' => 'required|exists:patients,id',
      'doctor_id' => 'required|exists:doctors,id',
      'department_id' => 'required|exists:departments,id',
      'admitted_date' => 'required|date',
      'discharge_date' => 'nullable|date|after_or_equal:admitted_date',
      'total_bill' => 'nullable|numeric|min:0',
      'notes' => 'nullable|string|max:500',
    ];
  }
}
