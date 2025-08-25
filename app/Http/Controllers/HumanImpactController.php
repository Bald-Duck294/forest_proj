<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HumanImpactController extends Controller
{
    //
    public function index()
    {
        // A simple view for now
        return view('humanImpact.humanImpactView');
    }
}
