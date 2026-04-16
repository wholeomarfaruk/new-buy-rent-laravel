<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\City;
use App\Models\Area;

class LocationController extends Controller
{
    public function getCitiesByCountry(Request $request)
    {
        $cities = City::where('country_id', $request->country_id)->get();
        return response()->json($cities);
    }
    public function getAreasByCity(Request $request)
    {
        $areas = Area::where('city_id', $request->city_id)->get();
        return response()->json($areas);
    }

}
