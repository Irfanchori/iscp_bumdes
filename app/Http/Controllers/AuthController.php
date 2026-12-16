<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\UnitUsaha;

class AuthController extends Controller
{
    // ==========================================
    // LOGIN & LOGOUT
    // ==========================================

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

    // ==========================================
    // LUPA PASSWORD (SIMULASI RINGAN)
    // ==========================================

    // 1. Tampilkan form verifikasi username & email
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // 2. Verifikasi kecocokan username dan email akun terdaftar
    public function verifyForgotPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'email'    => 'required|email',
        ], [
            'username.required' => 'Username wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
        ]);

        $username = $request->input('username');
        $email    = $request->input('email');

        // Cek di tabel Admin terlebih dahulu
        $admin = Admin::where('username', $username)->where('email', $email)->first();
        if ($admin) {
            $request->session()->put('reset_guard', 'admin');
            $request->session()->put('reset_id', $admin->id_admin);
            return redirect('/reset-password');
        }

        // Cek di tabel Unit Usaha
        $unit = UnitUsaha::where('username', $username)->where('email', $email)->first();
        if ($unit) {
            $request->session()->put('reset_guard', 'unit');
            $request->session()->put('reset_id', $unit->id_unit_usaha);
            return redirect('/reset-password');
        }

        // Jika tidak ada yang cocok
        return back()->withErrors([
            'username' => 'Username dan Email tidak cocok dengan akun terdaftar.',
        ])->onlyInput('username');
    }

    // 3. Tampilkan form atur ulang password baru
    public function showResetPassword(Request $request)
    {
        if (!$request->session()->has('reset_guard') || !$request->session()->has('reset_id')) {
            return redirect('/lupa-password')->withErrors([
                'username' => 'Silakan verifikasi akun terlebih dahulu.',
            ]);
        }

        return view('auth.reset-password');
    }

    // 4. Simpan password baru
    public function updateResetPassword(Request $request)
    {
        $guard = $request->session()->get('reset_guard');
        $id    = $request->session()->get('reset_id');

        if (!$guard || !$id) {
            return redirect('/lupa-password')->withErrors([
                'username' => 'Sesi pemulihan telah berakhir. Silakan verifikasi ulang.',
            ]);
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password baru.',
        ]);

        if ($guard === 'admin') {
            $user = Admin::findOrFail($id);
        } else {
            $user = UnitUsaha::findOrFail($id);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Bersihkan sesi pemulihan
        $request->session()->forget(['reset_guard', 'reset_id']);

        return redirect('/login')->with('success', 'Password berhasil diubah. Silakan login dengan password baru Anda.');
    }
}