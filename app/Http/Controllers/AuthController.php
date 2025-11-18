<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        // Jika user sudah login, redirect sesuai role
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('siswa.index'); // admin ke halaman siswa
            } elseif ($user->role === 'guru') {
                return redirect()->route('kehadiran.index'); // guru ke halaman kehadiran
            }
        }

        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect sesuai role
            if ($user->role === 'admin') {
                return redirect()->route('siswa.index'); // admin ke halaman siswa
            } elseif ($user->role === 'guru') {
                return redirect()->route('kehadiran.index'); // guru ke halaman kehadiran
            }

            // fallback default
            return redirect('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
