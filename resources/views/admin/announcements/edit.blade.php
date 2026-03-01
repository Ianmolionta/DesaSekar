@extends('layouts.admin')
@section('title', 'Edit Pengumuman')

@section('content')

<div class="max-w-4xl mx-auto space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-3xl font-serif font-bold text-white">
            ✏️ Edit Pengumuman Desa
        </h1>
        <p class="text-gray-400 mt-1">
            Perbarui informasi pengumuman desa dengan tampilan profesional.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-500/10 backdrop-blur-md border border-red-500/30 
                    text-red-300 p-4 rounded-xl">
            <ul class="list-disc list-inside space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM CARD -->
    <form action="{{ route('admin.announcements.update', $announcement) }}" 
          method="POST"
          class="bg-white/5 backdrop-blur-xl border border-white/10
                 rounded-2xl shadow-[0_0_40px_rgba(0,255,200,0.08)]
                 p-8 space-y-8">
        @csrf
        @method('PUT')

        <!-- JUDUL -->
        <div>
            <label class="block text-sm font-semibold text-cyan-300 mb-2">
                Judul Pengumuman *
            </label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $announcement->title) }}"
                   placeholder="Masukkan judul pengumuman"
                   required
                   class="w-full px-4 py-3 bg-white/5 border border-white/10
                          rounded-xl text-white placeholder-gray-400
                          focus:outline-none focus:ring-2 focus:ring-cyan-400
                          focus:border-transparent transition
                          @error('title') border-red-500 @enderror">
            @error('title')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- KONTEN -->
        <div>
            <label class="block text-sm font-semibold text-emerald-300 mb-2">
                Konten Pengumuman *
            </label>
            <textarea name="content"
                      rows="8"
                      placeholder="Masukkan konten pengumuman"
                      required
                      class="w-full px-4 py-3 bg-white/5 border border-white/10
                             rounded-xl text-white placeholder-gray-400
                             focus:outline-none focus:ring-2 focus:ring-emerald-400
                             focus:border-transparent transition
                             @error('content') border-red-500 @enderror">{{ old('content', $announcement->content) }}</textarea>
            @error('content')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- TANGGAL PUBLIKASI -->
        <div>
            <label class="block text-sm font-semibold text-cyan-300 mb-2">
                Tanggal Publikasi
            </label>
            <input type="date"
                   name="published_at"
                   value="{{ old('published_at', $announcement && $announcement->published_at ? $announcement->published_at->format('Y-m-d') : '') }}"
                   class="w-full px-4 py-3 bg-white/5 border border-white/10
                          rounded-xl text-white
                          focus:outline-none focus:ring-2 focus:ring-cyan-400
                          transition
                          @error('published_at') border-red-500 @enderror">
            <p class="text-xs text-gray-400 mt-2">
                📅 Atur tanggal kapan pengumuman ini dipublikasikan
            </p>
            @error('published_at')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- STATUS -->
        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}
                       class="w-5 h-5 rounded text-emerald-400 
                              bg-white/10 border-white/20
                              focus:ring-emerald-400">
                <span class="text-sm font-semibold text-white">
                    Aktifkan pengumuman ini
                </span>
            </label>
        </div>

        <!-- BUTTONS -->
        <div class="flex gap-4 pt-4">
            <button type="submit"
                    class="px-6 py-3 rounded-xl font-semibold text-white
                           bg-gradient-to-r from-emerald-500 to-cyan-500
                           hover:scale-105 hover:shadow-[0_0_25px_rgba(0,255,200,0.4)]
                           transition-all duration-300">
                💾 Update Pengumuman
            </button>

            <a href="{{ route('admin.announcements.index') }}"
               class="px-6 py-3 rounded-xl font-semibold text-gray-300
                      border border-white/20
                      hover:bg-white/10 hover:text-white
                      transition-all duration-300">
                ← Kembali
            </a>
        </div>

    </form>

</div>

@endsection