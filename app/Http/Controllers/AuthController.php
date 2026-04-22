<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (session()->has('log_in')) return redirect()->route('products');

        $saved_username = $request->cookie('remember_user', '');
        return view('login', compact('saved_username'));
    }

    public function login(Request $request)
    {
        $email = trim($request->input('email', ''));
        $password = trim($request->input('password', ''));
        $remember = $request->has('remember');

        $valid_email = 'admin@gmail.com';
        $valid_password = 'admin123';

        if ($email === $valid_email && $password === $valid_password) {
            session(['log_in' => true, 'email' => $email]);

            if ($remember) {
                Cookie::queue('remember_user', $valid_email, 43200); // 30 hari
            } else {
                Cookie::queue(Cookie::forget('remember_user'));
            }

            return redirect()->route('products');
        }

        return back()->with('error', 'Login gagal! Email atau password salah.');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
