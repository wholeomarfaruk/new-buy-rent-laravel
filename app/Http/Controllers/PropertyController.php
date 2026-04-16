<?php

namespace App\Http\Controllers;

use App\Enums\LocationStatus;
use App\Models\AmenityCategory;
use App\Models\Category;
use App\Models\Property;
use App\Enums\AgencyStatus;
use App\Models\Website;
use App\Models\SeoPage;
use Illuminate\Http\Request;

use App\Enums\PropertyStatus;
use App\Services\PropertyService;
use function Pest\Laravel\json;
use function Termwind\parse;
use Illuminate\Support\Str;

// Example usage of Str facade
$slug = Str::slug('Make a slug from this string');

class PropertyController extends Controller
{
    protected $propertyService;

    public function __construct(PropertyService $propertyService)
    {
        $this->propertyService = $propertyService;
    }

    public function index(Request $request)
    {
        // Debug: Log the category parameter
        \Log::info('Category parameter: ' . json_encode($request->get('cat')));

        $query = Property::query()
            ->with('images', 'category', 'agent', 'agent.agency');
        $query->where('status', PropertyStatus::APPROVED->value);

        // Keyword Filter
        if ($request->filled('keyword')) {
            // Locale Filter
            $query->where(function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->keyword . '%')
                      ->orWhere('arabic_title', 'like', '%' . $request->keyword . '%')
                      ->orWhere('somali_title', 'like', '%' . $request->keyword . '%');
            });
        } else {

        }


        // Type Filter
        if ($request->filled('type') && strtolower($request->type) == 'all') {
            // do nothing
        } elseif ($request->filled('type') && strtolower($request->type) == 'rent') {
            $query->where('type', 'Rent');
        } elseif ($request->filled('type') && strtolower($request->type) == 'buy') {
            $query->where('type', 'Sell');
        } elseif ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Category Filter
        if ($request->filled('cat') && trim($request->cat) != '' && strtolower($request->cat) != 'all') {
            $query->whereIn('category_id', function ($query) use ($request) {
                $query->select('id')->from('categories')->where('name', $request->cat);
            });
        }

         if ($request->filled('subcat') && strtolower($request->subcat) !== 'all') {
    // If subcategory is specified and not 'all', filter by subcategory
    $query->whereIn('sub_category_id', function ($q) use ($request) {
        $q->select('id')
          ->from('sub_categories')
          ->where('name', $request->subcat);
    });
}

        // Price Filters
        if (
            $request->filled('min_price') && is_numeric($request->min_price) && $request->min_price > 0
            && $request->filled('max_price') && is_numeric($request->max_price) && $request->max_price > 0
        ) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        } elseif ($request->filled('min_price') && is_numeric($request->min_price) && $request->min_price > 0) {
            $query->where('price', '>=', floatval($request->min_price));
        } elseif ($request->filled('max_price') && is_numeric($request->max_price) && $request->max_price > 0) {
            $query->where('price', '<=', floatval($request->max_price));
        }
        // Bedrooms Filters
        if ($request->filled('bedrooms') && is_numeric($request->bedrooms)) {
            $query->where('bedrooms', '=', intval($request->bedrooms));
        }

        // Bathrooms Filters
        if ($request->filled('bathrooms') && is_numeric($request->bathrooms)) {
            $query->where('bathrooms', '=', intval($request->bathrooms));
        }

        // Floors Filters
        if ($request->filled('floors') && is_numeric($request->floors) && $request->floors > 0) {
            $query->where('floors', '>=', floatval($request->floors));
        }

        //amenities
        if ($request->has('amenities') && $request->filled('amenities') && !empty($request->query('amenities'))) {
            $amenities = explode(',', $request->query('amenities'));

            $query->whereHas('amenities', function ($q) use ($amenities) {
                $q->whereIn('amenities.id', $amenities);
            }, '=', count($amenities));
        }

        // country Filters
        if ($request->filled('country') && !empty($request->country) && count_chars($request->country) > 0 && Str::lower($request->country) != 'all') {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('name', $request->country);
            });
        }

        // city Filters
        if ($request->filled('city') && !empty($request->city) && count_chars($request->city) > 0 && Str::lower($request->city) != 'all' && Str::lower($request->city) != 'city') {
            $query->whereHas('city', function ($q) use ($request) {
                $q->where('name', $request->city);
            });
        }

        // area_name Filters
        if ($request->filled('area_name') && !empty($request->area_name) && count_chars($request->area_name) > 0 && Str::lower($request->area_name) != 'all') {
            $query->whereHas('property_area', function ($q) use ($request) {
                $q->where('name', $request->area_name);
            });
        }


        // Fetch Approved Properties
        $sortBy = $request->input('sortby', 'new');

        if (in_array($sortBy, ['low', 'high', 'new'])) {
            switch ($sortBy) {
                case 'low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'high':
                    $query->orderBy('price', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        }



        // Fetch Approved Properties with pagination
        $properties = $query->where('status', PropertyStatus::APPROVED->value)
            ->whereHas('country', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->whereHas('city', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->whereHas('property_area', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->paginate(5);


        //tranlate
        $locale = session('locale', 'en');
        $properties->each(function ($property) use ($locale) {
            switch ($locale) {
                case 'ar':
                    $property->title = empty($property->arabic_title) ? $property->title : $property->arabic_title;
                    $property->short_description = empty($property->arabic_short_description) ? $property->short_description : $property->arabic_short_description;
                    $property->description = empty($property->arabic_description) ? $property->description : $property->arabic_description;
                    break;
                case 'so':
                    $property->title = empty($property->somali_title) ? $property->title : $property->somali_title;
                    $property->short_description = empty($property->somali_short_description) ? $property->short_description : $property->somali_short_description;
                    $property->description = empty($property->somali_description) ? $property->description : $property->somali_description;
                    break;
                default:
                    break;
            }
        });


        // Calculate category counts without category filter
        $baseQuery = Property::query()->with('images', 'category', 'agent', 'agent.agency')
            ->where('status', PropertyStatus::APPROVED->value)
            ->whereHas('country', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->whereHas('city', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->whereHas('property_area', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            });

        // Apply all filters EXCEPT category filter for counting
        if ($request->filled('keyword')) {
            $baseQuery->where(function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->keyword . '%')
                      ->orWhere('arabic_title', 'like', '%' . $request->keyword . '%')
                      ->orWhere('somali_title', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->filled('type') && strtolower($request->type) != 'all') {
            if (strtolower($request->type) == 'rent') {
                $baseQuery->where('type', 'Rent');
            } elseif (strtolower($request->type) == 'buy') {
                $baseQuery->where('type', 'Sell');
            } else {
                $baseQuery->where('type', $request->type);
            }
        }

        // Calculate total count for "All" button
        $totalCount = (clone $baseQuery)->count();

        $categories = Category::all();
        foreach ($categories as $category) {
            $categoryQuery = clone $baseQuery;
            $category->properties_count = $categoryQuery->where('category_id', $category->id)->count();
        }
        // Fetch Amenities
        $amenity_categories = AmenityCategory::with('amenities')->get();
        // return $amenity_categories;
        $website = Website::all();
        $seo = SeoPage::where('page_key', 'properties')->first();
        return view('pages.properties.list', compact('website', 'categories', 'properties', 'amenity_categories', 'seo', 'totalCount'));
    }

    public function getPropertiesByCategory(Request $request)
    {
        $category = $request->query->get('cat');
        $categoryId = Category::where('name', $category)->first()->id;

        $properties = Property::where('category_id', $categoryId)
            ->where('status', PropertyStatus::APPROVED->value)
            ->with('images')->with('category')->with('agent')
            ->get();

        switch ($locale = session('locale', 'en')) {
            case 'ar':
                foreach ($properties as $property) {
                    $property->title = empty($property->arabic_title) ? $property->title : $property->arabic_title;
                    $property->short_description = empty($property->arabic_short_description) ? $property->short_description : $property->arabic_short_description;
                    $property->description = empty($property->arabic_description) ? $property->description : $property->arabic_description;
                }
                break;
            case 'so':
                foreach ($properties as $property) {
                    $property->title = empty($property->somali_title) ? $property->title : $property->somali_title;
                    $property->short_description = empty($property->somali_short_description) ? $property->short_description : $property->somali_short_description;
                    $property->description = empty($property->somali_description) ? $property->description : $property->somali_description;
                }
                break;

            default:

                break;
        }
        return response()->json(['properties' => $properties]);
    }

    public function show($identifier)
    {

        try {
            // $property = Property::findOrFail($id);
            // Try to find by slug first, then by ID
            $property = Property::where('slug', $identifier)->first();
            if (!$property) {
                $property = Property::findOrFail($identifier);
                // If found by ID, redirect to proper URL format
                $redirectIdentifier = $property->slug ?: $property->id;
                if ($redirectIdentifier != $identifier) {
                    return redirect()->route('property.detail', $redirectIdentifier);
                }
            }

             // If no agent, use agency as fallback
            if (!$property->agent && $property->agency) {
                $property->agent = $property->agency;
                // $property->agent->name = $property->agency->agency_name;
            }
// echo "<pre>";print_r($property->toArray());echo "</pre>";
            // return $property->amenities;
            switch ($locale = session('locale', 'en')) {
                case 'ar':
                    $property->title = !empty($property->arabic_title) ? $property->arabic_title : $property->title; // Arabic title or fallback to default title
                    $property->short_description = !empty($property->arabic_short_description) ? $property->arabic_short_description : $property->short_description; // Arabic short_description or fallback to default short_description
                    $property->description = !empty($property->arabic_description) ? $property->arabic_description : $property->description; // Arabic description or fallback to default description
                    break;
                case 'so':
                    $property->title = !empty($property->somali_title) ? $property->somali_title : $property->title; // Somali title or fallback to default title
                    $property->short_description = !empty($property->somali_short_description) ? $property->somali_short_description : $property->short_description; // Somali short_description or fallback to default short_description
                    $property->description = !empty($property->somali_description) ? $property->somali_description : $property->description; // Somali description or fallback to default description
                    break;

                default:

                    break;
            }
            $related = Property::where('id', '<>', $property->id)
            ->where('country_id', $property->country_id)
            ->where('city_id',    $property->city_id)
            ->where('area_id',    $property->area_id)
            ->where('status', '!=', 'completed')
            ->take(6)
            ->get();

        // if fewer than 6, add those matching country + city
        if ($related->count() < 6) {
            $more = Property::where('id', '<>', $property->id)
                ->where('country_id', $property->country_id)
                ->where('city_id',    $property->city_id)
                ->whereNotIn('id', $related->pluck('id'))
                ->where('status', '!=', 'completed')
                ->take(6 - $related->count())
                ->get();
            $related = $related->merge($more);
        }

        // if still fewer, add those matching country only
        if ($related->count() < 6) {
            $more = Property::where('id', '<>', $property->id)
                ->where('country_id', $property->country_id)
                ->whereNotIn('id', $related->pluck('id'))
                ->where('status', '!=', 'completed')
                ->take(6 - $related->count())
                ->get();
            $related = $related->merge($more);
        }

            return view('pages.properties.show', [
            'property'         => $property,
            'relatedProperties'=> $related,
        ]);
        } catch (\Exception $e) {
            return redirect()->route('properties')->with('error', 'Property not found');
        }
    }
    public function filter(Request $request)
    {

        $query = Property::query()
            ->with('images', 'category', 'agent', 'agent.agency');
        $query->where('status', PropertyStatus::APPROVED->value);

        // Keyword Filter
        if ($request->filled('keyword')) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        } else {

        }


        // Type Filter
        if ($request->filled('type') && strtolower($request->type) == 'all') {
            // do nothing
        } elseif ($request->filled('type') && strtolower($request->type) == 'rent') {
            $query->where('type', 'Rent');
        } elseif ($request->filled('type') && strtolower($request->type) == 'buy') {
            $query->where('type', 'Sell');
        } elseif ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Category Filter
        if ($request->filled('cat') && strtolower($request->cat) == 'categories' && strtolower($request->cat) == 'all') {
            // do nothing
        } elseif ($request->filled('cat') && strtolower($request->cat) != 'all') {
            $query->whereIn('category_id', function ($query) use ($request) {
                $query->select('id')->from('categories')->where('name', $request->cat);
            });
        }

        // Price Filters
        if (
            $request->filled('min_price') && is_numeric($request->min_price) && $request->min_price > 0
            && $request->filled('max_price') && is_numeric($request->max_price) && $request->max_price > 0
        ) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        } elseif ($request->filled('min_price') && is_numeric($request->min_price) && $request->min_price > 0) {
            $query->where('price', '>=', floatval($request->min_price));
        } elseif ($request->filled('max_price') && is_numeric($request->max_price) && $request->max_price > 0) {
            $query->where('price', '<=', floatval($request->max_price));
        }
        // Bedrooms Filters
        if ($request->filled('bedrooms') && is_numeric($request->bedrooms)) {
            $query->where('bedrooms', '=', intval($request->bedrooms));
        }

        // Bathrooms Filters
        if ($request->filled('bathrooms') && is_numeric($request->bathrooms)) {
            $query->where('bathrooms', '=', intval($request->bathrooms));
        }

        // Floors Filters
        if ($request->filled('floors') && is_numeric($request->floors) && $request->floors > 0) {
            $query->where('floors', '>=', floatval($request->floors));
        }

        //amenities
        if ($request->has('amenities') && $request->filled('amenities') && !empty($request->query('amenities'))) {
            $amenities = explode(',', $request->query('amenities'));


            $query->whereHas('amenities', function ($q) use ($amenities) {
                $q->whereIn('amenities.id', $amenities);
            });
        }

        // country Filters
        if ($request->filled('country') && !empty($request->country) && count_chars($request->country) > 0 && Str::lower($request->country) != 'all') {
            $query->whereHas('country', function ($q) use ($request) {
                $q->where('name', $request->country);
            });
        }
        // city Filters
        if ($request->filled('city') && !empty($request->city) && count_chars($request->city) > 0 && Str::lower($request->city) != 'all' && Str::lower($request->city) != 'city') {
            $query->whereHas('city', function ($q) use ($request) {
                $q->where('name', $request->city);
            });
        }
        // area_name Filters
        if ($request->filled('area_name') && !empty($request->area_name) && count_chars($request->area_name) > 0 && Str::lower($request->area_name) != 'all') {
            $query->whereHas('property_area', function ($q) use ($request) {
                $q->where('name', $request->area_name);
            });
        }


        // Fetch Approved Properties
        $sortBy = $request->input('sortby', 'new');

        if (in_array($sortBy, ['low', 'high', 'new'])) {
            switch ($sortBy) {
                case 'low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'high':
                    $query->orderBy('price', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        }



        // Fetch Approved Properties
        $properties = $query->where('status', PropertyStatus::APPROVED->value)
            ->whereHas('country', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->whereHas('city', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->whereHas('property_area', function ($query) {
                $query->where('status', '=', LocationStatus::ACTIVE->value);
            })
            ->get();


        // Fetch Categories
        $categories = Category::all();
        // Fetch Amenities
        $amenity_categories = AmenityCategory::with('amenities')->get();
        // return $amenity_categories;

        if ($properties->isEmpty()) {
            return response('No properties found');
        }

        // Generate HTML
        $html = '';
        foreach ($properties as $property) {
            $html .= '<div style="margin-top:10px;">';
            $html .= view('components.property-card-lg', compact('property'))->render();
            $html .= '</div>';
        }

        return response($html);
    }
}
