@extends('layouts.admin')
@section('title', 'Edit User')

@section('content')

<div class="max-w-2xl space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-3xl font-serif font-bold text-white">
            ✏️ Edit Pengguna
        </h1>
        <p class="text-gray-400 mt-2 text-sm">
            Perbarui informasi akun pengguna{{ $user->role === 'admin' ? ' admin' : '' }}
        </p>
    </div>

    <!-- ERROR ALERT -->
    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-400/30 
                    text-red-300 p-5 rounded-xl backdrop-blur-md space-y-2">
            <p class="font-semibold flex items-center gap-2">
                <span class="text-lg">✗</span> Validasi Gagal
            </p>
            <ul class="list-disc list-inside space-y-1 text-sm ml-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM CARD -->
    <form action="{{ route('admin.users.update', $user) }}" method="POST" 
          class="bg-white/5 backdrop-blur-xl border border-white/10
                 rounded-2xl shadow-2xl shadow-cyan-500/10 
                 p-10 space-y-8">
        @csrf
        @method('PUT')

        <!-- SECTION: DATA DASAR -->
        <div class="border-b border-white/10 pb-8">
            <h2 class="text-lg font-serif font-bold text-cyan-300 mb-6">
                👤 Data Dasar
            </h2>

            <!-- Nama -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-300 mb-3">
                    Nama Lengkap <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg">👤</span>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                           placeholder="Masukkan nama lengkap" required
                           class="w-full pl-12 pr-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-cyan-500
                                  focus:border-transparent transition
                                  @error('name') border-red-500 focus:ring-red-500 @enderror">
                </div>
                @error('name') 
                    <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-3">
                    Email <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg">📧</span>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                           placeholder="nama@email.com" required
                           class="w-full pl-12 pr-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-cyan-500
                                  focus:border-transparent transition
                                  @error('email') border-red-500 focus:ring-red-500 @enderror">
                </div>
                @error('email') 
                    <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> 
                @enderror
            </div>
        </div>

        <!-- SECTION: INFORMASI ROLE -->
        <div>
            <h2 class="text-lg font-serif font-bold text-emerald-300 mb-6">
                🔐 Informasi Role
            </h2>

            <div class="bg-gradient-to-br from-emerald-500/10 to-transparent
                        border border-emerald-400/30 rounded-xl p-6
                        backdrop-blur-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Role Pengguna</p>
                        <p class="text-xl font-bold text-emerald-300">
                            {{ ucfirst($user->role) }}
                        </p>
                    </div>
                    <div class="text-4xl">
                        {{ $user->role === 'admin' ? '👨‍💼' : '👤' }}
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-4 py-2 px-3 bg-white/5 rounded-lg border border-white/10">
                    💡 Role tidak dapat diubah dari sini. Hubungi administrator untuk perubahan role.
                </p>
            </div>
        </div>

        <!-- TOMBOL -->
        <div class="flex gap-4 pt-6">
            <button type="submit" 
                    class="px-8 py-3 rounded-xl font-semibold text-white
                           bg-gradient-to-r from-cyan-500 to-blue-500
                           shadow-lg shadow-cyan-500/30
                           hover:scale-105 transition duration-300">
                💾 Perbarui Data
            </button>

            <a href="{{ route('admin.users.index') }}" 
               class="px-8 py-3 rounded-xl font-semibold text-gray-300
                      border border-white/10 bg-white/5
                      hover:bg-white/10 transition duration-300">
                ← Kembali
            </a>
        </div>
    </form>

    <!-- ADDITIONAL INFO -->
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Created At -->
        <div class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-md">
            <p class="text-gray-400 text-sm mb-2">Akun Terdaftar</p>
            <p class="text-xl font-bold text-white">
                {{ $user->created_at->format('d M Y H:i') }}
            </p>
            <p class="text-xs text-gray-500 mt-2">
                ({{ $user->created_at->diffForHumans() }})
            </p>
        </div>

        <!-- Last Updated -->
        <div class="bg-white/5 border border-white/10 rounded-xl p-6 backdrop-blur-md">
            <p class="text-gray-400 text-sm mb-2">Pembaruan Terakhir</p>
            <p class="text-xl font-bold text-white">
                {{ $user->updated_at->format('d M Y H:i') }}
            </p>
            <p class="text-xs text-gray-500 mt-2">
                ({{ $user->updated_at->diffForHumans() }})
            </p>
        </div>
    </div>

</div>

@endsection
