@extends('layouts.app')
@section('title','Potensi Desa')

@section('content')

<!-- HERO DARK LUXURY -->
<section class="mb-24">
    <div class="relative overflow-hidden rounded-3xl p-20 text-center
        bg-gradient-to-br from-black via-slate-900 to-slate-950
        shadow-[0_0_80px_rgba(212,175,55,0.2)]">

        <div class="absolute inset-0 bg-gradient-to-r
            from-yellow-500/10 via-transparent to-yellow-500/10"></div>

        <div class="relative z-10">
            <h1 class="text-5xl font-serif font-bold mb-6
                text-transparent bg-clip-text
                bg-gradient-to-r from-yellow-300 via-yellow-400 to-yellow-600">
                Potensi Desa
            </h1>
            <p class="text-gray-300 max-w-3xl mx-auto text-lg leading-relaxed">
                Desa memiliki potensi unggulan yang dapat dikembangkan untuk
                meningkatkan kesejahteraan masyarakat dan ekonomi lokal.
            </p>
        </div>

        <div class="absolute inset-0 bg-black/50"></div>
    </div>
</section>

<!-- POTENSI DARI DATABASE -->
@if(isset($potentials) && $potentials->count())
<section class="mb-24">
    <h2 class="text-3xl font-bold mb-12 text-center text-yellow-400">
        🌟 Potensi Unggulan Desa
    </h2>

    <div class="grid md:grid-cols-3 gap-10">
        @foreach($potentials as $potential)
        <div class="relative group rounded-3xl overflow-hidden cursor-pointer
            bg-white/5 backdrop-blur-xl border border-white/10
            hover:-translate-y-3 hover:shadow-[0_0_40px_rgba(212,175,55,0.3)]
            transition-all duration-300"
            data-potential-trigger="{{ $loop->index }}">

            <!-- Gambar -->
            @if($potential->image_url)
                <div class="h-48 overflow-hidden bg-gradient-to-br from-slate-900 to-black">
                    <img src="{{ asset('storage/' . $potential->image_url) }}" 
                         alt="{{ $potential->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
            @else
                <div class="h-48 flex items-center justify-center bg-gradient-to-br from-yellow-500/20 to-yellow-600/10">
                    <span class="text-5xl">📦</span>
                </div>
            @endif

            <!-- Content -->
            <div class="p-6">
                <span class="inline-block px-3 py-1 bg-yellow-500/20 text-yellow-300 text-xs font-semibold rounded-full mb-3">
                    {{ ucfirst($potential->category) }}
                </span>
                
                <h3 class="text-xl font-bold text-yellow-400 mb-2">
                    {{ $potential->name }}
                </h3>
                
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    {{ Str::limit($potential->description, 100) }}
                </p>

                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">
                        Klik untuk detail
                    </span>
                    <span class="text-yellow-400 hover:text-yellow-300 text-sm font-semibold">
                        Selengkapnya →
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- POTENSI UTAMA (FALLBACK JIKA TIDAK ADA DATA) -->
@if(!isset($potentials) || $potentials->count() == 0)
<section class="grid md:grid-cols-3 gap-10 mb-24">

    <!-- PERTANIAN -->
    <div class="relative p-10 rounded-3xl text-center
        bg-white/5 backdrop-blur-xl border border-white/10
        hover:-translate-y-3 hover:shadow-[0_0_40px_rgba(212,175,55,0.25)]
        transition-all duration-300">

        <div class="absolute -top-8 left-1/2 -translate-x-1/2
            w-24 h-24 bg-yellow-400/10 rounded-full blur-3xl"></div>

        <div class="text-5xl mb-5">🌾</div>
        <h3 class="text-xl font-bold mb-3 text-yellow-400">Pertanian</h3>
        <p class="text-gray-400 text-sm leading-relaxed">
            Lahan subur dengan produk padi, jagung, dan sayuran berkualitas.
        </p>
    </div>

    <!-- UMKM -->
    <div class="relative p-10 rounded-3xl text-center
        bg-white/5 backdrop-blur-xl border border-white/10
        hover:-translate-y-3 hover:shadow-[0_0_40px_rgba(212,175,55,0.25)]
        transition-all duration-300">

        <div class="absolute -top-8 left-1/2 -translate-x-1/2
            w-24 h-24 bg-yellow-400/10 rounded-full blur-3xl"></div>

        <div class="text-5xl mb-5">🧵</div>
        <h3 class="text-xl font-bold mb-3 text-yellow-400">UMKM Lokal</h3>
        <p class="text-gray-400 text-sm leading-relaxed">
            UMKM bergerak di kuliner, kerajinan, dan produk kreatif masyarakat.
        </p>
    </div>

    <!-- WISATA -->
    <div class="relative p-10 rounded-3xl text-center
        bg-white/5 backdrop-blur-xl border border-white/10
        hover:-translate-y-3 hover:shadow-[0_0_40px_rgba(212,175,55,0.25)]
        transition-all duration-300">

        <div class="absolute -top-8 left-1/2 -translate-x-1/2
            w-24 h-24 bg-yellow-400/10 rounded-full blur-3xl"></div>

        <div class="text-5xl mb-5">🌿</div>
        <h3 class="text-xl font-bold mb-3 text-yellow-400">Wisata Desa</h3>
        <p class="text-gray-400 text-sm leading-relaxed">
            Wisata alam dan budaya yang asri, berpotensi menjadi destinasi unggulan.
        </p>
    </div>

