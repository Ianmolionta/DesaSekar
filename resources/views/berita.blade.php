@extends('layouts.app')
@section('title','Berita Desa')

@section('content')

<!-- HERO HEADER -->
<section class="mb-24">
    <div class="relative overflow-hidden rounded-3xl p-20 text-center
        bg-gradient-to-br from-black via-slate-900 to-slate-950
        shadow-[0_0_80px_rgba(212,175,55,0.25)]">

        <div class="absolute inset-0 bg-gradient-to-r
            from-yellow-500/10 via-transparent to-yellow-500/10"></div>

        <div class="relative z-10">
            <h1 class="text-5xl font-serif font-bold mb-5
                text-transparent bg-clip-text
                bg-gradient-to-r from-yellow-300 via-yellow-400 to-yellow-600">
                Berita Desa
            </h1>
            <p class="text-gray-300 max-w-3xl mx-auto text-lg leading-relaxed">
                Informasi terbaru seputar kegiatan, program, dan pengumuman resmi
                dari pemerintah desa.
            </p>
        </div>

        <div class="absolute inset-0 bg-black/50"></div>
    </div>
</section>

<!-- BERITA TERBARU -->
<section class="mb-28">
    <h2 class="text-3xl font-bold mb-12 text-center text-yellow-400">
        📰 Berita Terbaru
    </h2>

    @if(isset($articles) && $articles->count())
    <div class="grid md:grid-cols-3 gap-10">
        @foreach($articles as $article)
        <article class="relative overflow-hidden rounded-3xl cursor-pointer
            bg-white/5 backdrop-blur-xl border border-white/10
            hover:-translate-y-3 hover:shadow-[0_0_40px_rgba(212,175,55,0.25)]
            transition-all duration-300"
            data-modal-trigger="{{ $loop->index }}">

            @if($article->image_url)
                <div class="h-44 overflow-hidden bg-gradient-to-br from-yellow-400/10 to-transparent">
                    <img src="{{ asset('storage/' . $article->image_url) }}" 
                         alt="{{ $article->title }}"
                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                </div>
            @else
                <div class="h-44 flex items-center justify-center text-5xl
                    bg-gradient-to-br from-yellow-400/10 to-transparent">
                    📰
                </div>
            @endif

            <div class="p-8">
                <h2 class="font-bold text-xl mb-3 text-yellow-400 line-clamp-2">
                    {{ $article->title }}
                </h2>
                <p class="text-sm text-gray-400 mb-5 leading-relaxed line-clamp-3">
                    {{ strip_tags($article->content) }}
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">
                        {{ $article->created_at->format('d M Y') }}
                    </span>
                    <span class="text-yellow-400 hover:text-yellow-300 text-sm font-semibold">
                        Baca Detail →
                    </span>
                </div>
            </div>
        </article>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 text-gray-400">
        📭 Belum ada berita. Silakan cek kembali nanti.
    </div>
    @endif
</section>

