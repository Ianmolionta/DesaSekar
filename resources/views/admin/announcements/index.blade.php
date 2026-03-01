@extends('layouts.admin')
@section('title', 'Kelola Pengumuman')

@section('content')

<div class="space-y-10 text-white">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-serif font-bold">
            📢 Kelola Pengumuman Desa
        </h1>

        <a href="{{ route('admin.announcements.create') }}"
           class="px-6 py-3 rounded-xl font-semibold text-black
           bg-gradient-to-r from-emerald-400 to-cyan-400
           hover:scale-105 hover:shadow-[0_0_25px_rgba(16,185,129,0.4)]
           transition-all duration-300">
            + Tambah Pengumuman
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

        @if($announcements->count() > 0)

            <table class="w-full text-sm">
                <thead class="border-b border-white/10 bg-white/5">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-300">Judul</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-300">Konten</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-300">Status</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-300">Tanggal</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-300">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">

                    @foreach($announcements as $item)
                        <tr class="hover:bg-white/5 transition">

                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $item->title }}
                            </td>

                            <td class="px-6 py-4 text-gray-400">
                                {{ Str::limit($item->content, 50) }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $item->is_active
                                        ? 'bg-emerald-400/15 text-emerald-300 border border-emerald-400/30'
                                        : 'bg-gray-400/15 text-gray-300 border border-gray-400/20' }}">
                                    {{ $item->is_active ? '✓ Aktif' : '⊗ Nonaktif' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-400">
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex gap-3 justify-center">

                                    <button onclick="openDetailModal({{ $item->id }}, '{{ addslashes($item->title) }}', '{{ addslashes($item->content) }}', {{ $item->is_active ? 'true' : 'false' }}, '{{ $item->published_at ? $item->published_at->format("d M Y") : $item->created_at->format("d M Y") }}')"
                                            class="text-cyan-400 hover:text-emerald-400 font-semibold transition">
                                        👁️ Lihat Detail
                                    </button>

                                    <a href="{{ route('admin.announcements.edit', $item) }}"
                                       class="text-emerald-400 hover:text-cyan-400 font-semibold transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.announcements.destroy', $item) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin hapus pengumuman ini?')">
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
                📭 Belum ada pengumuman.
                <a href="{{ route('admin.announcements.create') }}"
                   class="text-emerald-400 hover:text-cyan-400 font-semibold">
                    Tambah pengumuman sekarang
                </a>
            </div>

        @endif

    </div>

</div>


<!-- DETAIL MODAL -->
<div id="detailModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4"
     onclick="if(event.target === this) closeDetailModal()">
    <div class="bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 w-full max-w-2xl max-h-[90vh] flex flex-col
        shadow-[0_0_50px_rgba(16,185,129,0.15)] text-white overflow-hidden">

        <!-- Header -->
        <div class="sticky top-0 bg-gradient-to-r from-emerald-500/20 to-cyan-500/20 border-b border-white/10 px-8 py-6">
            <h2 class="text-2xl font-serif font-bold" id="detailTitle">Detail Pengumuman</h2>
        </div>

        <!-- Body -->
        <div class="overflow-y-auto flex-1 px-8 py-6 space-y-4">
            <div>
                <label class="text-gray-400 text-sm font-semibold">Judul</label>
                <p id="detailSubtitle" class="text-white font-semibold mt-1"></p>
            </div>

            <div>
                <label class="text-gray-400 text-sm font-semibold">Konten</label>
                <p id="detailContent" class="text-gray-300 mt-1 leading-relaxed"></p>
            </div>

            <div>
                <label class="text-gray-400 text-sm font-semibold">Status</label>
                <p id="detailStatus" class="text-white font-semibold mt-1"></p>
            </div>

            <div>
                <label class="text-gray-400 text-sm font-semibold">Tanggal Dipublikasikan</label>
                <p id="detailDate" class="text-gray-300 mt-1"></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="sticky bottom-0 bg-white/5 border-t border-white/10 px-8 py-4 flex justify-end">
            <button onclick="closeDetailModal()"
                    class="px-6 py-2 rounded-lg font-semibold text-white
                    bg-gradient-to-r from-emerald-500 to-cyan-500
                    hover:scale-105 transition-transform duration-200">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function openDetailModal(id, title, content, isActive, publishDate) {
    document.getElementById('detailTitle').textContent = 'Detail Pengumuman: ' + title;
    document.getElementById('detailSubtitle').textContent = title;
    document.getElementById('detailContent').textContent = content;
    document.getElementById('detailStatus').innerHTML = isActive 
        ? '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-400/15 text-emerald-300 border border-emerald-400/30">✓ Aktif</span>'
        : '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-400/15 text-gray-300 border border-gray-400/20">⊗ Nonaktif</span>';
    document.getElementById('detailDate').textContent = publishDate;

    document.getElementById('detailModal').classList.remove('hidden');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// Keyboard support
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDetailModal();
    }
});
</script>

@endsection
