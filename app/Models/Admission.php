<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Department;


class Admission extends Model
{
    protected $fillable = ['patient_id', 'department_id', 'doctor_id', 'admitted_date', 'discharge_date', 'total_bill', 'notes'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
