<?php

namespace App\Http\Controllers;
use App\Models\Agency;
use App\Models\Category;
use App\Models\Property;
use App\Enums\AgencyStatus;
use App\Models\RequestPlan;
use Illuminate\Http\Request;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use Auth;


class DashboardController extends Controller
{
    public function index()
    {
    
    if (Auth::check()) {
    $user = Auth::user();

    if ($user->role_id == 1) {
        return redirect('admin/dashboard');
    }

    if ($user->role_id == 2) {
        return redirect('agency/dashboard');
    }

    if ($user->role_id == 3) {
        return redirect('agent/dashboard');
    }

    return redirect('/home'); // default
}


 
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
        return view('dashboard.default', compact('agencies', 'pendingPropertiesCount', 'approvedPropertiesCount', 'disapprovedPropertiesCount', 'approvedAgenciesCount','properties', 'forRentProperties', 'forSaleProperties', 'requestedAgenciesCount','disabledPropertiesCount','notAssignedProperties','requestedplancount'));
    }

    public function profile()
    {
        return view('dashboard.edit', [
            'user' => $request->user(),
        ]);
         
       
    }
}
