<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'name',
        'code',
        'flag',
        'is_active',
        'is_default'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean'
    ];

    public function translations()
    {
        return $this->hasMany(Translation::class);
    }

    public static function getDefault()
    {
        return self::where('is_default', true)->first() ?? self::where('code', 'en')->first();
    }

    public static function getActive()
    {
        return self::where('is_active', true)->get();
    }
}