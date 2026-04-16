<?php

namespace App\Http\Controllers;
use App\Enums\LocationStatus;
use App\Models\Agent;
use App\Models\Category;
use App\Models\Property;

use App\Enums\AgencyStatus;
use App\Models\Website;
use App\Models\Media;
use App\Models\SeoPage;
use Illuminate\Http\Request;
use App\Enums\PropertyStatus;
use App\Models\Slider;
use App\Models\Banner;
class HomeController extends Controller
{
  

  public function index()
{
    $sliders = Slider::all();
    $middleBanner = Banner::where('type', 'middle_banner')->first();
    $joinUsBanner = Banner::where('type', 'join_us_banner')->first();
    $website = Website::all();

    $topAgents = Agent::where('status', 1)
        ->whereHas('agency', function ($query) {
            $query->where('status', AgencyStatus::ACTIVE->value)
                ->has('properties', '>', 0);
        })
        ->with('agency')
        ->take(5)
        ->get();

    $featuredProperties = Property::where('is_featured', 1)
        ->where('status', PropertyStatus::APPROVED->value)
        ->whereHas('country', function ($query) {
            $query->where('status', '=', LocationStatus::ACTIVE->value);
        })
        ->whereHas('city', function ($query) {
            $query->where('status', '=', LocationStatus::ACTIVE->value);
        })
        ->whereHas('property_area', function ($query) {
            $query->where('status', '=', LocationStatus::ACTIVE->value);
        })
        ->with(['images', 'category'])
        ->orderBy('created_at', 'desc')
        ->get();

    // Localize featured properties
    $locale = session('locale', 'en');
    foreach ($featuredProperties as $property) {
        $property->title = $property->{$locale . '_title'} ?: $property->title;
        $property->short_description = $property->{$locale . '_short_description'} ?: $property->short_description;
        $property->description = $property->{$locale . '_description'} ?: $property->description;
    }

    $categories = Category::all();

    $properties = Property::where('status', PropertyStatus::APPROVED->value)
    ->whereHas('country', function ($query) {
        $query->where('status', '=', LocationStatus::ACTIVE->value);
    })
    ->whereHas('city', function ($query) {
        $query->where('status', '=', LocationStatus::ACTIVE->value);
    })
    ->whereHas('property_area', function ($query) {
        $query->where('status', '=', LocationStatus::ACTIVE->value);
    })
    ->with(['images', 'category'])
    ->orderByDesc('created_at')
    ->paginate(8);

    $mediaBlogs = Media::all();
    $seo = SeoPage::where('page_key', 'home')->first();

    return view('pages.home', compact(
        'topAgents',
        'featuredProperties',
        'categories',
        'properties',
        'website',
        'mediaBlogs',
        'sliders',
        'middleBanner',
        'joinUsBanner',
        'seo'
    ));
}


public function loadMoreProperties(Request $request)
{
    if ($request->ajax()) {
        $query = Property::where('status', PropertyStatus::APPROVED->value)
            ->whereHas('country', fn($q) => $q->where('status', LocationStatus::ACTIVE->value))
            ->whereHas('city', fn($q) => $q->where('status', LocationStatus::ACTIVE->value))
            ->whereHas('property_area', fn($q) => $q->where('status', LocationStatus::ACTIVE->value));

        // Apply filter if not "all"
        if ($request->filter && $request->filter !== 'all') {
            $query->where('category_id', $request->filter);
        }

        $properties = $query->with(['images', 'category'])->orderByDesc('created_at')->paginate(5);

        return view('partials.property-cards', compact('properties'))->render();
    }
}





    public function about()
    {
        $seo = SeoPage::where('page_key', 'about')->first();
        return view('pages.about', compact('seo'));
    }

    public function contact()
    {
        $seo = SeoPage::where('page_key', 'contact')->first();
        return view('pages.contact', compact('seo'));
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }

    public function languageSwitcher($lang)
    {
        session()->put('locale', $lang);
        return 1;
    }
}
