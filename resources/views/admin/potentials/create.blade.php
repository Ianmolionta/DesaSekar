@extends('layouts.admin')
@section('title', 'Tambah Potensi')

@section('content')

<div class="max-w-5xl mx-auto space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-4xl font-serif font-bold text-white tracking-wide">
            💼 Tambah Potensi Desa
        </h1>
        <p class="text-gray-400 mt-2">
            Tambahkan potensi unggulan desa dengan tampilan modern & profesional.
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
    <form action="{{ route('admin.potentials.store') }}" 
          method="POST" enctype="multipart/form-data"
          class="relative bg-white/5 backdrop-blur-xl border border-white/10 
                 rounded-3xl p-10 space-y-8 shadow-2xl">

        @csrf

        <!-- Glow Effect -->
        <div class="absolute inset-0 rounded-3xl bg-gradient-to-r 
                    from-emerald-500/10 via-cyan-500/10 to-blue-500/10 
                    blur-2xl opacity-40 pointer-events-none"></div>

        <div class="relative space-y-8">

            <!-- Nama Potensi -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Nama Potensi *
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Pertanian Organik"
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-emerald-400
                              focus:border-emerald-400 transition-all duration-300
                              @error('name') border-red-400 @enderror">
                @error('name') 
                    <span class="text-red-400 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Kategori *
                </label>
                <select name="category" required
                        class="w-full px-5 py-3 rounded-xl bg-white/5 
                               border border-white/10 text-white
                               focus:ring-2 focus:ring-cyan-400
                               focus:border-cyan-400 transition-all duration-300
                               @error('category') border-red-400 @enderror">
                    <option value="" class="bg-gray-900">-- Pilih Kategori --</option>
                    <option value="pertanian" class="bg-gray-900">Pertanian</option>
                    <option value="peternakan" class="bg-gray-900">Peternakan</option>
                    <option value="perdagangan" class="bg-gray-900">Perdagangan</option>
                    <option value="kerajinan" class="bg-gray-900">Kerajinan</option>
                    <option value="pariwisata" class="bg-gray-900">Pariwisata</option>
                    <option value="lainnya" class="bg-gray-900">Lainnya</option>
                </select>
                @error('category') 
                    <span class="text-red-400 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Deskripsi *
                </label>
                <textarea name="description" rows="6" required
                          placeholder="Jelaskan potensi desa ini"
                          class="w-full px-5 py-3 rounded-xl bg-white/5 
                                 border border-white/10 text-white
                                 focus:ring-2 focus:ring-emerald-400
                                 focus:border-emerald-400 transition-all duration-300
                                 @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                @error('description') 
                    <span class="text-red-400 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Potensi Pendukung -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Potensi Pendukung
                </label>
                <textarea name="supporting_potentials" rows="4"
                          placeholder="Contoh: SDM terampil, bahan baku tersedia"
                          class="w-full px-5 py-3 rounded-xl bg-white/5 
                                 border border-white/10 text-white
                                 focus:ring-2 focus:ring-cyan-400
                                 focus:border-cyan-400 transition-all duration-300">{{ old('supporting_potentials') }}</textarea>
            </div>

            <!-- Upload Gambar -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Gambar Potensi
                </label>

                <div class="border-2 border-dashed border-white/20 
                            rounded-2xl p-8 text-center cursor-pointer
                            hover:border-emerald-400 hover:bg-white/5
                            transition-all duration-300"
                     id="imageDropZone">

                    <input type="file" name="image" id="imageInput"
                           accept="image/*" class="hidden">

                    <div class="space-y-2">
                        <div class="text-4xl text-gray-400">📁</div>
                        <p class="text-gray-400 font-semibold">
                            Klik atau drag & drop gambar
                        </p>
                        <p class="text-xs text-gray-500">
                            JPEG, PNG, JPG, GIF, WebP (Max 5MB)
                        </p>
                    </div>
                </div>

                @error('image') 
                    <span class="text-red-400 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Status -->
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked
                       class="w-5 h-5 rounded bg-white/10 border-white/20 text-emerald-400 focus:ring-emerald-400">
                <span class="text-gray-300 font-semibold">
                    Aktifkan potensi ini
                </span>
            </div>

            <!-- BUTTON -->
            <div class="flex gap-4 pt-6">
                <button type="submit"
                        class="px-8 py-3 rounded-2xl font-semibold text-white
                               bg-gradient-to-r from-emerald-500 to-cyan-500
                               hover:scale-105 hover:shadow-[0_0_25px_rgba(16,185,129,0.5)]
                               transition-all duration-300">
                    ✓ Simpan Potensi
                </button>

                <a href="{{ route('admin.potentials.index') }}"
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('imageDropZone');
    const fileInput = document.getElementById('imageInput');

    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-emerald-400','bg-white/10');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-emerald-400','bg-white/10');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-emerald-400','bg-white/10');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2);
            dropZone.querySelector('p').innerHTML =
                `✓ File dipilih: ${fileName} (${fileSize} MB)`;
            dropZone.querySelector('p').classList.add('text-emerald-400');
        }
    });
});
</script>
@endpush