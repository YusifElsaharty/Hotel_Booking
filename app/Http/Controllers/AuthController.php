<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:160',
            'email'    => 'required|string|email|max:255|unique:users', 
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/');
    }

    public function login(Request $request)
    {
        $loginData = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);
        
        if (Auth::attempt($loginData)) {
            $request->session()->regenerate();
            return redirect('/');
        } else {
            
            return back()->withErrors([
                'email' => 'Invalid Email or Password',
            ]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
       
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}