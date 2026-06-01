<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Wajib di-import untuk proses login

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function index()
    {
        return view('auth.login'); // Sesuaikan dengan nama file blade login Anda
    }

    // Memproses data dari form login
    public function login(Request $request)
    {
        // 1. Validasi input form
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Coba cocokkan data dengan database (tabel users)
        if (Auth::attempt($credentials)) {
            // Jika sukses cocok, amankan session
            $request->session()->regenerate();

            // Alihkan halaman langsung ke dashboard admin
            return redirect()->intended(route('admin.dashboard'));
        }

        // 3. Jika gagal login (email/password salah), kembali ke form dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }
}