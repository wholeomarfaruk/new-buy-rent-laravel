<?php

namespace App\Http\Controllers;

use App\Models\WhatsappClick;
use Illuminate\Http\Request;

class WhatsappTrackingController extends Controller
{
    public function track(Request $request)
    {
        WhatsappClick::create([
            'property_id' => $request->property_id,
            'agent_id' => $request->agent_id,
            'agency_id' => $request->agency_id,
            'ip_address' => $request->ip()
        ]);

        return response()->json(['success' => true]);
    }
}