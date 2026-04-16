<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $table = 'properties';

    protected $fillable = [
        'title',
        'slug',
        'arabic_title',
        'short_description',
        'arabic_short_description',
        'description',
        'arabic_description',
        'country_id',
        'city_id',
        'area_id',
        'property_location',
        'pinned_map',
        'bedrooms',
        'bathrooms',
        'floors',
        'area',
        'price',
        'currency',
        'agent_id',
        'agency_id',
        'is_featured',
        'category_id',
        'sub_category_id',
        'type',
        'status',
        'reason_of_disapproval',
        //somali
        'somali_title',
        'somali_short_description',
        'somali_description',
        //seo
        'seo_title',
        'meta_description',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id', 'id');
    }
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'agent_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    // public function sub_category()
    // {
    //     return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
    // }

    public function images()
    {
        return $this->hasMany(PropertyImage::class, 'property_id', 'id');
    }

    public function enquiries()
    {
        return $this->hasMany(Enquiries::class, 'property_id', 'id');
    }

    public function property_area()
    {
        return $this->belongsTo(Area::class, 'area_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }
    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'amenity_property');
    }

}
