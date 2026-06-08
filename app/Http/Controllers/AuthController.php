<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan form login aplikasi.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses login user dan memberi pesan error saat kredensial salah.
     */
    public function login(Request $request)
    {
        // Validasi input login sebelum mencocokkan data user.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Logic autentikasi: mengecek email dan password ke tabel users.
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerate session untuk keamanan setelah login berhasil.
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Login berhasil. Selamat datang!');
        }

        // Jika login gagal, kembalikan user ke form login dengan pesan error.
        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Mengakhiri sesi user yang sedang login.
     */
    public function logout(Request $request)
    {
        // Menghapus status login user.
        Auth::logout();

        // Menghapus session lama agar tidak bisa dipakai kembali.
        $request->session()->invalidate();

        // Membuat token CSRF baru setelah logout.
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }
}
