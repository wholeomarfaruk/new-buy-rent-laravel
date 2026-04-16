<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiries extends Model
{
    //
    protected $appends = ['except']; // Add a custom attribute

    public function getExceptAttribute()
    {
        $words = explode(' ', $this->message);
        if (count($words) > 5) {
            return implode(' ', array_slice($words, 0, 5)) . '...';
        }
        return $this->message;
    }
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'status',
        'agent_id',
        'agency_id',
    ];

    public function agency()
    {

        return $this->belongsTo(Agency::class, 'agency_id', 'id');

    }

    public function agent()
    {

        return $this->belongsTo(Agent::class, 'agent_id', 'id');

    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }

}
