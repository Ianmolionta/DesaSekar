@extends('layouts.admin')

@section('title', 'Edit Social Media Link')

@section('content')

<div class="max-w-2xl space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-3xl font-serif font-bold text-white">
            ✏️ Edit Social Media Link
        </h1>
        <p class="text-gray-400 mt-2 text-sm">
            Perbarui platform dan tautan media sosial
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
    <form action="{{ route('admin.social-links.update', $socialLink) }}" 
          method="POST"
          class="bg-white/5 backdrop-blur-xl border border-white/10
                 rounded-2xl shadow-2xl shadow-cyan-500/10 
                 p-10 space-y-8">
        @csrf
        @method('PUT')

        <!-- PLATFORM -->
        <div>
            <label class="block text-sm font-semibold text-gray-300 mb-3">
                Platform <span class="text-red-400">*</span>
            </label>

            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg">🌐</span>
                <select name="platform"
                        class="w-full pl-12 pr-4 py-3 bg-white/5 border border-white/10
                               rounded-xl text-white
                               focus:outline-none focus:ring-2 focus:ring-cyan-500
                               focus:border-transparent transition
                               @error('platform') border-red-500 focus:ring-red-500 @enderror">

                    <option value="" class="bg-gray-900">-- Pilih Platform --</option>
                    <option value="instagram" class="bg-gray-900"
                        {{ old('platform', $socialLink->platform) === 'instagram' ? 'selected' : '' }}>
                        Instagram
                    </option>
                    <option value="whatsapp" class="bg-gray-900"
                        {{ old('platform', $socialLink->platform) === 'whatsapp' ? 'selected' : '' }}>
                        WhatsApp
                    </option>
                    <option value="facebook" class="bg-gray-900"
                        {{ old('platform', $socialLink->platform) === 'facebook' ? 'selected' : '' }}>
                        Facebook
                    </option>
                </select>
            </div>

            @error('platform')
                <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- URL -->
        <div>
            <label class="block text-sm font-semibold text-gray-300 mb-3">
                URL <span class="text-red-400">*</span>
            </label>

            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg">🔗</span>
                <input type="url" 
                       name="url" 
                       value="{{ old('url', $socialLink->url) }}"
                       placeholder="https://instagram.com/yourprofile"
                       class="w-full pl-12 pr-4 py-3 bg-white/5 border border-white/10
                              rounded-xl text-white placeholder-gray-500
                              focus:outline-none focus:ring-2 focus:ring-cyan-500
                              focus:border-transparent transition
                              @error('url') border-red-500 focus:ring-red-500 @enderror">
            </div>

            @error('url')
                <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- STATUS TOGGLE -->
        <div>
            <label class="block text-sm font-semibold text-gray-300 mb-3">
                Status
            </label>

            <div class="flex items-center gap-4 bg-white/5 border border-white/10 
                        rounded-xl px-6 py-4 backdrop-blur-md">

                <input type="checkbox"
                       name="is_active"
                       value="1"
                       {{ old('is_active', $socialLink->is_active) ? 'checked' : '' }}
                       class="w-5 h-5 text-cyan-500 rounded focus:ring-2 focus:ring-cyan-500">

                <span class="text-white font-semibold">
                    Aktifkan link ini
                </span>

            </div>

            <p class="text-xs text-gray-500 mt-2">
                Jika dinonaktifkan, link tidak akan ditampilkan di website.
            </p>
        </div>

        <!-- BUTTONS -->
        <div class="flex gap-4 pt-6">

            <button type="submit"
                    class="px-8 py-3 rounded-xl font-semibold text-white
                           bg-gradient-to-r from-cyan-500 to-blue-500
                           shadow-lg shadow-cyan-500/30
                           hover:scale-105 transition duration-300">
                💾 Update Link
            </button>

            <a href="{{ route('admin.social-links.index') }}"
               class="px-8 py-3 rounded-xl font-semibold text-gray-300
                      border border-white/10 bg-white/5
                      hover:bg-white/10 transition duration-300">
                ← Kembali
            </a>

        </div>

    </form>

</div>

@endsection