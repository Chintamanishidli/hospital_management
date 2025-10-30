<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Prescription extends Model
{
    protected $fillable = ['admission_id', 'doctor_id', 'notes'];
    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }
    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}

class PrescriptionItem extends Model
{
    protected $fillable = ['prescription_id', 'medicine_name', 'dose', 'instruction', 'morning', 'afternoon', 'night', 'duration_days'];
    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }
}
