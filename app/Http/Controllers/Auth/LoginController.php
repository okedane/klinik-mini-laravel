<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.signin');
    }

    public function login_proses(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // penting untuk keamanan
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'ADMIN') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin');
            }

            // default USER
            return redirect()->route('user.dashboard')->with('success', 'Berhasil login');
        }

        return back()->withInput($request->only('email'))->with('error', 'Email atau password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // keamanan
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}
