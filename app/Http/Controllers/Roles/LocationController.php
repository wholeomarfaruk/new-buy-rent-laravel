<?php

namespace App\Http\Controllers\Roles;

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
    public function countries()
    {
        $countries = Country::orderBy('id', 'desc')->get();

        return view('dashboard.location.countries', compact('countries'));
    }
    public function addCountry()
    {
        return view('dashboard.location.addCountry');
    }
    public function storeCountry(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
            // Add other fields and validation rules as needed
        ]);

        // Create a new location (country, city, or area)
        // Adjust the model name and fields based on your requirements
        $country = new Country();
        $country->name = $validatedData['name'];
        $country->slug = Str::slug($validatedData['name']);
        $country->status = $validatedData['status'];
        $country->save();

        // Redirect or return a response
        return redirect()->route('dashboard.countries')->with('success', 'Country added successfully.');
    }
    public function editCountry($id)
    {
        $country = Country::findOrFail($id);
        return view('dashboard.location.editCountry', compact('country'));
    }
    public function updateCountry(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
            // Add other fields and validation rules as needed
        ]);

        // Find the country by ID
        $country = Country::findOrFail($id);

        // Update the country
        $country->name = $validatedData['name'];
        $country->slug = Str::slug($validatedData['name']);
        $country->status = $validatedData['status'];
        $country->save();


        // Redirect or return a response
        return redirect()->route('dashboard.countries')->with('success', 'Country updated successfully.');
    }

    public function destroyCountry($id)
    {
        // Find the country by ID
        $country = Country::findOrFail($id);

        // Delete related cities and areas
        // $country->cities()->delete();
        // $country->areas()->delete();

        // Delete the country
        $country->delete();

        // Redirect or return a response
        return  response()->json(['success' => 'Country deleted successfully.']);
    }
    public function bulkDeleteCountry(Request $request)
    {
        $ids = $request->ids;

        Country::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Country deleted successfully']);
    }
    public function fetchCountriesDataTable(Request $request)
    {

        if ($request->ajax()) {
            $countries = Country::orderBy('id', 'desc')->get();
            $counter = 1;

            foreach ($countries as $country) {
            $country->counter = $counter++;
            }
            return DataTables::of($countries)
            ->addColumn('check', function ($country) {
                return '<input  type="checkbox" name="ids[]" value="' . $country->id . '" class="checkbox row-checkbox">';
            })

            ->addColumn('id', function ($country) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . $country->id ?? '-' . '</span>';
            })
            ->addColumn('name', function ($country) {
                return '<span class="pt-10 text-xs font-bold text-primary">' . $country->name ?? '-' . '</span>';
            })

            ->addColumn('status', function ($country) {
                if($country->status == LocationStatus::ACTIVE->value) {
                    return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                } else if ($country->status == LocationStatus::DISABLED->value) {
                    return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disapproved</span>';
                }
            })

            ->addColumn('action', function ($country) {
                return '
                <div class="flex justify-end gap-2">
                    <a href="' . route('dashboard.country.edit', $country->id) . '" class="text-white">
                    <i class="bx bxs-pencil  text-lg bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                    <a  class="text-white" onclick="deleteItem(' . $country->id . ')">
                    <i class="bx bx-trash-alt text-lg bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                </div>';
            })
            ->addIndexColumn()
            ->rawColumns(['check', 'id', 'name', 'status', 'action'])
            ->make(true);
        }

    }

    //Country Controller END


    //Cities Controller Start
    public function cities()
    {

        return view('dashboard.location.cities');
    }

    public function addCity()
    {
        $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();
        return view('dashboard.location.addCity', compact('countries'));
    }
    public function storeCity(Request $request)
    {

        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
            'country_id' => 'required',
            // Add other fields and validation rules as needed
        ]);

        // Create a new city
        $city = new City();
        $city->name = $validatedData['name'];
        $city->slug = Str::slug($validatedData['name']);
        $city->status = $validatedData['status'];
        $city->country_id = $validatedData['country_id'];
        $city->save();


        // Redirect or return a response
        return redirect()->route('dashboard.cities');
    }
    public function editCity($id)
    {
        $city = City::findOrFail($id);
        $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();
        return view('dashboard.location.editCity', compact('city', 'countries'));
    }
    public function updateCity(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
            'country_id' => 'required',
            // Add other fields and validation rules as needed
        ]);

        // Find the country by ID
        $city = City::findOrFail($id);

        // Update the country
        $city->name = $validatedData['name'];
        $city->slug = Str::slug($validatedData['name']);
        $city->status = $validatedData['status'];
        $city->country_id = $validatedData['country_id'];
        $city->save();


        // Redirect or return a response
        return redirect()->route('dashboard.cities')->with('success', 'City updated successfully.');
    }
    public function destroyCity($id)
    {
        // Find the city by ID
        $city = City::findOrFail($id);

        // Delete the city
        $city->delete();

        // Redirect or return a response
        return  response()->json(['success' => 'City deleted successfully.']);
    }
    public function bulkDeleteCity(Request $request)
    {
        $ids = $request->ids;

        City::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Cities deleted successfully']);
    }
    public function fetchCitiesDataTable(Request $request)
    {

        if ($request->ajax()) {
            $cities = City::orderBy('id', 'desc')->get();
            $counter = 1;

            foreach ($cities as $city) {
            $city->counter = $counter++;
            }
            return DataTables::of($cities)
            ->addColumn('check', function ($city) {
                return '<input  type="checkbox" name="ids[]" value="' . $city->id . '" class="checkbox row-checkbox">';
            })

            ->addColumn('id', function ($city) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . $city->id . '</span>';
            })
            ->addColumn('country', function ($city) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . $city->country->name . '</span>';
            })
            ->addColumn('name', function ($city) {
                return '<span class="pt-10 text-xs font-bold text-primary">' . $city->name ?? '-' . '</span>';
            })

            ->addColumn('status', function ($city) {
                if($city->status == LocationStatus::ACTIVE->value) {
                    return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                } else if ($city->status == LocationStatus::DISABLED->value) {
                    return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disapproved</span>';
                }
            })

            ->addColumn('action', function ($city) {
                return '
                <div class="flex justify-end  gap-2">
                    <a href="' . route('dashboard.city.edit', $city->id) . '" class="text-white">
                    <i class="bx bxs-pencil  text-lg bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                    <a  class="text-white" onclick="deleteItem(' . $city->id . ')">
                    <i class="bx bx-trash-alt text-lg bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                </div>';
            })
            ->addIndexColumn()
            ->rawColumns(['check', 'id', 'country', 'name', 'status', 'action'])
            ->make(true);
        }

    }
    public function getCitiesByCountry(Request $request)
    {
        $cities = City::where('country_id', $request->country_id)->get();
        return response()->json($cities);
    }
    //Cities Controller END

    //Areas Controller Start
    public function areas()
    {
        return view('dashboard.location.areas');
    }
    public function addArea()
    {
        $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();
        return view('dashboard.location.addArea', compact('countries'));
    }
    public function storeArea(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required',
            'city_id' => 'required',
            'status' => 'required',
            // Add other fields and validation rules as needed
        ]);

        // Check if the slug already exists
        if (Area::where('slug', Str::slug($validatedData['name']))->exists()) {

            return redirect()->back()->with('error', 'Area name already exists.');
        }

        // Create a new area
        $area = new Area();
        $area->name = $validatedData['name'];
        $area->slug = Str::slug($validatedData['name']);
        $area->status = $validatedData['status'];
        $area->country_id = $validatedData['country_id'];
        $area->city_id = $validatedData['city_id'];
        $area->save();


        // Redirect or return a response
        return redirect()->route('dashboard.areas');
    }
    public function editArea($id)
    {
        $area = Area::findOrFail($id);
        $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();

        $cities = City::where('country_id', $area->city->country_id)->where('status', LocationStatus::ACTIVE->value)->get();


        return view('dashboard.location.editArea', compact('area', 'countries', 'cities'));
    }
    public function updateArea(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
            'country_id' => 'required',
            'city_id' => 'required',
            // Add other fields and validation rules as needed
        ]);

        // Find the area by ID
        $area = Area::findOrFail($id);

        // Update the area
        $area->name = $validatedData['name'];
        $area->slug = Str::slug($validatedData['name']);
        $area->status = $validatedData['status'];
        $area->country_id = $validatedData['country_id'];
        $area->city_id = $validatedData['city_id'];
        $area->save();


        // Redirect or return a response
        return redirect()->route('dashboard.areas')->with('success', 'Area updated successfully.');
    }

    public function destroyArea($id)
    {
        // Find the area by ID
        $area = Area::findOrFail($id);

        // Delete the area
        $area->delete();

        // Redirect or return a response
        return response()->json(['success' => 'Area deleted successfully.']);
    }
    public function fetchAreasDataTable(Request $request)
    {

        if ($request->ajax()) {
            $areas = Area::orderBy('id', 'desc')->get();
            $counter = 1;

            foreach ($areas as $area) {
            $area->counter = $counter++;
            }
            return DataTables::of($areas)
            ->addColumn('check', function ($area) {
                return '<input  type="checkbox" name="ids[]" value="' . $area->id . '" class="checkbox row-checkbox">';
            })

            ->addColumn('id', function ($area) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . $area->id . '</span>';
            })
            ->addColumn('country', function ($area) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . $area->country->name . '</span>';
            })
            ->addColumn('city', function ($area) {
                return '<span class="pt-10 text-xs font-bold text-secondary">' . $area->city->name . '</span>';
            })
            ->addColumn('name', function ($area) {
                return '<span class="pt-10 text-xs font-bold text-primary">' . $area->name ?? '-' . '</span>';
            })

            ->addColumn('status', function ($area) {
                if($area->status == LocationStatus::ACTIVE->value) {
                    return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                } else if ($area->status == LocationStatus::DISABLED->value) {
                    return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disapproved</span>';
                }
            })

            ->addColumn('action', function ($area) {
                return '
                <div class="flex justify-end gap-2">
                    <a href="' . route('dashboard.area.edit', $area->id) . '" class="text-white">
                    <i class="bx bxs-pencil  text-lg bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                    <a  class="text-white" onclick="deleteItem(' . $area->id . ')">
                    <i class="bx bx-trash-alt text-lg bg-primary hover:bg-primaryHover p-2 rounded-lg"></i>
                    </a>
                </div>';
            })
            ->addIndexColumn()
            ->rawColumns(['check', 'id', 'country','city', 'name', 'status', 'action'])
            ->make(true);
        }

    }
    public function bulkDeleteArea(Request $request)
    {
        $ids = $request->ids;

        Area::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Areas deleted successfully']);
    }
    public function getAreasByCity(Request $request)
    {
        $areas = Area::where('city_id', $request->city_id)->get();
        return response()->json($areas);
    }
    //Areas Controller END

}