<!-- MODAL DETAIL BERITA -->
@foreach($articles ?? [] as $article)
<div id="modal-{{ $loop->index }}" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" 
     data-modal>
    <div class="bg-gradient-to-br from-slate-900 to-black border border-white/10 rounded-3xl max-w-3xl w-full max-h-[85vh] overflow-y-auto shadow-2xl">
        
        <!-- Header dengan Gambar -->
        @if($article->image_url)
            <div class="relative h-64 overflow-hidden">
                <img src="{{ asset('storage/' . $article->image_url) }}" 
                     alt="{{ $article->title }}"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent"></div>
                <button class="modal-close absolute top-4 right-4 text-white text-2xl transition hover:scale-110" 
                        data-modal-index="{{ $loop->index }}">
                    ✕
                </button>
            </div>
        @else
            <div class="relative h-48 flex items-center justify-center bg-gradient-to-br from-yellow-500/20 to-yellow-600/10">
                <span class="text-7xl">📰</span>
                <button class="modal-close absolute top-4 right-4 text-gray-300 text-2xl transition hover:scale-110" 
                        data-modal-index="{{ $loop->index }}">
                    ✕
                </button>
            </div>
        @endif

        <!-- Content -->
        <div class="p-8">
            <!-- Title -->
            <h2 class="text-3xl font-serif font-bold text-yellow-400 mb-2">
                {{ $article->title }}
            </h2>
            
            <!-- Meta Info -->
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-white/10">
                <span class="text-xs text-gray-400">
                    📅 {{ $article->created_at->format('d F Y') }}
                </span>
                <span class="text-xs text-gray-400">
                    ⏱️ {{ strlen(strip_tags($article->content)) > 1000 ? '5-10' : '2-5' }} menit membaca
                </span>
            </div>

            <!-- Content -->
            <div class="prose prose-invert max-w-none">
                <p class="text-gray-300 leading-relaxed whitespace-pre-wrap">
                    {{ $article->content }}
                </p>
            </div>

            <!-- Share Info -->
            <div class="bg-white/5 border border-yellow-400/30 rounded-xl p-6 mt-8">
                <p class="text-yellow-300 text-sm font-semibold mb-2">📢 Bagikan Berita Ini</p>
                <p class="text-gray-400 text-sm">
                    Berita ini telah dipublikasikan dan dapat dibagikan dengan keluarga dan teman untuk meningkatkan kesadaran tentang kegiatan desa.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="border-t border-white/10 p-8 flex justify-center">
            <button class="modal-close px-12 py-3 rounded-xl bg-gray-600/30 text-gray-300 hover:bg-gray-600/50 font-semibold transition" 
                    data-modal-index="{{ $loop->index }}">
                Tutup
            </button>
        </div>
    </div>
</div>
@endforeach

<!-- PENGUMUMAN -->
<section class="relative p-14 mb-24 rounded-3xl
    bg-gradient-to-br from-slate-900 to-black
    border border-white/10">

    <h2 class="text-3xl font-bold mb-10 text-yellow-400">
        📌 Pengumuman
    </h2>

    @if(isset($announcements) && $announcements->count())
    <ul class="space-y-5">
        @foreach($announcements as $announcement)
        <li class="flex justify-between items-center p-6 rounded-xl cursor-pointer
            bg-white/5 backdrop-blur border border-white/10
            hover:bg-white/10 hover:shadow-[0_0_20px_rgba(212,175,55,0.15)]
            transition duration-300"
            data-announcement-trigger="{{ $loop->index }}">

            <div class="flex-1">
                <p class="text-gray-300 font-semibold mb-1">
                    📍 {{ $announcement->title }}
                </p>
                <p class="text-xs text-gray-500">
                    {{ $announcement->content ? Str::limit(strip_tags($announcement->content), 80) : 'Klik untuk detail...' }}
                </p>
            </div>
            <div class="text-right ml-4">
                <span class="text-sm text-gray-500">
                    {{ $announcement->published_at ? $announcement->published_at->format('d M Y') : now()->format('d M Y') }}
                </span>
                <p class="text-xs text-yellow-400 mt-2 font-semibold">Lihat Detail →</p>
            </div>
        </li>
