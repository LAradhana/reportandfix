<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Satu login untuk semua peran (auth bawaan Laravel)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Halaman yang tadi dibuka sebelum diminta login (mis. /lapor). Kalau halaman itu
            // milik peran lain, tujuannya dibuang supaya pengguna tidak berakhir di 403.
            $tujuan = parse_url($request->session()->get('url.intended', ''), PHP_URL_PATH) ?? '';
            $peranTujuan = match (true) {
                str_starts_with($tujuan, '/admin') => 'admin',
                str_starts_with($tujuan, '/teknisi') => 'teknisi',
                $tujuan === '/lapor' || str_starts_with($tujuan, '/pelapor') => 'pelapor',
                default => null, // halaman bersama, mis. /notifikasi
            };

            if ($peranTujuan !== null && $peranTujuan !== Auth::user()->role) {
                $request->session()->forget('url.intended');
            }

            // ke halaman tujuan; kalau tidak ada, ke route 'home' yang mengarahkan sesuai peran
            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    // Registrasi mandiri: akun baru selalu menjadi pelapor
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_user' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'nama_user.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangi kata sandi tidak sama.',
        ]);

        // Peran ditulis di sini, tidak pernah diambil dari form.
        // Password otomatis di-hash oleh cast 'hashed' di model User.
        $user = User::create([
            'nama_user' => $data['nama_user'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'pelapor',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
