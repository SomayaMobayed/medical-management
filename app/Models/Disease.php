<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(User::class , 'patient_diseases')->
        withPivot('diagnosis_date');   // هذا الحقل الإضافي في الجدول الوسيط

    }
}