<?php

namespace App\Http\Controllers;

use App\Models\LandingPost;
use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stevebauman\Location\Facades\Location;

class HomeController extends Controller
{
    public function index(Request $request){
        $data = Setting::all();
        $isi = LandingPost::all();
        $ip = $request->ip();  // Dynamic IP address
        // $ip = '36.67.32.45'; /* Static IP address */
        $location = Location::get($ip);

        return view('layouts.frontend.base')
        ->with('data', $data)
        ->with('post', $isi)
        ->with('location', $location)
        ->with('warning','Your Account Not Active Yet');;
    }
}
