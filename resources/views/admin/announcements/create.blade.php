@extends('layouts.admin')
@section('title', 'Tambah Pengumuman')

@section('content')

<div class="max-w-5xl mx-auto space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-4xl font-serif font-bold text-white tracking-wide">
            📢 Tambah Pengumuman Desa
        </h1>
        <p class="text-gray-400 mt-2">
            Buat dan publikasikan informasi resmi desa dengan tampilan profesional.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-500/10 backdrop-blur-xl border border-red-500/30 
                    text-red-300 p-5 rounded-2xl shadow-lg">
            <ul class="list-disc list-inside space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM CARD -->
    <form action="{{ route('admin.announcements.store') }}" 
          method="POST"
          class="relative bg-white/5 backdrop-blur-xl border border-white/10 
                 rounded-3xl p-10 space-y-8 shadow-2xl">

        @csrf

        <!-- Glow Background -->
        <div class="absolute inset-0 rounded-3xl bg-gradient-to-r 
                    from-blue-500/10 via-cyan-500/10 to-emerald-500/10 
                    blur-2xl opacity-40 pointer-events-none"></div>

        <div class="relative space-y-8">

            <!-- Judul -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Judul Pengumuman *
                </label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       placeholder="Masukkan judul pengumuman"
                       required
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-cyan-400
                              focus:border-cyan-400
                              transition-all duration-300">
            </div>

            <!-- Konten -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Konten Pengumuman *
                </label>
                <textarea name="content" rows="8"
                          placeholder="Masukkan konten pengumuman"
                          required
                          class="w-full px-5 py-3 rounded-xl bg-white/5 
                                 border border-white/10 text-white
                                 focus:ring-2 focus:ring-blue-400
                                 focus:border-blue-400
                                 transition-all duration-300">{{ old('content') }}</textarea>
            </div>

            <!-- Tanggal Publikasi -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Tanggal Publikasi
                </label>
                <input type="date" name="published_at"
                       value="{{ old('published_at', now()->format('Y-m-d')) }}"
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-emerald-400
                              focus:border-emerald-400
                              transition-all duration-300">

                <p class="text-xs text-gray-500 mt-2">
                    📅 Pilih tanggal publikasi untuk pengumuman ini
                </p>
            </div>

            <!-- Status -->
            <div class="flex items-center gap-3 pt-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked
                       class="w-5 h-5 rounded bg-white/10 border-white/20
                              text-emerald-400 focus:ring-emerald-400">
                <span class="text-gray-300 font-semibold">
                    Aktifkan pengumuman ini
                </span>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-6">

                <button type="submit"
                        class="px-8 py-3 rounded-2xl font-semibold text-white
                               bg-gradient-to-r from-blue-500 to-cyan-500
                               hover:scale-105 
                               hover:shadow-[0_0_25px_rgba(59,130,246,0.5)]
                               transition-all duration-300">
                    ✓ Simpan Pengumuman
                </button>

                <a href="{{ route('admin.announcements.index') }}"
                   class="px-8 py-3 rounded-2xl font-semibold
                          border border-white/20 text-gray-300
                          hover:bg-white/10 hover:text-white
                          transition-all duration-300">
                    ← Kembali
                </a>

            </div>

        </div>
    </form>
</div>

@endsection