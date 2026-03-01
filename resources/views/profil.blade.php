@extends('layouts.app')
@section('title','Profil Desa')

@section('content')

<!-- HERO DARK LUXURY -->
<section class="mb-24">
    <div class="relative overflow-hidden rounded-3xl p-20 text-center
        bg-gradient-to-br from-slate-950 via-slate-900 to-black
        shadow-[0_0_80px_rgba(212,175,55,0.15)]">

        <!-- glow -->
        <div class="absolute inset-0 bg-gradient-to-r from-yellow-500/10 via-transparent to-yellow-500/10"></div>

        <div class="relative z-10">
            <h1 class="text-5xl md:text-6xl font-serif font-bold mb-6
                text-transparent bg-clip-text
                bg-gradient-to-r from-yellow-300 via-yellow-400 to-yellow-600">
                Profil Desa
            </h1>
            <p class="text-gray-300 max-w-3xl mx-auto text-lg leading-relaxed">
                Informasi umum mengenai sejarah, visi misi, dan kondisi desa sebagai
                identitas serta arah pembangunan desa.
            </p>
        </div>

        <div class="absolute inset-0 bg-black/40"></div>
    </div>
</section>

<!-- TENTANG DESA -->
<section class="relative p-14 mb-20 rounded-3xl
    bg-white/5 backdrop-blur-xl border border-white/10
    hover:-translate-y-1 hover:shadow-[0_0_40px_rgba(212,175,55,0.15)]
    transition-all duration-300">

    <span class="absolute -top-6 -left-6 w-32 h-32
        bg-yellow-400/10 rounded-full blur-3xl"></span>

    <h2 class="text-3xl font-bold mb-5 text-yellow-400 flex items-center gap-3">
        🏡 Tentang Desa
    </h2>

    <p class="text-gray-300 leading-relaxed text-lg">
        Desa kami memiliki nilai budaya, kebersamaan, dan semangat gotong royong.
        Dengan alam yang asri dan masyarakat yang aktif, desa tumbuh menjadi
        komunitas yang mandiri dan berdaya saing.
    </p>
</section>

<!-- VISI & MISI -->
<section class="grid md:grid-cols-2 gap-12 mb-24">

    <!-- VISI -->
    <div class="relative p-12 rounded-3xl
        bg-gradient-to-br from-slate-900 to-black
        border border-white/10
        hover:scale-[1.03] transition duration-300">

        <div class="absolute top-0 right-0 w-40 h-40 bg-yellow-400/10 rounded-full blur-3xl"></div>

        <h3 class="text-2xl font-bold mb-4 text-yellow-400">🌟 Visi Desa</h3>
        <p class="text-gray-300 text-lg">
            Terwujudnya desa yang maju, mandiri, sejahtera, dan berlandaskan
            nilai gotong royong.
        </p>
    </div>

    <!-- MISI -->
    <div class="relative p-12 rounded-3xl
        bg-gradient-to-br from-slate-900 to-black
        border border-white/10
        hover:scale-[1.03] transition duration-300">

        <div class="absolute bottom-0 left-0 w-40 h-40 bg-yellow-500/10 rounded-full blur-3xl"></div>

        <h3 class="text-2xl font-bold mb-4 text-yellow-400">🎯 Misi Desa</h3>
        <ul class="space-y-3 text-gray-300 text-lg list-disc list-inside">
            <li>Meningkatkan pelayanan kepada masyarakat</li>
            <li>Mengembangkan potensi ekonomi lokal</li>
            <li>Meningkatkan kualitas sumber daya manusia</li>
            <li>Mewujudkan tata kelola desa yang transparan</li>
        </ul>
    </div>

</section>

