<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Proses login
     */
    public function store(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ], [
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'password.required' => 'Password harus diisi',
            ]);

            // Coba login
            if (!auth()->attempt($credentials)) {
                return back()->withErrors([
                    'email' => 'Email atau password tidak sesuai',
                ])->withInput($request->except('password'));
            }

            $request->session()->regenerate();

            $user = auth()->user();

            if ($user->role === 'admin') {
                return redirect('/admin/dashboard')->with('success', 'Selamat datang Admin!');
            }

            return redirect('/dashboard')->with('success', 'Login berhasil! Selamat datang.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'general' => 'Terjadi kesalahan saat login: ' . $e->getMessage(),
            ])->withInput($request->except('password'));
        }
    }


    /**
     * Logout
     */
    public function destroy(Request $request)
    {
        try {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('success', 'Logout berhasil');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Terjadi kesalahan saat logout');
        }
    }
}
