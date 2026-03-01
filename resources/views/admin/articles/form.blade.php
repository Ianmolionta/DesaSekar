@extends('layouts.admin')
@section('title', $article ? 'Edit Berita' : 'Tambah Berita')

@section('content')

<div class="max-w-3xl">
    <!-- Header -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        {{ $article ? '✏️ Edit Berita' : '📰 Tambah Berita Desa' }}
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
    <form action="{{ $article ? route('admin.articles.update', $article) : route('admin.articles.store') }}" 
          method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-8 space-y-6">
        @csrf
        @if($article) @method('PUT') @endif

        <!-- Judul -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Berita *</label>
            <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" 
                   placeholder="Masukkan judul berita" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('title') border-red-500 @enderror">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Konten -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Konten *</label>
            <textarea name="content" rows="8" placeholder="Masukkan konten berita" required
                      class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('content') border-red-500 @enderror">{{ old('content', $article->content ?? '') }}</textarea>
            @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Slug -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Slug (otomatis) *</label>
            <input type="text" name="slug" value="{{ old('slug', $article->slug ?? '') }}" 
                   placeholder="slug-berita" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('slug') border-red-500 @enderror">
            @error('slug') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Upload Gambar -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Berita</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-green-500 transition" id="imageDropZone">
                <input type="file" name="image" id="imageInput" accept="image/*" class="hidden">
                <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <p class="text-gray-600 font-semibold">Klik untuk upload atau drag & drop gambar</p>
                <p class="text-xs text-gray-500 mt-1">📁 Format: JPEG, PNG, JPG, GIF, WebP (Max 5MB)</p>
            </div>
            @if(isset($article) && is_object($article) && $article->image_url)
                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $article->image_url) }}" alt="Article image" class="h-32 rounded-lg">
                </div>
            @endif
            @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Publish Status -->
        <div>
            <label class="flex items-center gap-3">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" 
                       {{ old('is_published', $article->is_published ?? false) ? 'checked' : '' }}
                       class="w-4 h-4 rounded">
                <span class="text-sm font-semibold text-gray-700">Publikasikan berita ini</span>
            </label>
        </div>

        <!-- Tombol -->
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 font-semibold">
                {{ $article ? '💾 Update' : '✓ Simpan Berita' }}
            </button>
            <a href="{{ route('admin.articles.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 font-semibold">
                ← Kembali
            </a>
        </div>
    </form>
</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('imageDropZone');
    const fileInput = document.getElementById('imageInput');

    // Click to open file dialog
    dropZone.addEventListener('click', () => fileInput.click());

    // Drag and drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-green-500', 'bg-green-50');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-green-500', 'bg-green-50');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-green-500', 'bg-green-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            // Gunakan DataTransfer API untuk set file input
            const dataTransfer = new DataTransfer();
            for (let i = 0; i < files.length; i++) {
                dataTransfer.items.add(files[i]);
            }
            fileInput.files = dataTransfer.files;
            
            // Trigger change event untuk update UI
            fileInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

    // Handle file change untuk preview
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2);
            
            // Ubah text di dropZone untuk menunjukkan file yang dipilih
            const p = dropZone.querySelector('p');
            if (p) {
                p.textContent = `✓ File dipilih: ${fileName} (${fileSize} MB)`;
                p.classList.add('text-green-600');
                p.classList.remove('text-gray-600');
            }
        }
    });
});
</script>
