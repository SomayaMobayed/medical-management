<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $guarded = [];

    public function prescriptions()
    {
    return $this->belongsToMany(Prescription::class , 'prescription_medicines')
    ->withPivot('duration_days');
    }


    public function sideEffects()
    {
        return $this->belongsToMany(SideEffect::class , 'medicine_side_effect');
    }
}