<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestPlan extends Model
{
    public $fillable = [
         'status',

    ];
    public function agency(){
        return $this->belongsTo(Agency::class);
    }
}
