<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    //
     public function index()
    {
        // Later, you will fetch data from the database here
        // For now, just return the view
        return view('settings.settingsView');
    }
}
