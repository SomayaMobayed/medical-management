<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $guarded = [];



    public function patientDisease()
    {
        return $this->belongsTo(PatientDisease::class , 'patient_diseases_id');
    }

    public function medicines()
    {
        return $this->belongsToMany(Medicine::class , 'prescription_medicines')
        ->withPivot('duration_days');
    }
}