<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatientRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'name' => 'required|string|max:100',
      'gender' => 'nullable|string|max:10',
      'dob' => 'nullable|date',
      'phone' => 'nullable|string|max:15',
      'address' => 'nullable|string|max:255',
    ];
  }
}
