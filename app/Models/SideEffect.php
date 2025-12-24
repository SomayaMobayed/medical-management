<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SideEffect extends Model
{

    
    // use SoftDeletes;
    protected $guarded = [];


    public function medicines()
    {
        return $this->belongsToMany(Medicine::class , 'medicine_side_effect');
    }
}