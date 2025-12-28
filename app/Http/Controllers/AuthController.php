<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // 1. Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Handle Login Logic
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Redirect based on Role
            if ($user->role === 'teacher') {
                return redirect()->route('dashboard.teacher');
            } elseif ($user->role === 'student') {
                return redirect()->route('dashboard.student');
            }
            
            // Default fallback
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // 3. Logout
    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect()->route('login');
    }
}