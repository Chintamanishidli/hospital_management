<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DoctorRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true; // allow all for demo
  }

  public function rules(): array
  {
    return [
      'name' => 'required|string|max:100',
      'specialist' => 'nullable|string|max:100',
      'department_id' => 'nullable|exists:departments,id',
      'salary' => 'nullable|numeric|min:0',
      'duty_hour' => 'nullable|numeric|min:0|max:24',
      'timing' => 'nullable|string|max:50',
    ];
  }
}
