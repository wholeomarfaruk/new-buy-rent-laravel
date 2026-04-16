<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'short_title',
        'arabic_short_title',
        'somali_short_title',
        'slug',
        'image',
        'short_description',
        'content',
        'arabic_short_description',
        'arabic_content',
        'somali_short_description',
        'somali_content',
        'publisher_name',
        'date',
        'seo_title',
        'meta_description'
    ];
}
