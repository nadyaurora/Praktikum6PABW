<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Untuk menangani data dari form login
use Illuminate\Support\Facades\Auth; // Untuk proses login, logout, dan autentikasi

class LoginController extends Controller
{
    /**
     * Menampilkan halaman form login.
     */
    public function create()
    {
        return view('auth.login'); // Menampilkan view: resources/views/auth/login.blade.php
    }

    /**
     * Memproses data login dari pengguna.
     */
    public function store(Request $request)
    {
        // Validasi input email dan password
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba autentikasi (login) pengguna
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerasi session agar aman dari session fixation
            $request->session()->regenerate();

            // Redirect ke halaman dashboard (atau halaman terakhir yang dituju)
            return redirect()->intended('dashboard');
        }

        // Jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Logout pengguna dan hapus session.
     */
    public function destroy(Request $request)
    {
        Auth::logout(); // Hapus status login
        $request->session()->invalidate(); // Hapus semua data session
        $request->session()->regenerateToken(); // Regenerasi token CSRF untuk keamanan

        return redirect('/'); // Kembali ke halaman utama (welcome)
    }
}