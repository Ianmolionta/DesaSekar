<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Desa Sekar')</title>
    <link rel="icon" href="{{ asset('images/logo-desa-transparant.png') }}" type="image/png">
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* GLASS NAV */
        /* NAVBAR PREMIUM ENHANCEMENT */
.nav-animated {
    position: relative;
    overflow: hidden;
}

.nav-animated::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        120deg,
        transparent 0%,
        rgba(212,175,55,0.08) 25%,
        transparent 50%
    );
    transform: translateX(-100%);
    transition: transform 1.2s ease;
}

.nav-animated:hover::before {
    transform: translateX(100%);
}

/* Menu link modern hover */
.nav-link {
    position: relative;
    padding: 6px 0;
    transition: all .3s ease;
}

.nav-link::after {
    content: "";
    position: absolute;
    left: 50%;
    bottom: -6px;
    width: 0;
    height: 2px;
    background: linear-gradient(to right,#d4af37,#facc15);
    transform: translateX(-50%);
    transition: width .35s ease;
}

.nav-link:hover {
    color: #facc15;
    text-shadow: 0 0 12px rgba(212,175,55,0.6);
}

.nav-link:hover::after {
    width: 100%;
}

/* Active link */
.nav-active {
    color: #facc15;
}
.nav-active::after {
    width: 100%;
}

/* Scroll effect upgrade */
.nav-scrolled {
    background: linear-gradient(
        to right,
        rgba(0,0,0,0.95),
        rgba(15,23,42,0.95)
    );
    box-shadow: 0 15px 50px rgba(0,0,0,.65);
    backdrop-filter: blur(18px);
}

.footer-link {
    position: relative;
    color: #9ca3af;
    transition: all .3s ease;
}

.footer-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0;
    height: 1px;
    background: linear-gradient(to right,#d4af37,#facc15);
    transition: width .35s ease;
}

.footer-link:hover {
    color: #facc15;
    text-shadow: 0 0 10px rgba(212,175,55,0.6);
}

.footer-link:hover::after {
    width: 100%;
}

/* ===== PREMIUM NAV BUTTON ===== */
.nav-btn {
    position: relative;
    overflow: hidden;
    transition: all .35s cubic-bezier(.4,0,.2,1);
}

/* shimmer sweep */
.nav-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -120%;
    width: 60%;
    height: 100%;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,.35),
        transparent
    );
    transform: skewX(-20deg);
    transition: all .8s ease;
}

.nav-btn:hover::before {
    left: 130%;
}

/* press effect */
.nav-btn:active {
    transform: scale(.95);
}

/* ===== OUTLINE GOLD BUTTON ===== */
.nav-btn-outline {
    border: 1px solid rgba(212,175,55,.5);
    color: #facc15;
    backdrop-filter: blur(10px);
}

.nav-btn-outline:hover {
    background: linear-gradient(to right,#d4af37,#facc15);
    color: #000;
    box-shadow:
        0 0 25px rgba(212,175,55,.6),
        inset 0 0 10px rgba(255,255,255,.2);
    transform: translateY(-2px);
}

/* ===== SOLID GOLD BUTTON ===== */
.nav-btn-solid {
    background: linear-gradient(
        135deg,
        #facc15,
        #d4af37,
        #b8860b
    );
    color: black;
    font-weight: 600;
    box-shadow: 0 8px 25px rgba(212,175,55,.35);
}

.nav-btn-solid:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow:
        0 15px 40px rgba(212,175,55,.6),
        0 0 25px rgba(212,175,55,.6);
}

/* glow pulse subtle */
@keyframes goldPulse {
    0%,100% { box-shadow: 0 0 15px rgba(212,175,55,.3); }
    50% { box-shadow: 0 0 30px rgba(212,175,55,.6); }
}

.nav-btn-solid {
    animation: goldPulse 3s infinite ease-in-out;
}

    </style>
</head>

<body class="bg-gradient-to-br from-black via-slate-950 to-slate-900 text-gray-200 selection:bg-yellow-500/30">

