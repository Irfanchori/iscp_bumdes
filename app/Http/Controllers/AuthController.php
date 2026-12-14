<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Deteksi apakah input berupa email atau username
        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $remember = $request->boolean('remember');

        $authAttempt = [
            $loginField => $credentials['username'],
            'password'  => $credentials['password'],
        ];

        // 1. Coba login sebagai Admin
        if (Auth::guard('admin')->attempt($authAttempt, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        // 2. Coba login sebagai Unit Usaha
        if (Auth::guard('unit')->attempt($authAttempt, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/unit/dashboard');
        }

        // Jika gagal keduanya
        return back()->withErrors([
            'username' => 'Username/Email atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('unit')->check()) {
            Auth::guard('unit')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}