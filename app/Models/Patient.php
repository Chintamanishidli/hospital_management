<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Patient extends Model
{
    protected $fillable = ['name', 'gender', 'dob', 'phone', 'address'];

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }
}