```
        @endforeach
    </ul>
    @else
    <div class="text-center py-8 text-gray-400">
        📭 Belum ada pengumuman.
    </div>
    @endif
</section>

<!-- MODAL DETAIL PENGUMUMAN -->
@foreach($announcements ?? [] as $announcement)
<div id="announcement-modal-{{ $loop->index }}" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" 
     data-announcement-modal>
    <div class="bg-gradient-to-br from-slate-900 to-black border border-white/10 rounded-3xl max-w-2xl w-full max-h-[80vh] overflow-y-auto shadow-2xl">
        
        <!-- Header -->
        <div class="sticky top-0 bg-gradient-to-r from-yellow-500/10 to-yellow-600/10 border-b border-white/10 p-8 flex justify-between items-start">
            <div class="flex items-center gap-4 flex-1">
                <span class="text-4xl">📌</span>
                <div>
                    <h2 class="text-2xl font-serif font-bold text-yellow-400">{{ $announcement->title }}</h2>
                    <p class="text-gray-400 text-sm mt-1">
                        {{ $announcement->published_at ? $announcement->published_at->format('d F Y') : now()->format('d F Y') }}
                    </p>
                </div>
            </div>
            <button class="announcement-modal-close text-gray-400 hover:text-white text-2xl transition" 
                    data-announcement-index="{{ $loop->index }}">
                ✕
            </button>
        </div>

        <!-- Content -->
        <div class="p-8">
            <div class="bg-white/5 border border-yellow-400/30 rounded-xl p-6 mb-6">
                <p class="text-gray-300 text-lg leading-relaxed whitespace-pre-wrap">
                    {{ $announcement->content ?? 'Pengumuman penting dari pemerintah desa.' }}
                </p>
            </div>

            <!-- Info Box -->
            <div class="bg-white/5 border border-yellow-400/20 rounded-xl p-4 mt-6">
                <p class="text-yellow-300 text-xs font-semibold mb-2">ℹ️ Informasi</p>
                <p class="text-gray-400 text-sm">
                    Pengumuman ini telah disampaikan secara resmi dan direkomendasikan untuk dibaca oleh seluruh warga desa.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="border-t border-white/10 p-8 flex justify-center">
            <button class="announcement-modal-close px-12 py-3 rounded-xl bg-gray-600/30 text-gray-300 hover:bg-gray-600/50 font-semibold transition" 
                    data-announcement-index="{{ $loop->index }}">
                Tutup
            </button>
        </div>
    </div>
</div>
@endforeach

<!-- CTA -->
<section class="relative overflow-hidden rounded-3xl p-20 text-center
    bg-gradient-to-br from-black via-slate-900 to-slate-950
    shadow-[0_0_80px_rgba(212,175,55,0.25)]">

    <div class="relative z-10">
        <h2 class="text-3xl font-bold mb-4 text-yellow-400">
            Tetap Terhubung dengan Desa 🌐
        </h2>
        <p class="text-gray-300 mb-10 max-w-xl mx-auto text-lg">
            Pantau terus informasi dan kegiatan terbaru desa melalui
            website resmi ini.
        </p>

        @auth
            <a href="{{ route('dashboard') }}"
               class="inline-block px-12 py-4 rounded-full font-semibold text-lg
               bg-gradient-to-r from-yellow-400 to-yellow-600 text-black
               hover:scale-105 transition shadow-xl">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}"
               class="inline-block px-12 py-4 rounded-full font-semibold text-lg
               bg-gradient-to-r from-yellow-400 to-yellow-600 text-black
               hover:scale-105 transition shadow-xl">
                Login
            </a>
        @endauth
    </div>

    <div class="absolute inset-0 bg-black/60"></div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===== BERITA MODAL =====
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

    // ===== PENGUMUMAN MODAL =====
    // Handle announcement modal trigger clicks
    const announcementTriggers = document.querySelectorAll('[data-announcement-trigger]');
    const announcementCloseButtons = document.querySelectorAll('.announcement-modal-close');
    const announcementModals = document.querySelectorAll('[data-announcement-modal]');

    // Open announcement modal
    announcementTriggers.forEach(trigger => {
        trigger.addEventListener('click', function() {
            const modalIndex = this.getAttribute('data-announcement-trigger');
            const modal = document.getElementById(`announcement-modal-${modalIndex}`);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    // Close announcement modal
    announcementCloseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modalIndex = this.getAttribute('data-announcement-index');
            const modal = document.getElementById(`announcement-modal-${modalIndex}`);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Close announcement modal when clicking outside
    announcementModals.forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Close all modals with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Close berita modals
            modalBackgrounds.forEach(modal => {
                if (!modal.classList.contains('hidden')) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });
            // Close announcement modals
            announcementModals.forEach(modal => {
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
