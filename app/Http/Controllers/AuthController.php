<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi input dari form HTML
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Proses Otentikasi langsung mencocokkan array ke tabel users
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Langsung lempar ke route dashboard admin
            return redirect()->route('admin.dashboard');
        }

        // 3. Jika gagal, kembalikan dengan pesan kesalahan
        return back()->withErrors([
            'loginError' => 'Gagal masuk! Cek kembali username dan password Anda.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}