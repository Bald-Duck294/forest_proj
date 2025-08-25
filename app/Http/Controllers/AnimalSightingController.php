<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnimalSightingController extends Controller
{
    //
     public function index()
    {
        // A simple view for now
        return view('animalSighting.animalSightingView');
    }
}
