<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $table = 'plans';

    protected $fillable = [
        'name',
        'type', // short, medium, large
        'price',
        'duration',
        'allowed_listings',
        'allowed_featured_listings',
        'status',
        'allowed_agents',
    ];

    public function agencies()
    {
        return $this->hasMany(Agency::class, 'plan_id', 'id');
    }
}
