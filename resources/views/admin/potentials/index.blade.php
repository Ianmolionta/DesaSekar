@extends('layouts.admin')
@section('title', 'Kelola Potensi Desa')

@section('content')

<div class="space-y-10 text-white">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-serif font-bold">
            💼 Kelola Potensi Desa
        </h1>

        <a href="{{ route('admin.potentials.create') }}"
           class="px-6 py-3 rounded-xl font-semibold text-black
           bg-gradient-to-r from-emerald-400 to-cyan-400
           hover:scale-105 hover:shadow-[0_0_25px_rgba(16,185,129,0.4)]
           transition-all duration-300">
            + Tambah Potensi
        </a>
    </div>

    <!-- SUCCESS -->
    @if (session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/30
            text-emerald-300 p-4 rounded-xl backdrop-blur">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- TABLE CONTAINER -->
    <div class="bg-white/5 backdrop-blur-xl rounded-3xl
        border border-white/10 overflow-hidden
        shadow-[0_0_50px_rgba(16,185,129,0.08)]">

        @if($potentials->count() > 0)

            <table class="w-full text-sm">
                <thead class="border-b border-white/10 bg-white/5">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-300">Nama Potensi</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-300">Kategori</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-300">Status</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-300">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">

                    @foreach($potentials as $potential)
                        <tr class="hover:bg-white/5 transition">

                            <!-- Nama -->
                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $potential->name }}
                            </td>

                            <!-- Kategori -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    bg-emerald-400/15 text-emerald-300 border border-emerald-400/30">
                                    {{ ucfirst($potential->category) }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $potential->is_active
                                        ? 'bg-emerald-400/15 text-emerald-300 border border-emerald-400/30'
                                        : 'bg-red-400/15 text-red-300 border border-red-400/30' }}">
                                    {{ $potential->is_active ? '✓ Aktif' : '⊗ Nonaktif' }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-center">
                                <div class="flex gap-4 justify-center">

                                    <button type="button" 
                                            onclick="openDetailModal({{ $potential->id }}, '{{ addslashes($potential->name) }}', '{{ addslashes($potential->category) }}', '{{ addslashes($potential->description) }}', '{{ addslashes($potential->supporting_potentials ?? '') }}', '{{ $potential->image_url ? asset('storage/' . $potential->image_url) : '' }}', {{ $potential->is_active ? 'true' : 'false' }})"
                                            class="text-blue-400 hover:text-blue-300 font-semibold transition">
                                        👁️ Lihat Detail
                                    </button>

                                    <a href="{{ route('admin.potentials.edit', $potential) }}"
                                       class="text-emerald-400 hover:text-cyan-400 font-semibold transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.potentials.destroy', $potential) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin hapus potensi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-400 hover:text-red-300 font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>

        @else

            <div class="text-center py-16 text-gray-400">
                📭 Belum ada potensi.
                <a href="{{ route('admin.potentials.create') }}"
                   class="text-emerald-400 hover:text-cyan-400 font-semibold">
                    Tambah potensi sekarang
                </a>
            </div>

        @endif

    </div>

</div>

<!-- FLOATING WINDOW / MODAL DETAIL POTENSI -->
<div id="detailModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 shadow-2xl 
                max-w-2xl w-full max-h-[90vh] overflow-y-auto animate-in fade-in zoom-in duration-300">
        
        <!-- Header -->
        <div class="sticky top-0 bg-gradient-to-r from-purple-600/20 to-pink-600/20 border-b border-white/10 
                    px-8 py-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                💼 <span id="modalTitle">Detail Potensi</span>
            </h2>
            <button type="button" onclick="closeDetailModal()" 
                    class="text-gray-400 hover:text-white text-2xl transition">
                ✕
            </button>
        </div>

        <!-- Body -->
        <div class="px-8 py-6 space-y-6">

            <!-- Nama Potensi -->
            <div>
                <label class="text-sm font-semibold text-gray-300 mb-2 block">Nama Potensi</label>
                <div id="modalName" class="text-white font-semibold text-lg bg-white/5 rounded-lg px-4 py-3 border border-white/10">
                    -
                </div>
            </div>

            <!-- Kategori -->
            <div>
                <label class="text-sm font-semibold text-gray-300 mb-2 block">Kategori</label>
                <div id="modalCategory" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                                              bg-purple-400/15 text-purple-300 border border-purple-400/30">
                    -
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="text-sm font-semibold text-gray-300 mb-2 block">Status</label>
                <div id="modalStatus" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                          bg-emerald-400/15 text-emerald-300 border border-emerald-400/30">
                    -
                </div>
            </div>

            <!-- Gambar -->
            <div id="imageContainer" class="hidden">
                <label class="text-sm font-semibold text-gray-300 mb-2 block">Gambar Potensi</label>
                <img id="modalImage" src="" alt="Gambar potensi" class="w-full rounded-lg border border-white/10 shadow-lg">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="text-sm font-semibold text-gray-300 mb-2 block">Deskripsi</label>
                <div id="modalDescription" class="text-gray-300 bg-white/5 rounded-lg px-4 py-3 border border-white/10 whitespace-pre-wrap leading-relaxed">
                    -
                </div>
            </div>

            <!-- Potensi Pendukung -->
            <div id="supportingContainer" class="hidden">
                <label class="text-sm font-semibold text-gray-300 mb-2 block">Potensi Pendukung</label>
                <div id="modalSupporting" class="text-gray-300 bg-white/5 rounded-lg px-4 py-3 border border-white/10 whitespace-pre-wrap leading-relaxed">
                    -
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="sticky bottom-0 bg-white/5 border-t border-white/10 px-8 py-4 flex gap-4 justify-end">
            <button type="button" onclick="closeDetailModal()" 
                    class="px-6 py-2 rounded-lg bg-gray-600 text-white hover:bg-gray-700 transition font-semibold">
                Tutup
            </button>
        </div>

    </div>
</div>

@endsection

<script>
function openDetailModal(id, name, category, description, supporting, imageUrl, isActive) {
    // Set nilai-nilai ke modal
    document.getElementById('modalTitle').textContent = name;
    document.getElementById('modalName').textContent = name;
    document.getElementById('modalCategory').textContent = category.charAt(0).toUpperCase() + category.slice(1);
    document.getElementById('modalDescription').textContent = description || '-';
    
    // Set status
    const statusDiv = document.getElementById('modalStatus');
    if (isActive) {
        statusDiv.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-400/15 text-emerald-300 border border-emerald-400/30';
        statusDiv.textContent = '✓ Aktif';
    } else {
        statusDiv.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-400/15 text-red-300 border border-red-400/30';
        statusDiv.textContent = '⊗ Nonaktif';
    }

    // Set potensi pendukung
    const supportingContainer = document.getElementById('supportingContainer');
    if (supporting && supporting.trim() !== '') {
        document.getElementById('modalSupporting').textContent = supporting;
        supportingContainer.classList.remove('hidden');
    } else {
        supportingContainer.classList.add('hidden');
    }

    // Set gambar
    const imageContainer = document.getElementById('imageContainer');
    if (imageUrl && imageUrl !== '') {
        document.getElementById('modalImage').src = imageUrl;
        imageContainer.classList.remove('hidden');
    } else {
        imageContainer.classList.add('hidden');
    }

    // Tampilkan modal dengan animasi
    const modal = document.getElementById('detailModal');
    modal.classList.remove('hidden');
}

function closeDetailModal() {
    const modal = document.getElementById('detailModal');
    modal.classList.add('hidden');
}

// Tutup modal ketika klik di luar modal
document.getElementById('detailModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDetailModal();
    }
});

// Tutup modal dengan keyboard (ESC)
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDetailModal();
    }
});
</script>

