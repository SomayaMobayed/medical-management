<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SideEffect_Medicine extends Model
{
    protected $guarded = [];

    public function sideEffect()
    {
      return $this->belongsTo(SideEffect::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}