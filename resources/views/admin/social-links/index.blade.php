@extends('layouts.admin')

@section('title', 'Social Media Links')

@section('content')

<div class="space-y-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-serif font-bold text-white">
                🌐 Social Media Links
            </h1>
            <p class="text-gray-400 mt-2 text-sm">
                Kelola tautan media sosial yang ditampilkan di website
            </p>
        </div>

        <a href="{{ route('admin.social-links.create') }}"
           class="px-6 py-3 rounded-xl font-semibold text-white
                  bg-gradient-to-r from-cyan-500 to-blue-500
                  shadow-lg shadow-cyan-500/30
                  hover:scale-105 transition duration-300">
            ➕ Tambah Link
        </a>
    </div>

    <!-- SUCCESS ALERT -->
    @if (session('success'))
        <div class="bg-emerald-500/10 border border-emerald-400/30 
                    text-emerald-300 p-5 rounded-xl backdrop-blur-md">
            <p class="font-semibold flex items-center gap-2">
                <span class="text-lg">✓</span> {{ session('success') }}
            </p>
        </div>
    @endif

    <!-- TABLE CARD -->
    <div class="bg-white/5 backdrop-blur-xl border border-white/10
                rounded-2xl shadow-2xl shadow-cyan-500/10 overflow-hidden">

        @if ($socialLinks->count())

            <table class="w-full text-sm text-gray-300">
                <thead class="bg-white/5 border-b border-white/10 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Platform</th>
                        <th class="px-6 py-4 text-left">URL</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($socialLinks as $link)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition">

                            <!-- PLATFORM -->
                            <td class="px-6 py-4 font-semibold text-white capitalize">
                                {{ $link->platform }}
                            </td>

                            <!-- URL -->
                            <td class="px-6 py-4">
                                <a href="{{ $link->url }}" target="_blank"
                                   class="text-cyan-400 hover:text-cyan-300 transition underline break-all">
                                    {{ $link->url }}
                                </a>
                            </td>

                            <!-- STATUS -->
                            <td class="px-6 py-4">
                                @if ($link->is_active)
                                    <span class="px-3 py-1 text-xs font-semibold
                                                 bg-emerald-500/20 text-emerald-300
                                                 border border-emerald-400/30
                                                 rounded-full">
                                        ● Active
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold
                                                 bg-gray-500/20 text-gray-400
                                                 border border-white/10
                                                 rounded-full">
                                        ● Inactive
                                    </span>
                                @endif
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-6 py-4">
                                <div class="flex gap-3">

                                    <a href="{{ route('admin.social-links.edit', $link) }}"
                                       class="px-4 py-2 rounded-lg text-xs font-semibold text-white
                                              bg-gradient-to-r from-amber-500 to-yellow-500
                                              hover:scale-105 transition duration-300 shadow-md">
                                        ✏️ Edit
                                    </a>

                                    <form action="{{ route('admin.social-links.destroy', $link) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus link ini?')"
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

        @else
            <!-- EMPTY STATE -->
            <div class="p-12 text-center text-gray-400">
                <div class="text-5xl mb-4">🌌</div>
                <p class="text-lg font-semibold text-white mb-2">
                    Belum ada social media link
                </p>
                <p class="text-sm text-gray-500">
                    Tambahkan link media sosial agar tampil di website.
                </p>
            </div>
        @endif

    </div>

</div>

@endsection