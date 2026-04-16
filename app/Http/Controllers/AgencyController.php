<?php

namespace App\Http\Controllers;

use App\Enums\AgencyStatus;
use App\Enums\PropertyStatus;
use App\Models\Agent;
use App\Models\Agency;
use App\Models\Website;
use App\Models\SeoPage;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    public function index(Request $request)
    {
       $agencies = Agency::query()
    ->where('agency_name', 'LIKE', "%{$request->input('keyword')}%")
    ->where('status', AgencyStatus::ACTIVE->value)   // already added earlier
    ->approved()
    ->withCount(['properties as approved_properties' => function ($query) {
        $query->where('properties.status', PropertyStatus::APPROVED->value);
    }])
    ->having('approved_properties', '>=', 1)
    ->paginate(4); 

        $totalAgencies = Agency::query()
            ->where('agency_name', 'LIKE', "%{$request->input('keyword')}%")
            ->where('status', AgencyStatus::ACTIVE->value) // ✅ Only active agencies
            ->approved()
            ->withCount(['properties as approved_properties' => function ($query) {
                $query->where('status', PropertyStatus::APPROVED->value);
            }])
            ->having('approved_properties', '>=', 1)
            ->get()
            ->count();

        if ($request->ajax()) {
            $view = view('components.agency-card', compact('agencies'))->render();
            return response()->json(['html' => $view]);
        }

        $website = Website::all();
        $seo = SeoPage::where('page_key', 'agencies')->first();
        
        // Debug: Check if SEO data exists
        if (!$seo) {
            $seo = new SeoPage();
            $seo->seo_title = 'Agencies';
            $seo->meta_description = 'Browse all agencies';
        }
        
        return view('pages.agencies.list', compact('agencies', 'totalAgencies', 'website', 'seo'));
    }

    public function show($id)
    {
        $agency = Agency::where('id', $id)
            ->where('status', AgencyStatus::ACTIVE->value) // ✅ Only active
            ->withCount([
                'properties as rent_properties_count' => function ($query) {
                    $query->where('properties.type', 'rent')
                          ->where('properties.status', PropertyStatus::APPROVED->value);
                },
                'properties as sale_properties_count' => function ($query) {
                    $query->where('properties.type', 'sell')
                          ->where('properties.status', PropertyStatus::APPROVED->value);
                }
            ])
            ->first();

        $agents = Agent::where('agency_id', $id)
            ->where('status', 1) // ✅ Only active agents (assuming string 'active')
            ->withCount(['properties as properties_count' => function ($query) {
                $query->where('properties.status', 'approved');
            }])
            ->get();

        if ($agency == null || empty($agency)) {
            return redirect()->route('agencies');
        }

        return view('pages.agencies.show', compact('agency', 'agents'));
    }
}
