<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappClick;
use Illuminate\Http\Request;

class WhatsappClickController extends Controller
{
    public function index()
    {
        $whatsappClicks = WhatsappClick::with(['property', 'agent', 'agency'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.whatsapp-clicks.index', compact('whatsappClicks'));
    }
}