</section>
@endif

<!-- MODAL DETAIL POTENSI -->
@foreach($potentials ?? [] as $potential)
<div id="potential-modal-{{ $loop->index }}" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" 
     data-potential-modal>
    <div class="bg-gradient-to-br from-slate-900 to-black border border-white/10 rounded-3xl max-w-3xl w-full max-h-[85vh] overflow-y-auto shadow-2xl">
        
        <!-- Header dengan Gambar -->
        @if($potential->image_url)
            <div class="relative h-64 overflow-hidden">
                <img src="{{ asset('storage/' . $potential->image_url) }}" 
                     alt="{{ $potential->name }}"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent"></div>
                <button class="potential-modal-close absolute top-4 right-4 text-white text-2xl transition hover:scale-110" 
                        data-potential-index="{{ $loop->index }}">
                    ✕
                </button>
            </div>
        @else
            <div class="relative h-48 flex items-center justify-center bg-gradient-to-br from-yellow-500/20 to-yellow-600/10">
                <span class="text-7xl">📦</span>
                <button class="potential-modal-close absolute top-4 right-4 text-gray-300 text-2xl transition hover:scale-110" 
                        data-potential-index="{{ $loop->index }}">
                    ✕
                </button>
            </div>
        @endif

        <!-- Content -->
        <div class="p-8">
            <!-- Title -->
            <h2 class="text-3xl font-serif font-bold text-yellow-400 mb-2">
                {{ $potential->name }}
            </h2>
            
            <!-- Meta Info -->
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-white/10">
                <span class="inline-block px-3 py-1 bg-yellow-500/20 text-yellow-300 text-xs font-semibold rounded-full">
                    {{ ucfirst($potential->category) }}
                </span>
                <span class="text-xs text-gray-400">
                    📁 Kategori: {{ ucfirst($potential->category) }}
                </span>
            </div>

            <!-- Deskripsi -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-yellow-400 mb-3">Deskripsi</h3>
                <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">
                    {{ $potential->description }}
                </p>
            </div>

            <!-- Potensi Pendukung -->
            @if($potential->supporting_potentials)
            <div class="mb-8">
                <h3 class="text-lg font-bold text-yellow-400 mb-3">Potensi Pendukung</h3>
                <div class="bg-white/5 border border-yellow-400/20 rounded-xl p-6">
                    <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">
                        {{ $potential->supporting_potentials }}
                    </p>
                </div>
            </div>
            @endif

            <!-- Info Box -->
            <div class="bg-white/5 border border-yellow-400/30 rounded-xl p-6">
                <p class="text-yellow-300 text-sm font-semibold mb-2">💡 Informasi</p>
                <p class="text-gray-400 text-sm">
                    Potensi ini telah diidentifikasi sebagai aset penting desa yang dapat dikembangkan untuk meningkatkan kesejahteraan masyarakat dan ekonomi lokal.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="border-t border-white/10 p-8 flex justify-center">
            <button class="potential-modal-close px-12 py-3 rounded-xl bg-gray-600/30 text-gray-300 hover:bg-gray-600/50 font-semibold transition" 
                    data-potential-index="{{ $loop->index }}">
                Tutup
            </button>
        </div>
    </div>
