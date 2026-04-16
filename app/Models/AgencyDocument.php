<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyDocument extends Model
{
    protected $table = 'agency_documents';

    protected $fillable = [
        'file_name',
        'file_path',
        'agency_id'
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id', 'id');
    }
}
