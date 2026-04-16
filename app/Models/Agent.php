<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $table = 'agents';

    protected $fillable = [
        'user_id',
        'name',
        'phone_number',
        'email',
        'country',
        'state',
        'city',
        'address',
        'bio',
        'so_name',
        'ar_name',
        'ar_country',
        'so_country',
        'ar_state',
        'so_state',
        'ar_city',
        'so_city',
        'photo',
        'status',
        'top_agent',
        'agency_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'agent_id', 'id');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id', 'id');
    }
    public function enquiries()
    {
        return $this->hasMany(Enquiries::class, 'agent_id', 'id');
    }

}
