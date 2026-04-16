<?php

namespace App\Http\Controllers\Agent;

use DataTables;
use App\Models\Agent;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Enums\PropertyStatus;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $agent = Agent::where('id', Auth::user()->agent->id)->first();
        $activeProperties = $agent->properties()->where('status', PropertyStatus::APPROVED)->count();
        $pendingProperties = $agent->properties()->where('status', PropertyStatus::PENDING)->count();
        $disapprovedProperties = $agent->properties()->where('status', PropertyStatus::DISAPPROVED)->count();
        return view('agent.dashboard', compact('activeProperties', 'pendingProperties', 'disapprovedProperties'));
    }

    public function fetch(Request $request, $filter)
    {
        if ($request->ajax() && isset($filter)) {
            $agent = Auth::user()->agent;
            if ($filter == 'all') {
                $properties = Property::where('agent_id', $agent->id)->latest()->take(5)->get();
            } else if ($filter == 'for_sale') {
                $properties = Property::where(['type' => 'Sell', 'agent_id' => $agent->id])->latest()->take(5)->get();
            } else if ($filter == 'for_rent') {
                $properties = Property::where(['type' => 'Rent', 'agent_id' => $agent->id])->latest()->take(5)->get();
            } else if ($filter == 'featured') {
                $properties = Property::where(['is_featured' => 1, 'agent_id' => $agent->id])->latest()->take(5)->get();
            } else {
                $properties = Property::where('agent_id', $agent->id)->latest()->take(5)->get();
            }

            $counter = 1;

            foreach ($properties as $property) {
                $property->counter = $counter++;
            }
            return DataTables::of($properties)
                ->addColumn('counter', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-secondary">' . $property->counter ?? '-' . '</span>';
                })
                ->addColumn('image', function ($property) {
                    return '<img src="' . asset($property->images->first()?->path) . '" alt="Property Image" class="w-16 h-10 object-cover rounded-lg">';
                })
                ->addColumn('name', function ($property) {
                    return '<span class="pt-10 text-xs font-bold text-primary">' . $property->title ?? '-' . '</span>';
                })
                ->addColumn('status', function ($property) {
                    if ($property->status == PropertyStatus::APPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Approved</span>';
                    } else if ($property->status == PropertyStatus::DISAPPROVED->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-red-500 font-normal bg-red-100 rounded-2xl">Disapproved</span>';
                    } else if ($property->status == PropertyStatus::PENDING->value) {
                        return '<span class="inline-block px-7 py-1 text-xs text-warning font-normal bg-bgWarning rounded-2xl">Pending</span>';
                    }
                    else if ($property->status == PropertyStatus::COMPLETED->value) {
                        return '<span class="nline-block px-7 py-1 text-xs text-green-500 font-normal bg-green-100 rounded-2xl">Completed</span>';
                    }
                })
                ->addColumn('category', function ($property) {
                    return '<span class="pt-10  text-sm text-black font-bold">' . $property->category->name ?? '-' . '</span>';
                })
                ->addColumn('action', function ($property) {
                    $actionDropdown = '
                        <div class="flex gap-1 text-white justify-end">
                            <a href="' . route('agent.listing.edit', ['id' => $property->id]) . '" class="text-xs font-semibold text-white px-7 py-2 rounded-lg bg-primary hover:bg-primaryHover">View</a>
                        </div>';
                    return $actionDropdown;
                })
                ->addIndexColumn()
                ->rawColumns(['counter', 'image', 'name', 'status', 'category', 'action'])
                ->make(true);
        }
    }
}
