<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginDevisi(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'nip' => $request->nip,
            'password' => $request->password,
            'role' => 'opd',
        ])) {
            $request->session()->regenerate();
            return redirect()->route('devisi.laporan');
        }
        else
            {
                return back()->with('errorLogin', 'NIP atau password salah');
            }
    }

    public function logoutDevisi(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.devisi.login');
    }

    public function loginMasyarakat(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();
            return redirect()->route('masyarakat.dashboard');
        }
        else{
            return back()->with('loginError', 'email atau password salah');
        }
    }

    public function logoutMasyarakat(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.masyarakat.login');
    }

    public function logoutAdmin(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

}
