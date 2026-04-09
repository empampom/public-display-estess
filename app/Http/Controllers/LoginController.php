<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Dummy login: username = admin, password = @lay_konfigurasi
        if (
            $request->username === 'admin' &&
            $request->password === '@lay_konfigurasi'
        ) {
            Session::put('is_konfigurasi_login', true);
            return redirect()->route('konfigurasi.index');
        }
        return back()->withInput()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        Session::forget('is_konfigurasi_login');
        return redirect()->route('login.konfigurasi');
    }
}
