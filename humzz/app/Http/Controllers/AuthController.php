<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Jika sudah login, redirect ke home
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4'
        ]);
        
        // Coba login dengan kredensial
        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            // Login berhasil
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', 'Selamat datang di humzz!');
        }
        
        // Untuk demo: jika user belum terdaftar, buat user baru
        $user = \App\Models\User::where('email', $request->email)->first();
        
        if (!$user) {
            $user = \App\Models\User::create([
                'name' => explode('@', $request->email)[0],
                'email' => $request->email,
                'password' => bcrypt($request->password)
            ]);
        }
        
        Auth::login($user);
        $request->session()->regenerate();
        
        return redirect()->route('home')->with('success', 'Login berhasil! Selamat datang di humzz');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Anda telah logout');
    }
}