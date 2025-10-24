<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\UserSetting;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    public function index(){
        $id = Auth()->user()->id;
        $data = Setting::all();
        $profile = UserSetting::where('user_id', $id)->get();
        return view('layouts.backend.pages.setting.navigation.index')
        ->with('data', $data)
        ->with('profile', $profile);
    }

    public function create(){

    }
}