</div>
@endforeach


<section class="relative p-16 mb-24 rounded-3xl
    bg-gradient-to-br from-slate-900 to-black
    border border-white/10">

    <h2 class="text-3xl font-bold mb-14 text-center text-yellow-400">
        Potensi Pendukung Lainnya
    </h2>

    <div class="grid md:grid-cols-2 gap-10">

        @foreach([
            ['👥', 'Sumber Daya Manusia', 'Masyarakat produktif dengan semangat gotong royong.'],
            ['🏗️', 'Infrastruktur', 'Akses jalan dan fasilitas umum yang mendukung kegiatan warga.'],
            ['📦', 'Produk Lokal', 'Produk desa bernilai jual tinggi dan berdaya saing.'],
            ['🤝', 'Kerja Sama', 'Peluang kolaborasi untuk pengembangan berkelanjutan.'],
        ] as $item)

        <div class="flex gap-6 items-start p-8 rounded-2xl
            bg-white/5 backdrop-blur-xl border border-white/10
            hover:shadow-[0_0_30px_rgba(212,175,55,0.2)]
            transition">

            <div class="text-4xl">{{ $item[0] }}</div>
            <div>
                <h4 class="font-semibold text-yellow-400 mb-1">
                    {{ $item[1] }}
                </h4>
                <p class="text-sm text-gray-400 leading-relaxed">
                    {{ $item[2] }}
                </p>
            </div>
        </div>

        @endforeach

    </div>
</section>

<!-- CTA FINAL -->
<section class="relative overflow-hidden rounded-3xl p-20 text-center
    bg-gradient-to-br from-black via-slate-900 to-slate-950
    shadow-[0_0_80px_rgba(212,175,55,0.25)]">

    <div class="relative z-10">
        <h2 class="text-3xl font-bold mb-4 text-yellow-400">
            Dukung Pengembangan Desa 🌟
        </h2>
        <p class="text-gray-300 mb-10 max-w-xl mx-auto text-lg">
            Potensi desa terus dikembangkan untuk meningkatkan kesejahteraan
            dan kemandirian masyarakat.
        </p>

        <a href="{{ route('berita') }}"
           class="inline-block px-12 py-4 rounded-full font-semibold text-lg
           bg-gradient-to-r from-yellow-400 to-yellow-600 text-black
           hover:scale-105 transition shadow-xl">
            Lihat Berita Desa
        </a>
    </div>

    <div class="absolute inset-0 bg-black/60"></div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===== POTENSI MODAL =====
    // Handle modal trigger clicks
    const potentialTriggers = document.querySelectorAll('[data-potential-trigger]');
    const potentialCloseButtons = document.querySelectorAll('.potential-modal-close');
    const potentialModals = document.querySelectorAll('[data-potential-modal]');

    // Open modal
    potentialTriggers.forEach(trigger => {
        trigger.addEventListener('click', function() {
            const modalIndex = this.getAttribute('data-potential-trigger');
            const modal = document.getElementById(`potential-modal-${modalIndex}`);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    // Close modal
    potentialCloseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modalIndex = this.getAttribute('data-potential-index');
            const modal = document.getElementById(`potential-modal-${modalIndex}`);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Close modal when clicking outside
    potentialModals.forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            potentialModals.forEach(modal => {
                if (!modal.classList.contains('hidden')) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });
        }
    });
});
</script>

@endsection
