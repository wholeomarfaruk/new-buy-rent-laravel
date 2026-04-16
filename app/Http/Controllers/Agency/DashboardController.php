<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;
use App\Models\Agency;

class DashboardController extends Controller
{
    public function index() {
        // return 'agency dashboard';
        $agency = Agency::where('id', Auth::user()->agency?->id)
            ->withCount(['properties as pending_properties_count' => function ($query) {
                $query->where('properties.status', 'pending');
            }])
            ->withCount(['properties as approved_properties_count' => function ($query) {
                $query->where('properties.status', 'approved');
            }])
            ->withCount(['properties as disapproved_properties_count' => function ($query) {
                $query->where('properties.status', 'disapproved');
            }])
            ->withCount(['properties as disabled_properties_count' => function ($query) {
                $query->where('properties.status', 'disabled');
            }])
            ->first();

        return view('agency.dashboard', compact('agency'));
    }
}
