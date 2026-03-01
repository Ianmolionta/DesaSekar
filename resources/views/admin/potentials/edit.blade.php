@extends('layouts.admin')
@section('title', 'Edit Potensi')

@section('content')

<div class="max-w-5xl mx-auto space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-4xl font-serif font-bold text-white tracking-wide">
            ✏️ Edit Potensi
        </h1>
        <p class="text-gray-400 mt-2">
            Perbarui informasi potensi desa dengan tampilan modern & profesional.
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
    <form action="{{ route('admin.potentials.update', $potential) }}" 
          method="POST" enctype="multipart/form-data"
          class="relative bg-white/5 backdrop-blur-xl border border-white/10 
                 rounded-3xl p-10 space-y-8 shadow-2xl">

        @csrf
        @method('PUT')

        <!-- Glow -->
        <div class="absolute inset-0 rounded-3xl bg-gradient-to-r 
                    from-emerald-500/10 via-cyan-500/10 to-blue-500/10 
                    blur-2xl opacity-40 pointer-events-none"></div>

        <div class="relative space-y-8">

            <!-- Nama -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Nama Potensi *
                </label>
                <input type="text" name="name"
                       value="{{ old('name', $potential->name) }}" required
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-emerald-400
                              focus:border-emerald-400 transition-all duration-300">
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
                               focus:border-cyan-400 transition-all duration-300">

                    @foreach(['pertanian','peternakan','perdagangan','kerajinan','pariwisata','lainnya'] as $cat)
                        <option value="{{ $cat }}"
                            {{ old('category', $potential->category) === $cat ? 'selected' : '' }}
                            class="bg-gray-900">
                            {{ ucfirst($cat) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Deskripsi *
                </label>
                <textarea name="description" rows="6" required
                          class="w-full px-5 py-3 rounded-xl bg-white/5 
                                 border border-white/10 text-white
                                 focus:ring-2 focus:ring-emerald-400
                                 focus:border-emerald-400 transition-all duration-300">{{ old('description', $potential->description) }}</textarea>
            </div>

            <!-- Supporting -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Potensi Pendukung
                </label>
                <textarea name="supporting_potentials" rows="4"
                          class="w-full px-5 py-3 rounded-xl bg-white/5 
                                 border border-white/10 text-white
                                 focus:ring-2 focus:ring-cyan-400
                                 focus:border-cyan-400 transition-all duration-300">{{ old('supporting_potentials', $potential->supporting_potentials) }}</textarea>
            </div>

            <!-- Upload -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Gambar Potensi
                </label>

                <div id="imageDropZone"
                     class="border-2 border-dashed border-white/20 
                            rounded-2xl p-8 text-center cursor-pointer
                            hover:border-emerald-400 hover:bg-white/5
                            transition-all duration-300">

                    <input type="file" name="image" id="imageInput"
                           accept="image/*" class="hidden">

                    <div class="space-y-2">
                        <div class="text-4xl text-gray-400">📁</div>
                        <p class="text-gray-400 font-semibold">
                            Klik atau drag & drop gambar baru
                        </p>
                        <p class="text-xs text-gray-500">
                            JPEG, PNG, JPG, GIF, WebP (Max 5MB)
                        </p>
                    </div>
                </div>

                @if($potential->image_url)
                <div class="mt-6">
                    <p class="text-gray-400 text-sm mb-3">Gambar Saat Ini:</p>
                    <img src="{{ asset('storage/' . $potential->image_url) }}"
                         class="h-40 rounded-2xl shadow-lg border border-white/10">
                </div>
                @endif
            </div>

            <!-- Status -->
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $potential->is_active) ? 'checked' : '' }}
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
                    💾 Update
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
        fileInput.files = e.dataTransfer.files;
        fileInput.dispatchEvent(new Event('change'));
    });
});
</script>
@endpush