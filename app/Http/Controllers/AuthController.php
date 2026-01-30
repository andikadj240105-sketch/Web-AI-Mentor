<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Proses Login
    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Coba Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // 3. Cek Role User & Arahkan ke Halaman yang Benar
            $role = Auth::user()->role;

            // ... di dalam function login ...

if ($role === 'admin') {
    return redirect('/admin');
} elseif ($role === 'educator') {
    return redirect('/educator');
} else {
    // UBAH INI: Jangan '/home', tapi '/mentors'
    return redirect('/mentors'); 
}
        }

        // 4. Jika Gagal
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // Proses Logout
    // Proses Logout
    public function logout(Request $request)
    {
        // 1. SIMPAN DULU ROLENYA SEBELUM LOGOUT
        // Kita butuh variabel ini karena setelah Auth::logout(), data user akan hilang.
        $role = null;
        if (Auth::check()) {
            $role = Auth::user()->role;
        }

        // 2. LAKUKAN PROSES LOGOUT (Sama seperti sebelumnya)
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 3. LOGIKA PENGARAHAN (REDIRECT)
        // Jika yang logout adalah Admin atau Educator -> Balik ke Portal
        if ($role === 'admin' || $role === 'educator') {
            return redirect('/login-portal');
        }

        // Jika yang logout adalah User biasa (atau role tidak terbaca) -> Balik ke Landing Page
        return redirect('/'); 
    }
}