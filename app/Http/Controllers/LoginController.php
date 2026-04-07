<?php
// app/Http/Controllers/LoginController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login
     * Jika sudah login, redirect ke dashboard
     */
    public function login()
    {
        if (Auth::check()) {
            return redirect('/admin/dashboard');
        }
        return view('Login.login');
    }

    /**
     * Proses login
     */
    public function actionlogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            
            // Redirect ke dashboard admin
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Logout user dan redirect ke halaman utama
     */
    public function actionlogout(Request $request)
    {
        // Logout user
        Auth::logout();
        
        // Hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Redirect ke halaman utama (home)
        return redirect('/');
    }

    /**
     * Tampilkan halaman utama
     */
    public function home()
    {
        return view('home');
    }
}