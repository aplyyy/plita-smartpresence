<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function form()
    {
        return Auth::user()?->status === 'aktif'
            ? redirect(Auth::user()->beranda())
            : view('login');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // akun nonaktif tidak bisa masuk
        if (! Auth::attempt($data + ['status' => 'aktif'])) {
            return back()->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        if (Auth::user()->peran === 'siswa') {
            Auth::logout();

            return back()->withErrors(['username' => 'Siswa masuk lewat aplikasi HP.']);
        }

        $request->session()->regenerate();

        return redirect(Auth::user()->beranda());
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
