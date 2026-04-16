<?php

namespace App\Http\Controllers\Agency;

use App\Models\RequestPlan;
use Illuminate\Http\Request;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RevisePlanController extends Controller
{
    public function show () {
        $agency = Auth::user()->agency;

        $total_listings = $agency->properties->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();
        $total_featured_listings = $agency->properties->where('is_featured', 1)->whereIn('status', [PropertyStatus::APPROVED->value, PropertyStatus::PENDING->value])->count();

        $total_allowed_listings = $agency->plan->allowed_listings;
        $total_allowed_featured_listings = $agency->plan->allowed_featured_listings;

        $time_spent = $agency->plan_spent;

        $allowed_agents = $agency->plan->allowed_agents;
        $agents_used = $agency->agents->count();


        return view('agency.revise-plan.show', compact('agency', 'total_featured_listings', 'total_allowed_listings', 'total_allowed_featured_listings', 'total_listings', 'time_spent', 'allowed_agents', 'agents_used'));
    }

    public function request () {
        return view('agency.revise-plan.request');
    }
    public function store(Request $request) {

        $request->validate([
            'type'=> 'required|string',
            'value'=> 'required',
        ]);

        $requst_plan = new RequestPlan();
        $requst_plan->type = $request->type;
        $requst_plan->value = $request->value;
        if( isset($request->message) && $request->filled('message') ) {
            $requst_plan->message = $request->message;
        };
        $requst_plan->agency_id = Auth::user()->agency->id;
        $requst_plan->save();

        return redirect()->route('agency.revise.plan')->with('success','Request Sent Sucessfully. your request id : '.$requst_plan->id);

        
    }
}
