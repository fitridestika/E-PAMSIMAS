<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RTLoginController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::guard('rt')->check()) {
            return redirect()->route('rt.dashboard');
        }
        
        // GUNAKAN VIEW LOGIN YANG SUDAH ADA
        // Ganti 'auth.rt.login' dengan view login yang sudah ada
        return view('welcome'); // atau view('auth.login') atau view('welcome') tergantung struktur Anda
    }

    /**
     * Handle login (process POST dari form)
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Login menggunakan guard 'rt'
        if (Auth::guard('rt')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            return redirect()->intended(route('rt.dashboard'))
                ->with('success', 'Selamat datang, ' . Auth::guard('rt')->user()->name);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput($request->only('username', 'remember'));
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::guard('rt')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('rt.login')
            ->with('success', 'Anda telah berhasil logout');
    }
}
