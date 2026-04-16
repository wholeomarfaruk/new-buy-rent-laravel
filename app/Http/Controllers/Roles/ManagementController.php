<?php

namespace App\Http\Controllers\Roles;

use App\Http\Controllers\Controller;
use App\Models\Website;
use Illuminate\Http\Request;

class ManagementController extends Controller
{
    public function index() {
        return view('dashboard.management.index');
    }
    public function home() {
        $website = Website::all();
        $heroslider =Website::where('group','hero-slider')->get();
        // $heroslider = $heroslider->groupBy('group');
       
        return view('dashboard.management.home',compact('website','heroslider'));
    }
    public function properties() {
        $website = Website::all();
        return view('dashboard.management.properties',compact('website'));
    }
    public function agencie() {
        $website = Website::all();
        return view('dashboard.management.agencie',compact('website'));
    }
    public function about() {
        $website = Website::all();
        return view('dashboard.management.about',compact('website'));
    }
    public function contact() {
        $website = Website::all();
        return view('dashboard.management.contact',compact('website'));
    }
    public function media() {
        $website = Website::all();
        return view('dashboard.management.media',compact('website'));
    }
    public function login() {
        $website = Website::all();
        return view('dashboard.management.login',compact('website'));
    }
}
