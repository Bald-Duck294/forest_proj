<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OfficerController extends Controller
{
    //

     public function index()
    {
        // A simple view for now
        return view('officers.index');
    }
}


