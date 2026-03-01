@extends('layouts.admin')
@section('title', $potential ? 'Edit Potensi' : 'Tambah Potensi')

@section('content')

<div class="max-w-3xl">
    <!-- Header -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        {{ $potential ? '✏️ Edit Potensi' : '💼 Tambah Potensi Desa' }}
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
    <form action="{{ $potential ? route('admin.potentials.update', $potential) : route('admin.potentials.store') }}" 
          method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-8 space-y-6">
        @csrf
        @if($potential) @method('PUT') @endif

        <!-- Nama Potensi -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Potensi *</label>
            <input type="text" name="name" value="{{ old('name', $potential->name ?? '') }}" 
                   placeholder="Contoh: Pertanian Organik, UMKM Batik" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 @error('name') border-red-500 @enderror">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Kategori -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori *</label>
            <select name="category" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 @error('category') border-red-500 @enderror">
                <option value="">-- Pilih Kategori --</option>
                <option value="pertanian" {{ old('category', $potential->category ?? '') === 'pertanian' ? 'selected' : '' }}>Pertanian</option>
                <option value="peternakan" {{ old('category', $potential->category ?? '') === 'peternakan' ? 'selected' : '' }}>Peternakan</option>
                <option value="perdagangan" {{ old('category', $potential->category ?? '') === 'perdagangan' ? 'selected' : '' }}>Perdagangan</option>
                <option value="kerajinan" {{ old('category', $potential->category ?? '') === 'kerajinan' ? 'selected' : '' }}>Kerajinan</option>
                <option value="pariwisata" {{ old('category', $potential->category ?? '') === 'pariwisata' ? 'selected' : '' }}>Pariwisata</option>
                <option value="lainnya" {{ old('category', $potential->category ?? '') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
            @error('category') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi *</label>
            <textarea name="description" rows="6" placeholder="Jelaskan potensi desa ini" required
                      class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 @error('description') border-red-500 @enderror">{{ old('description', $potential->description ?? '') }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Potensi Pendukung -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Potensi Pendukung (opsional)</label>
            <textarea name="supporting_potentials" rows="4" placeholder="Contoh: SDM terampil, Bahan baku lokal tersedia"
                      class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 @error('supporting_potentials') border-red-500 @enderror">{{ old('supporting_potentials', $potential->supporting_potentials ?? '') }}</textarea>
            @error('supporting_potentials') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Upload Gambar -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Potensi</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-purple-500 transition" id="imageDropZone">
                <input type="file" name="image" id="imageInput" accept="image/*" class="hidden">
                <svg class="w-12 h-12 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <p class="text-gray-600 font-semibold">Klik untuk upload atau drag & drop gambar</p>
                <p class="text-xs text-gray-500 mt-1">📁 Format: JPEG, PNG, JPG, GIF, WebP (Max 5MB)</p>
            </div>
            @if(isset($potential) && is_object($potential) && $potential->image_url)
                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $potential->image_url) }}" alt="Potential image" class="h-32 rounded-lg">
                </div>
            @endif
            @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Status Aktif -->
        <div>
            <label class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" 
                       {{ old('is_active', $potential->is_active ?? true) ? 'checked' : '' }}
                       class="w-4 h-4 rounded">
                <span class="text-sm font-semibold text-gray-700">Aktifkan potensi ini</span>
            </label>
        </div>

        <!-- Tombol -->
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 font-semibold">
                {{ $potential ? '💾 Update' : '✓ Simpan Potensi' }}
            </button>
            <a href="{{ route('admin.potentials.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 font-semibold">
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
        dropZone.classList.add('border-purple-500', 'bg-purple-50');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-purple-500', 'bg-purple-50');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-purple-500', 'bg-purple-50');
        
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
