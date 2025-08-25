<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WaterResourceController extends Controller
{
    //
    public function index()
    {
        // A simple view for now
        return view('waterResource.waterResourceView');
    }
}
