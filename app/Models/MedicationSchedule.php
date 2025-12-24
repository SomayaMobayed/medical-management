<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationSchedule extends Model
{
    protected $guarded = [];

    public function prescriptionMedicine()
    {
        return $this->belongsTo(prescriptionMedicine::class , 'prescription_medicines_id');
    }
}