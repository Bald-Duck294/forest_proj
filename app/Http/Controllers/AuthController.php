<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        // 1. Validate the user's input
        $credentials = $request->validate([
            'phone' => 'required|string', // Changed from 'username' to 'phone'
            'password' => 'required|string',
        ]);

        // dump($credentials , "cred");

        // 2. Attempt to authenticate the user
        // Auth::attempt() automatically hashes the password and compares it to the database record.
        if (Auth::attempt($credentials)) {
            // If successful, regenerate the session to prevent session fixation attacks
            $request->session()->regenerate();
            
            // Redirect the user to their intended destination or the dashboard
            return Redirect::intended('dashboard');
        }

        // 3. If authentication fails, redirect back with an error message
        return back()->withErrors([
            'msg' => 'The provided credentials do not match our records.',
        ])->onlyInput('phone'); // Send back the 'phone' input, but not the password
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return Redirect::route('login');
    }
}