<!-- DATA UMUM DESA -->
<section class="mb-24">
    <h2 class="text-3xl font-bold mb-12 text-center text-yellow-400">
        📊 Data Umum Desa
    </h2>

    <div class="grid md:grid-cols-4 gap-10">
        @php
            $stats = [];
            if(isset($village) && $village){
                $stats = [
                    [($village->population ?? '—'), 'Jumlah Penduduk'],
                    [($village->number_of_hamlets ?? '—'), 'Dusun'],
                    [($village->number_of_households ?? '—'), 'KK / Rumah Tangga'],
                    [($village->established_year ?? '—'), 'Tahun Berdiri'],
                ];
            } else {
                $stats = [['2.000+', 'Jumlah Penduduk'], ['5','Dusun'], ['30+','UMKM Aktif'], ['1990','Tahun Berdiri']];
            }
        @endphp

        @foreach($stats as $item)
        <div class="relative p-10 rounded-3xl text-center
            bg-white/5 backdrop-blur-xl border border-white/10
            hover:-translate-y-2 hover:shadow-[0_0_40px_rgba(212,175,55,0.2)]
            transition">

            <p class="text-4xl font-extrabold text-yellow-400">
                {{ $item[0] }}
            </p>
            <p class="text-gray-400 mt-3 font-medium">
                {{ $item[1] }}
            </p>
        </div>
        @endforeach
    </div>
</section>

<!-- STRUKTUR PEMERINTAH -->
<section class="mb-28">
    <h2 class="text-3xl font-bold mb-12 text-center text-yellow-400">
        🏛️ Struktur Pemerintahan Desa
    </h2>

    <div class="grid md:grid-cols-3 gap-10">
        @if(isset($government) && $government->count())
            @foreach($government as $g)
            <div class="relative p-12 rounded-3xl text-center
                bg-gradient-to-br from-slate-900 to-black
                border border-white/10
                hover:-translate-y-2 hover:shadow-[0_0_40px_rgba(212,175,55,0.2)]
                transition">

                <p class="font-bold text-xl text-yellow-400 mb-2">
                    {{ $g->position }}
                </p>
                <p class="text-gray-400">
                    {{ $g->name }}
                </p>
            </div>
            @endforeach
        @else
            <div class="relative p-12 rounded-3xl text-center
                bg-gradient-to-br from-slate-900 to-black
                border border-white/10
                hover:-translate-y-2 hover:shadow-[0_0_40px_rgba(212,175,55,0.2)]
                transition">

                <p class="font-bold text-xl text-yellow-400 mb-2">Kepala Desa</p>
                <p class="text-gray-400">Nama Kepala Desa</p>
            </div>

            <div class="relative p-12 rounded-3xl text-center
                bg-gradient-to-br from-slate-900 to-black
                border border-white/10
                hover:-translate-y-2 hover:shadow-[0_0_40px_rgba(212,175,55,0.2)]
                transition">

                <p class="font-bold text-xl text-yellow-400 mb-2">Sekretaris Desa</p>
                <p class="text-gray-400">Nama Sekdes</p>
            </div>

            <div class="relative p-12 rounded-3xl text-center
                bg-gradient-to-br from-slate-900 to-black
                border border-white/10
                hover:-translate-y-2 hover:shadow-[0_0_40px_rgba(212,175,55,0.2)]
                transition">

                <p class="font-bold text-xl text-yellow-400 mb-2">Perangkat Desa</p>
                <p class="text-gray-400">Staff & Aparatur</p>
            </div>
        @endif
    </div>
</section>

<!-- CTA FINAL -->
<section class="relative overflow-hidden rounded-3xl p-20 text-center
    bg-gradient-to-br from-black via-slate-900 to-slate-950
    shadow-[0_0_80px_rgba(212,175,55,0.2)]">

    <div class="relative z-10">
        <h2 class="text-3xl font-bold mb-4 text-yellow-400">
            Menuju Desa Digital 🚀
        </h2>
        <p class="text-gray-300 mb-10 text-lg">
            Pemerintah desa berkomitmen meningkatkan pelayanan berbasis teknologi informasi.
        </p>

        <a href="{{ route('potensi') }}"
           class="inline-block px-12 py-4 rounded-full text-lg font-semibold
           bg-gradient-to-r from-yellow-400 to-yellow-600 text-black
           hover:scale-105 transition shadow-xl">
            Lihat Potensi Desa
        </a>
    </div>

    <div class="absolute inset-0 bg-black/50"></div>
</section>

@endsection
