<?php

namespace App\Http\Controllers\Roles;

use App\Models\Agency;
use App\Models\Category;
use App\Models\Property;
use App\Enums\AgencyStatus;
use App\Models\RequestPlan;
use Illuminate\Http\Request;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index() {

        $agencies = Agency::query()->approved()->latest()->get();

        $pendingPropertiesCount = Property::where('status', PropertyStatus::PENDING->value)->count();
        $disabledPropertiesCount = Property::where('status', PropertyStatus::DISABLED->value)->count();
        $notAssignedProperties = Property::where('agent_id', null)->count();
        $approvedPropertiesCount = Property::where('status', PropertyStatus::APPROVED->value)->count();
        $disapprovedPropertiesCount = Property::where('status', PropertyStatus::DISAPPROVED->value)->count();
        $approvedAgenciesCount = Agency::where('status', AgencyStatus::ACTIVE->value)->count();
        $requestedAgenciesCount = Agency::where('status', AgencyStatus::PENDING->value)->count();

        $properties = Property::where('status', PropertyStatus::APPROVED->value)->orderBy('created_at', 'desc')->take(5)->get();
        $forRentProperties = Property::where('status', PropertyStatus::APPROVED->value)->where('type', 'rent')->orderBy('created_at', 'desc')->take(5)->get();
        $forSaleProperties = Property::where('status', PropertyStatus::APPROVED->value)->where('type', 'sell')->orderBy('created_at', 'desc')->take(5)->get();
        $requestedplancount = RequestPlan::where('status','pending')->count();
        return view('dashboard.dashboard.index', compact('agencies', 'pendingPropertiesCount', 'approvedPropertiesCount', 'disapprovedPropertiesCount', 'approvedAgenciesCount','properties', 'forRentProperties', 'forSaleProperties', 'requestedAgenciesCount','disabledPropertiesCount','notAssignedProperties','requestedplancount'));
    }

    public function getPropertiesByType(Request $request)
    {
        $type = $request->query->get('type');

        if ($type == 'All') {
            $properties = Property::where('status', PropertyStatus::APPROVED)->with('images')->with('category')->with('agent.agency')->orderBy('created_at', 'desc')->take(5)->get();
        } else {
            $properties = Property::where('type', $type)->where('status', PropertyStatus::APPROVED)->with('images')->with('category')->with('agent.agency')->orderBy('created_at', 'desc')->take(5)->get();
        }


        return response()->json(['properties' => $properties]);
    }
}
