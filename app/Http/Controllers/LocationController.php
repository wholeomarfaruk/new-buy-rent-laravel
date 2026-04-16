<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\City;
use App\Models\Area;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use App\Enums\LocationStatus;
class LocationController extends Controller
{
    //Country Controller Start

    //Country Controller END



    //Cities Controller Start


    public function getCitiesByCountry(Request $request)
    {
        $country = Country::where('name', $request->country)->first();

        $cities = $country?->cities?->all();
        return response()->json($cities);
    }
    //Cities Controller END

    //Areas Controller Start


    public function getAreasByCity(Request $request)
    {
        $city = City::where('name', $request->city)->first();

        $areas = $city?->areas?->all();
        return response()->json($areas);
    }
    //Areas Controller END

}
