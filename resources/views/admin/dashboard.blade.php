@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')

<div class="max-w-7xl mx-auto px-6 space-y-16 text-gray-200">

    <!-- HERO -->
    <section class="relative rounded-3xl overflow-hidden
        bg-gradient-to-br from-slate-950 via-emerald-950/40 to-slate-950
        bg-[length:300%_300%] animate-gradient-slow shadow-2xl border border-white/5">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative z-10 p-14 text-center">
            <h1 class="text-4xl md:text-5xl font-serif font-bold mb-4">
                Dashboard Admin
                <span class="block mt-2 text-emerald-400">
                    {{ auth()->user()->name }}
                </span>
            </h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Kendali penuh sistem dan konten digital Desa Sekar
            </p>
        </div>
    </section>

    <!-- STATS -->
    <section class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">

        @php
            $stats = [
                ['📰','Berita',$articles_count ?? 0],
                ['📢','Pengumuman',$announcements_count ?? 0],
                ['💼','Potensi',$potentials_count ?? 0],
                ['🏛️','Struktur',$government_count ?? 0],
            ];
        @endphp

        @foreach($stats as $s)
        <div class="relative rounded-2xl p-6
            bg-slate-900/70 backdrop-blur-xl
            border border-white/5
            hover:-translate-y-2
            hover:shadow-[0_0_35px_rgba(16,185,129,0.25)]
            transition-all duration-500">

            <div class="absolute inset-0 rounded-2xl bg-gradient-to-br
                from-emerald-500/5 to-transparent"></div>

            <div class="relative z-10">
                <p class="text-sm text-gray-400 flex items-center gap-2">
                    <span class="text-lg">{{ $s[0] }}</span> {{ $s[1] }}
                </p>
                <p class="text-3xl font-bold text-emerald-400 mt-3">
                    {{ $s[2] }}
                </p>
            </div>
        </div>
        @endforeach
    </section>

    <!-- ADMIN MENU -->
    <section class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">

        @php
            $menus = [
                ['📰','Kelola Berita','Artikel & berita desa', route('admin.articles.index')],
                ['📢','Pengumuman','Info resmi desa', route('admin.announcements.index')],
                ['💼','Potensi Desa','UMKM & potensi', route('admin.potentials.index')],
                ['🏛️','Struktur','Pemerintahan', route('admin.government.index')],
                ['📝','Data Umum','Profil desa', route('admin.village-data.edit')],
                ['📋','Pendaftar','Data warga',route('admin.pendaftar.index')],
                ['👤','Manajemen User','Akun sistem',route('admin.users.index')],
            ];
        @endphp

        @foreach($menus as $m)
        <a href="{{ $m[3] ?? '#' }}"
           class="group relative rounded-2xl p-7
           bg-slate-900/70 backdrop-blur-xl
           border border-white/5
           hover:-translate-y-2
           hover:border-emerald-400/40
           hover:shadow-[0_0_45px_rgba(16,185,129,0.25)]
           transition-all duration-500">

            <div class="absolute inset-0 rounded-2xl
                bg-gradient-to-br from-emerald-400/5 to-transparent"></div>

            <div class="relative z-10">
                <div class="text-4xl mb-4 group-hover:scale-110 transition">
                    {{ $m[0] }}
                </div>
                <h3 class="text-lg font-serif font-bold mb-1
                    group-hover:text-emerald-400">
                    {{ $m[1] }}
                </h3>
                <p class="text-sm text-gray-400">
                    {{ $m[2] }}
                </p>
            </div>
        </a>
        @endforeach
    </section>

    <!-- INFO -->
    <section class="grid md:grid-cols-3 gap-6">

        <div class="rounded-2xl p-6 bg-slate-900/70 border border-white/5">
            <h4 class="font-semibold text-emerald-400 mb-2">💡 Tips</h4>
            <p class="text-sm text-gray-400">
                Gunakan judul singkat dan gambar berkualitas tinggi.
            </p>
        </div>

        <div class="rounded-2xl p-6 bg-slate-900/70 border border-white/5">
            <h4 class="font-semibold text-yellow-400 mb-2">✓ Catatan</h4>
            <p class="text-sm text-gray-400">
                Konten langsung tampil di website publik.
            </p>
        </div>

        <div class="rounded-2xl p-6 bg-slate-900/70 border border-white/5">
            <h4 class="font-semibold text-red-400 mb-2">⚠️ Penting</h4>
            <p class="text-sm text-gray-400">
                Periksa data sebelum publikasi.
            </p>
        </div>

    </section>

</div>

@endsection

@section('scripts')
<script>
function toggleSection(section) {
    const sections = ['articles','announcements','potentials','government','village-data'];
    sections.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = id === section ? 'block' : 'none';
    });
}
</script>
@endsection
