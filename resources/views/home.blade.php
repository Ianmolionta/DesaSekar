@extends('layouts.app')
@section('title', 'Beranda - Desa Sekar')

@section('content')

    <!-- HERO -->
    <section
        class="relative min-h-screen flex items-center justify-center overflow-hidden
    bg-gradient-to-r from-[#0f172a] via-[#022c22] to-[#1e293b]
    bg-[length:300%_300%] animate-gradient-slow"
        style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('images/logo-desa-transparant.png') }}');
           background-attachment: fixed;
           background-size: 600px;
           background-repeat: no-repeat;
           background-position: center;">

        <div class="absolute inset-0 bg-gradient-to-r from-[#0f172a]/60 via-[#022c22]/60 to-[#1e293b]/60"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 text-center">
            <p class="text-emerald-400 text-sm font-semibold tracking-widest uppercase mb-6 animate-pulse">
                Selamat Datang
            </p>

            <h1 class="text-6xl md:text-7xl font-serif font-bold mb-6 text-white drop-shadow-xl">
                Desa <span class="text-emerald-400">Sekar</span>
            </h1>

            <p class="text-xl md:text-2xl text-gray-300 mb-12 max-w-3xl mx-auto leading-relaxed">
                Membangun komunitas yang lebih baik melalui teknologi,
                transparansi, dan gotong royong
            </p>

            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="{{ route('profil') }}"
                    class="px-10 py-4 rounded-full font-semibold text-black
               bg-gradient-to-r from-emerald-400 to-cyan-400
               hover:scale-105 hover:shadow-2xl transition">
                    Pelajari Lebih Lanjut
                </a>

                <a href="{{ route('berita') }}"
                    class="px-10 py-4 rounded-full font-semibold text-emerald-300
               border border-emerald-400/40
               hover:bg-emerald-400/10 hover:scale-105 transition">
                    Baca Berita Terbaru
                </a>
            </div>
        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section class="relative py-28 bg-[#020617] overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-cyan-500/20 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-serif font-bold text-white mb-4">
                    Tentang Kami
                </h2>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Desa Sekar berkembang dengan semangat inovasi,
                    kolaborasi, dan kearifan lokal.
                </p>
                <div class="mt-6 h-1 w-24 bg-gradient-to-r from-emerald-400 to-cyan-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-10">
                @foreach ($aboutUs as $index => $item)
                    <div class="group bg-white/5 backdrop-blur-lg rounded-2xl p-10
                border border-white/10 cursor-pointer
                hover:-translate-y-3 hover:border-emerald-400/40
                hover:shadow-[0_0_40px_rgba(16,185,129,0.15)]
                transition-all duration-500"
                        data-modal-trigger="{{ $index }}">
                        <div class="text-6xl mb-6 group-hover:scale-110 transition">{{ $item['icon'] }}</div>
                        <h3 class="text-2xl font-serif font-bold mb-4 text-white">{{ $item['title'] }}</h3>
                        <p class="text-gray-400 leading-relaxed">{{ $item['summary'] }}</p>
                        <p class="text-emerald-400 text-sm font-semibold mt-4">Klik untuk detail →</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- MODAL DETAIL -->
    @foreach ($aboutUs as $index => $item)
        <div id="modal-{{ $index }}"
            class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" data-modal>
            <div
                class="bg-gradient-to-br from-slate-900 to-black border border-white/10 rounded-3xl max-w-2xl w-full max-h-[80vh] overflow-y-auto shadow-2xl">

                <!-- Header -->
                <div
                    class="sticky top-0 bg-gradient-to-r from-emerald-500/10 to-cyan-500/10 border-b border-white/10 p-8 flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <span class="text-5xl">{{ $item['icon'] }}</span>
                        <div>
                            <h2 class="text-3xl font-serif font-bold text-white">{{ $item['title'] }}</h2>
                            <p class="text-gray-400 mt-1">Informasi Lengkap</p>
                        </div>
                    </div>
                    <button class="modal-close text-gray-400 hover:text-white text-2xl transition"
                        data-modal-index="{{ $index }}">
                        ✕
                    </button>
                </div>

                <!-- Content -->
                <div class="p-8">
                    <p class="text-gray-300 text-lg leading-relaxed mb-6">
                        {{ $item['detail'] }}
                    </p>

                    <div class="bg-white/5 border border-emerald-400/30 rounded-xl p-6 mt-8">
                        <p class="text-emerald-300 text-sm font-semibold mb-2">💡 Tips</p>
                        <p class="text-gray-400 text-sm">
                            @if ($item['title'] === 'Komunitas Solid')
                                Bergabunglah dengan kegiatan gotong royong desa untuk memperkuat ikatan komunitas dan
                                berkontribusi langsung untuk pembangunan desa.
                            @elseif($item['title'] === 'Layanan Digital')
                                Manfaatkan portal digital desa untuk mengakses informasi terkini dan mengajukan keinginan
                                atau keluhan dengan mudah dan transparan.
                            @else
                                Dukung produk lokal desa dengan membeli UMKM dan produk pertanian organik untuk meningkatkan
                                ekonomi masyarakat.
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="border-t border-white/10 p-8 flex justify-center">
                    <button
                        class="modal-close px-12 py-3 rounded-xl bg-gray-600/30 text-gray-300 hover:bg-gray-600/50 font-semibold transition"
                        data-modal-index="{{ $index }}">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endforeach

    <!-- STATISTIK -->
    <section
        class="relative py-24
    bg-gradient-to-r from-[#022c22] via-[#020617] to-[#022c22]
    bg-[length:300%_300%] animate-gradient-slow text-white">

        <div class="absolute inset-0 bg-black/40"></div>

        <div class="relative max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-10 text-center">
                <!-- Penduduk Aktif -->
                <div
                    class="p-8 rounded-2xl bg-white/5 backdrop-blur
                border border-white/10
                hover:border-emerald-400/40
                hover:shadow-[0_0_30px_rgba(16,185,129,0.2)]
                transition">
                    <p class="text-5xl font-serif font-bold text-emerald-400 mb-2">
                        @if ($villageData)
                            {{ number_format($villageData->population ?? 0) }}
                        @else
                            0
                        @endif
                    </p>
                    <p class="uppercase tracking-widest text-sm text-gray-300">
                        Penduduk Aktif
                    </p>
                </div>

                <!-- Dusun -->
                <div
                    class="p-8 rounded-2xl bg-white/5 backdrop-blur
                border border-white/10
                hover:border-cyan-400/40
                hover:shadow-[0_0_30px_rgba(34,211,238,0.2)]
                transition">
                    <p class="text-5xl font-serif font-bold text-cyan-400 mb-2">
                        @if ($villageData)
                            {{ $villageData->number_of_hamlets ?? 0 }}
                        @else
                            0
                        @endif
                    </p>
                    <p class="uppercase tracking-widest text-sm text-gray-300">
                        Dusun
                    </p>
                </div>

                <!-- UMKM -->
                <div
                    class="p-8 rounded-2xl bg-white/5 backdrop-blur
                border border-white/10
                hover:border-yellow-400/40
                hover:shadow-[0_0_30px_rgba(234,179,8,0.2)]
                transition">
                    <p class="text-5xl font-serif font-bold text-yellow-400 mb-2">
                        @if ($villageData)
                            {{ $villageData->number_of_umkm ?? 0 }}
                        @else
                            0
                        @endif
                    </p>
                    <p class="uppercase tracking-widest text-sm text-gray-300">
                        UMKM
                    </p>
                </div>

                <!-- Tahun Berdiri -->
                <div
                    class="p-8 rounded-2xl bg-white/5 backdrop-blur
                border border-white/10
                hover:border-purple-400/40
                hover:shadow-[0_0_30px_rgba(168,85,247,0.2)]
                transition">
                    <p class="text-5xl font-serif font-bold text-purple-400 mb-2">
                        @if ($villageData)
                            {{ $villageData->established_year ?? '-' }}
                        @else
                            -
                        @endif
                    </p>
                    <p class="uppercase tracking-widest text-sm text-gray-300">
                        Tahun Berdiri
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- BERITA & PENGUMUMAN -->
    <section class="py-28 bg-[#020617]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="text-5xl font-serif font-bold text-white mb-4">
                    Berita & Pengumuman Terbaru
                </h2>
                <div class="h-1 w-24 bg-gradient-to-r from-emerald-400 to-cyan-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-10 mb-16">
                <!-- BERITA TERBARU -->
                @if ($latestArticle)
                    <div
                        class="group bg-white/5 rounded-2xl overflow-hidden
                border border-white/10
                hover:border-emerald-400/40
                hover:-translate-y-2 transition">
                        @if ($latestArticle->image_url)
                            <img src="{{ asset($latestArticle->image_url) }}" alt="{{ $latestArticle->title }}">
                        @else
                            <div
                                class="h-52 flex items-center justify-center text-5xl
                        bg-gradient-to-br from-emerald-500/30 to-cyan-500/30">
                                📰
                            </div>
                        @endif
                        <div class="p-6">
                            <h3 class="text-xl font-serif font-bold mb-2 text-white line-clamp-2">
                                {{ $latestArticle->title }}
                            </h3>
                            <p class="text-gray-400 text-sm mb-4 line-clamp-2">
                                {{ strip_tags($latestArticle->content) }}
                            </p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">
                                    {{ $latestArticle->created_at->format('d M Y') }}
                                </span>
                                <a href="{{ route('berita') }}" class="text-emerald-400 font-semibold hover:text-cyan-400">
                                    Baca selengkapnya →
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="group bg-white/5 rounded-2xl overflow-hidden border border-white/10">
                        <div
                            class="h-52 flex items-center justify-center text-5xl
                    bg-gradient-to-br from-emerald-500/30 to-cyan-500/30">
                            📰
                        </div>
                        <div class="p-6 text-center">
                            <p class="text-gray-400 text-sm">Belum ada berita. Cek kembali nanti!</p>
                        </div>
                    </div>
                @endif

                <!-- PENGUMUMAN TERBARU -->
                @if ($latestAnnouncement)
                    <div
                        class="group bg-white/5 rounded-2xl overflow-hidden
                border border-white/10
                hover:border-emerald-400/40
                hover:-translate-y-2 transition">
                        <div
                            class="h-52 flex items-center justify-center text-5xl
                    bg-gradient-to-br from-cyan-500/30 to-emerald-500/30">
                            📌
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-serif font-bold mb-2 text-white line-clamp-2">
                                {{ $latestAnnouncement->title }}
                            </h3>
                            <p class="text-gray-400 text-sm mb-4 line-clamp-2">
                                {{ strip_tags($latestAnnouncement->content) ?? 'Pengumuman penting dari desa' }}
                            </p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">
                                    {{ $latestAnnouncement->published_at ? $latestAnnouncement->published_at->format('d M Y') : now()->format('d M Y') }}
                                </span>
                                <a href="{{ route('berita') }}" class="text-emerald-400 font-semibold hover:text-cyan-400">
                                    Selengkapnya →
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="group bg-white/5 rounded-2xl overflow-hidden border border-white/10">
                        <div
                            class="h-52 flex items-center justify-center text-5xl
                    bg-gradient-to-br from-cyan-500/30 to-emerald-500/30">
                            📌
                        </div>
                        <div class="p-6 text-center">
                            <p class="text-gray-400 text-sm">Belum ada pengumuman. Cek kembali nanti!</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="text-center">
                <a href="{{ route('berita') }}"
                    class="inline-block px-12 py-4 rounded-full
               bg-gradient-to-r from-emerald-400 to-cyan-400
               text-black font-semibold
               hover:scale-105 transition">
                    Lihat Semua Berita & Pengumuman →
                </a>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section
        class="relative py-32
    bg-gradient-to-r from-[#020617] via-[#022c22] to-[#020617]
    bg-[length:300%_300%] animate-gradient-slow text-white">

        <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">
                Bergabunglah dengan Desa Sekar
            </h2>
            <p class="text-gray-300 mb-10 max-w-2xl mx-auto">
                Bersama membangun desa yang maju,
                mandiri, dan berdaya saing digital.
            </p>

            @guest
                <a href="{{ route('register') }}"
                    class="inline-block px-14 py-4 rounded-full
               bg-gradient-to-r from-emerald-400 to-cyan-400
               text-black font-semibold
               hover:scale-105 transition">
                    Daftar Sekarang
                </a>
            @else
                <a href="{{ route('dashboard') }}"
                    class="inline-block px-14 py-4 rounded-full
               bg-gradient-to-r from-emerald-400 to-cyan-400
               text-black font-semibold
               hover:scale-105 transition">
                    Ke Dashboard
                </a>
            @endguest
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle modal trigger clicks
            const modalTriggers = document.querySelectorAll('[data-modal-trigger]');
            const modalCloseButtons = document.querySelectorAll('.modal-close');
            const modalBackgrounds = document.querySelectorAll('[data-modal]');

            // Open modal
            modalTriggers.forEach(trigger => {
                trigger.addEventListener('click', function() {
                    const modalIndex = this.getAttribute('data-modal-trigger');
                    const modal = document.getElementById(`modal-${modalIndex}`);
                    if (modal) {
                        modal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    }
                });
            });

            // Close modal
            modalCloseButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const modalIndex = this.getAttribute('data-modal-index');
                    const modal = document.getElementById(`modal-${modalIndex}`);
                    if (modal) {
                        modal.classList.add('hidden');
                        document.body.style.overflow = 'auto';
                    }
                });
            });

            // Close modal when clicking outside
            modalBackgrounds.forEach(modal => {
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
                    modalBackgrounds.forEach(modal => {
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
