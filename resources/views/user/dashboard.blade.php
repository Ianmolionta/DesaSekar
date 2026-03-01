@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')

<style>
    .profile-circle-border {
        border: 4px solid;
        border-image: linear-gradient(135deg, #10b981, #06b6d4, #3b82f6) 1;
        position: relative;
    }

    .profile-circle-border::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: linear-gradient(135deg, #10b981, #06b6d4, #3b82f6);
        z-index: -1;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .group:hover .profile-circle-border::before {
        opacity: 0.4;
    }
</style>

<div class="max-w-6xl mx-auto px-6 space-y-16 text-white">

    <!-- HERO -->
    <section
        class="relative rounded-3xl overflow-hidden
        bg-gradient-to-r from-[#020617] via-[#022c22] to-[#020617]
        bg-[length:300%_300%] animate-gradient-slow">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative z-10 p-14 text-center">
            <h1 class="text-4xl md:text-5xl font-serif font-bold mb-3 drop-shadow-xl">
                Halo,
                <span class="text-emerald-400">
                    {{ auth()->user()->name }}
                </span> 👋
            </h1>

            <p class="text-gray-300 max-w-xl mx-auto">
                Selamat datang di sistem pelayanan digital Desa Sekar
            </p>
        </div>
    </section>

    <!-- MENU CEPAT -->
    <section class="grid md:grid-cols-1 gap-8 max-w-md mx-auto">

        @php
            $menus = [
                [
                    'icon' => '👤',
                    'title' => 'Profil Saya',
                    'desc'  => 'Informasi akun & data pribadi Anda',
                    'url'   => '#profil'
                ]
            ];
        @endphp

        @foreach ($menus as $menu)
            <a href="{{ $menu['url'] }}"
               class="group bg-white/5 backdrop-blur-xl rounded-2xl p-8
               border border-white/10
               hover:-translate-y-2 hover:border-emerald-400/40
               hover:shadow-[0_0_45px_rgba(16,185,129,0.25)]
               transition-all duration-500">

                <div class="text-5xl mb-4 group-hover:scale-110 transition">
                    {{ $menu['icon'] }}
                </div>

                <h3 class="text-xl font-serif font-bold mb-2">
                    {{ $menu['title'] }}
                </h3>

                <p class="text-sm text-gray-400">
                    {{ $menu['desc'] }}
                </p>
            </a>
        @endforeach

    </section>

    <!-- INFO DESA AKTIF -->
    @if($villageData)
    <section class="grid md:grid-cols-4 gap-6">
        
        <!-- Penduduk Aktif -->
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8
                    border border-emerald-400/20
                    hover:border-emerald-400/50 hover:shadow-[0_0_30px_rgba(16,185,129,0.2)]
                    transition-all duration-500">
            <div class="flex items-center gap-4">
                <div class="text-4xl">👥</div>
                <div>
                    <p class="text-gray-400 text-sm">Penduduk Aktif</p>
                    <p class="text-2xl font-bold text-emerald-300">
                        {{ number_format($villageData->population ?? 0) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Dusun -->
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8
                    border border-cyan-400/20
                    hover:border-cyan-400/50 hover:shadow-[0_0_30px_rgba(34,211,238,0.2)]
                    transition-all duration-500">
            <div class="flex items-center gap-4">
                <div class="text-4xl">🏘️</div>
                <div>
                    <p class="text-gray-400 text-sm">Total Dusun</p>
                    <p class="text-2xl font-bold text-cyan-300">
                        {{ $villageData->number_of_hamlets ?? 0 }}
                    </p>
                </div>
            </div>
        </div>

        <!-- UMKM -->
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8
                    border border-yellow-400/20
                    hover:border-yellow-400/50 hover:shadow-[0_0_30px_rgba(234,179,8,0.2)]
                    transition-all duration-500">
            <div class="flex items-center gap-4">
                <div class="text-4xl">💼</div>
                <div>
                    <p class="text-gray-400 text-sm">Total UMKM</p>
                    <p class="text-2xl font-bold text-yellow-300">
                        {{ $villageData->number_of_umkm ?? 0 }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tahun Berdiri -->
        <div class="bg-white/5 backdrop-blur-xl rounded-2xl p-8
                    border border-purple-400/20
                    hover:border-purple-400/50 hover:shadow-[0_0_30px_rgba(168,85,247,0.2)]
                    transition-all duration-500">
            <div class="flex items-center gap-4">
                <div class="text-4xl">📅</div>
                <div>
                    <p class="text-gray-400 text-sm">Tahun Berdiri</p>
                    <p class="text-2xl font-bold text-purple-300">
                        {{ $villageData->established_year ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

    </section>
    @endif

    <!-- PROFIL -->
    <section id="profil"
        class="bg-white/5 backdrop-blur-xl rounded-3xl p-10
        border border-white/10">

        <h2 class="text-2xl font-serif font-bold mb-8 flex items-center gap-2">
            👤 Informasi Akun
        </h2>

        <div class="grid md:grid-cols-3 gap-10">

            <!-- LEFT: PROFILE PHOTO -->
            <div class="flex flex-col items-center text-center">
                <div class="relative mb-6 group cursor-pointer" onclick="document.getElementById('photoInput').click()">
                    <!-- Profile Photo Circle with Border -->
                    <div class="w-40 h-40 rounded-full overflow-hidden 
                                border-4 border-emerald-400
                                bg-white/5 flex items-center justify-center
                                shadow-[0_0_30px_rgba(16,185,129,0.3)]
                                group-hover:shadow-[0_0_50px_rgba(16,185,129,0.5)]
                                group-hover:border-cyan-400
                                transition-all duration-300 group-hover:scale-105">
                        @if(auth()->user()->profile_photo)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" 
                                 alt="Foto Profil" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="text-7xl">👤</div>
                        @endif
                    </div>

                    <!-- Upload Button Indicator -->
                    <div class="absolute bottom-2 right-2 bg-gradient-to-r from-emerald-500 to-cyan-500
                                p-3 rounded-full text-white shadow-lg
                                group-hover:scale-125 group-hover:shadow-[0_0_25px_rgba(16,185,129,0.6)]
                                transition-all duration-200">
                        📷
                    </div>

                    <!-- Click Overlay Hint -->
                    <div class="absolute inset-0 rounded-full bg-black/0 group-hover:bg-black/30
                                transition-colors duration-300 flex items-center justify-center">
                        <span class="opacity-0 group-hover:opacity-100 text-white font-semibold text-sm
                                    transition-opacity duration-300 bg-black/80 px-4 py-2 rounded-full">
                            Klik untuk ubah
                        </span>
                    </div>
                </div>

                <!-- File Input (Hidden) -->
                <input type="file" id="photoInput" accept="image/*" class="hidden" onchange="uploadProfilePhoto(event)">

                <!-- Name -->
                <p class="text-gray-400 text-sm mb-1">Nama Lengkap</p>
                <p class="text-lg font-semibold text-white">
                    {{ auth()->user()->name }}
                </p>
            </div>

            <!-- RIGHT: USER INFORMATION -->
            <div class="md:col-span-2 space-y-6">
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-400 mb-2 font-semibold text-sm">Email</p>
                        <p class="text-white font-semibold bg-white/5 p-3 rounded-lg border border-white/10">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-400 mb-2 font-semibold text-sm">Role</p>
                        <span class="inline-block px-4 py-2 rounded-lg text-sm
                            bg-emerald-400/15 text-emerald-300 font-semibold border border-emerald-400/30">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-gray-400 mb-2 font-semibold text-sm">Terdaftar Sejak</p>
                    <p class="text-white font-semibold bg-white/5 p-3 rounded-lg border border-white/10">
                        {{ auth()->user()->created_at?->format('d M Y') }}
                    </p>
                </div>

                <!-- Edit Profile Button -->
                <a href="{{ route('user.edit-profile') }}" 
                   class="inline-block px-6 py-3 rounded-lg font-semibold text-white
                           bg-gradient-to-r from-emerald-500 to-cyan-500
                           hover:scale-105 transition-transform duration-200
                           w-full text-center">
                    ✏️ Edit Profil
                </a>
            </div>

        </div>
    </section>

    <!-- INFO -->
    <section
        class="bg-gradient-to-r from-[#020617] to-[#022c22]
        rounded-3xl p-10 border border-white/10">

        <h2 class="text-2xl font-serif font-bold mb-6 flex items-center gap-2">
            ℹ️ Informasi Penting
        </h2>

        <ul class="space-y-3 text-sm text-gray-300 list-disc pl-5">
            <li>Pantau informasi penting dari pemerintah desa melalui website ini</li>
            <li>Baca berita dan pengumuman terbaru untuk tetap update</li>
            <li>Pelajari potensi desa yang sedang dikembangkan</li>
            <li>Hubungi admin desa jika membutuhkan informasi lebih lanjut</li>
        </ul>
    </section>

</div>

<script>
function uploadProfilePhoto(event) {
    const file = event.target.files[0];
    if (!file) return;

    // Validate file type
    if (!file.type.startsWith('image/')) {
        alert('Harap pilih file gambar!');
        return;
    }

    // Validate file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran file terlalu besar! Maksimal 5MB');
        return;
    }

    // Create form data
    const formData = new FormData();
    formData.append('profile_photo', file);
    formData.append('_token', '{{ csrf_token() }}');

    // Upload via AJAX
    fetch('{{ route("user.upload-profile-photo") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Foto profil berhasil diubah!');
            location.reload();
        } else {
            alert('Gagal mengunggah foto: ' + (data.message || 'Error tidak diketahui'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengunggah foto');
    });
}
</script>

@endsection
