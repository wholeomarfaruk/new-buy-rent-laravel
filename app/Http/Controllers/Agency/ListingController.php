<?php

namespace App\Http\Controllers\Agency;

use App\Enums\LocationStatus;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Http\Middleware\Agent;
use App\Models\Amenity;
use App\Models\AmenityCategory;
use App\Models\Area;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use App\Models\Country;
use App\Models\City;

class ListingController extends Controller
{
    public function index()
    {
        $listings = Auth::user()->agency->properties;

        return view('agency.listings.list', compact('listings'));
    }
    public function notAssignedListings()
    {
        $listings = Auth::user()->agency->properties()->whereNull('agent_id')->get();

        return view('agency.listings.not-assigned-list', compact('listings'));
    }

    public function activeListings()
    {
        $listings = Auth::user()->agency->properties->where('agent_id', null);

        return view('agency.listings.active-list', compact('listings'));
    }

    public function getSubcategories($category_id)
    {
        
        $subcategories = \App\Models\SubCategory::where('category_id', $category_id)->get();

        return response()->json($subcategories);
    }

    public function fetch(Request $request, $filter)
    {
        $agency = Auth::user()?->agency;
        if ($request->ajax() && isset($filter)) {
            if ($filter == 'all') {
                $properties = $agency->properties;
            } else if ($filter == 'for_sale') {
                $properties = $agency->properties->where('type', 'Sell');
            } else if ($filter == 'for_rent') {
                $properties = $agency->properties->where('type', 'Rent');
            } else if ($filter == 'featured') {
                $properties = $agency->properties->where('is_featured', 1);
            } else if ($filter == 'status_active') {
                $properties = $agency->properties->where('status', PropertyStatus::APPROVED->value);
            } else if ($filter == 'status_disabled') {
                $properties = $agency->properties->where('status', PropertyStatus::DISABLED->value);
            } else if ($filter == 'status_pending') {
                $properties = $agency->properties->where('status', PropertyStatus::PENDING->value);
            } else {
                $properties = $agency->properties->orderBy('created_at', 'desc');
            }

            $counter = 1;

            foreach ($properties as $property) {
                $property->counter = $counter++;
            }
            return DataTables::of($properties)
                ->addColumn('check', function ($property) {
                    return '<input type="checkbox" name="ids[]" value="' . $property->id . '" class="checkbox row-checkbox">';
                })
                ->addColumn('counter', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $property->counter ?? '-' . '</span>';
                })
                ->addColumn('image', function ($property) {
                    return '<img src="' . asset($property->images->first()?->path) . '" alt="Property Image" class="w-16 h-10 object-cover rounded-lg">';
                })
                ->addColumn('name', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $property->title ?? '-' . '</span>';
                })
                ->addColumn('agency', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->agency->agency_name ?? '-' . '</span>';
                })
                ->addColumn('promotion', function ($property) {
                    return $property->is_featured ? 'Featured' : 'Normal';
                })
                ->addColumn('date', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($property->created_at, 'd-m-Y') ?? '-' . '</span>';
                })
                ->addColumn('type', function ($property) {
                    if ($property->type == 'Rent') {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">For Rent</span>';
                    } else if ($property->type == 'Sell') {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">For Sale</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('category', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->category->name ?? '-' . '</span>';
                })
                ->addColumn('status', function ($property) {
                    if ($property->status == PropertyStatus::APPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                    } else if ($property->status == PropertyStatus::DISAPPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 text-center font-normal bg-red-100 rounded-2xl"><i class="fa fa-info-circle text-blue-500 cursor-pointer" onclick="disapproved_resion(`' . $property->reason_of_disapproval . '`)"></i>
Disapproved</span>';
                    } else if ($property->status == PropertyStatus::PENDING->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    } else if ($property->status == PropertyStatus::DISABLED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Disabled</span>';
                    } else if ($property->status == PropertyStatus::COMPLETED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Completed</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('action', function ($property) {
                    $confirmMessage = $property->status == PropertyStatus::COMPLETED->value 
                        ? 'Are you sure you want to approve this listing request?' 
                        : 'Are you sure you want to complete this listing request?';
                    
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('agency.listing.edit', ['id' => $property->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-pencil "></i>
                            </a>
                            <form action="' . route('agency.listing.destroy', ['id' => $property->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this listing request?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
                                </button>
                            </form>
                            <form action="' . route('agency.listing.complete', ['id' => $property->id]) . '" method="POST" onsubmit="return confirm(\'' . $confirmMessage . '\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-like"></i>
                                </button>
                            </form>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'image', 'name', 'agency', 'date', 'type', 'category', 'status', 'action'])
                ->make(true);
        }
    }
    public function fetchNotAssignedListings(Request $request, $filter)
    {
        $agency = Auth::user()?->agency;
        if ($request->ajax() && isset($filter)) {
            if ($filter == 'all') {
                $properties = $agency->properties()->whereNull('agent_id')->get();
            } else if ($filter == 'for_sale') {
                $properties = $agency->properties->where('type', 'Sell')->whereNull('agent_id')->get();
            } else if ($filter == 'for_rent') {
                $properties = $agency->properties->where('type', 'Rent')->whereNull('agent_id')->get();
            } else if ($filter == 'featured') {
                $properties = $agency->properties->where('is_featured', 1)->whereNull('agent_id')->get();
            } else {
                $properties = $agency->properties()->whereNull('agent_id')->get();
            }
            $counter = 1;

            foreach ($properties as $property) {
                $property->counter = $counter++;
            }
            return DataTables::of($properties)
                ->addColumn('check', function ($property) {
                    return '<input type="checkbox" name="ids[]" value="' . $property->id . '" class="checkbox">';
                })
                ->addColumn('counter', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $property->counter ?? '-' . '</span>';
                })
                ->addColumn('image', function ($property) {
                    return '<img src="' . asset($property->images->first()?->path) . '" alt="Property Image" class="w-16 h-10 object-cover rounded-lg">';
                })
                ->addColumn('name', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $property->title ?? '-' . '</span>';
                })
                ->addColumn('agency', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->agency->agency_name ?? '-' . '</span>';
                })
                ->addColumn('promotion', function ($property) {
                    return $property->is_featured ? 'Featured' : 'Normal';
                })
                ->addColumn('date', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($property->created_at, 'd-m-Y') ?? '-' . '</span>';
                })
                ->addColumn('type', function ($property) {
                    if ($property->type == 'Rent') {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">For Rent</span>';
                    } else if ($property->type == 'Sell') {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">For Sale</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('category', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->category->name ?? '-' . '</span>';
                })
                ->addColumn('status', function ($property) {
                    if ($property->status == PropertyStatus::APPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                    } else if ($property->status == PropertyStatus::DISAPPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disapproved</span>';
                    } else if ($property->status == PropertyStatus::PENDING->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    } else if ($property->status == PropertyStatus::DISABLED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Disabled</span>';
                    } else if ($property->status == PropertyStatus::COMPLETED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-primary font-normal bg-blue-500 rounded-2xl">Completed</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('action', function ($property) {
                    $confirmMessage = $property->status == PropertyStatus::COMPLETED->value 
                        ? 'Are you sure you want to approve this listing request?' 
                        : 'Are you sure you want to complete this listing request?';
                    
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('agency.listing.edit', ['id' => $property->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-pencil "></i>
                            </a>
                            <form action="' . route('agency.listing.destroy', ['id' => $property->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this listing request?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
                                </button>
                            </form>
                            <form action="' . route('agency.listing.complete', ['id' => $property->id]) . '" method="POST" onsubmit="return confirm(\'' . $confirmMessage . '\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-like"></i>
                                </button>
                            </form>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'image', 'name', 'agency', 'date', 'type', 'category', 'status', 'action'])
                ->make(true);
        }
    }
    public function fetchActiveListings(Request $request, $filter)
    {
        $agency = Auth::user()?->agency;
        if ($request->ajax() && isset($filter)) {
            if ($filter == 'all') {
                $properties = $agency->properties->where('status', 'approved');
            } else if ($filter == 'for_sale') {
                $properties = $agency->properties->where('type', 'Sell');
            } else if ($filter == 'for_rent') {
                $properties = $agency->properties->where('type', 'Rent');
            } else if ($filter == 'featured') {
                $properties = $agency->properties->where('is_featured', 1);
            } else {
                $properties = $agency->properties;
            }

            $counter = 1;

            foreach ($properties as $property) {
                $property->counter = $counter++;
            }
            return DataTables::of($properties)
                ->addColumn('check', function ($property) {
                    return '<input type="checkbox" name="ids[]" value="' . $property->id . '" class="checkbox">';
                })
                ->addColumn('counter', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $property->counter ?? '-' . '</span>';
                })
                ->addColumn('image', function ($property) {
                    return '<img src="' . asset($property->images->first()?->path) . '" alt="Property Image" class="w-16 h-10 object-cover rounded-lg">';
                })
                ->addColumn('name', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $property->title ?? '-' . '</span>';
                })
                ->addColumn('agency', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->agency->agency_name ?? '-' . '</span>';
                })
                ->addColumn('promotion', function ($property) {
                    return $property->is_featured ? 'Featured' : 'Normal';
                })
                ->addColumn('date', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . date_format($property->created_at, 'd-m-Y') ?? '-' . '</span>';
                })
                ->addColumn('type', function ($property) {
                    if ($property->type == 'Rent') {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">For Rent</span>';
                    } else if ($property->type == 'Sell') {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">For Sale</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('category', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->category->name ?? '-' . '</span>';
                })
                ->addColumn('status', function ($property) {
                    if ($property->status == PropertyStatus::APPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                    } else if ($property->status == PropertyStatus::DISAPPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disapproved</span>';
                    } else if ($property->status == PropertyStatus::PENDING->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    } else if ($property->status == PropertyStatus::DISABLED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Disabled</span>';
                    } else if ($property->status == PropertyStatus::COMPLETED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-primary font-normal bg-blue-500 rounded-2xl">Completed</span>';
                    } else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('action', function ($property) {
                    $confirmMessage = $property->status == PropertyStatus::COMPLETED->value 
                        ? 'Are you sure you want to approve this listing request?' 
                        : 'Are you sure you want to complete this listing request?';
                    
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('agency.listing.edit', ['id' => $property->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-pencil "></i>
                            </a>
                            <form action="' . route('agency.listing.destroy', ['id' => $property->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this listing request?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
                                </button>
                            </form>
                            <form action="' . route('agency.listing.complete', ['id' => $property->id]) . '" method="POST" onsubmit="return confirm(\'' . $confirmMessage . '\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-like"></i>
                                </button>
                            </form>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['check', 'counter', 'image', 'name', 'agency', 'date', 'type', 'category', 'status', 'action'])
                ->make(true);
        }
    }

    public function create()
    {
        $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();
        if (Auth::user()->agency->plan_expired_at < now()) {
            return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
        }
        $properties_count = Auth::user()->agency->properties->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
        $allowed_listings = Auth::user()->agency->plan->allowed_listings;
        $amenity_categories = AmenityCategory::all();

        if ($properties_count < $allowed_listings) {
            $categories = Category::where('status', 1)->get();
            $agents = Auth::user()->agency->agents()->where('status', 1)->get();

            $total_featured_listings = Auth::user()->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
            $allowed_featured_listings = Auth::user()->agency->plan->allowed_featured_listings;

            $allow_add_featured_property = $total_featured_listings < $allowed_featured_listings ? true : false;
            return view('agency.listings.create', compact('categories', 'agents', 'allow_add_featured_property', 'countries', 'amenity_categories'));
        } else {
            return redirect()->route('agency.revise.plan')->with('error', 'You have reached the maximum number of allowed listings. Request plan revision to add more listings.');
        }
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'title' => 'required|string',
            'arabic_title' => 'required|string',
            'short_description' => 'required|string',
            'arabic_short_description' => 'required|string',
            'description' => 'required|string',
            'arabic_description' => 'required|string',
            'country_id' => 'required',
            'city_id' => 'required',
            'area_id' => 'required',
            'property_location' => 'required|string',
            'pinned_map' => 'required|string',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'floors' => 'required|integer',
            'area' => 'required|integer',
            'price' => 'required|numeric',
            // 'currency' => 'required|string',
            'agent' => 'nullable|exists:agents,id',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required',
            'type' => 'required|string|in:Rent,Sell',
            'images' => 'required|array|min:3|max:10',
            'images.*' => 'required|string',
            'is_featured' => 'required',

            //somali
            'somali_title' => 'required|string',
            'somali_short_description' => 'required|string',
            'somali_description' => 'required|string',

        ]);


        try {

            DB::beginTransaction();

            if ($request->is_featured == '1') {
                $total_featured_listings = Auth::user()->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
                $allowed_featured_listings = Auth::user()->agency->plan->allowed_featured_listings;
                if ($total_featured_listings >= $allowed_featured_listings) {
                    DB::rollBack();
                    return redirect()->route('agency.revise.plan')->with('error', 'You have reached the maximum number of allowed featured listings. Request plan revision to add more featured listings.');
                }
            }

            $slug = Str::slug($request->title);
            if (Property::where('slug', $slug)->exists()) {
                $slug .= '-' . rand(10000, 99999);
            }
            // return response()->json($request->country_id);
            $property = Property::create([
                'title' => $request->title,
                'slug' => $slug,
                'arabic_title' => $request->arabic_title,
                'short_description' => $request->short_description,
                'arabic_short_description' => $request->arabic_short_description,
                'description' => $request->description,
                'arabic_description' => $request->arabic_description,
                'country_id' => $request->country_id,
                'area_id' => $request->area_id,
                'city_id' => $request->city_id,
                'property_location' => $request->property_location,
                'pinned_map' => $request->pinned_map,
                'bedrooms' => $request->bedrooms,
                'bathrooms' => $request->bathrooms,
                'floors' => $request->floors,
                'area' => $request->area,
                'price' => $request->price,
                'currency' => $request->currency,
                'agent_id' => $request->agent ?: null,
                'category_id' => $request->category_id,
                'sub_category_id' => $request->sub_category_id,
                'agency_id' => Auth::user()->agency->id,
                'type' => $request->type,
                'is_featured' => $request->is_featured,

                //somali
                'somali_title' => $request->somali_title,
                'somali_short_description' => $request->somali_short_description,
                'somali_description' => $request->somali_description,
            ]);

            //amenities
            if ($request->has('amenities')) {
                $property->amenities()->sync($request->amenities);
            }

            foreach ($request->images as $image) {
                $property->images()->create([
                    'name' => $image,
                    'size' => 0,
                    'path' => 'uploads/properties/images/' . date('Y') . '/' . date('m') . '/' . $image,
                ]);
            }

            DB::commit();

            return redirect()->route('agency.listings')->with('success', 'Property added successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withInput()->with('error', 'An error occurred while processing your request. Please try again later. ' . $e->getMessage());
        }
    }

    public function storeImage(Request $request)
    {
        $path = public_path('uploads/properties/images/' . date('Y') . '/' . date('m'));

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $file = $request->file('file');

        $name = uniqid() . '_' . trim($file->getClientOriginalName());

        $file->move($path, $name);

        return response()->json([
            'name' => $name,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    public function edit($id)
    {
        try {
            if (Auth::user()->agency->plan_expired_at < now()) {
                return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
            }
            $property = Property::findOrFail($id);
            $categories = Category::where('status', 1)->get();
            $subcategories = SubCategory::where('category_id', $property->category_id)->get();
            $agents = Auth::user()->agency->agents()->where('status', 1)->get();
            $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();
            $cities = City::where('country_id', $property->country_id)->where('status', LocationStatus::ACTIVE->value)->get();
            $property_areas = Area::where('city_id', $property->city_id)->where('status', LocationStatus::ACTIVE->value)->get();
            $amenity_categories = AmenityCategory::all();

            if ($property->is_featured == 1) {
                $allow_add_featured_property = true;
                return view('agency.listings.edit', compact('categories', 'subcategories','agents', 'property', 'allow_add_featured_property', 'countries', 'cities', 'property_areas', 'amenity_categories'));
            } else {
                $total_featured_listings = Auth::user()->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
                $allowed_featured_listings = Auth::user()->agency->plan->allowed_featured_listings;

                $allow_add_featured_property = $total_featured_listings < $allowed_featured_listings ? true : false;
                return view('agency.listings.edit', compact('categories', 'subcategories','agents', 'property', 'allow_add_featured_property', 'countries', 'cities', 'property_areas', 'amenity_categories'));
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while processing your request. Please try again later.' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required|string',
            'arabic_title' => 'required|string',
            'short_description' => 'required|string',
            'arabic_short_description' => 'required|string',
            'description' => 'required|string',
            'arabic_description' => 'required|string',
            'country_id' => 'required',
            'city_id' => 'required',
            'area_id' => 'required',
            'property_location' => 'required|string',
            'pinned_map' => 'required|string',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'floors' => 'required|integer',
            'area' => 'required|integer',
            'price' => 'required|numeric',
            // 'currency' => 'required|string',
            'agent' => 'nullable|exists:agents,id',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required',
            'type' => 'required|string|in:Rent,Sell',
            'images' => 'required|array|min:3|max:10',
            'images.*' => 'required|string',
            'is_featured' => 'required',

            //somali
            'somali_title' => 'required|string',
            'somali_short_description' => 'required|string',
            'somali_description' => 'required|string',

        ]);


        try {

            DB::beginTransaction();
            $property = Property::findOrFail($id);

            if (!$property->is_featured == 1) {
                $total_featured_listings = Auth::user()->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
                $allowed_featured_listings = Auth::user()->agency->plan->allowed_featured_listings;

                $allow_add_featured_property = $total_featured_listings < $allowed_featured_listings ? true : false;

                if ($request->is_featured == '1' && !$allow_add_featured_property) {
                    DB::rollBack();
                    return redirect()->route('agency.revise.plan')->with('error', 'You have reached the maximum number of allowed featured listings. Request plan revision to add more featured listings.');
                }
            }
            if ($request->agent != null && !empty($request->agent) && $request->agent != $property->agent_id) {
                $property->update(['status' => PropertyStatus::PENDING->value]);
            }
            $slug = Str::slug($request->title);
            $existingProperty = Property::where('slug', $slug)->first();
            if ($existingProperty && $existingProperty->id != $id) {
                $slug .= '-' . rand(10000, 99999);
            }
            $property->update([
                'title' => $request->title,
                'slug' => $slug,
                'arabic_title' => $request->arabic_title,
                'short_description' => $request->short_description,
                'arabic_short_description' => $request->arabic_short_description,
                'description' => $request->description,
                'arabic_description' => $request->arabic_description,
                'country_id' => $request->country_id,
                'area_id' => $request->area_id,
                'city_id' => $request->city_id,
                'property_location' => $request->property_location,
                'pinned_map' => $request->pinned_map,
                'bedrooms' => $request->bedrooms,
                'bathrooms' => $request->bathrooms,
                'floors' => $request->floors,
                'area' => $request->area,
                'price' => $request->price,
                'currency' => $request->currency,
                'agent_id' => $request->agent ?: null,
                'agency_id' => Auth::user()->agency->id,
                'category_id' => $request->category_id,
                'sub_category_id' => $request->sub_category_id,
                'type' => $request->type,
                'is_featured' => $request->is_featured,
                'status' => PropertyStatus::PENDING->value,
                //somali
                'somali_title' => $request->somali_title,
                'somali_short_description' => $request->somali_short_description,
                'somali_description' => $request->somali_description,
            ]);

            //amenities
            if ($request->has('amenities')) {
                $property->amenities()->sync($request->amenities);
            }

            // Delete old images which are not in the new images list
            foreach ($property->images as $image) {
                if (!in_array($image->name, $request->images)) {
                    if (file_exists(public_path($image->path))) {
                        unlink(public_path($image->path));
                    }
                    $image->delete();
                }
            }

            // Insert new images
            foreach ($request->images as $image) {
                if (!in_array($image, $property->images->pluck('name')->toArray())) {
                    PropertyImage::create([
                        'name' => $image,
                        'size' => 0,
                        'path' => 'uploads/properties/images/' . date('Y') . '/' . date('m') . '/' . $image,
                        'property_id' => $property->id
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('agency.listings')->with('success', 'Property edit successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while processing your request. Please try again later.' . $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {


        if (Auth::user()->agency->plan_expired_at < now()) {
            return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
        }
        $ids = $request->ids;
        Property::whereIn('id', $ids)->delete();
        return response()->json(['success' => 'Property deleted successfully.']);
    }

    public function complete($id)
    {
        if (Auth::user()->agency->plan_expired_at < now()) {
            return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
        }
        $property = Property::findOrFail($id);
        
        if ($property->status == PropertyStatus::COMPLETED->value) {
            $property->update(['status' => PropertyStatus::APPROVED->value]);
            return redirect()->back()->with('success', 'Property approved successfully.');
        } else {
            $property->update(['status' => PropertyStatus::COMPLETED->value]);
            return redirect()->back()->with('success', 'Property marked as completed successfully.');
        }
    }

    public function singleDelete($id)
    {
        try {
            if (Auth::user()->agency->plan_expired_at < now()) {
                return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
            }
            $property = Property::findOrFail($id);
            $property->delete();
            $property->images()->delete();

            return redirect()->back()->with('success', 'Property deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while processing your request. Please try again later.' . $e->getMessage());
        }
    }
}
