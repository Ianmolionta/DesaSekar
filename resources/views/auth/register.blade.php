@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center pt-20 pb-10">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">
            Daftar Akun
        </h2>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 p-3 rounded border border-red-200">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-4 text-sm text-luxury-gold bg-yellow-50 p-3 rounded border border-yellow-200">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block text-sm text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                          class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-luxury-gold/30 @error('name') border-red-500 @enderror">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-luxury-gold/30 @error('email') border-red-500 @enderror">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-luxury-gold/30 @error('password') border-red-500 @enderror">
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-luxury-gold/30 @error('password_confirmation') border-red-500 @enderror">
                @error('password_confirmation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-center">
                <button class="px-6 py-2 rounded-full
                    border border-red-400 text-red-400
                    hover:bg-red-500 hover:text-white transition">
                    Daftar
                </button>
            </div>

        </form>

        <p class="text-sm text-center mt-4 text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-luxury-gold hover:underline font-semibold">
                Login
            </a>
        </p>
    </div>
</div>
@endsection
