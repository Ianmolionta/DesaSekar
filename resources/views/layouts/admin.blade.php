@auth
    @if(auth()->user()->role !== 'admin')
        @php abort(403); @endphp
    @endif
@endauth
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin Panel')</title>
    <link rel="icon" href="{{ asset('images/logo-desa-transparant.png') }}" type="image/png">
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .glass {
            backdrop-filter: blur(14px);
            background: linear-gradient(
                160deg,
                rgba(2,6,23,.92),
                rgba(15,23,42,.85)
            );
        }
        .nav-active {
            background: linear-gradient(
                to right,
                rgba(16,185,129,.15),
                transparent
            );
            border-left: 4px solid #10b981;
            color: #34d399;
        }
        .nav-item:hover {
            box-shadow: inset 0 0 30px rgba(16,185,129,.15);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-black text-gray-200">

<div id="app-wrapper" class="flex min-h-screen" data-default-hide="{{ request()->routeIs('admin.dashboard') ? '1' : '0' }}">

    <!-- SIDEBAR -->
    <aside id="sidebar" class="w-72 xl:w-80 glass border-r border-white/5
                  flex flex-col">

        <!-- BRAND -->
        <div class="px-8 py-7 border-b border-white/5">
    <div class="flex items-center gap-3 group">
        
        <!-- Logo Image Style (mengikuti design navbar) -->
        <img src="{{ asset('images/logo-desa.png') }}"
             class="w-11 h-11 object-cover rounded-full
             shadow-[0_0_25px_rgba(212,175,55,0.5)]
             transition-all duration-500
             group-hover:scale-110
             group-hover:shadow-[0_0_40px_rgba(212,175,55,0.7)]">

        <!-- Text -->
        <div>
            <h1 class="font-serif text-xl font-bold text-white tracking-wide
                transition-all duration-300
                group-hover:text-yellow-400">
                Desa Sekar
            </h1>
            <p class="text-xs text-yellow-400 tracking-widest opacity-80">
                ADMIN PANEL
            </p>
        </div>

    </div>
</div>


        <!-- NAV -->
        <nav class="flex-1 px-4 py-6 space-y-2 text-sm overflow-y-auto">

            @php
                $nav = [
                    ['📊','Dashboard','admin.dashboard'],
                    ['📰','Kelola Berita','admin.articles.*'],
                    ['📢','Pengumuman','admin.announcements.*'],
                    ['💼','Potensi Desa','admin.potentials.*'],
                    ['👥','Struktur Pemerintah','admin.government.*'],
                    ['📝','Data Umum Desa','admin.village-data.*'],
                    ['👤','Kelola User','admin.users.*'],
                    ['📱','Social Media','admin.social-links.*'],
                ];
            @endphp

            @foreach($nav as $n)
                @php
                    $routeName = $n[2];
                    if (preg_match('/\.\*$/', $n[2])) {
                        $base = preg_replace('/\.\*$/', '', $n[2]);
                        $candidates = [$base . '.index', $base . '.edit', $base . '.show', $base];
                        $found = null;
                        foreach ($candidates as $c) {
                            if (Route::has($c)) { $found = $c; break; }
                        }
                        $routeName = $found ?? $base;
                    }
                @endphp

                <a href="{{ Route::has($routeName) ? route($routeName) : '#' }}"
                   class="nav-item flex items-center gap-3 px-5 py-3 rounded-xl
                   transition-all duration-300
                   {{ request()->routeIs($n[2])
                        ? 'nav-active'
                        : 'text-gray-400 hover:text-emerald-400 hover:bg-white/5' }}">

                    <span class="text-lg">{{ $n[0] }}</span>
                    <span class="font-medium tracking-wide">{{ $n[1] }}</span>
                </a>

            @endforeach

            <div class="border-t border-white/5 my-6"></div>

            <!-- LOGOUT -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 px-5 py-3 rounded-xl
                    text-red-400 hover:bg-red-500/10 hover:text-red-300 transition">
                    🚪 Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- DRAG HANDLE -->
    <div id="drag-handle" class="w-1 bg-transparent hover:bg-white/5 cursor-col-resize" title="Ubah lebar sidebar"></div>

    <!-- MAIN -->
    <main id="main-area" class="flex-1 flex flex-col">

        <!-- TOP BAR -->
        <header class="glass border-b border-white/5 px-10 py-8 sticky top-0 z-40">
            <div class="flex justify-between items-center max-w-7xl mx-auto">
                <div class="flex items-center gap-4">
                    <button id="toggle-sidebar-btn" class="px-3 py-2 rounded bg-white/5 hover:bg-white/10 text-sm">☰</button>
                    <h2 class="font-serif text-2xl xl:text-3xl font-bold text-white">
                        @yield('title','Admin')
                    </h2>
                </div>

                <div class="flex items-center gap-4 text-sm text-gray-300">
                    <div class="w-10 h-10 rounded-full
                        bg-emerald-500/20
                        flex items-center justify-center text-lg">
                        👤
                    </div>
                    <span class="tracking-wide">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- CONTENT WRAPPER -->
        <section class="flex-1 overflow-y-auto px-8 py-10">

            <!-- MAX WIDTH CONTAINER -->
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>

        </section>

    </main>
</div>

<style>
    /* sidebar hide/transition */
    :root { --sidebar-default: 18rem; }
    #sidebar { width: var(--sidebar-w, var(--sidebar-default)); transition: width .18s ease, opacity .18s ease; }
    #drag-handle { transition: background .12s ease; }
    .sidebar-hidden #sidebar { width: 0 !important; opacity: 0; padding: 0; overflow: hidden; }
    .sidebar-hidden #drag-handle { display: none; }
</style>

<script>
(() => {
    const wrapper = document.getElementById('app-wrapper');
    const sidebar = document.getElementById('sidebar');
    const drag = document.getElementById('drag-handle');
    const toggleBtn = document.getElementById('toggle-sidebar-btn');
    const LS_KEY = 'admin_sidebar_hidden_v1';
    let hidden = false;

    try {
        const stored = localStorage.getItem(LS_KEY);
        if (stored !== null) {
            hidden = JSON.parse(stored) === true;
        } else if (wrapper) {
            hidden = wrapper.dataset.defaultHide === '1';
        }
    } catch(e){}
    function apply() {
        if (!wrapper || !sidebar) return;
        if (hidden) wrapper.classList.add('sidebar-hidden'); else wrapper.classList.remove('sidebar-hidden');
    }

    if (toggleBtn) toggleBtn.addEventListener('click', () => {
        hidden = !hidden; localStorage.setItem(LS_KEY, JSON.stringify(hidden)); apply();
    });

    // Drag to resize (simple)
    if (drag && sidebar && wrapper) {
        let dragging = false; const minW = 160, maxW = 520;
        drag.addEventListener('mousedown', (e) => { dragging = true; document.body.style.userSelect='none'; });
        window.addEventListener('mousemove', (e) => {
            if (!dragging) return;
            const rect = wrapper.getBoundingClientRect();
            let newW = Math.max(minW, Math.min(maxW, e.clientX - rect.left));
            sidebar.style.width = newW + 'px'; sidebar.style.setProperty('--sidebar-w', newW + 'px');
        });
        window.addEventListener('mouseup', () => { if (dragging) { dragging=false; document.body.style.userSelect='auto'; } });
    }

    apply();
})();
</script>

</body>
</html>
