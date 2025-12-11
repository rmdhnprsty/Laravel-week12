<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // LOGIN MANUAL (Hardcode)
        // User: admin@toko.com | Pass: 123456
        if ($email == 'admin@toko.com' && $password == '123456') {
            session(['user' => 'Administrator']); 
            // Arahkan ke dashboard/katalog
            return redirect()->route('products.dashboard')->with('success', 'Selamat Datang di Katalog!');
            
        }

        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect()->route('login')->with('success', 'Sudah Logout.');
    }
}