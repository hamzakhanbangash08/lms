<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Role-based redirection
            if ($user->hasRole('Admin')) {
                return redirect()->route('dashboard.index');
            } elseif ($user->hasRole('HOD')) {
                return redirect()->route('student-dashboard');
            } elseif ($user->hasRole('Dean')) {
                return redirect()->route('dashboard.index');
            } elseif ($user->type === 'Faculty') {
                return redirect()->route('student-dashboard');
            } elseif ($user->type === 'Student') {
                return redirect()->route('dashboard.index');
            }
        
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.'
        ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
