<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeatInspectionController extends Controller
{
    //
     public function index()
    {
        // A simple view for now
        return view('beatInspection.beatInspectionView');
    }
}
