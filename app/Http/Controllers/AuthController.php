<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Coba login sebagai Admin
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        // Coba login sebagai Unit Usaha
        if (Auth::guard('unit')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/unit/dashboard');
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
    }

    public function logout(Request $request) {
        if (Auth::guard('admin')->check()) { Auth::guard('admin')->logout(); }
        elseif (Auth::guard('unit')->check()) { Auth::guard('unit')->logout(); }
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}