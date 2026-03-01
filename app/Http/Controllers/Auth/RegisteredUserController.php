<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed', Rules\Password::defaults()],
            ], [
                'name.required' => 'Nama harus diisi',
                'name.string' => 'Nama harus berupa teks',
                'name.max' => 'Nama maksimal 255 karakter',
                'email.required' => 'Email harus diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'password.required' => 'Password harus diisi',
                'password.min' => 'Password minimal 8 karakter',
                'password.confirmed' => 'Konfirmasi password tidak sesuai',
            ]);

            // Cek apakah user sudah ada dengan email yang sama
            $existingUser = User::where('email', $validated['email'])->first();
            if ($existingUser) {
                return back()->withErrors([
                    'email' => 'Email sudah terdaftar di sistem',
                ])->withInput($request->except('password', 'password_confirmation'));
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'user',
            ]);

            event(new Registered($user));

            auth()->login($user);

            return redirect('/dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di sistem desa.');

        } catch (\Exception $e) {
            return back()->withErrors([
                'general' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ])->withInput($request->except('password', 'password_confirmation'));
        }
    }
}