<!-- NAVBAR -->
<nav id="navbar" 
class="nav-animated fixed top-0 left-0 w-full z-50
bg-gradient-to-r from-black/80 via-slate-900/80 to-black/80
backdrop-blur-2xl
border-b border-yellow-500/10
transition-all duration-500">


    <div class="max-w-7xl mx-auto px-6 py-5">
        <div class="flex justify-between items-center">

            <!-- LOGO -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
    <img src="{{ asset('images/logo-desa.png') }}"
         class="w-11 h-11 object-cover rounded-full
         shadow-[0_0_25px_rgba(212,175,55,0.5)]
         group-hover:scale-110 transition-all duration-500">

    <span class="font-serif text-lg tracking-wide text-white">
        Desa Sekar
    </span>
</a>


            <!-- MENU -->
            <div class="hidden md:flex items-center gap-10 text-sm tracking-widest font-medium">
    <a href="{{ route('home') }}" 
       class="nav-link {{ request()->routeIs('home') ? 'nav-active' : '' }}">
        Beranda
    </a>

    <a href="{{ route('profil') }}" 
       class="nav-link {{ request()->routeIs('profil') ? 'nav-active' : '' }}">
        Profil
    </a>

    <a href="{{ route('potensi') }}" 
       class="nav-link {{ request()->routeIs('potensi') ? 'nav-active' : '' }}">
        Potensi
    </a>

    <a href="{{ route('berita') }}" 
       class="nav-link {{ request()->routeIs('berita') ? 'nav-active' : '' }}">
        Berita
    </a>
</div>


            <!-- AUTH -->
            <div class="hidden md:flex items-center gap-4">

    @guest
    <a href="{{ route('login') }}"
       class="nav-btn nav-btn-outline px-7 py-2.5 rounded-full text-sm tracking-wide">
        Masuk
    </a>
    @endguest

    @auth
    <a href="{{ route('dashboard') }}"
       class="nav-btn nav-btn-solid px-7 py-2.5 rounded-full text-sm tracking-wide">
        Dashboard
    </a>
        @unless(request()->routeIs('login') || request()->is('login'))
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-6 py-2 rounded-full
                border border-red-400 text-red-400
                hover:bg-red-500 hover:text-white transition">
                Keluar
            </button>
        </form>
        @endunless
    @endauth

</div>
    </div>
</nav>


<!-- CONTENT -->
<main class="pt-28 min-h-screen">
    @yield('content')
</main>


