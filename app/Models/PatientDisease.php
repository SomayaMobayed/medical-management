<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientDisease extends Model
{
    protected $table = 'patient_diseases';
    protected $guarded = [];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }

    public function Prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}