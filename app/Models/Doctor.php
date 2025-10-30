<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = ['name', 'specialist', 'department_id', 'salary', 'duty_hour', 'timing'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
