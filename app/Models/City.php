<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    public function areas()
    {
        return $this->hasMany(Area::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

}
