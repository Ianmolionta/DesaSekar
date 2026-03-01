@extends('layouts.admin')
@section('title', $announcement ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')

<div class="max-w-3xl">
    <!-- Header -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        {{ $announcement ? '✏️ Edit Pengumuman' : '📢 Tambah Pengumuman Desa' }}
    </h1>

    @if ($errors->any())
        <div class="mb-6 bg-red-100 text-red-700 p-4 rounded-lg border border-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" 
          method="POST" class="bg-white rounded-xl shadow p-8 space-y-6">
        @csrf
        @if($announcement) @method('PUT') @endif

        <!-- Judul -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Pengumuman *</label>
            <input type="text" name="title" value="{{ old('title', $announcement->title ?? '') }}" 
                   placeholder="Masukkan judul pengumuman" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Konten -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Konten Pengumuman *</label>
            <textarea name="content" rows="8" placeholder="Masukkan konten pengumuman" required
                      class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('content') border-red-500 @enderror">{{ old('content', $announcement->content ?? '') }}</textarea>
            @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Tanggal Publikasi -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Publikasi</label>
            <input type="date" name="published_at" 
                   value="{{ old('published_at', $announcement && $announcement->published_at ? $announcement->published_at->format('Y-m-d') : '') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('published_at') border-red-500 @enderror">
            <p class="text-xs text-gray-500 mt-1">📅 Pilih tanggal publikasi untuk pengumuman ini</p>
            @error('published_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Status Aktif -->
        <div>
            <label class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" 
                       {{ old('is_active', $announcement->is_active ?? true) ? 'checked' : '' }}
                       class="w-4 h-4 rounded">
                <span class="text-sm font-semibold text-gray-700">Aktifkan pengumuman ini</span>
            </label>
        </div>

        <!-- Tombol -->
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                {{ $announcement ? '💾 Update' : '✓ Simpan Pengumuman' }}
            </button>
            <a href="{{ route('admin.announcements.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 font-semibold">
                ← Kembali
            </a>
        </div>
    </form>
</div>

@endsection
