<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'arabic_name',
        'status'
    ];

    public function properties()
    {
        return $this->hasMany(Property::class, 'category_id', 'id');
    }

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class);
    }

}