<!-- FOOTER -->
<footer class="relative mt-32 overflow-hidden
bg-gradient-to-br from-black via-slate-950 to-black
border-t border-yellow-500/10">

    <!-- Soft Gold Glow Background -->
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute w-[600px] h-[600px] bg-yellow-500/20 blur-[180px] 
            top-[-200px] left-[-200px] rounded-full"></div>
        <div class="absolute w-[500px] h-[500px] bg-yellow-400/10 blur-[150px] 
            bottom-[-200px] right-[-150px] rounded-full"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-20">

        <div class="grid md:grid-cols-4 gap-12">

            <!-- Brand -->
            <div>
                <h3 class="font-serif text-2xl text-yellow-400 mb-5 tracking-wide
                    drop-shadow-[0_0_12px_rgba(212,175,55,0.4)]">
                    Desa Sekar
                </h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Desa modern berbasis inovasi dan teknologi, 
                    menggabungkan tradisi dan transformasi digital 
                    untuk masa depan yang lebih cerah.
                </p>
            </div>

            <!-- Navigation -->
            <div>
                <h4 class="text-white font-semibold mb-5 tracking-wider">
                    Navigasi
                </h4>
                <ul class="space-y-3 text-sm">
                    <li>
                        <a href="{{ route('home') }}" 
                           class="footer-link">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('profil') }}" 
                           class="footer-link">Profil</a>
                    </li>
                    <li>
                        <a href="{{ route('potensi') }}" 
                           class="footer-link">Potensi</a>
                    </li>
                    <li>
                        <a href="{{ route('berita') }}" 
                           class="footer-link">Berita</a>
                    </li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h4 class="text-white font-semibold mb-5 tracking-wider">
                    Kontak
                </h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li>Email: desasekar@mail.com</li>
                    <li>Telp: 08xx-xxxx-xxxx</li>
                    <li>Indonesia</li>
                </ul>
            </div>

            <!-- CTA -->
            <div>
                <h4 class="text-white font-semibold mb-5 tracking-wider">
                    Bergabung
                </h4>
                <a href="{{ route('login') }}"
                   class="inline-block px-6 py-3 rounded-full
                   bg-gradient-to-r from-yellow-400 to-yellow-600
                   text-black font-semibold
                   hover:scale-105
                   hover:shadow-[0_0_30px_rgba(212,175,55,0.6)]
                   transition-all duration-500">
                    Masuk ke Sistem
                </a>
            </div>

        </div>

        <!-- Divider -->
        <div class="mt-16 pt-8 border-t border-yellow-500/10 
            flex flex-col md:flex-row items-center justify-between gap-4">

            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} Desa Sekar. All rights reserved.
            </p>

            <div class="flex gap-4 items-center">
                <!-- Social Media Links -->
                @php
                    $socialLinks = \App\Models\SocialLink::where('is_active', true)->get();
                @endphp
                
                @if ($socialLinks->count())
                    <div class="flex gap-4">
                        @foreach ($socialLinks as $link)
                            @switch($link->platform)
                                @case('instagram')
                                    <a href="{{ $link->url }}" target="_blank"
                                       class="text-gray-500 hover:text-pink-500 transition duration-300"
                                       title="Instagram">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.057-1.645.069-4.849.069-3.204 0-3.584-.012-4.849-.069-3.259-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1 1 12.324 0 6.162 6.162 0 0 1-12.324 0zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm4.965-10.322a1.44 1.44 0 1 1 2.881.001 1.44 1.44 0 0 1-2.881-.001z"/>
                                        </svg>
                                    </a>
                                    @break
                                @case('whatsapp')
                                    <a href="{{ $link->url }}" target="_blank"
                                       class="text-gray-500 hover:text-green-500 transition duration-300"
                                       title="WhatsApp">
                                        <!-- WhatsApp Official Logo - Minimalist Design -->
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <!-- Outer Circle -->
                                            <circle cx="12" cy="12" r="11" fill="currentColor"/>
                                            <!-- Chat Bubble (white) -->
                                            <path d="M12 3C6.48 3 2 6.58 2 11c0 1.54.36 3.01 1 4.3L2 21l5.89-1.46C9.39 20.5 10.63 21 12 21c5.52 0 10-3.58 10-8s-4.48-8-10-8z" fill="white"/>
                                            <!-- Phone Symbol inside -->
                                            <path d="M9.5 14h1V16h-1zm2.5 0h1V16h-1zm2.5 0h1V16h-1z" fill="currentColor"/>
                                        </svg>
                                    </a>
                                    @break
                                @case('facebook')
                                    <a href="{{ $link->url }}" target="_blank"
                                       class="text-gray-500 hover:text-blue-600 transition duration-300"
                                       title="Facebook">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </a>
                                    @break
                            @endswitch
                        @endforeach
                    </div>
                @endif

                <!-- Privacy & Terms -->
                <div class="flex gap-6 text-gray-500 text-sm">
                    <a href="{{ route('privacy') }}" class="hover:text-yellow-400 transition">
                        Privacy
                    </a>
                    <a href="{{ route('terms') }}" class="hover:text-yellow-400 transition">
                        Terms
                    </a>
                </div>
            </div>
        </div>

    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            navbar.classList.add('nav-scrolled');
        } else {
            navbar.classList.remove('nav-scrolled');
        }
    });
});
</script>


<!-- Clean public layout: navbar always visible; no hide/persist scripts -->


</body>
</html>
