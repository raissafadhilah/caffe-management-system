<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
{
    // Comment sementara supaya selalu tampil login
    // if (Auth::check() && Auth::user()->role === 'admin') {
    //     return redirect()->route('produk.index');
    // }
    return view('admin.login');
}


    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::user()->role === 'admin') {
                // Login sukses dan role admin
                return redirect()->route('produk.index');
            } else {
                Auth::logout();
                return back()->withErrors(['email' => 'Anda tidak memiliki akses sebagai admin.']);
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }
}
