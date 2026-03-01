@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="min-h-screen flex items-center justify-center px-6
    bg-gradient-to-r from-[#020617] via-[#022c22] to-[#020617]
    bg-[length:300%_300%] animate-gradient-slow">

    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative z-10 max-w-5xl w-full grid md:grid-cols-2 gap-12 items-center">

        <!-- LEFT SIDE -->
        <div class="hidden md:block">
            <div class="bg-white/5 backdrop-blur-xl p-12 rounded-3xl
                border border-white/10
                shadow-[0_0_60px_rgba(16,185,129,0.15)]">

                <h2 class="text-4xl font-serif font-bold mb-6 text-white">
                    Selamat Datang
                </h2>

                <p class="text-gray-300 leading-relaxed">
                    Masuk untuk mengelola layanan dan data Desa Sekar.
                    Sistem pelayanan digital yang modern, transparan,
                    dan efisien.
                </p>

                <div class="mt-8">
                    <span class="inline-block px-4 py-1 rounded-full text-xs
                        bg-emerald-400/20 text-emerald-300 font-semibold">
                        Desa Sekar
                    </span>
                </div>
            </div>
        </div>

        <!-- FORM -->
        <div class="bg-white/5 backdrop-blur-xl p-10 rounded-3xl
            border border-white/10
            shadow-[0_0_60px_rgba(16,185,129,0.2)] text-white">

            <h2 class="text-3xl font-serif font-bold text-center mb-8">
                Login Akun
            </h2>

            {{-- ERROR GLOBAL --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-500/10 border border-red-500/30
                    text-red-300 p-4 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- SUCCESS --}}
            @if (session('success'))
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30
                    text-emerald-300 p-4 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR SESSION --}}
            @if (session('error'))
                <div class="mb-6 bg-red-500/10 border border-red-500/30
                    text-red-300 p-4 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="block text-sm text-gray-400 mb-2">
                        Email
                    </label>

                    <input type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 rounded-xl
                        bg-white/5 border border-white/10
                        text-white placeholder-gray-500
                        focus:outline-none focus:border-emerald-400
                        focus:ring-2 focus:ring-emerald-400/30
                        transition @error('email') border-red-500 @enderror">

                    @error('email')
                        <span class="text-red-400 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="block text-sm text-gray-400 mb-2">
                        Password
                    </label>

                    <input type="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 rounded-xl
                        bg-white/5 border border-white/10
                        text-white placeholder-gray-500
                        focus:outline-none focus:border-emerald-400
                        focus:ring-2 focus:ring-emerald-400/30
                        transition @error('password') border-red-500 @enderror">

                    @error('password')
                        <span class="text-red-400 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full py-3 rounded-xl font-semibold text-black
                    bg-gradient-to-r from-emerald-400 to-cyan-400
                    hover:scale-105 hover:shadow-[0_0_30px_rgba(16,185,129,0.4)]
                    transition-all duration-300">
                    Login
                </button>
            </form>

            <!-- REGISTER LINK -->
            <p class="text-sm text-center mt-6 text-gray-400">
                Belum punya akun?
                <a href="{{ route('register') }}"
                   class="text-emerald-400 hover:text-cyan-400 font-semibold transition">
                    Daftar
                </a>
            </p>

        </div>

    </div>

</div>

@endsection
