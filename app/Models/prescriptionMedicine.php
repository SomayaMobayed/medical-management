<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class prescriptionMedicine extends Model
{
    protected $table = 'prescription_medicines';
    protected $guarded = [];

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
    public function medicationSchedule()
    {
        return $this->hasMany(MedicationSchedule::class , 'prescription_medicines_id');
    }
}