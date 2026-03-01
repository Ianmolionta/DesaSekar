@extends('layouts.admin')
@section('title', 'Tambah Berita')

@section('content')

<div class="max-w-5xl mx-auto space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-3xl font-serif font-bold text-white">
            📰 Tambah Berita Desa
        </h1>
        <p class="text-gray-400 mt-1">
            Buat dan publikasikan berita terbaru untuk website desa.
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

    <!-- FORM -->
    <form action="{{ route('admin.articles.store') }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="bg-white/5 backdrop-blur-xl border border-white/10
                 rounded-2xl shadow-[0_0_40px_rgba(0,255,200,0.08)]
                 p-10 space-y-8">
        @csrf

        <!-- JUDUL -->
        <div>
            <label class="block text-sm font-semibold text-cyan-300 mb-2">
                Judul Berita *
            </label>
            <input type="text"
                   name="title"
                   id="titleInput"
                   value="{{ old('title') }}"
                   placeholder="Masukkan judul berita"
                   required
                   class="w-full px-4 py-3 bg-white/5 border border-white/10
                          rounded-xl text-white placeholder-gray-400
                          focus:outline-none focus:ring-2 focus:ring-cyan-400
                          transition
                          @error('title') border-red-500 @enderror">
            @error('title')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- KONTEN -->
        <div>
            <label class="block text-sm font-semibold text-emerald-300 mb-2">
                Konten *
            </label>
            <textarea name="content"
                      rows="8"
                      required
                      placeholder="Masukkan konten berita"
                      class="w-full px-4 py-3 bg-white/5 border border-white/10
                             rounded-xl text-white placeholder-gray-400
                             focus:outline-none focus:ring-2 focus:ring-emerald-400
                             transition
                             @error('content') border-red-500 @enderror">{{ old('content') }}</textarea>
            @error('content')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- SLUG -->
        <div>
            <label class="block text-sm font-semibold text-cyan-300 mb-2">
                Slug (otomatis) *
            </label>
            <input type="text"
                   name="slug"
                   id="slugInput"
                   value="{{ old('slug') }}"
                   required
                   class="w-full px-4 py-3 bg-white/5 border border-white/10
                          rounded-xl text-white placeholder-gray-400
                          focus:outline-none focus:ring-2 focus:ring-cyan-400
                          transition
                          @error('slug') border-red-500 @enderror">
            @error('slug')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- IMAGE UPLOAD -->
        <div>
            <label class="block text-sm font-semibold text-emerald-300 mb-3">
                Gambar Berita
            </label>

            <div id="imageDropZone"
                 class="border-2 border-dashed border-white/20
                        rounded-2xl p-8 text-center cursor-pointer
                        bg-white/5 hover:border-emerald-400
                        hover:bg-white/10 transition-all duration-300">

                <input type="file" name="image" id="imageInput"
                       accept="image/*" class="hidden">

                <div class="space-y-2">
                    <div class="text-4xl">🖼</div>
                    <p class="text-gray-300 font-semibold">
                        Klik atau drag & drop gambar
                    </p>
                    <p class="text-xs text-gray-400">
                        JPEG, PNG, JPG, GIF, WebP (Max 5MB)
                    </p>
                </div>
            </div>

            @error('image')
                <span class="text-red-400 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- PUBLISH -->
        <div class="bg-white/5 border border-white/10 rounded-xl p-4">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox"
                       name="is_published"
                       value="1"
                       checked
                       class="w-5 h-5 rounded text-emerald-400
                              bg-white/10 border-white/20
                              focus:ring-emerald-400">
                <span class="text-sm font-semibold text-white">
                    Publikasikan berita ini
                </span>
            </label>
        </div>

        <!-- BUTTON -->
        <div class="flex gap-4 pt-6">
            <button type="submit"
                    class="px-6 py-3 rounded-xl font-semibold text-white
                           bg-gradient-to-r from-emerald-500 to-cyan-500
                           hover:scale-105 hover:shadow-[0_0_25px_rgba(0,255,200,0.4)]
                           transition-all duration-300">
                ✓ Simpan Berita
            </button>

            <a href="{{ route('admin.articles.index') }}"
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


<script>
document.addEventListener('DOMContentLoaded', function() {

    // AUTO SLUG
    const titleInput = document.getElementById('titleInput');
    const slugInput = document.getElementById('slugInput');

    titleInput.addEventListener('input', function() {
        let slug = this.value
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');

        slugInput.value = slug;
    });

    // DROPZONE
    const dropZone = document.getElementById('imageDropZone');
    const fileInput = document.getElementById('imageInput');

    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-emerald-400', 'bg-white/10');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-emerald-400', 'bg-white/10');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-emerald-400', 'bg-white/10');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
        }
    });

});
</script>