<?php

namespace App\Http\Controllers\Agent;

use App\Enums\LocationStatus;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use App\Models\AmenityCategory;
use App\Models\Area;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class ListingController extends Controller
{
    public function index()
    {
        $listings = Auth::user()->agent->properties;
        return view('agent.listings.list', compact('listings'));
    }

    public function getSubcategories($category_id)
    {
        $subcategories = \App\Models\SubCategory::where('category_id', $category_id)->get();

        return response()->json($subcategories);
    }

    public function fetch(Request $request, $filter)
    {
        if ($request->ajax() && isset($filter)) {
            $agent = Auth::user()->agent;
            if ($filter == 'all') {
                $properties = Property::where('agent_id', $agent->id)->latest()->get();
            } else if ($filter == 'for_sale') {
                $properties = Property::where(['type' => 'Sell', 'agent_id' => $agent->id])->latest()->get();
            } else if ($filter == 'for_rent') {
                $properties = Property::where(['type' => 'Rent', 'agent_id' => $agent->id])->latest()->get();
            } else if ($filter == 'featured') {
                $properties = Property::where(['is_featured' => 1, 'agent_id' => $agent->id])->latest()->get();
            } else {
                $properties = Property::where('agent_id', $agent->id)->latest()->get();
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
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->agent->agency->agency_name ?? '-' . '</span>';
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
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 text-center font-normal bg-red-100 rounded-2xl"><i class="fa fa-info-circle text-blue-500 cursor-pointer" onclick="disapproved_resion(`'.$property->reason_of_disapproval.'`)"></i>
Disapproved</span>';
                    } else if ($property->status == PropertyStatus::PENDING->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    } else if($property->status == PropertyStatus::COMPLETED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Completed</span>';
                    }else {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl"></span>';
                    }
                })
                ->addColumn('action', function ($property) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('agent.listing.edit', ['id' => $property->id]) . '" class="text-2xl bg-primary hover:bg-primaryHover  p-2 rounded-lg">
                                <i class="bx bxs-pencil "></i>
                            </a>
                            <form action="' . route('agent.listing.destroy', ['id' => $property->id]) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this listing request?\')">
                                <input type="hidden" name="_token" value="' . csrf_token() . '">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-2xl bg-primary hover:bg-primaryHover p-2 rounded-lg">
                                    <i class="bx bx-trash-alt"></i>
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
        $agency = Auth::user()->agent->agency;
        $amenity_categories = AmenityCategory::all();
        $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();

        if ($agency->plan_expired_at < now()) {
            return redirect()->route('agent.listings')->with('error', 'Your agency plan has expired.');
        }

        $properties_count = $agency->properties
            ->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])
            ->count();
        $allowed_listings = $agency->plan->allowed_listings;

        if ($properties_count < $allowed_listings) {
            $categories = Category::where('status', 1)->get();

            $total_featured_listings = Auth::user()->agent->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
            $allowed_featured_listings = Auth::user()->agent->agency->plan->allowed_featured_listings;

            $allow_add_featured_property = $total_featured_listings < $allowed_featured_listings ? true : false;

            return view('agent.listings.create', compact('categories', 'allow_add_featured_property', 'amenity_categories','countries'));
        } else {
            return redirect()->route('agent.listings')->with('error', 'Your agency has reached the maximum number of allowed listings. Request a plan revision to add more listings.');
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
            'country_id' => 'required|integer',
            'city_id' => 'required|integer',
            'area_id' => 'required|integer',
            'property_location' => 'required|string',
            'pinned_map' => 'required|string',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'floors' => 'required|integer',
            'area' => 'required|integer',
            'price' => 'required|numeric',
            'currency' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|string|in:Rent,Sell',
            'images' => 'required|array|min:3|max:10',
            'images.*' => 'required',
            'is_featured' => 'required',
            'sub_category_id' => 'required',
            //somali
            'somali_title' => 'required|string',
            'somali_short_description' => 'required|string',
            'somali_description' => 'required|string',

        ]);

        $agent = Auth::user()->agent;
        $agency_id = $agent->agency->id;


        $slug = Str::slug($request->title);
        if (Property::where('slug', $slug)->exists()) {
            $slug .= '-'.rand(10000, 99999);
        }
        if($agency_id==null){

            return redirect()-back()->with('error','Your agency is not found');
        }
        try {

            DB::beginTransaction();

            if ($request->is_featured == '1') {
                $total_featured_listings = Auth::user()->agent->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
                $allowed_featured_listings = Auth::user()->agent->agency->plan->allowed_featured_listings;
                if ($total_featured_listings >= $allowed_featured_listings) {
                    DB::rollBack();
                    return redirect()->route('agent.listings')->with('error', 'Your agency has reached the maximum number of allowed featured listings. Request plan revision to add more featured listings.');
                }
            }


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
                'pinned_map' => $request->pinned_map,
                'property_location' => $request->property_location,
                'bedrooms' => $request->bedrooms,
                'bathrooms' => $request->bathrooms,
                'floors' => $request->floors,
                'area' => $request->area,
                'price' => $request->price,
                'currency' => $request->currency,
                'agent_id' => $agent?->id,
                'status' => PropertyStatus::PENDING->value,
                'agency_id' => $agency_id,
                'category_id' => $request->category_id,
                'sub_category_id' => $request->sub_category_id,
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
            return redirect()->route('agent.listings')->with('success', 'Property added successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while processing your request. Please try again later.' . $e->getMessage());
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
            $agent = Auth::user()->agent;
            $property = Property::where(['id' => $id, 'agent_id' => $agent->id])->first();
            $categories = Category::where('status', 1)->get();
            $subcategories = SubCategory::where('category_id', $property->category_id)->get();
            $amenity_categories = AmenityCategory::all();
            $agency = Auth::user()->agent->agency;
            $countries = Country::where('status', LocationStatus::ACTIVE->value)->get();
            $cities = City::where('country_id', $property->country_id)->where('status', LocationStatus::ACTIVE->value)->get();
            $property_areas = Area::where('city_id', $property->city_id)->where('status', LocationStatus::ACTIVE->value)->get();

            if ($agency->plan_expired_at < now()) {
                return redirect()->route('agent.listings')->with('error', 'Your agency plan has expired.');
            }

            if ($property->is_featured == 1) {
                $allow_add_featured_property = true;
                return view('agent.listings.edit', compact('categories', 'subcategories', 'property', 'allow_add_featured_property', 'amenity_categories', 'countries', 'cities', 'property_areas'));
            } else {
                $total_featured_listings = Auth::user()->agent->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
                $allowed_featured_listings = Auth::user()->agent->agency->plan->allowed_featured_listings;

                $allow_add_featured_property = $total_featured_listings < $allowed_featured_listings ? true : false;
                return view('agent.listings.edit', compact('categories', 'subcategories','property', 'allow_add_featured_property', 'amenity_categories','countries', 'cities', 'property_areas'));
            }

            return view('agent.listings.edit', compact('categories', 'subcategories', 'property', 'amenity_categories', 'countries', 'cities', 'property_areas'));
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
            'country_id' => 'required|integer',
            'city_id' => 'required|integer',
            'area_id' => 'required|integer',
            'property_location' => 'required|string',
            'pinned_map' => 'required|string',
            'bedrooms' => 'required|integer',
            'bathrooms' => 'required|integer',
            'floors' => 'required|integer',
            'area' => 'required|integer',
            'price' => 'required|numeric',
            'currency' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|string|in:Rent,Sell',
            'images' => 'required|array|min:3|max:10',
            'images.*' => 'required|string',
            'is_featured' => 'required',
            'status' => PropertyStatus::PENDING->value,

            //somali
            'somali_title' => 'required|string',
            'somali_short_description' => 'required|string',
            'somali_description' => 'required|string',
            //seo
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);


        try {

            DB::beginTransaction();

            $agent = Auth::user()->agent;
            $property = Property::where(['id' => $id, 'agent_id' => $agent->id])->first();

            if (!$property->is_featured == 1) {
                $total_featured_listings = Auth::user()->agent->agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
                $allowed_featured_listings = Auth::user()->agent->agency->plan->allowed_featured_listings;

                $allow_add_featured_property = $total_featured_listings < $allowed_featured_listings ? true : false;

                if ($request->is_featured == '1' && !$allow_add_featured_property) {
                    DB::rollBack();
                    return redirect()->route('agent.listings')->with('error', 'Your agency has reached the maximum number of allowed featured listings. Request plan revision to add more featured listings.');
                }
            }
            $slug = Str::slug($request->title);
            $existingProperty = Property::where('slug', $slug)->first();
            if ($existingProperty && $existingProperty->id != $id) {
                $slug .= '-'.rand(10000, 99999);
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
                'category_id' => $request->category_id,
                'type' => $request->type,
                'is_featured' => $request->is_featured,

                //somali
                'somali_title' => $request->somali_title,
                'somali_short_description' => $request->somali_short_description,
                'somali_description' => $request->somali_description,
                //seo
                'seo_title' => $request->seo_title,
                'meta_description' => $request->meta_description,
                'status' => 'pending'
            ]);
            if ($request->has('amenities')) {
                $property->amenities()->sync($request->amenities);
            }

            // return $request->images;
            // Get existing image names from the database
            $existingImages = $property->images->pluck('name')->toArray();

            // Get the provided images from the request (already an array)
            $providedImages = $request->images;

            // Find images that need to be deleted (exist in database but not in the request)
            $removedImages = array_diff($existingImages, $providedImages);

            // Find new images that need to be added (exist in request but not in database)
            $newImages = array_diff($providedImages, $existingImages);

            // **Delete removed images**
            if (!empty($removedImages)) {
                foreach ($property->images as $image) {
                    if (in_array($image->name, $removedImages)) {
                        $filePath = public_path($image->path);
                        if (!empty($image->path) && file_exists($filePath)) {
                            unlink($filePath);
                        }
                        $image->delete();
                    }
                }
            }

            // **Insert new images**
            foreach ($newImages as $imageName) {
                PropertyImage::create([
                    'name' => $imageName,
                    'size' => 0, // Since it's uploaded via AJAX, size is not available
                    'path' => 'uploads/properties/images/' . date('Y') . '/' . date('m') . '/' . $imageName,
                    'property_id' => $property->id
                ]);
            }


            DB::commit();
            return redirect()->route('agent.listings')->with('success', 'Property edit successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred while processing your request. Please try again later.' . $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        $ids = $request->ids;
        $agent = Auth::user()->agent;
        $agency = Auth::user()->agent->agency;
        if ($agency->plan_expired_at < now()) {
            return redirect()->route('agent.listings')->with('error', 'Your agency plan has expired.');
        }
        Property::whereIn('id', $ids)->where('agent_id', $agent->id)->delete();
        return response()->json(['success' => 'Property deleted successfully.']);
    }

    public function singleDelete($id)
    {
        try {
            $agent = Auth::user()->agent;

            $agency = Auth::user()->agent->agency;
            if ($agency->plan_expired_at < now()) {
                return redirect()->route('agent.listings')->with('error', 'Your agency plan has expired.');
            }

            $property = Property::where(['id' => $id, 'agent_id' => $agent->id])->first();
            $property->delete();
            $property->images()->delete();

            return redirect()->back()->with('success', 'Property deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while processing your request. Please try again later.' . $e->getMessage());
        }
    }
}
