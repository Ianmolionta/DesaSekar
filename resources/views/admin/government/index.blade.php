@extends('layouts.admin')
@section('title', 'Struktur Pemerintahan Desa')

@section('content')

<div class="space-y-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-serif font-bold text-white">
                👥 Struktur Pemerintahan Desa
            </h1>
            <p class="text-gray-400 text-sm mt-1">
                Pengelolaan jabatan dan struktur organisasi desa
            </p>
        </div>

        <a href="{{ route('admin.government.create') }}"
           class="px-6 py-3 rounded-xl font-semibold text-white
                  bg-gradient-to-r from-cyan-500 to-blue-500
                  shadow-lg shadow-cyan-500/30
                  hover:scale-105 transition duration-300">
            ➕ Tambah Jabatan
        </a>
    </div>

    <!-- SUCCESS ALERT -->
    @if (session('success'))
        <div class="bg-emerald-500/10 border border-emerald-400/30 
                    text-emerald-300 p-5 rounded-xl backdrop-blur-md">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- TABLE CARD -->
    <div class="bg-white/5 backdrop-blur-xl border border-white/10 
                rounded-2xl shadow-2xl shadow-cyan-500/10 overflow-hidden">

        @if($structures->count() > 0)

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-gray-300">
                <thead class="bg-white/5 border-b border-white/10 
                              text-gray-400 uppercase tracking-wider text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">Urutan</th>
                        <th class="px-6 py-4 text-left">Jabatan</th>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-left">Telepon</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">
                    @foreach($structures->sortBy('order') as $gov)
                    <tr class="hover:bg-white/5 transition duration-200">

                        <!-- ORDER -->
                        <td class="px-6 py-4 font-bold text-white">
                            {{ $gov->order }}
                        </td>

                        <!-- POSITION -->
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                bg-cyan-500/20 text-cyan-300 border border-cyan-400/30">
                                {{ $gov->position }}
                            </span>
                        </td>

                        <!-- NAME -->
                        <td class="px-6 py-4 text-white font-medium">
                            {{ $gov->name }}
                        </td>

                        <!-- PHONE -->
                        <td class="px-6 py-4 text-gray-400">
                            {{ $gov->phone ?? '-' }}
                        </td>

                        <!-- ACTION -->
                        <td class="px-6 py-4 text-center">
                            <div class="flex gap-3 justify-center">

                                <button onclick="openDetailModal({{ $gov->id }}, '{{ addslashes($gov->position) }}', '{{ addslashes($gov->name) }}', '{{ addslashes($gov->phone ?? '') }}', '{{ addslashes($gov->email ?? '') }}', {{ $gov->order }})"
                                        class="px-4 py-2 rounded-lg text-xs font-semibold text-white
                                               bg-gradient-to-r from-teal-500 to-cyan-500
                                               hover:scale-105 transition duration-300 shadow-md">
                                    👁️ Lihat
                                </button>

                                <a href="{{ route('admin.government.edit', $gov) }}"
                                   class="px-4 py-2 rounded-lg text-xs font-semibold text-white
                                          bg-gradient-to-r from-amber-500 to-yellow-500
                                          hover:scale-105 transition duration-300 shadow-md">
                                    ✏️ Edit
                                </a>

                                <form action="{{ route('admin.government.destroy', $gov) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus jabatan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="px-4 py-2 rounded-lg text-xs font-semibold text-white
                                                   bg-gradient-to-r from-red-500 to-rose-600
                                                   hover:scale-105 transition duration-300 shadow-md">
                                        🗑 Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @else

        <!-- EMPTY STATE -->
        <div class="text-center py-16 text-gray-400">
            <div class="text-5xl mb-4">🏛</div>
            <p class="text-lg font-semibold text-white mb-2">
                Belum ada struktur pemerintahan
            </p>
            <p class="text-sm text-gray-500 mb-4">
                Tambahkan jabatan untuk membangun struktur organisasi desa.
            </p>
            <a href="{{ route('admin.government.create') }}"
               class="px-6 py-3 rounded-xl font-semibold text-white
                      bg-gradient-to-r from-cyan-500 to-blue-500
                      shadow-lg shadow-cyan-500/30
                      hover:scale-105 transition duration-300">
                ➕ Tambah Sekarang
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
            <h2 class="text-2xl font-serif font-bold" id="detailTitle">Detail Jabatan</h2>
        </div>

        <!-- Body -->
        <div class="overflow-y-auto flex-1 px-8 py-6 space-y-4">
            <div>
                <label class="text-gray-400 text-sm font-semibold">Urutan</label>
                <p id="detailOrder" class="text-white font-semibold mt-1"></p>
            </div>

            <div>
                <label class="text-gray-400 text-sm font-semibold">Jabatan</label>
                <p id="detailPosition" class="text-white font-semibold mt-1"></p>
            </div>

            <div>
                <label class="text-gray-400 text-sm font-semibold">Nama</label>
                <p id="detailName" class="text-gray-300 mt-1"></p>
            </div>

            <div>
                <label class="text-gray-400 text-sm font-semibold">Nomor Telepon</label>
                <p id="detailPhone" class="text-gray-300 mt-1"></p>
            </div>

            <div>
                <label class="text-gray-400 text-sm font-semibold">Email</label>
                <p id="detailEmail" class="text-gray-300 mt-1"></p>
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
function openDetailModal(id, position, name, phone, email, order) {
    document.getElementById('detailTitle').textContent = 'Detail Jabatan: ' + position;
    document.getElementById('detailOrder').textContent = order;
    document.getElementById('detailPosition').textContent = position;
    document.getElementById('detailName').textContent = name;
    document.getElementById('detailPhone').textContent = phone || '-';
    document.getElementById('detailEmail').textContent = email || '-';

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