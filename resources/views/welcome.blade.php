@extends('layouts.app')
@section('title','Potensi Desa')

@section('content')

<!-- HEADER -->
<section class="mb-10">
    <div class="card-hero text-center
        bg-gradient-to-r from-emerald-500 via-cyan-500 to-yellow-400
        bg-[length:300%_300%] animate-gradient-slow">

        <h1 class="text-4xl font-serif font-bold mb-2 text-white">
            Potensi Desa
        </h1>
        <p class="text-white/90 max-w-3xl mx-auto">
            Desa memiliki potensi unggulan yang dapat dikembangkan untuk
            meningkatkan kesejahteraan masyarakat dan ekonomi lokal.
        </p>
    </div>
</section>

<!-- POTENSI UTAMA -->
<section class="grid md:grid-cols-3 gap-6 mb-12">
    @foreach([
        ['🌾','Pertanian','Lahan subur dengan produk padi, jagung, dan sayuran berkualitas.'],
        ['🧵','UMKM Lokal','UMKM bergerak di kuliner, kerajinan, dan produk kreatif masyarakat.'],
        ['🌿','Wisata Desa','Wisata alam & budaya yang asri, berpotensi jadi destinasi lokal.'],
    ] as $p)

    <div class="card p-6 text-center
        bg-gradient-to-br from-white to-emerald-50
        hover:-translate-y-2 transition">
        <div class="text-4xl mb-4">{{ $p[0] }}</div>
        <h3 class="text-xl font-bold mb-2 heading-dark">{{ $p[1] }}</h3>
        <p class="text-sm text-gray-700">{{ $p[2] }}</p>
    </div>

    @endforeach
</section>

<!-- POTENSI PENDUKUNG -->
<section class="card p-8 mb-12 bg-gradient-to-br from-white to-gray-50">
    <h2 class="text-2xl font-bold mb-6 heading-dark">Potensi Pendukung Lainnya</h2>

    <div class="grid md:grid-cols-2 gap-6">
        @foreach([
            ['👥','Sumber Daya Manusia','Masyarakat produktif dengan semangat gotong royong.'],
            ['🏗️','Infrastruktur','Akses jalan dan fasilitas umum yang mendukung.'],
            ['📦','Produk Lokal','Produk desa dengan nilai jual yang bisa dipasarkan luas.'],
            ['🤝','Kerja Sama','Kolaborasi dengan pihak luar untuk pengembangan desa.'],
        ] as $p)

        <div class="flex gap-4">
            <div class="text-3xl">{{ $p[0] }}</div>
            <div>
                <h4 class="font-semibold heading-dark">{{ $p[1] }}</h4>
                <p class="text-sm text-gray-700">{{ $p[2] }}</p>
            </div>
        </div>

        @endforeach
    </div>
</section>

<!-- CTA NORMAL -->
<section class="card p-8 text-center">
    <h2 class="text-2xl font-bold mb-2 heading-dark">Dukung Pengembangan Desa</h2>
    <p class="text-gray-700 mb-4">
        Potensi desa terus dikembangkan untuk meningkatkan kesejahteraan warga.
    </p>
    <a href="/berita" class="btn-primary">Lihat Berita Desa</a>
</section>

@endsection
